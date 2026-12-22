---
name: orbel-data
description: Store the data of an Orbel API (resource in one line, JSON files or SQL, migrations, seeds). Use when adding a resource, moving to a database, writing a migration or filling tables with fake rows.
---

# Store data

## A resource in one line

To start fast, declare the whole resource in the list of its version, in `routes/api.php`:

```php
$v1 = [
    Users::routes(...),
    static function (Router $router): void {
        $router->resource('products', ['name' => 'required|string|max:120', 'price' => 'required|integer|min:0']);
    },
];
```

It serves list (paginated, filtered by any field, sorted: `?price=35&sort=-id`), show, create, partial update
and delete, validated by the rules. A third argument keeps some actions: `['index', 'show']`.

When it needs business logic, turn it into code: the command writes the domain, its routes and its test, and
lists it in `routes/api.php`. Then delete the function of the `resource()` line: until it is gone, the application refuses to start:

```bash
orbel make:resource Product --eject
```

For a new domain written as code from the start: `orbel make:resource Product name:string price:int`. To
build every domain of an OpenAPI contract written first: `orbel make:api openapi.json`.

## Related models

No relation to declare: a post holds `user_id`. In `PostService`, the posts of a user:
`$this->repository->paginate($page, ['user_id' => $user_id])`. Its author comes from the façade of the other
module, `$this->users->find($post->user_id)`, never from its repository; the authors of a whole page in one read
go through one façade method over `findMany($ids)`, keyed by id. Never call a repository inside a loop over rows.

## Where rows live

| Setting | Storage |
| --- | --- |
| Default | One JSON file per table: `storage/data/products.json` |
| `STORAGE_DRIVER=database` in `.env` | The SQL table `products` of the `DB_*` connection |

Repositories and resources work the same with both. Use SQL in production and as soon as the data needs real queries.

## Migrations

```bash
orbel make:migration create_products   # database/migrations/0001_create_products.sql
orbel migrate                          # applies the new files, each in a transaction
orbel migrate:status                   # applied or pending
```

A table used by a repository or `resource()` has an integer `id` primary key, and its name is the plural of the
model in snake_case (`OrderItem` is `order_items`). Give each `unique` field a `UNIQUE` index. Write plain SQL;
a migration already applied is never edited: add a new one.

## Queries

Ask for `Orbel\Database\Database` in a repository constructor. Values always go through parameters:
`$this->db->select('SELECT * FROM products WHERE price <= ?', [$max])` returns rows; turn each into a model
with `Model::make(Product::class, $row)`. Paginate lists (`$this->db->paginate($sql, $params, $page)->map(...)`),
never load a whole table, never query in a loop.

## Fake rows

A file of `database/seeds/` returns a function that fills tables, then `orbel db:seed` runs every file:

```php
// database/seeds/products.php
use Orbel\Data\Fake;
use Orbel\Data\Seeder;

return static function (Seeder $seed): void {
    $seed->table('products', 20, static fn(Fake $fake, int $n): array => [
        'name' => ucfirst($fake->word()),
        'price' => $fake->number(1, 500),
    ]);
};
```

The same seed gives the same rows, so a demo looks the same every time.

## Done when

`orbel check` passes, and `orbel db:seed` fills the new tables.
