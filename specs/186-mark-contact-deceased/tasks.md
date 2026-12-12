# Tasks: Mark a contact as deceased

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/)

**Tests**: required by constitution principle III; each test follows `.claude/rules/testing.md` and is written before its class.

## Phase 1: Setup

- [X] T001 Read `.claude/rules/index.md` and every rule and skill it maps for `app/`, `resources/views/`, `app/Mcp/` and `database/` before writing code

## Phase 2: Foundational (blocks every story)

- [X] T002 Migration `add_deceased_to_contacts_table` with `make:migration`, renamed to the next sequential prefix, for data-model.md `contacts.is_deceased`, `.deceased_on`, `.deceased_date_precision`, `.deceased_year_is_unknown`, `.remembrance_reminder_id` and the `(vault_id, is_deceased)` index, each column commented, in database/migrations/
- [X] T003 [P] Case `ContactDeceased` in app/Enums/ReminderInactiveReasonEnum.php and the reversible case in app/Enums/ReminderOccurrenceCancelledReasonEnum.php (`isReversible()`, `forInactiveReason()`); wording in app/ViewModels/Vaults/ReminderViewModel.php `problem()` and app/ViewModels/Vaults/FieldReminderBlock.php `quietBecause()`
- [X] T004 [P] Cases `ContactMarkedAsDeceased`, `ContactDeathUpdated`, `ContactDeceasedStatusRemoved`, `ContactReminderReactivated` with `description()` in app/Enums/UserActionEnum.php
- [X] T005 Casts, `#[Fillable]` entries, docblock, `remembranceReminder()` and `deathDate()` for data-model.md `contacts.*` in app/Models/Contact.php; `deceased()` state in database/factories/ContactFactory.php
- [X] T006 Test then write `DeathDate` (research R1: parts, validation against the birthday at shared precision, month alone refused, age at death, “1958–2024” and “4 March 2024” wording) in tests/Unit/Helpers/DeathDateTest.php and app/Helpers/DeathDate.php

## Phase 3: User Story 1, mark as deceased (P1) 🎯 MVP

**Independent test**: spec story 1 on a contact page, then reload.

- [X] T007 [US1] Test then write `MarkContactAsDeceased` (research R2, R4, R5: suspensions, life event with `userWasThere: false`, remembrance through `CreateManualReminder` stored in `contacts.remembrance_reminder_id`, one transaction, log) in tests/Unit/Actions/MarkContactAsDeceasedTest.php and app/Actions/MarkContactAsDeceased.php
- [X] T008 [P] [US1] Test then make `keepInTouch` refuse a deceased contact in tests/Unit/Policies/ContactPolicyTest.php and app/Policies/ContactPolicy.php
- [X] T009 [P] [US1] Leave deceased contacts out (research R3) in app/Helpers/KeepInTouchList.php, app/Helpers/KeepInTouchBoard.php and `birthdaysWithoutAReminder()` of app/Helpers/VaultReminderDates.php, tests in tests/Unit/Helpers/ and tests/Unit/Actions/SendKeepInTouchDigestTest.php
- [X] T010 [US1] Test then write `ContactDeceasedBlock` (dialog defaults, reminder rows with kind and detail, life event types and existing events, refusal reasons) in tests/Unit/ViewModels/Vaults/ and app/ViewModels/Vaults/ContactDeceasedBlock.php; `deceased()` in app/ViewModels/Vaults/ContactViewModel.php
- [X] T011 [US1] Web `ContactDeceasedController@create` and its route before `contacts.show` (contracts/web.md), test in tests/Feature/Controllers/App/Vaults/ContactDeceasedControllerTest.php
- [X] T012 [US1] Mark dialog per design/Mark as Deceased.dc.html in resources/views/app/vaults/contacts/_deceased.blade.php, menu item in show.blade.php, Alpine state in resources/js/deceased-dialog.js registered in resources/js/app.js
- [X] T013 [US1] View test for the mark dialog contract (contracts/web.md) in tests/Feature/Views/

## Phase 4: User Story 2, edit and remove (P1)

**Independent test**: spec story 2: mark, edit, remove, compare with the start.

- [X] T014 [P] [US2] Test then write `UpdateContactDeath` (remembrance moved through `UpdateReminder`, or deactivated `contact_deceased`) in tests/Unit/Actions/UpdateContactDeathTest.php and app/Actions/UpdateContactDeath.php
- [X] T015 [P] [US2] Test then write `RemoveContactDeceasedStatus` (data-model.md transitions: clears `contacts.*`, reactivates ticked reminders, optional remembrance suspension) in tests/Unit/Actions/RemoveContactDeceasedStatusTest.php and app/Actions/RemoveContactDeceasedStatus.php
- [X] T016 [US2] `ContactDeceasedController@update` and `@destroy`, routes, tests extended in tests/Feature/Controllers/App/Vaults/ContactDeceasedControllerTest.php
- [X] T017 [US2] Edit and Remove dialogs and their menu items in resources/views/app/vaults/contacts/_deceased.blade.php, view test extended

