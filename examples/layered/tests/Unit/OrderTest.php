<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Orders\Domain\InvalidOrder;
use App\Orders\Domain\Order;
use App\Orders\Domain\OrderClosed;
use App\Orders\Domain\OrderLine;
use App\Orders\Domain\OrderStatus;
use App\Orders\Domain\Purchase;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * The rules of an order, without HTTP nor a database.
 */
final class OrderTest extends TestCase
{
    public function testAnOrderCostsTheSumOfItsLines(): void
    {
        self::assertSame(19100, self::placed()->purchase->total());
    }

    public function testAnOrderIsPlacedInItsFirstVersionWithAnIdOfItsOwn(): void
    {
        $order = self::placed();

        self::assertSame([OrderStatus::Placed, 1], [$order->revision->status, $order->revision->version]);
        self::assertMatchesRegularExpression('/^[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}\z/', $order->id);
        self::assertNotSame($order->id, self::placed()->id);
    }

    public function testAnOrderIsPaidOrCancelledInItsNextVersion(): void
    {
        $order = self::placed();
        $paid = $order->pay();
        $cancelled = $order->cancel();

        self::assertSame([OrderStatus::Paid, 2], [$paid->revision->status, $paid->revision->version]);
        self::assertSame([OrderStatus::Cancelled, 2], [$cancelled->revision->status, $cancelled->revision->version]);
        self::assertSame([$order->id, $order->id], [$paid->id, $cancelled->id]);
    }

    public function testAPaidOrderIsNotCancelled(): void
    {
        $order = self::placed()->pay();

        $this->expectExceptionObject(new OrderClosed('The order is already paid.'));
        $order->cancel();
    }

    public function testACancelledOrderIsNotPaid(): void
    {
        $order = self::placed()->cancel();

        $this->expectExceptionObject(new OrderClosed('The order is already cancelled.'));
        $order->pay();
    }

    public function testAnOrderHasALine(): void
    {
        $this->expectExceptionObject(new InvalidOrder('An order has a line at least.'));

        new Purchase('Ada', []);
    }

    #[TestWith([0, 3550])]
    #[TestWith([1, -1])]
    public function testALineHasAProductAndAPrice(int $quantity, int $price): void
    {
        $this->expectExceptionObject(
            new InvalidOrder('A line orders one product or more, at a price that is not below zero.'),
        );

        new OrderLine('Lamp', $quantity, $price);
    }

    private static function placed(): Order
    {
        return Order::place(new Purchase('Ada', [new OrderLine('Lamp', 2, 3550), new OrderLine('Desk', 1, 12000)]));
    }
}
