# Implementation Plan: The setup command waits for the database

**Branch**: `203-setup-database-wait` | **Date**: 2026-12-18 | **Spec**: [spec.md](./spec.md)

## Summary

`monica:setup` asks the default database connection whether it answers before any step whenever the deploy phase runs, retrying 30 times 2 seconds apart, and creates a missing SQLite file. The images' entrypoint drops its own loop and SQLite file creation. Decisions are in [research.md](./research.md).

## Technical Context

**Language/Version**: PHP 8.4, Laravel (latest)

**Primary Dependencies**: Laravel database layer, `Illuminate\Support\Sleep`

**Storage**: whichever database the instance uses (SQLite, MySQL, MariaDB, PostgreSQL); no schema change

**Testing**: PHPUnit, `tests/Unit/Console/Commands/SetupApplicationCommandTest.php`

**Target Platform**: Linux server and the four images under `resources/docker`

**Project Type**: web application, console command

**Performance Goals**: no added time when the database answers at once (SC-002)

**Constraints**: at most 30 attempts, 2 seconds apart (R2)

**Scale/Scope**: one command, one shell script, one docs page

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I. Actions hold the business logic | Pass. A console step that prepares the install, like the command's other private steps; no user action. |
| II. Simplicity | Pass. One private method in the existing command, no new command, option or class. |
| III. Tested before merged | Pass. Three tests (R5) added to the existing test file. |
| IV. Laravel conventions | Pass. The connection's own `getPdo()` and `Sleep`. |
| VI. Nothing changes under anybody's feet | Pass. Every existing invocation keeps working; an answering database sees no difference. |
| VIII. Nothing disappears silently | Pass. A timeout prints the last error and fails. |
| XI. The written record is short | Pass. No data model and no contracts: the command's signature does not change. |

Re-checked after design: no change.

## Project Structure

### Documentation (this feature)

```text
specs/203-setup-database-wait/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
└── checklists/requirements.md
```

### Source Code (repository root)

```text
app/Console/Commands/SetupApplicationCommand.php          # waitForDatabase(), called from handle()
tests/Unit/Console/Commands/SetupApplicationCommandTest.php  # timeout, retry, SQLite file
resources/docker/entrypoint.sh                            # loop and SQLite touch removed
docs/portal/en/14-run-your-own-instance/3-install.md      # touch step removed, wait mentioned
changelog/                                                # one entry, per the changelog skill
```

**Structure Decision**: everything lives in the existing command; `waitForDatabase()` returns whether the database answered and `handle()` returns `FAILURE` when it did not.

## Complexity Tracking

None.
