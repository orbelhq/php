<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderLine;
use App\Orders\Domain\OrderStatus;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Id;
use Orbel\Data\Model;

/**
 * A row of the table `order_rows`: the order as it is stored, its lines in JSON.
 */
#[Model]
#[Entity]
final class OrderRow
{
    #[Id, Column]
    public private(set) string $id;

    #[Column]
    public private(set) string $customer;

    #[Column]
    public private(set) OrderStatus $status;

    #[Column]
    public private(set) int $version;

    /** @var list<array{product: string, quantity: int, unit_price: int}> */
    #[Column]
    public private(set) array $lines;

    public function order(): Order
    {
        $lines = array_map(static fn(array $line): OrderLine => new OrderLine(...$line), $this->lines);

        return new Order($this->id, $this->customer, $lines, $this->status, $this->version);
    }

    /**
     * Takes the values of an order.
     */
    public function hold(Order $order): self
    {
        $this->id = $order->id;
        $this->customer = $order->customer;
        $this->status = $order->status;
        $this->version = $order->version;
        $this->lines = array_map(static fn(OrderLine $line): array => [
            'product' => $line->product,
            'quantity' => $line->quantity,
            'unit_price' => $line->unit_price,
        ], $order->lines);

        return $this;
    }
}
