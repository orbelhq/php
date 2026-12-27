# Changelog

All notable changes to `orbel/php` are documented here, following
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and [Semantic Versioning](https://semver.org).

## [Unreleased]

### Changed

- **Breaking:** the layer of a domain that faces the client is the folder `Interfaces/`, no longer `Http/`, in
  `examples/layered`, the skills and `AGENTS.md`.

## [4.0.0-rc.1] - 2026-12-27

With `orbel/framework` 4.0 and `orbel/doctrine` 1.0. The [UPGRADE.md of the
core](https://github.com/orbelhq/php-framework/blob/main/UPGRADE.md) moves a project from 3.x.

### Added

- PHP 8.6 is supported: every change is tested on it, and so is the image, with `PHP_VERSION=8.6` in `.env`.

### Changed

- **Breaking:** `bootstrap/routes.php` is gone: Orbel finds the domains of `src/` and serves them. `bootstrap/app.php` holds
  what the project adds, such as `->versions(2)`. `OrderModule::routes($app)` of `examples/layered` gives its routes.
- **Breaking:** the skeleton follows `orbel/framework` 4.0. `examples/layered` and the skills set a service with
  `$app->services()`, no longer through the container.
- **Breaking:** a new project stores its models with Doctrine ORM, by the package `orbel/doctrine`. Both examples, the
  skills and `AGENTS.md` follow it.
- **Breaking:** the image has the extensions `pgsql` and `sockets`, which `orbel/framework` 4.0 needs for PostgreSQL, and
  no longer `pdo_pgsql`. A PostgreSQL server that is frozen no longer holds the workers for ever.
- The skill `orbel-endpoint` publishes a product with `PUT /products/{id}/publication`, where its example had a verb in the
  path, and says that a path names a thing.

### Fixed

- The image has the extension `mbstring` on PHP 8.6 too: the official one no longer holds it, and a slower polyfill took its
  place without a word.

## [3.8.0] - 2026-12-26

### Changed

- The core moves to [3.8.0](https://github.com/orbelhq/php-framework/releases/tag/v3.8.0), whose `orbel check` keeps the tables
  behind the service by the types of the whole project. The API runs as before; `orbel check` may refuse code that it
  let through.
- A layer `Domain` is pure without a line in `orbel.pure` of `phpstan.neon.dist`: a project that lists it may drop it.
- The rules and the skills say it, and that `Http` calls a use case, never a port.

## [3.7.0] - 2026-12-25

### Added

- `REPLICA_POOL=reserved`, optional, gives workers of their own to the routes of `REPLICA_PATHS`, those that read the
  replica: one that no longer answers holds `REPLICA_WORKERS` workers, 2 by default, and the other routes go on.

### Changed

- A new project requires `orbel/framework` 3.7, whose workers follow the main database after a failover.
- The image of production holds no program that runs as another user than its caller.

### Fixed

- The socket between the two sites of Caddy has no limit of time of its own: a request that runs for more than
  `REQUEST_BODY_TIMEOUT`, 30 seconds by default, no longer disturbs those that wait for a worker behind it.

## [3.6.0] - 2026-12-24

### Added

- `.env.example` shows `DATABASE_READ_URL`, optional: a replica of the database, read only where the code asks for it.

### Changed

- A new project requires `orbel/framework` 3.6, which can read a replica of the database.

## [3.5.0] - 2026-12-24

### Changed

- The core moves to [3.5.0](https://github.com/orbelhq/php-framework/releases/tag/v3.5.0), which brings
  `orbel make seed` and `orbel db reset`.
- The seeds concern the database, not the routes: `orbel db seed` runs every file of `database/seeds/`, in the order of
  their numbers, `0001_users.php`, and no line names them. A project that calls `->seeds(...)` still works.
- The rules say how a domain calls one in layers: through its service, `OrderService`, which that domain has only when
  another one calls it. In layers, the call is in an adapter, behind a port.
- The skills follow the core 3.4: what `GET /ready` answers, a limit for the sign-in, migrations outside a transaction,
  `->maxBody()`, `orbel cache prune` every 5 minutes, and the tests of `If-Match`. The sessions in the database are
  declared in `bootstrap/app.php`.
- The example in layers binds its port with `$app->services([...])`, and the rules and the skills no longer name
  `$app->container`, which the core deprecates.

## [3.4.0] - 2026-12-24

### Changed

- A new project requires `orbel/framework` 3.4.
- `Dockerfile`: Caddy reads the whole request before a worker takes it, and keeps the answer for a client that reads it
  slowly: neither holds a worker. A second site of Caddy, on a socket of the container, runs PHP. An answer above
  `RESPONSE_BUFFER_MAX`, 1 MiB, still holds its worker. The API serves 15 to 30 % fewer
  requests per second.
- `Dockerfile`: `REQUEST_BODY_MAX` is 1 MiB, never above `post_max_size` of PHP: an API that takes files raises it.
  `REQUEST_BODY_TIMEOUT` is 30 seconds. A body sent without its length answers `411`, and one cut on its way `400`. The
  options of `servers` of Caddy go in `CADDY_SERVER_OPTIONS`, and no longer in `CADDY_GLOBAL_OPTIONS`.
- `Dockerfile`: a client has 5 seconds to send its headers, and 60 to read its answer: an API that sends large files
  sets `RESPONSE_TIMEOUT`. An idle connection closes after 2 minutes.
- `Dockerfile`: the image of the server holds what the API runs and nothing else, neither a compiler nor Composer. It is
  a third of its size.
- `Dockerfile`: the health check of the server asks a worker for `GET /health`, where it asked Caddy alone. Set
  `HEALTH_URL` with another `SERVER_NAME`.
- `Dockerfile`: `/app/storage` is a volume: the database of SQLite and the files outlive the container.
- `Dockerfile`: a request that no worker takes within 5 seconds, `REQUEST_WAIT_MAX`, answers `503`.
- `README.md` says how much memory the container needs, and what a frozen database does.
- `.env.example` names `DATABASE_TIMEOUT` and `LOG_FORMAT` of the core 3.4.

### Fixed

- `Dockerfile`: Caddy compresses with gzip alone. The `ETag` of an answer in Brotli or Zstandard was refused in
  `If-Match`, with `412`.

## [3.3.0] - 2026-12-23

### Changed

- A new project requires `orbel/framework` 3.3.
- `AGENTS.md` and the skills teach two `final` classes of params, as `orbel make resource` of the core 3.3 writes them.
- `examples/flat`: `UserService::deactivate()` gives its check to `Table::change()`.

## [3.2.0] - 2026-12-23

### Changed

- `examples/layered`: `Order` holds its `status` and its `version` itself. `Revision`, a class made for the limit of
  three parameters, is gone.
- A new project requires `orbel/framework` 3.2. `AGENTS.md` says what its limits no longer count.
- `examples/layered`: an order receives its id, which `OrderRepository::nextId()` gives. The pure domain draws nothing
  at random.
- `examples/flat`: `CreateUserParams` and `UpdateUserParams` are two `final` classes. What a change accepts no longer
  follows from what a creation asks for.

## [3.1.0] - 2026-12-23

With `orbel/framework` 3.1. Its UPGRADE.md says what is stricter for a project that exists.

### Added

- `ACCESS_LOG_LEVEL` in `.env.example`: the level of the line that each request writes in the log.
- `AGENTS.md` and the skills teach what the core 3.1 brought: `->cache()`, `Accepted`, `->checks()`, and `orbel make
  migration idempotency`, which writes the table that was copied by hand.

### Changed

- `examples/layered` has the orders of the other languages of Orbel: a customer places, reads, pays or cancels an order,
  with the use cases `PlaceOrder`, `ShowOrder`, `PayOrder` and `CancelOrder`. The answer of the last two has the new
  `ETag`.
- A new project requires `orbel/framework` 3.1.
- A middleware that needs the storage, a service or a use case goes in the folder of its domain: `AGENTS.md` and the
  skill say so, as `orbel check` refuses it in `bootstrap/Middleware/`.

### Fixed

- `AGENTS.md` and the skills link the examples of the branch `3.x`, no longer those of the next major version.

## [3.0.0] - 2026-12-23

With `orbel/framework` 3.0. Read its UPGRADE.md to move a 2.x project: the example is written another way, simpler, and the
same one in every language of Orbel.

### Added

- `bootstrap/`: `app.php` sets what every domain shares, `routes.php` lists the domains of each version.
- `examples/`, out of a new project: `flat`, the users, and `layered`, the orders, with a pure `Domain`, a port and its SQL
  adapter, a version as `ETag` and a `POST` that is safe to send twice. The CI runs `orbel check` on both.
- `Dockerfile`, with the targets `dev` and `prod`.
- `phpstan.neon.dist` says which settings `orbel check` reads: `orbel.modules` and `orbel.pure`.
- `APP_VERSION` in `.env.example`, whose settings have the order and the words of the other languages of Orbel.

### Changed

- `.php-cs-fixer.dist.php` is the style of `orbel/framework`, the one that `orbel check` applies.
- `.env.example` turns `APP_DEBUG` on, for `/docs`: it only counts when `APP_ENV` is `local`, `development` or `testing`.
- **Breaking:** a new project is empty: `src/` holds no domain, and the API answers `/health` and `/ready`.
- **Breaking:** a domain is a flat folder with a file per role, `UserRoutes`, `UserController`, `CreateUserParams`,
  `UserResponse`, `UserService` and `User`, without a façade; or, when it is rich, the layers `Domain`, `Application`,
  `Infrastructure` and `Http`.
- **Breaking:** `bootstrap/` replaces `routes/` and `config/`.
- **Breaking:** the rows are in SQLite, or in the database of `DATABASE_URL`, no longer in JSON files.
- The limits of the code are 5 paths, 12 statements, 20 lines, 2 levels of nesting and 3 parameters.
- `AGENTS.md` and the skills are rewritten for this shape.
- `composer.lock` is no longer ignored by git: commit it, so that every machine and the production install the versions
  that you tested.

### Removed

- `orbel/capsule` from the dependencies of development: the image no longer needs `vendor/`. Add it for a database server.
- `phpunit.xml.dist` and `tests/TestCase.php`: `orbel check` runs `tests/`, and `Orbel\Testing\TestCase` prepares each test.

## [2.1.0] - 2026-12-22

With `orbel/framework` 2.1. Read its UPGRADE.md to move a 2.0 project.

### Added

- `AGENTS.md` has a section `Security`: what a coding agent never does with the secrets, the data and the protections of
  the project.
- `AGENTS.md` says how to log an error that you catch.
- `composer check` runs `orbel check`, then `composer audit`. The CI and a new pre-push hook run it.

### Changed

- Each domain keeps its façade at its root and has four layers, always present: `Interface/`, `Application/`,
  `Domain/` and `Infrastructure/`. In `src/Users/`, the model moves to `Domain/`, the repository to `Infrastructure/`,
  and the use cases to `Application/UserService`, which the controller calls. The façade `Users` offers the other
  modules what they need. A project made from an earlier version keeps working as it is.
- The routes of a domain live in a file of their own, `routes/v1/users.php`, as `make:resource` and `make:api` write
  them; `routes/v1.php` keeps the routes of no domain. The rules of each route are constants of its controller, such
  as `UserController::STORE`.
- Git ignores every `.env` file, such as `.env.production`, except `.env.example`; Docker leaves them all out.
- Requires `orbel/framework` 2.1 and a 64-bit PHP.
- `.env.example` explains `APP_HOSTS` (421 for another host), that `APP_DEBUG=true` counts only with `APP_ENV`
  local, development or testing, and where SQLite keeps its rows; `storage/database.sqlite` is ignored by git and
  Docker.
- `AGENTS.md` and the skills say that `make:resource` and `make:api` write a domain in four layers and its routes in
  `routes/v1/`, that a routes function keeps the function limits, and that a model has public properties without a
  constructor. `orbel-versioning` starts with `orbel version:new`, `orbel-middleware` builds a `Throttle` with
  `TrustedProxies`, and the test of `orbel-mcp` runs as written.

## [2.0.0] - 2026-12-21

With `orbel/framework` 2.0. Read its UPGRADE.md to move a 1.x project.

### Changed

- **Breaking:** requires `orbel/framework` `^2.0` and `orbel/capsule` `^1.3`.
  `App\Users\User` is a `#[Model]` with public properties and no constructor; `bootstrap/app.php` sets the limit of
  `Throttle` with `allowing()`; the skills of `.ai/skills` show the 2.0 API (models, `Database` rows with
  `Model::make()`, `Throttle`). The legacy list and the CI `Legacy` job are gone: no function keeps higher ceilings.
  `.github/rulesets/branches.json` protects the default branch, `main` and every `N.x` from `2.x` on without
  `Legacy`; `legacy-branches.json` keeps it on `0.x` and `1.x`.
- Each domain is a module in three layers. `src/Users/` holds the model `User` and the new façade `Users`, which
  names the use cases (`list`, `find`, `create`, `change`, `delete`). `src/Users/Interface/` holds the
  controller and the resource, and the controller calls the façade. `src/Users/Application/` holds the
  repository, which only the façade uses. Another module goes through the façade and the model only. `AGENTS.md`
  and the `orbel-domain`, `orbel-data` and `orbel-response` skills teach this layout.
- Requires PHP 8.4 or later. `Throttle` honours `TRUSTED_PROXIES` and counts with `Orbel\Cache\Counter`. CI runs
  on PHP 8.4 and 8.5; the code follows PER Coding Style 3.0 and marks overriding methods with `#[\Override]`.
- `bootstrap/app.php` reads `$app->container`, a property of `Application`.
- `routes/v1.php`, `config/app.php` and `database/seeds/users.php` return a function of the `Router`, the `Env`
  or the `Seeder`, as `orbel/framework` reads them, instead of using a variable typed by a `@var` docblock.
- The `orbel/capsule` images run PHP 8.4 or 8.5.
- `AGENTS.md` and the `orbel-middleware` skill say how expired cache entries leave the disk (`orbel cache:prune`).

### Added

- The strict Orbel limits and guardrails of `orbel/framework`: `phpstan.neon.dist` includes its
  `extension.neon` (complexity 3, 8 statements, 20 lines, nesting 1, 2 constructor parameters, no vague names,
  domains as modules), `orbel check` refuses every bypass, `composer install` enables a pre-commit hook that runs
  it, and the CI runs the same command. `AGENTS.md` holds the rules; `CLAUDE.md`, `.github/copilot-instructions.md`
  and `.cursor/rules/project.mdc` point to it.

### Security

- `bootstrap/app.php` limits each client to 60 requests a minute with `Throttle` (`THROTTLE_REQUESTS` in `.env`).
- `.env.example` sets `APP_DEBUG=false`: a copy put on a server no longer shows errors and traces. Its comment
  tells how to turn it on for your own machine.
- `routes/v1.php`, `README.md` and `AGENTS.md` say that the users routes are an open example, and show how to
  protect a route with `RequireSession` before putting the API online.

## [1.0.0] - 2026-12-20

The first stable version, with `orbel/framework` and `orbel/capsule` 1.0.

### Changed

- Requires `orbel/framework` and `orbel/capsule` `^1.0`. `1.x` is the default branch.

## [0.7.0] - 2026-12-19

### Added

- `GET /v1/users` filters by name and sorts (`?name=Ada&sort=-id`); an email is used only once
  (`unique:users`).
- `storage/uploads` for uploaded files, ignored by git and Docker.
- `AGENTS.md` and the skills cover filters and sorting, related models, the new rules (`url`, `date`, `uuid`,
  `unique`, `file`, `image`), uploads, the `/docs` page and `orbel make:api`.

### Changed

- Requires `orbel/framework` and `orbel/capsule` `^0.7`.

## [0.6.0] - 2026-12-19

### Added

- Skills `orbel-data` (resource in one line, JSON or SQL, migrations, seeds), `orbel-sessions` (login, protected
  routes, cookie with CSRF) and `orbel-middleware` (CORS, rate limiting, cache, custom middleware).
- `AGENTS.md` lists `serve`, `make:resource` (and `--eject`), the migration commands, `openapi`, `cache:clear` and
  `$router->resource()`.

### Changed

- The `Users` example is a full CRUD (list, show, create, change, delete) and each controller action is one line,
  with a comment naming its route: the repository answers 404 by itself, `store()` returns the resource (201
  with `Location`) and routes write `{id}`.
- `.env.example` sets `LOG_LEVEL`; AGENTS.md says how to log and names the controller actions.
- Requires `orbel/framework` and `orbel/capsule` `^0.6`.
- `public/index.php` only loads the application and runs it: the worker reads `MAX_REQUESTS` itself
  (needs the next `orbel/framework`).

### Removed

- `storage/logs`: nothing writes there; in development the request log goes to the standard error.

## [0.5.1] - 2026-12-19

### Security

- `storage/cache` (cache entries and sessions) is ignored by git and left out of the Docker image, like
  `storage/data`.
- `compose.yaml` publishes the API on `127.0.0.1` only, and checks `GET /health`.

## [0.5.0] - 2026-12-19

### Changed

- Requires `orbel/framework` and `orbel/capsule` ^0.5.
- `UserResource` extends `Orbel\Http\Resource`: no constructor, `$this->email` reads the user, and the
  controller builds it with `UserResource::make($user)`.
- `tests/TestCase.php` extends `Orbel\Testing\TestCase`; the tests read
  `$this->get('/v1/users/1')->assertOk()`.
- The skills describe `Resource`, the chained test assertions and seeds.

### Added

- `database/seeds/users.php`: ten fake users, loaded by `orbel db:seed`.
- A test of `GET /health`.
- `.env.example` documents `SESSION_COOKIE`.
- AGENTS.md lists `orbel down`, `logs`, `db:seed`, `version:new` and `version:deprecate`.

## [0.4.1] - 2026-12-19

### Fixed

- The changes listed under 0.4.0 below: the 0.4.0 tag was made before them and still requires
  `orbel/framework` ^0.3.

## [0.4.0] - 2026-12-19

### Added

- `AGENTS.md` tells agents to run `orbel ai:install`, which copies the skills of `.ai/skills` to
  `.claude/skills` and `.agents/skills`. A new project runs it once, after `composer create-project`.

### Changed

- Requires `orbel/framework` ^0.4 and `orbel/capsule` ^0.4.

## [0.3.0] - 2026-12-19

### Added

- `.mcp.json` declares the development MCP server `./orbel mcp` to AI coding agents.
- Agent skill `orbel-mcp`: expose endpoints as MCP tools on `/mcp`.

- Agent skills in `.ai/skills/`: `orbel-domain`, `orbel-endpoint`, `orbel-validation`, `orbel-response`,
  `orbel-versioning` and `orbel-testing`, listed in `AGENTS.md`.

### Changed

- Requires `orbel/framework` ^0.3 and `orbel/capsule` ^0.3.

## [0.2.0] - 2026-12-18

### Changed

- Requires `orbel/framework` ^0.2.
- Docker comes from `orbel/capsule`: `compose.yaml` uses its FrankenPHP image, and
  `./orbel capsule:install --php=8.4 --with=postgres,mysql,redis` changes the PHP version or adds services.
  The PHP version is set by `PHP_VERSION` in `.env`.

### Removed

- `Dockerfile` and `Caddyfile`, now provided by `orbel/capsule`.

## [0.1.0] - 2026-12-18

### Added

- Project skeleton for `orbel/framework` ^0.1: `routes/v1.php`, `bootstrap/app.php`, `public/index.php`.
- Example `Users` domain with JSON file storage and HTTP tests.
- FrankenPHP worker mode with Docker (`dev` with file watching, `prod` without root), `compose.yaml`, devcontainer.
- `AGENTS.md` and `CLAUDE.md` for AI coding agents.
- Strict checks: PHPStan max with strict rules, PER-CS 2.0, PHPUnit, CI on PHP 8.2 to 8.5.

[Unreleased]: https://github.com/orbelhq/php/compare/v4.0.0-rc.1...HEAD
[4.0.0-rc.1]: https://github.com/orbelhq/php/compare/v3.8.0...v4.0.0-rc.1
[3.8.0]: https://github.com/orbelhq/php/compare/v3.7.0...v3.8.0
[3.7.0]: https://github.com/orbelhq/php/compare/v3.6.0...v3.7.0
[3.6.0]: https://github.com/orbelhq/php/compare/v3.5.0...v3.6.0
[3.5.0]: https://github.com/orbelhq/php/compare/v3.4.0...v3.5.0
[3.4.0]: https://github.com/orbelhq/php/compare/v3.3.0...v3.4.0
[3.3.0]: https://github.com/orbelhq/php/compare/v3.2.0...v3.3.0
[3.2.0]: https://github.com/orbelhq/php/compare/v3.1.0...v3.2.0
[3.1.0]: https://github.com/orbelhq/php/compare/v3.0.0...v3.1.0
[3.0.0]: https://github.com/orbelhq/php/compare/v2.1.0...v3.0.0
[2.1.0]: https://github.com/orbelhq/php/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/orbelhq/php/compare/v1.0.0...v2.0.0
[1.0.0]: https://github.com/orbelhq/php/compare/v0.7.0...v1.0.0
[0.7.0]: https://github.com/orbelhq/php/compare/v0.6.0...v0.7.0
[0.6.0]: https://github.com/orbelhq/php/compare/v0.5.1...v0.6.0
[0.5.1]: https://github.com/orbelhq/php/compare/v0.5.0...v0.5.1
[0.5.0]: https://github.com/orbelhq/php/compare/v0.4.1...v0.5.0
[0.4.1]: https://github.com/orbelhq/php/compare/v0.4.0...v0.4.1
[0.4.0]: https://github.com/orbelhq/php/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/orbelhq/php/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/orbelhq/php/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/orbelhq/php/releases/tag/v0.1.0
