<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Data\Page;
use Orbel\Data\PageRequest;
use Orbel\Http\Created;
use Orbel\Http\Precondition;

/**
 * Answers the routes of the users.
 */
final readonly class UserController
{
    public function __construct(private UserService $service) {}

    /**
     * @return Page<UserResponse>
     */
    public function list(PageRequest $page, ListUsersParams $params): Page
    {
        return $this->service->list($page, $params)->map(UserResponse::of(...));
    }

    public function show(int $id): UserResponse
    {
        return UserResponse::of($this->service->find($id));
    }

    public function create(CreateUserParams $params): Created
    {
        return new Created(UserResponse::of($this->service->create($params)));
    }

    /**
     * Changes the fields sent, unless `If-Match` names another version of it.
     */
    public function update(int $id, UpdateUserParams $params, Precondition $condition): UserResponse
    {
        $check = $condition->on(UserResponse::of(...));

        return UserResponse::of($this->service->update($id, $params, $check));
    }

    /**
     * Deletes it, unless `If-Match` names another version of it.
     */
    public function delete(int $id, Precondition $condition): void
    {
        $this->service->delete($id, $condition->on(UserResponse::of(...)));
    }

    /**
     * Deactivates it, unless `If-Match` names another version of it.
     */
    public function deactivate(int $id, Precondition $condition): UserResponse
    {
        return UserResponse::of($this->service->deactivate($id, $condition->on(UserResponse::of(...))));
    }
}
