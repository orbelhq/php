<?php

declare(strict_types=1);

namespace App\Orders\Application;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderRepository;
use App\Orders\Domain\Purchase;

/**
 * Places an order for a customer.
 */
final readonly class PlaceOrder
{
    public function __construct(private OrderRepository $orders) {}

    public function __invoke(Purchase $purchase): Order
    {
        $order = Order::place($this->orders->nextId(), $purchase);
        $this->orders->add($order);

        return $order;
    }
}
