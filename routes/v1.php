<?php

declare(strict_types=1);

use App\Users\UserController;
use Orbel\Routing\Router;

/**
 * The contract of version 1 of the API. Every route is served under /v1.
 *
 * @var Router $router
 */

$router->get('/users/{id:int}', [UserController::class, 'show'])
    ->summary('Show a user');

$router->post('/users', [UserController::class, 'store'])
    ->summary('Create a user')
    ->rules(['email' => 'required|email', 'name' => 'required|string|max:80']);

$router->delete('/users/{id:int}', [UserController::class, 'destroy'])
    ->summary('Delete a user');
