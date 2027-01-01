# Queries

For every Eloquent query, in an action, a view model, a controller, a resource or a job.

## Load what a loop reads, once

- A relation read inside a loop, a `map()` or an API resource is loaded on the whole collection before it: `->with([...])` on the query, `->load([...])` on a collection already fetched, `loadMissing()` on one model handed to a resource.
- Follow the chain to its end. `->with(['valuable', 'field'])` still runs one query per row when the loop reads `$value->valuable->vault`: write `valuable.vault`.
- After `paginate()`, load on `$page->getCollection()`. A load that spans several relations has one named method (`FieldValue::loadChosenItems()`), not a copy per controller.
- A helper that lazy loads for one record takes the relations already loaded when it is called for many (`VCardMerger::relations()` with `preloaded: true`).
- Constrain the relation in the database, not in PHP. When only some children matter, filter both the parents and the loaded children with the same closure (`CalendarBackend::members()`).
- A total already known is passed on, never counted again: `paginate($perPage, total: $total)`.
- A bulk write that would touch the parent once per child runs under `Model::withoutTouchingOn([Contact::class], ...)`, followed by one `$contact->touch()`.

## Order

- A cursor paginated list, and any "latest" row picked by a timestamp, adds the key as a second order: `->latest('sent_at')->latest('id')`. Two rows of the same second otherwise swap places or vanish between pages.

## Search

- `whereLike()` and `orWhereLike()`, never `where('column', 'like', ...)`: the operator's case sensitivity changes with the database, the method states it (`caseSensitive:`).
- A raw `exists` or `join` on a soft deleted table writes its own `whereNull('deleted_at')`, on every table it names. The model's scope is not there to do it (`RelationshipCriterion`).

## Indexes

A column a query filters, joins or deletes on needs an index. See "Indexes" in the `migrations` skill.
