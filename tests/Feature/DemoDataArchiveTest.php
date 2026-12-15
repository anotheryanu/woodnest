<?php

namespace Tests\Feature;

use App\Livewire\MyBookings;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DemoDataArchiveTest extends TestCase
{
    use RefreshDatabase;

    private function booking(User $user, array $attributes = []): Booking
    {
        $cabin = Cabin::factory()->create(['is_active' => true]);

        return Booking::factory()->create(array_merge([
            'user_id' => $user->id,
            'cabin_id' => $cabin->id,
            'status' => Booking::STATUS_COMPLETED,
            'check_in_date' => now()->subDays(20)->toDateString(),
            'check_out_date' => now()->subDays(17)->toDateString(),
            'total_nights' => 3,
            'nightly_price' => 340,
            'cleaning_fee' => 75,
            'service_fee' => 45,
            'total_amount' => 1140,
        ], $attributes));
    }

    private function payment(Booking $booking, array $attributes = []): Payment
    {
        return Payment::create(array_merge([
            'booking_id' => $booking->id,
            'payment_method' => 'credit_card',
            'amount' => $booking->total_amount,
            'status' => Payment::STATUS_PAID,
            'paid_at' => now()->subDays(18),
            'transaction_id' => null,
        ], $attributes));
    }

    public function test_command_flags_only_seeded_demo_bookings(): void
    {
        $user = User::factory()->create();

        $demoBooking = $this->booking($user);
        $this->payment($demoBooking);

        $realBooking = $this->booking($user);
        $this->payment($realBooking, ['transaction_id' => 'midtrans-txn-1']);

        $pendingBooking = $this->booking($user, ['status' => Booking::STATUS_PENDING]);
        $this->payment($pendingBooking, ['status' => Payment::STATUS_PENDING, 'paid_at' => null]);

        $this->artisan('woodnest:archive-demo-data')
            ->expectsOutputToContain('Archived 1 demo booking')
            ->assertSuccessful();

        $this->assertTrue($demoBooking->fresh()->is_demo);
        $this->assertTrue($demoBooking->fresh()->payment->is_demo);

        $this->assertFalse($realBooking->fresh()->is_demo);
        $this->assertFalse($realBooking->fresh()->payment->is_demo);

        $this->assertFalse($pendingBooking->fresh()->is_demo);

        // Historical amounts are untouched.
        $this->assertSame(1140, $demoBooking->fresh()->total_amount);
        $this->assertSame(1140, $demoBooking->fresh()->payment->amount);
    }

    public function test_command_is_idempotent(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user);
        $this->payment($booking);

        $this->artisan('woodnest:archive-demo-data')->assertSuccessful();
        $this->artisan('woodnest:archive-demo-data')
            ->expectsOutputToContain('No demo bookings to archive')
            ->assertSuccessful();

        $this->assertSame(1, Booking::where('is_demo', true)->count());
    }

    public function test_dry_run_writes_nothing(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user);
        $this->payment($booking);

        $this->artisan('woodnest:archive-demo-data', ['--dry-run' => true])
            ->expectsOutputToContain('Dry run')
            ->assertSuccessful();

        $this->assertFalse($booking->fresh()->is_demo);
        $this->assertSame(0, Booking::where('is_demo', true)->count());
    }

    public function test_demo_bookings_are_hidden_from_my_bookings(): void
    {
        $user = User::factory()->create();

        $demoBooking = $this->booking($user, ['is_demo' => true]);
        $this->payment($demoBooking, ['is_demo' => true]);

        $visibleBooking = $this->booking($user, [
            'status' => Booking::STATUS_CONFIRMED,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(8)->toDateString(),
        ]);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->assertDontSee($demoBooking->booking_code)
            ->assertSee($visibleBooking->booking_code)
            ->assertViewHas('counts', fn (array $counts) => $counts['all'] === 1);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->call('setTab', 'past')
            ->assertSee('No Past Stays Yet');
    }

    public function test_demo_booking_cannot_be_paid(): void
    {
        $user = User::factory()->create();

        $demoBooking = $this->booking($user, [
            'is_demo' => true,
            'status' => Booking::STATUS_PENDING,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(8)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('payments.show', ['booking' => $demoBooking->booking_code]))
            ->assertRedirect(route('bookings.index'));

        $this->actingAs($user)
            ->get(route('payments.status', ['booking' => $demoBooking->booking_code]))
            ->assertRedirect(route('bookings.index'));

        $this->assertFalse($demoBooking->fresh()->hasOutstandingPayment());
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_demo_flag_does_not_break_relations(): void
    {
        $user = User::factory()->create();
        $booking = $this->booking($user, ['is_demo' => true]);
        $payment = $this->payment($booking, ['is_demo' => true]);

        $this->assertTrue($booking->fresh()->payment->is($payment));
        $this->assertTrue($payment->fresh()->booking->is($booking));
        $this->assertSame($user->id, $payment->fresh()->booking->user->id);
    }
}
