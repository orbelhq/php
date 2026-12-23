<?php

declare(strict_types=1);

use App\Users\UserRoutes;
use Orbel\Foundation\Application;

/**
 * What the API serves: the domains of each version, then the seeds.
 */
return static fn(Application $app): Application => $app
    ->version(1, UserRoutes::all())
    ->seeds('users');
