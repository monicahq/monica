# Tasks: Smart lists

**Input**: `spec.md`, `plan.md`, `research.md` (R1 to R11), `data-model.md`, `contracts/api.md`, `quickstart.md`.
**Tests**: required by principle III; written beside each piece, in the layer that owns the rule (`.claude/rules/testing.md`).
Format: `- [ ] Tnnn [P] [USn] what, in which file`. `[P]` runs alongside the other `[P]` tasks of its phase.

## Phase 1: Setup

- [X] T001 Create the `smart-lists` flag with `#[Name('smart-lists')]` in app/Features/SmartLists.php, and add it to the flags switched on in tests/TestCase.php
- [X] T002 [P] Write the migration for `smart_lists` (data-model.md SmartList.uuid, .account_id, .vault_id, .name, .description, .icon, .colour, .position, .template_ids, .definition, .sort, .direction, .hidden_column_ids) in database/migrations/2026_12_10_000000_create_smart_lists_table.php
- [X] T003 [P] Write the migration adding data-model.md FieldValue.value_folded and FieldValue.value_parts_folded, filling existing rows in chunks, in database/migrations/2026_12_10_000001_add_folded_values_to_field_values_table.php
- [X] T004 [P] Create `SmartList` (`#[RouteKey('uuid')]`, `ResolvesModelInVault`, casts for the json columns and `VaultColourEnum`) and its factory in app/Models/SmartList.php and database/factories/SmartListFactory.php
- [X] T005 [P] Create `FilterOperatorEnum`, `FilterCriterionEnum` (data-model.md criteria list) and `FilterMatchEnum` in app/Enums/
- [X] T006 [P] Add the cases smart list created, updated, duplicated, deleted and repositioned to app/Enums/UserActionEnum.php
- [X] T007 [P] Add `smart_lists.query_timeout` (seconds) to config/monica.php

## Phase 2: Foundational (the engine; blocks every story)

- [X] T008 Write the folded columns in a `saving` event of app/Models/FieldValue.php (R2), tested in tests/Unit/Models/FieldValueTest.php with a Unicode name and an address
- [X] T009 [P] Implement `FieldIdentity` resolving `(section uuid, parent key, key, type)` to field ids per applicable structure version of a scope (R4) in app/Helpers/FieldIdentity.php, tested in tests/Unit/Helpers/FieldIdentityTest.php
- [X] T010 [P] Implement `OccurrenceWindow` (month and day ranges across 31 December, 29 February admitted on 28 February of a non-leap year, user timezone) in app/Helpers/OccurrenceWindow.php, tested in tests/Unit/Helpers/OccurrenceWindowTest.php
- [X] T011 [P] Add the per-driver month and day expression beside `yearOf()` (R3), as a static method of app/Helpers/OccurrenceWindow.php
- [X] T012 Declare `FilterCriterion` (operators, value kind per operator, validate a condition, apply to a `Builder<Contact>`) in app/Contracts/FilterCriterion.php
- [X] T013 Implement `ContactPropertyCriterion` (name on `search_name`, template, favourite, partial, created, modified, Last in touch on `last_interaction_at`, profile picture, last life event on `last_life_event_at`) in app/Helpers/ContactPropertyCriterion.php
- [X] T014 Implement `TemplateFieldCriterion` for every type `FieldTypeEnum::storesValue()` accepts, address parts, presence operators and the negative rule of R5, in app/Helpers/TemplateFieldCriterion.php
- [X] T015 Implement `FilterDefinition` (parse, caps, issues with path, kind and translated reason, sensitive refusal when the caller does not reach sensitive fields) per R8 in app/Helpers/FilterDefinition.php
- [X] T016 Implement `FilterQuery` (groups as nested where, conditions as exists, incomplete conditions left out, timeout per driver raising app/Exceptions/FilterTimedOut.php) per R1 and R9 in app/Helpers/FilterQuery.php
- [X] T017 Implement `FilterCatalogue` (criteria, operators, fields of a template scope with label, section, parent, templates, historical only, value list, and the value domains) per contracts/api.md Discovery in app/Helpers/FilterCatalogue.php
- [X] T018 [P] Test text, number, boolean, choice, multiple choice, relation, file and address semantics, including `City is not Montreal` with two addresses, in tests/Unit/Helpers/TemplateFieldCriterionTest.php
- [X] T019 [P] Test dates: unknown year, unknown month, placeholder 1904 never matched, occurrences across the year end, timezone, in tests/Unit/Helpers/TemplateFieldCriterionDateTest.php
- [X] T020 [P] Test the native criteria in tests/Unit/Helpers/ContactPropertyCriterionTest.php
- [X] T021 [P] Test depth, empty group, caps, unknown operator and value kinds in tests/Unit/Helpers/FilterDefinitionTest.php
- [X] T022 [P] Test nested all and any groups, no contact twice, archived and deleted contacts excluded, another vault’s contacts excluded, in tests/Unit/Helpers/FilterQueryTest.php
- [X] T023 [P] Test discovery: drafts left out, a shared section listed once, a historical field flagged, a sensitive field absent when not reached, in tests/Unit/Helpers/FilterCatalogueTest.php

