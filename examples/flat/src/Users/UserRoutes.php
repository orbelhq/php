<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Routing\Group;
use Orbel\Routing\Route;

/**
 * The routes of the users: `bootstrap/routes.php` lists them in a version.
 *
 * They are an example, open to anyone: before you put the API online, protect those that change something with
 * `->requireSession()`, or remove them.
 */
final class UserRoutes
{
    /**
     * @return list<Route|Group>
     */
    public static function all(): array
    {
        return [
            Route::get('/users', [UserController::class, 'list'])
                ->summary('List the users')
                ->returns(UserResponse::class),
            Route::get('/users/{id:int}', [UserController::class, 'show'])
                ->summary('Show a user'),
            Route::post('/users', [UserController::class, 'create'])
                ->summary('Create a user')
                ->returns(UserResponse::class),
            Route::patch('/users/{id:int}', [UserController::class, 'update'])
                ->summary('Change a user'),
            Route::delete('/users/{id:int}', [UserController::class, 'delete'])
                ->summary('Delete a user'),
            Route::post('/users/{id:int}/deactivate', [UserController::class, 'deactivate'])
                ->summary('Deactivate a user'),
        ];
    }
}
