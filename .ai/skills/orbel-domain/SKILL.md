---
name: orbel-domain
description: Add a business domain to an Orbel API (model, params, service, controller, response, routes, tests). Use when the API needs a new kind of thing, such as "add products" or "manage orders".
---

# Add a domain

```bash
orbel make resource Product name:string price:number in_stock:boolean
orbel migrate
```

The first word is the name of the model, singular and in PascalCase, then come its fields: `string`, `email`, `url`,
`uuid`, `date`, `datetime`, `integer`, `number` or `boolean`. It writes a flat folder, with a file per role:

| File | Holds |
| --- | --- |
| `src/Products/ProductRoutes.php` | `ProductRoutes::all()`: the list of its endpoints |
| `src/Products/ProductController.php` | What answers each route |
| `src/Products/CreateProductParams.php`, `UpdateProductParams.php`, `ListProductsParams.php` | What a client sends, with its rules |
| `src/Products/ProductResponse.php` | The public JSON |
| `src/Products/ProductService.php` | `list`, `find`, `create`, `update`, `delete` |
| `src/Products/Product.php` | What is stored, and its business rules |
| `database/migrations/<number>_create_products.sql` | Its table |
| `tests/Feature/ProductsTest.php` | The tests that call its routes as a client does |

Orbel finds `ProductRoutes` and serves it: no file lists the domains. Then add the bounds of each field to
`CreateProductParams`, a `UNIQUE` constraint to the migration where one is needed, with its check in the service (skill
`orbel-data`), and run `orbel check`.

Design first: when the contract is already an OpenAPI document in JSON, `orbel make api openapi.json` writes a domain
for each `POST /v1/products` in it, with the fields and the bounds of its body. It names what the code would not
follow, such as a free `pattern`: write that domain with `make resource`, then add the rule to its params.

- The table of AGENTS.md, "Where code goes", says what each file may use: PHPStan refuses the rest.
- Another domain reaches the products through `ProductService`, received in the constructor of its own service. It never
  opens the table `products`. Once a project has several domains, list them in `orbel.modules` of `phpstan.neon.dist`,
  each with those it may use: `orbel check` then refuses any other use, and a cycle.
- A model holds the id of one of another domain: a post has `public private(set) int $user_id`, and the service of the
  posts lists those of a user with `$this->entities->page(Post::class, $page, ['user_id' => $id])`. Two models of one
  domain may use the relations of Doctrine, such as `#[ManyToOne]`.
- A business rule lives in the model or in the service, never in a controller: skill `orbel-data`.

## Call another domain

The service of the orders asks for the one of the products, by its type, and never opens their table:

```php
final readonly class OrderService
{
    public function __construct(private ProductService $products) {}

    /**
     * @throws RefusedException when the product is no longer sold
     */
    private function priceOf(int $id): int
    {
        $product = $this->products->find($id);

        return $product->on_sale ? $product->price : throw new RefusedException('The product is no longer sold.');
    }
}
```

`phpstan.neon.dist` then says so: `App\Orders: [App\Products]` and `App\Products: []`. In a domain in layers, the call
is in an adapter of `Infrastructure`, behind a port of the `Domain`, such as `interface Prices`.

A domain in layers that another one calls has a service too, `OrderService` beside `OrderModule`: it receives the use
cases that the others may call, `private ShowOrder $showOrder`, and no other domain reads its layers.

## A rich domain, in layers

Use this form when the rules of a domain weigh more than its storage: an aggregate, several refusals, a price to
compute. [examples/layered](https://github.com/orbelhq/php/tree/3.x/examples/layered) holds the whole of `Orders`.
Write, in order:

1. `Domain/`: the aggregate `Order`, its values, its errors (`final class OrderNotFound extends DomainException {}`) and
   the port `interface OrderRepository`, whose `nextId()` gives the id that `Order::place($id, ...)` takes. List
   `App\Orders\Domain` in `orbel.pure` of `phpstan.neon.dist`: `orbel check` then refuses Orbel, SQL, a file or HTTP
   there.
2. `Application/`: a class per use case, with one method, `__invoke`. It asks for the port, never for the adapter.
3. `Infrastructure/`: `SqlOrderRepository implements OrderRepository`, with `Entities` and the entity `OrderRow`. Its
   `change()` holds the row in a transaction, gives the `Order` to the rule, then keeps what the rule gave. The `id` is
   the UUID of `nextId()`: `#[Id, Column] public private(set) string $id`, without `GeneratedValue`.
4. `Http/`: the routes, the controller, the params and the responses.
5. `OrderModule::routes($app)`: `$app->services([OrderRepository::class => SqlOrderRepository::class])` binds the
   port: a worker does not start without it. `$app->problems([OrderNotFound::class => 404])` answers the errors.
   `new Problem(409, $type, $title)` names the problem.
   It ends with `return OrderRoutes::all();`: Orbel finds the module at the root of the folder, and serves these routes.

The version of the aggregate is its `ETag`: `->etag($order->version)`, set by `OrderResponse::of()`. The
controller gives `$condition->version(...)` to the use case, which calls it with the stored version before the change:
of 20 writes at once with one `If-Match`, one passes and 19 get `412`.