**Checkpoint**: the engine answers any definition of native and template field criteria on all three drivers.

## Phase 3: User Story 1, save a list of who belongs (P1) MVP

**Independent test**: spec.md User Story 1; quickstart rows 1, 2 and 10.

- [X] T024 [P] [US1] Implement `CreateSmartList` (data-model.md SmartList.name required, SmartList.colour a `VaultColourEnum`, SmartList.position last, definition refused unless complete and valid) in app/Actions/CreateSmartList.php
- [X] T025 [P] [US1] Implement `UpdateSmartList` (keeps what is left out) in app/Actions/UpdateSmartList.php
- [X] T026 [P] [US1] Implement `DuplicateSmartList` (copy placed last, name suffixed through `__()`) in app/Actions/DuplicateSmartList.php
- [X] T027 [P] [US1] Implement `DestroySmartList` (closes the gap in data-model.md SmartList.position) in app/Actions/DestroySmartList.php
- [X] T028 [P] [US1] Implement `UpdateSmartListPosition` (named like its siblings) in app/Actions/UpdateSmartListPosition.php
- [X] T029 [P] [US1] Implement `UpdateSmartListView` (data-model.md SmartList.sort, SmartList.direction, SmartList.hidden_column_ids limited to the vault’s columns) in app/Actions/UpdateSmartListView.php
- [X] T030 [P] [US1] Test the six actions, each with its log entry and the other account refused, in tests/Unit/Actions/{CreateSmartList,UpdateSmartList,DuplicateSmartList,DestroySmartList,UpdateSmartListPosition,UpdateSmartListView}Test.php
- [X] T031 [US1] Add the web routes behind `flag:smart-lists`, one per line, in routes/web.php: index, new, create, show, edit, update, destroy, duplicate, position, view, preview, counts
- [X] T032 [US1] Implement `SmartListViewModel` (header, table through the existing contact cells, search, sort, pagination, hidden columns, on hold state, unavailable cells) in app/ViewModels/Vaults/SmartListViewModel.php
- [X] T033 [US1] Implement `SmartListBuilderViewModel` (details, template scope with counts, catalogue, the definition with its issues, the five preview states of FR-042) in app/ViewModels/Vaults/SmartListBuilderViewModel.php
- [X] T034 [P] [US1] Test both view models in tests/Unit/ViewModels/Vaults/SmartListViewModelTest.php and SmartListBuilderViewModelTest.php
- [X] T035 [US1] Implement `SmartListController` (index, new, create, show, edit, update, destroy) in app/Http/Controllers/App/Vaults/SmartListController.php
- [X] T036 [P] [US1] Implement `SmartListPreviewController`, `SmartListCountController`, `SmartListPositionController`, `SmartListDuplicateController` and `SmartListViewController` in app/Http/Controllers/App/Vaults/
- [X] T037 [US1] Build the list screen, the empty state and the builder from design/Smart Lists.dc.html with `x-page-header`, `x-page-section`, `x-list-panel`, `x-delete-section`, `x-actions-menu` in resources/views/app/vaults/smart-lists/{index,show,new,edit}.blade.php and partials
- [X] T038 [US1] Write the builder component (tree state, add, duplicate, move up and down, remove, change match, five levels, multi-field picker, debounced preview through Alpine Ajax, one hidden `definition` field) in resources/js/smart-list-builder.js and register it in resources/js/app.js
- [X] T039 [US1] Add Smart lists under People with lazily filled counts and a warning for a list on hold (R10) in app/View/Components/Vault/Sidebar.php and its view
- [X] T040 [US1] Reuse the existing bulk actions (delete, change categories) on a list’s selection in resources/views/app/vaults/smart-lists/show.blade.php
- [X] T041 [P] [US1] Test the controllers (route answers, inline validation, redirect and flash, wrong vault not found, flag off not found) in tests/Feature/Controllers/App/Vaults/SmartList*Test.php
- [X] T042 [US1] Add the bound `smartList` model to tests/Feature/RouteProtectionTest.php

**Checkpoint**: User Story 1 works on its own behind the flag.

## Phase 4: User Story 2, fields that changed (P1)

**Independent test**: spec.md User Story 2; quickstart rows 3, 4 and 6.

