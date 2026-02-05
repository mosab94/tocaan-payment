<?php

namespace App\Enums;

enum OrderStatusEnum: int
{
    /**
     * Pending
     */
    case Pending = 1;
    /**
     * Confirmed
     */
    case Confirmed = 2;
    /**
     * Cancelled
     */
    case Cancelled = 3;
}
