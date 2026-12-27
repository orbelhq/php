<?php

declare(strict_types=1);

namespace App\Orders\Interfaces;

use App\Orders\Domain\OrderLine;
use Orbel\Validation\Max;
use Orbel\Validation\Min;
use Orbel\Validation\Params;

/**
 * A line that a client sends, the price of a unit in cents.
 */
final class OrderLineParams extends Params
{
    #[Min(1), Max(80)]
    public string $product;

    #[Min(1), Max(1000)]
    public int $quantity;

    #[Min(0), Max(100_000_000)]
    public int $unit_price;

    public function line(): OrderLine
    {
        return new OrderLine($this->product, $this->quantity, $this->unit_price);
    }
}
