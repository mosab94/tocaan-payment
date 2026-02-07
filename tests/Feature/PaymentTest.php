<?php

use App\Enums\OrderStatusEnum;
use App\Enums\PaymentMethodEnum;
use App\Enums\PaymentStatusEnum;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'api');
});

it('can process a payment for a confirmed order', function () {
    $order = Order::factory()->create([
        'user_id' => $this->user->id,
        'order_status_id' => OrderStatusEnum::Confirmed,
    ]);

    $data = [
        'order_id' => $order->id,
        'payment_method_id' => PaymentMethodEnum::CreditCard->value,
        'amount' => 100.00,
    ];

    $this->postJson('/api/payments', $data)
        ->assertSuccessful()
        ->assertJsonPath('payment_status_id', PaymentStatusEnum::Successful->value);

    expect(Payment::count())->toBe(1);
});

it('cannot process a payment for a pending order', function () {
    $order = Order::factory()->create([
        'user_id' => $this->user->id,
        'order_status_id' => OrderStatusEnum::Pending,
    ]);

    $data = [
        'order_id' => $order->id,
        'payment_method_id' => PaymentMethodEnum::CreditCard->value,
        'amount' => 100.00,
    ];

    $this->postJson('/api/payments', $data)
        ->assertStatus(422)
        ->assertJson(['message' => 'Payments can only be processed for orders in the confirmed status.']);
});

it('can list payments for own orders', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);
    Payment::factory()->count(2)->create(['order_id' => $order->id]);

    $this->getJson('/api/payments')
        ->assertSuccessful()
        ->assertJsonCount(2, 'data');
});

it('cannot see payments of other users', function () {
    $otherUser = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $otherUser->id]);
    Payment::factory()->create(['order_id' => $order->id]);

    $this->getJson('/api/payments')
        ->assertSuccessful()
        ->assertJsonCount(0, 'data');
});
