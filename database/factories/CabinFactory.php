<?php

namespace Database\Factories;

use App\Models\Cabin;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Cabin>
 */
class CabinFactory extends Factory
{
    protected $model = Cabin::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->word().' '.fake()->unique()->word().' '.fake()->unique()->word());

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->paragraphs(2, true),
            'short_description' => fake()->sentence(12),
            'location' => fake()->city().', '.fake()->country(),
            'address' => fake()->streetAddress(),
            'price_per_night' => fake()->numberBetween(150, 600),
            'cleaning_fee' => fake()->numberBetween(30, 90),
            'max_guests' => fake()->numberBetween(2, 8),
            'bedrooms' => fake()->numberBetween(1, 4),
            'beds' => fake()->numberBetween(1, 5),
            'bathrooms' => fake()->numberBetween(1, 3),
            'featured_image' => null,
            'is_featured' => false,
            'is_active' => true,
            'rating_cache' => 0,
            'reviews_count' => 0,
        ];
    }
}
