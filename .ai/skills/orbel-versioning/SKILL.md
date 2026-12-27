---
name: orbel-versioning
description: Version the routes of an Orbel API and document them. Use when a change would break clients, when adding /v2, or when deprecating a version.
---

# Versions

- Orbel serves the domains of `src/` under `/v1`. A client may also send `Accept-Version: 1` on a path without a prefix.
- A breaking change goes in a new version: a removed or renamed field, a new required one, another status. `orbel
  version new` opens it in `bootstrap/app.php`, `->versions(2)`: each domain then answers in version 2 as in version 1.
  Give the domain that breaks `src/Users/UserV2Routes.php`, whose `all()` lists every route that it has in version 2,
  with a `UserV2Controller` and a `UserV2Response`: Orbel finds it. For a domain with a module, write `OrderV2Module`.
  The service and the model are shared. Adding a field or a route is not breaking.
- `orbel routes` names an entry whose version is not open.
- Deprecate an old version: `orbel version deprecate 1 --sunset=2027-07-01`. Its responses then carry the headers
  `Deprecation` and `Sunset`.

# Documentation

- `orbel openapi --output=openapi.json` writes the OpenAPI 3.1 document. With `APP_DEBUG=true`,
  http://localhost:8000/docs shows every route.
- The types of the controller give the input and the output; `summary` says what the operation does.
