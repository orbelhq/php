<?php

declare(strict_types=1);

use App\Users\UserRoutes;
use Orbel\Foundation\Application;

/**
 * The API: the limit of each client, the domains of each version, and the seeds.
 */
return static fn(Application $app): Application => $app
    ->throttle(requests: 60, seconds: 60)
    ->version(1, UserRoutes::all())
    ->seeds('users');
