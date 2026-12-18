<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Http\JsonResource;

/**
 * The JSON shape of a user.
 */
final readonly class UserResource implements JsonResource
{
    public function __construct(private User $user) {}

    public function toArray(): array
    {
        return [
            'id' => $this->user->id,
            'email' => $this->user->email,
            'name' => $this->user->name,
        ];
    }
}
