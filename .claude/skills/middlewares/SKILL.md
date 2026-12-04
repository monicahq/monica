---
name: middlewares
description: Conventions for defining middlewares. Use when the user wants to create or modify middlewares, including route groups, middleware, and naming conventions.
---

<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Middlewares

- A middleware is for something that applies to a whole route group. The aliases are declared in
  `bootstrap/app.php`, among them `active` on the signed in groups, `administrator` on the admin group, which
  refuses with a 404 anybody who does not run the instance, `magic.link` on the magic link
  routes, which refuses with a 404 while the instance has that way of signing in switched off,
  `sso` on the outside provider routes, which refuses with a 404 unless the provider named in the
  route is both installed and configured, and `portal.timing` on the HTML pages of the product guide,
  which writes how long the server took into the page and a `Server-Timing` header. `SetLocale` and
  `SetApiLocale` are appended to the web group and to the api group instead of being
  aliased.
- You MUST register a new middleware in `bootstrap/app.php`, alias it in dotted lower case
  (`magic.link`), and apply it to a group in the routes file rather than to single routes.
- You MUST NOT resolve a model in a middleware. Route parameters are resolved by implicit route
  model binding, and the controller then refuses what the user cannot reach:

```
public function show(Request $request, Vault $vault, Contact $contact): View
{
    abort_unless($contact->isReachableThrough($request->user(), $vault), 404);
    ...
}
```

- The model itself refuses another account first: it names `uuid` as its route key with the
  `#[RouteKey]` attribute, and the `ResolvesModelInAccount` or `ResolvesModelInVault` trait scopes the
  lookup to the signed in account. The controller then refuses the wrong vault, and the Action checks
  the account again in its `validate()`. An account carries no role, so nothing else is a permission
  check inside it. The one capacity is the administrator, which is instance wide and belongs to the
  `administrator` middleware, never to a controller or an Action.
- You MUST type-hint the closure in a docblock: `@param Closure(Request): (Response) $next`.
