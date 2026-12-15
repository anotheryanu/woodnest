<?php

namespace Tests\Feature;

use App\Contracts\MidtransGateway;
use App\Exceptions\Midtrans\PaymentGatewayException;
use App\Livewire\MyBookings;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\Payment;
use App\Models\PaymentAttempt;
use App\Models\User;
use App\Services\Midtrans\PaymentService;
use App\Support\Money;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Support\FakeMidtransGateway;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    private const SIGNATURE_SECRET = 'test-signature-secret';

    private const MERCHANT_ID = 'M-WOODNEST-TEST';

    /** 3 nights × Rp1.000.000 + Rp150.000 cleaning + Rp45.000 service */
    private const NIGHTLY = 1_000_000;

    private const CLEANING = 150_000;

    private const SERVICE = 45_000;

    private const TOTAL = 3_195_000;

    private FakeMidtransGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.client_key' => 'SB-Mid-client-test',
            'services.midtrans.signature_secret_key' => self::SIGNATURE_SECRET,
            'services.midtrans.merchant_id' => self::MERCHANT_ID,
            'services.midtrans.currency' => 'IDR',
            'services.midtrans.is_production' => false,
        ]);

        $this->gateway = new FakeMidtransGateway;
        $this->app->instance(MidtransGateway::class, $this->gateway);
    }

    private function bookingFor(User $user, array $attributes = []): Booking
    {
        $cabin = Cabin::factory()->create([
            'price_per_night' => self::NIGHTLY,
            'cleaning_fee' => self::CLEANING,
            'is_active' => true,
        ]);

        return Booking::factory()->create(array_merge([
            'user_id' => $user->id,
            'cabin_id' => $cabin->id,
            'status' => Booking::STATUS_PENDING,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addDays(13)->toDateString(),
            'total_nights' => 3,
            'guests_count' => 2,
            'nightly_price' => self::NIGHTLY,
            'cleaning_fee' => self::CLEANING,
            'service_fee' => self::SERVICE,
            'total_amount' => self::TOTAL,
        ], $attributes));
    }

    private function attemptFor(Booking $booking, array $attributes = []): PaymentAttempt
    {
        $payment = $booking->payment()->first() ?? Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'midtrans_snap',
            'amount' => $booking->total_amount,
            'status' => Payment::STATUS_PENDING,
        ]);

        $number = ((int) $payment->attempts()->max('attempt_number')) + 1;

        return $payment->attempts()->create(array_merge([
            'attempt_number' => $number,
            'order_id' => $payment->payment_reference.'-'.$number,
            'status' => PaymentAttempt::STATUS_PENDING,
            'gross_amount' => $booking->total_amount,
            'currency' => 'IDR',
            'snap_token' => 'snap-token-test',
            'expires_at' => now()->addDay(),
        ], $attributes));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function notification(PaymentAttempt $attempt, array $overrides = []): array
    {
        $payload = array_merge([
            'order_id' => $attempt->order_id,
            'status_code' => '200',
            'gross_amount' => (string) $attempt->gross_amount,
            'currency' => 'IDR',
            'merchant_id' => self::MERCHANT_ID,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'transaction_id' => 'txn-0001',
            'payment_type' => 'bank_transfer',
            'expiry_time' => now()->addHours(24)->format('Y-m-d H:i:s'),
        ], $overrides);

        if (! array_key_exists('signature_key', $overrides)) {
            $payload['signature_key'] = hash(
                'sha512',
                $payload['order_id'].$payload['status_code'].$payload['gross_amount'].self::SIGNATURE_SECRET
            );
        }

        return $payload;
    }

    // ---------------------------------------------------------------------
    // Money formatting
    // ---------------------------------------------------------------------

    public function test_rupiah_formatting_uses_thousands_separator_and_no_decimals(): void
    {
        $this->assertSame('Rp1.500.000', Money::format(1_500_000));
        $this->assertSame('Rp0', Money::format(0));
        $this->assertSame('Rp295', Money::format('295.00'));
        $this->assertSame(1_500_000, Money::parse('Rp 1.500.000'));
        $this->assertSame(1_500_000, Money::toInteger('1500000.00'));
    }

    public function test_catalog_and_detail_pages_show_prices_in_rupiah(): void
    {
        $this->bookingFor(User::factory()->create());

        $this->get(route('cabins.index'))
            ->assertOk()
            ->assertSee('Rp1.000.000')
            ->assertDontSee('$1,000,000');
    }

    // ---------------------------------------------------------------------
    // Access control
    // ---------------------------------------------------------------------

    public function test_guest_is_redirected_to_login(): void
    {
        $booking = $this->bookingFor(User::factory()->create());

        $this->get(route('payments.show', ['booking' => $booking->booking_code]))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_open_another_users_payment_page(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->get(route('payments.show', ['booking' => $booking->booking_code]))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->post(route('payments.sync', ['booking' => $booking->booking_code]))
            ->assertNotFound();
    }

    // ---------------------------------------------------------------------
    // Snap payload, order id and token reuse
    // ---------------------------------------------------------------------

    public function test_payment_page_sends_integer_idr_gross_amount_matching_items(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);

        $this->actingAs($user)
            ->get(route('payments.show', ['booking' => $booking->booking_code]))
            ->assertOk()
            ->assertSee('Rp3.195.000');

        $payment = $booking->fresh()->payment;
        $this->assertNotNull($payment);
        $this->assertSame(self::TOTAL, $payment->amount);

        $attempt = $payment->latestAttempt();
        $this->assertNotNull($attempt);
        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->status);
        $this->assertSame(self::TOTAL, $attempt->gross_amount);
        $this->assertSame('IDR', $attempt->currency);

        $params = $this->gateway->lastSnapParams;

        $this->assertSame($attempt->order_id, $params['transaction_details']['order_id']);
        $this->assertIsInt($params['transaction_details']['gross_amount']);
        $this->assertSame(self::TOTAL, $params['transaction_details']['gross_amount']);

        $itemsTotal = 0;
        foreach ($params['item_details'] as $item) {
            $this->assertIsInt($item['price']);
            $itemsTotal += $item['price'] * $item['quantity'];
        }

        $this->assertSame($params['transaction_details']['gross_amount'], $itemsTotal);
    }

    public function test_reopening_the_payment_page_reuses_the_same_snap_token(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);

        $this->actingAs($user)->get(route('payments.show', ['booking' => $booking->booking_code]))->assertOk();
        $firstOrderId = $this->gateway->snapOrderIds[0] ?? null;

        $this->actingAs($user)->get(route('payments.show', ['booking' => $booking->booking_code]))->assertOk();

        $this->assertSame(1, $this->gateway->snapCalls, 'Snap must not be called again while the token is valid.');
        $this->assertSame($firstOrderId, $this->gateway->snapOrderIds[0] ?? null);
        $this->assertSame(1, $booking->fresh()->payment->attempts()->count());
    }

    public function test_failed_attempt_retry_uses_a_new_order_id(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);

        $this->actingAs($user)->get(route('payments.show', ['booking' => $booking->booking_code]))->assertOk();
        $firstAttempt = $booking->fresh()->payment->latestAttempt();
        $this->assertNotNull($firstAttempt);

        $this->postJson(route('payments.notification'), $this->notification($firstAttempt, [
            'transaction_status' => 'deny',
            'status_code' => '202',
        ]))->assertOk();

        $this->assertSame(PaymentAttempt::STATUS_FAILED, $firstAttempt->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);

        $this->actingAs($user)->get(route('payments.show', ['booking' => $booking->booking_code]))->assertOk();

        $payment = $booking->fresh()->payment;
        $this->assertSame(2, $payment->attempts()->count());
        $secondAttempt = $payment->latestAttempt();
        $this->assertNotNull($secondAttempt);
        $this->assertNotSame($firstAttempt->order_id, $secondAttempt->order_id);
        $this->assertSame(2, $this->gateway->snapCalls);
    }

    public function test_expired_token_is_replaced_with_a_new_attempt(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);

        $this->actingAs($user)->get(route('payments.show', ['booking' => $booking->booking_code]))->assertOk();

        $attempt = $booking->fresh()->payment->latestAttempt();
        $this->assertNotNull($attempt);
        $attempt->forceFill(['expires_at' => now()->subMinute()])->save();

        $this->actingAs($user)->get(route('payments.show', ['booking' => $booking->booking_code]))->assertOk();

        $payment = $booking->fresh()->payment;
        $this->assertSame(2, $payment->attempts()->count());
        $this->assertSame(PaymentAttempt::STATUS_EXPIRED, $attempt->fresh()->status);
    }

    public function test_concurrent_payment_creation_cannot_create_two_payments(): void
    {
        $booking = $this->bookingFor(User::factory()->create());

        $service = $this->app->make(PaymentService::class);
        $first = $service->ensurePayment($booking);
        $second = $service->ensurePayment($booking->fresh());

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, $booking->payment()->count());

        $this->expectException(UniqueConstraintViolationException::class);

        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'midtrans_snap',
            'amount' => self::TOTAL,
            'status' => Payment::STATUS_PENDING,
        ]);
    }

    // ---------------------------------------------------------------------
    // Webhook: signature, merchant, currency, payload
    // ---------------------------------------------------------------------

    public function test_valid_settlement_confirms_the_booking(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt))
            ->assertOk()
            ->assertJsonPath('status', PaymentAttempt::STATUS_PAID);

        $this->assertSame(PaymentAttempt::STATUS_PAID, $attempt->fresh()->status);
        $this->assertNotNull($attempt->fresh()->paid_at);
        $this->assertSame(Payment::STATUS_PAID, $booking->fresh()->payment->status);
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_notification_with_invalid_signature_is_rejected(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'signature_key' => str_repeat('a', 128),
        ]))->assertForbidden();

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_notification_with_wrong_merchant_is_rejected(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'merchant_id' => 'M-SOMEONE-ELSE',
        ]))->assertForbidden();

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
    }

    public function test_notification_with_non_idr_currency_is_rejected(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'currency' => 'USD',
        ]))->assertStatus(422);

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
    }

    public function test_malformed_payload_is_rejected_before_casting(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), [
            'order_id' => ['not', 'a', 'string'],
            'status_code' => '200',
            'gross_amount' => (string) self::TOTAL,
            'signature_key' => 'whatever',
        ])->assertStatus(422);
    }

    public function test_notification_with_mismatched_amount_is_rejected(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'gross_amount' => '1000',
        ]))->assertStatus(422);

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
    }

    public function test_notification_for_unknown_order_is_rejected(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'order_id' => 'PAY-UNKNOWN-ORDER-9',
        ]))->assertNotFound();
    }

    public function test_missing_signature_secret_blocks_webhook_processing(): void
    {
        config(['services.midtrans.signature_secret_key' => '']);

        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt))
            ->assertStatus(503);

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
    }

    public function test_missing_merchant_id_blocks_payment_page_and_creates_no_payment(): void
    {
        config(['services.midtrans.merchant_id' => '']);

        $user = User::factory()->create();
        $booking = $this->bookingFor($user);

        $this->actingAs($user)
            ->get(route('payments.show', ['booking' => $booking->booking_code]))
            ->assertRedirect(route('bookings.index'));

        $this->assertSame(0, $this->gateway->snapCalls);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_missing_merchant_id_rejects_webhook(): void
    {
        config(['services.midtrans.merchant_id' => '']);

        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt))
            ->assertStatus(503);

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_missing_merchant_id_blocks_status_synchronisation(): void
    {
        config(['services.midtrans.merchant_id' => '']);

        $user = User::factory()->create();
        $booking = $this->bookingFor($user);
        $attempt = $this->attemptFor($booking);

        $this->gateway->statusResponse = $this->notification($attempt);

        $this->actingAs($user)
            ->post(route('payments.sync', ['booking' => $booking->booking_code]))
            ->assertRedirect(route('payments.status', ['booking' => $booking->booking_code]));

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    // ---------------------------------------------------------------------
    // Webhook: state machine
    // ---------------------------------------------------------------------

    public function test_duplicate_notifications_are_idempotent(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);
        $payload = $this->notification($attempt);

        $this->postJson(route('payments.notification'), $payload)->assertOk();
        $paidAt = $attempt->fresh()->paid_at;

        $this->travel(5)->minutes();

        $this->postJson(route('payments.notification'), $payload)->assertOk();

        $this->assertSame(1, $booking->payment->attempts()->count());
        $this->assertSame(PaymentAttempt::STATUS_PAID, $attempt->fresh()->status);
        $this->assertSame($paidAt?->toDateTimeString(), $attempt->fresh()->paid_at?->toDateTimeString());
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_paid_attempt_is_never_downgraded(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt))->assertOk();

        foreach ([
            ['transaction_status' => 'pending', 'status_code' => '201'],
            ['transaction_status' => 'expire', 'status_code' => '407'],
            ['transaction_status' => 'failure', 'status_code' => '202'],
        ] as $overrides) {
            $this->postJson(route('payments.notification'), $this->notification($attempt, $overrides))->assertOk();
        }

        $this->assertSame(PaymentAttempt::STATUS_PAID, $attempt->fresh()->status);
        $this->assertSame(Payment::STATUS_PAID, $booking->fresh()->payment->status);
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_expired_payment_cancels_the_booking_and_frees_the_dates(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);
        $cabin = $booking->cabin;
        $this->assertNotNull($cabin);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'transaction_status' => 'expire',
            'status_code' => '407',
        ]))->assertOk();

        $this->assertSame(PaymentAttempt::STATUS_EXPIRED, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
        $this->assertTrue($cabin->fresh()->isAvailableForDates(
            $booking->check_in_date->toDateString(),
            $booking->check_out_date->toDateString()
        ));
    }

    public function test_failed_payment_keeps_the_booking_pending(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'transaction_status' => 'deny',
            'status_code' => '202',
        ]))->assertOk();

        $this->assertSame(PaymentAttempt::STATUS_FAILED, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_fraud_challenge_capture_does_not_confirm_the_booking(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'transaction_status' => 'capture',
            'fraud_status' => 'challenge',
        ]))->assertOk();

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_late_settlement_after_cancellation_is_flagged_for_refund(): void
    {
        $booking = $this->bookingFor(User::factory()->create(), [
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now()->subDay(),
            'cancellation_reason' => 'Cancelled by guest via My Bookings.',
        ]);
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt))->assertOk();

        $payment = $booking->fresh()->payment;

        $this->assertSame(PaymentAttempt::STATUS_PAID, $attempt->fresh()->status);
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertTrue($payment->refund_required);
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    public function test_stale_attempt_notification_does_not_override_newer_attempt(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $first = $this->attemptFor($booking, ['status' => PaymentAttempt::STATUS_FAILED]);
        $second = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($first, [
            'transaction_status' => 'pending',
            'status_code' => '201',
        ]))->assertOk();

        $payment = $booking->fresh()->payment;

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $first->fresh()->status);
        $this->assertSame(PaymentAttempt::STATUS_PENDING, $second->fresh()->status);
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
    }

    public function test_webhook_stores_no_pii(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt, [
            'customer_details' => [
                'first_name' => 'Ayu',
                'email' => 'ayu@example.com',
                'phone' => '08123456789',
            ],
            'va_numbers' => [['bank' => 'bca', 'va_number' => '1234567890']],
        ]))->assertOk();

        $details = $booking->fresh()->payment->payment_details;
        $encoded = json_encode($details);

        $this->assertIsArray($details);
        $this->assertStringNotContainsString('ayu@example.com', (string) $encoded);
        $this->assertStringNotContainsString('1234567890', (string) $encoded);
        $this->assertSame('IDR', $details['last_notification']['currency'] ?? null);
    }

    // ---------------------------------------------------------------------
    // Status page and sync
    // ---------------------------------------------------------------------

    public function test_status_page_reads_our_database_not_the_query_string(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);
        $this->attemptFor($booking);

        $this->actingAs($user)
            ->get(route('payments.status', ['booking' => $booking->booking_code]).'?status=paid')
            ->assertOk()
            ->assertSee('Awaiting Payment')
            ->assertDontSee('Payment Received');
    }

    public function test_sync_uses_midtrans_status_and_applies_valid_signature(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);
        $attempt = $this->attemptFor($booking);

        $this->gateway->statusResponse = $this->notification($attempt);

        $this->actingAs($user)
            ->post(route('payments.sync', ['booking' => $booking->booking_code]))
            ->assertRedirect(route('payments.status', ['booking' => $booking->booking_code]));

        $this->assertSame([$attempt->order_id], $this->gateway->statusOrderIds);
        $this->assertSame(PaymentAttempt::STATUS_PAID, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_sync_rejects_a_status_payload_with_invalid_signature(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);
        $attempt = $this->attemptFor($booking);

        $this->gateway->statusResponse = $this->notification($attempt, [
            'signature_key' => str_repeat('b', 128),
        ]);

        $this->actingAs($user)
            ->post(route('payments.sync', ['booking' => $booking->booking_code]))
            ->assertRedirect(route('payments.status', ['booking' => $booking->booking_code]));

        $this->assertSame(PaymentAttempt::STATUS_PENDING, $attempt->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    // ---------------------------------------------------------------------
    // Interactions with existing features
    // ---------------------------------------------------------------------

    public function test_paid_booking_can_no_longer_be_cancelled_by_the_guest(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);
        $attempt = $this->attemptFor($booking);

        $this->postJson(route('payments.notification'), $this->notification($attempt))->assertOk();

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->call('cancelBooking', $booking->id)
            ->assertHasErrors('cancellation');

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_payment_service_refuses_a_new_attempt_for_a_paid_payment(): void
    {
        $booking = $this->bookingFor(User::factory()->create());
        $payment = $this->attemptFor($booking)->payment;
        $payment->forceFill(['status' => Payment::STATUS_PAID, 'paid_at' => now()])->save();

        $service = $this->app->make(PaymentService::class);

        $this->expectException(PaymentGatewayException::class);

        $service->ensurePayableAttempt($payment->fresh());
    }

    public function test_legacy_mark_as_paid_is_guarded_against_cancelled_bookings(): void
    {
        $booking = $this->bookingFor(User::factory()->create(), [
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now()->subDay(),
        ]);
        $attempt = $this->attemptFor($booking);

        $attempt->payment->markAsPaid();

        $this->assertSame(Payment::STATUS_PENDING, $attempt->payment->fresh()->status);
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }
}
