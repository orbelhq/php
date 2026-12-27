<?php

declare(strict_types=1);

namespace App\Users;

use Closure;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Orbel\Data\Page;
use Orbel\Data\PageRequest;
use Orbel\Doctrine\Entities;
use Orbel\Domain\NotFoundException;
use Orbel\Domain\TakenException;

/**
 * Reads and changes the users. Every other domain goes through it.
 */
final readonly class UserService
{
    public function __construct(private Entities $entities) {}

    /**
     * @return Page<User>
     */
    public function list(PageRequest $page, ListUsersParams $params): Page
    {
        return $this->entities->page(User::class, $page, $params);
    }

    public function find(int $id): User
    {
        return $this->entities->store()->find(User::class, $id) ?? throw self::unknown($id);
    }

    public function create(CreateUserParams $params): User
    {
        return $this->entities->transaction(function (EntityManagerInterface $store) use ($params): User {
            $user = self::unique($store, $this->entities->fill(new User(), $params));
            $store->persist($user);

            return $user;
        });
    }

    /**
     * Changes the fields sent, once the check accepts what is stored.
     *
     * @param (Closure(User): void)|null $check
     */
    public function update(int $id, UpdateUserParams $params, ?Closure $check = null): User
    {
        return $this->entities->transaction(function (EntityManagerInterface $store) use ($id, $params, $check): User {
            $user = $this->entities->fill(self::held($store, $id, $check), $params);

            return self::unique($store, $user);
        });
    }

    /**
     * Deletes it, once the check accepts what is stored.
     *
     * @param (Closure(User): void)|null $check
     */
    public function delete(int $id, ?Closure $check = null): void
    {
        $this->entities->transaction(
            static fn(EntityManagerInterface $store) => $store->remove(self::held($store, $id, $check)),
        );
    }

    /**
     * Deactivates the user in one step, once the check accepts what is stored: of two requests at once, the second is
     * refused.
     *
     * @param (Closure(User): void)|null $check
     */
    public function deactivate(int $id, ?Closure $check = null): User
    {
        return $this->entities->transaction(static function (EntityManagerInterface $store) use ($id, $check): User {
            $user = self::held($store, $id, $check);
            $user->deactivate();

            return $user;
        });
    }

    /**
     * What is stored, once the check accepts it: no other request changes it before the end of the transaction.
     *
     * @param (Closure(User): void)|null $check
     */
    private static function held(EntityManagerInterface $store, int $id, ?Closure $check): User
    {
        $user = $store->find(User::class, $id, LockMode::PESSIMISTIC_WRITE) ?? throw self::unknown($id);

        if ($check !== null) {
            $check($user);
        }

        return $user;
    }

    /**
     * The user, whose email no other one has. Of two requests at once with the same, the constraint of the table
     * refuses the second, with `409`.
     *
     * @throws TakenException which names the field, with `422`
     */
    private static function unique(EntityManagerInterface $store, User $user): User
    {
        $same = $store->getRepository(User::class)->findOneBy(['email' => $user->email]);

        return $same === null || $same === $user ? $user : throw new TakenException('email');
    }

    private static function unknown(int $id): NotFoundException
    {
        return new NotFoundException(sprintf('Nothing in users has the id %d.', $id));
    }
}
