<?php

namespace App\Services\Midtrans;

use App\Contracts\MidtransGateway;
use App\Exceptions\Midtrans\CurrencyMismatchException;
use App\Exceptions\Midtrans\InvalidSignatureException;
use App\Exceptions\Midtrans\MerchantMismatchException;
use App\Exceptions\Midtrans\MidtransConfigurationException;
use App\Exceptions\Midtrans\PaymentGatewayException;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Support\Money;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Owns the lifecycle of a booking payment.
 *
 * One booking owns exactly one Payment. Each Snap transaction is a
 * PaymentAttempt with its own Midtrans order_id, because Midtrans only
 * accepts an order_id once. A still valid attempt is reused instead of
 * creating a new transaction on every page view.
 */
class PaymentService
{
    /**
     * How long a Snap transaction stays payable, in hours.
     */
    public const EXPIRY_HOURS = 24;

    public function __construct(
        private readonly MidtransGateway $gateway,
        private readonly MidtransNotificationHandler $notifications,
    ) {}

    /**
     * Return the booking's payment, creating it once when missing.
     *
     * The payments.booking_id unique index makes two concurrent requests
     * collide; the loser simply re-reads the winner's row.
     */
    public function ensurePayment(Booking $booking): Payment
    {
        $payment = $booking->payment()->first();

        if ($payment instanceof Payment) {
            return $payment;
        }

        try {
            return $booking->payment()->create([
                'payment_method' => 'midtrans_snap',
                'amount' => Money::toInteger($booking->total_amount),
                'status' => Payment::STATUS_PENDING,
            ]);
        } catch (UniqueConstraintViolationException) {
            return $booking->payment()->firstOrFail();
        }
    }

    /**
     * Return an attempt the guest can pay with right now, reusing a still
     * valid Snap token and only creating a new Midtrans order when the
     * previous attempt can no longer be used.
     *
     * @throws PaymentGatewayException
     * @throws MidtransConfigurationException
     */
    public function ensurePayableAttempt(Payment $payment): PaymentAttempt
    {
        if ($payment->isPaid()) {
            throw new PaymentGatewayException('This booking has already been paid.');
        }

        $payment->loadMissing(['booking.cabin', 'booking.user']);

        $reusable = $payment->reusableAttempt();

        if ($reusable instanceof PaymentAttempt) {
            return $reusable;
        }

        $latest = $payment->latestAttempt();

        if ($latest instanceof PaymentAttempt && $latest->status === PaymentAttempt::STATUS_PENDING) {
            // Its Snap token is gone or expired: retire it locally so a new
            // attempt can be issued. A late settlement is still honoured.
            $latest->forceFill(['status' => PaymentAttempt::STATUS_EXPIRED])->save();
        }

        return $this->startAttempt($payment, $payment->booking);
    }

    /**
     * Create a new Midtrans transaction attempt with a fresh order_id.
     *
     * @throws PaymentGatewayException
     * @throws MidtransConfigurationException
     */
    public function startAttempt(Payment $payment, Booking $booking): PaymentAttempt
    {
        MidtransConfigurator::assertReady();

        $lastError = null;

        for ($try = 0; $try < 2; $try++) {
            $number = ((int) $payment->attempts()->max('attempt_number')) + 1;
            $orderId = $payment->payment_reference.'-'.$number;

            $params = $this->buildSnapParams($orderId, $payment, $booking);
            $grossAmount = (int) $params['transaction_details']['gross_amount'];

            $result = $this->gateway->createSnapTransaction($params);

            try {
                return DB::transaction(function () use ($payment, $number, $orderId, $grossAmount, $result): PaymentAttempt {
                    $attempt = $payment->attempts()->create([
                        'attempt_number' => $number,
                        'order_id' => $orderId,
                        'status' => PaymentAttempt::STATUS_PENDING,
                        'gross_amount' => $grossAmount,
                        'currency' => Money::CURRENCY,
                        'snap_token' => $result['token'],
                        'snap_redirect_url' => $result['redirect_url'],
                        'expires_at' => now()->addHours(self::EXPIRY_HOURS),
                    ]);

                    // Keep a denormalised copy on the payment for quick reads.
                    $payment->forceFill([
                        'status' => Payment::STATUS_PENDING,
                        'amount' => $grossAmount,
                        'snap_token' => $attempt->snap_token,
                        'snap_redirect_url' => $attempt->snap_redirect_url,
                        'expires_at' => $attempt->expires_at,
                    ])->save();

                    return $attempt;
                });
            } catch (UniqueConstraintViolationException $exception) {
                // Another request created the same attempt number first.
                $lastError = $exception;
            }
        }

        throw new PaymentGatewayException(
            'Could not allocate a unique Midtrans order id for this payment.',
            previous: $lastError
        );
    }

