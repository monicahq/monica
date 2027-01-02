# Tasks: Create the default life event types with fewer queries

**Input**: [spec.md](./spec.md), [plan.md](./plan.md), [research.md](./research.md), [quickstart.md](./quickstart.md)

**Tests**: required by constitution principle III and listed in research R6. T001 to T003 describe what the job does today, so they pass before the change and must still pass after it. T004 fails until T008.

No setup or foundational phase: the feature changes an existing job.

## Phase 1: User Story 1 - A new account is prepared with less work (Priority: P1) 🎯 MVP

**Goal**: the job writes the same 40 types with at most 30 queries.

**Independent Test**: quickstart.md steps 1 to 3.

### Tests

- [X] T001 [US1] Add a test that each field offering choices points at a list of its own, holding the choices of `LifeEventTypeEnum::blocks()` in order (FR-001), in tests/Unit/Jobs/CreateDefaultLifeEventTypesTest.php
- [X] T002 [US1] Add a test that the published version of a block holds the frozen copy of the lists its fields read, with their choices (FR-004), in tests/Unit/Jobs/CreateDefaultLifeEventTypesTest.php
- [X] T003 [US1] Add a test that with one category missing its types are left out and all the others are created (spec, Edge Cases) in tests/Unit/Jobs/CreateDefaultLifeEventTypesTest.php
- [X] T004 [US1] Add a test that the job takes at most 30 queries (SC-001), and see it fail, in tests/Unit/Jobs/CreateDefaultLifeEventTypesTest.php

### Implementation

- [X] T005 [US1] Keep only the types whose category exists, then insert the types, structures, published versions and pages (plan steps 1 to 4, research R2) in app/Jobs/CreateDefaultLifeEventTypes.php
- [X] T006 [US1] Insert the lists of choices and their items, and read back only the lists the job supplied (plan steps 5 and 6, research R3) in app/Jobs/CreateDefaultLifeEventTypes.php
- [X] T007 [US1] Insert the sections, their published versions with the frozen lists from `ValueListSnapshot::ofLists()`, the fields and the placements (plan steps 7 to 9) in app/Jobs/CreateDefaultLifeEventTypes.php
- [X] T008 [US1] Link structures and sections to their published version with two updates (plan step 10, research R4), delete the methods nothing calls any more and update the class docblock in app/Jobs/CreateDefaultLifeEventTypes.php

**Checkpoint**: T001 to T004 pass, and every test that existed before passes unchanged.

## Phase 2: Polish

- [X] T009 Compare the rows and the time of the job on `main` and on this branch (SC-002, SC-003, quickstart steps 3 and 4) on SQLite, MariaDB and PostgreSQL, with a script kept out of the repository, for app/Jobs/CreateDefaultLifeEventTypes.php (rows and time compared on the three databases; the forms of quickstart step 4 not opened by hand)
- [X] T010 Run quickstart step 2, then the definition-of-done skill, over app/Jobs/CreateDefaultLifeEventTypes.php and its test (no What's new entry: nobody using Monica sees a difference) (whole suite left to CI at the maintainer’s request)
- [X] T011 Record the improvement in docs/FEATURES.md with the feature-documentator skill

## Dependencies

- T001 to T004 come before T005.
- T005 to T008 edit the same file in order. The job is complete only after T008.
- T009 to T011 come after Phase 1. T011 is last. (rows and time compared on the three databases; the forms of quickstart step 4 not opened by hand)

## Parallel execution

None: the tests share one file and the implementation another.

## Implementation strategy

One story, so the MVP is the whole feature: describe today's result in tests, regroup the writes, then compare both versions.
