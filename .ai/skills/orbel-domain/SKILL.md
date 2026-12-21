---
name: orbel-domain
description: Create a business domain in an Orbel API (model, façade, repository, resource, controller, routes and tests). Use when the user asks for a new kind of data, such as "add products" or "manage orders".
---

# Create a domain

A domain is a plural folder in `src/`, a module in three layers: the model and the façade at its root,
`Interface/` for HTTP (controller, resource), `Application/` for storage (repository). `src/Users/` is the
reference: read it first and copy its shape. `orbel make:resource Product name:string price:int` writes it all.

## Steps

For a `Product` model with a name and a price:

1. **Model** `src/Products/Product.php`: data only, no storage, no JSON, no constructor. Its public typed
   properties are its fields, filled by name from a row; a field that allows null may be missing from the row.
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

2. **Repository** `src/Products/Application/ProductRepository.php`: it only names its model. Rows are stored in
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

3. **Façade** `src/Products/Products.php`: a `final readonly` class that receives the repository and offers one
   method per use case: `list($page, $query)`, `find($id)`, `create($input)`, `change($id, $input)`,
   `delete($id)`, then the domain's own. It is the only class that uses the repository.

4. **Resource** `src/Products/Interface/ProductResource.php`: extends `Orbel\Http\Resource` with
   `@extends Resource<Product>`, and returns the public JSON of a product, keys in `snake_case`
   (see the `orbel-response` skill).

5. **Controller** `src/Products/Interface/ProductController.php`: receives the façade through its constructor,
   calls one of its methods per action and returns resources (see the `orbel-endpoint` skill).

6. **Seed** (optional) `database/seeds/products.php`: fake rows for demos, loaded by `orbel db:seed`. Its function
   runs `$seed->table('products', 20, static fn(Fake $fake): array => ['name' => $fake->word()]);` (see the
   `orbel-data` skill).

7. **Routes** in the function of `routes/v1.php`, plural kebab-case paths: `/products`, `/products/{id}`.

8. **Tests** `tests/Feature/ProductsTest.php` (see the `orbel-testing` skill).

## Rules

- No provider, no factory, no registration: the container autowires the repository, the façade and the controller.
- A domain uses another only through its façade and its model. When `Orders` needs products, its façade receives
  `Products` through its constructor, never `ProductRepository`.
- Name everything after the model: `Product`, `Products`, `ProductRepository`, `ProductResource`,
  `ProductController`.

## Done when

`orbel check` passes.
