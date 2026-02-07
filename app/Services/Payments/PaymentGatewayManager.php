<?php

namespace App\Services\Payments;

use App\Enums\PaymentMethodEnum;
use App\Services\Payments\Gateways\CreditCardGateway;
use App\Services\Payments\Gateways\PayPalGateway;
use InvalidArgumentException;

class PaymentGatewayManager
{
    public function getGateway(PaymentMethodEnum $method): PaymentGatewayInterface
    {
        return match ($method) {
            PaymentMethodEnum::CreditCard => new CreditCardGateway,
            PaymentMethodEnum::PayPal => new PayPalGateway,
            default => throw new InvalidArgumentException("Payment method [{$method->value}] not supported."),
        };
    }
}
