# Tasks: A tool list small enough for the Claude directory

**Input**: [spec.md](./spec.md), [plan.md](./plan.md), [research.md](./research.md), [quickstart.md](./quickstart.md)

**Tests**: requested by FR-010, so the size test comes first and every later task is measured by it.

## Format: `[ID] [P?] [Story] Description`

## Phase 1: Setup

- [X] T001 Dump every tool's `inputSchema` with all `description` keys removed, on `main`, to a JSON file outside the repository, for the FR-005 diff in quickstart step 3

## Phase 2: Foundational (blocks everything)

- [X] T002 Write `tests/Feature/Mcp/McpToolListSizeTest.php`: full list (administrator, every scope, `groups` on) at most 230,000 bytes, ordinary key at most 200,000, each tool at most 4,000, schema depth at most 5 (research R3, R4); failures name value, cap and the five largest tools
- [X] T003 Run T002 and record the failing sizes in the pull request description as the baseline

**Checkpoint**: the guard fails with about 292 KB and 273 KB.

## Phase 3: User Story 1, the plugin passes the size check (P1)

**Goal**: both lists under their caps. **Independent test**: quickstart step 1 passes.

Mechanical cuts (research R1, R2), one commit each, re-running T002 after each:

- [X] T004 [US1] Override `toArray()` in `app/Mcp/Tools/MirrorsAnApiCapability.php` to unset `annotations.title`, keeping the top level `title`
- [X] T005 [US1] Rewrite every `The id of the X, as list-x gives it.` in `app/Mcp/Tools/*.php` to `The id from list-x.`, keeping trailing clauses, by script, then read the diff
- [X] T006 [US1] Remove `The change is written to the account log.` from tool descriptions in `app/Mcp/Tools/*.php`; confirm `app/Mcp/Servers/MonicaServer.php` instructions still say it once (FR-006)
- [X] T007 [US1] (folded into T008 to T017: the repeats left are too few to share) Move identical repeated sentences (page number, reminder object, cadence interval, sensitive fields scope) into shared constants in `app/Mcp/Tools/MirrorsAnApiCapability.php`, then shorten each once

Prose rewrite (plan Phase 3), largest domain first. Each task keeps every rule FR-006 and FR-008 protect, writes no dash as punctuation, and commits separately:

- [ ] T008 [P] [US1] Possessions, 68 tools, 73 KB: `app/Mcp/Tools/*Possession*.php`
- [ ] T009 [P] [US1] Life events, 26 tools, 27 KB: `app/Mcp/Tools/*LifeEvent*.php`
- [ ] T010 [P] [US1] Contacts, 23 tools, 26 KB: `app/Mcp/Tools/*Contact*.php` not matched by another task
- [ ] T011 [P] [US1] Reminders and rhythms, 25 tools, 25 KB: `app/Mcp/Tools/*Reminder*.php`, `*Rhythm*.php`, `ListKeepInTouch*.php`
- [ ] T012 [P] [US1] Templates, 26 tools, 25 KB: `app/Mcp/Tools/*Template*.php`
- [ ] T013 [P] [US1] Support, testimonials and feedback, 30 tools, 23 KB: `app/Mcp/Tools/*Support*.php`, `*Testimonial*.php`, `*Feedback*.php`
- [ ] T014 [P] [US1] Relationships, 20 tools, 17 KB: `app/Mcp/Tools/*Relationship*.php`
- [ ] T015 [P] [US1] Knowledge, 19 tools, 15 KB: `app/Mcp/Tools/*Knowledge*.php`
- [ ] T016 [P] [US1] Groups, 18 tools, 14 KB: `app/Mcp/Tools/*Group*.php`
- [ ] T017 [P] [US1] Entities, smart lists, value lists, locations, trash, account and the rest, 57 tools, 47 KB: remaining `app/Mcp/Tools/*.php`
- [ ] T018 [US1] Re-run T002; if a cap still fails, take the tools it names and repeat until both caps hold with 5 KB margin

**Checkpoint**: T002 passes.

## Phase 4: User Story 2, an assistant still uses the tools correctly (P1)

**Goal**: shorter, not vaguer. **Independent test**: quickstart steps 3 and 4.

- [ ] T019 [US2] Dump schemas without descriptions on this branch and diff with T001; the diff must be empty (FR-005)
- [ ] T020 [US2] Run `php artisan test tests/Feature/Mcp tests/Unit/Mcp`, `McpCatalogueTest` included
- [ ] T021 [US2] Read every changed tool description once against FR-006 and FR-008 (deletes, publishes, sends, refusals, shapes, one example) and fix gaps
- [ ] T022 [US2] Serve the branch locally and run `docs/review-cases.json` from the plugin repository against it and against `main`; any case that regresses is fixed in the tool it used
- [ ] T023 [US2] Open the MCP reference page rendered by `app/ViewModels/Docs/McpDocsViewModel.php` and check the shortened text still reads well

## Phase 5: User Story 3, the list cannot silently grow back (P2)

**Goal**: the guard catches growth. **Independent test**: the failure below is readable.

- [ ] T024 [US3] Pad one tool description locally past 4,000 bytes, run T002, confirm the message names the tool and the cap, then revert

## Phase 6: Polish

- [ ] T025 Run the full suite on SQLite, `vendor/bin/pint --test`, `vendor/bin/phpstan analyse` and `php artisan monica:localize` (no new string expected)
- [ ] T026 Open the pull request titled `fix: smaller MCP tool list`, with the before and after sizes from T003 and T018
- [ ] T027 After merge and deploy, measure the hosted `tools/list` with an ordinary key, then resubmit the plugin

## Dependencies

- T001 and T002 before everything; T003 after T002.
- T004 to T007 in order, before T008 to T017.
- T008 to T017 in parallel (separate files), then T018.
- Phase 4 and T024 after T018; T025 after all; T026 after T025; T027 after merge.

## Parallel example

T008 to T017 can be handed to separate agents at once, each given the rules of FR-006 and FR-008 and its file list;
T018 then measures them together.

## Strategy

MVP is Phases 2 and 3: the guard plus a list under the caps. Phase 4 must also pass before the pull request,
since a list that fits but misleads fails the reviewer's other check.
