<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * What a customer orders: a line at least.
 */
final readonly class Purchase
{
    /**
     * @param list<OrderLine> $lines
     *
     * @throws InvalidOrder without a line
     */
    public function __construct(public string $customer, public array $lines)
    {
        if ($lines === []) {
            throw new InvalidOrder('An order has a line at least.');
        }
    }

    /**
     * What the customer pays, in cents.
     */
    public function total(): int
    {
        return array_sum(array_map(static fn(OrderLine $line): int => $line->total(), $this->lines));
    }
}
