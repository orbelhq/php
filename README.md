<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset=".github/art/orbel-logotype-reverse.svg">
    <img src=".github/art/orbel-logotype.svg" alt="Orbel" width="260">
  </picture>
</p>

<p align="center"><strong>Production APIs, domain by domain.</strong></p>

<p align="center">
  <a href="https://github.com/orbelhq/php/actions/workflows/ci.yml"><img src="https://github.com/orbelhq/php/actions/workflows/ci.yml/badge.svg" alt="CI"></a>
  <a href="https://packagist.org/packages/orbel/php"><img src="https://img.shields.io/packagist/v/orbel/php" alt="Latest version"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-MIT-blue" alt="License"></a>
</p>

## About Orbel

This is the starting point of a new API with [Orbel for PHP](https://github.com/orbelhq/php-framework), an open source
framework for JSON APIs that are built to run in production. Your code is organised by business domain: the example
domain, `Users`, shows the shape of one, a façade and four layers. HTTP tests and a Docker setup come with it, so you
can run your API and add your own domains right away.

## Getting Started

You need PHP 8.4 or later, 64-bit, Composer, and Docker for `./orbel up`:

```bash
composer create-project orbel/php my-api
cd my-api
./orbel up
```

Your API answers on http://localhost:8000. Try it:

```bash
curl -X POST localhost:8000/v1/users -H 'Content-Type: application/json' \
     -d '{"email": "ada@example.com", "name": "Ada"}'

curl localhost:8000/v1/users/1
```

Without Docker, run `./orbel serve`. With the [global `orbel` command](https://github.com/orbelhq/cli), `orbel new
my-api` creates the same project, and `orbel` takes the place of `./orbel`, as in the rest of this page.

## Project Structure

| Path | What it holds |
| --- | --- |
| `routes/v1/` | Version 1 of your API: a file per domain, `users.php`, one line per endpoint, where `make:resource` and `make:api` add theirs; `routes/v1.php` holds the routes of no domain |
| `src/Users/` | An example domain: its façade `Users`, and four layers: `Interface/` (controller, resource), `Application/` (use cases), `Domain/` (model), `Infrastructure/` (repository) |
| `database/` | The SQL migrations of `orbel migrate`, and the fake rows of `orbel db:seed` |
| `tests/Feature/` | HTTP tests, run without a server (`tests/TestCase.php` gives each test an empty storage) |
| `config/`, `.env.example` | Configuration |
| `bootstrap/app.php` | Builds the application once per worker: add global middleware or factories here |
| `public/index.php` | HTTP entry point: loads `bootstrap/app.php` and serves requests |
| `orbel` | The command line of the project |
| `storage/data/` | JSON files used to store data |
| `compose.yaml`, `.devcontainer/` | Docker services, written by Capsule: FrankenPHP in worker mode |
| `AGENTS.md` | Conventions for AI coding agents (`CLAUDE.md` points to it) |
| `.ai/skills/` | Step-by-step recipes for AI coding agents: domain, endpoint, validation, tests... |
| `.mcp.json` | Declares the development MCP server `orbel mcp` to AI coding agents |

## Adding an Endpoint

1. Add a line in the file of its domain in `routes/v1/`, with `->rules()` when it receives data: the rules are a
   constant of the controller.
2. Add a typed method to a controller in `src/<Domain>/Interface/`, returning a resource.
3. Add a test in `tests/Feature/`.
4. Run `orbel check`.

## Commands

| Command | What it does |
| --- | --- |
| `orbel up` | Start the API with Docker |
| `orbel capsule:install --with=postgres,redis` | Add PostgreSQL, MySQL or Redis, or change the PHP version with `--php=8.5` |
| `orbel routes` | List the routes |
| `orbel check` | Refuse bypasses, check code style, run static analysis (PHPStan at max level with the Orbel limits) and tests |
| `orbel make:controller Order` | Create a controller in `src/Orders/Interface/` (also `make:resource`, `make:middleware`, `make:command`, `make:test`) |
| `orbel mcp` | Start the development MCP server for AI coding agents |

Add `--json` to any command for machine-readable output.

## Before Going Online

The users routes of `routes/v1/users.php` are an example, open to anyone. Protect the routes that change data with
a session, or remove them:

```php
use Orbel\Session\RequireSession;

$router->post($path, [$controller, 'store'])
    ->summary('Create a user')
    ->rules(UserController::STORE)
    ->middleware(RequireSession::class);
```

A request then needs `Authorization: Bearer <token>`, the token of `Sessions::start()`. Keep `APP_DEBUG=false` on a
server: `.env.example` turns it off (turn it on locally for `/docs`). Each client may send 60 requests a minute
(`THROTTLE_REQUESTS`), as set in `bootstrap/app.php`. Behind a proxy, set `TRUSTED_PROXIES`: otherwise every
client shares the limit of the proxy address.

## Documentation

The guide is on [orbelhq.com](https://orbelhq.com/php/2.x/installation): start with [your first
endpoint](https://orbelhq.com/php/2.x/first-endpoint).

## Versions

The skeleton moves with the core and shares its major version: `orbel/php` 2.x requires `orbel/framework`
^2.1. The default branch `2.x` holds the current version, `1.x` the previous one (bug and security fixes) and `main`
the next major one. See the [release policy](https://github.com/orbelhq/php-framework/blob/2.x/RELEASES.md).

## Contributing

Thank you for considering contributing to Orbel! Read the [contribution guide](CONTRIBUTING.md). Questions, bugs and
ideas go to the [issues of php-framework](https://github.com/orbelhq/php-framework/issues), whatever the language.

## Code of Conduct

To keep the Orbel community welcoming to all, please read and respect the
[Code of Conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).

## Security Vulnerabilities

Please do not open a public issue for a security problem: follow the
[security policy](https://github.com/orbelhq/php-framework/security/policy).

## License

Orbel is open source software licensed under the [MIT license](LICENSE).
