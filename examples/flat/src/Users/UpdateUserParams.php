<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Validation\Partial;

/**
 * What a change of a user may give: only the fields sent change.
 */
#[Partial]
final class UpdateUserParams extends CreateUserParams {}
