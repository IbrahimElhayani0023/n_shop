<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => 'CMD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'total_amount' => fake()->randomFloat(2, 20, 500),
            'status' => OrderStatus::Pending,
            'shipping_address' => fake()->address(),
        ];
    }
}
