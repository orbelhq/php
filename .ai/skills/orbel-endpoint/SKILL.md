---
name: orbel-endpoint
description: Add or change an endpoint of an Orbel API. Use when adding a route, a method of a controller, path parameters or a status code.
---

# Add an endpoint

1. The input, if any, is a class of the domain, `src/Products/PublishParams.php`, which extends `Params`: a typed property
   per field (skill `orbel-validation`).
2. The use case in `ProductService`: `public function publish(int $id, PublishParams $params): Product`.
3. A method of `ProductController`, which takes what it reads by its type:

   ```php
   public function publish(int $id, PublishParams $params): ProductResponse
   {
       return ProductResponse::of($this->service->publish($id, $params));
   }
   ```

4. The route, in the list of `ProductRoutes`:
   `Route::post('/products/{id:int}/publish', [ProductController::class, 'publish'])->summary('Publish a product')`.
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
