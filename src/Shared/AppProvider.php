<?php

declare(strict_types=1);

namespace App\Shared;

use App\Users\UserRepository;
use Orbel\Config\Env;
use Orbel\Foundation\Application;

/**
 * Registers the services that autowiring cannot build alone, and the global middleware.
 */
final class AppProvider
{
    public function register(Application $app): void
    {
        $container = $app->container();
        $container->set(UserRepository::class, static function () use ($container): UserRepository {
            $env = $container->make(Env::class);

            return new UserRepository($env->get('USERS_FILE', dirname(__DIR__, 2) . '/storage/data/users.json'));
        });
    }
}
