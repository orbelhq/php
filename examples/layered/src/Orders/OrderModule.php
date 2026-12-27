<?php

declare(strict_types=1);

namespace App\Orders;

use App\Orders\Domain\InvalidOrder;
use App\Orders\Domain\OrderClosed;
use App\Orders\Domain\OrderNotFound;
use App\Orders\Domain\OrderRepository;
use App\Orders\Infrastructure\SqlOrderRepository;
use App\Orders\Interfaces\OrderRoutes;
use Orbel\Foundation\Application;
use Orbel\Http\Problem;
use Orbel\Routing\Group;
use Orbel\Routing\Route;

/**
 * The entry of the orders, that Orbel finds: each port with its adapter, each error of the domain with what the client
 * reads, and the routes.
 */
final class OrderModule
{
    /**
     * @return list<Route|Group>
     */
    public static function routes(Application $app): array
    {
        $app->services([OrderRepository::class => SqlOrderRepository::class])->problems([
            OrderNotFound::class => 404,
            OrderClosed::class => new Problem(
                409,
                'https://example.com/problems/order-closed',
                'The order is closed',
            ),
            InvalidOrder::class => 422,
        ]);

        return OrderRoutes::all();
    }
}
