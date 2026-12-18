---

description: "Task list for the main photo in the list of possessions"
---

# Tasks: Main photo in the list of possessions

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by principle III, in the view model that owns what the screen shows (`.claude/rules/testing.md`). Each test is written before the code it proves and seen failing.

## Phase 1: Setup

- [X] T001 Cut the branch `2026-12-18-possession-list-photo` from an up to date `main`, carrying specs/202-possession-list-photo/

## Phase 2: Foundational

- [X] T002 Eager load only the main photo, `'photos' => fn (BelongsToMany $query) => $query->wherePivot('is_main', true)` (research R1), in `possessions()` of app/ViewModels/Vaults/PossessionsViewModel.php

**Checkpoint**: the list loads each possession's main photo in one query; nothing is drawn yet.

## Phase 3: User Story 1, recognising a possession at a glance (P1) MVP

**Independent Test**: `php artisan test --filter=PossessionsViewModelTest` passes; at /vaults/personal/possessions a possession with photos shows its main photo, one without keeps its icon, for all locations and for one.

- [X] T003 [US1] Test that a featured and a non featured possession, each with a secondary photo attached before its main one, give the `files.variants.show` URL at `Possession::PHOTO_PREVIEW_PIXELS` of the main one in `featured()` and `others()`, in tests/Unit/ViewModels/Vaults/PossessionsViewModelTest.php
- [X] T004 [US1] Extend `it_describes_each_possession_with_its_type_place_value_and_whether_it_is_lent` with `'photoUrl' => null` for a possession without photo, in tests/Unit/ViewModels/Vaults/PossessionsViewModelTest.php
- [X] T005 [US1] Test that `featured()` plus `others()` run as many queries for 3 as for 12 possessions with photos, as `ContactsViewModelTest` does (research R5), in tests/Unit/ViewModels/Vaults/PossessionsViewModelTest.php
- [X] T006 [US1] Add `photoUrl` (the preview route of `$possession->photos->first()`, or null; research R2) to `row()` and `photoUrl: ?string` to the `@return` shapes of `featured()`, `others()` and `row()` in app/ViewModels/Vaults/PossessionsViewModel.php
- [X] T007 [US1] In both loops, draw `<x-image>` at `size-8`, `rounded-md`, `object-cover`, `bg-card`, `ring-1 ring-hairline`, `alt=""`, 32 by 32, lazy, when `photoUrl` is set, the tinted icon span otherwise (research R3), in resources/views/app/vaults/possessions/index.blade.php

**Checkpoint**: the MVP; the list shows main photos.

## Phase 4: User Story 2, the photo leads to the possession (P2)

**Independent Test**: on the list, a click on a photo opens the possession's page, and Tab stops once per possession, on its name.

- [X] T008 [US2] Check in the browser that the name link's `after:absolute` overlay covers the photo in a featured card and a row, and that the image adds no focus stop or accessible name; adjust the stacking in resources/views/app/vaults/possessions/index.blade.php only if it does not

## Phase 5: Polish

- [X] T009 [P] Say in "Find what you own" that a possession with photos shows its main photo in the list, with the writer skill, in docs/portal/en/9-templates-and-customisation/16-possessions.md
- [X] T010 [P] Write the What's new entry with the changelog skill in changelog/
- [X] T011 Translate the changed paragraph of the help page in every other locale, with the translations skill, in docs/portal/*/9-templates-and-customisation/16-possessions.md, and confirm `php artisan monica:localize --check` reports nothing
- [X] T012 Walk every row of quickstart.md and take screenshots of the list light, dark and in Arabic, with the take-screenshot skill
- [X] T013 Run the definition-of-done skill (tests, Pint, PHPStan, `reuse lint`) over the branch
- [X] T014 Record the feature in docs/FEATURES.md with the feature-documentator skill

## Dependencies

- T001, then T002, block everything.
- T003, T004, T005 before T006; T006 before T007; T007 before T008 and T012.
- T011 after T009; T013 after every other task but T014; T014 last.

## Parallel examples

- US1: none, its tests share one file; T009 and T010 can run beside it once T002 is done.
- Polish: T009 and T010 together.

## Implementation strategy

MVP is Phases 1 to 3: the list shows main photos. US2 is a check of what the MVP already gives, then Polish. Each phase ends green.
