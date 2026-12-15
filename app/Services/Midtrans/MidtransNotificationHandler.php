<?php

namespace App\Services\Midtrans;

use App\Exceptions\Midtrans\AmountMismatchException;
use App\Exceptions\Midtrans\CurrencyMismatchException;
use App\Exceptions\Midtrans\InvalidPayloadException;
use App\Exceptions\Midtrans\InvalidSignatureException;
use App\Exceptions\Midtrans\MerchantMismatchException;
use App\Exceptions\Midtrans\MidtransConfigurationException;
use App\Exceptions\Midtrans\UnknownOrderException;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Support\Money;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Verifies Midtrans notifications and applies their outcome to the matching
 * payment attempt, its payment and its booking.
 *
 * All writes are guarded so that:
 *  - a paid payment can never be downgraded,
 *  - repeated notifications have no additional side effects,
 *  - a settlement for a cancelled booking is flagged for refund instead of
 *    silently resurrecting the booking,
 *  - a stale attempt never overwrites the state of a newer attempt.
 */
class MidtransNotificationHandler
{
    /**
     * Notification fields worth keeping for audit. Deliberately excludes
     * customer_details, va_numbers, masked_card and other PII.
     *
     * @var list<string>
     */
    private const STORED_FIELDS = [
        'order_id',
        'transaction_id',
        'transaction_status',
        'fraud_status',
        'status_code',
        'gross_amount',
        'currency',
        'merchant_id',
        'payment_type',
        'transaction_time',
        'settlement_time',
        'expiry_time',
    ];

    /**
     * Fields this application actually reads. Midtrans also sends nested
     * objects (customer_details, va_numbers) which are ignored on purpose.
     *
     * @var list<string>
     */
    private const CONSUMED_FIELDS = [
        'order_id',
        'status_code',
        'gross_amount',
        'signature_key',
        'currency',
        'merchant_id',
        'transaction_status',
        'fraud_status',
        'transaction_id',
        'payment_type',
        'transaction_time',
        'settlement_time',
        'expiry_time',
    ];

    /**
     * @var list<string>
     */
    private const REQUIRED_SCALAR_FIELDS = [
        'order_id',
        'status_code',
        'gross_amount',
        'signature_key',
    ];

    /**
     * Handle an incoming webhook payload.
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws InvalidPayloadException
     * @throws InvalidSignatureException
     * @throws MerchantMismatchException
     * @throws CurrencyMismatchException
     * @throws UnknownOrderException
     * @throws AmountMismatchException
     * @throws MidtransConfigurationException
     */
    public function handleWebhook(array $payload): PaymentAttempt
    {
        $this->assertScalarPayload($payload);
        $this->assertPayloadSignature($payload);
        $this->assertMerchant($payload);
        $this->assertCurrency($payload);

        $orderId = (string) $payload['order_id'];
        $grossAmount = (string) $payload['gross_amount'];

        $attempt = PaymentAttempt::with('payment')
            ->where('order_id', $orderId)
            ->first();

        if (! $attempt instanceof PaymentAttempt) {
            throw new UnknownOrderException("Unknown Midtrans order_id [{$orderId}].");
        }

        if (! $this->amountMatches($attempt, $grossAmount)) {
            throw new AmountMismatchException(
                "Notification amount [{$grossAmount}] does not match attempt [{$orderId}]."
            );
        }

        return $this->applyVerifiedPayload($attempt, $payload);
    }

    /**
     * Reject payloads where a field is an array/object instead of a scalar,
     * so nothing unexpected is ever cast into a string.
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws InvalidPayloadException
     */
    public function assertScalarPayload(array $payload): void
    {
        foreach (self::CONSUMED_FIELDS as $field) {
            if (! array_key_exists($field, $payload)) {
                continue;
            }

            $value = $payload[$field];

            if ($value !== null && ! is_scalar($value)) {
                throw new InvalidPayloadException("Notification field [{$field}] must be a scalar value.");
            }
        }

        foreach (self::REQUIRED_SCALAR_FIELDS as $field) {
            if (! isset($payload[$field]) || trim((string) $payload[$field]) === '') {
                throw new InvalidPayloadException("Notification is missing required field [{$field}].");
            }
        }
    }

