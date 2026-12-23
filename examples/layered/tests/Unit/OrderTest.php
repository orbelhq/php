<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Orders\Domain\InvalidOrder;
use App\Orders\Domain\Order;
use App\Orders\Domain\OrderConfirmed;
use App\Orders\Domain\OrderLine;
use App\Orders\Domain\OrderStatus;
use PHPUnit\Framework\TestCase;

/**
 * The rules of an order, without HTTP nor a database.
 */
final class OrderTest extends TestCase
{
    public function testAnOrderAddsItsLinesUpAndCountsItsChanges(): void
    {
        $order = Order::place([new OrderLine('PEN', 3, 200), new OrderLine('INK', 1, 450)]);
        $changed = $order->withLines([new OrderLine('INK', 2, 450)]);

        self::assertSame([1050, 1], [$order->total(), $order->revision->version]);
        self::assertSame([900, 2], [$changed->total(), $changed->revision->version]);
        self::assertSame($order->id, $changed->id);
    }

    public function testAConfirmedOrderNoLongerChanges(): void
    {
        $order = Order::place([new OrderLine('PEN', 1, 200)])->confirmed();
        self::assertSame(OrderStatus::Confirmed, $order->revision->status);

        $this->expectException(OrderConfirmed::class);
        $order->withLines([new OrderLine('PEN', 2, 200)]);
    }

    public function testAnOrderHasALine(): void
    {
        $this->expectExceptionObject(new InvalidOrder('An order has a line at least.'));

        Order::place([]);
    }

    public function testALineOrdersAProduct(): void
    {
        $this->expectException(InvalidOrder::class);

        new OrderLine('PEN', 0, 200);
    }
}
