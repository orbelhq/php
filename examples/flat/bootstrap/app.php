<?php

declare(strict_types=1);

use Orbel\Foundation\Application;

/**
 * What every domain shares: the middlewares, with `->use(...)`, the limit of each client and the seeds.
 */
return static fn(Application $app): Application => $app
    ->throttle(requests: 60, seconds: 60)
    ->seeds('users');
