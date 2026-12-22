<?php

declare(strict_types=1);

namespace App\Users\Domain;

use Orbel\Data\Model;

/**
 * A user. Its JSON shape is UserResource, the public contract of the API.
 */
#[Model]
final readonly class User
{
    public int $id;

    public string $email;

    public string $name;
}
