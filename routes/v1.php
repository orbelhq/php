<?php

declare(strict_types=1);

use Orbel\Routing\Router;

/**
 * Version 1 of the API: every route is served under /v1. The routes of a domain live in its file of routes/v1/,
 * such as routes/v1/users.php. This function holds the routes of no domain: a $router->resource() line, until
 * `orbel make:resource Product --eject` turns it into a domain.
 */
return static function (Router $router): void {};
