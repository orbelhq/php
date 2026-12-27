<?php

declare(strict_types=1);

namespace App\Orders\Interfaces;

use App\Orders\Application\CancelOrder;
use App\Orders\Application\PayOrder;
use App\Orders\Application\PlaceOrder;
use App\Orders\Application\ShowOrder;
use Orbel\Http\Created;
use Orbel\Http\Precondition;

/**
 * Answers the routes of the orders: each method asks for its use case. An order is paid or cancelled when `If-Match`
 * names the version that is stored.
 */
final readonly class OrderController
{
    public function create(PlaceOrderParams $params, PlaceOrder $placeOrder): Created
    {
        return new Created(OrderResponse::of($placeOrder($params->purchase())));
    }

    public function show(string $id, ShowOrder $showOrder): OrderResponse
    {
        return OrderResponse::of($showOrder($id));
    }

    public function pay(string $id, Precondition $condition, PayOrder $payOrder): OrderResponse
    {
        return OrderResponse::of($payOrder($id, $condition->version(...)));
    }

    public function cancel(string $id, Precondition $condition, CancelOrder $cancelOrder): OrderResponse
    {
        return OrderResponse::of($cancelOrder($id, $condition->version(...)));
    }
}
