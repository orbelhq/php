<?php

declare(strict_types=1);

use App\Users\UserRoutes;
use Orbel\Foundation\Application;

/**
 * What the API serves: the domains of each version.
 */
return static fn(Application $app): Application => $app
    ->version(1, UserRoutes::all());
