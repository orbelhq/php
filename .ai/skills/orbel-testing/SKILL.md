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
        $this->post('/v1/products', ['name' => 'Lamp', 'price' => 30])
            ->assertCreated()
            ->assertJson(['data' => ['id' => 1, 'name' => 'Lamp', 'price' => 30]]);
    }

    public function testAMissingProductGives404(): void
    {
        $this->get('/v1/products/42')->assertNotFound();
    }
}
```

- Extend `Tests\TestCase`: it builds the application and isolates the storage of each test.
- `$this->get()`, `post()`, `patch()` and `delete()` send the request. Headers are the last argument:
  `get('/v1/users/1', ['Accept-Version' => '1'])`.
- The assertions chain: `assertOk()`, `assertCreated()`, `assertNoContent()`, `assertNotFound()`,
  `assertUnprocessable()`, `assertStatus(409)`, `assertJson([...])` (the whole body),
  `assertJsonPath('data.email', 'ada@example.com')` and `assertHeader('Content-Type', '...')`.
- `status()`, `header()` and `json()` read the response for any other check.

## What to cover

- The success case, asserting the whole JSON body.
- Each error case: 404, 422 for each rule (assert the `errors` member), 409 or 403 when the code throws them.
- Error bodies have the `application/problem+json` content type.

## Fix a failing test

Run `orbel check --json` and read the first failure. Fix the code, not the test, unless the test
contradicts what was asked.

## Done when

`orbel check` passes.
