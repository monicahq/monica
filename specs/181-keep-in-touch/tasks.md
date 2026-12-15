# Tasks: Keep in touch

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/)

**Tests**: required by constitution principle III; each test follows `.claude/rules/testing.md` and is written before its class.

## Phase 1: Setup

- [X] T001 Read `.claude/rules/index.md` and every rule and skill it maps for `app/`, `resources/views/`, `app/Mcp/` and `database/` before writing code

## Phase 2: Foundational (blocks every story)

- [X] T002 Migration `create_contact_rhythms_table` with `make:migration`, renamed to the next sequential prefix, for data-model.md `ContactRhythm.contact_id`, `.interval_count`, `.interval_unit`, `.started_on`, `.snoozed_until`, each column commented, in database/migrations/
- [X] T003 [P] Migration `add_keep_in_touch_digest_to_notification_preferences_table` for data-model.md `NotificationPreference.keep_in_touch_digest` in database/migrations/
- [X] T004 [P] Enums `RhythmUnitEnum` (with `choices()`), `KeepInTouchStatusEnum`, `KeepInTouchDigestEnum` in app/Enums/; cases `ContactRhythm*` in app/Enums/UserActionEnum.php with `description()`
- [X] T005 Model `ContactRhythm` with casts and docblock, `Contact::rhythm()` in app/Models/Contact.php, factory with `snoozedUntil()` and `everyDays()` in database/factories/ContactRhythmFactory.php
- [X] T006 Cast `keep_in_touch_digest` and add it to the fillable list in app/Models/NotificationPreference.php
- [X] T007 Test then write `KeepInTouchSchedule` (research R2, data-model “Computed”) in tests/Unit/Helpers/KeepInTouchScheduleTest.php and app/Helpers/KeepInTouchSchedule.php
- [X] T008 Test then write `KeepInTouchList` (research R3) in tests/Unit/Helpers/KeepInTouchListTest.php and app/Helpers/KeepInTouchList.php
- [X] T009 Test then add the `keepInTouch` ability (research R4) in tests/Unit/Policies/ContactPolicyTest.php and app/Policies/ContactPolicy.php

## Phase 3: User Story 1, choose a rhythm (P1) 🎯 MVP

**Independent test**: spec story 1 on a contact page.

- [X] T010 [P] [US1] Test then write `CreateContactRhythm` (sets `ContactRhythm.started_on` to the user’s today) in tests/Unit/Actions/ and app/Actions/CreateContactRhythm.php
- [X] T011 [P] [US1] Test then write `UpdateContactRhythm` (keeps `started_on` and `snoozed_until`) in tests/Unit/Actions/ and app/Actions/UpdateContactRhythm.php
- [X] T012 [P] [US1] Test then write `DestroyContactRhythm` in tests/Unit/Actions/ and app/Actions/DestroyContactRhythm.php
- [X] T013 [US1] Web `ContactRhythmController` create, update, destroy with the `return` redirect, routes before `contacts.show` (contracts/web.md), test in tests/Feature/Controllers/App/Vaults/ContactRhythmControllerTest.php
- [X] T014 [US1] Rhythm presentation (button label, strip words, dialog choices and previews per rhythm) in app/ViewModels/Vaults/ContactViewModel.php, `contact-keep-in-touch` in `drawsTargetsAlone()`, tested in tests/Unit/ViewModels/Vaults/ContactViewModelTest.php
- [X] T015 [US1] Header button in resources/views/app/vaults/contacts/show.blade.php and _facts.blade.php, refused with its reason on the user’s own contact
- [X] T016 [US1] Dialog per design/Flow2.dc.html with `x-modal.form` in resources/views/app/vaults/contacts/_rhythm-button.blade.php, help bubble pointing at the help centre page
- [X] T017 [US1] Strip per design/Flow3.dc.html and Flow4.dc.html, collapse in `localStorage`, in resources/views/app/vaults/contacts/_keep-in-touch.blade.php, mapped in panels.blade.php
- [X] T018 [US1] View test for the dialog, button and strip contract (contracts/web.md) in tests/Feature/Views/

## Phase 4: User Story 3, snooze (P1)

**Independent test**: spec story 3.

- [X] T019 [P] [US3] Test then write `SnoozeContactRhythm` (writes `ContactRhythm.snoozed_until` only) in tests/Unit/Actions/ and app/Actions/SnoozeContactRhythm.php
- [X] T020 [P] [US3] Test then write `CancelContactRhythmSnooze` in tests/Unit/Actions/ and app/Actions/CancelContactRhythmSnooze.php
- [X] T021 [US3] Web `ContactRhythmSnoozeController` update and destroy, routes, test in tests/Feature/Controllers/App/Vaults/ContactRhythmSnoozeControllerTest.php
- [X] T022 [US3] Snooze menu with dated choices and Pick a date (design/Snooze2.dc.html), snoozed state and Undo `x-notice` (design/Snooze3.dc.html) in resources/views/app/vaults/contacts/_keep-in-touch.blade.php, view test extended

