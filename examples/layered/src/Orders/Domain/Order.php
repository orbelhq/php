<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * An order, the aggregate that keeps its rules: it is paid or cancelled, once, and never changes after that.
 */
final readonly class Order
{
    public function __construct(public string $id, public Purchase $purchase, public Revision $revision) {}

    public static function place(string $id, Purchase $purchase): self
    {
        return new self($id, $purchase, new Revision());
    }

    /**
     * @throws OrderClosed
     */
    public function pay(): self
    {
        return new self($this->id, $this->purchase, $this->revision->close(OrderStatus::Paid));
    }

    /**
     * @throws OrderClosed
     */
    public function cancel(): self
    {
        return new self($this->id, $this->purchase, $this->revision->close(OrderStatus::Cancelled));
    }
}
