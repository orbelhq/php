<?php

declare(strict_types=1);

namespace App\Orders\Interfaces;

use App\Orders\Domain\OrderLine;
use App\Orders\Domain\Purchase;
use Orbel\Validation\ListOf;
use Orbel\Validation\Max;
use Orbel\Validation\Min;
use Orbel\Validation\Params;

/**
 * An order as a client sends it.
 */
final class PlaceOrderParams extends Params
{
    #[Min(1), Max(80)]
    public string $customer;

    /** @var list<OrderLineParams> */
    #[ListOf(OrderLineParams::class), Min(1), Max(50)]
    public array $lines;

    public function purchase(): Purchase
    {
        $lines = array_map(static fn(OrderLineParams $line): OrderLine => $line->line(), $this->lines);

        return new Purchase($this->customer, $lines);
    }
}
