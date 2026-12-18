---

description: "Task list for moving through the possessions screens without reloading"
---

# Tasks: Moving through the possessions screens without reloading

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by principle III. They assert the rendered contract (`x-target`, `x-merge`, `x-autofocus`, `id`), as `.claude/rules/testing.md` allows. Each test is written before the code it proves.

## Phase 1: Setup

- [X] T001 Cut the branch `2026-12-18-possessions-location-navigation` from an up to date `main`

## Phase 2: Foundational

None: no route, model or shared component changes.

## Phase 3: User Story 1, browsing locations in place (P1)

**Independent test**: spec US1.

- [X] T002 [US1] Test that the All possessions screen renders the container `possessions-browser` with `x-merge="replace"` and each location link with `x-target.push="possessions-browser"` in tests/Feature/Controllers/App/Vaults/PossessionLocationControllerTest.php
- [X] T003 [US1] Give the grid holding the locations and their content `id="possessions-browser"`, `x-merge="replace"` and `dim-when-busy`, and each location link `x-target.push="possessions-browser"` (research R1, R2) in resources/views/app/vaults/possessions/index.blade.php

## Phase 4: User Story 2, moving between the sections of a possession (P1)

**Independent test**: spec US2.

- [X] T004 [US2] Test that a possession's Overview renders the container `possession-section` with `x-merge="replace"` and each available section link with `x-target.push="possession-section"`, and that Documents stays a disabled entry without one, in tests/Feature/Controllers/App/Vaults/PossessionControllerTest.php
- [X] T005 [US2] Add `x-target.push="possession-section"` to each available section link (research R1) in resources/views/app/vaults/possessions/_sections.blade.php
- [X] T006 [US2] Give the grid including `_sections` `id="possession-section"`, `x-merge="replace"` and `dim-when-busy` (research R2) in resources/views/app/vaults/possessions/{show,timeline,transactions,insurance,valuations,provenance,maintenance,loans,locations}.blade.php
- [X] T007 [US2] Walk the nine sections in the browser, adding, editing and deleting one entry where a section allows it and opening the photo viewer (quickstart 3 and 4, FR-010); fix any component that breaks after a swap in its own file under resources/js/

## Phase 5: User Story 3, coming back and sharing (P2)

**Independent test**: spec US3.

- [X] T008 [US3] On `ajax:send` from a link that pushes history, mark the current entry once with `history.replaceState({ ...history.state, __ajax: true }, '')` (research R5) in resources/js/app.js
- [X] T009 [US3] On `ajax:after` for a request that pushed history, copy the response's `<title>` into `document.title` (research R4) in resources/js/app.js
- [X] T010 [US3] Run quickstart 5 and 8; if two quick picks leave the address bar on the first, skip the push of a response whose target was taken over (research R6) in resources/js/app.js

## Phase 6: User Story 4, keyboard and screen reader use (P2)

**Independent test**: spec US4.

- [X] T011 [US4] Extend T002 and T004 to assert that the current entry, and only it, carries `x-autofocus` beside `aria-current="page"` in tests/Feature/Controllers/App/Vaults/PossessionLocationControllerTest.php and PossessionControllerTest.php
- [X] T012 [US4] Add `x-autofocus` to the current location link (research R3) in resources/views/app/vaults/possessions/index.blade.php
- [X] T013 [US4] Add `x-autofocus` to the current section link (research R3) in resources/views/app/vaults/possessions/_sections.blade.php
- [X] T014 [US4] Run quickstart 2 and 6 with the keyboard and a screen reader

## Phase 7: Polish

- [X] T015 [P] Check contacts and reminders still filter, paginate and go back as before, now with the T008 and T009 listener (plan Risks)
- [X] T016 [P] Run quickstart 7, 9, 10 and 11 (new tab, scripts off, offline, deleted location, Arabic)
- [X] T017 [P] Write the What's new entry with the changelog skill in changelog/2026-12-18-*-possessions-navigation.md
- [X] T018 Run `php artisan test --filter=Possession`, then the `definition-of-done` checklist

## Dependencies

- T001 blocks everything.
- US1 and US2 are independent. US3 needs T003 or T005 to have a pushing link to try. US4 needs T003 and T005, and edits their files after them.
- T003 then T012 on index.blade.php; T005 then T013 on _sections.blade.php; T008, T009, T010 in order on app.js.
- Polish runs last; T018 after everything.

## Parallel examples

- US1 and US2 together: T002 and T004, then T003 and T005 with T006.
- US3 alongside US4: T008 to T010 touch only app.js, T011 to T013 only the views and tests.

## Implementation strategy

MVP is US1: the locations list stops reloading. US2 follows, then US3 and US4. Each phase ends green.
