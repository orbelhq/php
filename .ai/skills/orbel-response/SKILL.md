---
name: orbel-response
description: Shape what an Orbel endpoint returns (JSON resource, status codes, RFC 9457 errors). Use when writing a controller return value, a resource, or an error.
---

# Shape a response

## Success

| Controller returns | Response |
| --- | --- |
| A resource, such as `UserResource::make($user)` | 200, `{"data": {...}}` |
| `UserResource::collection($this->users->paginate($page))` | 200, `{"data": [...], "meta": {...}}` |
| `Json::created(UserResource::make($user))` | 201, `{"data": {...}}` |
| `null` (return type `null`) | 204, empty body |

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

Throw `Orbel\Http\HttpException` with a status and a sentence that says what is wrong. It is rendered as
`application/problem+json` (RFC 9457):

```php
$user = $this->users->find($id) ?? throw new HttpException(404, sprintf('User %d does not exist.', $id));
```

Use 404 for a missing record, 409 for a conflict, 403 for a forbidden action. Validation errors (422) come
from the route rules: never build them by hand. An uncaught exception gives 500, with the trace only when
`APP_DEBUG=true`.

## Done when

`orbel check` passes.
