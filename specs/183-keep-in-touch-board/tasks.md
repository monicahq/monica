# Tasks: Keep in touch board

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/)

**Tests**: required by constitution principle III; each follows `.claude/rules/testing.md` and is written before its class.

## Phase 1: Setup

- [X] T001 Read `.claude/rules/index.md` and every rule and skill it maps for `app/`, `resources/views/`, `resources/js/`, `app/Mcp/` and `routes/`, then list `resources/views/components` before writing markup

## Phase 2: Foundational (blocks every story)

- [X] T002 Test then write `KeepInTouchLaneEnum` (data-model.md `KeepInTouchLaneEnum`: eight cases, `fromRhythm()`, `frequency()`, `acceptsCards()`, translated `label()` and line) in tests/Unit/Enums/KeepInTouchLaneEnumTest.php and app/Enums/KeepInTouchLaneEnum.php
- [X] T003 Test then write `KeepInTouchBoard` (research R6: eligibility from `KeepInTouchList`, grouping per lane, order per lane of spec story 1, counts, `query` on name and nickname, page of 20 per lane, vault scope) in tests/Unit/Helpers/KeepInTouchBoardTest.php and app/Helpers/KeepInTouchBoard.php

## Phase 3: User Story 1, see everybody by rhythm (P1) 🎯 MVP

**Independent test**: spec story 1.

- [X] T004 [US1] Test then write `KeepInTouchBoardViewModel` and `KeepInTouchCard` (card words and badges from `KeepInTouchSchedule`, lane titles, lines, counts, empty vault sentence) in tests/Unit/ViewModels/Vaults/KeepInTouchBoardViewModelTest.php and app/ViewModels/Vaults/
- [X] T005 [US1] `VaultKeepInTouchController@index` and its route (contracts/web.md) in app/Http/Controllers/App/Vaults/VaultKeepInTouchController.php and routes/web.php, test (answers, wrong vault 404) in tests/Feature/Controllers/App/Vaults/VaultKeepInTouchControllerTest.php
- [X] T006 [US1] Board views per design/Main.dc.html with `x-page-header`, `x-badge`, `x-contact-avatar`, `x-breadcrumb.vault` in resources/views/app/vaults/keep-in-touch/board.blade.php, _lane.blade.php, _card.blade.php
- [X] T007 [US1] Sidebar entry above People (research R8) in resources/views/components/vault/sidebar.blade.php, `current` on the board, with its test in tests/Feature/Views/Components/Vault/SidebarTest.php

## Phase 4: User Story 2, move by dragging (P1)

**Independent test**: spec story 2.

- [X] T008 [P] [US2] Test then write `MoveContactToKeepInTouchLane` (data-model.md Transitions, snapshot returned, account check, `Days` refused, same lane no-op, snooze cleared on a rhythm change) in tests/Unit/Actions/MoveContactToKeepInTouchLaneTest.php and app/Actions/MoveContactToKeepInTouchLane.php
- [X] T009 [P] [US2] Test then write `RestoreContactKeepInTouch` (data-model.md Snapshot: rhythm, `started_on`, `snoozed_until` back, or rhythm removed when there was none) in tests/Unit/Actions/RestoreContactKeepInTouchTest.php and app/Actions/RestoreContactKeepInTouch.php
- [X] T010 [US2] `ContactKeepInTouchController@update` (validates `lane`, flashes the snapshot and the sentence, answers the board) and `KeepInTouchUndoController@update` (reads the snapshot once) with routes, tests (validation, status line, Undo, Undo of nothing, wrong vault 404) in app/Http/Controllers/App/Vaults/ and tests/Feature/Controllers/App/Vaults/
- [X] T011 [US2] Alpine component `keepInTouchBoard` (drag over, refusal on Another rhythm, drop fills the card form and submits with Alpine Ajax, focus to the moved card) in resources/js/keep-in-touch-board.js, registered in resources/js/app.js
- [X] T012 [US2] Drop hints and the status line with Undo per design/States.dc.html (1, 2) in resources/views/app/vaults/keep-in-touch/_lane.blade.php and _status.blade.php

## Phase 5: User Story 3, move without dragging (P1)

**Independent test**: spec story 3.

- [X] T013 [US3] Move menu with `x-actions-menu` (`menuitemradio`, current checked, link to the contact page, Escape) per design/States.dc.html (3) in resources/views/app/vaults/keep-in-touch/_move-menu.blade.php, posting the same form as a drop

## Phase 6: User Story 4, confirm before removing a rhythm (P1)

**Independent test**: spec story 4.

- [X] T014 [US4] Confirmation with `x-modal.warning` (research R7) opened by the board component for a rhythm card going to Not decided yet, by drag and by menu, in resources/views/app/vaults/keep-in-touch/_confirm.blade.php and resources/js/keep-in-touch-board.js
- [X] T015 [US4] View test for the accessibility contract (contracts/web.md) in tests/Feature/Views/KeepInTouchBoardTest.php

## Phase 7: User Story 5, filter and page (P2)

**Independent test**: spec story 5.

- [X] T016 [US5] Filter field (`query`, debounced, Alpine Ajax on the board) in resources/views/app/vaults/keep-in-touch/board.blade.php
- [X] T017 [US5] `KeepInTouchLaneController@show` and route for Show more with `x-load-more`, test in app/Http/Controllers/App/Vaults/KeepInTouchLaneController.php and tests/Feature/Controllers/App/Vaults/KeepInTouchLaneControllerTest.php

## Phase 8: User Story 6, phone width (P2)

**Independent test**: spec story 6.

- [X] T018 [US6] Chips per lane with `x-chip`, one lane shown below the `md` breakpoint, Move button of at least 44 px, per design/Phone.dc.html in resources/views/app/vaults/keep-in-touch/board.blade.php and _card.blade.php

## Phase 9: API, MCP and dashboard (FR-015, FR-016)

- [X] T019 [P] API `KeepInTouchLaneController@show` and route (contracts/api.md), test (shape, `meta.counts`, paging, filter, unknown lane 404, other account 404 and left out) in app/Http/Controllers/Api/ and tests/Feature/Controllers/Api/KeepInTouchLaneControllerTest.php
- [X] T020 MCP tool `ListKeepInTouchLane` through `answerThroughApi()`, registered in app/Mcp/Servers/MonicaServer.php, in app/Mcp/Tools/ListKeepInTouchLane.php
- [X] T021 [P] API documentation for the lane list with the api-docs-writer skill in resources/docs/api/
- [X] T022 [P] “See them by rhythm” link in resources/views/app/vaults/_keep-in-touch.blade.php

## Phase 10: Polish

- [X] T023 Strings with the translations skill (sonnet subagents), `php artisan monica:localize --check` in lang/
- [X] T024 [P] Help centre page with the writer skill in docs/portal/en/4-relationships-and-life-events/6-keep-in-touch.md
- [X] T025 [P] Changelog entry with the changelog skill, and docs/FEATURES.md with the feature-documentator skill
- [X] T026 Side by side check with design/ following quickstart.md, `bun run build`, the whole suite, then the definition-of-done skill

## Dependencies

- T002, T003 block every story. US1 (T004 to T007) blocks US2 to US6.
- US2 (T008 to T012) blocks US3 and US4; US3 and US4 can run side by side after it.
- US5 and US6 need only US1. Phase 9 needs T003. Phase 10 comes last.
- Parallel: T008 with T009; T019, T021, T022 with each other; T024 with T025.

## Strategy

MVP is US1 plus US2: the board and moving by drag. US3 and US4 are required before release, since
dragging may not be the only way (constitution IX) and a rhythm may not vanish unconfirmed.
