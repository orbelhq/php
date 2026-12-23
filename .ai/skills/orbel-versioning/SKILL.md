---
name: orbel-versioning
description: Version the routes of an Orbel API and document them. Use when a change would break clients, when adding /v2, or when deprecating a version.
---

# Versions

- `->version(1, UserRoutes::all())` of `bootstrap/routes.php` serves the domains of version 1 under `/v1`. A client
  may also send `Accept-Version: 1` on a path without a prefix.
- A breaking change goes in a new version: a removed or renamed field, a new required one, another status. `orbel
  version new` adds `->version(2, ...)` with the domains of the last one. Give the domain that breaks a class
  `UserRoutesV2`, with a `UserResponseV2` or a controller of its own, and list it in place of `UserRoutes`. The
  service and the model are shared. Adding a field or a route is not breaking.
- Deprecate an old version: `orbel version deprecate 1 --sunset=2027-07-01`. Its responses then carry the headers
  `Deprecation` and `Sunset`.

# Documentation

- `orbel openapi --output=openapi.json` writes the OpenAPI 3.1 document. With `APP_DEBUG=true`,
  http://localhost:8000/docs shows every route.
- The types of the controller give the input and the output; `summary` names the operation, `description` tells more.
