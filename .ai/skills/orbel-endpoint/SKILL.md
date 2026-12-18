---
name: orbel-endpoint
description: Add or change an endpoint of an Orbel API (route line, typed controller method, HTTP test). Use for any new URL, any change to what an endpoint accepts or returns.
---

# Add an endpoint

The API contract lives in `routes/v1.php`, `routes/v2.php`...: one file per version, served under `/v{n}`.
An endpoint is one line there, one controller method and one test.

## Steps

1. **Route** in `routes/vN.php`, with a summary, and rules when it receives a body:

   ```php
   $router->post('/products', [ProductController::class, 'store'])
       ->summary('Create a product')
       ->rules(['name' => 'required|string|max:80', 'price' => 'required|integer|min:0']);
   ```

   Methods: `get`, `post`, `put`, `patch`, `delete`. Path parameters are typed: `{id:int}`, `{slug:slug}`,
   `{id:uuid}`, `{name:string}`.

2. **Controller method**, typed. The invoker passes, by name or by type:
   - path parameters by name: `{id:int}` gives `int $id`;
   - `Input $input`: the validated body, holding only the fields declared in `->rules()`;
   - any service by its class, such as a repository.

   ```php
   public function store(Input $input): ResponseInterface
   {
       return Json::created(new ProductResource($this->products->create($input->all())));
   }
   ```

3. **Return** a resource, `Json::created(...)` for 201, or `null` for 204. Throw `HttpException` for errors
   (see the `orbel-response` skill).

4. **Test** in `tests/Feature/` for the success case and each error case (see the `orbel-testing` skill).

5. **Check** the route is listed by `./orbel routes`.

## Done when

`./orbel check` passes.