- [X] T043 [US2] Write one test per row of brief.md §18 in tests/Unit/Helpers/FilterLifecycleTest.php
- [X] T044 [US2] Mark a condition invalid when its identity has no applicable version, a referenced item, group or template is gone, or a choice identity spans two value lists for an item operator (R4, FR-034) in app/Helpers/FilterDefinition.php
- [X] T045 [US2] Refuse combining fields of different type, operator or value list, and say so, in app/Helpers/FilterDefinition.php and resources/js/smart-list-builder.js
- [X] T046 [US2] Show the on hold panel, the per condition reason, the negative “any of these fields” note and the repeater note in resources/views/app/vaults/smart-lists/ partials

## Phase 5: User Story 3, relationships and life events (P2)

**Independent test**: spec.md User Story 3; quickstart row 7.

- [X] T047 [P] [US3] Implement `GroupCriterion` (any, all, none of, no group, absent when the `groups` flag is off) in app/Helpers/GroupCriterion.php, tested in tests/Unit/Helpers/GroupCriterionTest.php
- [X] T048 [P] [US3] Implement `ContactCategoryCriterion` (has any, all, none of, on the Contact categories value list) in app/Helpers/ContactCategoryCriterion.php, tested in tests/Unit/Helpers/ContactCategoryCriterionTest.php
- [X] T049 [P] [US3] Implement `RelationshipCriterion` (type, contact, status on one relationship, direction and symmetric types, R6) in app/Helpers/RelationshipCriterion.php, tested in tests/Unit/Helpers/RelationshipCriterionTest.php
- [X] T050 [P] [US3] Implement `LifeEventCriterion` (type, category, period on one event through participants, R6) in app/Helpers/LifeEventCriterion.php, tested in tests/Unit/Helpers/LifeEventCriterionTest.php
- [X] T051 [US3] Register the four criteria in app/Helpers/FilterCatalogue.php and add their parameter inputs to resources/js/smart-list-builder.js

## Phase 6: User Story 4, the API and MCP (P2)

**Independent test**: spec.md User Story 4; quickstart row 9.

- [X] T052 [US4] Add the twelve routes of contracts/api.md to routes/api.php
- [X] T053 [P] [US4] Create `SmartListResource` and `SmartListCriteriaResource` in app/Http/Resources/
- [X] T054 [US4] Implement the API controllers (index and CRUD, duplicate, position, view, contacts, count, preview, criteria; 409 on hold, 503 timed out, 403 sensitive) in app/Http/Controllers/Api/SmartList*Controller.php
- [X] T055 [P] [US4] Test the API controllers with `$jsonStructure` in tests/Feature/Controllers/Api/SmartList*Test.php
- [X] T056 [US4] Write the twelve MCP tools through `answerThroughApi()` in app/Mcp/Tools/ and register them in app/Mcp/Servers/MonicaServer.php
- [X] T057 [P] [US4] Document the endpoints in resources/docs/api/ as a new numbered file, and record them in resources/docs/api-changelog/

## Phase 7: User Story 5, suggestions (P3)

**Independent test**: spec.md User Story 5.

- [X] T058 [US5] Offer the suggestions of spec.md User Story 5 as prefilled builders, with template field slots left to choose, in app/ViewModels/Vaults/SmartListBuilderViewModel.php and the empty state view
- [X] T059 [US5] Test that a suggestion needing a field cannot be saved before one is chosen in tests/Unit/ViewModels/Vaults/SmartListBuilderViewModelTest.php

## Phase 8: Polish

- [X] T060 Run `php artisan monica:localize` and translate every reported string in every locale through Sonnet subagents
- [X] T061 [P] Add `x-help` bubbles on template scope, multiple fields and repeaters, and their help centre pages, per the help-bubbles skill
- [X] T062 [P] Write the product documentation per the writer skill and the changelog entry per the changelog skill
- [X] T063 Run the accessibility-reviewer and rules-reviewer agents on the change and fix what they report
- [X] T064 Run `vendor/bin/pint --dirty --format agent`, PHPStan and `composer test:parallel`, then the definition-of-done skill

## Dependencies

Setup, then Foundational, then US1. US2, US3 and US4 each depend on US1 only and run in parallel; US5 depends on US1. Polish comes last.
Within US1: actions (T024 to T030) before controllers (T035, T036); view models before views; T038 before T040.

## Parallel examples

- Foundational: T009, T010 and T011 together, then T018 to T023 together once T016 is in.
- US1: T024 to T029 together; T034 and T041 together.
- US3: T047 to T050 together.

## Implementation strategy

MVP is Phase 1, 2 and 3: the engine with native and template field criteria and the list screen, behind the flag. Then US2 hardens what the MVP already relies on, US3 and US4 widen it, US5 adds discovery. The flag is released, and dies, in a later pull request.
