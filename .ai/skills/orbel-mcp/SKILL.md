---
name: orbel-mcp
description: Expose endpoints of an Orbel API as MCP tools on /mcp, for AI agents that use the API. Use when an endpoint must be callable by an agent, or to check what the MCP endpoint offers.
---

# Expose an endpoint as an MCP tool

Any route can also be a tool of the MCP endpoint `POST /mcp`. Nothing is exposed without `->mcp()`.

## Steps

1. **Describe the route**: the summary becomes the title of the tool, `->description()` tells the agent when
   to call it. Write both for a reader who does not know the code.

2. **Add `->mcp()`** to the route, in the file of its domain in `routes/vN/`, or to a `resource()` line of
   `routes/vN.php`:

   ```php
   $router->get('/products/{id}', [ProductController::class, 'show'])
       ->summary('Show a product')
       ->description('Returns the product with its price in cents.')
       ->mcp();

   $router->resource('products', ['name' => 'required|string|max:120'])->mcp(['index', 'show']);
   ```

   The tool takes the path parameters and the fields of `->rules()`; its name is the method and the path
   (`get_v1_products_id`). `GET` routes are marked read-only; the others modify data, so agents ask before.

3. **Protect it like the route**: a call runs the route middleware with the headers of the MCP request, so a
   route behind `RequireSession` needs the same `Authorization: Bearer` header on `/mcp`. Expose a route that
   modifies data only behind a middleware that checks who calls it.

4. **Test** the tool in `tests/Feature/` with a JSON-RPC call:

   ```php
   $this->post('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/call',
       'params' => ['name' => 'get_v1_products_id', 'arguments' => ['id' => 1]]])
       ->assertOk()
       ->assertJsonPath('result.isError', false);
   ```

5. **Check** the exposed routes with `orbel routes --json` (`"mcp": true`).

## Done when

`orbel check` passes.
