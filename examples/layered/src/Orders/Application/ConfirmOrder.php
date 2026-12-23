<?php

declare(strict_types=1);

namespace App\Orders\Application;

use App\Orders\Domain\Order;
use App\Orders\Domain\Orders;

/**
 * Confirms an open order, once.
 */
final readonly class ConfirmOrder
{
    public function __construct(private Orders $orders) {}

    public function __invoke(string $id): Order
    {
        return $this->orders->change($id, static fn(Order $order): Order => $order->confirmed());
    }
}
