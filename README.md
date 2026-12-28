<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/orbelhq/php/3.x/.github/art/orbel-logotype-reverse.svg">
    <img src="https://raw.githubusercontent.com/orbelhq/php/3.x/.github/art/orbel-logotype.svg" alt="Orbel" width="260">
  </picture>
</p>

<p align="center"><strong>Production APIs, domain by domain.</strong></p>

> [!IMPORTANT]
> **Orbel 4 is in preparation.** This branch holds no code yet, and nothing on this page can be installed. The
> examples show where we are going, and they can still change. To start an API today, use [Orbel
> 3](https://github.com/orbelhq/php/tree/3.x).

## About Orbel

Orbel is an open source framework for JSON APIs that run in production. You write the rules of your business in
plain sentences, a developer or an AI agent writes the code, and a tool refuses any gap between the two.

This repository will be the starting point of an API in PHP: a small project that you receive, fill and own. What runs
it, behind the scenes, lives in the core, [php-framework](https://github.com/orbelhq/php-framework/tree/4.x). You
install the core, and you never have to open it.

## What a Project Will Look Like

A shop that takes orders, in three short files.

**1. You say what is true.** Each domain has its page of rules. No code here: anyone in the team can read it and
change it.

```markdown
# Orders

A customer places an order, then can cancel it until it is shipped.

## Rules
- R1. An order has at least one line.
- R2. A shipped order can no longer be cancelled.

## Actions
- Place an order (`PlaceOrder`): any signed-in user, for themselves.
- Cancel an order (`CancelOrder`): the customer who placed it.
- Ship an order (`ShipOrder`): the team only, role `team`.
```

**2. The addresses follow.** One line each, with who may call it:

```php
// src/Orders/Api/OrderRoutes.php
Route::post('/v1/orders', PlaceOrder::class, 201);
Route::post('/v1/orders/{orderId}/cancel', CancelOrder::class);
Route::post('/v1/orders/{orderId}/ship', ShipOrder::class)->role('team');
```

**3. An action reads like the sentence it carries out:**

```php
// src/Orders/Application/PlaceOrder.php
final readonly class PlaceOrder
{
    public function __construct(private OrderRepository $orders) {}

    public function run(Caller $caller, PlaceOrderInput $input): OrderView
    {
        $order = Order::place(OrderId::new(), $caller->id, $input->lines, $caller->now);
        $this->orders->save($order);

        return OrderView::of($order);
    }
}
```

The core will do the rest: recognize the caller, read and check the JSON, open the transaction, write the response and
document the address. Each rule will have two tests, one for what it accepts and one for what it refuses. Without
them, the project will not pass its check.

## Where Things Will Go

One place and one name for each file, so that a person finds everything and an AI agent has nothing to guess:

```text
migrations/          the tables, one SQL file per change
src/Orders/
  RULES.md           the rules, in plain language
  Domain/            what is true for the business, even without a computer
  Application/       what a user can do or see
  Infrastructure/    the database and the external services
  Api/               the addresses, the events listened to, the fixed times
tests/Orders/        the same path as in src/
```

## What You Will Get

- **Nothing to set up at first.** The data lives in SQLite. One setting moves it to MySQL or PostgreSQL.
- **Only what you ask for.** Nothing exists in your project without a line that you wrote: no accounts, no addresses and
  no tables that you did not want.
- **One command for each need,** with the same words in the five languages: start, test, check, publish.
- **A project that AI agents can read,** with one page of instructions and a sheet for each common task.

## Starting

There is nothing to install on this branch yet. The commands will be written here when Orbel 4 can be tried.

Until then, [Orbel 3](https://github.com/orbelhq/php/tree/3.x) is the version to use, and its [installation
guide](https://orbelhq.com/php/3.x/installation) takes you to a first API. Orbel 4 changes how a project is written. A
migration guide will come with it.

## Contributing

Thank you for considering contributing to Orbel! The design comes first, so this branch takes no code until it is
settled. What helps most today is your eye on this page:

- **Is something unclear, or missing for your project?** Open an
  [issue](https://github.com/orbelhq/php-framework/issues) titled `RFC: ...`, and say that it is about the PHP skeleton
  4.x. The issues of every repository are gathered there.
- **Do you want to fix the current skeleton?** Follow its
  [contribution guide](https://github.com/orbelhq/php/blob/3.x/CONTRIBUTING.md) and send your pull request to `3.x`.
- **Do you want to work on what runs the API?** The
  [README of the core](https://github.com/orbelhq/php-framework/tree/4.x#contributing) says how, and shows the roadmap.

A good change makes this project shorter or clearer. What every project would copy goes in the core.

## Orbel in Other Languages

[Go](https://github.com/orbelhq/go/tree/4.x) ·
[Rust](https://github.com/orbelhq/rust/tree/4.x) ·
[Node.js](https://github.com/orbelhq/node/tree/4.x) ·
[Kotlin](https://github.com/orbelhq/kotlin/tree/4.x)

## Code of Conduct

To keep the Orbel community welcoming to all, please read and respect the
[Code of Conduct](https://github.com/orbelhq/.github/blob/main/CODE_OF_CONDUCT.md).

## Security Vulnerabilities

Please do not open a public issue for a security problem: follow the
[security policy](https://github.com/orbelhq/php-framework/security/policy).

## License

Orbel is open source software licensed under the [MIT license](https://github.com/orbelhq/php/blob/3.x/LICENSE).
