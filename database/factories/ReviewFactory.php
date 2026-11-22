<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    protected $model = Review::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'rating' => fake()->numberBetween(3, 5),
            'cleanliness_rating' => fake()->numberBetween(3, 5),
            'comfort_rating' => fake()->numberBetween(3, 5),
            'location_rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->paragraph(),
            'is_published' => true,
        ];
    }
}
