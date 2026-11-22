<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Cabin;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = now()->addDays(fake()->numberBetween(1, 30));
        $checkOut = $checkIn->copy()->addDays(3);
        $nightlyPrice = fake()->numberBetween(150, 600);
        $cleaningFee = fake()->numberBetween(30, 90);

        return [
            'user_id' => User::factory(),
            'cabin_id' => Cabin::factory(),
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'total_nights' => 3,
            'guests_count' => 2,
            'nightly_price' => $nightlyPrice,
            'cleaning_fee' => $cleaningFee,
            'service_fee' => 45,
            'total_amount' => ($nightlyPrice * 3) + $cleaningFee + 45,
            'status' => 'pending',
        ];
    }
}
