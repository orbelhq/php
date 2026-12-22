<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Users\Users;
use Tests\TestCase;

final class UsersTest extends TestCase
{
    public function testAUserIsCreatedListedChangedThenDeleted(): void
    {
        $ada = ['id' => 1, 'email' => 'ada@example.com', 'name' => 'Ada'];

        $this->post('/v1/users', ['email' => 'ada@example.com', 'name' => 'Ada'])
            ->assertCreated()
            ->assertHeader('Location', '/v1/users/1');
        $this->get('/v1/users')->assertOk()->assertJsonPath('data', [$ada]);
        $this->patch('/v1/users/1', ['name' => 'Ada L.'])->assertOk()->assertJsonPath('data.name', 'Ada L.');
        $this->delete('/v1/users/1')->assertNoContent();
        $this->get('/v1/users/1')->assertNotFound();
    }

    public function testAnotherModuleFindsAUserThroughTheFacade(): void
    {
        $this->post('/v1/users', ['email' => 'ada@example.com', 'name' => 'Ada'])->assertCreated();
        $users = $this->app()->container->get(Users::class);

        self::assertInstanceOf(Users::class, $users);
        self::assertSame('Ada', $users->find(1)->name);
    }

    public function testTheListFiltersAndSorts(): void
    {
        $this->post('/v1/users', ['email' => 'ada@example.com', 'name' => 'Ada']);
        $this->post('/v1/users', ['email' => 'alan@example.com', 'name' => 'Alan']);

        $this->get('/v1/users?sort=-id')->assertJsonPath('data.0.name', 'Alan');
        $this->get('/v1/users?name=Ada')->assertJsonPath('meta.total', 1);
        $this->get('/v1/users?sort=email')->assertUnprocessable();
    }

    public function testAnEmailIsUsedOnlyOnceWhateverItsCase(): void
    {
        $taken = ['The email field is already taken.'];
        $this->post('/v1/users', ['email' => 'Ada@Example.com', 'name' => 'Ada'])
            ->assertCreated()
            ->assertJsonPath('data.email', 'ada@example.com');
        $this->post('/v1/users', ['email' => 'ada@example.com', 'name' => 'Other'])
            ->assertUnprocessable()
            ->assertJsonPath('errors.email', $taken);
        $this->post('/v1/users', ['email' => 'alan@example.com', 'name' => 'Alan'])->assertCreated();
        $this->patch('/v1/users/2', ['email' => 'ADA@example.com'])->assertUnprocessable();
        $this->patch('/v1/users/1', ['email' => 'ADA@example.com'])->assertOk();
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
}
