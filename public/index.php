<?php

declare(strict_types=1);

use Orbel\Foundation\AppLoader;
use Orbel\Foundation\WorkerRunner;

require dirname(__DIR__) . '/vendor/autoload.php';

(new WorkerRunner((new AppLoader(dirname(__DIR__)))->load()))->run();
