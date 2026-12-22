<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ApiTest extends TestCase
{
    public function testEveryResponseTellsTheRateLimitOfTheClient(): void
    {
        // TestCase::environment() sets THROTTLE_REQUESTS high, so that the tests never reach it.
        $this->get('/v1/users')->assertOk()->assertHeader('RateLimit-Limit', '1000000');
    }

    public function testTheAcceptVersionHeaderSelectsTheVersion(): void
    {
        $this->get('/users', ['Accept-Version' => '1'])->assertOk();
        $this->get('/users')->assertNotFound();
    }

    public function testHealthAnswersOk(): void
    {
        $this->get('/health')->assertOk()->assertJsonPath('data.status', 'ok');
    }
}
