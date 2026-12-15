<?php

namespace App\Http\Controllers;

use App\Exceptions\Midtrans\CurrencyMismatchException;
use App\Exceptions\Midtrans\InvalidSignatureException;
use App\Exceptions\Midtrans\MerchantMismatchException;
use App\Exceptions\Midtrans\MidtransConfigurationException;
use App\Exceptions\Midtrans\PaymentGatewayException;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Midtrans\MidtransConfigurator;
use App\Services\Midtrans\PaymentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments) {}

    /**
     * Show the Snap payment page for one of the guest's own bookings.
     */
    public function show(Request $request, Booking $booking): View|RedirectResponse
    {
        $this->authorizeBooking($request, $booking);

        if ($booking->is_demo) {
            return redirect()
                ->route('bookings.index')
                ->withErrors(['payment' => 'This booking is archived demo data and cannot be paid.']);
        }

        if ($booking->hasPaidPayment()) {
            return redirect()
                ->route('payments.status', ['booking' => $booking->booking_code])
                ->with('payment_status', 'This booking is already paid.');
        }

        if (! $booking->hasOutstandingPayment()) {
            return redirect()
                ->route('bookings.index')
                ->with('booking_status', 'This booking can no longer be paid online.');
        }

        try {
            MidtransConfigurator::assertReady();

            $payment = $this->payments->ensurePayment($booking);
            $attempt = $this->payments->ensurePayableAttempt($payment);
        } catch (PaymentGatewayException|MidtransConfigurationException $exception) {
            Log::error('Unable to start a Midtrans payment', [
                'booking_code' => $booking->booking_code,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('bookings.index')
                ->withErrors(['payment' => 'We could not start the payment right now. Please try again in a moment.']);
        }

        return view('payments.show', [
            'booking' => $booking,
            'payment' => $payment->refresh(),
            'attempt' => $attempt,
            'clientKey' => (string) config('services.midtrans.client_key'),
            'snapScriptUrl' => MidtransConfigurator::snapScriptUrl(),
        ]);
    }

    /**
     * Show the payment status page. Status is always read from our own
     * database, never inferred from the fact that the guest came back.
     */
    public function status(Request $request, Booking $booking): View|RedirectResponse
    {
        $this->authorizeBooking($request, $booking);

        if ($booking->is_demo) {
            return redirect()
                ->route('bookings.index')
                ->withErrors(['payment' => 'This booking is archived demo data.']);
        }

        $payment = $booking->payment()->first();

        return view('payments.status', [
            'booking' => $booking,
            'payment' => $payment,
            'attempt' => $payment?->latestAttempt(),
        ]);
    }

    /**
     * Reconcile the payment with Midtrans on demand (server side).
     */
    public function sync(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeBooking($request, $booking);

        if ($booking->is_demo) {
            return redirect()
                ->route('bookings.index')
                ->withErrors(['payment' => 'This booking is archived demo data.']);
        }

        $payment = $booking->payment()->first();

        if (! $payment instanceof Payment) {
            return redirect()
                ->route('payments.status', ['booking' => $booking->booking_code])
                ->withErrors(['payment' => 'No payment has been started for this booking yet.']);
        }

        try {
            $payment = $this->payments->syncStatus($payment);
        } catch (InvalidSignatureException $exception) {
            Log::error('Midtrans status payload failed signature verification', [
                'payment_reference' => $payment->payment_reference,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('payments.status', ['booking' => $booking->booking_code])
                ->withErrors(['payment' => 'The payment provider response could not be verified. Nothing was changed.']);
        } catch (MerchantMismatchException|CurrencyMismatchException $exception) {
            Log::error('Midtrans status payload failed merchant or currency validation', [
                'payment_reference' => $payment->payment_reference,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('payments.status', ['booking' => $booking->booking_code])
                ->withErrors(['payment' => 'The payment provider response did not match this merchant. Nothing was changed.']);
        } catch (PaymentGatewayException|MidtransConfigurationException $exception) {
            Log::error('Unable to reconcile the Midtrans payment status', [
                'payment_reference' => $payment->payment_reference,
                'message' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('payments.status', ['booking' => $booking->booking_code])
                ->withErrors(['payment' => 'We could not reach the payment provider. Please try again shortly.']);
        }

        return redirect()
            ->route('payments.status', ['booking' => $booking->booking_code])
            ->with('payment_status', 'Payment status refreshed from Midtrans.');
    }

    private function authorizeBooking(Request $request, Booking $booking): void
    {
        abort_unless($request->user()?->id === $booking->user_id, 404);
    }
}
