<?php

declare(strict_types=1);

namespace App\Users\Application;

use App\Users\Domain\User;
use App\Users\Infrastructure\UserRepository;
use Orbel\Http\Input;
use Orbel\Http\Page;
use Orbel\Http\Paginated;

/**
 * The use cases of the users, one per method. An unknown id answers 404 by itself.
 */
final readonly class UserService
{
    public function __construct(private UserRepository $repository) {}

    /**
     * The users of a page, filtered and sorted by the query (`?name=Ada&sort=-id`).
     *
     * @return Paginated<User>
     */
    public function list(Page $page, Input $query): Paginated
    {
        return $this->repository->paginate($page, $query);
    }

    public function find(int $id): User
    {
        return $this->repository->get($id);
    }

    public function create(Input $input): User
    {
        return $this->repository->create($input);
    }

    /**
     * Changes the fields sent, and keeps the others.
     */
    public function change(int $id, Input $input): User
    {
        return $this->repository->update($id, $input);
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }
}
