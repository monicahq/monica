---

description: "Task list for recording the application version and seeding only when it changes"
---

# Tasks: Record the application version and seed only when it changes

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [quickstart.md](quickstart.md)

**Tests**: required by principle III. Each test is written before the code it proves, in tests/Unit/Console/Commands/SetupApplicationCommandTest.php.

## Phase 1: Setup

- [X] T001 Work on the session branch, cut from `main` at 041576aba (renamed with the pull request, per CLAUDE.md)

## Phase 2: Foundational

- [X] T002 [P] Create the `seeded_versions` table with `version` (data-model.md `seeded_versions.version`), `timestamps()` and a comment on every column, `up()` only, in database/migrations/2026_12_18_000000_create_seeded_versions_table.php
- [X] T003 [P] Add the `commit` key (research R1) under `version` in config/monica.php
- [X] T004 In `setUp()`, insert a `seeded_versions` row holding the running identifier so the existing tests keep not seeding (research R5) in tests/Unit/Console/Commands/SetupApplicationCommandTest.php

## Phase 3: User Story 1, a first install fills its reference data (P1)

- [X] T005 [US1] Test that `--deploy` in production with no row prints `Filling the reference data`, creates every marketplace category and inserts one row equal to the running identifier, in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T006 [US1] Add `seedReferenceData()`, called after `migrate()` in the deploy phase: compute the identifier (research R2), compare with the newest row, run `db:seed --force` through `artisan()`, then insert the row (research R4, data-model.md state table) in app/Console/Commands/SetupApplicationCommand.php

## Phase 4: User Story 2, restarting the same release does not seed again (P1)

- [X] T007 [US2] Test that `--deploy` with a row equal to the running identifier prints `The reference data is already up to date for this version`, creates no category and adds no row, in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T008 [US2] Test that `--build` leaves `seeded_versions` empty and prints no seed line, in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T009 [US2] Print the skip line and return early when the identifiers match (plan Console output) in app/Console/Commands/SetupApplicationCommand.php

## Phase 5: User Story 3, an update fills the new reference data (P2)

- [X] T010 [US3] Test that a row holding another identifier leads to a seed and a second row holding the running identifier, in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T011 [US3] Test that with `monica.commit` empty and `monica.version` set to `0.0.0` the command seeds and inserts nothing, in tests/Unit/Console/Commands/SetupApplicationCommandTest.php
- [X] T012 [US3] Make T010 and T011 pass, keeping the insert after the seed so a seeder exception leaves the old row newest (FR-005), in app/Console/Commands/SetupApplicationCommand.php

## Phase 6: Polish

- [X] T013 [P] Delete the `php artisan db:seed --force -vvv` line (research R6) in resources/docker/entrypoint.sh
- [X] T014 [P] Say that setup creates the example account on its first run and drop the separate `db:seed` step in docs/DEVELOPER_SETUP.md
- [X] T015 [P] Say that the first command also fills the reference data, with the writer skill, in docs/portal/en/14-run-your-own-instance/3-install.md, and follow the skill for the translated copies
- [X] T017 Check that the Docker image build keeps config/.commit, which research R1 relies on: `COPY . .` in resources/docker/*/Dockerfile keeps it, and .dockerignore leaves out only /.git
- [X] T018 Run `php artisan test --filter=SetupApplicationCommandTest`, quickstart by hand, then the `definition-of-done` checklist

## Dependencies

- T001 blocks everything. T002 and T003 block every story; T004 needs T002.
- US1 then US2 then US3: T006, T009 and T012 edit the same method in order.
- Polish T013 to T015 are independent of the stories and of each other; T018 runs last.

## Parallel execution

- T002 with T003.
- T013, T014 and T015 together, at any time after T001.

## Implementation strategy

US1 and US2 together are the MVP: they remove the separate seed and the seed on every restart. US3 adds the update and unknown version cases on the same method.
