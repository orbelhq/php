<?php

declare(strict_types=1);

namespace App\Orders\Application;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderRepository;

/**
 * Shows an order.
 */
final readonly class ShowOrder
{
    public function __construct(private OrderRepository $orders) {}

    public function __invoke(string $id): Order
    {
        return $this->orders->find($id);
    }
}
