<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Validation\Email;
use Orbel\Validation\Lowercase;
use Orbel\Validation\Max;
use Orbel\Validation\Min;
use Orbel\Validation\Params;
use Orbel\Validation\Partial;

/**
 * What a change of a user may give: only the fields sent change.
 */
#[Partial]
final class UpdateUserParams extends Params
{
    #[Email, Lowercase, Max(254)]
    public string $email;

    #[Min(1), Max(80)]
    public string $name;
}
