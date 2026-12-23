<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * An order, the aggregate that keeps its rules: it has a line at least, and changes only while it is open.
 */
final readonly class Order
{
    /**
     * @param list<OrderLine> $lines
     *
     * @throws InvalidOrder without a line
     */
    public function __construct(public string $id, public array $lines, public Revision $revision)
    {
        if ($lines === []) {
            throw new InvalidOrder('An order has a line at least.');
        }
    }

    /**
     * @param list<OrderLine> $lines
     *
     * @throws InvalidOrder
     */
    public static function place(array $lines): self
    {
        return new self(OrderId::next(), $lines, new Revision());
    }

    /**
     * @param list<OrderLine> $lines
     *
     * @throws InvalidOrder|OrderConfirmed
     */
    public function withLines(array $lines): self
    {
        return new self($this->id, $lines, $this->revision->next(OrderStatus::Open));
    }

    /**
     * @throws OrderConfirmed the second time
     */
    public function confirmed(): self
    {
        return new self($this->id, $this->lines, $this->revision->next(OrderStatus::Confirmed));
    }

    public function total(): int
    {
        return array_sum(array_map(static fn(OrderLine $line): int => $line->total(), $this->lines));
    }
}
