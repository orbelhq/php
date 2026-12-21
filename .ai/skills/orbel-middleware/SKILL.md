---
name: orbel-middleware
description: Add behaviour around the requests of an Orbel API (CORS, rate limiting, cache, a custom PSR-15 middleware). Use when a browser app calls the API, when limiting clients, caching a result, or writing a middleware.
---

# Middleware and cache

## Where to register

| Scope | Where |
| --- | --- |
| One route | `->middleware(Throttle::class)` in `routes/vN.php` |
| Every route | `$app->middleware(...)` in `bootstrap/app.php` |

Global middleware run before the route is matched and see every response, errors included.

## CORS

A browser app on another origin needs `Orbel\Cors\Cors`, registered first:
`$app->middleware(new Cors(['https://app.example.com']));` (no argument for any origin). When that app signs
in with the session cookie, add `credentials: true` and list its origins: `*` never sends the cookie.

## Rate limiting

`Orbel\Throttle\Throttle` allows 60 requests per minute per IP by default, then answers `429` with
`Retry-After`. Other limits: `new Throttle($app->container()->make(Cache::class), requests: 120, seconds: 60)`.

## Cache

Ask for `Orbel\Cache\Cache` in a constructor and keep an expensive result for some seconds:

```php
return $this->cache->remember('stats.totals', 300, fn (): array => $this->db->select('SELECT ...'));
```

`orbel cache:clear` empties it. Sessions and rate limits live there too.

## Write a middleware

```bash
orbel make:middleware RequireAdmin   # src/Http/RequireAdmin.php
```

It implements PSR-15 `process()`: throw `HttpException(403, '...')` to refuse, or call `$handler->handle()`.
To hand an object to the controller, add it as a request attribute named after its class: the controller
receives it by type. Keep no state between requests in a middleware.

## Done when

A test covers the refused and the accepted request, and `orbel check` passes.
