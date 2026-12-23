---
name: orbel-mcp
description: Use the MCP servers of an Orbel API. Use when an agent needs the routes, the OpenAPI document or the checks, or when the API must be callable by AI agents.
---

# MCP

## While writing the project

`.mcp.json` starts `orbel mcp`, a server on the standard input and output, with three tools that answer JSON: `routes`,
`openapi` and `check`. Prefer them to reading files: `routes` lists every route with its input and its handler.

## In the API

`->mcp()` on a route makes it a tool of `POST /mcp` for AI agents: `GET /v1/products` becomes the tool
`get_v1_products`, whose arguments are the path parameters and the fields of its params. A call goes through the same
guards, validation and controller as an HTTP request, with the headers of the MCP message. The middlewares of
`$app->use()` see the path `/mcp`: guard some of the routes with a group. Expose only what an agent should do, and a
route that changes something only behind a session.
