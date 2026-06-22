<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->phoneNumber(),
            'shipping_address' => fake()->address(),
            'status' => fake()->randomElement(Order::STATUSES),
            'payment_status' => fake()->randomElement(Order::PAYMENT_STATUSES),
            'payment_method' => fake()->randomElement(Order::PAYMENT_METHODS),
            'transaction_id' => 'TXN-' . Str::upper(Str::random(10)),
            'paid_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'ordered_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'total_amount' => 0,
        ];
    }
}