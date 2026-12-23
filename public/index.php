<?php

declare(strict_types=1);

use Orbel\Foundation\Application;
use Orbel\Foundation\WorkerRunner;

require dirname(__DIR__) . '/vendor/autoload.php';

new WorkerRunner(Application::open(dirname(__DIR__)))->run();
