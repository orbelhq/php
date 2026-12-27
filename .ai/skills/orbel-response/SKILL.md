---
name: orbel-response
description: Shape what an endpoint of an Orbel API returns (public JSON, status codes, RFC 9457 errors). Use when writing the return value of a controller, a response or an error.
---

# Shape a response

| Return | Answer |
| --- | --- |
| `ProductResponse::of($product)` | `200` with `{"data": {...}}` |
| `$this->service->list($page, $params)->map(ProductResponse::of(...))` | `200` with `data` and `meta` |
| `new Created(ProductResponse::of($product))` | `201` with `Location`; `location: '/v1/...'` when it is not under the path of the request |
| `new Accepted(ProductResponse::of($product), location: '/v1/...')` | `202`, for a work that ends later |
| Nothing, `void` | `204` |

A page, a creation and an `Accepted` say what they hold on their route: `->returns(ProductResponse::class)`.

`ProductResponse` is the public JSON, never the model: it declares each public field, filled from the field of the model
with the same name. A stored field that it does not declare is never sent, so the model can change without breaking the
clients. A field that the model does not have is computed in `of()`:

```php
/**
 * @extends Response<Product>
 */
final class ProductResponse extends Response
{
    public int $id;

    public string $name;

    public bool $is_free;

    #[Override]
    public static function of(object $model): static
    {
        $response = parent::of($model);
        $response->is_free = $model->price === 0.0;

        return $response;
    }
}
```

A `GET` answers an `ETag`, and `304` to a matching `If-None-Match`. For a change, give
`$condition->on(ProductResponse::of(...))` of a `Precondition $condition` to the service, which calls it with the row
that it holds: `412` when `If-Match` names another version. A model with a version of its own names it instead,
`ProductResponse::of($product)->etag($product->version)`, and the controller gives
`static fn(Product $product) => $condition->version($product->version)`.

# Errors

| Refusal | Answer |
| --- | --- |
| `throw new TakenException('email')`, in the service | `422`, which names the field |
| A unique constraint or a foreign key that refuses a write | `409`, by itself |
| A wrong input | `422`, by its params: never build it by hand |
| `throw new RefusedException('Already published.')`, in the model or the service | `409` |
| `throw new NotFoundException('...')`, in the model or the service | `404` |
| An error of a domain that imports nothing of Orbel | What `$app->problems([OrderClosed::class => 409])` says, or a `Problem` with its own `type` and `title` |
| `throw new HttpException(403, '...')`, in a controller or a middleware | The status, for a refusal of HTTP |

`RefusedException` and `NotFoundException` come from `Orbel\Domain` and know no HTTP. Every error is a problem document
(RFC 9457). Any other one answers `500`, is logged, and shows its cause only when `APP_DEBUG=true`.
