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
    private const string ID = '0b7e2d2c-9a1f-4c55-8f6e-3d1c5a7b9e10';

    public function testAnOrderCostsTheSumOfItsLines(): void
    {
        self::assertSame(19100, self::placed()->purchase->total());
    }

    public function testAnOrderIsPlacedInItsFirstVersionWithTheIdGiven(): void
    {
        $order = self::placed();

        self::assertSame([OrderStatus::Placed, 1], [$order->revision->status, $order->revision->version]);
        self::assertSame(self::ID, $order->id);
    }

    public function testAnOrderIsPaidOrCancelledInItsNextVersion(): void
    {
        $order = self::placed();
        $paid = $order->pay();
        $cancelled = $order->cancel();

        self::assertSame([OrderStatus::Paid, 2], [$paid->revision->status, $paid->revision->version]);
        self::assertSame([OrderStatus::Cancelled, 2], [$cancelled->revision->status, $cancelled->revision->version]);
        self::assertSame([self::ID, self::ID], [$paid->id, $cancelled->id]);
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
        $lines = [new OrderLine('Lamp', 2, 3550), new OrderLine('Desk', 1, 12000)];

        return Order::place(self::ID, new Purchase('Ada', $lines));
    }
}
