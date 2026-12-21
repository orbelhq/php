# AGENTS.md

This is an API built with Orbel (`orbel/framework`). It only serves JSON.

## Commands

| Task | Command |
| --- | --- |
| Start the API on http://localhost:8000 | `orbel up` |
| Stop the API, read its logs | `orbel down`, `orbel logs -f api` |
| Serve the API without Docker | `orbel serve` |
| List the routes | `orbel routes` (add `--json` for machines) |
| Create a domain, or turn a `resource()` into code | `orbel make:resource Product name:string price:int`, `orbel make:resource Product --eject` |
| Write and apply SQL migrations | `orbel make:migration create_orders`, `orbel migrate`, `orbel migrate:status` |
| Fill the tables with fake rows | `orbel db:seed` (runs `database/seeds/*.php`) |
| Print the OpenAPI document | `orbel openapi` (`--output=openapi.json` to write it) |
| Read and try the API in a browser | http://localhost:8000/docs (with `APP_DEBUG=true` in `.env`, never in production) |
| Build domains and routes from an OpenAPI contract | `orbel make:api openapi.json` |
| Empty the cache, remove its expired entries | `orbel cache:clear`, `orbel cache:prune` (the FrankenPHP worker prunes every 15 minutes; schedule it with cron under another server) |
| Start a new API version, deprecate one | `orbel version:new`, `orbel version:deprecate 1 --sunset=2027-07-01` |
| Verify the work | `orbel check` (style, PHPStan max, tests) |
| Create a controller, middleware, command or test | `orbel make:controller Order` (also `make:middleware`, `make:command`, `make:test`) |
| Read the routes, OpenAPI and checks from an agent | `orbel mcp`, declared in `.mcp.json` |
| Copy the skills to `.claude/skills` and `.agents/skills` | `orbel ai:install` |
| Add a database or Redis, change PHP | `orbel capsule:install --php=8.4 --with=postgres,redis` (rewrites `compose.yaml`) |

