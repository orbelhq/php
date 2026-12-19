<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Http\HttpException;
use Orbel\Http\Input;
use Orbel\Http\Json;
use Psr\Http\Message\ResponseInterface;

final readonly class UserController
{
    public function __construct(private UserRepository $users) {}

    public function show(int $id): UserResource
    {
        $user = $this->users->find($id) ?? throw new HttpException(404, sprintf('User %d does not exist.', $id));

        return UserResource::make($user);
    }

    public function store(Input $input): ResponseInterface
    {
        return Json::created(UserResource::make($this->users->create($input->all())));
    }

    public function destroy(int $id): null
    {
        if (!$this->users->delete($id)) {
            throw new HttpException(404, sprintf('User %d does not exist.', $id));
        }

        return null;
    }
}
