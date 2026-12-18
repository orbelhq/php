# Orbel API skeleton for PHP

[![CI](https://github.com/orbelhq/php/actions/workflows/ci.yml/badge.svg)](https://github.com/orbelhq/php/actions/workflows/ci.yml)
[![License](https://img.shields.io/badge/license-MIT-blue)](LICENSE)

**Ship APIs at the speed of thought.** This is the starting point of an API built with
[Orbel](https://github.com/orbelhq/php-framework): versioned, validated, documented and ready for AI agents.

## Start

```bash
composer create-project orbel/php my-api
cd my-api
./orbel up          # Docker only: the API answers on http://localhost:8000
```

```bash
curl -X POST localhost:8000/v1/users -H 'Content-Type: application/json' \
     -d '{"email": "ada@example.com", "name": "Ada"}'
curl localhost:8000/v1/users/1
```

Without Docker: `composer install`, then `frankenphp run` or `php -S localhost:8000 -t public`.

## What is inside

| Path | Role |
| --- | --- |
| `routes/v1.php` | The contract of version 1: one line per endpoint |
| `src/Users/` | An example domain: controller, repository, resource |
| `src/Shared/AppProvider.php` | Service registration |
| `tests/Feature/` | HTTP tests, without a server |
| `Dockerfile`, `compose.yaml`, `Caddyfile` | FrankenPHP in worker mode, `dev` and `prod` targets |
| `AGENTS.md` | Conventions for AI coding agents (`CLAUDE.md` points to it) |

## Verify

```bash
./orbel check       # code style, PHPStan at level max, tests
```

## Versions

This skeleton follows the version of `orbel/framework`: 0.1 of the skeleton requires ^0.1 of the core.
See the [release policy](https://github.com/orbelhq/php-framework/blob/main/RELEASES.md).

## License

MIT
