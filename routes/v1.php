<?php

declare(strict_types=1);

use App\Users\Interface\UserController;
use Orbel\Routing\Router;

/**
 * Version 1 of the API: every route is served under /v1. One line per route: method, path, controller method.
 *
 * The users routes are an example, open to anyone: before you put the API online, protect the routes that change
 * data with ->middleware(RequireSession::class), as README.md shows, or remove them.
 */
return static function (Router $router): void {
    $router->get('/users', [UserController::class, 'index'])
        ->summary('List the users')
        ->rules(['name' => 'string', 'sort' => 'in:id,-id,name,-name']);

    $router->get('/users/{id}', [UserController::class, 'show'])
        ->summary('Show a user');

    $router->post('/users', [UserController::class, 'store'])
        ->summary('Create a user')
        ->rules(['email' => 'required|email|unique:users', 'name' => 'required|string|max:80']);

    $router->patch('/users/{id}', [UserController::class, 'update'])
        ->summary('Change a user')
        ->rules(['email' => 'email|unique:users', 'name' => 'string|max:80']);

    $router->delete('/users/{id}', [UserController::class, 'destroy'])
        ->summary('Delete a user');
};
