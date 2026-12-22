<?php

declare(strict_types=1);

namespace App\Users;

use App\Users\Application\UserService;
use App\Users\Domain\User;
use App\Users\Interface\UserRoutes;
use Orbel\Routing\Router;

/**
 * The façade of the users: the only class that another module calls. It offers what the others need, and no more.
 */
final readonly class Users
{
    public function __construct(private UserService $service) {}

    /**
     * The routes of the users: `routes/api.php` lists them in a version.
     */
    public static function routes(Router $router): void
    {
        UserRoutes::register($router);
    }

    /**
     * An unknown id throws a NotFoundException.
     */
    public function find(int $id): User
    {
        return $this->service->find($id);
    }
}
