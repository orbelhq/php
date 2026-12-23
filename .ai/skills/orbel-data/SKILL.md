---
name: orbel-data
description: Store the data of an Orbel API in its SQL database (tables, migrations, business rules, queries, seeds). Use when writing a migration, a query, a rule on what is stored or fake rows.
---

# Store data

The service of a domain opens its table: `$tables->of(Product::class)`, the table `products` of the model.

| Call | What it does |
| --- | --- |
| `paginate($page, $params)` | A page of the rows with equal values, in the order of `sort` (`id`, `-id`): a null value filters nothing |
| `find($id)`, `findMany($ids)`, `first(['code' => $code])` | One row, or many at once, by id |
| `create($values)` | Adds a row, and gives it with its id |
| `update($id, $values, $check)`, `delete($id, $check)` | Changes or removes a row, once `$check` accepts it |
| `change($id, $rule, $check)` | Reads, decides and writes in one step, once `$check`, optional, accepts the row |

The values are the params of the request, or an array: `[...$params, 'active' => true]`.

A business rule is a method of the model. It gives the fields to change, or throws a `RefusedException` of
`Orbel\Domain`, answered with `409`:

```php
/**
 * @return array{active: bool}
 */
public function deactivated(): array
{
    return $this->active
        ? ['active' => false]
        : throw new RefusedException('The user is already deactivated.');
}
```

The service calls `$this->table->change($id, static fn(User $user): array => $user->deactivated(), $check)`: of two
requests at once, the second gets what the first stored. `$check`, optional, is that of `If-Match`: it runs first.

`DATABASE_URL` is `sqlite:storage/database.sqlite` by default, `postgres://user:password@host:5432/name` or
`mysql://user:password@host:3306/name`. Capsule starts the server in Docker and writes it: `composer require --dev
orbel/capsule`, then `orbel capsule install --with=postgres`.

## Migrations

```bash
orbel make migration create_products   # database/migrations/0002_create_products.sql
orbel migrate                          # applies the new files, in order
orbel migrate status                   # applied or pending
```

Write the SQL of your database, with an integer `id` that it gives itself, or the UUID that the repository gives, and a
`UNIQUE` constraint for each `#[Unique]` field of the model. An applied migration is never edited: add one.

## Queries

A query that a table does not have goes in a class of the domain with a name of its own, such as `TopProducts`, which
asks for `Orbel\Database\Database` in its constructor. Values always go through the placeholders, never in the text of
a query: `$this->database->select('SELECT name FROM products WHERE price < ?', [$most])`. `transaction()` groups the
writes of several tables. Paginate every list; never query inside a loop: `findMany($ids)` reads many rows at once.

## Seeds

`database/seeds/<table>.php` returns a function that creates fake rows through the service, and `bootstrap/routes.php`
names it: `->seeds('users', 'products')`. [The one of the
users](https://github.com/orbelhq/php/blob/3.x/examples/flat/database/seeds/users.php) is an example. `Fake` gives
`name()`, `email()`, `word()`, `sentence(6)`, `number(1, 100)`, `boolean()`, `date()` and `pick(['draft',
'published'])`. `orbel db seed` runs them.
