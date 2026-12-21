---
name: orbel-domain
description: Create a business domain in an Orbel API (model, repository, resource, controller, routes and tests). Use when the user asks for a new kind of data, such as "add products" or "manage orders".
---

# Create a domain

A domain is a plural folder in `src/`. Every file in it is named after the singular model. `src/Users/` is the
reference: read it first and copy its shape.

## Steps

For a `Product` model with a name and a price:

1. **Model** `src/Products/Product.php`: data only, no storage, no JSON.

   ```php
   final readonly class Product
   {
       public function __construct(
           public int $id,
           public string $name,
           public int $price,
       ) {}
   }
   ```

2. **Repository** `src/Products/ProductRepository.php`: it only names its model. Rows are stored in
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

3. **Resource** `src/Products/ProductResource.php`: extends `Orbel\Http\Resource` with
   `@extends Resource<Product>`, and returns the public JSON of a product, keys in `snake_case`
   (see the `orbel-response` skill).

4. **Controller** `src/Products/ProductController.php`: receives the repository through its constructor and
   returns resources (see the `orbel-endpoint` skill).

5. **Seed** (optional) `database/seeds/products.php`: fake rows for demos, loaded by `orbel db:seed`. Its function
   runs `$seed->table('products', 20, static fn(Fake $fake): array => ['name' => $fake->word()]);` (see the
   `orbel-data` skill).

6. **Routes** in the function of `routes/v1.php`, plural kebab-case paths: `/products`, `/products/{id}`.

7. **Tests** `tests/Feature/ProductsTest.php` (see the `orbel-testing` skill).

## Rules

- No provider, no factory, no registration: the container autowires the repository and the controller.
- A domain never imports another domain. When `Orders` needs products, its controller receives
  `ProductRepository` through its constructor.
- Name everything after the model: `Product`, `ProductRepository`, `ProductResource`, `ProductController`.

## Done when

`orbel check` passes.
