---
name: orbel-versioning
description: Release a new version of an Orbel API or deprecate an old one (routes/v2.php, Deprecation and Sunset headers). Use for any change that would break existing clients.
---

# Version the API

A change that breaks clients (a removed or renamed field, a new required field, a changed status) goes into a
new version. Adding an optional field or a new endpoint does not.

## Release a v2

1. Run `orbel version:new`: it copies `routes/v1.php` and the files of `routes/v1/` to `routes/v2.php` and
   `routes/v2/`, served under `/v2`. Change the routes that change, remove those v2 drops.
2. When the JSON changes, add a resource for v2 next to the first one: `UserResourceV2`. When the input
   changes, add a controller method or a controller for v2. Models and repositories are shared.
3. Leave `routes/v1.php` and `routes/v1/` untouched: v1 clients keep working.
4. Add tests for v2 in `tests/Feature/`, and keep those of v1.

Clients choose a version by the path (`/v2/users/1`) or by the `Accept-Version: 2` header on a path without
prefix.

## Deprecate a v1

Run `orbel version:deprecate 1 --sunset=2027-07-01`, or announce it in `bootstrap/app.php`. Every v1 response then
carries the `Deprecation` header (RFC 9745) and, with a date of removal, the `Sunset` header (RFC 8594):

```php
$app = Application::create(dirname(__DIR__));
$app->versions->deprecate(1, new DateTimeImmutable('2027-01-01'), new DateTimeImmutable('2027-07-01'));

return $app;
```

Test that a v1 response has the `Deprecation` header. Write what changes for clients in the changelog.

## Done when

`orbel check` passes.
