---
name: orbel-endpoint
description: Add or change an endpoint of an Orbel API. Use when adding a route, a method of a controller, path parameters or a status code.
---

# Add an endpoint

1. The input, if any, is a class of the domain, `src/Products/PublishParams.php`, which extends `Params`: a typed
   property per field (skill `orbel-validation`).
2. The use case in `ProductService`: `public function publish(int $id, PublishParams $params): Product`.
3. A method of `ProductController`, which takes what it reads by its type:

   ```php
   public function publish(int $id, PublishParams $params): ProductResponse
   {
       return ProductResponse::of($this->service->publish($id, $params));
   }
   ```

4. The route, in the list of `ProductRoutes`:
   `Route::put('/products/{id:int}/publication', [ProductController::class, 'publish'])->summary('Publish a product')`.
   A path names a thing, never an action: `PUT` a `publication`, not `POST` to `publish`.
5. A test in `tests/Feature/ProductsTest.php`, then `orbel check`.

| Read | With |
| --- | --- |
| `{id:int}` of the path | `int $id`: an integer from 0, `404` for any other text |
| `{key:uuid}`, `{slug}` | `string $key`, a UUID, and `string $slug`, a text |
| The query of a `GET` or a `DELETE`, the JSON body of the others | A class that extends `Params`, already checked |
| `?page=2&per_page=20` | `PageRequest $page` |
| `If-Match` | `Precondition $condition` |
| The session, on a route with `requireSession()` | `Session $session` |
| A service or the log | `LoggerInterface $log`, by its type |

A parameter that no request can give stops the start. Routes that share a prefix, a session or a middleware are a group,
which is one element of the list:

```php
Route::group('/products/{id:int}')->requireSession()->routes([
    Route::patch('', [ProductController::class, 'update'])->summary('Change a product'),
    Route::delete('', [ProductController::class, 'delete'])->summary('Delete a product'),
]),
```

What the method returns is in the skill `orbel-response`.

## Options of a route

- `->cache(3600)` lets the client of a `GET` use its answer for an hour without asking again: for what may be read late.
  The answer to a signed-in request stays private.
- `->requirePrecondition()` answers `428` to a write without `If-Match`. The handler takes a `Precondition`.
- `->idempotent()`, experimental, runs a `POST` or a `PATCH` once, however many times the client sends it with the
  same `Idempotency-Key`: the others get the first answer. `400` without a key, `409` while the first one runs, `422`
  when the key came with another request. The handler runs in a transaction that also keeps the answer, for
  `IDEMPOTENCY_LIFETIME` seconds: answer no secret, and call no slow service. `orbel make migration idempotency` writes
  its table, then `orbel migrate`: without it, a worker does not start and `GET /ready` answers `500`, an error of the
  deployment to fix. `503` there means that the database, the counter of a rate limit or one of the `->checks()` does
  not answer.
  A middleware that signs clients in without `requireSession()` puts `new Actor($id)`, of `Orbel\Http`, in the request
  under `Actor::class`: a key then never gives the answer of another client. On a route open to anyone, all the
  clients share the keys: they send random ones, such as UUIDs, and the answer holds nothing private.
