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

class MyBookingsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function bookingFor(User $user, array $attributes = []): Booking
    {
        return Booking::factory()->create(array_merge([
            'user_id' => $user->id,
            'status' => Booking::STATUS_PENDING,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addDays(13)->toDateString(),
        ], $attributes));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('bookings.index'))->assertRedirect(route('login'));
    }

    public function test_guest_sees_only_their_own_bookings(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $ownBooking = $this->bookingFor($owner);
        $foreignBooking = $this->bookingFor($other);

        $this->actingAs($owner);

        $this->get(route('bookings.index'))
            ->assertOk()
            ->assertSee($ownBooking->booking_code)
            ->assertDontSee($foreignBooking->booking_code);

        Livewire::actingAs($owner)
            ->test(MyBookings::class)
            ->assertViewHas('bookings', fn ($bookings) => $bookings->total() === 1)
            ->assertViewHas('bookings', fn ($bookings) => $bookings->first()->id === $ownBooking->id);
    }

    public function test_tabs_split_upcoming_past_and_cancelled_bookings(): void
    {
        $user = User::factory()->create();

        $upcoming = $this->bookingFor($user);
        $past = $this->bookingFor($user, [
            'status' => Booking::STATUS_COMPLETED,
            'check_in_date' => now()->subDays(10)->toDateString(),
            'check_out_date' => now()->subDays(7)->toDateString(),
        ]);
        $cancelled = $this->bookingFor($user, [
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now()->subDay(),
        ]);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->assertSet('tab', 'upcoming')
            ->assertSee($upcoming->booking_code)
            ->assertDontSee($past->booking_code)
            ->assertDontSee($cancelled->booking_code)
            ->assertViewHas('counts', fn (array $counts) => $counts === [
                'upcoming' => 1,
                'past' => 1,
                'cancelled' => 1,
                'all' => 3,
            ])
            ->call('setTab', 'past')
            ->assertSee($past->booking_code)
            ->assertDontSee($upcoming->booking_code)
            ->call('setTab', 'cancelled')
            ->assertSee($cancelled->booking_code)
            ->assertDontSee($upcoming->booking_code)
            ->call('setTab', 'all')
            ->assertSee($upcoming->booking_code)
            ->assertSee($past->booking_code)
            ->assertSee($cancelled->booking_code);
    }

    public function test_guest_can_cancel_their_pending_booking(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->assertSee('Cancel Booking')
            ->call('cancelBooking', $booking->id)
            ->assertHasNoErrors()
            ->assertSee('has been cancelled');

        $booking->refresh();

        $this->assertSame(Booking::STATUS_CANCELLED, $booking->status);
        $this->assertNotNull($booking->cancelled_at);
        $this->assertSame('Cancelled by guest via My Bookings.', $booking->cancellation_reason);
    }

    public function test_guest_cannot_cancel_another_guests_booking(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $booking = $this->bookingFor($owner);

        Livewire::actingAs($intruder)
            ->test(MyBookings::class)
            ->call('cancelBooking', $booking->id)
            ->assertHasErrors('cancellation');

        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
        $this->assertNull($booking->fresh()->cancelled_at);
    }

    public function test_completed_booking_cannot_be_cancelled(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user, [
            'status' => Booking::STATUS_COMPLETED,
            'check_in_date' => now()->subDays(5)->toDateString(),
            'check_out_date' => now()->subDays(2)->toDateString(),
        ]);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->call('setTab', 'past')
            ->assertDontSee('Cancel Booking')
            ->assertSee('Not cancellable')
            ->call('cancelBooking', $booking->id)
            ->assertHasErrors('cancellation');

        $this->assertSame(Booking::STATUS_COMPLETED, $booking->fresh()->status);
    }

    public function test_paid_booking_cannot_be_cancelled_without_refund_rules(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user, ['status' => Booking::STATUS_CONFIRMED]);

        Payment::factory()->create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_amount,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->call('cancelBooking', $booking->id)
            ->assertHasErrors('cancellation');

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_stay_that_already_started_cannot_be_cancelled(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user, [
            'status' => Booking::STATUS_CONFIRMED,
            'check_in_date' => now()->subDay()->toDateString(),
            'check_out_date' => now()->addDays(2)->toDateString(),
        ]);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->call('cancelBooking', $booking->id)
            ->assertHasErrors('cancellation');

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_already_cancelled_booking_stays_cancelled(): void
    {
        $user = User::factory()->create();
        $booking = $this->bookingFor($user, [
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now()->subDay(),
            'cancellation_reason' => 'Original reason',
        ]);

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->call('cancelBooking', $booking->id)
            ->assertHasErrors('cancellation');

        $this->assertSame('Original reason', $booking->fresh()->cancellation_reason);
    }

    public function test_empty_state_is_shown_when_guest_has_no_bookings(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->assertSee('No Upcoming Stays')
            ->call('setTab', 'all')
            ->assertSee('No Bookings Yet');
    }

    public function test_cancelled_booking_is_no_longer_available_for_dates(): void
    {
        $user = User::factory()->create();
        $cabin = Cabin::factory()->create(['is_active' => true]);
        $booking = $this->bookingFor($user, [
            'cabin_id' => $cabin->id,
            'status' => Booking::STATUS_PENDING,
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addDays(13)->toDateString(),
        ]);

        $this->assertFalse($cabin->isAvailableForDates(
            now()->addDays(10)->toDateString(),
            now()->addDays(13)->toDateString()
        ));

        Livewire::actingAs($user)
            ->test(MyBookings::class)
            ->call('cancelBooking', $booking->id)
            ->assertHasNoErrors();

        $this->assertTrue($cabin->fresh()->isAvailableForDates(
            now()->addDays(10)->toDateString(),
            now()->addDays(13)->toDateString()
        ));
    }
}
