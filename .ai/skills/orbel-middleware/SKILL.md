---
name: orbel-middleware
description: Add behaviour around the requests of an Orbel API (CORS, rate limit, cache, a PSR-15 middleware of your own). Use when a browser app calls the API, when limiting clients, caching a result or writing a middleware.
---

# Middlewares

| Scope | Where |
| --- | --- |
| Every route | `->use(...)` in `bootstrap/app.php`, the first one outermost |
| Some routes | `Route::group('/admin')->use(...)->routes([...])`, in the routes of the domain |
| One route | `->use(...)` on the route |

- Rate limit: `->throttle(requests: 60, seconds: 60)` in `bootstrap/app.php` answers `429` with `Retry-After`. Behind
  a proxy, `TRUSTED_PROXIES=10.0.0.0/8` in `.env` counts each client by its own address.
- Several machines count together through the database: before `->throttle()`,
  `$app->container->instance(Counter::class, new DatabaseCounter($app->container->make(Database::class)))`. The class
  `DatabaseCounter` gives the migration of its table.
- `->maxBody(bytes: 1_048_576)` on a route refuses a larger body with `413`, before its middlewares. Set it where the
  code reads the raw body itself, such as a webhook signed with HMAC: only the server bounds that body otherwise.
  On a route that takes JSON, it replaces the limit of 128 KiB.
- Browsers of other origins: `->use(new Cors(['https://app.example.com']))`, before the others. An app that signs in
  with the session cookie also needs `credentials: true`.
- What the API needs besides its database: `->checks(static fn(PaymentGateway $payments) => $payments->ping())` in
  `bootstrap/app.php`. `GET /ready` answers `503` while one throws.

## Write one

It is a PSR-15 class, `bootstrap/Middleware/RequireClient.php` (namespace `Bootstrap\Middleware`). It throws an
`HttpException` to refuse:

```php
final readonly class RequireClient implements MiddlewareInterface
{
    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        return $request->hasHeader('X-Client')
            ? $handler->handle($request)
            : throw new HttpException(403, 'Name your client in X-Client.');
    }
}
```

`bootstrap/Middleware/` is for what is technical: `orbel check` refuses the storage, a service or a use case there.
A middleware that needs them goes in the folder of its domain, such as `src/Clients/SignClient.php`.

Its class name is enough, `->use(RequireClient::class)`: the container builds it. To hand an object to the controller,
add it to the request under its class, `$request->withAttribute(Client::class, $client)`: the controller takes it by
its type. Keep nothing between two requests in a middleware. A test covers the refused and the accepted request, then
`orbel check`.

## Cache

Ask for `Orbel\Cache\Cache` in a constructor. `$this->cache->remember('stats.total', 300, $this->count(...))` gives
the value of the key, or that of `count()`, then kept for 300 seconds. `orbel cache clear` empties it, the sessions
included.

A FrankenPHP worker deletes what has expired every 5 minutes: the entries, the counts of the rate limits, the sessions
and the idempotency keys, a file or a table at a time. Under PHP-FPM nothing does: run `orbel cache prune` from cron
at the same pace, `*/5 * * * *`.
