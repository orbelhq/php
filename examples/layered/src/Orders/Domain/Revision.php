<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * Where an order is in its life: its status, and a version that grows with each change.
 */
final readonly class Revision
{
    public function __construct(public OrderStatus $status = OrderStatus::Open, public int $version = 1) {}

    /**
     * The revision after a change, which only an open order takes.
     *
     * @throws OrderConfirmed
     */
    public function next(OrderStatus $status): self
    {
        return $this->status === OrderStatus::Open
            ? new self($status, $this->version + 1)
            : throw new OrderConfirmed('The order is confirmed: it no longer changes.');
    }
}
