# Tasks: Contact list filters in dropdowns

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/web.md](contracts/web.md), [contracts/api.md](contracts/api.md). Tests are included: the plan names them.

## Phase 1: Setup

- [X] T001 Create branch `2026-12-14-contact-list-filter-dropdowns` from an up-to-date `main` (repository root)

## Phase 2: Foundational

**Purpose**: the menu every dropdown uses, and URLs that carry every filter. Blocks every story.

- [X] T002 [P] Add `width="filter"` to resources/views/components/actions-menu/index.blade.php: the panel takes `x-anchor.bottom-start.offset.6="$refs.menuTrigger"` instead of the absolute side classes, `w-64 max-w-[calc(100vw-2rem)] max-h-[min(24rem,60vh)] overflow-y-auto`; no other width changes (plan Design 5, research R2)
- [X] T003 [P] Test in tests/Feature/Views/Components/ActionsMenuTest.php that `width="filter"` binds the panel to the trigger through `x-anchor`
- [X] T004 Add `groupIds` (list of int, default `[]`) to the constructor of app/ViewModels/Vaults/ContactsViewModel.php and make the private `url()` take overrides for grouping, life state, categories and groups so each menu entry builds its URL from it, always carrying query, sort, direction, size, `categories[]`, `groups[]` (as uuids) and the template parameters (plan Design 4, research R5, data-model.md address parameters)

**Checkpoint**: the screen still renders as before.

## Phase 3: User Story 1, one row of dropdowns (P1) MVP

**Independent test**: the screen shows **Show** and **Status** dropdowns reading the current choice; picking an entry narrows the list and keeps the other choices.

- [X] T005 [US1] Add `scopeMenu()` and `lifeStateMenu()` returning `{label, entries: list<{label, count, url, checked}>}` in app/ViewModels/Vaults/ContactsViewModel.php; the status default reads **Living and deceased**; remove `filters()` and `lifeStates()` (contracts/web.md filter row)
- [X] T006 [US1] Replace the grouping chips and the life state chips with a `flex flex-wrap items-center gap-2` row of two `x-actions-menu variant="secondary" align="left" width="filter"` (glyphs `people` and `heart`, trigger text truncated at `max-w-48`, an `x-caption` title, `x-actions-menu.item :href :checked x-target.push="contacts"` entries with muted count and check glyph), followed by an `ms-auto` group holding **Customise view** and the search, in resources/views/app/vaults/contacts/index.blade.php (plan Design 6)
- [X] T007 [US1] Test in tests/Unit/ViewModels/Vaults/ContactsViewModelTest.php: default labels **Everybody** and **Living and deceased**; the chosen entry is checked; an entry URL keeps the query, sort and the other choices
- [X] T008 [US1] Rewrite the screen render test in tests/Feature/Controllers/App/Vaults/ContactControllerTest.php to assert the captions **Show** and **Status** and the `menuitemradio` entries, and drop assertions on the chips

## Phase 4: User Story 2, categories become a dropdown (P1)

**Independent test**: with two categories held, choose one, both, then **Any category**; the list and the trigger follow. With none held, no dropdown.

- [X] T009 [US2] Add `categoryMenu()` (null when nothing is held) in app/ViewModels/Vaults/ContactsViewModel.php: **Any category** empties, each category entry toggles its id, label is **Any category**, the name, or `trans_choice(':count category|:count categories', $n)`; remove `categories()` and `categoryIds()` once unused (data-model.md Category, research R8)
- [X] T010 [US2] Replace the categories form and **Show these people** with the **Category** dropdown (glyph `tag`) in resources/views/app/vaults/contacts/index.blade.php; drop the `categories[]` hidden inputs that fed the form and keep those of the search form
- [X] T011 [US2] Test in tests/Unit/ViewModels/Vaults/ContactsViewModelTest.php: toggle on and off, **Any category** empties, label for one and for two, null when nothing is held

## Phase 5: User Story 3, narrow the list to a group (P1)

**Independent test**: in a vault with two groups, one person in both and one who left, choose one group, both, then **Any group**; with no group or the flag off, no dropdown.

