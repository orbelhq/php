<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Http\Response;

/**
 * The JSON of a user, the public contract of the API.
 * A stored field that is not here is never sent.
 *
 * @extends Response<User>
 */
final class UserResponse extends Response
{
    public int $id;

    public string $email;

    public string $name;

    public bool $active;
}
