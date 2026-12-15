<?php

namespace Tests\Feature;

use App\Livewire\CabinBookingForm;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IdrPricingAndReviewsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Approved prices, keyed by cabin slug.
     *
     * @return array<string, array{0: int, 1: int}>
     */
    private function approvedPrices(): array
    {
        return [
            'whispering-pines-a-frame' => [1_850_000, 250_000],
            'the-nordic-glass-loft' => [2_250_000, 300_000],
            'pine-ridge-sanctuary' => [2_600_000, 350_000],
            'misty-ridge-modern-chalet' => [2_900_000, 400_000],
            'lakeside-cedar-haven' => [3_400_000, 450_000],
            'cascade-redwood-hideaway' => [3_950_000, 500_000],
            'highland-stone-castle-lodge' => [4_700_000, 600_000],
        ];
    }

    public function test_seeder_creates_cabins_with_approved_idr_prices(): void
    {
        $this->seed();

        foreach ($this->approvedPrices() as $slug => [$price, $cleaning]) {
            $cabin = Cabin::where('slug', $slug)->first();

            $this->assertNotNull($cabin, "Cabin [{$slug}] was not seeded.");
            $this->assertSame($price, $cabin->price_per_night, "Nightly price mismatch for {$slug}.");
            $this->assertSame($cleaning, $cabin->cleaning_fee, "Cleaning fee mismatch for {$slug}.");
        }

        $this->assertSame(7, Cabin::count());
    }

    public function test_seeder_marks_its_demo_data_and_is_idempotent(): void
    {
        $this->seed();

        $firstCounts = [
            'cabins' => Cabin::count(),
            'bookings' => Booking::count(),
            'reviews' => Review::count(),
        ];

        $this->seed();

        $this->assertSame($firstCounts['cabins'], Cabin::count());
        $this->assertSame($firstCounts['bookings'], Booking::count());
        $this->assertSame($firstCounts['reviews'], Review::count());

        $this->assertSame(7, Booking::where('is_demo', true)->count());
        $this->assertSame(7, Review::where('is_demo', true)->count());
    }

    public function test_seeded_demo_reviews_do_not_affect_rating(): void
    {
        $this->seed();

        foreach (Cabin::all() as $cabin) {
            $this->assertSame(0, $cabin->reviews_count);
            $this->assertEquals(0, (float) $cabin->rating_cache);
        }
    }

    public function test_seeded_booking_totals_use_idr_math(): void
    {
        $this->seed();

        $cabin = Cabin::where('slug', 'pine-ridge-sanctuary')->firstOrFail();
        $booking = Booking::where('cabin_id', $cabin->id)->firstOrFail();

        $expected = ($cabin->price_per_night * 3) + $cabin->cleaning_fee + (int) config('booking.service_fee');

        $this->assertSame(45_000, (int) config('booking.service_fee'));
        $this->assertSame($expected, $booking->total_amount);
    }

    public function test_demo_review_is_hidden_and_excluded_from_rating(): void
    {
        $cabin = Cabin::factory()->create(['price_per_night' => 2_600_000]);
        $user = User::factory()->create();

        $demoBooking = Booking::factory()->create([
            'user_id' => $user->id,
            'cabin_id' => $cabin->id,
            'status' => Booking::STATUS_COMPLETED,
            'is_demo' => true,
        ]);

        Review::create([
            'booking_id' => $demoBooking->id,
            'cabin_id' => $cabin->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'DEMO_REVIEW_SHOULD_NOT_APPEAR',
            'is_published' => true,
            'is_demo' => true,
        ]);

        $this->assertSame(0, $cabin->fresh()->reviews_count);
        $this->assertEquals(0, (float) $cabin->fresh()->rating_cache);

        $this->get(route('cabins.show', $cabin->slug))
            ->assertOk()
            ->assertDontSee('DEMO_REVIEW_SHOULD_NOT_APPEAR')
            ->assertSee('New Sanctuary');
    }

    public function test_real_reviews_are_still_counted_and_displayed(): void
    {
        $cabin = Cabin::factory()->create(['price_per_night' => 2_600_000]);
        $user = User::factory()->create();

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'cabin_id' => $cabin->id,
            'status' => Booking::STATUS_COMPLETED,
            'is_demo' => false,
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'cabin_id' => $cabin->id,
            'user_id' => $user->id,
            'rating' => 4,
            'cleanliness_rating' => 4,
            'comfort_rating' => 4,
            'location_rating' => 5,
            'comment' => 'GENUINE_REVIEW_VISIBLE',
            'is_published' => true,
            'is_demo' => false,
        ]);

        $cabin->refresh();

        $this->assertSame(1, $cabin->reviews_count);
        $this->assertEquals(4.0, (float) $cabin->rating_cache);

        $this->get(route('cabins.show', $cabin->slug))
            ->assertOk()
            ->assertSee('GENUINE_REVIEW_VISIBLE')
            ->assertDontSee('New Sanctuary');
    }

    public function test_booking_form_totals_idr_prices_correctly(): void
    {
        $cabin = Cabin::factory()->create([
            'price_per_night' => 2_600_000,
            'cleaning_fee' => 350_000,
            'max_guests' => 4,
            'is_active' => true,
        ]);
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(CabinBookingForm::class, ['cabin' => $cabin])
            ->set('checkIn', now()->addDays(10)->toDateString())
            ->set('checkOut', now()->addDays(13)->toDateString())
            ->set('guests', 2)
            ->call('submitBooking')
            ->assertHasNoErrors()
            ->assertSee('Rp8.195.000');

        $booking = Booking::firstOrFail();

        $this->assertSame(8_195_000, $booking->total_amount);
        $this->assertSame(2_600_000, $booking->nightly_price);
        $this->assertSame(350_000, $booking->cleaning_fee);
        $this->assertSame(45_000, $booking->service_fee);
    }
}
