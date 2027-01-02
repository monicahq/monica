# Implementation Plan: Record the application version and seed only when it changes

**Branch**: `203-record-application-version` | **Date**: 2026-12-18 | **Spec**: [spec.md](./spec.md)

## Summary

`monica:setup` gains a seed step in its database phase. It reads the commit the build carries (falling back to the release), compares it with the newest row of a new `seeded_versions` table, runs `db:seed` when they differ, and appends a row once the seed succeeds. The container start script stops seeding on its own. Decisions are in [research.md](research.md), the table and its states in [data-model.md](data-model.md).

## Technical Context

**Language/Version**: PHP 8.4, Laravel (latest)

**Primary Dependencies**: none new

**Storage**: one new table, SQLite, MySQL and PostgreSQL alike

**Testing**: PHPUnit, `tests/Unit/Console/Commands/SetupApplicationCommandTest.php`

**Target Platform**: self hosted and hosted servers, the Docker image, a developer checkout

**Project Type**: web application, console command

**Performance Goals**: one extra query on a setup that skips seeding

**Constraints**: `--build` must not touch the database (it can run before the database exists)

**Scale/Scope**: one command, one migration, one config key, one script line, two documents

## Constitution Check

| Principle | Result |
| --- | --- |
| II. Simple code | Pass: the logic stays in the command, as the other setup steps do; no model, no action (no user action, no business rule) |
| III. Tested | Pass: the command test covers every row of the state table |
| IV. Laravel conventions | Pass: migration with `up()` only, every column commented; `env()` only in `config/monica.php` |
| V. Localized UX | Pass: console output only, no user facing screen |
| VI to X | Not touched: no record, no screen, nothing the API exposes |
| XI. Written record short | Pass: within the caps; contracts omitted (no external interface) |

Re-checked after design: no change.

## Project Structure

### Documentation (this feature)

```text
specs/203-record-application-version/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
└── tasks.md            # /speckit-tasks
```

### Source Code (repository root)

```text
config/monica.php                                   # + 'commit' key
database/migrations/2026_12_18_000000_create_seeded_versions_table.php
app/Console/Commands/SetupApplicationCommand.php    # + seedReferenceData() after migrate()
resources/docker/entrypoint.sh                      # - db:seed line
docs/DEVELOPER_SETUP.md                             # setup creates the example account
docs/portal/en/14-run-your-own-instance/3-install.md  # the first command fills the reference data
tests/Unit/Console/Commands/SetupApplicationCommandTest.php
```

**Structure Decision**: existing layout; the only new file outside tests and docs is the migration.

## Console output

| Case | Line printed by `components->info()` |
| --- | --- |
| Seeding | `Filling the reference data` |
| Skipped | `The reference data is already up to date for this version` |

Console copy is not translated, like every other line of the command.

## Complexity Tracking

None.
