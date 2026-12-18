<?php

declare(strict_types=1);

use App\Shared\AppProvider;
use Orbel\Foundation\Application;

// Built once per worker: keep request data out of here.
$app = Application::create(dirname(__DIR__));
(new AppProvider())->register($app);

return $app;
