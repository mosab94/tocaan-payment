<?php

namespace App\Services\Payments\Gateways;

use App\Models\Order;
use App\Services\Payments\PaymentGatewayInterface;

class PayPalGateway implements PaymentGatewayInterface
{
    public function process(Order $order, float $amount): array
    {
        // Simulate PayPal processing logic

        return [
            'success' => true,
            'transaction_id' => 'PP-' . uniqid(),
            'error' => null,
        ];
    }
}
