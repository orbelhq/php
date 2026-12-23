<?php

declare(strict_types=1);

namespace App\Orders\Application;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderLine;
use App\Orders\Domain\Orders;

/**
 * Places an order.
 */
final readonly class CreateOrder
{
    public function __construct(private Orders $orders) {}

    /**
     * @param list<OrderLine> $lines
     */
    public function __invoke(array $lines): Order
    {
        $order = Order::place($lines);
        $this->orders->add($order);

        return $order;
    }
}
