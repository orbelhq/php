<?php

declare(strict_types=1);

namespace App\Orders;

use App\Orders\Domain\InvalidOrder;
use App\Orders\Domain\OrderConfirmed;
use App\Orders\Domain\OrderNotFound;
use App\Orders\Domain\Orders;
use App\Orders\Infrastructure\SqlOrders;
use Orbel\Container\Container;
use Orbel\Foundation\Application;
use Orbel\Http\Problem;

/**
 * Wires the orders: each port to its adapter, and each error of the domain to what the client reads.
 * `bootstrap/routes.php` calls it.
 */
final class OrderModule
{
    public static function register(Application $app): Application
    {
        $app->container->factory(Orders::class, static fn(Container $container): Orders => $container->make(
            SqlOrders::class,
        ));

        return $app->problems([
            OrderNotFound::class => 404,
            OrderConfirmed::class => new Problem(
                409,
                'https://example.com/problems/order-confirmed',
                'Order confirmed',
            ),
            InvalidOrder::class => 422,
        ]);
    }
}
