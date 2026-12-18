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
| `src/Users/` | An example domain: model, repository, resource, controller |
| `tests/Feature/` | HTTP tests, without a server |
| `Dockerfile`, `compose.yaml`, `Caddyfile` | FrankenPHP in worker mode, `dev` and `prod` targets |
| `AGENTS.md` | Conventions for AI coding agents (`CLAUDE.md` points to it) |

## Verify

```bash
./orbel check       # code style, PHPStan at level max, tests
```

## Versions and branches

This skeleton moves with `orbel/framework`: same branches, same major version (and same minor during 0.x).
0.1 of the skeleton requires ^0.1 of the core.

| Branch | Role |
| --- | --- |
| `0.x` (default) | The current version; send fixes and improvements here |
| `main` | The next major version |

See the [release policy](https://github.com/orbelhq/php-framework/blob/0.x/RELEASES.md).

### Branch protection

`.github/rulesets/` holds the GitHub rulesets of the repository, applied through Settings > Rules >
Rulesets > New ruleset > Import a ruleset:

- `branches.json` protects the default branch, `main` and every `N.x` branch: no deletion, no force
  push, changes land through a pull request with resolved threads, and the CI must pass on every
  PHP version.
- `tags.json` protects the `v*` release tags: only a repository admin can create, move or delete one.

Repository admins can bypass both rulesets in an emergency.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Issues are open on [orbelhq/php-framework](https://github.com/orbelhq/php-framework/issues).

## License

MIT
