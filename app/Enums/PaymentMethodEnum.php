<?php

namespace App\Enums;

enum PaymentMethodEnum: int
{
    /**
     * CreditCard
     */
    case CreditCard = 1;
    /**
     * PayPal
     */
    case PayPal = 2;
}
