<?php

declare(strict_types=1);

namespace App\Orders\Interfaces;

use App\Orders\Domain\OrderLine;
use Orbel\Http\Response;

/**
 * The JSON of a line of an order.
 *
 * @extends Response<OrderLine>
 */
final class OrderLineResponse extends Response
{
    public string $product;

    public int $quantity;

    public int $unit_price;
}