`orbel` is the global command ([install it](https://github.com/orbelhq/cli)); without it, run `./orbel` with the same arguments.

A task is finished only when `orbel check` passes. Use `--json` to read results.

## Where code goes

- Write in `src/` (namespace `App\`), never in `vendor/`.
- One folder per business domain: `src/Users/` holds the controller, repository, resource and model of users.
- Services are autowired by the container: no provider, no factory.
- A service every action uses (the repository) goes in the constructor; one used by a single action (the logger,
  the cache) is a parameter of that action.
- A domain never imports another domain directly; it receives a service through its constructor.
- The API contract lives in `routes/v1.php`, `routes/v2.php`...: one file per version, served under `/v{n}`.
  Each routes, config and seed file returns a function: `return static function (Router $router): void { ... };`,
  `return static fn(Env $env): array => [...];`, `return static function (Seeder $seed): void { ... };`.
- To start fast, `$router->resource('products', $rules)` declares a whole resource in one line; eject it into a
  domain once it needs logic.
- Log by asking for `LoggerInterface $log` in the action: `$log->info('User {id} created', ['id' => $user->id])`.
  Lines go to the standard error (`orbel logs -f api`); every `500` is logged by itself.
- Tests: one HTTP test per endpoint in `tests/Feature/`, extending `Tests\TestCase`: `$this->get(...)->assertOk()`.

## How to add an endpoint

1. Add one line in the function of `routes/vN.php` with `->summary()` and `->rules()` for any input.
2. Add a typed controller method: path parameters by name (`int $id`), `Input $input` for the validated body.
3. Return a resource (`UserResource::make($user)`, `::collection($page)`): `201` with `Location` for a `POST`,
   `200` otherwise. Return nothing (`void`) for 204.
4. An unknown id answers 404 by itself (`get`, `update`, `delete`). Throw `HttpException(409, '...')` for other
   errors: they render as RFC 9457 problem details.
5. Add a test in `tests/Feature/`, then run `orbel check`.

## Protecting routes

The users routes are an example open to anyone. A route that changes data in an API put online takes
`->middleware(RequireSession::class)` (`Orbel\Session\RequireSession`): it answers 401 without a valid session
token. Its test then signs in first, with `Sessions::start()`. `bootstrap/app.php` limits each client to
`THROTTLE_REQUESTS` requests a minute.

## Models and names

A domain is a plural folder in `src/` and every file in it is named after the singular model:

| Element | Name | Example |
| --- | --- | --- |
| Folder | Plural, PascalCase | `src/Users/` |
| Model | Singular | `User` |
| Repository | Model + `Repository` | `UserRepository` |
| Resource | Model + `Resource` | `UserResource` |
| Controller | Model + `Controller` | `UserController` |
| Controller actions | `index`, `show`, `store`, `update`, `destroy` | `UserController::show` |
| Table | Plural, snake_case, from the model | `users` (`storage/data/users.json`) |
| Route | Plural, kebab-case | `/v1/users/{id}` |

- A model is a `final readonly` class with promoted public properties, and no logic about storage or JSON.
- A repository extends `Orbel\Data\Repository` and names its model: `protected string $model = User::class;`.
  The container injects it and gives `paginate`, `get`, `find`, `first`, `findMany`, `create`, `update` and
  `delete`; `get`, `update` and `delete` answer 404 when the id does not exist, `find` returns `null`.
- A list filters and sorts with the rules of its route (`'name' => 'string', 'sort' => 'in:id,-id'`) and
  `$this->users->paginate($page, $input)`.
- Related models have no relation to declare: `paginate($page, ['user_id' => $user_id])` for the posts of a user,
  `get($post->user_id)` for its author, `findMany($ids)` for the authors of a page in one read, never a query per row.
- Files: `'photo' => 'required|image|max:2048'` (KB), then `$storage->upload($input->file('photo'), 'avatars')`.
- Controllers return a resource (`UserResource`), never the model: the resource is the public JSON contract of
  the API, so a model can change without breaking clients. It hides internal fields and adds computed ones.

## Skills

Step-by-step recipes live in `.ai/skills/{name}/SKILL.md`. Read the one that matches the task before writing code:

| Skill | When |
| --- | --- |
| `orbel-domain` | Create a business domain: model, repository, resource, controller |
| `orbel-endpoint` | Add or change an endpoint |
| `orbel-validation` | Define what an endpoint accepts, 422 errors |
| `orbel-response` | Shape what an endpoint returns: resource, status codes, errors |
| `orbel-versioning` | Release a new API version or deprecate one |
| `orbel-testing` | Write or fix HTTP tests |
| `orbel-data` | Declare a resource, store rows in JSON or SQL, write migrations and seeds |
| `orbel-sessions` | Log users in and protect endpoints |
| `orbel-middleware` | CORS, rate limiting, cache, or a custom middleware |
| `orbel-mcp` | Expose endpoints as MCP tools on `/mcp` for AI agents |

`orbel ai:install` copies them to `.claude/skills` and `.agents/skills`, where AI coding agents look for
skills. Run it again after you change a skill in `.ai/skills`: it replaces the copies.

This file stays the source of the rules: a skill shows how to apply them.

## Rules

- `declare(strict_types=1)` in every file, `final` classes, `readonly` when possible.
- A blank line before every `if`, loop, `try`, `return` and `throw` that follows another instruction (PHP-CS-Fixer fixes it).
- No static mutable state, no `$GLOBALS`: the API runs in FrankenPHP worker mode and serves many requests per process.
- PHPStan level max with strict rules, no baseline, no `@phpstan-ignore`.
- Functions ≤ 30 lines, files ≤ 300 lines, ≤ 4 parameters, nesting ≤ 3.
- JSON fields in `snake_case`, routes in plural `kebab-case`.
- A pull request holds exactly one commit, following Conventional Commits: squash before pushing for review.
