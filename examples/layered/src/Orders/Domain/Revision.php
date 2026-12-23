<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * Where an order is in its life: its status, and a version that grows with each change.
 */
final readonly class Revision
{
    public function __construct(public OrderStatus $status = OrderStatus::Placed, public int $version = 1) {}

    /**
     * The revision after a payment or a cancellation, which only an order that has neither takes.
     *
     * @throws OrderClosed
     */
    public function close(OrderStatus $status): self
    {
        return $this->status === OrderStatus::Placed
            ? new self($status, $this->version + 1)
            : throw new OrderClosed(sprintf('The order is already %s.', $this->status->value));
    }
}
