<?php

declare(strict_types=1);

use Orbel\Foundation\Application;

// Built once per worker: keep request data out of here.
// Services are autowired; register a middleware or a factory on $app only when a class needs it.
return Application::create(dirname(__DIR__));
