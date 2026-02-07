<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    /**
     * List Payments
     *
     * Retrieve payment details for a specific order or all payments.
     */
    public function index(Request $request)
    {
        $request->validate([
            'order_id' => 'integer|exists:orders,id',
        ]);

        $payments = Payment::query()
            ->when($request->order_id, fn($query, $orderId) => $query->where('order_id', $orderId))
            ->whereHas('order', fn($query) => $query->where('user_id', auth()->id()))
            ->paginate(10);

        return PaymentResource::collection($payments);
    }

    /**
     * Process Payment
     *
     * Simulate payment processing for a confirmed order.
     */
    public function store(ProcessPaymentRequest $request)
    {
        $order = Order::findOrFail($request->order_id);

        Gate::authorize('update', $order);

        try {
            $payment = $this->paymentService->process(
                $order,
                $request->enum('payment_method_id', \App\Enums\PaymentMethodEnum::class),
                $request->amount
            );

            return new PaymentResource($payment);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

}
