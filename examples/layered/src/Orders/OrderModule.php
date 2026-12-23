<?php

declare(strict_types=1);

namespace App\Orders;

use App\Orders\Domain\InvalidOrder;
use App\Orders\Domain\OrderClosed;
use App\Orders\Domain\OrderNotFound;
use App\Orders\Domain\OrderRepository;
use App\Orders\Infrastructure\SqlOrderRepository;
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
        $orders = static fn(Container $container): OrderRepository => $container->make(SqlOrderRepository::class);
        $app->container->factory(OrderRepository::class, $orders);

        return $app->problems([
            OrderNotFound::class => 404,
            OrderClosed::class => new Problem(
                409,
                'https://example.com/problems/order-closed',
                'The order is closed',
            ),
            InvalidOrder::class => 422,
        ]);
    }
}
