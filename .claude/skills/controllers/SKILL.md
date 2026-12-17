---
name: controllers
description: Thin HTTP controllers that validate input and delegate to Actions. Use when creating or editing controllers in app/Http/Controllers.
---

# Controllers

Thin: anything that decides or writes belongs to an Action. A private method may only assemble rules, read the request or build a redirect.

## Every controller

- Methods: `index`, `new` (the form), `create` (stores), `show`, `edit`, `update`, `destroy`. Anything else gets its own controller.
- Signature: `$request`, then the models the URL names in URL order (implicit binding), then optional plain parameters: `show(Request $request, Vault $vault, Contact $contact)`, `index(Request $request, Vault $vault, ?string $filter = null)`.
- Check the bound model belongs to the vault: `abort_unless($contact->isReachableThrough($request->user(), $vault), 404)`. No middleware resolves models, `$request->attributes` is never used.
- `$request->user()`, never `Auth::user()`. Read input with `$request->string(...)` and its typed siblings, not `$request->name`.
- Validate inline with `$request->validate([...])`, rules matching the migration (string lengths). Never check that an id exists in validation (the Action does), never sanitize. Long rules used once go in a private `rules()` (`ContactShareLinkController`).
- Call the Action with everything in its constructor, named arguments, then `->execute()`: `(new CreateContact(user: $request->user(), vault: $vault, firstName: $validated['first_name']))->execute()`.
- Type every return (`View`, `RedirectResponse`, `JsonResponse`, `AnonymousResourceCollection`, `Response`).
- `redirect()->route(...)`, never `to_route()`.

## Web

- Return a view, its data built by a ViewModel, passed as a named array, never `compact()`.
- After a mutation: `redirect()->route(...)->with('status', __('Changes saved'))`.
- An Action refusing: catch it, `back()->withErrors(['field' => $e->getMessage()])`, plus `->withInput()` when the form must be repopulated. A message belonging to no field: `->with('error', __('...'))`.
- The view shows `$errors` and repopulates every input with `old('field')`.
- A scoped `findOrFail()` is rare here: wrap it, catch `ModelNotFoundException`, `abort(404)`.

## API

- Return an API Resource, never raw arrays.
- Route parameters as `string`, looked up with a scoped `findOrFail()` and no try/catch.
- Status: 200 for `show`/`update`, 201 for `create` via `->response()->setStatusCode(201)`, `response()->noContent(204)` for `destroy`.
- `index`: `Resource::collection($paginated)`, `per_page` clamped to `config('monica.api_maximum_items_per_page')`.
