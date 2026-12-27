<?php

declare(strict_types=1);

namespace App\Orders\Infrastructure;

use App\Orders\Domain\Order;
use App\Orders\Domain\OrderNotFound;
use App\Orders\Domain\OrderRepository;
use Closure;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Orbel\Doctrine\Entities;
use Override;

/**
 * The orders in the database: the adapter of the port `OrderRepository`.
 */
final readonly class SqlOrderRepository implements OrderRepository
{
    public function __construct(private Entities $entities) {}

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
        return self::known($this->entities->store()->find(OrderRow::class, $id))->order();
    }

    #[Override]
    public function add(Order $order): void
    {
        $this->entities->transaction(
            static fn(EntityManagerInterface $store) => $store->persist(new OrderRow()->hold($order)),
        );
    }

    #[Override]
    public function change(string $id, Closure $change): Order
    {
        return $this->entities->transaction(static function (EntityManagerInterface $store) use ($id, $change): Order {
            $row = self::known($store->find(OrderRow::class, $id, LockMode::PESSIMISTIC_WRITE));

            return $row->hold($change($row->order()))->order();
        });
    }

    /**
     * @throws OrderNotFound in the words of the domain, which does not know the table
     */
    private static function known(?OrderRow $row): OrderRow
    {
        return $row ?? throw new OrderNotFound('No order has this id.');
    }
}
