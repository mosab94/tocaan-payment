<?php

namespace App\Services\Payments;

use App\Enums\OrderStatusEnum;
use App\Enums\PaymentMethodEnum;
use App\Enums\PaymentStatusEnum;
use App\Models\Order;
use App\Models\Payment;
use Exception;

class PaymentService
{
    public function __construct(
        protected PaymentGatewayManager $gatewayManager
    ) {}

    public function process(Order $order, PaymentMethodEnum $method, float $amount): Payment
    {
        if ($order->order_status_id !== OrderStatusEnum::Confirmed) {
            throw new Exception('Payments can only be processed for orders in the confirmed status.');
        }

        $gateway = $this->gatewayManager->getGateway($method);

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method_id' => $method,
            'amount' => $amount,
            'payment_status_id' => PaymentStatusEnum::Pending,
        ]);

        $result = $gateway->process($order, $amount);

        if ($result['success']) {
            $payment->update([
                'payment_status_id' => PaymentStatusEnum::Successful,
                'transaction_id' => $result['transaction_id'],
            ]);
        } else {
            $payment->update([
                'payment_status_id' => PaymentStatusEnum::Failed,
                'transaction_id' => $result['transaction_id'],
            ]);
            throw new Exception($result['error'] ?? 'Payment failed.');
        }

        return $payment;
    }
}
