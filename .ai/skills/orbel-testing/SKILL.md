---
name: orbel-testing
description: Write or fix HTTP tests of an Orbel API with the in-memory test client. Use after adding or changing an endpoint, or when a test fails.
---

# Test the API

Each endpoint has HTTP tests in `tests/Feature/`, one file per domain: `tests/Feature/UsersTest.php`.
Requests run in memory, without a server, against an empty storage folder for each test.

## Write a test

```php
final class ProductsTest extends TestCase
{
    public function testAProductIsCreated(): void
    {
        $response = $this->client()->post('/v1/products', ['name' => 'Lamp', 'price' => 30]);

        self::assertSame(201, $response->status());
        self::assertSame(['data' => ['id' => 1, 'name' => 'Lamp', 'price' => 30]], $response->json());
    }

    public function testAMissingProductGives404(): void
    {
        self::assertSame(404, $this->client()->get('/v1/products/42')->status());
    }

    private function client(): TestClient
    {
        return new TestClient($this->app());
    }
}
```

- `TestClient` sends `get`, `post`, `patch`, `delete`, or any method with `request()`. Headers are the
  last argument: `get('/v1/users/1', ['Accept-Version' => '1'])`.
- `TestResponse` gives `status()`, `header('Content-Type')` and `json()`.
- Extend `Tests\TestCase`: it builds the application and isolates the storage.

## What to cover

- The success case, asserting the whole JSON body.
- Each error case: 404, 422 for each rule (assert the `errors` member), 409 or 403 when the code throws them.
- Error bodies have the `application/problem+json` content type.

## Fix a failing test

Run `./orbel check --json` and read the first failure. Fix the code, not the test, unless the test
contradicts what was asked.

## Done when

`./orbel check` passes.
