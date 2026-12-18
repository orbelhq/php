# AGENTS.md

This is an API built with Orbel (`orbel/framework`). It only serves JSON.

## Commands

| Task | Command |
| --- | --- |
| Start the API on http://localhost:8000 | `./orbel up` |
| List the routes | `./orbel routes` (add `--json` for machines) |
| Verify the work | `./orbel check` (style, PHPStan max, tests) |

A task is finished only when `./orbel check` passes. Use `--json` to read results.

## Where code goes

- Write in `src/` (namespace `App\`), never in `vendor/`.
- One folder per business domain: `src/Users/` holds the controller, repository, resource and model of users.
- `src/Shared/` only holds code used by at least two domains; `AppProvider` registers services.
- A domain never imports another domain directly; it receives a service through its constructor.
- The API contract lives in `routes/v1.php`, `routes/v2.php`...: one file per version, served under `/v{n}`.
- Tests: one HTTP test per endpoint in `tests/Feature/`, using `Orbel\Testing\TestClient`.

## How to add an endpoint

1. Add one line in `routes/vN.php` with `->summary()` and `->rules()` for any input.
2. Add a typed controller method: path parameters by name (`int $id`), `Input $input` for the validated body.
3. Return a `JsonResource`, an array, `Json::created(...)`, or `null` for 204.
4. Throw `HttpException(404, '...')` for errors: they render as RFC 9457 problem details.
5. Add a test in `tests/Feature/`, then run `./orbel check`.

## Rules

- `declare(strict_types=1)` in every file, `final` classes, `readonly` when possible.
- No static mutable state, no `$GLOBALS`: the API runs in FrankenPHP worker mode and serves many requests per process.
- PHPStan level max with strict rules, no baseline, no `@phpstan-ignore`.
- Functions ≤ 30 lines, files ≤ 300 lines, ≤ 4 parameters, nesting ≤ 3.
- JSON fields in `snake_case`, routes in plural `kebab-case`.