    /**
     * Validate the SHA512 signature using the Signature Secret Key
     * (never the server key).
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws InvalidSignatureException
     * @throws MidtransConfigurationException
     */
    public function assertPayloadSignature(array $payload): void
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signature === '') {
            throw new InvalidSignatureException('Notification is missing signature fields.');
        }

        $secret = trim((string) config('services.midtrans.signature_secret_key'));

        if ($secret === '') {
            throw new MidtransConfigurationException('MIDTRANS_SIGNATURE_SECRET_KEY is not configured.');
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$secret);

        if (! hash_equals($expected, strtolower($signature))) {
            throw new InvalidSignatureException('Notification signature does not match.');
        }
    }

    /**
     * Make sure the notification belongs to this merchant account.
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws MerchantMismatchException
     * @throws MidtransConfigurationException
     */
    public function assertMerchant(array $payload): void
    {
        $expected = trim((string) config('services.midtrans.merchant_id'));

        if ($expected === '') {
            throw new MidtransConfigurationException(
                'MIDTRANS_MERCHANT_ID is not configured. Notifications are rejected until merchant validation is possible.'
            );
        }

        $actual = trim((string) ($payload['merchant_id'] ?? ''));

        if ($actual === '' || ! hash_equals($expected, $actual)) {
            throw new MerchantMismatchException('Notification merchant_id does not match this account.');
        }
    }

    /**
     * WoodNest only transacts in IDR.
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws CurrencyMismatchException
     */
    public function assertCurrency(array $payload): void
    {
        $expected = strtoupper((string) config('services.midtrans.currency', Money::CURRENCY));
        $actual = strtoupper(trim((string) ($payload['currency'] ?? '')));

        if ($actual === '' || $actual !== $expected) {
            throw new CurrencyMismatchException(
                "Notification currency [{$actual}] is not supported; expected [{$expected}]."
            );
        }
    }

    /**
     * Apply a payload whose signature has already been verified.
     *
     * @param  array<string, mixed>  $payload
     */
    public function applyVerifiedPayload(PaymentAttempt $attempt, array $payload): PaymentAttempt
    {
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? 'accept'));
        $newStatus = $this->mapStatus($transactionStatus, $fraudStatus);

        if ($newStatus === null) {
            Log::warning('Midtrans notification with an unmapped transaction_status', [
                'order_id' => $attempt->order_id,
                'transaction_status' => $transactionStatus,
            ]);

            return $attempt;
        }

        return DB::transaction(function () use ($attempt, $payload, $newStatus, $fraudStatus): PaymentAttempt {
            $attemptAttributes = [
                'status' => $newStatus,
                'midtrans_transaction_id' => $this->stringOrNull($payload['transaction_id'] ?? null),
                'payment_type' => $this->stringOrNull($payload['payment_type'] ?? null),
                'fraud_status' => $fraudStatus !== '' ? $fraudStatus : null,
                'expires_at' => $this->parseExpiry($payload['expiry_time'] ?? null),
            ];

            if ($newStatus === PaymentAttempt::STATUS_PAID && $attempt->paid_at === null) {
                $attemptAttributes['paid_at'] = now();
            }

            // Conditional update: a paid attempt is terminal and can never be
            // downgraded. This works on SQLite, where SELECT ... FOR UPDATE is
            // a no-op, because the guard lives in the WHERE clause itself.
            $affected = PaymentAttempt::query()
                ->whereKey($attempt->getKey())
                ->where('status', '!=', PaymentAttempt::STATUS_PAID)
                ->update($attemptAttributes);

            if ($affected === 0) {
                return $attempt->refresh();
            }

            $fresh = $attempt->refresh();

            $this->syncPayment($fresh, $newStatus, $payload);
            $this->syncBooking($fresh->payment, $newStatus);

            return $fresh;
        });
    }

    /**
     * Update the payment aggregate, unless a newer attempt owns the state.
     *
     * @param  array<string, mixed>  $payload
     */
    private function syncPayment(PaymentAttempt $attempt, string $attemptStatus, array $payload): void
    {
        $payment = $attempt->payment;

        if ($payment->isPaid()) {
            return;
        }

        $latestNumber = (int) $payment->attempts()->max('attempt_number');
        $isLatestAttempt = $latestNumber === $attempt->attempt_number;

        if (! $isLatestAttempt && $attemptStatus !== PaymentAttempt::STATUS_PAID) {
            return;
        }

        $refundRequired = $attemptStatus === PaymentAttempt::STATUS_PAID
            && $payment->booking->status === Booking::STATUS_CANCELLED;

        $attributes = [
            'status' => $attemptStatus,
            'payment_details' => json_encode($this->storedDetails($payment, $payload), JSON_THROW_ON_ERROR),
        ];

        if ($isLatestAttempt) {
            $attributes['transaction_id'] = $attempt->midtrans_transaction_id;
            $attributes['payment_type'] = $attempt->payment_type;
            $attributes['fraud_status'] = $attempt->fraud_status;
            $attributes['expires_at'] = $attempt->expires_at;
        }

        if ($attemptStatus === PaymentAttempt::STATUS_PAID) {
            $attributes['paid_at'] = $payment->paid_at ?? now();
            $attributes['refund_required'] = $refundRequired;
        }

        Payment::query()
            ->whereKey($payment->getKey())
            ->where('status', '!=', Payment::STATUS_PAID)
            ->update($attributes);
    }

    /**
     * Keep the booking in step with its payment.
     */
    private function syncBooking(Payment $payment, string $paymentStatus): void
    {
        $booking = $payment->booking;

        if ($paymentStatus === PaymentAttempt::STATUS_PAID) {
            if ($booking->status === Booking::STATUS_CANCELLED) {
                Log::warning('Midtrans settled a payment for an already cancelled booking; flagged for refund.', [
                    'booking_code' => $booking->booking_code,
                    'payment_reference' => $payment->payment_reference,
                ]);

                return;
            }

            if ($booking->status !== Booking::STATUS_CONFIRMED) {
                $booking->update(['status' => Booking::STATUS_CONFIRMED]);
            }

            return;
        }

        if ($paymentStatus === PaymentAttempt::STATUS_EXPIRED) {
            if (in_array($booking->status, [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED], true)) {
                $booking->update([
                    'status' => Booking::STATUS_CANCELLED,
                    'cancelled_at' => now(),
                    'cancellation_reason' => 'Payment expired before completion.',
                ]);
            }
        }
    }

    /**
     * Translate Midtrans transaction states into our attempt statuses.
     */
    private function mapStatus(string $transactionStatus, string $fraudStatus): ?string
    {
        return match (true) {
            $transactionStatus === 'settlement' => PaymentAttempt::STATUS_PAID,
            $transactionStatus === 'capture' && $fraudStatus === 'accept' => PaymentAttempt::STATUS_PAID,
            // Fraud challenge: keep waiting, the booking must not be confirmed.
            $transactionStatus === 'capture' => PaymentAttempt::STATUS_PENDING,
            $transactionStatus === 'pending' => PaymentAttempt::STATUS_PENDING,
            in_array($transactionStatus, ['deny', 'cancel', 'failure'], true) => PaymentAttempt::STATUS_FAILED,
            $transactionStatus === 'expire' => PaymentAttempt::STATUS_EXPIRED,
            default => null,
        };
    }

    private function amountMatches(PaymentAttempt $attempt, string $grossAmount): bool
    {
        if (! is_numeric($grossAmount)) {
            return false;
        }

        return Money::toInteger($grossAmount) === $attempt->gross_amount
            && $attempt->gross_amount === Money::toInteger($attempt->payment->amount);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function storedDetails(Payment $payment, array $payload): array
    {
        $existing = is_array($payment->payment_details) ? $payment->payment_details : [];
        $history = is_array($existing['history'] ?? null) ? $existing['history'] : [];

        $history[] = [
            'order_id' => $payload['order_id'] ?? null,
            'transaction_status' => $payload['transaction_status'] ?? null,
            'fraud_status' => $payload['fraud_status'] ?? null,
            'status_code' => $payload['status_code'] ?? null,
            'gross_amount' => $payload['gross_amount'] ?? null,
            'currency' => $payload['currency'] ?? null,
            'received_at' => now()->toIso8601String(),
        ];

        return [
            'last_notification' => Arr::only($payload, self::STORED_FIELDS),
            'history' => array_slice($history, -10),
        ];
    }

    private function parseExpiry(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function stringOrNull(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }
}
