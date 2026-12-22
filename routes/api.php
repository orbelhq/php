<?php

declare(strict_types=1);

use App\Users\Users;
use Orbel\Routing\Router;

// Version 1 of the API, served under /v1: the routes of each domain, one line each.
// The endpoints of a domain are in its Interface/ layer, such as src/Users/Interface/UserRoutes.php.
$v1 = [
    Users::routes(...),
];

return static function (Router $router) use ($v1): void {
    $router->version(1, ...$v1);
};
