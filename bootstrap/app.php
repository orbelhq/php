<?php

declare(strict_types=1);

use Orbel\Config\Env;
use Orbel\Foundation\Application;
use Orbel\Http\TrustedProxies;
use Orbel\Throttle\Throttle;
use Psr\SimpleCache\CacheInterface;

// The application. Classes are created for you: a controller only asks for what it needs in its constructor.
$app = Application::create(dirname(__DIR__));
$services = $app->container();

// Each client may send THROTTLE_REQUESTS requests a minute (60 by default), then gets 429 with Retry-After.
$app->middleware(new Throttle(
    $services->make(CacheInterface::class),
    $services->make(Env::class)->int('THROTTLE_REQUESTS', 60),
    60,
    $services->make(TrustedProxies::class),
));

return $app;
