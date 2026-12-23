<?php

declare(strict_types=1);

namespace App\Orders\Http;

use App\Orders\Application\ConfirmOrder;
use App\Orders\Application\CreateOrder;
use App\Orders\Application\UpdateOrder;
use App\Orders\Domain\Orders;
use Orbel\Http\Created;
use Orbel\Http\Precondition;

/**
 * Answers the routes of the orders. A read that has no rule needs no use case: it goes through the port. `update()` has
 * its three parameters without its use case, which the constructor takes.
 */
final readonly class OrderController
{
    public function __construct(private Orders $orders, private UpdateOrder $updateOrder) {}

    public function show(string $id): OrderResponse
    {
        return OrderResponse::of($this->orders->find($id));
    }

    public function create(OrderParams $params, CreateOrder $createOrder): Created
    {
        return new Created(OrderResponse::of($createOrder($params->lines())));
    }

    /**
     * Replaces it, when `If-Match` names the version that is stored.
     */
    public function update(string $id, OrderParams $params, Precondition $condition): OrderResponse
    {
        return OrderResponse::of(($this->updateOrder)($id, $params->lines(), $condition->version(...)));
    }

    public function confirm(string $id, ConfirmOrder $confirmOrder): OrderResponse
    {
        return OrderResponse::of($confirmOrder($id));
    }
}
