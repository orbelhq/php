<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ThrottleTest extends TestCase
{
    public function testEveryResponseTellsTheRateLimitOfTheClient(): void
    {
        // phpunit.xml.dist sets THROTTLE_REQUESTS high, so that the tests never reach it.
        $this->get('/v1/users')->assertOk()->assertHeader('RateLimit-Limit', '1000000');
    }
}
