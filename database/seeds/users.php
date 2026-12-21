<?php

declare(strict_types=1);

use Orbel\Data\Fake;
use Orbel\Data\Seeder;

/**
 * Fake users for demos: `orbel db:seed`. The values are the same on every run.
 */
return static function (Seeder $seed): void {
    $seed->table('users', 10, static fn(Fake $fake): array => [
        'email' => $fake->email(),
        'name' => $fake->name(),
    ]);
};
