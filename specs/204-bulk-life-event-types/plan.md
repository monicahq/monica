# Implementation Plan: Create the default life event types with fewer queries

**Branch**: `2026-12-25-default-life-event-types-bulk-insert` | **Date**: 2026-12-25 | **Spec**: [spec.md](./spec.md)

## Summary

`CreateDefaultLifeEventTypes` stops writing one type at a time. It builds the rows of every type in memory and writes each table with one insert, from the types down to the fields, reading the identifiers back between two levels. Versions are written already published, and two updates link structures and sections to them. Decisions are in [research.md](./research.md).

## Technical Context

**Language/Version**: PHP 8.4, Laravel (latest)

**Primary Dependencies**: Eloquent, `App\Helpers\ValueListSnapshot::ofLists()`

**Storage**: SQLite, MySQL, MariaDB, PostgreSQL; no schema change

**Testing**: PHPUnit, `tests/Unit/Jobs/CreateDefaultLifeEventTypesTest.php`

**Target Platform**: Linux server, queue worker

**Project Type**: web application, queued job

**Performance Goals**: SC-001 and SC-002; the prototype is measured in R7

**Constraints**: one transaction (FR-005), SQL that runs on every database (SC-004)

**Scale/Scope**: one job and its test

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I. Actions hold the business logic | Pass. The job already owns this work and no user action changes. |
| II. Simplicity | Pass, with a cost: the job reads table by table instead of type by type. Recorded below. |
| III. Tested before merged | Pass. The existing tests stay unchanged and four are added (R6). |
| IV. Laravel conventions | Justified. `insert()` bypasses model events, as `CreateDefaultTemplate` already does. |
| VI. Nothing changes under anybody's feet | Pass. The guards on published versions stay in the models (FR-008), and existing accounts are not touched. |
| X. Everything goes through the API | Pass. No capability is added. |
| XI. The written record is short | Pass. No data model and no contracts: neither the schema nor an interface changes. |

Re-checked after design: no change.

## Design

Order of the writes, all in one transaction:

| Step | Table | Identifiers read back by |
| --- | --- | --- |
| 1 | `life_event_types` | `key` |
| 2 | `structures` | `owner_id` |
| 3 | `structure_versions`, published | `structure_id` |
| 4 | `structure_version_pages` | `structure_version_id` |
| 5 | `value_lists` | `position` (R3) |
| 6 | `value_list_items` | read with their list, for the frozen copy |
| 7 | `sections` | `slug` |
| 8 | `section_versions`, published, with the frozen lists | `section_id` |
| 9 | `fields`, then `structure_version_sections` | not needed |
| 10 | `published_version_id` of `structures`, then of `sections` | not needed |

This makes 24 queries: 2 reads before the transaction, then 10 inserts, 10 reads and 2 updates.

Types whose category is missing are removed before step 1. When none is left, nothing is inserted.

## Project Structure

### Documentation (this feature)

```text
specs/204-bulk-life-event-types/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
└── checklists/requirements.md
```

### Source Code (repository root)

```text
app/Jobs/CreateDefaultLifeEventTypes.php             # grouped writes
tests/Unit/Jobs/CreateDefaultLifeEventTypesTest.php  # four tests added (R6)
```

**Structure Decision**: everything stays in the existing job, one private method per level. No new class.

## Complexity Tracking

| Deviation | Why it is needed | Simpler alternative rejected because |
| --- | --- | --- |
| Rows inserted without the models | One insert per table is what bounds the number of queries (FR-002) | Keeping Eloquent for all but the fields, choices and block placements leaves about 370 queries, and the number grows with each type |
