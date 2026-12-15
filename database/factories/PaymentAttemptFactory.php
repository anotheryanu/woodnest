<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\PaymentAttempt;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PaymentAttempt>
 */
class PaymentAttemptFactory extends Factory
{
    protected $model = PaymentAttempt::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_id' => Payment::factory(),
            'attempt_number' => 1,
            'order_id' => 'PAY-'.date('Ym').'-'.strtoupper(Str::random(6)).'-1',
            'status' => PaymentAttempt::STATUS_PENDING,
            'gross_amount' => 1000000,
            'currency' => 'IDR',
            'expires_at' => now()->addDay(),
        ];
    }
}
