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
framework for JSON APIs that are built to run in production. It starts empty: `src/` holds your business domains and
nothing else. The API already answers `/health` and `/ready`, with its tests and its Docker image, so you can add your
first domain right away. Two [examples](https://github.com/orbelhq/php/tree/3.x/examples) show what a domain looks
like.

## Getting Started

You need PHP 8.4 or later, 64-bit, with the extension `pdo_sqlite`, Composer, and Docker for `./orbel up`:

```bash
composer create-project orbel/php my-api
cd my-api
./orbel make resource Product name:string price:number
./orbel migrate
./orbel up
```

Your API answers on http://localhost:8000. Try it:

```bash
curl localhost:8000/v1/products -H 'Content-Type: application/json' \
     -d '{"name": "Lamp", "price": 49.9}'

curl localhost:8000/v1/products/1
```

Without Docker, run `./orbel serve`. With the [global `orbel` command](https://github.com/orbelhq/cli), `orbel new
my-api` creates the same project, and `orbel` takes the place of `./orbel`, as in the rest of this page. With
`APP_DEBUG=true` in `.env`, http://localhost:8000/docs shows every route in a browser, with a form that sends a
request to it.

## Project Structure

| Path | What it holds |
| --- | --- |
| `bootstrap/app.php` | What every domain shares: the middlewares, the limit of each client |
| `bootstrap/routes.php` | The domains of each version of the API, a line each |
| `src/` | Your domains, a folder each. It starts empty |
| `database/migrations/` | The tables of the database, one `.sql` file per change |
| `database/seeds/` | The fake rows of `orbel db seed`, numbered as the migrations: `0001_users.php` |
| `tests/Feature/`, `tests/Unit/` | The tests that call the API without a server, and those of the rules of a domain |
| `storage/` | What the API writes: its SQLite database, its cache, the files of its clients |
| `public/index.php`, `orbel` | The entry of HTTP, and the command line |
| `Dockerfile`, `compose.yaml`, `.devcontainer/` | FrankenPHP in worker mode, for development and for a server |
| `phpstan.neon.dist` | The modules of your code, and the domains that stay pure |
| `.ai/skills/`, `.mcp.json` | What an AI agent reads to add a domain, a route or a migration, and its server `orbel mcp` |

[AGENTS.md](AGENTS.md) explains where code goes and the limits it keeps, for humans and coding agents. `composer check`
verifies the work, as CI does.

There is no `config/` folder. What changes with the server is in `.env`, which is read and checked at the start. What
does not is code, in `bootstrap/app.php`.

## Adding a Resource

```bash
orbel make resource Product name:string price:number
orbel migrate
```

This writes the domain `src/Products/`, its migration and its tests, and adds `ProductRoutes::all()` to the last
version of `bootstrap/routes.php`. A field is a `string`, `email`, `url`, `uuid`, `date`, `datetime`, `integer`,
`number` or `boolean`.

When the API is designed first, `orbel make api openapi.json` writes the same domain for each `POST /v1/products` of its
OpenAPI document, with the fields of its JSON body. It leaves the domains that exist alone, and says what it could not
write, and why.

## Two Forms of a Domain

**Flat, the default.** One folder and a file per role, as `orbel make resource` writes it: a script of transaction,
short and quick to read. [`examples/flat`](https://github.com/orbelhq/php/tree/3.x/examples/flat) shows `Users`.

**In layers**, when the rules of a domain weigh more than its storage:
[`examples/layered`](https://github.com/orbelhq/php/tree/3.x/examples/layered) shows `Orders`.

| Folder | Holds |
| --- | --- |
| `Domain/` | Entities, values, errors and ports. `orbel.pure` in `phpstan.neon.dist` keeps Orbel, SQL and HTTP out of it |
| `Application/` | The use cases, one class each |
| `Infrastructure/` | The adapters of the ports: SQL, the clients of other APIs |
| `Http/` | The routes, the controller, the params and the responses |
| `OrderModule.php` | Binds each port to its adapter, and gives each error of the domain its answer, with `$app->problems()` |

Both live side by side in a project, and `orbel check` holds both. Start flat: a domain moves to layers when it needs
to.

## Commands

| Command | What it does |
| --- | --- |
| `orbel list` | List the commands |
| `orbel up`, `orbel serve` | Serve the API with Docker, or with PHP alone |
| `orbel routes` | List the routes of every version |
| `orbel openapi --output=openapi.json` | Write the OpenAPI 3.1 document |
| `orbel check` | Refuse bypasses, check the style, run PHPStan at its highest level and the tests |
| `orbel migrate`, `orbel migrate status` | Apply the migrations of `database/migrations/`, or list them |
| `orbel make seed orders` | Create the next file of `database/seeds/` |
| `orbel db seed` | Fill the tables with fake rows |
| `orbel db reset` | Erase the whole database, then apply the migrations again, on a development machine only |
| `orbel make migration create_products` | Write the next migration |
| `orbel version new`, `orbel version deprecate 1 --sunset=2027-07-01` | Start the next version of the API, or announce the end of one |
| `orbel cache clear` | Empty the cache, the sessions included |
| `orbel cache prune` | Delete what has expired: run it from cron under PHP-FPM, a FrankenPHP worker does it by itself |
| `orbel mcp`, `orbel ai install` | Serve the project to an AI agent, or copy the skills where agents read them |

Add `--json` to any command for an output that a program reads.

## The Database

The rows live in SQLite, in `storage/database.sqlite`: there is nothing to install. For PostgreSQL or MySQL, the code
of the domains stays the same. [Capsule](https://github.com/orbelhq/capsule) adds the server to `compose.yaml` and
writes `DATABASE_URL` in `.env`: `composer require --dev orbel/capsule`, then `orbel capsule install --with=postgres`.
That address is the one of the Docker network, so apply the migrations from there, with `docker compose exec api php
orbel migrate`, and run the tests there too, with `docker compose exec api php orbel check`: they erase a database of
their own, `orbel_test`. Write the migrations in the SQL of your database:

| Database | The column `id` |
| --- | --- |
| SQLite | `id INTEGER PRIMARY KEY AUTOINCREMENT` |
| PostgreSQL | `id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY` |
| MySQL | `id BIGINT AUTO_INCREMENT PRIMARY KEY` |

## Before Going Online

Protect the routes that change data with `->requireSession()`: `orbel make resource` leaves them open to anyone. The
skill [orbel-sessions](.ai/skills/orbel-sessions/SKILL.md) shows how to sign a client in. Keep `APP_DEBUG=false` on a
server, and set `APP_HOSTS`. Each client may send 60 requests a minute, as `bootstrap/app.php` says. Behind a proxy,
set `TRUSTED_PROXIES`: otherwise every client shares the limit of the proxy address.

The image of the server runs without the development dependencies and without root:

```bash
docker build --target prod -t my-api .
```

Two workers serve the requests, `FRANKENPHP_WORKERS`, and Caddy stands between them and the clients: it reads each request
and keeps each answer in memory, so that a slow client never holds a worker. Give the container a limit of memory that
fits, and restart it when it stops:

| Setting | By default | What it does |
| --- | --- | --- |
| `REQUEST_BODY_MAX` | `1MiB` | A larger body answers `413`. An API that takes files raises it, up to `post_max_size` of PHP |
| `RESPONSE_BUFFER_MAX` | `1MiB` | A larger answer holds its worker until the client has read the rest: raise it if yours are |
| `REQUEST_WAIT_MAX` | `5s` | A request that no worker takes in that time answers `503` |
| `REPLICA_POOL` | `shared` | `reserved` gives the routes of `REPLICA_PATHS` workers of their own |
| `REPLICA_PATHS` | | The paths of these routes, with a space between them, each with its `*`: `/v1/reports* /v1/statistics*` |
| `REPLICA_WORKERS` | `2` | How many workers they have, at least 1, beside those of `FRANKENPHP_WORKERS` |

- Count some 3 MiB of memory for each body of 1 MiB that clients send at once, and the size of each answer that they do
  not read. A container of 512 MB holds 150 such bodies, and stops at 300. Raise the memory with either setting.
- Caddy does not limit the connections. Put a load balancer or a proxy in front that limits those of each address, and
  name it in `TRUSTED_PROXIES`.
- A database that is frozen, neither stopped nor answering, is not one that is down. With MySQL, a statement is given up
  5 seconds after `DATABASE_TIMEOUT`, unless it is 0, and answers `503`. The driver of PostgreSQL waits for ever, and so does its worker:
  probe `GET /health` and restart the container when it fails, or put PgBouncer in between with a `query_timeout` just
  above `DATABASE_TIMEOUT`. Docker alone marks the container `unhealthy` and does not restart it.
- With `DATABASE_READ_URL`, set `REPLICA_POOL=reserved` and name in `REPLICA_PATHS` every route that reads the replica:
  one that is frozen then holds their workers only. The `*` takes what follows too, such as `/v1/reports/` and
  `/v1/reports/5`. Give the replica a user that has the right to `SELECT` and no other.

It keeps its files in the volume `/app/storage`. `LOG_FORMAT=json` writes each line of the log as one JSON object. Several
machines share the sessions and the limits through the database: the skills `orbel-sessions` and `orbel-middleware` show
how.

`GET /health` answers while the API runs, and `GET /ready` answers `503` while its database, or what
`->checks()` calls, is down, for a load balancer.

## Documentation

The guide is on [orbelhq.com](https://orbelhq.com/php/3.x/installation). The skills of [`.ai/skills/`](.ai/skills) explain
each task, and the [README of the core](https://github.com/orbelhq/php-framework#readme) lists its features.

## Versions

The skeleton moves with the core and shares its major version: `orbel/php` 3.x requires `orbel/framework`
^3.6. The default branch `3.x` holds the current version, `2.x` and `1.x` the previous ones (bug and security fixes)
and `main` the next major one. See the [release policy](https://github.com/orbelhq/php-framework/blob/3.x/RELEASES.md).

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
