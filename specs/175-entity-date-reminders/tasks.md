# Tasks: Reminders on the dates of an entity

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [contracts/api.md](contracts/api.md)

**Tests**: required by principle III. Each story writes its tests in the layer that owns the rule.

## Phase 1: Setup

- [X] T001 Cut branch `2026-12-03-entity-date-reminders` from an up to date `main`

## Phase 2: Foundational

- [X] T002 Add `reminders()` morph many with its docblock, copied from `Contact`, in app/Models/Entity.php
- [X] T003 Rename `ContactReminderBlock` to `FieldReminderBlock`, record typed `Contact|Entity|null`, placeholder falls back to the field label when there is no record (R1), in app/ViewModels/Vaults/FieldReminderBlock.php
- [X] T004 Follow the rename in app/ViewModels/Vaults/ContactViewModel.php, app/Helpers/CountedPhraseWordings.php, resources/views/components/field-reminder.blade.php
- [X] T005 Rename and extend the test (entity record, no record) in tests/Unit/ViewModels/Vaults/FieldReminderBlockTest.php
- [X] T006 `CreateEntity` and `UpdateEntity` take `reminders` and `keptReminderFieldIds` and pass them to `SetFieldValues`, in app/Actions/CreateEntity.php and app/Actions/UpdateEntity.php
- [X] T007 [P] Test a reminder created on creation in tests/Unit/Actions/CreateEntityTest.php
- [X] T008 [P] Test created, changed, removed, and kept when listed in `keptReminderFieldIds`, in tests/Unit/Actions/UpdateEntityTest.php

## Phase 3: User Story 1, set a reminder on the form (P1) MVP

**Independent test**: tick the control on an entity date, save, the reminder exists and the form shows it.

- [X] T009 [US1] Give each top level date field a `reminder` block from `$entity->reminders()` keyed by `field_id`, null otherwise, in app/ViewModels/Vaults/EntityFormViewModel.php
- [X] T010 [US1] Test reminder state for a date with a rule, without, on a new record, and null for a non date, in tests/Unit/ViewModels/Vaults/EntityFormViewModelTest.php
- [X] T011 [US1] Pass `:reminder="$field['reminder']"` in resources/views/app/vaults/entities/form.blade.php
- [X] T012 [US1] Validate `reminders` with the rules of `SaveFieldValuesRequest`, split `repeat` in one private method used by `create` and `update` (R2), pass to the actions, catch `ReminderNeedsADate` and `ReminderIsNotValid` like the other refusals, in app/Http/Controllers/App/Vaults/EntityController.php
- [X] T013 [US1] Test the form saves a reminder, refuses one on an empty date, and removes it when unticked, in tests/Feature/Controllers/App/Vaults/EntityControllerTest.php

## Phase 4: User Story 2, see and receive it (P1)

**Independent test**: a due entity reminder is delivered naming the entity and listed with its name and link.

- [X] T014 [P] [US2] `record()` returns `Contact|Entity|Group|null`, `recordUrl()` links an entity to `entities.show` (R5), in app/ViewModels/Vaults/ReminderRow.php
- [X] T015 [P] [US2] Test name and link of an entity row in tests/Unit/ViewModels/Vaults/ReminderRowTest.php
- [X] T016 [P] [US2] Test the payload names an entity in tests/Unit/Actions/NotifyReminderOccurrenceTest.php
- [X] T017 [US2] Check the vault reminders empty state and copy for "contact" wording that excludes entities, in app/ViewModels/Vaults/VaultRemindersViewModel.php (kept: the sentence stays true)

## Phase 5: User Story 3, the page marks the date (P2)

**Independent test**: an entity date with a reminder shows the mark on the entity page.

- [X] T018 [US3] Add `reminderMark` per field from `FieldReminderBlock::mark()` in app/ViewModels/Vaults/EntityViewModel.php
- [X] T019 [US3] Pass `:reminder="$field['reminderMark']"` to `x-field-value` in resources/views/app/vaults/entities/show.blade.php
- [X] T020 [US3] Test the mark is present with an active rule and absent without, in tests/Unit/ViewModels/Vaults/EntityViewModelTest.php

## Phase 6: User Story 4, API and MCP (P2)

**Independent test**: update an entity's name through the API, its reminder is kept; list the vault reminders with `about=entity`.

- [X] T021 [US4] Accept `reminders` on `store` and `update` as Api/ContactSectionController does, with `keptReminderFieldIds` on update (R3, contracts/api.md), in app/Http/Controllers/Api/EntityController.php
- [X] T022 [US4] Test accepted, refused for a non date key, removed with null, kept when absent, in tests/Feature/Controllers/Api/EntityControllerTest.php
- [X] T023 [P] [US4] Add `about=entity` and the entity morph class to the default, in app/Http/Controllers/Api/VaultReminderController.php
- [X] T024 [P] [US4] Add the `entity` attribute, `links.self` null for it (R4), in app/Http/Resources/ReminderResource.php
- [X] T025 [US4] Test `about=entity` and the `entity` attribute in tests/Feature/Controllers/Api/VaultReminderControllerTest.php
- [X] T026 [P] [US4] Add `reminders` to the schema, wording from UpdateContactSection, in app/Mcp/Tools/CreateEntity.php and app/Mcp/Tools/UpdateEntity.php

## Phase 7: Polish

- [X] T027 [P] Document `reminders`, `about=entity` and the `entity` attribute in resources/docs/api/07-entity-types.php and resources/docs/api/20-reminders.php, and append to resources/docs/api-changelog/2026-12-03.php
- [X] T028 [P] Say a reminder can be set on a profile's date in docs/portal/en/5-reminders-and-notifications/2-set-a-reminder.md and docs/portal/en/3-people/6-profiles.md
- [X] T029 [P] Write the What's new entry in changelog/ following the changelog skill
- [X] T030 Run `php artisan monica:localize` and translate what it reports, through the translations skill
- [X] T031 Run the definition-of-done skill: full suite, Pint, PHPStan, then [quickstart.md](quickstart.md) by hand

## Dependencies

- T002 to T008 block every story. T003 blocks T004, T005, T009, T018.
- US1 and US2 are independent once Phase 2 is done; US3 needs T003; US4 needs T006.
- Phase 7 comes last.

## Parallel examples

- Phase 2: T007 with T008.
- US2: T014, T015, T016 together.
- US4: T023, T024, T026 together, then T025.

## Strategy

MVP is Phase 2 plus US1 and US2: a reminder set on the form that arrives and is listed with its name. US3 and US4 follow in the same pull request.
