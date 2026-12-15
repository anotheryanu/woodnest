<?php

namespace Tests\Feature;

use App\Livewire\CabinBookingForm;
use App\Livewire\CabinCatalog;
use App\Models\Amenity;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\CabinImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CabinPlatformTest extends TestCase
{
    use RefreshDatabase;

    private function seedSampleData(): array
    {
        $hotTub = Amenity::create([
            'name' => 'Private Hot Tub',
            'slug' => 'private-hot-tub',
            'icon' => 'sparkles',
            'category' => 'wellness',
        ]);

        $sauna = Amenity::create([
            'name' => 'Nordic Sauna',
            'slug' => 'nordic-sauna',
            'icon' => 'fire',
            'category' => 'wellness',
        ]);

        $cabin1 = Cabin::create([
            'name' => 'Pine Ridge Sanctuary',
            'slug' => 'pine-ridge-sanctuary',
            'description' => 'Handcrafted cedar sanctuary nestled in Aspen pines.',
            'short_description' => 'Cedar sanctuary in Aspen.',
            'location' => 'Aspen Forest, Colorado',
            'address' => '4200 Pine Ridge Trail, Aspen, CO',
            'price_per_night' => 340.00,
            'cleaning_fee' => 75.00,
            'max_guests' => 4,
            'bedrooms' => 2,
            'beds' => 2,
            'bathrooms' => 2.0,
            'featured_image' => 'https://example.com/pine.jpg',
            'is_featured' => true,
            'is_active' => true,
            'rating_cache' => 4.90,
            'reviews_count' => 2,
        ]);
        $cabin1->amenities()->sync([$hotTub->id]);
        CabinImage::create([
            'cabin_id' => $cabin1->id,
            'image_url' => 'https://example.com/pine-1.jpg',
            'sort_order' => 0,
            'is_cover' => true,
        ]);

        $cabin2 = Cabin::create([
            'name' => 'Nordic Glass Loft',
            'slug' => 'nordic-glass-loft',
            'description' => 'Scandinavian minimalist A-frame with glass facade.',
            'short_description' => 'Minimalist A-frame in Vermont.',
            'location' => 'Green Mountains, Vermont',
            'address' => '142 Sugar Maple Lane, Stowe, VT',
            'price_per_night' => 250.00,
            'cleaning_fee' => 60.00,
            'max_guests' => 2,
            'bedrooms' => 1,
            'beds' => 1,
            'bathrooms' => 1.0,
            'featured_image' => null, // Tests placeholder handling
            'is_featured' => false,
            'is_active' => true,
            'rating_cache' => 4.40,
            'reviews_count' => 1,
        ]);
        $cabin2->amenities()->sync([$hotTub->id, $sauna->id]);

        $inactiveCabin = Cabin::create([
            'name' => 'Hidden Inactive Cabin',
            'slug' => 'hidden-inactive-cabin',
            'description' => 'Should not appear publicly.',
            'location' => 'Nowhere',
            'price_per_night' => 100.00,
            'cleaning_fee' => 20.00,
            'max_guests' => 2,
            'bedrooms' => 1,
            'beds' => 1,
            'bathrooms' => 1.0,
            'is_featured' => false,
            'is_active' => false,
        ]);

        return compact('hotTub', 'sauna', 'cabin1', 'cabin2', 'inactiveCabin');
    }

    public function test_landing_page_renders_featured_cabins_without_errors(): void
    {
        $this->seedSampleData();

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Pine Ridge Sanctuary');
        $response->assertDontSee('Hidden Inactive Cabin');
    }

    public function test_catalog_page_displays_active_cabins_and_filters_work(): void
    {
        $data = $this->seedSampleData();

        $this->get(route('cabins.index'))
            ->assertOk()
            ->assertSee('Pine Ridge Sanctuary')
            ->assertSee('Nordic Glass Loft')
            ->assertDontSee('Hidden Inactive Cabin');

        // Search filter
        Livewire::test(CabinCatalog::class)
            ->set('search', 'Pine Ridge')
            ->assertSee('Pine Ridge Sanctuary')
            ->assertDontSee('/cabins/nordic-glass-loft');

        // Location filter
        Livewire::test(CabinCatalog::class)
            ->set('location', 'Green Mountains, Vermont')
            ->assertSee('Nordic Glass Loft')
            ->assertDontSee('Pine Ridge Sanctuary');

        // Guests + Price + Rating + Multi-Amenity combined filter
        Livewire::test(CabinCatalog::class)
            ->set('guests', 2)
            ->set('minPrice', 200)
            ->set('maxPrice', 300)
            ->set('minRating', 4.0)
            ->call('toggleAmenity', $data['hotTub']->slug)
            ->call('toggleAmenity', $data['sauna']->slug)
            ->assertSee('Nordic Glass Loft')
            ->assertDontSee('Pine Ridge Sanctuary');

        // Empty state & reset filters
        Livewire::test(CabinCatalog::class)
            ->set('search', 'NonexistentResortNameXYZ')
            ->assertSee('No Cabins Match Your Search')
            ->call('clearFilters')
            ->assertSee('Pine Ridge Sanctuary')
            ->assertSee('Nordic Glass Loft');
    }

    public function test_catalog_sorting_changes_order(): void
    {
        $this->seedSampleData();

        Livewire::test(CabinCatalog::class)
            ->set('sort', 'price_asc')
            ->assertSeeInOrder(['Nordic Glass Loft', 'Pine Ridge Sanctuary']);

        Livewire::test(CabinCatalog::class)
            ->set('sort', 'price_desc')
            ->assertSeeInOrder(['Pine Ridge Sanctuary', 'Nordic Glass Loft']);

        Livewire::test(CabinCatalog::class)
            ->set('sort', 'rating_desc')
            ->assertSeeInOrder(['Pine Ridge Sanctuary', 'Nordic Glass Loft']);
    }

    public function test_catalog_pagination_works_with_more_than_six_cabins(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            Cabin::create([
                'name' => "Cabin Number {$i}",
                'slug' => "cabin-number-{$i}",
                'description' => 'Test cabin description.',
                'location' => 'Colorado',
                'price_per_night' => 200 + $i,
                'cleaning_fee' => 50,
                'max_guests' => 4,
                'bedrooms' => 2,
                'beds' => 2,
                'bathrooms' => 1.0,
                'is_active' => true,
            ]);
        }

        Livewire::test(CabinCatalog::class)
            ->assertViewHas('totalCount', 7)
            ->assertViewHas('cabins', fn ($cabins) => $cabins->count() === 6);
    }

    public function test_cabin_detail_page_renders_and_returns_404_for_missing_slug(): void
    {
        $data = $this->seedSampleData();
        $user = User::factory()->create();

        $pastBooking = Booking::create([
            'user_id' => $user->id,
            'cabin_id' => $data['cabin1']->id,
            'check_in_date' => now()->subDays(10)->toDateString(),
            'check_out_date' => now()->subDays(7)->toDateString(),
            'total_nights' => 3,
            'guests_count' => 2,
            'nightly_price' => 340,
            'cleaning_fee' => 75,
            'service_fee' => 45,
            'total_amount' => 1140,
            'status' => 'completed',
        ]);

        Review::create([
            'booking_id' => $pastBooking->id,
            'cabin_id' => $data['cabin1']->id,
            'user_id' => $user->id,
            'rating' => 5,
            'cleanliness_rating' => 5,
            'comfort_rating' => 4,
            'location_rating' => 5,
            'comment' => 'Wonderful alpine escape.',
            'is_published' => true,
        ]);

        $this->get(route('cabins.show', 'pine-ridge-sanctuary'))
            ->assertOk()
            ->assertSee('Pine Ridge Sanctuary')
            ->assertSee('Private Hot Tub')
            ->assertSee('Wonderful alpine escape.');

        $this->get(route('cabins.show', 'does-not-exist-slug'))
            ->assertNotFound();
    }

    public function test_booking_foundation_validates_calculates_and_prevents_overlap(): void
    {
        $data = $this->seedSampleData();
        $cabin = $data['cabin1'];
        $user = User::factory()->create();

        // Guest user redirected to login on submit
        Livewire::test(CabinBookingForm::class, ['cabin' => $cabin])
            ->call('submitBooking')
            ->assertRedirect(route('login'));

        // Authenticated user validation checks
        $this->actingAs($user);

        // Invalid check-out before check-in & guests > max_guests
        Livewire::test(CabinBookingForm::class, ['cabin' => $cabin])
            ->set('checkIn', now()->addDays(5)->toDateString())
            ->set('checkOut', now()->addDays(3)->toDateString())
            ->set('guests', $cabin->max_guests + 2)
            ->call('submitBooking')
            ->assertHasErrors(['checkOut', 'guests']);

        $this->assertDatabaseCount('bookings', 0);

        // Valid booking creation
        $checkIn = now()->addDays(10)->toDateString();
        $checkOut = now()->addDays(13)->toDateString(); // 3 nights

        Livewire::test(CabinBookingForm::class, ['cabin' => $cabin])
            ->set('checkIn', $checkIn)
            ->set('checkOut', $checkOut)
            ->set('guests', 2)
            ->set('specialRequests', 'Quiet room please')
            ->call('submitBooking')
            ->assertHasNoErrors()
            ->assertSee('Reservation Created')
            ->assertSee('Payment Integration Pending');

        $this->assertDatabaseCount('bookings', 1);
        $booking = Booking::first();
        $this->assertSame(3, $booking->total_nights);
        // 340 × 3 + 75 + 45.000 (service fee from config/booking.php) = 46.095
        $this->assertSame(46_095, $booking->total_amount);
        $this->assertSame('pending', $booking->status);
        $this->assertDatabaseCount('payments', 0);

        // Overlapping booking attempt should be blocked
        Livewire::test(CabinBookingForm::class, ['cabin' => $cabin])
            ->set('checkIn', now()->addDays(11)->toDateString())
            ->set('checkOut', now()->addDays(14)->toDateString())
            ->set('guests', 2)
            ->call('submitBooking')
            ->assertSee('unavailable');

        $this->assertDatabaseCount('bookings', 1);
    }
}
