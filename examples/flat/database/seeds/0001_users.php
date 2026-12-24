<?php

declare(strict_types=1);

use App\Users\CreateUserParams;
use App\Users\User;
use App\Users\UserService;
use Orbel\Data\Fake;
use Orbel\Data\Seeder;

/**
 * Adds 20 fake users, for `orbel db seed`.
 */
return static function (Seeder $seeder, UserService $users): void {
    $seeder->add('users', 20, static fn(Fake $fake, int $number): User => $users->create(CreateUserParams::of([
        'email' => sprintf('user%d@example.com', $number),
        'name' => $fake->name(),
    ])));
};
