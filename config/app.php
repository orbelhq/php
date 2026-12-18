<?php

declare(strict_types=1);

use Orbel\Config\Env;

/** @var Env $env */

return [
    'name' => $env->get('APP_NAME', 'Orbel API'),
    'env' => $env->get('APP_ENV', 'production'),
    'debug' => $env->bool('APP_DEBUG'),
];
