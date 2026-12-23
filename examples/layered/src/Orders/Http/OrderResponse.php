<?php

declare(strict_types=1);

namespace App\Orders\Http;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderStatus;
use Orbel\Http\Response;
use Orbel\Validation\ListOf;
use Override;

/**
 * The JSON of an order, whose version is its `ETag`.
 *
 * @extends Response<Order>
 */
final class OrderResponse extends Response
{
    public string $id;

    public string $customer;

    /** @var list<OrderLineResponse> */
    #[ListOf(OrderLineResponse::class)]
    public array $lines;

    public OrderStatus $status;

    public int $total;

    #[Override]
    public static function of(object $model): static
    {
        $response = new static();
        $response->id = $model->id;
        $response->customer = $model->purchase->customer;
        $response->lines = array_map(OrderLineResponse::of(...), $model->purchase->lines);
        $response->status = $model->revision->status;
        $response->total = $model->purchase->total();

        return $response->etag($model->revision->version);
    }
}
