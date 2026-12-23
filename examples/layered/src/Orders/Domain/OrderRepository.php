<?php

declare(strict_types=1);

namespace App\Orders\Domain;

use Closure;

/**
 * Where the orders are kept: a port, which the infrastructure implements.
 */
interface OrderRepository
{
    /**
     * An id that no order has: a UUID, which an order has before it is stored.
     */
    public function nextId(): string;

    /**
     * @throws OrderNotFound
     */
    public function find(string $id): Order;

    public function add(Order $order): void;

    /**
     * Applies a change to the stored order as one step: of two changes at once, the second gets what the first stored.
     *
     * @param Closure(Order): Order $change
     *
     * @throws OrderNotFound
     */
    public function change(string $id, Closure $change): Order;
}
