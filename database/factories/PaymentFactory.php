<?php

namespace Database\Factories;

use App\Enums\PaymentMethodEnum;
use App\Enums\PaymentStatusEnum;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'transaction_id' => fake()->uuid(),
            'payment_status_id' => PaymentStatusEnum::Successful->value,
            'payment_method_id' => PaymentMethodEnum::CreditCard->value,
            'amount' => fake()->randomFloat(2, 10, 1000),
        ];
    }
}
