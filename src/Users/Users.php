<?php

declare(strict_types=1);

namespace App\Users;

use App\Users\Application\UserService;
use App\Users\Domain\User;

/**
 * The façade of the users: the only class that another module calls. It offers what the others need, and no more.
 */
final readonly class Users
{
    public function __construct(private UserService $service) {}

    /**
     * An unknown id answers 404 by itself.
     */
    public function find(int $id): User
    {
        return $this->service->find($id);
    }
}
