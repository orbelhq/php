<?php

declare(strict_types=1);

use App\Users\Interface\UserController;
use Orbel\Routing\Router;

/**
 * Version 1 of the API: every route is served under /v1. One function per module, then one line per route: method,
 * path, controller method, rules.
 *
 * The users routes are an example, open to anyone: before you put the API online, protect the routes that change
 * data with ->middleware(RequireSession::class), as README.md shows, or remove them.
 */
$users = static function (Router $router): void {
    $controller = UserController::class;
    $router->get('/users', [$controller, 'index'])
        ->summary('List the users')
        ->rules(UserController::INDEX);

    $router->get('/users/{id}', [$controller, 'show'])
        ->summary('Show a user');

    $router->post('/users', [$controller, 'store'])
        ->summary('Create a user')
        ->rules(UserController::STORE);

    $router->patch('/users/{id}', [$controller, 'update'])
        ->summary('Change a user')
        ->rules(UserController::UPDATE);

    $router->delete('/users/{id}', [$controller, 'destroy'])
        ->summary('Delete a user');
};

return static function (Router $router) use ($users): void {
    $users($router);
};
