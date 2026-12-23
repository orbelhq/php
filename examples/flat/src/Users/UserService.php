<?php

declare(strict_types=1);

namespace App\Users;

use Closure;
use Orbel\Data\Page;
use Orbel\Data\PageRequest;
use Orbel\Data\Table;
use Orbel\Data\Tables;

/**
 * Reads and changes the users. Every other domain goes through it.
 * An unknown id answers 404 by itself.
 */
final readonly class UserService
{
    /** @var Table<User> */
    private Table $table;

    public function __construct(Tables $tables)
    {
        $this->table = $tables->of(User::class);
    }

    /**
     * @return Page<User>
     */
    public function list(PageRequest $page, ListUsersParams $params): Page
    {
        return $this->table->paginate($page, $params);
    }

    public function find(int $id): User
    {
        return $this->table->find($id);
    }

    public function create(CreateUserParams $params): User
    {
        return $this->table->create([...$params, 'active' => true]);
    }

    /**
     * Changes the fields sent, once the check accepts what is stored.
     *
     * @param (Closure(User): void)|null $check
     */
    public function update(int $id, UpdateUserParams $params, ?Closure $check = null): User
    {
        return $this->table->update($id, $params, $check);
    }

    /**
     * Deletes it, once the check accepts what is stored.
     *
     * @param (Closure(User): void)|null $check
     */
    public function delete(int $id, ?Closure $check = null): void
    {
        $this->table->delete($id, $check);
    }

    /**
     * Deactivates the user in one step, once the check accepts what is stored: of two requests at once, the second is
     * refused.
     *
     * @param (Closure(User): void)|null $check
     */
    public function deactivate(int $id, ?Closure $check = null): User
    {
        return $this->table->change($id, static function (User $user) use ($check): array {
            if ($check !== null) {
                $check($user);
            }

            return $user->deactivated();
        });
    }
}
