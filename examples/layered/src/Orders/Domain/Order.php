<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * An order, the aggregate that keeps its rules: it is paid or cancelled, once, and never changes after that. Its
 * version grows with each change.
 */
final readonly class Order
{
    /**
     * @param list<OrderLine> $lines
     */
    public function __construct(
        public string $id,
        public string $customer,
        public array $lines,
        public OrderStatus $status,
        public int $version,
    ) {}

    public static function place(string $id, Purchase $purchase): self
    {
        return new self($id, $purchase->customer, $purchase->lines, OrderStatus::Placed, 1);
    }

    /**
     * What the customer pays, in cents.
     */
    public function total(): int
    {
        return array_sum(array_map(static fn(OrderLine $line): int => $line->total(), $this->lines));
    }

    /**
     * @throws OrderClosed
     */
    public function pay(): self
    {
        return $this->close(OrderStatus::Paid);
    }

    /**
     * @throws OrderClosed
     */
    public function cancel(): self
    {
        return $this->close(OrderStatus::Cancelled);
    }

    private function close(OrderStatus $status): self
    {
        return $this->status === OrderStatus::Placed
            ? new self($this->id, $this->customer, $this->lines, $status, $this->version + 1)
            : throw new OrderClosed(sprintf('The order is already %s.', $this->status->value));
    }
}
