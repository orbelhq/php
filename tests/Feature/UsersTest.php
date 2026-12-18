<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Users\UserRepository;
use Orbel\Testing\TestClient;
use Tests\TestCase;

final class UsersTest extends TestCase
{
    public function testAUserIsCreatedThenShownThenDeleted(): void
    {
        $client = $this->client();

        $created = $client->post('/v1/users', ['email' => 'ada@example.com', 'name' => 'Ada']);
        self::assertSame(201, $created->status());
        self::assertSame(['data' => ['id' => 1, 'email' => 'ada@example.com', 'name' => 'Ada']], $created->json());

        self::assertSame(['data' => ['id' => 1, 'email' => 'ada@example.com', 'name' => 'Ada']], $client->get('/v1/users/1')->json());
        self::assertSame(204, $client->delete('/v1/users/1')->status());
        self::assertSame(404, $client->get('/v1/users/1')->status());
    }

    public function testAnInvalidUserIsRejectedWith422(): void
    {
        $response = $this->client()->post('/v1/users', ['email' => 'not-an-email']);

        self::assertSame(422, $response->status());
        self::assertSame('application/problem+json', $response->header('Content-Type'));
        self::assertSame(
            ['email' => ['The email field must be a valid email address.'], 'name' => ['The name field is required.']],
            $response->json()['errors'] ?? null,
        );
    }

    public function testTheAcceptVersionHeaderSelectsTheVersion(): void
    {
        self::assertSame(404, $this->client()->get('/users/42', ['Accept-Version' => '1'])->status());
    }

    private function client(): TestClient
    {
        $file = $this->temporaryFile();
        $this->app()->container()->set(UserRepository::class, static fn(): UserRepository => new UserRepository($file));

        return new TestClient($this->app());
    }
}
