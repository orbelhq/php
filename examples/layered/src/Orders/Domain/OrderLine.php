<?php

declare(strict_types=1);

namespace App\Orders\Domain;

/**
 * A line of an order: a product, how many, and the price of one in cents.
 */
final readonly class OrderLine
{
    /**
     * @throws InvalidOrder
     */
    public function __construct(public string $sku, public int $quantity, public int $price)
    {
        if ($quantity < 1 || $price < 0) {
            throw new InvalidOrder('A line orders one product or more, at a price that is not below zero.');
        }
    }

    public function total(): int
    {
        return $this->quantity * $this->price;
    }
}
