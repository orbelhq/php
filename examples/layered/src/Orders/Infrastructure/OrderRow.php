<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderLine;
use App\Orders\Domain\OrderStatus;
use App\Orders\Domain\Purchase;
use App\Orders\Domain\Revision;
use Orbel\Data\Model;

/**
 * A row of the table `order_rows`: the order as it is stored, its lines in JSON.
 */
#[Model]
final readonly class OrderRow
{
    public string $id;

    public string $customer;

    public OrderStatus $status;

    public int $version;

    /** @var list<array{product: string, quantity: int, unit_price: int}> */
    public array $lines;

    public function order(): Order
    {
        $lines = array_map(static fn(array $line): OrderLine => new OrderLine(...$line), $this->lines);

        return new Order($this->id, new Purchase($this->customer, $lines), new Revision($this->status, $this->version));
    }

    /**
     * @return array<string, mixed> the values of the row of an order
     */
    public static function valuesOf(Order $order): array
    {
        return [
            'id' => $order->id,
            'customer' => $order->purchase->customer,
            'status' => $order->revision->status,
            'version' => $order->revision->version,
            'lines' => array_map(get_object_vars(...), $order->purchase->lines),
        ];
    }
}
