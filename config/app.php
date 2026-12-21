<?php

declare(strict_types=1);

use Orbel\Config\Env;

return static fn(Env $env): array => [
    'name' => $env->get('APP_NAME', 'Orbel API'),
    'env' => $env->get('APP_ENV', 'production'),
    'debug' => $env->bool('APP_DEBUG'),
];
