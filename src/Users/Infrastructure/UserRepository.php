<?php

declare(strict_types=1);

namespace App\Users\Infrastructure;

use App\Users\Domain\User;
use Orbel\Data\Repository;

/**
 * Reads and writes storage/data/users.json, or the SQL table users with STORAGE_DRIVER=database. Only Application/
 * uses it.
 *
 * @extends Repository<User>
 */
final class UserRepository extends Repository
{
    protected string $model = User::class;
}
