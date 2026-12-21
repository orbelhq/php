---
name: orbel-sessions
description: Log users in and protect endpoints of an Orbel API with sessions (opaque bearer tokens, optional cookie with CSRF). Use when adding login, logout, or an endpoint that needs a signed-in user.
---

# Sessions

A session is an opaque random token sent as `Authorization: Bearer <token>`. Only its SHA-256 hash is
stored, in the cache, for `SESSION_LIFETIME` seconds (7200 by default).

## Log in

Check the credentials, start a session, return its token once through a resource:

```php
public function login(Input $input, Sessions $sessions): TokenResource
{
    $user = $this->users->authenticate($input->string('email'), $input->string('password'))
        ?? throw new HttpException(401, 'Wrong email or password.');

    return TokenResource::make($sessions->start(['user_id' => $user->id])); // POST: 201
}
```

Store passwords with `password_hash()` and check them with `password_verify()`. The global `Throttle` of
`bootstrap/app.php` already limits the login route; lower `THROTTLE_REQUESTS` in `.env` for a stricter limit.

After a change of password or of rights, `$sessions->rotate($session)` gives the session a new token and ends
the old one: return the new token (or cookie) to the client.

## Protect a route

```php
$router->get('/me', [AccountController::class, 'me'])->middleware(RequireSession::class);
```

Without a valid token the answer is `401`. Behind it, the controller asks for the session by type:
`public function me(Session $session)`, then `$session->get('user_id')`.

## Log out

`$sessions->end($session)` in a `void` controller action behind `RequireSession`: the answer is 204.

## Browsers

With `SESSION_COOKIE=true`, `RequireSession` also accepts the `__Host-orbel_session` cookie (`HttpOnly`,
`Secure`, `SameSite=Lax`). Send it with `->withHeader('Set-Cookie', $sessions->cookie($session))`, and return
`$session->csrf()`: every request that changes something then sends it in `X-CSRF-Token`, otherwise `403`. On
logout, `$sessions->cookie(null)` removes the cookie. Keep the bearer token for other clients.

A browser app on another origin also needs `new Cors(['https://app.example.com'], credentials: true)`: list its
origins, because the cookie never goes with `*`.

## Done when

A test covers the `401` without a token and the success with one, and `orbel check` passes.
