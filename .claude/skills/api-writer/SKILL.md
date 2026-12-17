---
name: api-writer
description: Build the API surface (resource, controller, routes, tests, docs) for a model or concept, or mirror a web controller as an API. Use when adding API methods, an API controller or API routes.
---

# API writer

The API mirrors the web controllers under `Api`, returns Eloquent Resources and reuses the same Actions. Reference implementation: `Api/ContactController`, `ContactResource`, its routes in `routes/api.php`, `ContactControllerTest`, `resources/docs/api/06-contacts.php`.

No tenant prefix in URLs: every lookup is scoped through `$request->user()->account`.

## 1. Read the web controller

If `app/Http/Controllers/App/…` has one, note the resource name, the Actions it calls, the validated fields and rules, and the refusals in each Action's `validate()`.

## 2. Resource

`app/Http/Resources/{Resource}Resource.php`, extending `JsonResource`, with `/** @mixin {Model} */`.

- `type`: snake_case name (`contact`, `entity_type`).
- `id`: the `uuid` when the model has one, otherwise the id cast to string.
- `attributes`: the relevant fields, timestamps as Unix integers (`->timestamp`, `?->timestamp` when nullable).
- `links.self`: the `show` route, e.g. `route('api.v1.contacts.show', [$this->vault, $this->resource])`.

## 3. Controller

`app/Http/Controllers/Api/{Resource}Controller.php`, mirroring the `App` location (auth in `Api/Auth`, administration in `Api/Admin`), per the [controllers skill](../controllers/SKILL.md).

- Only `index`, `show`, `create`, `update`, `destroy`. Anything else gets its own controller (`ContactVCardController`).
- No domain logic: call the Actions with named arguments and `user: $request->user()`.
- Status codes, pagination and lookups: see the API section of the controllers skill.

## 4. Routes

In `routes/api.php`, inside the `auth:sanctum` group. Names `{resource}` for the index and `{resource}.{action}` otherwise (the group adds `api.v1.`): `contacts`, `contacts.show`, `contacts.vcard.show`. A numeric id parameter gets `->where('apiKey', '[1-9][0-9]*')`; a uuid needs none.

## 5. Tests

`tests/Feature/Controllers/Api/{Resource}ControllerTest.php`, like `ContactControllerTest`. Factories take explicit `['key' => $value]` arrays, never `for()`. `Queue::fake()` when an Action runs.

Cases (another account's record is a 404):

1. `it_lists_the_{resources}_of_the_account…`: 200, count, ordering
2. `it_does_not_list_{resources}_from_another_account`: 200, empty
3. `it_shows_a_{resource}`: 200, structure
4. `it_returns_not_found_for_a_{resource}_from_another_account`: 404
5. `it_creates_a_{resource}`: 201, structure
6. `it_validates_the_…_when_creating_a_{resource}`: 422, `assertJsonValidationErrors`
7. `it_updates_a_{resource}`: 200, structure
8. `it_deletes_a_{resource}`: 204, `assertModelMissing` (or `assertSoftDeleted`)

## 6. Docs

Follow the `api-docs-writer` skill. `ApiDocsViewModelTest` fails until every route in `routes/api.php` is documented.
