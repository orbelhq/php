<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Data\Repository;

/**
 * Stores users in storage/data/users.json, or in the SQL table users with STORAGE_DRIVER=database.
 *
 * @extends Repository<User>
 */
final class UserRepository extends Repository
{
    protected string $model = User::class;
}
