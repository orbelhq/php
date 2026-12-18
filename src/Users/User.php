<?php

declare(strict_types=1);

namespace App\Users;

/**
 * A user. Its JSON shape is UserResource, the public contract of the API.
 */
final readonly class User
{
    public function __construct(
        public int $id,
        public string $email,
        public string $name,
    ) {}
}
