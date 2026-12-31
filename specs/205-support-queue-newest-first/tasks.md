# Tasks: Newest support requests first

**Input**: `specs/205-support-queue-newest-first/` (spec.md, plan.md, research.md)

**Tests**: required by constitution principle III.

No setup and no foundational phase: nothing to install and no shared code to prepare.

## Phase 1: User Story 1, the newest request is on top (P1) MVP

**Goal**: every view of the queue lists the request opened last first.

**Independent test**: open requests on different days in each status and read the four views.

- [X] T001 [US1] In `tests/Unit/Helpers/SupportQueueTest.php`, prove the order in every view, for requests opened at the same moment and across pages; adapt `tests/Unit/ViewModels/Admin/SupportQueueViewModelTest.php`; see them fail
- [X] T002 [US1] Reverse both sort keys in `app/Helpers/SupportQueue.php`
- [X] T003 [US1] Say "Newest first" in `resources/views/app/admin/support/index.blade.php`
- [X] T004 [US1] Look at the four views of the screen in a browser

## Phase 2: User Story 2, the same order through the API and MCP (P2)

**Goal**: the documentation of both states the order they now return. **Depends on**: T002.

**Independent test**: list the queue through the API and MCP and compare it with the screen.

- [X] T005 [P] [US2] Say newest first in the description of `app/Mcp/Tools/ListSupportQueue.php`
- [X] T006 [P] [US2] Say the newest first in `resources/docs/api/33-support-administration.php` and move `LAST_GENERATED` in `app/ViewModels/Docs/ApiDocsViewModel.php`
- [X] T007 [P] [US2] Record the change in `resources/docs/api-changelog/2026-12-31.php`

## Phase 3: Polish

- [X] T008 [P] Record the improvement in `docs/FEATURES.md`
- [X] T009 Run the checks of the `definition-of-done` skill

## Dependencies

T001, T002, T003, T004 in order. T005 to T008 can run together after T002. T009 is last.

## Implementation strategy

Phase 1 delivers the request. T002 already changes the API and MCP, so phase 2 ships with it.
