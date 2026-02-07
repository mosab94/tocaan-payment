<?php

namespace App\Services\Payments\Gateways;

use App\Models\Order;
use App\Services\Payments\PaymentGatewayInterface;

class CreditCardGateway implements PaymentGatewayInterface
{
    public function process(Order $order, float $amount): array
    {
        // Simulate credit card processing logic

        return [
            'success' => true,
            'transaction_id' => 'CC-'.uniqid(),
            'error' => null,
        ];
    }
}
