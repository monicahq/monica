# Tasks: Dashboard with a side column

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/dashboard-sections.md](contracts/dashboard-sections.md). Tests are included: the plan names them.

## Phase 1: Setup

- [X] T001 Read the `migrations`, `actions`, `controllers`, `view-models`, `views`, `routes` and `api-writer` skills, and `.claude/rules/components.md`, before writing any file (repository root)

## Phase 2: Foundational

- [X] T002 Create the migration adding `users.dashboard_expanded_sections` (data-model.md `users.dashboard_expanded_sections`) in database/migrations/2026_12_12_000000_add_dashboard_expanded_sections_to_users_table.php, and run it
- [X] T003 [P] Create `DashboardSectionEnum` with its cases, labels (`Translatable`) and order (data-model.md `DashboardSectionEnum`) in app/Enums/DashboardSectionEnum.php
- [X] T004 Add the cast, the docblock property and `expandedDashboardSections()` returning the enum list in app/Models/User.php
- [X] T005 Create `UpdateDashboardSections` storing a unique, enum-ordered list (data-model.md Rules) in app/Actions/UpdateDashboardSections.php, with its test in tests/Unit/Actions/UpdateDashboardSectionsTest.php

## Phase 3: User Story 1, everything on one screen (P1)

**Independent test**: `vaults.show` shows the header, today's timeline and the offered sections; the four old addresses answer 404.

- [X] T006 [US1] Add people rows (at most five, name, avatar, url, one short line, warning flag) to app/ViewModels/Vaults/VaultDashboardAttention.php and app/ViewModels/Vaults/VaultDashboardKeepInTouch.php, with tests in their existing test files
- [X] T007 [US1] Replace `tabs()`, `currentView()` and `keepInTouchList()` with `sections()` (offered sections in enum order, each with key, label, count, people, empty line, View all URL, expanded flag) in app/ViewModels/Vaults/VaultDashboardViewModel.php, and rewrite tests/Unit/ViewModels/Vaults/VaultDashboardViewModelTest.php
- [X] T008 [US1] Rewrite resources/views/app/vaults/show.blade.php: `x-page-header` “Dashboard” with its line and both buttons, paywall prompt, `lifeEventPanel` scope around header and body, two columns with today's timeline block (buttons removed) and the side column (plan Design 1 to 3)
- [X] T009 [P] [US1] Create the section partial (heading button, count, list, empty line, View all, warning frame for attention) in resources/views/app/vaults/_dashboard-section.blade.php
- [X] T010 [US1] Remove the four `vaults.dashboard.*` routes from routes/web.php and delete app/Http/Controllers/App/Vaults/VaultDashboardController.php, app/ViewModels/Vaults/VaultKeepInTouchViewModel.php, tests/Unit/ViewModels/Vaults/VaultKeepInTouchViewModelTest.php, resources/views/app/vaults/_attention-dates.blade.php and resources/views/app/vaults/keep-in-touch/_row.blade.php (after checking nothing else includes them)
- [X] T011 [US1] Drop `routeName()` from app/Enums/KeepInTouchViewEnum.php; drop the `return` branch in app/Http/Controllers/App/Vaults/ContactRhythmController.php and ContactRhythmSnoozeController.php; link app/Http/Resources/ContactRhythmResource.php and app/Actions/SendKeepInTouchDigest.php to `vaults.keepInTouch.index` (research R6); update their tests
- [X] T012 [US1] Update tests/Feature/Controllers/App/Vaults/VaultControllerTest.php: header copy, both buttons, the ceiling refusal and its reason, sections rendered, Keep in touch absent without a rhythm, old URLs 404; fix every other test naming the removed routes (`grep -rn "vaults.dashboard\." tests`)

## Phase 4: User Story 2, a collapsed section stays collapsed (P1)

**Independent test**: expand a section, reload, find it expanded; the API reads and writes the same list.

