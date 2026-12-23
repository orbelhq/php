<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderNotFound;
use App\Orders\Domain\OrderRepository;
use Closure;
use Orbel\Data\Table;
use Orbel\Data\Tables;
use Orbel\Domain\NotFoundException;
use Override;

/**
 * The orders in the database: the adapter of the port `OrderRepository`.
 */
final readonly class SqlOrderRepository implements OrderRepository
{
    /** @var Table<OrderRow> */
    private Table $table;

    public function __construct(Tables $tables)
    {
        $this->table = $tables->of(OrderRow::class);
    }

    /**
     * A UUID of random bytes (RFC 9562, version 4).
     */
    #[Override]
    public function nextId(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr(ord($bytes[6]) & 0x0F | 0x40);
        $bytes[8] = chr(ord($bytes[8]) & 0x3F | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }

    #[Override]
    public function find(string $id): Order
    {
        return self::known(fn(): OrderRow => $this->table->find($id));
    }

    #[Override]
    public function add(Order $order): void
    {
        $this->table->create(OrderRow::valuesOf($order));
    }

    #[Override]
    public function change(string $id, Closure $change): Order
    {
        $rule = static fn(OrderRow $row): array => OrderRow::valuesOf($change($row->order()));

        return self::known(fn(): OrderRow => $this->table->change($id, $rule));
    }

    /**
     * @param Closure(): OrderRow $read
     *
     * @throws OrderNotFound in the words of the domain, which does not know the table
     */
    private static function known(Closure $read): Order
    {
        try {
            return $read()->order();
        } catch (NotFoundException $error) {
            throw new OrderNotFound('No order has this id.', 0, $error);
        }
    }
}
