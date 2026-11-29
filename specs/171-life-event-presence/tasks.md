# Tasks: Say whether you were there

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/api.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III; each test task comes before the code it proves.

## Phase 1: Setup

- [X] T001 Create the migration adding `LifeEvent.user_was_there` per data-model.md with `php artisan make:migration --no-interaction`, `up()` only, in database/migrations/
- [X] T002 Add `LifeEvent.user_was_there` (data-model.md) to `#[Fillable]`, the `boolean` cast and the model docblock in app/Models/LifeEvent.php, and default it to `true` in database/factories/LifeEventFactory.php

## Phase 2: Foundational

- [X] T003 Add `bool $userWasThere = true` to app/Actions/CreateLifeEvent.php and write it on creation (research R3)
- [X] T004 Add a required `bool $userWasThere` to app/Actions/UpdateLifeEvent.php, write it in its `update()`, and pass `$lifeEvent->user_was_there` from every caller that does not yet send it (research R3)

**Checkpoint**: the column exists and both actions carry it; nothing reads it yet.

## Phase 3: User Story 1 - Record something you only heard about (P1) MVP

**Independent Test**: action and job tests below, then quickstart steps 1 to 3.

- [X] T005 [P] [US1] Test in tests/Unit/Actions/CreateLifeEventTest.php: switch off leaves `last_interaction_at` null, on sets it, on with a type that does not count leaves it, omitted means attended
- [X] T006 [P] [US1] Test in tests/Unit/Actions/DestroyLifeEventTest.php that the recount after a deletion skips a remaining event with presence off
- [X] T007 [P] [US1] Test in tests/Unit/Jobs/RecordLastInTouchOfTheDayTest.php that today's event with presence off is not counted
- [X] T008 [US1] Apply the rule of data-model.md in `countOn()` of app/Actions/CreateLifeEvent.php
- [X] T009 [US1] Apply the rule in app/Actions/RecountsLifeEvents.php
- [X] T010 [US1] Apply the rule in app/Jobs/RecordLastInTouchOfTheDay.php
- [X] T011 [US1] Test in tests/Feature/Controllers/App/Vaults/ContactLifeEventControllerTest.php that creation stores the switch, absent meaning false
- [X] T012 [US1] Add `user_was_there` as `['nullable', 'boolean']` to app/Http/Requests/SaveLifeEventRequest.php and pass `$request->boolean('user_was_there')` to `CreateLifeEvent` in app/Http/Controllers/App/Vaults/ContactLifeEventController.php and VaultLifeEventController.php
- [X] T013 [P] [US1] Test in tests/Feature/Views/Components/SwitchTest.php (new): `role="switch"`, its `id` and `name`, checked and unchecked
- [X] T014 [US1] Add the `size` and `tone` props to resources/views/components/switch.blade.php, each property only in its `match` branches (research R6)
- [X] T015 [US1] Add the **I was there** row to the details step of resources/views/app/vaults/contacts/_life-event-panel.blade.php: left label, small success switch starting off, the two sentences from the projection copy, the row tint bound to the state (research R5 to R7)
- [X] T016 [US1] Add `userWasThere` (off in creation, stored in editing, `old()` after a refusal) and the `tookPart` and `toldAbout` copy to `projection()` in app/ViewModels/Vaults/LifeEventFormBlock.php, and read them in resources/js/life-event-panel.js
- [X] T017 [US1] Test in tests/Unit/ViewModels/Vaults/LifeEventFormBlockTest.php the starting value in creation, in editing and after a refusal

**Checkpoint**: the reporter's case works end to end.

## Phase 4: User Story 2 - Correct whether you were there (P1)

**Independent Test**: quickstart step 4.

- [X] T018 [P] [US2] Test in tests/Unit/Actions/UpdateLifeEventTest.php: turning off recounts to the previous event or null, turning on recounts with it
- [X] T019 [US2] Test in tests/Feature/Controllers/App/Vaults/ContactLifeEventControllerTest.php that an update stores the switch, absent meaning false
- [X] T020 [US2] Pass `$request->boolean('user_was_there')` to `UpdateLifeEvent` in app/Http/Controllers/App/Vaults/ContactLifeEventController.php

## Phase 5: User Story 3 - The form looks like design 3a (P1)

**Independent Test**: quickstart steps 7 and 8, the view test and the whole suite.

