---
name: orbel-testing
description: Test an Orbel API. Use when adding or changing an endpoint, or when orbel check fails.
---

# Test

`tests/Feature/<Domain>Test.php` calls the routes of a domain as a client does. The tests keep the limits of AGENTS.md.

```php
final class ProductsTest extends TestCase
{
    public function testAMissingFieldIsRefusedByName(): void
    {
        $this->post('/v1/products', ['name' => 'Lamp'])
            ->assertInvalid('price')
            ->assertJsonPath('errors.price', ['The price field is required.']);
    }
}
```

- `Orbel\Testing\TestCase` gives each test an API of its own: tables that the migrations just created, an empty
  cache and empty uploads. It calls the API without a server: `get`, `post`, `put`, `patch`, `delete`.
- The database of the tests is in memory with SQLite. On PostgreSQL or MySQL, it is `app_test` beside the `app` of
  `DATABASE_URL`: create it once, for the same user. Each test erases it.
- Headers come last: `$this->get('/v1/me', ['Authorization' => 'Bearer ' . $token])`.
- The assertions chain: `assertOk()`, `assertCreated()`, `assertNoContent()`, `assertNotFound()`,
  `assertInvalid('price')`, `assertStatus(409)`, `assertJson([...])` for the whole body, `assertJsonPath('data.name',
  'Lamp')`, `assertHeader()`.
- `$this->service(ProductService::class)` gives a service of the API, such as to prepare rows.
- Test the concurrent changes of a route that takes a `Precondition`. The `ETag` comes from a read,
  `$tag = $this->get('/v1/products/1')->header('ETag')`, and goes back in `['If-Match' => $tag]`:

  | `If-Match` of the write | Answer |
  | --- | --- |
  | None, with `->requirePrecondition()` | `428`; without that option, the write goes through |
  | Stale, the `$tag` of before another change | `412`, and nothing is written |
  | Weak, `'W/' . $tag` | `412`, even for the current version |
  | The current `$tag` | The success |

- A setting is changed for a class of tests: `protected function settings(): array`, with
  `['APP_DEBUG' => 'false'] + parent::settings()`.
- A rule with many cases is tested on the model, in `tests/Unit/`, without HTTP.
- Cover the success with its whole body, each rule that refuses, and an unknown id. A test is never skipped, weakened or
  mocked to pass: fix the code.
