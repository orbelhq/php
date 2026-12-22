<?php

declare(strict_types=1);

use App\Users\Interface\UserController;
use Orbel\Routing\Router;

/**
 * The users routes are an example, open to anyone: before you put the API online, protect the routes that change
 * data with ->middleware(RequireSession::class), as README.md shows, or remove them.
 */
$users = static function (Router $router): void {
    $controller = UserController::class;
    $path = '/users';
    $router->get($path, [$controller, 'index'])
        ->summary('List the users')
        ->rules(UserController::INDEX);

    $router->get($path . '/{id}', [$controller, 'show'])
        ->summary('Show a user');

    $router->post($path, [$controller, 'store'])
        ->summary('Create a user')
        ->rules(UserController::STORE);

    $router->patch($path . '/{id}', [$controller, 'update'])
        ->summary('Change a user')
        ->rules(UserController::UPDATE);

    $router->delete($path . '/{id}', [$controller, 'destroy'])
        ->summary('Delete a user');
};

/** The routes of each domain, one line per domain: its function is above. */
$domainRoutes = [
    $users,
];

/** Version 1 of the API: every route is served under /v1. */
return static function (Router $router) use ($domainRoutes): void {
    foreach ($domainRoutes as $routes) {
        $routes($router);
    }
};