- [X] T021 [US3] Add `faintTint()` to app/Enums/VaultColourEnum.php: the type colour at 6% per case, `bg-card` for none (research R5)
- [X] T022 [US3] Dropped with research R8: `x-field-input` keeps its labels, so tests/Feature/Views/Components/FieldInputTest.php needs no new case
- [X] T023 [US3] Hide the inner labels of custom fields visually in resources/views/app/vaults/contacts/_life-event-fields.blade.php, keeping `x-field-input` unchanged (research R8)
- [X] T024 [US3] Redraw the details step header, the **When** row, the **Who was there** row and the footer in resources/views/app/vaults/contacts/_life-event-panel.blade.php as block 3a of design/meal-entry-options.dc.html (research R5)
- [X] T025 [US3] Redraw the fixed details as 3a rows with hints, ghost remove buttons and the **Add a detail** chips in resources/views/app/vaults/contacts/_life-event-panel.blade.php
- [X] T026 [US3] Replace the Duration detail with a number, a minutes or hours radio group and a hidden `duration_in_minutes` (research R8) in the same file and resources/js/life-event-panel.js
- [X] T027 [US3] Redraw custom fields as 3a rows in resources/views/app/vaults/contacts/_life-event-fields.blade.php, `radio` fields as pills in a named `role="radiogroup"` (research R8)
- [X] T028 [US3] Add the 900ms flash of a newly opened row, skipped under reduced motion, in resources/js/life-event-panel.js
- [X] T029 [US3] Write the view test of contracts/form.md in tests/Feature/Views/Vaults/LifeEventPanelTest.php (new)
- [X] T030 [US3] Run the whole suite and rewrite any assertion under tests/Feature that described the old markup (components rule)

## Phase 6: User Story 4 - On the dashboard, the people are added in their row (P2)

**Independent Test**: quickstart step 5.

- [X] T031 [P] [US4] Test in tests/Unit/ViewModels/Vaults/LifeEventFormBlockTest.php: dashboard projection starts on `pick` with no subject and carries `me`; a refused `contact_id` is kept
- [X] T032 [US4] Make the contact optional in app/ViewModels/Vaults/LifeEventFormBlock.php and stop requiring the `is_me` contact in app/ViewModels/Vaults/VaultDashboardViewModel.php (research R4)
- [X] T033 [US4] Drop the `who` step, choose the subject in the row and add **Add yourself** in resources/js/life-event-panel.js (research R4)

## Phase 7: User Story 5 - The API and an assistant can say it (P2)

**Independent Test**: the API tests below and the quickstart curl.

- [X] T034 [US5] Test in tests/Feature/Controllers/Api/LifeEventControllerTest.php the cases of contracts/api.md: absent on create is true, false stored, absent on update kept, non boolean is 422, read returns it
- [X] T035 [US5] Add the field to `rules()`, `create()` and `update()` of app/Http/Controllers/Api/LifeEventController.php, and the attribute after `location` in app/Http/Resources/LifeEventResource.php
- [X] T036 [P] [US5] Add `user_was_there` to the schemas of app/Mcp/Tools/CreateLifeEvent.php and app/Mcp/Tools/UpdateLifeEvent.php with the descriptions of contracts/api.md

## Phase 8: User Story 6 - The documentation explains it (P3)

- [X] T037 [P] [US6] Update docs/portal/en/4-relationships-and-life-events/4-record-a-life-event.md: **When**, the new step **Say whether you were there**, **Add a detail**, the dashboard's first step
- [X] T038 [P] [US6] Rewrite the **Last in touch** section of docs/portal/en/9-templates-and-customisation/8-life-event-types.md with the rule and Pam's example
- [X] T039 [US6] Take the screenshot `1-contacts.lifeEvents.edit.webp` again with the `take-screenshot` skill (skipped on 2026-11-29 at the user's request)

## Phase 9: Polish

- [X] T040 Translate every new string with the `translations` skill, telling the subagents about research R7, then `php artisan monica:localize --check`
- [X] T041 [P] Update the API reference with the `api-docs-writer` skill
- [X] T042 [P] Write the changelog entry with the `changelog` skill and the line in docs/FEATURES.md
- [X] T043 Compare the details step with block 3a of specs/171-life-event-presence/design/meal-entry-options.dc.html, light and dark, 1280px and 375px (quickstart step 7) (skipped on 2026-11-29 at the user's request)
- [X] T044 Run the `accessibility-reviewer` and `rules-reviewer` agents on the changes under app/, resources/ and tests/, and fix what they confirm
- [X] T045 Run the `definition-of-done` skill (.claude/skills/definition-of-done/SKILL.md)

## Dependencies

Phase 1 → Phase 2 → US1. US2 needs T004 and T015. US3 needs T015. US4 and US5 need only Phase 2 and can run beside US1. US6 needs US1, US3 and US4. Polish comes last.

**In parallel**: T005, T006, T007 and T013; T018 beside US3; T031 to T033 beside T034 to T036; T037 beside T038.

## Strategy

MVP is Phases 1 to 3: the rule, the switch and the reporter's case. Then US2 for corrections, US3 for the full design, US4 and US5, the documentation, and the polish.
