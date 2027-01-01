<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'number' => fake()->unique()->bothify('TES-########'),
            'status' => 'paid',
            'total' => fake()->numberBetween(5, 500) * 1000,
            'quantity' => 1,
            'ordered_on' => now(),
        ];
    }
}
