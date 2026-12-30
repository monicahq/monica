---
name: routes
description: Conventions for defining routes. Use when the user wants to create or modify routes, including route groups, middleware, and naming conventions.
---

# Routes

- Define each route individually and name it explicitly, never with `Route::resource()` or `Route::apiResource()`.
- Name routes after the naming convention `<domain>.<resource>.<action>` (e.g. `contacts.shareLinks.create`).
- Constrain a route parameter that is not a model, with `where()` and a regex, as the
  token, id and hash parameters of `routes/web.php`, `routes/administrator.php` and `routes/auth.php` do
  (e.g. `->where('token', '[A-Za-z0-9]{64}')`). A parameter that binds to a model needs nothing: the
  model names its own key with the `#[RouteKey]` attribute, usually `uuid`, and refuses anything else.
- Add a comment to every major route group.
- Add no other comment, unless it explains a non-obvious why.
- Do not use route prefixes. Write the whole URL on the route, `admin/moderation/{version}`
  and not `prefix('admin')` around `moderation/{version}`, so that grepping the URL a browser shows
  lands on the line that declares it. A group is for middleware, and for nothing else.
  The one exception is `routes/api.php`, where `Route::prefix('v1')->name('api.v1.')` wraps every
  route to carry the API version.
