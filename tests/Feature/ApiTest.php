<?php

declare(strict_types=1);

namespace Tests\Feature;

use Orbel\Testing\TestCase;

final class ApiTest extends TestCase
{
    public function testEachResponseTellsTheLimitOfTheClient(): void
    {
        $this->get('/v1/users')->assertOk()->assertHeader('RateLimit-Limit', '60');
    }

    public function testTheAcceptVersionHeaderSelectsTheVersion(): void
    {
        $this->get('/users', ['Accept-Version' => '1'])->assertOk();
        $this->get('/users')->assertNotFound();
    }

    public function testTheApiIsAliveAndReady(): void
    {
        $this->get('/health')->assertOk()->assertJsonPath('data.status', 'ok');
        $this->get('/ready')->assertOk();
    }

    public function testTheSeedsAreAccepted(): void
    {
        self::assertSame(['users' => 10], $this->app()->seed());
    }
}
