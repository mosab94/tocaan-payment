<?php

namespace App\Enums;

enum PaymentStatusEnum: int
{
    /**
     * Pending
     */
    case Pending = 1;
    /**
     * Successful
     */
    case Successful = 2;
    /**
     * Failed
     */
    case Failed = 3;
}
