<?php

declare(strict_types=1);

use Orbel\Foundation\Application;

/**
 * What the project adds to Orbel, which finds the domains of `src/` by itself: the middlewares, with `->use(...)`, and
 * the limit of each client.
 */
return static fn(Application $app): Application => $app
    ->throttle(requests: 60, seconds: 60);
