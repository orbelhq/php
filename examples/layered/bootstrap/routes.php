<?php

declare(strict_types=1);

use App\Orders\Http\OrderRoutes;
use App\Orders\OrderModule;
use Orbel\Foundation\Application;

/**
 * What the API serves: the domains of each version. The module of a domain in layers comes first: it binds its ports.
 */
return static fn(Application $app): Application => OrderModule::register($app)
    ->version(1, OrderRoutes::all());