## Phase 5: User Story 3, the contact page (P2)

**Independent test**: spec story 3 at each date precision.

- [X] T018 [US3] Badge words, Died fact in `headerFacts()`, no countdown in `birthdayLine()`, no Keep in touch button, tested in app/ViewModels/Vaults/ContactViewModel.php and tests/Unit/ViewModels/Vaults/ContactViewModelTest.php
- [X] T019 [US3] Badge next to the name in resources/views/app/vaults/contacts/show.blade.php, _facts.blade.php and _rhythm-button.blade.php
- [X] T020 [US3] Stopped reminders after active ones with their reason in app/ViewModels/Vaults/ContactRemindersViewModel.php and ContactDeadlinesBlock.php, tests
- [X] T021 [US3] Web `ContactReminderActivationController@update` and route (contracts/web.md), test in tests/Feature/Controllers/App/Vaults/
- [X] T022 [US3] Reactivate form in resources/views/app/vaults/contacts/_reminders.blade.php and reminders/_row.blade.php, view test

## Phase 6: User Story 4, everywhere else (P2)

**Independent test**: spec story 4 on each listed screen.

- [X] T023 [P] [US4] `isDeceased` and the list filter `deceased` (research R6) in app/ViewModels/Vaults/ContactsViewModel.php and app/Models/Contact.php (scope), chips in resources/views/app/vaults/contacts/index.blade.php, badge in _groups.blade.php, tests
- [X] T024 [P] [US4] `isDeceased` in app/ViewModels/Vaults/SearchViewModel.php and resources/views/app/vaults/search/_row.blade.php, test
- [X] T025 [P] [US4] `isDeceased` in app/ViewModels/Vaults/RelationshipsBlock.php and ImmediateFamilyBlock.php (“Partner” heading when every current partner is deceased), partials _relationships.blade.php and _immediate-family.blade.php, tests
- [X] T026 [P] [US4] `isDeceased` and `years` in app/ViewModels/Vaults/FamilyTreeBlock.php and resources/views/app/vaults/contacts/_family-tree-node.blade.php, test
- [X] T027 [P] [US4] Deceased note in `candidateNote()` of app/ViewModels/Vaults/RelationshipFormViewModel.php and in the candidates of app/Http/Controllers/App/Vaults/ContactLifeEventCandidateController.php and VaultLifeEventCandidateController.php, tests

## Phase 7: User Story 5, API, MCP, export and import (P2)

**Independent test**: spec story 5.

- [X] T028 [US5] New attributes and the age at death in app/Http/Resources/ContactResource.php; `deceased` filter in app/Http/Controllers/Api/ContactController.php and ContactSummaryController.php; tests
- [X] T029 [US5] API `ContactDeceasedController` and `ContactReminderActivationController` per contracts/api.md, routes in routes/api.php, tests in tests/Feature/Controllers/Api/
- [X] T030 [US5] API reference in resources/docs/api/06-contacts.php and the reminders file, entry in resources/docs/api-changelog/2026-12-11.php, via the api-docs-writer skill
- [X] T031 [US5] Four MCP tools in app/Mcp/Tools/ registered and described in app/Mcp/Servers/MonicaServer.php
- [X] T032 [US5] Export `contacts.*` and each reminder’s `inactive_reason` in app/Actions/WriteAccountExport.php; read them in app/Actions/ReadMonicaFile.php as a `deceased` item ranked after `archive` in app/Models/AccountImportItem.php, written in app/Actions/WritesMonicaItems.php (research R7); round trip test
- [X] T033 [US5] `deceased` item from `is_dead` in app/Actions/ReadMonicaFourFile.php, tests in tests/Unit/Actions/ReadMonicaFourFileTest.php
- [X] T034 [US5] Backfill migration `backfill_deceased_contacts_from_imports` with `DB::table()` only (research R8), test in tests/Unit/Migrations/BackfillDeceasedContactsFromImportsTest.php

## Phase 8: Polish

- [X] T035 Strings in lang/*.json through `monica:localize` with the translations skill (Sonnet subagents), counted phrases checked
- [X] T036 [P] Help centre page and help bubble on the mark dialog (help-bubbles and writer skills) in docs/portal/en/
- [X] T037 [P] Changelog entry (changelog skill) and docs/FEATURES.md (feature-documentator skill)
- [ ] T038 Side by side check with design/ and quickstart.md by hand, dark mode, 375 px, keyboard and VoiceOver
- [X] T039 Whole suite in tests/, Pint, PHPStan, then the `definition-of-done` skill

## Dependencies

Phase 2 blocks everything. US1 before US2 (same controller and partial) and US3 (the reminders it suspends). US4 needs only Phase 2. US5 needs the actions of US1 and US2 and T021. Polish last.

**Parallel**: T003 and T004 with T002; T008 and T009 beside T007; T014 and T015; T023 to T027 together; US4 beside US1 once Phase 2 is done.

**MVP**: Phases 1 to 4 (mark, edit, remove with their consequences), then the page, the indicator and the interfaces.
