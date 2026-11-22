<?php

namespace Database\Factories;

use App\Models\Amenity;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Amenity>
 */
class AmenityFactory extends Factory
{
    protected $model = Amenity::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->word().' '.fake()->unique()->word());

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'icon' => 'sparkles',
            'category' => fake()->randomElement(['wellness', 'comfort', 'outdoor', 'tech', 'kitchen']),
        ];
    }
}
