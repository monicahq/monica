# Research: Create the default life event types with fewer queries

## R1. How to group the writes

- **Decision**: one insert per table, parents before children.
- **Rationale**: the number of queries then depends on the number of tables only (FR-002).
- **Alternatives**: the approach of `CreateDefaultTemplate` (rejected in the plan, Complexity Tracking); copying the rows of a reference account in SQL (needs an account to copy from, and its wording could drift from the enum).

## R2. What the inserts must supply themselves

- **Decision**: build each row by filling a model and reading `getAttributes()`, after `setUniqueIds()` and `updateTimestamps()`. Columns that keep the default value of their table are left out.
- **Rationale**: the casts of the model still turn enums and arrays into stored values. `life_event_types`, `structures`, `structure_version_pages` and `sections` carry a `uuid`; the version tables, fields and lists do not.
- Every model answers to `newUniqueId()`, so that method cannot tell which tables have the column.

## R3. How to find an inserted row again

- **Decision**: by the natural key of each table (plan, Design), never by assuming that identifiers follow each other.
- **Rationale**: no supported database promises consecutive identifiers under concurrent writes.
- A list of choices has no key. It is found by `position`, limited to the lists of the account with no key, `is_system` true, `is_shared` false and one of the positions just inserted. A list its owner adds meanwhile is therefore never picked.

## R4. Linking a structure or a section to its published version

- **Decision**: one update per table, setting `published_version_id` from a subquery on the version table, limited to the identifiers just created.
- **Rationale**: each side refers to the other, so one link has to be written last. The subquery reads another table than the one updated, which MySQL requires. The query builder writes it, so no database specific SQL is needed.
- **Alternatives**: one update per row (89 queries).

## R5. Limit on the values in one insert

- **Decision**: no chunks.
- **Rationale**: the largest insert is `fields`, with 140 rows and 1,400 values. SQLite accepts 32,766 and the others 65,535, so the supplied fields could grow twenty times first.

## R6. Tests

Existing tests describe the result and stay unchanged. Four are added for what the spec requires and none covers:

- each field that offers choices points at a list of its own, holding the supplied choices in order;
- the published version of a block carries the frozen copy of the lists its fields read;
- with one category missing, its types are left out and the others are created;
- the work takes at most 30 queries (SC-001).

The comparison of SC-003 is a one time check made while implementing, not a test to keep.

## R7. Measures of the prototype

Median of five runs on the same machine, current code against prototype. Rows are identical on each, besides `uuid`, identifiers and dates.

| Database | Today | Prototype |
| --- | --- | --- |
| SQLite | 929 queries, 224 ms | 24 queries, 53 ms |
| MariaDB 11.8 | 929 queries, 486 ms | 24 queries, 72 ms |
| PostgreSQL 17 | 929 queries, 734 ms | 24 queries, 121 ms |

MySQL itself was not measured. CI covers it.
