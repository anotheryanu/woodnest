<?php

namespace Database\Factories;

use App\Models\CabinImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CabinImage>
 */
class CabinImageFactory extends Factory
{
    protected $model = CabinImage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image_url' => 'https://images.unsplash.com/photo-'.fake()->numerify('##########'),
            'caption' => fake()->sentence(4),
            'sort_order' => fake()->numberBetween(0, 5),
            'is_cover' => false,
        ];
    }
}
