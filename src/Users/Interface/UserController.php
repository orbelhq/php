<?php

declare(strict_types=1);

namespace App\Users\Interface;

use App\Users\Users;
use Orbel\Http\Input;
use Orbel\Http\Page;
use Orbel\Http\Paginated;

/**
 * One method per route of routes/v1.php, each through the Users façade. An unknown id answers 404 by itself.
 */
final readonly class UserController
{
    public function __construct(private Users $users) {}

    /**
     * GET /v1/users: the users, 20 per page (?page=2), filtered and sorted (?name=Ada&sort=-id).
     *
     * @return Paginated<UserResource>
     */
    public function index(Page $page, Input $input): Paginated
    {
        return UserResource::collection($this->users->list($page, $input));
    }

    /**
     * GET /v1/users/1: one user.
     */
    public function show(int $id): UserResource
    {
        return UserResource::make($this->users->find($id));
    }

    /**
     * POST /v1/users: creates a user from the validated body, answers 201 with its Location.
     */
    public function store(Input $input): UserResource
    {
        return UserResource::make($this->users->create($input));
    }

    /**
     * PATCH /v1/users/1: changes the fields sent.
     */
    public function update(int $id, Input $input): UserResource
    {
        return UserResource::make($this->users->change($id, $input));
    }

    /**
     * DELETE /v1/users/1: deletes the user, answers 204.
     */
    public function destroy(int $id): void
    {
        $this->users->delete($id);
    }
}
