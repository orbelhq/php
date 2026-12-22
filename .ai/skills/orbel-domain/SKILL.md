---
name: orbel-domain
description: Create a business domain in an Orbel API (façade, controller, resource, service, model, repository, routes and tests). Use when the user asks for a new kind of data, such as "add products" or "manage orders".
---

# Create a domain

A domain is a plural folder in `src/`, a module: its façade at its root, and four layers, always present:
`Interface/` (routes, controller, resource), `Application/` (service), `Domain/` (model), `Infrastructure/` (repository).
`src/Users/` is the reference: read it first and copy its shape.
`orbel make:resource Product name:string price:int` writes steps 1 to 6 and 8.

## Steps

For a `Product` model with a name and a price:

1. **Model** `src/Products/Domain/Product.php`: its fields and its rules, no storage, no JSON, no constructor. Its
   public typed properties are its fields, filled by name from a row; a field that allows null may be missing from the
   row.
   Build one in code with `Model::make(Product::class, ['id' => 1, 'name' => 'Lamp', 'price' => 30])`.

   ```php
   use Orbel\Data\Model;

   #[Model]
   final readonly class Product
   {
       public int $id;

       public string $name;

       public int $price;
   }
   ```

2. **Repository** `src/Products/Infrastructure/ProductRepository.php`: it only names its model. Rows are stored in
   `storage/data/products.json`. It offers `paginate($page)`, `get($id)`, `create($values)`, `update($id, $values)`
   and `delete($id)`; an unknown id answers 404 by itself (`find($id)` returns `null` instead).

   ```php
   /**
    * @extends Repository<Product>
    */
   final class ProductRepository extends Repository
   {
       protected string $model = Product::class;
   }
   ```

3. **Service** `src/Products/Application/ProductService.php`: a `final readonly` class that receives the repository
   and offers one method per use case: `list($page, $query)`, `find($id)`, `create($values)`, `change($id, $values)`,
   `delete($id)`, then the domain's own. It takes arrays and typed values, never `Input`, and it is the only class that
   uses the repository.

4. **Façade** `src/Products/Products.php`: a `final readonly` class that receives the service and offers what the
   other modules need, such as `find($id)`, and no more. Its static `routes()` gives the routes of the domain.

5. **Resource** `src/Products/Interface/ProductResource.php`: extends `Orbel\Http\Resource` with
   `@extends Resource<Product>`, and returns the public JSON of a product, keys in `snake_case`
   (see the `orbel-response` skill).

6. **Controller** `src/Products/Interface/ProductController.php`: receives the service through its constructor,
   calls one of its methods per action and returns resources (see the `orbel-endpoint` skill).

7. **Seed** (optional) `database/seeds/products.php`: fake rows for demos, loaded by `orbel db:seed`. Its function
   runs `$seed->table('products', 20, static fn(Fake $fake): array => ['name' => $fake->word()]);` (see the
   `orbel-data` skill).

8. **Routes** `src/Products/Interface/ProductRoutes.php`, shaped like `UserRoutes`, with plural kebab-case paths:
   `/products`, `/products/{id}`. List the domain in its version, in `routes/api.php`: `Products::routes(...),`.

9. **Module**: add `App\Products: []` to `orbel.modules` of `phpstan.neon.dist`, with the modules it may use.

10. **Tests** `tests/Feature/ProductsTest.php` (see the `orbel-testing` skill).

## Rules

- No provider, no factory, no registration: the container autowires every class of the domain.
- `Interface/` calls `Application/`, which calls `Infrastructure/`; each may use `Domain/`, which uses none of them.
- A domain uses another only through its façade and the model it returns. When `Orders` needs products,
  `OrderService` receives `Products` through its constructor, never `ProductService` nor `ProductRepository`.
- Name everything after the model: `Product`, `Products`, `ProductService`, `ProductRepository`, `ProductResource`,
  `ProductController`,
  `ProductRoutes`.
- A business rule is a method of the model, which refuses with `throw new RefusedException('The order is already
  shipped.')` (`Orbel\Domain`): the client reads a `409`.
- `Application/`, `Domain/` and the façade never use HTTP: `orbel check` refuses it.
- No ceremony: one model per table, no interface with a single class, no aggregate, event or mapper before a real need.

## Done when

`orbel check` passes.
