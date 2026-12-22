---
name: orbel-endpoint
description: Add or change an endpoint of an Orbel API (route line, typed controller method, HTTP test). Use for any new URL, any change to what an endpoint accepts or returns.
---

# Add an endpoint

A domain declares its endpoints in its `Interface/` layer, such as `src/Products/Interface/ProductRoutes.php`, and
`routes/api.php` lists the domain in a version, served under `/vN`. An endpoint is one route there, one controller method
and one test.

## Steps

1. **Route** in the routes of its domain, with a summary, and rules when it receives a body:

   ```php
   $router->post($path, [$controller, 'store'])
       ->summary('Create a product')
       ->rules(ProductController::STORE);
   ```

   The rules are a constant of the controller, so that the function stays within the limits:

   ```php
   public const array STORE = ['name' => 'required|string|max:80', 'price' => 'required|integer|min:0'];
   ```

   Methods: `get`, `post`, `put`, `patch`, `delete`; `HEAD` and `OPTIONS` are answered for you. `{id}` and
   `{..._id}` are integers; any other parameter is a string unless typed: `{slug:slug}`, `{key:uuid}`.

2. **Controller method**, typed. The invoker passes, by name or by type:
   - path parameters by name: `{id}` gives `int $id`;
   - `Input $input`: the validated body, holding only the fields declared in `->rules()`;
   - any service by its class, such as `LoggerInterface $log`: no constructor needed.

   ```php
   public function store(Input $input): ProductResource
   {
       return ProductResource::make($this->products->create($input));
   }
   ```

3. **Return** a resource (`201` with `Location` for a `POST`, `200` otherwise), or nothing (`void`) for 204. An unknown id answers 404
   by itself; throw `HttpException` for other errors (see the `orbel-response` skill). `orbel openapi` reads
   the response schema from the resource returned; a closure route that cannot tell it declares it:
   `->responseSchema(['type' => 'object', 'properties' => ['status' => ['type' => 'string']]])`.

4. **Test** in `tests/Feature/` for the success case and each error case (see the `orbel-testing` skill).

5. **Check** the route is listed by `orbel routes`.

## Done when

`orbel check` passes.
