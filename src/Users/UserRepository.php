<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Data\Repository;

/**
 * Stores users in storage/data/users.json: enough to prototype without a database.
 *
 * @extends Repository<User>
 */
final class UserRepository extends Repository
{
    protected string $model = User::class;
}
