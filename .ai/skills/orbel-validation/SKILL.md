---
name: orbel-validation
description: Define what an Orbel endpoint accepts with route rules, and the 422 errors it returns. Use when an endpoint receives a JSON body or a field must be checked.
---

# Validate input

Rules are declared on the route, which is the contract, as a constant of its controller:

```php
public const array STORE = ['email' => 'required|email', 'name' => 'required|string|max:80'];

$router->post('/users', [$controller, 'store'])
    ->rules(UserController::STORE);
```

## Available rules

| Rule | Passes when |
| --- | --- |
| `required` | The field is present and not `null` or `''` |
| `nullable` | With `required`: the field may be `null` |
| `string`, `integer`, `numeric`, `boolean`, `array` | The JSON value has this type (`"5"` is not an integer) |
| `email` | A valid email address |
| `url`, `date`, `uuid` | An http(s) URL, a date such as `2026-12-31`, a UUID |
| `datetime` | A date and time with its offset, such as `2026-12-31T20:00:00Z` |
| `min:N`, `max:N` | Length of a string, count of an array, value of a number, or KB of a file |
| `in:a,b,c` | One of the listed values |
| `lowercase` | Never fails: stores, compares and filters a text in lowercase (`Ada@Example.com` is `ada@example.com`) |
| `unique:users` | No other row of the `users` table has this value (the item being updated keeps its own) |
| `exists:venues` | The value is the id of a row of the `venues` table; give the field `integer` too |
| `file`, `image` | An uploaded file of a `multipart/form-data` body; `image`: JPEG, PNG, GIF or WebP |

Give an email `lowercase` next to `unique`: without it, `Ada@Example.com` and `ada@example.com` are two
users. In SQL, back each `unique` field with a `UNIQUE` index in its migration: two requests at the same moment
can both pass the rule, and only the index refuses the second one (the answer is then `409`).

Use only these rules: any other name throws an error when the route is called. A field without `required`
is optional, and its other rules apply only when it is sent.

## What the controller receives

`Input $input` holds only the declared fields: an undeclared field never reaches the code. Read it with
`$input->all()`, `string('name')`, `int('price')`, `bool('active')`, `get('tags')` or `has('name')`, and give the
service these values, never the `Input` itself.

## The 422 response

An invalid body is rejected before the controller runs, as a problem document (RFC 9457):

```json
{
  "type": "about:blank",
  "title": "Unprocessable Content",
  "status": 422,
  "detail": "The request is invalid.",
  "errors": {"email": ["The email field must be a valid email address."]}
}
```

A body that is not JSON gives 400.

## Test the limits

For each rule, test one value that passes and one that fails: a missing field, a wrong type, a value just above
`max`. Assert the status and the `errors` member.

## Done when

`orbel check` passes.
