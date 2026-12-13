# Tasks: Remove the vault dashboard header

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md). Tests are included: the plan names them.

## Phase 1: Setup

- [X] T001 Create branch `2026-12-11-vault-dashboard-header` from an up-to-date `main` (repository root)

## Phase 2: User Story 1, the dashboard opens on its content (P1)

**Independent test**: every view of `vaults.show` draws no tile, name heading, description or figures, and keeps an `sr-only` `<h1>` with the vault name.

- [X] T002 [US1] Replace the `<header>` with `<h1 class="sr-only">` naming the vault, and drop the top margin of `#contact-timeline`, in resources/views/app/vaults/show.blade.php (plan Design 1)
- [X] T003 [P] [US1] Delete `tile()`, `figures()`, `description()`, `lifeEventsSince()` and imports left unused in app/ViewModels/Vaults/VaultDashboardViewModel.php (research R4)
- [X] T004 [US1] Rewrite `it_opens_a_vault` to assert the vault name and `assertDontSee` the description and `148 people` in tests/Feature/Controllers/App/Vaults/VaultControllerTest.php

## Phase 3: User Story 2, Add somebody next to Add a life event (P1)

**Independent test**: the Timeline view shows **Add somebody** next to **Add a life event**, refused with its reason at the ceiling; Favourite people shows neither.

- [X] T005 [US2] Put **Add somebody** then **Add a life event** in one wrapping group of the Timeline heading row, and move `<x-paywall-prompt id="contact-ceiling">` under that row, in resources/views/app/vaults/show.blade.php (plan Design 2 and 3, research R2 and R3)
- [X] T006 [US2] Add tests in tests/Feature/Controllers/App/Vaults/VaultControllerTest.php: the Timeline links **Add somebody** to `contacts.new`; at the ceiling (`monica.free_contact_limit`) it carries `aria-disabled="true"` and `aria-describedby="contact-ceiling"` with the prompt's `id`; the Favourite people view has no **Add somebody**

## Phase 4: Polish

- [X] T007 Run `php artisan monica:localize` to drop the three unused phrases from lang/*.json, then `--check`
- [X] T008 [P] Write the changelog entry in changelog/ following the `changelog` skill
- [X] T009 Run Pint, PHPStan, the two test files, then the whole suite and `reuse lint` (`definition-of-done` skill)
- [X] T010 [P] Screenshot the Timeline view at desktop and narrow widths with Iris (`take-screenshot` skill)
- [X] T011 [P] Run the `accessibility-reviewer` agent on resources/views/app/vaults/show.blade.php

## Dependencies

T001 first. T002 before T005 (same file). T003 parallel to T002. T004 after T002 and T003; T006 after T005. Polish after both stories. MVP is Phase 2 and 3 together: removing the header without moving the button loses **Add somebody**.
