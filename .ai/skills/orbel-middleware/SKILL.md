---
name: orbel-middleware
description: Add behaviour around the requests of an Orbel API (CORS, rate limiting, cache, a custom PSR-15 middleware). Use when a browser app calls the API, when limiting clients, caching a result, or writing a middleware.
---

# Middleware and cache

## Where to register

| Scope | Where |
| --- | --- |
| One route | `->middleware(RequireSession::class)` in `routes/vN.php` |
| Every route | `$app->middleware(...)` in `bootstrap/app.php` |

Global middleware run before the route is matched and see every response, errors included.

## CORS

A browser app on another origin needs `Orbel\Cors\Cors`, registered first:
`$app->middleware(new Cors(['https://app.example.com']));` (no argument for any origin). When that app signs
in with the session cookie, add `credentials: true` and list its origins: `*` never sends the cookie.

## Rate limiting

`bootstrap/app.php` registers `Orbel\Throttle\Throttle` for every route: each client may send `THROTTLE_REQUESTS`
requests a minute (60 by default), then gets `429` with `Retry-After`. Change `THROTTLE_REQUESTS` in `.env` for
another global limit.

## Cache

Ask for `Orbel\Cache\Cache` as a parameter of the action that uses it, and keep an expensive result for some
seconds:

```php
public function totals(Cache $cache, Database $db): array
{
    $totals = $cache->remember('stats.totals', 300, fn(): array => $db->select('SELECT ...'));

    if (!is_array($totals)) {
        throw new UnexpectedValueException('The cached stats.totals is not a list.');
    }

    return $totals;
}
```

The cache returns `mixed`: check the type before using it, and fail loudly on a value of another type.

`orbel cache:clear` empties it. Sessions and rate limits live there too. The FrankenPHP worker removes expired entries
every 15 minutes; under another server, schedule `orbel cache:prune` with cron.

## Write a middleware

```bash
orbel make:middleware RequireAdmin   # src/Http/RequireAdmin.php
```

It implements PSR-15 `process()`: throw `HttpException(403, '...')` to refuse, or call `$handler->handle()`.
To hand an object to the controller, add it as a request attribute named after its class: the controller
receives it by type. Keep no state between requests in a middleware.

## Done when

A test covers the refused and the accepted request, and `orbel check` passes.
