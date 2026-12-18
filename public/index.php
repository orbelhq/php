<?php

declare(strict_types=1);

use Orbel\Foundation\AppLoader;
use Orbel\Foundation\WorkerRunner;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = (new AppLoader(dirname(__DIR__)))->load();

$maxRequests = $_SERVER['MAX_REQUESTS'] ?? 0;
(new WorkerRunner($app, maxRequests: is_numeric($maxRequests) ? (int) $maxRequests : 0))->run();
