---
name: orbel-sessions
description: Sign clients in and protect routes in an Orbel API (Bearer sessions, cookie and CSRF, rate limit). Use when adding a login, a logout or a private route.
---

# Sessions

A session is an opaque token, sent as `Authorization: Bearer <token>`. Only its SHA-256 is stored, in the cache, for
`SESSION_LIFETIME` seconds. The controller of the domain `Auth` starts one:

```php
/**
 * Signs a client in, and gives the token of its session.
 */
public function signIn(Credentials $params, Sessions $sessions): TokenResponse
{
    $account = $this->service->signIn($params) ?? throw new HttpException(401, 'Wrong email or password.');

    return TokenResponse::of($sessions->start(['account_id' => $account->id]));
}
```

- Check the credentials against a stored hash: `password_hash()` and `password_verify()`, against a fixed hash too when the
  email is unknown, so that both take the same time. A wrong email and a wrong password answer the same `401`.
- `->requireSession()` on a route or a group answers `401` without a valid token. The controller takes the session by its
  type, `Session $session`, then reads `$session->int('account_id')` or `$session->string('role')`, which answer
  `401` when the session does not hold it.
- Sign out with `$sessions->end($session)`, and call `$sessions->rotate($session)` when the rights of the account change.
- For a browser, set `SESSION_COOKIE=true`, answer the header `Set-Cookie` with `$sessions->cookie($session)`, and return
  `$session->csrf()`: the browser sends it in `X-CSRF-Token` with every request that changes something. Remove the cookie
  with `$sessions->cookie(null)`.
- Rate limit and browsers of other origins: skill `orbel-middleware`.
- A test covers the `401` without a token and the success with one: `$this->service(Sessions::class)->start([...])` gives it.
