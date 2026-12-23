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
| `src/Products/CreateParams.php`, `UpdateParams.php`, `ListParams.php` | What a client sends, with its rules |
| `src/Products/ProductResponse.php` | The public JSON |
| `src/Products/ProductService.php` | `list`, `find`, `create`, `update`, `delete`, on its table |
| `src/Products/Product.php` | What is stored, and its business rules |
| `database/migrations/<number>_create_products.sql` | Its table |
| `tests/Feature/ProductsTest.php` | The tests that call its routes as a client does |

It adds `ProductRoutes::all()` to the last version in `routes/api.php`. Then add the bounds of each field to
`CreateParams`, `#[Unique]` to the model and `UNIQUE` to the migration where one is needed, and run `orbel check`.

Design first: when the contract is already an OpenAPI document in JSON, `orbel make api openapi.json` writes a domain for
each `POST /v1/products` in it, with the fields and the bounds of its body. It names what the code would not follow, such
as a free `pattern`: write that domain with `make resource`, then add the rule to its params.

- The table of AGENTS.md, "Where code goes", says what each file may use: PHPStan refuses the rest.
- Another domain reaches the products through `ProductService`, received in the constructor of its own service. It never
  opens the table `products`. Once a project has several domains, list them in `orbel.modules` of `phpstan.neon.dist`,
  each with those it may use: `orbel check` then refuses any other use, and a cycle.
- Related models hold the id of the other: a post has `public int $user_id`, and the service of the posts lists those of
  a user with `paginate($page, ['user_id' => $id])`.
- A business rule lives in the model or in the service, never in a controller: skill `orbel-data`.