    /**
     * Ask Midtrans for the authoritative status of the latest attempt and
     * apply it when the payload carries a valid signature.
     *
     * @throws PaymentGatewayException
     * @throws InvalidSignatureException
     * @throws MidtransConfigurationException
     * @throws MerchantMismatchException
     * @throws CurrencyMismatchException
     */
    public function syncStatus(Payment $payment): Payment
    {
        if ($payment->isPaid()) {
            return $payment;
        }

        $attempt = $payment->latestAttempt();

        if (! $attempt instanceof PaymentAttempt) {
            throw new PaymentGatewayException('No Midtrans transaction has been started for this payment.');
        }

        $payload = $this->gateway->fetchTransactionStatus($attempt->order_id);

        if (($payload['order_id'] ?? null) !== $attempt->order_id) {
            throw new PaymentGatewayException('Midtrans returned a status for a different order.');
        }

        $this->notifications->assertPayloadSignature($payload);
        $this->notifications->assertMerchant($payload);
        $this->notifications->assertCurrency($payload);
        $this->notifications->applyVerifiedPayload($attempt, $payload);

        return $payment->refresh();
    }

    /**
     * Build the Snap payload. All amounts are whole rupiah and the gross
     * amount is derived from the very same item list, so
     * sum(price × quantity) always equals gross_amount.
     *
     * @return array<string, mixed>
     */
    public function buildSnapParams(string $orderId, Payment $payment, Booking $booking): array
    {
        $nights = max(1, (int) $booking->total_nights);
        $nightlyPrice = Money::toInteger($booking->nightly_price);
        $cleaningFee = Money::toInteger($booking->cleaning_fee);
        $serviceFee = Money::toInteger($booking->service_fee);

        $items = [
            [
                'id' => 'NIGHTLY',
                'price' => $nightlyPrice,
                'quantity' => $nights,
                'name' => Str::limit($booking->cabin->name.' nightly rate', 50),
            ],
            [
                'id' => 'CLEANING',
                'price' => $cleaningFee,
                'quantity' => 1,
                'name' => 'Cleaning fee',
            ],
            [
                'id' => 'SERVICE',
                'price' => $serviceFee,
                'quantity' => 1,
                'name' => 'WoodNest concierge fee',
            ],
        ];

        $itemsTotal = 0;
        foreach ($items as $item) {
            $itemsTotal += $item['price'] * $item['quantity'];
        }

        $bookingTotal = Money::toInteger($booking->total_amount);

        if ($itemsTotal !== $bookingTotal) {
            throw new PaymentGatewayException(
                "Snap item total ({$itemsTotal}) does not match the booking total ({$bookingTotal}) for booking {$booking->booking_code}."
            );
        }

        if ($itemsTotal <= 0) {
            throw new PaymentGatewayException(
                "Booking {$booking->booking_code} has a non-positive total amount."
            );
        }

        return [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $itemsTotal,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => Str::limit((string) $booking->user->name, 50),
                'email' => (string) $booking->user->email,
                'phone' => (string) ($booking->user->phone ?? ''),
            ],
            'callbacks' => [
                'finish' => route('payments.status', ['booking' => $booking->booking_code]),
            ],
            'expiry' => [
                'unit' => 'hours',
                'duration' => self::EXPIRY_HOURS,
            ],
            'custom_field1' => $booking->booking_code,
        ];
    }
}