- [X] T012 [US3] Add `scopeInAnyGroup(Builder $query, array $groupIds)` to app/Models/Contact.php per data-model.md Group and its Rules (current, not deleted, any of; listed once) (plan Design 1, research R4)
- [X] T013 [P] [US3] Test in tests/Unit/Models/ContactTest.php: current members of any chosen group listed; a member who left, a deleted membership and a deleted group left out; twice-joined listed once
- [X] T014 [US3] In app/Http/Controllers/App/Vaults/ContactController.php, drop `groups` when `FlagState::isOn('groups', $account)` is off, otherwise validate each as a uuid of a group of this vault not deleted, resolve to ids, pass `groupIds`, and keep `groups` on the redirect without a filter (data-model.md Rules, research R6)
- [X] T015 [US3] In app/ViewModels/Vaults/ContactsViewModel.php apply `inAnyGroup()` in `matching()` and the matching count, count groups in `isNarrowed()`, and add `groupMenu()`: null with the flag off or no group in the vault; groups by name, current members within the grouping counted in one grouped query; toggle, **Any group** and `trans_choice(':count group|:count groups', $n)` as for categories
- [X] T016 [US3] Add the **Group** dropdown (glyph `people`, or the groups icon used in the vault sidebar) after **Category**, and `groups[]` hidden inputs in the search form, in resources/views/app/vaults/contacts/index.blade.php
- [X] T017 [US3] Test in tests/Unit/ViewModels/Vaults/ContactsViewModelTest.php: `groupMenu()` null with no group and with the flag off (`Feature::flushCache()`), counts follow the grouping, labels for one and two, a group plus a category narrows to both
- [X] T018 [US3] Test in tests/Feature/Controllers/App/Vaults/ContactControllerTest.php: a group of another vault is refused; the redirect without a filter keeps `groups`

## Phase 6: User Story 4, the group filter through the API (P2)

**Independent test**: the API narrows to a group, refuses another vault's group, ignores the parameter with the flag off.

- [X] T019 [US4] Validate and apply `groups[]` in app/Http/Controllers/Api/ContactController.php as T014 does, with `inAnyGroup()` after `holdingAnyCategory()` (contracts/api.md, data-model.md Rules)
- [X] T020 [P] [US4] Add `groups` to the schema and the description of app/Mcp/Tools/ListContacts.php (contracts/api.md)
- [X] T021 [P] [US4] Document `groups[]` after `categories[]` in resources/docs/api/06-contacts.php (`api-docs-writer` skill)
- [X] T022 [US4] Test in tests/Feature/Controllers/Api/ContactControllerTest.php: `groups[]` narrows; another vault's group answers 422; ignored with the flag off

## Phase 7: User Story 5, clear every filter at once (P2)

**Independent test**: with an entry chosen in each dropdown and a search, **Clear** resets the four and keeps the search.

- [X] T023 [US5] Add `hasFilters()` and `clearUrl()` (grouping Everyone, no life state, categories or groups; keeps query, sort, direction, size and template parameters) in app/ViewModels/Vaults/ContactsViewModel.php
- [X] T024 [US5] Show **Clear** (`x-button variant="ghost" size="small"`, `x-target.push="contacts"`) after the dropdowns when `hasFilters()` in resources/views/app/vaults/contacts/index.blade.php
- [X] T025 [US5] Test `clearUrl()` and `hasFilters()` in tests/Unit/ViewModels/Vaults/ContactsViewModelTest.php

## Phase 8: User Story 6, a phone gets the same filters (P1)

**Independent test**: at 320, 375 and 430 px, no sideways scroll; every menu inside the screen; twenty groups scroll inside the menu.

- [X] T026 [US6] Remove the sideways scroll classes of the old chip row and make the search group `max-sm:w-full` on its own line under the dropdowns in resources/views/app/vaults/contacts/index.blade.php; check every trigger and entry is at least 24 by 24 px
- [X] T027 [US6] Screenshot with Iris at 1280, 430, 375 and 320 px with each menu open, with long names and twenty groups, and inspect each (`take-screenshot` skill, quickstart.md step 6)

## Phase 9: User Story 7, Statistics joins More actions (P3)

- [X] T028 [US7] Remove the `max-sm:hidden` **Statistics** button and the `sm:hidden` class of its menu entry in resources/views/app/vaults/contacts/index.blade.php

## Phase 10: Polish

- [X] T029 Run `php artisan monica:localize`, translate the new phrases in every locale with Sonnet subagents (`translations` skill), then `--check`
- [X] T030 [P] Rewrite the Filter the list section of docs/portal/en/3-people/4-find-people.md and its fr_FR and nl_NL copies for the dropdowns and the group filter (`writer` skill)
- [X] T031 [P] Write the changelog entry in changelog/ (`changelog` skill)
- [X] T032 Run Pint, PHPStan, the affected test files, `composer test:parallel` and `reuse lint` (`definition-of-done` skill)
- [X] T033 Walk quickstart.md by hand, keyboard only included

## Dependencies

T001 first. Phase 2 before every story; T002 and T003 in parallel with T004. US1 before US2, US3 and US5, which add to the same row and view model. T012 before T014, T015 and T019. US3 before US4 for the shared scope. US6 after the row holds all four dropdowns. US7 is independent of the others. Polish last.

Parallel: T002 with T004; T013 with T014; T020 and T021 with T019; T030 and T031 with each other.

## Implementation strategy

MVP is Phases 2 to 4: the two dropdowns and categories, with nothing of today lost. Groups (Phases 5 and 6) follow, then **Clear**, the phone pass, and **Statistics**. Ship them together: the phone pass is only meaningful once the row is complete.
