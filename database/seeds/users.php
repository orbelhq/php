<?php

declare(strict_types=1);

use App\Users\CreateParams;
use App\Users\User;
use App\Users\UserService;
use Orbel\Data\Fake;
use Orbel\Data\Seeder;

/**
 * Fake users for development: `orbel db seed`.
 */
return static function (Seeder $seeder, UserService $users): void {
    $seeder->add('users', 10, static fn(Fake $fake, int $number): User => $users->create(CreateParams::of([
        'email' => sprintf('user%d@example.com', $number),
        'name' => $fake->name(),
    ])));
};
