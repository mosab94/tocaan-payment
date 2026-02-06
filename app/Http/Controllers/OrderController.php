<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    /**
     * List
     *
     * View Orders: Retrieve all orders or filter by status (pending, confirmed, cancelled).
     */
    public function index(Request $request)
    {
        $request->validate([
            'status_id' => [Rule::enum(OrderStatusEnum::class)],
        ]);
        $query = Order::with('items')->withSum('items as total', DB::raw('price * quantity'))->where('user_id', auth()->id());

        if ($request->status_id) {
            $query->where('order_status_id', $request->status_id);
        }

        return OrderResource::collection($query->cursorPaginate(10));
    }

    /**
     * Store
     *
     * Create Order: Accept user details, purchased items (product name, quantity, price), and calculate the total.
     */
    public function store(Request $request)
    {
        $validated = fluent(
            $request->validate([
                'items' => 'required|array|min:1',
                'items.*.product_name' => 'required|string',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.price' => 'required|numeric|min:0',
            ])
        );

        DB::transaction(function () use ($validated) {
            Order::create([
                'user_id' => auth()->id(),
                'order_status_id' => OrderStatusEnum::Pending->value
            ])
                ->items()->createMany($validated->items);
        });
    }


    /**
     * Update
     *
     * Update Order: Modify existing order details.
     *
     * @TODO: only if no payments are associated
     */
    public function update(Request $request, Order $order)
    {
        Gate::authorize('update', $order);
        $validated = fluent(
            $request->validate([
                'status_id' => [Rule::enum(OrderStatusEnum::class)],
                'items' => 'array|min:1',
                'items.*.product_name' => 'required|string',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.price' => 'required|numeric|min:0',
            ])
        );

        DB::transaction(function () use ($order, $validated) {
            if ($validated->status_id) {
                $order->update(['order_status_id' => $validated->status_id]);
            }

            if ($validated->items) {
                $order->items()->delete();
                $order->items()->createMany($validated->items);
            }
        });
    }

    /**
     * Destroy
     *
     * Delete Order: Delete an order (only if no payments are associated).
     *
     * @TODO: only if no payments are associated
     */
    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);

        DB::transaction(function () use ($order) {
            $order->items()->delete();
            $order->delete();
        });
    }
}
