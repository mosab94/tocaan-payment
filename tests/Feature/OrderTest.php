<?php

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'api');
});

it('can list orders', function () {
    Order::factory()->count(3)->create(['user_id' => $this->user->id]);

    $this->getJson('/api/orders')
        ->assertSuccessful()
        ->assertJsonCount(3, 'data');
});

it('can filter orders by status', function () {
    Order::factory()->create(['user_id' => $this->user->id, 'order_status_id' => OrderStatusEnum::Pending]);
    Order::factory()->create(['user_id' => $this->user->id, 'order_status_id' => OrderStatusEnum::Confirmed]);

    $this->getJson('/api/orders?order_status_id='.OrderStatusEnum::Pending->value)
        ->assertSuccessful()
        ->assertJsonCount(1, 'data');
});

it('can create an order', function () {
    $data = [
        'items' => [
            ['product_name' => 'Product 1', 'quantity' => 2, 'price' => 50],
            ['product_name' => 'Product 2', 'quantity' => 1, 'price' => 100],
        ],
    ];

    $this->postJson('/api/orders', $data)
        ->assertSuccessful()
        ->assertJsonPath('items.0.product_name', 'Product 1');

    expect(Order::count())->toBe(1);
    expect(OrderItem::count())->toBe(2);
});

it('can update an order', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);

    $data = [
        'order_status_id' => OrderStatusEnum::Confirmed->value,
    ];

    $this->putJson("/api/orders/{$order->id}", $data)
        ->assertSuccessful()
        ->assertJsonPath('order_status_id', OrderStatusEnum::Confirmed->value);
});

it('cannot update order with associated payments', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);
    Payment::factory()->create(['order_id' => $order->id]);

    $data = [
        'order_status_id' => OrderStatusEnum::Confirmed->value,
    ];

    $this->putJson("/api/orders/{$order->id}", $data)
        ->assertStatus(422)
        ->assertJson(['message' => 'Cannot update order with associated payments.']);
});

it('can delete an order without payments', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);

    $this->deleteJson("/api/orders/{$order->id}")
        ->assertNoContent();

    expect(Order::count())->toBe(0);
});

it('cannot delete an order with payments', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);
    Payment::factory()->create(['order_id' => $order->id]);

    $this->deleteJson("/api/orders/{$order->id}")
        ->assertStatus(422)
        ->assertJson(['message' => 'Cannot delete order with associated payments.']);

    expect(Order::count())->toBe(1);
});
