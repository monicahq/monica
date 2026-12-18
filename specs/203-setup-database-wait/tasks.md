# Tasks: The setup command waits for the database

**Input**: [spec.md](./spec.md), [plan.md](./plan.md), [research.md](./research.md), [quickstart.md](./quickstart.md)

**Tests**: required by constitution principle III; written first and seen failing.

No setup or foundational phase: the feature changes an existing command.

## Phase 1: User Story 1 - The command starts before its database is ready (Priority: P1) 🎯 MVP

**Goal**: `monica:setup` waits for the database whenever the deploy phase runs, and creates a missing SQLite file.

**Independent Test**: quickstart.md steps 1 to 5.

### Tests

- [X] T001 [US1] Add a test that a refused database makes `monica:setup --deploy --force` fail after 30 attempts without running a step, with `Sleep::fake()` and `Sleep::assertSleptTimes(29)` (research R5) in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T002 [US1] Add a test that the command succeeds and migrates when the database answers after the first sleep, through `Sleep::whenFakingSleep()` (research R5) in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T003 [US1] Add a test that a missing SQLite file is created and named in the output (FR-005, research R5) in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T004 [US1] Add a test that `--build` alone against a refused database neither waits nor fails (FR-004) in tests/Unit/Console/Commands/SetupApplicationCommandTest.php

### Implementation

- [X] T005 [US1] Add `waitForDatabase()` (research R1 to R3) and call it from `handle()` after the confirmation when `runs('deploy')` (research R4) in app/Console/Commands/SetupApplicationCommand.php
- [X] T006 [P] [US1] Remove the `db:show` wait loop and the SQLite `touch` block (FR-006) from resources/docker/entrypoint.sh
- [X] T007 [P] [US1] Remove the `touch database/database.sqlite` step and say the command waits up to a minute for the database (FR-007) in docs/portal/en/14-run-your-own-instance/3-install.md

**Checkpoint**: T001 to T004 pass, and every existing test of the command still passes.

## Phase 2: Polish

- [X] T008 [P] Write the What’s new entry with the changelog skill in changelog/ (written, then removed at the maintainer’s request)
- [X] T009 Run the definition-of-done skill (tests, PHPStan, Pint, licences) over the change
- [X] T010 Run quickstart.md steps 2 to 5 against the compose database (steps 3 to 5 run; step 2 not run, no compose database here)
- [X] T011 Record the feature in docs/FEATURES.md with the feature-documentator skill

## Dependencies

- T001 to T004 come before T005 and fail until it lands.
- T006 and T007 depend on nothing in this list and touch their own files.
- T008 to T011 come after Phase 1; T011 is last.

## Parallel example

```bash
Task: "Remove the db:show wait loop and the SQLite touch block from resources/docker/entrypoint.sh"
Task: "Remove the touch step from docs/portal/en/14-run-your-own-instance/3-install.md"
```

## Implementation strategy

One story, so the MVP is the whole feature: tests, the command change, then the entrypoint and docs, then polish.
