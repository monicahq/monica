# Research: Smart lists

Each entry: decision, then why, then what was rejected in one line.

## R1. One query on the contacts table, a condition is an `exists`

The engine narrows a `Builder<Contact>` the way `ContactsViewModel::matching()` already does: a group is a nested `where` (all) or `orWhere` chain (any), a condition is `whereExists` or `whereNotExists` on its own table. No join reaches the outer query, so no contact can appear twice (FR SC-005), pagination and counts stay plain, and search, sorting and the template filter compose unchanged.
Rejected: joins with `distinct` (breaks sorting and counts); evaluating in PHP (cannot page 10,000 contacts).

## R2. Text is compared on a folded copy written from PHP

SQLite folds ASCII only in `LOWER` and `LIKE`, so `Élodie` would not equal `élodie` on one of the three drivers. `MaterializedDatabaseEngine` already solves this for search by storing folded text. `field_values` gains `value_folded` (text: case folded with `mb_strtolower`, accents kept, so `is Côté` stays exact) and `value_parts_folded` (json: each address part folded). A `saving` event on `FieldValue` writes both, so every Eloquent writer is covered (the bulk `update()` calls in merges and version moves change ids and the detached flag only); the migration fills existing rows in chunks. Native names compare on the folded `search_name`.
Rejected: `LOWER()` in SQL (wrong on SQLite); accent folding (makes `is` inexact); a per-locale lower (Turkish `I` would store differently per account).

## R3. Dates

- Month and day are extracted with a per-driver expression beside `LifeEventTimeline::yearOf()`, as `month * 100 + day`, so an occurrence window is one or two `between` ranges built in PHP (two when it crosses 31 December).
- A window that contains 28 February of a non-leap year also admits `229`, matching `ReminderSchedule`.
- `year_is_unknown` excludes a value from every chronological operator; `month_is_unknown` from every month and occurrence operator; the placeholder 1904 is never compared.
- Today and N days are computed in PHP in the user’s timezone, then passed as dates; native timestamps (created, modified, Last in touch) compare against that local day’s bounds converted to UTC.

## R4. Field identity and resolution

Identity is `(section uuid, parent key, key, type)` (spec FR-032), the grouping `FieldCorrespondence` and list columns already use. Resolving one identity yields, per structure version of the scope that is published or still pointed at by a contact, the field id it holds there. A condition reads `contacts.structure_version_id in (applicable versions)` and `field_values.field_id in (resolved ids)` with `is_detached = false`. Type is part of identity, so a retyped field is a new identity and the old one keeps answering for contacts on old versions until none remain, then the condition is invalid.
A choice identity whose versions point at different value lists is invalid for item operators (brief §7.6) and valid for presence operators.
Rejected: a new origin id (answered 2026-12-10).

## R5. Negative and multi-value semantics

Positive: `exists(value matching)`. Negative: `exists(comparable value) and not exists(value matching the positive)`. Presence: empty is applicable and no attached non-empty value; `no_known_value` is not applicable or empty. This one rule covers repeaters, multiselects and multiple addresses, and makes `City is not Montreal` false for Montreal plus Paris.

## R6. Relationships and life events match on one row

One relationship condition carries optional `type`, `contact` and `status` parameters, matched inside one `exists` on `relationships` (either side, role from `contact_a_id`/`contact_b_id`, both sides for a symmetric type). This folds the four rows of brief §13 into `has` and `has_none`. Life events do the same on `life_events` joined to `life_event_participants`: optional type, category and period inside one `exists`. Last in touch reads `contacts.last_interaction_at`, last life event `last_life_event_at`.

## R7. The definition is stored in the API shape

The tree is JSON on the list, written with the identifiers the API exposes (contact, group and template uuid, section uuid plus key, value list item, relationship type and life event type ids). One shape travels through the screen, the API and MCP, and a reference that no longer resolves is detected by looking it up, never replaced.
Rejected: internal ids translated at the edge (two shapes to keep in step).

## R8. Validation is one class, used by save, preview and read

`FilterDefinition` parses and validates: depth at most 5, no empty group, at most 50 conditions and 20 fields in one, operator allowed for the criterion, value of the right kind, references resolvable, sensitive fields refused when the caller does not reach them. Each issue carries the condition path and a sentence. Incomplete conditions are excluded from a preview and counted; invalid ones put results on hold; save refuses both.

## R9. Expensive queries fail as a whole

MySQL and MariaDB get a `MAX_EXECUTION_TIME` hint, PostgreSQL a `SET LOCAL statement_timeout` in a transaction, both from `config('monica.smart_lists.query_timeout')`. A timeout raises a typed refusal the screen and API show as “could not be computed”. SQLite has no statement timeout; the caps of R8 bound it.

## R10. Counts in the sidebar load after the page

Counting every list on every page would multiply queries. The sidebar renders the lists, then one Alpine Ajax request fills the counts; a list on hold shows a warning instead of a number.

## R11. Where the code goes

No folder under `app/Helpers` or `app/Actions` has subfolders, so the engine is flat: `FilterDefinition`, `FilterQuery`, `FilterCatalogue` (discovery), `FieldIdentity`, and six criteria implementing `App\Contracts\FilterCriterion`: contact property, template field, group, contact category, relationship, life event. Operators are `FilterOperatorEnum`. A new consumer reuses all of it; nothing names a smart list.
