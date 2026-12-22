<?php

declare(strict_types=1);

namespace App\Users\Application;

use App\Users\Domain\User;
use App\Users\Infrastructure\UserRepository;
use Orbel\Domain\Page;
use Orbel\Domain\Paginated;

/**
 * The use cases of the users, one per method. An unknown id throws a NotFoundException.
 */
final readonly class UserService
{
    public function __construct(private UserRepository $repository) {}

    /**
     * The users of a page, filtered and sorted by the query (`?name=Ada&sort=-id`).
     *
     * @param array<string, mixed> $query
     *
     * @return Paginated<User>
     */
    public function list(Page $page, array $query): Paginated
    {
        return $this->repository->paginate($page, $query);
    }

    public function find(int $id): User
    {
        return $this->repository->get($id);
    }

    /**
     * @param array<string, mixed> $values
     */
    public function create(array $values): User
    {
        return $this->repository->create($values);
    }

    /**
     * Changes the fields sent, and keeps the others.
     *
     * @param array<string, mixed> $values
     */
    public function change(int $id, array $values): User
    {
        return $this->repository->update($id, $values);
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }
}
