<?php

declare(strict_types=1);

namespace App\Orders\Interfaces;

use Orbel\Routing\Group;
use Orbel\Routing\Route;

/**
 * The routes of the orders. They are an example, open to anyone: protect yours with `->requireSession()`. Without a
 * session, all the clients share the keys of `Idempotency-Key`: they send random ones, such as UUIDs.
 */
final class OrderRoutes
{
    /**
     * @return list<Route|Group>
     */
    public static function all(): array
    {
        return [
            Route::post('/orders', [OrderController::class, 'create'])
                ->summary('Place an order, once per Idempotency-Key')
                ->returns(OrderResponse::class)
                ->idempotent(),
            Route::get('/orders/{id:uuid}', [OrderController::class, 'show'])
                ->summary('Show an order'),
            Route::post('/orders/{id:uuid}/pay', [OrderController::class, 'pay'])
                ->summary('Pay an order')
                ->requirePrecondition(),
            Route::post('/orders/{id:uuid}/cancel', [OrderController::class, 'cancel'])
                ->summary('Cancel an order')
                ->requirePrecondition(),
        ];
    }
}
