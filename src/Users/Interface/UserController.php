<?php

declare(strict_types=1);

namespace App\Users\Interface;

use App\Users\Application\UserService;
use Orbel\Domain\Page;
use Orbel\Domain\Paginated;
use Orbel\Http\Input;

/**
 * One method per route of UserRoutes, each calls one use case of UserService. An unknown id answers 404
 * by itself.
 */
final readonly class UserController
{
    /** The filters and the sort of index(). */
    public const array INDEX = ['name' => 'string', 'sort' => 'in:id,-id,name,-name'];

    /** The fields of store(). */
    public const array STORE = [
        'email' => 'required|email|lowercase|unique:users',
        'name' => 'required|string|max:80',
    ];

    /** The fields of update(), each optional. */
    public const array UPDATE = ['email' => 'email|lowercase|unique:users', 'name' => 'string|max:80'];

    public function __construct(private UserService $service) {}

    /**
     * GET /v1/users: the users, 20 per page (?page=2), filtered and sorted (?name=Ada&sort=-id).
     *
     * @return Paginated<UserResource>
     */
    public function index(Page $page, Input $input): Paginated
    {
        return UserResource::collection($this->service->list($page, $input->all()));
    }

    /**
     * GET /v1/users/1: one user.
     */
    public function show(int $id): UserResource
    {
        return UserResource::make($this->service->find($id));
    }

    /**
     * POST /v1/users: creates a user from the validated body, answers 201 with its Location.
     */
    public function store(Input $input): UserResource
    {
        return UserResource::make($this->service->create($input->all()));
    }

    /**
     * PATCH /v1/users/1: changes the fields sent.
     */
    public function update(int $id, Input $input): UserResource
    {
        return UserResource::make($this->service->change($id, $input->all()));
    }

    /**
     * DELETE /v1/users/1: deletes the user, answers 204.
     */
    public function destroy(int $id): void
    {
        $this->service->delete($id);
    }
}
