# Tasks: File and image fields across the API

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [contracts/api.md](contracts/api.md), [quickstart.md](quickstart.md)

**Tests**: required (constitution III, SC-001). Each test is written first and seen failing. Test rules: `.claude/rules/testing.md`.

## Phase 1: Setup

No setup: no dependency, no migration, no configuration.

## Phase 2: Foundational (blocks every story)

- [X] T001 Write tests in tests/Unit/Actions/SetFieldValuesTest.php for `removesAFileSentEmpty` (research R3, R4): left out keeps, sent empty removes and detaches, an upload replaces, the same inside a repetition, a required file sent empty is refused, a required file left out passes, the default keeps `null` meaning "keep"
- [X] T002 Add `removesAFileSentEmpty` to app/Actions/SetFieldValues.php: presence read from `$this->values` and from each repetition's `values`, cleared through `clear()`, `refuseAnEmptyRequiredField` skips a file field left out
- [X] T003 [P] Forward `removesAFileSentEmpty` from app/Actions/UpdateLifeEvent.php to `SetFieldValues`, with one test in tests/Unit/Actions/UpdateLifeEventTest.php
- [X] T004 [P] Forward `removesAFileSentEmpty` from app/Actions/UpdateEntity.php to `SetFieldValues`, with one test in tests/Unit/Actions/UpdateEntityTest.php

**Checkpoint**: `php artisan test --compact tests/Unit/Actions/SetFieldValuesTest.php tests/Unit/Actions/UpdateLifeEventTest.php tests/Unit/Actions/UpdateEntityTest.php` passes.

## Phase 3: User Story 1, a file on a contact section (P1) MVP

**Independent test**: quickstart steps 1, 2 and 5.

- [X] T005 [US1] Write tests in tests/Feature/Controllers/Api/ContactSectionControllerTest.php: multipart image accepted and shown in `file`, `POST` with `_method=PUT` answers as the `PUT`, a file field sent empty is removed, a JSON string on a file field is a 422 on `fields.<id>`, one refusal with file upload off
- [X] T006 [US1] In app/Http/Controllers/Api/ContactSectionController.php use `FieldValueRules::for` and pass `removesAFileSentEmpty: true` (R1, R3)

## Phase 4: User Story 2, files on life events (P2)

**Independent test**: quickstart step 3.

- [X] T007 [US2] Write tests in tests/Feature/Controllers/Api/LifeEventControllerTest.php: create with a file, update by `_method=PUT` without the file keeps it, a required file field left out on update passes, sent empty removes, a multipart body whose only field is a file is read; rewrite `it_refuses_a_value_for_a_file_field` as the JSON-value 422
- [X] T008 [US2] In app/Http/Controllers/Api/LifeEventController.php use `FieldValueRules::for`, prefix file field rules with `sometimes` on update, read `fields` from `input()` or `file()`, pass `removesAFileSentEmpty: true` (R1, R4, R5)
- [X] T009 [P] [US2] Write one test in tests/Feature/Controllers/Api/GroupLifeEventControllerTest.php: a group life event created with a file holds it
- [X] T010 [P] [US2] In app/Http/Controllers/Api/GroupLifeEventController.php use `FieldValueRules::for` and read `fields` from `input()` or `file()` (R1, R5)
- [X] T011 [US2] Add `file` to each entry of `fields` in app/Http/Resources/LifeEventResource.php, shaped as `ContactPagesResource::file()`, `content` pointing at `api.v1.lifeEvents.files.content.show` (R6, contract Reading)
- [X] T012 [US2] Write tests/Feature/Controllers/Api/LifeEventFileContentControllerTest.php: bytes served with type and name, 404 for another life event's file, a hidden sensitive field, missing bytes, the wrong vault, a group's life event served
- [X] T013 [US2] Create app/Http/Controllers/Api/LifeEventFileContentController.php mirroring app/Http/Controllers/Api/ContactFileContentController.php, and its route `lifeEvents.files.content.show` behind `flag:file-upload` in routes/api.php (R7)

## Phase 5: User Story 3, change and download an entity's files (P3)

**Independent test**: quickstart step 4.

- [X] T014 [US3] Write tests in tests/Feature/Controllers/Api/EntityControllerTest.php: update by `_method=PUT` replaces an image, an empty value removes it, `file` in the answer
- [X] T015 [US3] Pass `removesAFileSentEmpty: true` in the update of app/Http/Controllers/Api/EntityController.php
- [X] T016 [US3] Add `file` to each entry of `fields` in app/Http/Resources/EntityResource.php, `content` pointing at `api.v1.entities.files.content.show` (R6)
- [X] T017 [US3] Write tests/Feature/Controllers/Api/EntityFileContentControllerTest.php with the refusals of T012
- [X] T018 [US3] Create app/Http/Controllers/Api/EntityFileContentController.php and its route `entities.files.content.show` behind `flag:file-upload` in routes/api.php (R7)

## Phase 6: Polish

- [X] T019 Delete `withoutFiles()` from app/Helpers/FieldValueRules.php once `grep -rn withoutFiles app tests` finds no caller
- [X] T020 [P] Document sending, keeping, replacing, removing, reading and downloading files, with the `api-docs-writer` skill, in resources/docs/api/06-contacts.php, resources/docs/api/07-entity-types.php, resources/docs/api/22-life-events.php and resources/docs/api/29-group-activities.php
- [X] T021 [P] Write resources/docs/api-changelog/2026-12-07.php in the shape of resources/docs/api-changelog/2026-12-06.php
- [X] T022 [P] Check the descriptions of app/Mcp/Tools/{UpdateContactSection,CreateLifeEvent,UpdateLifeEvent,CreateGroupLifeEvent,CreateEntity,UpdateEntity}.php and app/Mcp/Servers/MonicaServer.php still hold: a file field cannot be written through MCP
- [X] T023 Write the `changelog/` entry with `area: API` following the `changelog` skill, then `php artisan monica:localize` and Sonnet translations
- [X] T024 Run the `definition-of-done` skill: affected tests, `composer test:parallel`, `monica:localize --check`, PHPStan, Pint, `uvx reuse lint`

## Dependencies

- T001 → T002 → T003, T004 → every story.
- US1 (T005, T006), US2 (T007 to T013) and US3 (T014 to T018) are independent of each other after Phase 2.
- Inside a story, a test task precedes its implementation task; T011 precedes T012 for the `content` link.
- T013 and T018 both edit routes/api.php: run them one after the other.
- T019 after T006, T008 and T010. T020 to T023 after the stories; T024 last.

## Parallel example

After Phase 2: T005 to T006, T009 to T010 and T014 to T015 can run side by side, since they touch
different files. In Phase 6, T020, T021 and T022 run together.

## Strategy

MVP is US1: Phase 2 plus T005 and T006 give contact sections files, the most used endpoint. US2 and US3
follow in priority order, then Phase 6 in one pass before the pull request.
