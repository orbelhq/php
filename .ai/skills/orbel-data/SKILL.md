---
name: orbel-data
description: Store the data of an Orbel API in its SQL database (tables, migrations, business rules, queries, seeds). Use when writing a migration, a query, a rule on what is stored or fake rows.
---

# Store data

Doctrine ORM stores the models. The service of a domain asks for `Orbel\Doctrine\Entities` in its constructor:

| Call | What it does |
| --- | --- |
| `page(Product::class, $page, $params)` | A page of the rows with equal values, in the order of `sort` (`id`, `-id`): a null value filters nothing |
| `store()` | The `EntityManagerInterface`, to read: `store()->find(Product::class, $id)`, `getRepository(Product::class)->findOneBy(['code' => $code])` |
| `transaction($work)` | Gives the store to `$work`, then writes what it changed, with the rest of the request |
| `fill($product, $params)` | Gives a model the fields of a request, and keeps those that it did not send. It takes the fields of the model only: `[...$params, 'photo' => $path]` gives one that the request sends in another form |
| `replica()` | The same, read in the replica of `DATABASE_READ_URL`, for a read that may miss the last changes |

The model `Product` is stored in the table `products`, and a field in the column of its name. A field that a new row has
before anyone gives it one has its value in the class: `public private(set) bool $active = true;`.

A business rule is a method of the model. It changes the fields, or throws a `RefusedException` of `Orbel\Domain`,
answered with `409`:

```php
public function deactivate(): void
{
    if (!$this->active) {
        throw new RefusedException('The user is already deactivated.');
    }

    $this->active = false;
}
```

Only the service of the domain calls a rule, on a row read in `transaction()`: on a model that `find()` gave, the change
is never stored, and nothing says so. The service holds the row, checks `If-Match`, then calls the rule. Of two requests at once, the second gets what the
first stored:

```php
return $this->entities->transaction(static function (EntityManagerInterface $store) use ($id, $check): User {
    $user = self::held($store, $id, $check);
    $user->deactivate();

    return $user;
});
```

`held()` is written by `orbel make resource`: it reads with `LockMode::PESSIMISTIC_WRITE`, and an unknown id is a
`NotFoundException`, answered with `404`.

A unique value has a `UNIQUE` constraint, whose refusal answers `409`. To name the field with a `422`, look for the value
in the same transaction, and throw `new TakenException('email')` when another row has it: `UserService::unique()` of
[the example](https://github.com/orbelhq/php/blob/main/examples/flat/src/Users/UserService.php). An error leaves
`transaction()`, which undoes everything: never catch one inside to go on with the writes.

`DATABASE_URL` is `sqlite:storage/database.sqlite` by default, `postgres://user:password@host:5432/name` or
`mysql://user:password@host:3306/name`. AGENTS.md gives the command that adds the server to `compose.yaml`.

## Migrations

```bash
orbel make migration create_products   # database/migrations/0002_create_products.sql
orbel migrate                          # applies the new files, in order
orbel migrate status                   # applied or pending
```

Write the SQL of your database, with an integer `id` that it gives itself, or the UUID that the repository gives, and a
`UNIQUE` constraint for each value that a single row has. An applied migration is never edited: add one. Doctrine never
writes a table: run none of its commands.

Each file runs in a transaction, which MySQL ends at each `CREATE`, `ALTER` or `DROP`: one change per file there. A
statement that waits for a table for more than 5 seconds, the `lock_timeout` of PostgreSQL, fails its file, so that the
API never waits behind it: run `orbel migrate` again. To index a large table of PostgreSQL without blocking its writes,
write a file whose first line is `-- orbel:no-transaction`, with one statement, `CREATE INDEX CONCURRENTLY
products_name ON products (name);`. It waits without that limit; when it fails, drop the index that it left before you
run it again.

## Queries

A list with other conditions, or a report, goes in a class of the domain with a name of its own, such as `TopProducts`.
It asks for `Entities` and writes the query with `store()->createQueryBuilder()`, or for `Orbel\Database\Database` and
writes it in SQL: `$this->database->select('SELECT name FROM products WHERE price < ?', [$most])`. Values always go
through the placeholders, never in the text of a query. Both share one connection and one transaction. Paginate every
list; never query inside a loop: `findBy(['id' => $ids])` reads many rows at once.

## Seeds

`orbel make seed products` writes the next file of `database/seeds/`, `0002_products.php`. It returns a function that
creates fake rows through the service. A seed comes after those whose rows it names. [The one of the
users](https://github.com/orbelhq/php/blob/main/examples/flat/database/seeds/0001_users.php) is an example. `Fake` gives
`name()`, `email()`, `word()`, `sentence(6)`, `number(1, 100)`, `boolean()`, `date()` and `pick(['draft',
'published'])`. `orbel db seed` runs every file, in the order of the numbers; `orbel db reset` erases the database and
applies the migrations again.
