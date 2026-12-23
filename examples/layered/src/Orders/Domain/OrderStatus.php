<?php

declare(strict_types=1);

namespace App\Orders\Domain;

enum OrderStatus: string
{
    case Placed = 'placed';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
}
