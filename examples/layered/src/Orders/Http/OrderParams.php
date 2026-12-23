<?php

declare(strict_types=1);

namespace App\Orders\Http;

use App\Orders\Domain\OrderLine;
use Orbel\Validation\ListOf;
use Orbel\Validation\Max;
use Orbel\Validation\Min;
use Orbel\Validation\Params;

/**
 * An order as a client sends it, whole, to create it or to replace it.
 */
final class OrderParams extends Params
{
    /** @var list<OrderLineParams> */
    #[ListOf(OrderLineParams::class), Min(1), Max(50)]
    public array $lines;

    /**
     * @return list<OrderLine>
     */
    public function lines(): array
    {
        return array_map(static fn(OrderLineParams $line): OrderLine => $line->line(), $this->lines);
    }
}
