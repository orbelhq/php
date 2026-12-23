<?php

declare(strict_types=1);

use Orbel\Foundation\Application;

/**
 * What the API serves: the domains of each version, then the seeds. `orbel make resource Product name:string` writes a
 * domain, and adds `ProductRoutes::all()` to the version.
 */
return static fn(Application $app): Application => $app
    ->version(1);
