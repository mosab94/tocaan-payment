<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * List Orders
     *
     * Retrieve all orders or filter by status (pending, confirmed, cancelled).
     */
    public function index(Request $request)
    {
        $request->validate([
            'order_status_id' => [Rule::enum(OrderStatusEnum::class)],
        ]);

        $orders = Order::query()
            ->with('items')
            ->withSum('items as total', DB::raw('price * quantity'))
            ->where('user_id', auth()->id())
            ->when($request->order_status_id, fn($query, $statusId) => $query->where('order_status_id', $statusId))
            ->paginate(10);

        return OrderResource::collection($orders);
    }

    /**
     * Create Order
     *
     * Create a new order with multiple items.
     */
    public function store(StoreOrderRequest $request)
    {
        $validated = fluent($request->validated());
        $order = DB::transaction(function () use ($validated) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_status_id' => OrderStatusEnum::Pending->value,
            ]);

            $order->items()->createMany($validated->items);

            return $order->load('items');
        });

        return new OrderResource($order);
    }

    /**
     * Update Order
     *
     * Modify existing order details (status or items).
     * Note: Orders cannot be updated if they have associated payments.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        $validated = fluent($request->validated());
        if ($order->payments()->exists()) {
            return response()->json(['message' => 'Cannot update order with associated payments.'], 422);
        }

        $order = DB::transaction(function () use ($order, $validated) {
            if ($validated->order_status_id) {
                $order->update(['order_status_id' => $validated->order_status_id]);
            }

            if ($validated->items) {
                $order->items()->delete();
                $order->items()->createMany($validated->items);
            }

            return $order->load('items');
        });

        return new OrderResource($order);
    }

    /**
     * Delete Order
     *
     * Delete an order. Only allowed if no payments are associated.
     */
    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);

        if ($order->payments()->exists()) {
            return response()->json(['message' => 'Cannot delete order with associated payments.'], 422);
        }

        DB::transaction(function () use ($order) {
            $order->items()->delete();
            $order->delete();
        });

        return response()->noContent();
    }
}
