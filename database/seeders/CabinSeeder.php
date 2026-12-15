<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Booking;
use App\Models\Cabin;
use App\Models\CabinImage;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class CabinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have a sample host / guest user
        $demoUser = User::firstOrCreate(
            ['email' => 'tamu@woodnest.com'],
            [
                'name' => 'Alexander Wright',
                'password' => bcrypt('password'),
                'role' => 'customer',
                'phone' => '+1 (555) 234-5678',
            ]
        );

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@woodnest.com'],
            [
                'name' => 'WoodNest Concierge Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => '+1 (800) 555-WOOD',
            ]
        );

        $cabinsData = [
            [
                'name' => 'Pine Ridge Sanctuary',
                'location' => 'Aspen Forest, Colorado',
                'address' => '4200 Pine Ridge Trail, Aspen, CO 81611',
                'price_per_night' => 2_600_000,
                'cleaning_fee' => 350_000,
                'max_guests' => 4,
                'bedrooms' => 2,
                'beds' => 2,
                'bathrooms' => 2.0,
                'is_featured' => true,
                'short_description' => 'A handcrafted cedar sanctuary nestled in old-growth Aspen pines with a sunken hot tub and stone hearth.',
                'description' => 'Welcome to Pine Ridge Sanctuary, where architectural elegance meets pristine alpine wilderness. Designed with towering cathedral ceilings, floor-to-ceiling windows, and reclaimed Douglas fir beams, this retreat offers seamless immersion in Colorado’s majestic mountains. After a day on the slopes or forest trails, soak under the stars in your private sunken cedar hot tub or gather around the roaring river-stone fireplace with artisan hot cocoa.',
                'featured_image' => 'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1200&q=80',
                ],
                'amenities' => ['Private Hot Tub', 'Stone Fireplace', 'Outdoor Fire Pit', 'Starlink High-Speed WiFi', 'Gourmet Kitchen', 'Forest Trail Access'],
            ],
            [
                'name' => 'Lakeside Cedar Haven',
                'location' => 'Lake Tahoe, California',
                'address' => '880 Emerald Bay Road, South Lake Tahoe, CA 96150',
                'price_per_night' => 3_400_000,
                'cleaning_fee' => 450_000,
                'max_guests' => 6,
                'bedrooms' => 3,
                'beds' => 4,
                'bathrooms' => 2.5,
                'is_featured' => true,
                'short_description' => 'Panoramic lakefront lodge featuring private dock, dual fireplaces, and expansive sun deck overlooking cobalt waters.',
                'description' => 'Perched directly on the tranquil eastern shore of Lake Tahoe, Lakeside Cedar Haven is a masterclass in modern mountain luxury. Boasting sweeping 180-degree vistas across crystal-clear waters and snow-capped peaks, this cabin features a private deep-water dock with complimentary kayaks, a wrap-around sun deck, an outdoor heated soaking tub, and an open-concept gourmet kitchen equipped with top-tier appliances.',
                'featured_image' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=1200&q=80',
                ],
                'amenities' => ['Lakefront Deck', 'Private Hot Tub', 'Stone Fireplace', 'Gourmet Kitchen', 'Starlink High-Speed WiFi', 'EV Fast Charger'],
            ],
            [
                'name' => 'The Nordic Glass Loft',
                'location' => 'Green Mountains, Vermont',
                'address' => '142 Sugar Maple Lane, Stowe, VT 05672',
                'price_per_night' => 2_250_000,
                'cleaning_fee' => 300_000,
                'max_guests' => 2,
                'bedrooms' => 1,
                'beds' => 1,
                'bathrooms' => 1.0,
                'is_featured' => true,
                'short_description' => 'Scandinavian minimalist A-frame with glass facade, barrel sauna, and skylight designed for stargazing couples.',
                'description' => 'An architectural jewel designed for couples seeking deep restorative peace. The Nordic Glass Loft combines Scandinavian minimalism with Vermont craftsmanship. Featuring floor-to-ceiling glass gables that frame panoramic autumn foliage and winter snowfall, an outdoor wood-fired barrel sauna, and a king loft bed directly beneath an oversized stargazing skylight.',
                'featured_image' => 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1200&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                ],
                'amenities' => ['Nordic Sauna', 'Stargazing Skylight', 'Artisan Coffee Bar', 'Stone Fireplace', 'Cloud King Mattress', 'Starlink High-Speed WiFi'],
            ],
            [
                'name' => 'Misty Ridge Modern Chalet',
                'location' => 'Blue Ridge Mountains, North Carolina',
                'address' => '710 Cloudcroft Way, Highlands, NC 28741',
                'price_per_night' => 2_900_000,
                'cleaning_fee' => 400_000,
                'max_guests' => 5,
                'bedrooms' => 3,
                'beds' => 3,
                'bathrooms' => 2.0,
                'is_featured' => false,
                'short_description' => 'Elevated cliffside modern chalet boasting infinity views across undulating Blue Ridge valleys.',
                'description' => 'Perched on an exclusive cliff edge overlooking the Pisgah National Forest, Misty Ridge blends sleek contemporary steel lines with warm chestnut wood. Enjoy dramatic morning cloud inversions from your cantilevered balcony, relax in the glass-walled rain shower, or unwind by the outdoor bio-ethanol fire bowl.',
                'featured_image' => 'https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=1200&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1200&q=80',
                ],
                'amenities' => ['Private Hot Tub', 'Outdoor Fire Pit', 'Gourmet Kitchen', 'Cloud King Mattress', 'EV Fast Charger'],
            ],
            [
                'name' => 'Cascade Redwood Hideaway',
                'location' => 'Mount Rainier, Washington',
                'address' => '3200 Nisqually Glacier Rd, Ashford, WA 98304',
                'price_per_night' => 3_950_000,
                'cleaning_fee' => 500_000,
                'max_guests' => 8,
                'bedrooms' => 4,
                'beds' => 5,
                'bathrooms' => 3.0,
                'is_featured' => false,
                'short_description' => 'Expansive architectural timber estate wrapped by ancient mossy cedars, private cedar spa, and game lounge.',
                'description' => 'A grand Pacific Northwest sanctuary designed for families and discerning groups. Surrounded by centuries-old Western Red Cedars in the shadows of Mount Rainier, this estate features vaulted Douglas fir beamwork, a sunken outdoor cedar hot tub, a detached glass-walled game loft, and private trailheads connecting directly to national park borders.',
                'featured_image' => 'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=1200&q=80',
                ],
                'amenities' => ['Private Hot Tub', 'Stone Fireplace', 'Gourmet Kitchen', 'Starlink High-Speed WiFi', 'Outdoor Fire Pit', 'Forest Trail Access'],
            ],
            [
                'name' => 'Whispering Pines A-Frame',
                'location' => 'Smoky Mountains, Tennessee',
                'address' => '540 Roaring Fork Rd, Gatlinburg, TN 37738',
                'price_per_night' => 1_850_000,
                'cleaning_fee' => 250_000,
                'max_guests' => 2,
                'bedrooms' => 1,
                'beds' => 1,
                'bathrooms' => 1.0,
                'is_featured' => false,
                'short_description' => 'Intimate vintage-modern A-frame cabin perched above a rushing mountain creek with a clawfoot soaking tub.',
                'description' => 'Seclusion and simplicity redefined. Nestled beside a gentle rushing mountain stream in the heart of the Smokies, Whispering Pines offers a romantic timber refuge with a cast-iron wood stove, a custom clawfoot soaking tub overlooking rhododendron groves, and a cozy reading loft wrapped in aromatic pine.',
                'featured_image' => 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1200&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                ],
                'amenities' => ['Stone Fireplace', 'Outdoor Fire Pit', 'Artisan Coffee Bar', 'Cloud King Mattress', 'Starlink High-Speed WiFi'],
            ],
            [
                'name' => 'Highland Stone Castle Lodge',
                'location' => 'Grand Teton, Wyoming',
                'address' => '910 Moose-Wilson Rd, Jackson, WY 83001',
                'price_per_night' => 4_700_000,
                'cleaning_fee' => 600_000,
                'max_guests' => 10,
                'bedrooms' => 5,
                'beds' => 6,
                'bathrooms' => 4.0,
                'is_featured' => false,
                'short_description' => 'Palatial mountain lodge combining rugged quarry stone and timber beams with heated infinity spa and private cinema.',
                'description' => 'An unrivaled private estate in Jackson Hole. Crafted from hand-hewn Montana lodgepole pine and hand-stacked quarry granite, Highland Stone Castle Lodge commands sweeping views of the Teton Range. Featuring an expansive heated outdoor infinity hydrotherapy pool, a private screening lounge, a custom temperature-controlled wine cellar, and chef-grade dual ranges.',
                'featured_image' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                'images' => [
                    'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1542718610-a1d656d1884c?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1200&q=80',
                ],
                'amenities' => ['Private Hot Tub', 'Nordic Sauna', 'Stone Fireplace', 'Gourmet Kitchen', 'EV Fast Charger', 'Starlink High-Speed WiFi'],
            ],
        ];

        $serviceFee = (int) config('booking.service_fee');

        foreach ($cabinsData as $data) {
            $cabin = Cabin::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'location' => $data['location'],
                    'address' => $data['address'],
                    'price_per_night' => $data['price_per_night'],
                    'cleaning_fee' => $data['cleaning_fee'],
                    'max_guests' => $data['max_guests'],
                    'bedrooms' => $data['bedrooms'],
                    'beds' => $data['beds'],
                    'bathrooms' => $data['bathrooms'],
                    'is_featured' => $data['is_featured'],
                    'is_active' => true,
                    'short_description' => $data['short_description'],
                    'description' => $data['description'],
                    'featured_image' => $data['featured_image'],
                ]
            );

            // Seed images
            foreach ($data['images'] as $index => $imageUrl) {
                CabinImage::firstOrCreate(
                    [
                        'cabin_id' => $cabin->id,
                        'image_url' => $imageUrl,
                    ],
                    [
                        'caption' => $cabin->name.' View '.($index + 1),
                        'sort_order' => $index,
                        'is_cover' => $index === 0,
                    ]
                );
            }

            // Seed amenities
            $amenityIds = Amenity::whereIn('name', $data['amenities'])->pluck('id');
            $cabin->amenities()->sync($amenityIds);

            // Create a sample completed booking with review for each cabin.
            // Fixed dates keep the seeder idempotent across re-runs.
            $checkIn = Carbon::parse('2026-09-10');
            $checkOut = Carbon::parse('2026-09-13');

            // One archived demo booking per cabin: the lookup keys on the
            // demo flag rather than on a date, because SQLite stores date
            // columns with a time component and a date-keyed firstOrCreate
            // would insert a duplicate on every run.
            $booking = Booking::where('cabin_id', $cabin->id)
                ->where('is_demo', true)
                ->first();

            if (! $booking instanceof Booking) {
                $booking = Booking::create([
                    'booking_code' => Booking::generateUniqueCode(),
                    'user_id' => $demoUser->id,
                    'cabin_id' => $cabin->id,
                    'check_in_date' => $checkIn->format('Y-m-d'),
                    'check_out_date' => $checkOut->format('Y-m-d'),
                    'total_nights' => 3,
                    'guests_count' => 2,
                    'nightly_price' => $cabin->price_per_night,
                    'cleaning_fee' => $cabin->cleaning_fee,
                    'service_fee' => $serviceFee,
                    'total_amount' => ($cabin->price_per_night * 3) + $cabin->cleaning_fee + $serviceFee,
                    'status' => 'completed',
                    'is_demo' => true,
                    'special_requests' => 'Late check-in requested.',
                ]);
            }

            Payment::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'payment_reference' => 'PAY-'.date('Ym').'-'.strtoupper(Str::random(6)),
                    'payment_method' => 'credit_card',
                    'amount' => $booking->total_amount,
                    'status' => 'paid',
                    'is_demo' => true,
                    'paid_at' => now()->subDays(16),
                ]
            );

            Review::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'cabin_id' => $cabin->id,
                    'user_id' => $demoUser->id,
                    'rating' => 5,
                    'cleanliness_rating' => 5,
                    'comfort_rating' => 5,
                    'location_rating' => 5,
                    'comment' => 'An utterly magical stay! The tranquility and luxury details exceeded every expectation. Can not wait to return.',
                    'is_published' => true,
                    'is_demo' => true,
                ]
            );

            // Update rating cache
            $cabin->updateRatingCache();
        }
    }
}
