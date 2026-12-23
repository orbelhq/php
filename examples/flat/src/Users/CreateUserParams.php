<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Validation\Email;
use Orbel\Validation\Lowercase;
use Orbel\Validation\Max;
use Orbel\Validation\Min;
use Orbel\Validation\Params;

/**
 * What a request that creates a user must give.
 */
final class CreateUserParams extends Params
{
    #[Email, Lowercase, Max(254)]
    public string $email;

    #[Min(1), Max(80)]
    public string $name;
}
