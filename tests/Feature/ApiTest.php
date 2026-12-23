<?php

declare(strict_types=1);

namespace Tests\Feature;

use Orbel\Testing\TestCase;

final class ApiTest extends TestCase
{
    public function testTheApiIsHealthy(): void
    {
        foreach (['/health', '/ready'] as $path) {
            $this->get($path)->assertOk()->assertJson(['data' => ['status' => 'ok']]);
        }
    }

    public function testEachClientMaySend60RequestsAMinute(): void
    {
        $answer = $this->get('/unknown')
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertHeader('RateLimit-Policy', '"60-per-60s";q=60;w=60');

        self::assertStringStartsWith('"60-per-60s";a=59;', $answer->header('RateLimit'));
    }
}
