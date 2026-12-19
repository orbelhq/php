<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class UsersTest extends TestCase
{
    public function testAUserIsCreatedThenShownThenDeleted(): void
    {
        $user = ['data' => ['id' => 1, 'email' => 'ada@example.com', 'name' => 'Ada']];

        $this->post('/v1/users', ['email' => 'ada@example.com', 'name' => 'Ada'])->assertCreated()->assertJson($user);
        $this->get('/v1/users/1')->assertOk()->assertJson($user);
        $this->delete('/v1/users/1')->assertNoContent();
        $this->get('/v1/users/1')->assertNotFound();
    }

    public function testAnInvalidUserIsRejectedWith422(): void
    {
        $this->post('/v1/users', ['email' => 'not-an-email'])
            ->assertUnprocessable()
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertJsonPath('errors', [
                'email' => ['The email field must be a valid email address.'],
                'name' => ['The name field is required.'],
            ]);
    }

    public function testTheAcceptVersionHeaderSelectsTheVersion(): void
    {
        $this->get('/users/42', ['Accept-Version' => '1'])->assertNotFound();
    }

    public function testHealthAnswersOk(): void
    {
        $this->get('/health')->assertOk()->assertJsonPath('data.status', 'ok');
    }
}
