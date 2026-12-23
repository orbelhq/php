<?php

declare(strict_types=1);

namespace App\Orders\Application;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderLine;
use App\Orders\Domain\Orders;
use Closure;

/**
 * Replaces the lines of an open order, once the caller accepts its stored version.
 */
final readonly class UpdateOrder
{
    public function __construct(private Orders $orders) {}

    /**
     * @param list<OrderLine> $lines
     * @param Closure(int): void $check gets the stored version, and throws to refuse it
     */
    public function __invoke(string $id, array $lines, Closure $check): Order
    {
        return $this->orders->change($id, static function (Order $order) use ($lines, $check): Order {
            $check($order->revision->version);

            return $order->withLines($lines);
        });
    }
}
