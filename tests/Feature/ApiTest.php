<?php

declare(strict_types=1);

namespace Tests\Feature;

use Orbel\Domain\TakenException;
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
        $answer = $this->get('/v1/users')->assertOk()->assertHeader('RateLimit-Policy', '"60-per-60s";q=60;w=60');

        self::assertStringStartsWith('"60-per-60s";a=59;', $answer->header('RateLimit'));
    }

    public function testAClientMayChooseTheVersionInAHeader(): void
    {
        $this->get('/users/42', ['Accept-Version' => '1'])
            ->assertNotFound()
            ->assertJsonPath('detail', 'Nothing in users has the id 42.');
        $this->get('/users')->assertNotFound()->assertJsonPath('detail', 'No route matches "/users".');
    }

    public function testTheOpenApiDocumentDescribesEveryRoute(): void
    {
        $paths = $this->get('/openapi.json')->assertOk()->json()['paths'];

        self::assertIsArray($paths);
        self::assertSame(['/v1/users', '/v1/users/{id}', '/v1/users/{id}/deactivate'], array_keys($paths));
    }

    public function testTheSeedsAdd20UsersOnce(): void
    {
        self::assertSame(['users' => 20], $this->app()->seed());

        $this->expectException(TakenException::class);
        $this->app()->seed();
    }
}
