<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Validation\OneOf;
use Orbel\Validation\Params;

/**
 * How a list of users is filtered and sorted: `?name=Ada&sort=-id`.
 */
final class ListUsersParams extends Params
{
    public ?string $name = null;

    #[OneOf('id', '-id', 'name', '-name')]
    public string $sort = 'id';
}