- [X] T013 [US2] Add `PUT vaults/{vault}/dashboard/sections/{section}` (contracts/dashboard-sections.md, Web) in routes/web.php and app/Http/Controllers/App/Vaults/DashboardSectionController.php, with tests in tests/Feature/Controllers/App/Vaults/DashboardSectionControllerTest.php
- [X] T014 [US2] Wrap each section heading in the `PUT` form with `x-target="dashboard-section-{key}"`, `aria-expanded` and `aria-controls` in resources/views/app/vaults/_dashboard-section.blade.php
- [X] T015 [P] [US2] Add `PUT /api/v1/me/dashboard-sections` (contracts/dashboard-sections.md, API) in routes/api.php and app/Http/Controllers/Api/MeDashboardSectionController.php, the field in app/Http/Resources/UserResource.php, with tests in tests/Feature/Controllers/Api/MeDashboardSectionControllerTest.php
- [X] T016 [P] [US2] Document the endpoint and the field in resources/docs/api/03-profile.php and resources/docs/api-changelog/2026-12-12.php (`api-docs-writer` skill)

## Phase 5: User Story 3, the new shell (P2)

**Independent test**: a vault screen, a settings screen and support show the new frame with every control of today reachable.

- [X] T017 [US3] Move the rule deciding the plan offer from app/View/Components/Shell.php into `FullAccessOfferViewModel::forScreen()` in app/ViewModels/FullAccessOfferViewModel.php (research R4)
- [X] T018 [US3] Recast resources/views/components/full-access-offer.blade.php as the sidebar card (title, meters, Upgrade, dismiss form unchanged)
- [X] T019 [US3] Add the plan card and the footer row (account menu with avatar and name, notifications, theme) to resources/views/components/nav-drawer/container.blade.php, and accept a `header` slot replacing the product link
- [X] T020 [US3] Move the vault switcher from resources/views/components/breadcrumb/vault.blade.php (and app/View/Components/Breadcrumb/Vault.php) into the header slot of resources/views/components/vault/sidebar.blade.php (app/View/Components/Vault/Sidebar.php), with the plan badge; the breadcrumb starts with the vault name as a link (research R5)
- [X] T021 [US3] Strip the top bar in resources/views/layouts/shell.blade.php to menu button, breadcrumb and links; drop its search field and the banner; give resources/views/components/bar-links.blade.php a prop leaving out notifications, theme and account menu, keeping them for resources/views/layouts/account.blade.php
- [X] T022 [US3] Update the shell and component view tests (tests/Feature/Views/Layouts, tests/Feature/Views/Components/BreadcrumbVaultTest.php, full access offer tests) to the new places of each control

## Phase 6: Polish

- [X] T023 Run `php artisan monica:localize`, then translate the new phrases with Sonnet subagents (`translations` skill) and `--check`
- [X] T024 [P] Update the dashboard pages of docs/portal/en (`writer` skill), including 2-start-here/3-record-your-first-person.md
- [X] T025 Rewrite changelog/2026-12-12-01M9KWXRSRFRX8MA2SAQ899WVX-vault-dashboard-header.md for this design, retake its screenshot, and retranslate (`changelog` skill)
- [X] T026 Run Pint, PHPStan, `composer test:parallel` and `uvx --from 'reuse[charset-normalizer]' reuse lint` (`definition-of-done` skill)
- [X] T027 [P] Screenshot the dashboard and a settings screen at desktop and narrow widths with Iris, and compare with the design
- [X] T028 [P] Run the `accessibility-reviewer` and `rules-reviewer` agents on the change

## Dependencies

Setup, then T002 to T005. US1 (T006 to T012) before US2 (T013 to T016), as T014 edits T009's partial. US3 (T017 to T022) depends only on Phase 2 and can run beside US1 and US2; T020 and T021 touch the shell every screen uses, so run the whole suite after them. Polish last. Parallel: T003 with T002; T009 with T006 and T007; T015 and T016 with T013 and T014; T024, T027 and T028 together. MVP: US1 plus US2, the dashboard itself; US3 ships in the same change but can be reviewed apart.
