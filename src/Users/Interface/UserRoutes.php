<?php

declare(strict_types=1);

namespace App\Users\Interface;

use Orbel\Routing\Router;

/**
 * The routes of the users: method, path and handler, then the summary and the rules of the input. The return type of
 * the handler gives the response.
 *
 * They are an example, open to anyone: before you put the API online, protect those that change something with
 * ->middleware(RequireSession::class), or remove them.
 */
final class UserRoutes
{
    public static function register(Router $router): void
    {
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
    }
}
