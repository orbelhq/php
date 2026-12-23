<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Users\UserService;
use Orbel\Domain\TakenException;
use Orbel\Testing\TestCase;

final class UsersTest extends TestCase
{
    private const string PATH = '/v1/users';

    private const array ADA = ['email' => 'ada@example.com', 'name' => 'Ada'];

    public function testAUserIsCreatedListedChangedThenDeleted(): void
    {
        $ada = ['id' => 1] + self::ADA + ['active' => true];

        $this->post(self::PATH, self::ADA)
            ->assertCreated()
            ->assertHeader('Location', '/v1/users/1')
            ->assertJson(['data' => $ada]);
        $this->get(self::PATH)->assertOk()->assertJsonPath('data', [$ada]);
        $this->patch('/v1/users/1', ['name' => 'Ada L.'])->assertOk()->assertJsonPath('data.name', 'Ada L.');
        $this->delete('/v1/users/1')->assertNoContent();
        $this->get('/v1/users/1')->assertNotFound();
    }

    public function testTheListFiltersAndSorts(): void
    {
        $this->post(self::PATH, self::ADA);
        $this->post(self::PATH, ['email' => 'alan@example.com', 'name' => 'Alan']);

        $this->get('/v1/users?sort=-id')->assertJsonPath('data.0.name', 'Alan');
        $this->get('/v1/users?name=Ada')->assertJsonPath('meta.total', 1);
        $this->get('/v1/users?sort=email')->assertInvalid('sort');
    }

    public function testAnEmailIsUsedOnlyOnceWhateverItsCase(): void
    {
        $this->post(self::PATH, ['email' => 'Ada@Example.com', 'name' => 'Ada'])
            ->assertCreated()
            ->assertJsonPath('data.email', 'ada@example.com');
        $this->post(self::PATH, ['name' => 'Other'] + self::ADA)
            ->assertInvalid('email')
            ->assertJsonPath('errors.email', ['The email field is already taken.']);
        $this->post(self::PATH, ['email' => 'alan@example.com', 'name' => 'Alan'])->assertCreated();
        $this->patch('/v1/users/2', ['email' => 'ADA@example.com'])->assertInvalid('email');
        $this->patch('/v1/users/1', ['email' => 'ADA@example.com'])->assertOk();
    }

    public function testEachWrongFieldIsNamed(): void
    {
        $this->post(self::PATH, ['email' => 'not-an-email'])
            ->assertUnprocessable()
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertJsonPath('errors', [
                'email' => ['The email field must be a valid email address.'],
                'name' => ['The name field is required.'],
            ]);
    }

    public function testAUserIsDeactivatedOnce(): void
    {
        $this->post(self::PATH, self::ADA);

        $this->post('/v1/users/1/deactivate', headers: ['If-Match' => '"stale"'])->assertStatus(412);
        $this->post('/v1/users/1/deactivate')->assertOk()->assertJsonPath('data.active', false);
        $this->post('/v1/users/1/deactivate')->assertStatus(409);
    }

    public function testAWriteOnAVersionThatTheClientDidNotReadIsRefused(): void
    {
        $this->post(self::PATH, self::ADA);
        $read = ['If-Match' => $this->get('/v1/users/1')->header('ETag')];

        $this->patch('/v1/users/1', ['name' => 'Ada L.'], $read)->assertOk();
        $this->patch('/v1/users/1', ['name' => 'Late'], $read)->assertStatus(412);
        $this->delete('/v1/users/1', $read)->assertStatus(412);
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

    public function testAnotherDomainFindsAUserThroughTheService(): void
    {
        $this->post(self::PATH, self::ADA);

        self::assertSame('Ada', $this->service(UserService::class)->find(1)->name);
    }
}
