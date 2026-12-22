---
name: orbel-response
description: Shape what an Orbel endpoint returns (JSON resource, status codes, RFC 9457 errors). Use when writing a controller return value, a resource, or an error.
---

# Shape a response

## Success

| Controller returns | Response |
| --- | --- |
| A resource, such as `UserResource::make($user)` | 200, `{"data": {...}}`; 201 with `Location` for a `POST` |
| `UserResource::collection($this->service->list($page, $input->all()))` | 200, `{"data": [...], "meta": {...}}` |
| Nothing (return type `void`) | 204, empty body |

A controller never returns a model: the resource is the public contract, so the model can change without
breaking clients.

## Resource

One resource per model, named after it. It picks the public fields, in `snake_case`, hides internal ones and
adds computed ones.

```php
/**
 * @extends Resource<User>
 */
final class UserResource extends Resource
{
    #[Override]
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'display_name' => $this->name,
        ];
    }
}
```

`$this->email` reads the field of the model; `$this->model` is the model itself. No constructor to write.

## Errors

A missing record needs no code: the repository's `get($id)`, `update()` and `delete()`, behind the service's
`find($id)`, `change()` and `delete()`, answer 404 with
`User 7 does not exist.`. A business rule refuses in the model with an error of the domain, whose sentence the client
reads in a 409:

```php
throw new RefusedException('The order is already shipped.'); // Orbel\Domain\RefusedException
```

For another status, name the refusal in `Domain/`, `final class NotTheOwner extends RefusedException {}`: the model
throws it, and the controller, the only one to throw an `Orbel\Http\HttpException`, catches it. Without this `catch` the
client reads a 409:

```php
try {
    return OrderResource::make($this->service->cancel($id));
} catch (NotTheOwner $error) {
    throw new HttpException(403, $error->getMessage());
}
```

Every error is rendered as `application/problem+json` (RFC 9457). Validation errors (422) come from the route rules:
never build them by hand. An uncaught exception gives 500, with the trace only when `APP_DEBUG=true`.

## Done when

`orbel check` passes.
