<?php

declare(strict_types=1);

namespace App\Orders\Http;

use App\Orders\Domain\OrderLine;
use Orbel\Validation\Max;
use Orbel\Validation\Min;
use Orbel\Validation\Params;

/**
 * A line that a client sends, its price in cents.
 */
final class OrderLineParams extends Params
{
    #[Min(1), Max(40)]
    public string $sku;

    #[Min(1), Max(1000)]
    public int $quantity;

    #[Min(0), Max(100_000_000)]
    public int $price;

    public function line(): OrderLine
    {
        return new OrderLine($this->sku, $this->quantity, $this->price);
    }
}
