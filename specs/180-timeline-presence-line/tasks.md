# Tasks: Name the user last on a timeline when they were there

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution principle III; each story writes its tests first.

## Phase 1: Setup

None. No dependency, schema or configuration change.

## Phase 2: Foundational

None. `life_events.user_was_there` already exists (spec 171).

## Phase 3: User Story 1, the contact timeline (P1) MVP

**Independent test**: the acceptance scenarios of story 1, through `ContactTimelineBlockTest` and the contact page.

- [X] T001 [P] [US1] Add tests to tests/Unit/ViewModels/Vaults/ContactTimelineBlockTest.php: `userWasThere` follows the switch; an `is_me` participant is left out of `with` when it is on and kept when it is off; on the `is_me` contact’s own timeline `userWasThere` is false
- [X] T002 [US1] Add `userWasThere` to the entry and leave the `is_me` participant out of `with` when it is set, per plan “Rules per file”, in app/ViewModels/Vaults/ContactTimelineBlock.php (array shape docblock included)
- [X] T003 [US1] Show the paragraph when `with` is not empty or `userWasThere` is true, and pick `With you`, `With :names and you` or `With :names` (research R2), in resources/views/app/vaults/contacts/_timeline.blade.php
- [X] T004 [US1] Assert the contact page reads “With Dwight and you” for an attended event and “With Dwight” otherwise, in tests/Feature/Controllers/App/Vaults/ContactLifeEventControllerTest.php, or the feature test that renders the contact timeline if that one does not

## Phase 4: User Story 2, the vault dashboard (P1)

**Independent test**: the acceptance scenarios of story 2, through `DashboardTimelineBlockTest` and the dashboard.

- [X] T005 [P] [US2] Add tests to tests/Unit/ViewModels/Vaults/DashboardTimelineBlockTest.php: `userWasThere` follows the switch; an `is_me` participant is left out of `with` when it is on and kept when it is off
- [X] T006 [US2] Select `life_events.user_was_there`, add `userWasThere` to the entry and leave the `is_me` participant out of `with` when it is set, in app/ViewModels/Vaults/DashboardTimelineBlock.php (array shape docblock included)
- [X] T007 [US2] Apply the same phrase choice as T003 in resources/views/app/vaults/_timeline.blade.php
- [X] T008 [US2] Assert the dashboard reads “With Jim, Dwight and you” for an attended event, in tests/Feature/Controllers/App/Vaults/VaultControllerTest.php

## Phase 5: Polish

- [X] T009 Translate `With you` and `With :names and you` in every locale with `php artisan monica:localize` and the translations skill (subagents on sonnet), then run `php artisan monica:localize --check`, in lang/*.json
- [X] T010 [P] Write the What’s new entry with the changelog skill, in changelog/
- [X] T011 Run quickstart.md, including tests/Unit/ViewModels/Vaults/DashboardTimelineBlockBenchmarkTest.php, then the definition-of-done skill

## Dependencies

- US1 (T001 to T004) and US2 (T005 to T008) are independent; within each, the test comes first, then view model, template, screen test.
- T009 needs T003 and T007, since `monica:localize` reads the strings from the templates. T011 comes last.

## Parallel examples

- T001 and T005 together; then T002 and T006 together; then T003 and T007.
- T010 with any task.

## Implementation strategy

MVP is US1: the contact page is where the missing information is noticed. US2 follows in the same pull request, so the two timelines never disagree.
