<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Http\Resource;

/**
 * The JSON shape of a user: `$this->email` reads the field of the user.
 *
 * @extends Resource<User>
 */
final class UserResource extends Resource
{
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
        ];
    }
}
