---
name: orbel-versioning
description: Release a new version of an Orbel API or deprecate an old one (routes/api.php, Deprecation and Sunset headers). Use for any change that would break existing clients.
---

# Version the API

A change that breaks clients (a removed or renamed field, a new required field, a changed status) goes into a
new version. Adding an optional field or a new endpoint does not.

## Release a v2

1. Run `orbel version:new`: in `routes/api.php`, the list `$v2` starts with the domains of `$v1`, served under `/v2`.
   Remove the domains that v2 drops. For a domain that changes, write its v2 routes beside the first ones,
   `src/Users/Interface/UserRoutesV2.php`, give them in the façade, and list `Users::routesV2(...)` in `$v2`.
2. When the JSON changes, add a resource for v2 next to the first one: `UserResourceV2`. When the input
   changes, add a controller method or a controller for v2. Models and repositories are shared.
3. Leave the lines and the routes of version 1 untouched: v1 clients keep working.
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