## Phase 5: User Story 2, the Keep in touch page (P1)

**Independent test**: spec story 2.

- [X] T023 [US2] `VaultKeepInTouchViewModel` and `KeepInTouchRow` (views, counters, empty states, relative times per research R10) with tests in app/ViewModels/Vaults/ and tests/Unit/ViewModels/Vaults/
- [X] T024 [US2] `VaultKeepInTouchController` index, upcoming, all with routes and test in app/Http/Controllers/App/Vaults/ and tests/Feature/Controllers/App/Vaults/
- [X] T025 [US2] Views index, _tabs, _row with quick actions and Turn off behind `x-modal.warning` in resources/views/app/vaults/keep-in-touch/, view test
- [X] T026 [US2] Sidebar entry under People in resources/views/components/vault/sidebar.blade.php

## Phase 6: User Story 4, follows Last in touch (P1)

**Independent test**: spec story 4.

- [X] T027 [US4] Test that recording, deleting, presence changes and the daily job each move the suggestion, with no change to life event code, in tests/Unit/Helpers/KeepInTouchListTest.php

## Phase 7: User Story 5, dashboard tab (P2)

- [X] T028 [US5] `VaultDashboardKeepInTouch` and the conditional tab in `tabs()` with tests in app/ViewModels/Vaults/ and tests/Unit/ViewModels/Vaults/VaultDashboardViewModelTest.php
- [X] T029 [US5] Tab panel in resources/views/app/vaults/show.blade.php and _keep-in-touch.blade.php

## Phase 8: User Story 6, email digest (P2)

- [X] T030 [US6] Extend `UpdateNotificationPreference` for data-model.md `NotificationPreference.keep_in_touch_digest`, logged, with test in tests/Unit/Actions/UpdateNotificationPreferenceTest.php
- [X] T031 [US6] `KeepInTouchDigest` notification, `EmailType::KeepInTouchDigest`, test in app/Notifications/ and tests/Unit/Notifications/
- [X] T032 [US6] Test then write `SendKeepInTouchDigest` (research R6) in tests/Unit/Actions/ and app/Actions/SendKeepInTouchDigest.php
- [X] T033 [US6] Test then write `SendKeepInTouchDigests`, scheduled hourly on `low` in routes/console.php, in app/Jobs/ and tests/Unit/Jobs/
- [X] T034 [US6] Settings › Last in touch per design/Settings.dc.html: `LastInTouchController`, `LastInTouchViewModel`, view with preview, settings sidebar and `SettingsViewModel` rows, tests

## Phase 9: User Story 7, API and MCP (P2)

- [X] T035 [US7] `ContactRhythmResource` and API `ContactRhythmController`, `ContactRhythmSnoozeController`, `VaultKeepInTouchController` per contracts/api.md, tests in tests/Feature/Controllers/Api/
- [X] T036 [US7] `keep_in_touch_digest` in app/Http/Controllers/Api/NotificationPreferenceController.php and its test
- [X] T037 [US7] API reference in resources/docs/api/ (new Keep in touch page, preferences page updated) via the api-docs-writer skill
- [X] T038 [US7] Nine MCP tools in app/Mcp/Tools/, registered and described in app/Mcp/Servers/MonicaServer.php, family in app/ViewModels/Docs/McpDocsViewModel.php

## Phase 10: User Story 8, help centre (P3)

- [X] T039 [US8] docs/portal/en/4-relationships-and-life-events/6-keep-in-touch.md via the writer skill; mention in 4-record-a-life-event.md and 5-the-timeline.md

## Phase 11: Polish

- [X] T040 Strings in lang/*.json through `monica:localize` with the translations skill (Sonnet subagents), counted phrases checked
- [X] T041 [P] Changelog entry (changelog skill) and docs/FEATURES.md (feature-documentator skill)
- [ ] T042 Side by side check with design/ and quickstart.md by hand, dark mode, 375 px, keyboard and VoiceOver
- [X] T043 Whole suite in tests/, Pint, PHPStan, then the `definition-of-done` skill

## Dependencies

Phase 2 blocks everything. US1 before US3 (the strip) and US2 (quick actions reuse its routes). US4 needs only Phase 2. US5 and US6 need Phase 2. US7 needs the actions of US1 and US3. US8 and Polish last.

**Parallel**: T003 and T004 with T002; T010 to T012; T019 and T020; once Phase 2 is done, US4, US5 and US6 can run beside US1.

**MVP**: Phases 1 to 4 (rhythm and snooze on the contact page), then the page, then the rest.
