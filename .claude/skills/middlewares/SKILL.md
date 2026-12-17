---
name: middlewares
description: Conventions for middlewares. Use when creating or modifying a middleware or the middleware of a route group.
---

# Middlewares

- A middleware applies to a whole route group, never to single routes.
- Register it in `bootstrap/app.php` with a dotted lower case alias (`magic.link`). The existing aliases are listed there.
- A middleware hiding something that is off or not yours answers 404, like `administrator`, `magic.link`, `sso` and `flag`.
- Never resolve a model in a middleware: route model binding and the controller's `abort_unless(..., 404)` do it (controllers skill).
- The administrator capacity belongs to the `administrator` middleware, never to a controller or an Action.
- Type the closure: `@param Closure(Request): (Response) $next`.
