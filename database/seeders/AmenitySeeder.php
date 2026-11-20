<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = [
            ['name' => 'Private Hot Tub', 'category' => 'wellness', 'icon' => 'sparkles'],
            ['name' => 'Nordic Sauna', 'category' => 'wellness', 'icon' => 'fire'],
            ['name' => 'Stone Fireplace', 'category' => 'comfort', 'icon' => 'flame'],
            ['name' => 'Outdoor Fire Pit', 'category' => 'outdoor', 'icon' => 'sun'],
            ['name' => 'Starlink High-Speed WiFi', 'category' => 'tech', 'icon' => 'wifi'],
            ['name' => 'Gourmet Kitchen', 'category' => 'kitchen', 'icon' => 'cake'],
            ['name' => 'Lakefront Deck', 'category' => 'outdoor', 'icon' => 'water'],
            ['name' => 'Stargazing Skylight', 'category' => 'comfort', 'icon' => 'moon'],
            ['name' => 'Artisan Coffee Bar', 'category' => 'kitchen', 'icon' => 'cup-soda'],
            ['name' => 'Forest Trail Access', 'category' => 'outdoor', 'icon' => 'map-pin'],
            ['name' => 'EV Fast Charger', 'category' => 'tech', 'icon' => 'bolt'],
            ['name' => 'Cloud King Mattress', 'category' => 'comfort', 'icon' => 'heart'],
        ];

        foreach ($amenities as $item) {
            Amenity::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'icon' => $item['icon'],
                ]
            );
        }
    }
}
