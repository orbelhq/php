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
framework for JSON APIs that are built to run in production. Your code is organised by business domain, a flat folder with
a file per role: the example, `Users`, shows its shape. HTTP tests and a Docker setup come with it, so you can run your API
and add your own domains right away.

## Getting Started

You need PHP 8.4 or later, 64-bit, with the extension `pdo_sqlite`, Composer, and Docker for `./orbel up`:

```bash
composer create-project orbel/php my-api
cd my-api
./orbel migrate
./orbel up
```

Your API answers on http://localhost:8000. Try it:

```bash
curl localhost:8000/v1/users -H 'Content-Type: application/json' \
     -d '{"email": "ada@example.com", "name": "Ada"}'

curl localhost:8000/v1/users/1
```

Without Docker, run `./orbel serve`. With the [global `orbel` command](https://github.com/orbelhq/cli), `orbel new
my-api` creates the same project, and `orbel` takes the place of `./orbel`, as in the rest of this page. With
`APP_DEBUG=true` in `.env`, http://localhost:8000/docs shows every route in a browser, with a form that sends a request to
it.

## Project Structure

| Path | What it holds |
| --- | --- |
| `routes/api.php` | The whole API: its middlewares, the domains of each version, its seeds |
| `src/Users/UserRoutes.php` | The endpoints of the users |
| `src/Users/UserController.php` | What answers each of them |
| `src/Users/CreateParams.php`, `UpdateParams.php`, `ListParams.php` | What a client may send, validated |
| `src/Users/UserResponse.php` | The public JSON |
| `src/Users/UserService.php` | The use cases |
| `src/Users/User.php` | The model, with its rules |
| `database/migrations/` | The tables of the database, one `.sql` file per change |
| `database/seeds/` | The fake rows of `orbel db seed`, a file per table |
| `tests/Feature/` | The tests that call the API without a server, a file per domain |
| `public/index.php`, `orbel` | The entry of HTTP, and the command line |
| `compose.yaml`, `.devcontainer/` | The Docker services, written by Capsule: FrankenPHP in worker mode |
| `.ai/skills/`, `.mcp.json` | What an AI agent reads to add a domain, a route or a migration, and its server `orbel mcp` |

[AGENTS.md](AGENTS.md) explains where code goes and the limits it keeps, for humans and coding agents. `composer check`
verifies the work, as CI does.

## Adding a Resource

```bash
orbel make resource Product name:string price:number
orbel migrate
```

This writes the domain `src/Products/`, its migration and its tests, and adds `ProductRoutes::all()` to the last version of
`routes/api.php`. A field is a `string`, `email`, `url`, `uuid`, `date`, `datetime`, `integer`, `number` or `boolean`.

When the API is designed first, `orbel make api openapi.json` writes the same domain for each `POST /v1/products` of its
OpenAPI document, with the fields of its JSON body. It leaves the domains that exist alone, and says what it could not
write, and why.

## Commands

| Command | What it does |
| --- | --- |
| `orbel list` | List the commands |
| `orbel up`, `orbel serve` | Serve the API with Docker, or with PHP alone |
| `orbel routes` | List the routes of every version |
| `orbel openapi --output=openapi.json` | Write the OpenAPI 3.1 document |
| `orbel check` | Refuse bypasses, check the style, run PHPStan at its highest level and the tests |
| `orbel migrate`, `orbel migrate status` | Apply the migrations of `database/migrations/`, or list them |
| `orbel db seed` | Fill the tables with fake rows |
| `orbel make migration create_products` | Write the next migration |
| `orbel version new`, `orbel version deprecate 1 --sunset=2027-07-01` | Start the next version of the API, or announce the end of one |
| `orbel cache clear` | Empty the cache, the sessions included |
| `orbel mcp`, `orbel ai install` | Serve the project to an AI agent, or copy the skills where agents read them |
| `orbel capsule install --with=postgres,redis` | Add PostgreSQL, MySQL or Redis, or change PHP with `--php=8.5` |

Add `--json` to any command for an output that a program reads.

## The Database

The rows live in SQLite, in `storage/database.sqlite`: there is nothing to install. For PostgreSQL or MySQL, the code of
the domains stays the same: `orbel capsule install --with=postgres` adds the server to `compose.yaml` and writes
`DATABASE_URL` in `.env`. That address is the one of the Docker network, so apply the migrations from there, with
`docker compose exec api php orbel migrate`, and run the tests there too, with `docker compose exec api php orbel check`:
they erase a database of their own, `orbel_test`. Write the migrations in the SQL of your database, starting
with the one of the users:

| Database | The column `id` |
| --- | --- |
| SQLite | `id INTEGER PRIMARY KEY AUTOINCREMENT` |
| PostgreSQL | `id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY` |
| MySQL | `id BIGINT AUTO_INCREMENT PRIMARY KEY` |

## Before Going Online

The routes of `src/Users/UserRoutes.php` are an example, open to anyone: protect those that change data with
`->requireSession()`, or remove them. The skill [orbel-sessions](.ai/skills/orbel-sessions/SKILL.md) shows how to sign a
client in. Keep `APP_DEBUG=false` on a server, and set `APP_HOSTS`. Each client may send 60 requests a minute, as
`routes/api.php` says. Behind a proxy, set `TRUSTED_PROXIES`: otherwise every client shares the limit of the proxy address. `GET /health` answers
while the API runs, and `GET /ready` answers `503` while its database is down, for a load balancer.

## Documentation

The guide on [orbelhq.com](https://orbelhq.com/php/2.x/installation) covers 2.x. For 3.0, the skills of
[`.ai/skills/`](.ai/skills) explain each task, and the [README of the
core](https://github.com/orbelhq/php-framework#readme) lists its features.

## Versions

The skeleton moves with the core and shares its major version: `orbel/php` 3.x requires `orbel/framework`
^3.0. The default branch `2.x` holds the current version, `1.x` the previous one (bug and security fixes) and `main`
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
