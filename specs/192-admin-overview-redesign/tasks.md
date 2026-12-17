# Tasks: Admin overview redesign

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md). No data model and no contracts: nothing is stored or exposed. Tests are included, as the plan names them.

## Phase 1: Setup

- [X] T001 Create branch `2026-12-14-admin-overview-redesign` from an up-to-date `main` (repository root)

## Phase 2: Foundational

**Purpose**: the period reaches the view model. Blocks every story that shows the Acquisition panel.

- [X] T002 Create app/ViewModels/Admin/OverviewAcquisition.php with the constructor `(User $user, string $period)`, `PERIODS = ['7', '30', '90', '12m']` and `periodFrom(?string): string` falling back to `30`
- [X] T003 Read `period` with `$request->string('period')` in app/Http/Controllers/App/Admin/OverviewController.php, pass it to `OverviewViewModel`, and add `acquisition()` there returning one `OverviewAcquisition` through `once()` in app/ViewModels/Admin/OverviewViewModel.php

**Checkpoint**: the screen still renders as before.

## Phase 3: User Story 1, see how the instance is growing (P1) MVP

**Independent test**: with accounts created on different days, the panel shows **New accounts**, **Best day**, the readout and one bar per day, the best bar black.

- [X] T004 [US1] Add `bars()` (one per day in the administrator's time zone for 7, 30 and 90, one per calendar month for 12m, empty buckets kept, read from one `created_at` query and grouped in PHP), `newAccounts()` and `best()` (latest bucket wins a tie, null when no account) in app/ViewModels/Admin/OverviewAcquisition.php
- [X] T005 [US1] Add `ceiling()` (step of 1, 2 or 5 times a power of ten, at least 4), `guides()` and `labelledBars()` (first, last and a regular step, no overlap with the last) in app/ViewModels/Admin/OverviewAcquisition.php
- [X] T006 [P] [US1] Test in tests/Unit/ViewModels/Admin/OverviewAcquisitionTest.php: time zone cut at midnight, an account created just before and after it, a tie, an empty period, the ceiling for 0, 3, 31 and 400, labels for 7, 30 and 90 bars
- [X] T007 [P] [US1] Create resources/js/acquisition-chart.js (readout follows hover, focus and tap and returns to the best bar; one tab stop with arrows, Home and End) and register `acquisitionChart` in resources/js/app.js
- [X] T008 [US1] Create resources/views/app/admin/overview/_acquisition.blade.php: `x-panel` with the figures under `x-caption`, the readout, the scale and dashed guides, one `<button>` per bar with its own `aria-label`, the date labels and the **Open accounts** link in the footer
- [X] T009 [US1] Rewrite resources/views/app/admin/overview/index.blade.php in the order of the design, including the Acquisition partial, keeping the title, **Counted at**, **Count again** and the empty instance notice
- [X] T010 [US1] Feature test in tests/Feature/Controllers/App/Admin/OverviewControllerTest.php: the screen shows **Acquisition**, **New accounts**, **Best day** and a bar labelled with a count and a date

## Phase 4: User Story 2, change the period (P1)

**Independent test**: each of the four periods changes the figures, captions, bars and the chosen chip, and survives **Count again** and a reload.

- [X] T011 [US2] Add `options()` (label, url, selected), `captionLabel()` through `trans_choice`, `bestLabel()` (**Best day** or **Best month**) and `subtitle()` (by day or by month) in app/ViewModels/Admin/OverviewAcquisition.php
- [X] T012 [US2] Render the period chips as `x-chip` links with `data-turbo="true"` in resources/views/app/admin/overview/_acquisition.blade.php and make **Count again** in index.blade.php keep `period`
- [X] T013 [P] [US2] Test in tests/Unit/ViewModels/Admin/OverviewAcquisitionTest.php: fallback for an unknown period, 7, 30, 90 and 12 bars, the first month starting on the first of the month eleven months back, the captions at one and many
- [X] T014 [US2] Test in tests/Feature/Controllers/App/Admin/OverviewControllerTest.php: the chosen chip is current, **Count again** carries the period, `?period=abc` answers 200 on 30 days

## Phase 5: User Story 3, know at once whether anything needs me (P1)

**Independent test**: an empty queue reads **Nothing is waiting for you** with a tick, two waiting submissions read the count without a tick, and **Open moderation** leads to the queue both times.

- [X] T015 [US3] Add the one line panel under the title in resources/views/app/admin/overview/index.blade.php, with `check-circle` only when `awaitingModeration()` is 0, using the existing `moderationSentence()` for the waiting state
- [X] T016 [US3] Test in tests/Feature/Controllers/App/Admin/OverviewControllerTest.php: the empty state copy, then with two submitted versions the count and no tick, and the link to the moderation queue in both

## Phase 6: User Story 4, see who used the instance lately (P2)

**Independent test**: 29 signed in of 246 accounts reads 29, a bar at 12% and the sentence; one person reads the singular; nobody reads 0 with no share claimed.

- [X] T017 [US4] Add `signedInShare()` (nearest whole percent, never 0 above zero people) and `signedInSentence()` through `trans_choice`, and remove `accountsCreatedRecently()`, `newAccountsLabel()` and `NEW_ACCOUNT_DAYS` in app/ViewModels/Admin/OverviewViewModel.php
- [X] T018 [US4] Add the Activity panel with `x-meter` in resources/views/app/admin/overview/index.blade.php, beside the Email delivery panel on a wide screen
- [X] T019 [P] [US4] Test in tests/Unit/ViewModels/Admin/OverviewViewModelTest.php: 29 of 246 gives 12, 1 of 1000 gives 1, nobody gives 0 and no claim, the singular wording, and drop the test of the removed signed up figure

## Phase 7: User Story 5, check that the emails arrive (P2)

**Independent test**: 700 of 702 delivered reads 99.7%, a bar split by outcome and the four counts with their dots; 4999 of 5000 reads 99.9%, never 100%; no email reads a sentence and zeros.

- [X] T020 [US5] Add `deliveredShare()` (one decimal, rounded down below 100, null when no email) and `deliveredSentence()` in app/ViewModels/Admin/OverviewViewModel.php
- [X] T021 [US5] Rewrite the Email delivery panel in resources/views/app/admin/overview/index.blade.php: headline, the existing split bar kept as one `role="img"`, four counts each with its dot
- [X] T022 [P] [US5] Test in tests/Unit/ViewModels/Admin/OverviewViewModelTest.php: 99.7, 99.96 reads 99.9, all delivered reads 100, no email reads null

## Phase 8: User Story 6, see what the instance holds (P2)

**Independent test**: the six figures appear in order, in one panel, with thousands grouped by the administrator's number format.

- [X] T023 [US6] Add `holds()` returning label, value and icon for the six figures with counts formatted by `$user->number_format` in app/ViewModels/Admin/OverviewViewModel.php
- [X] T024 [US6] Add the What the instance holds panel at the bottom of resources/views/app/admin/overview/index.blade.php: two columns on a phone, three on a tablet, six on a wide screen
- [X] T025 [P] [US6] Test in tests/Unit/ViewModels/Admin/OverviewViewModelTest.php: the order of the six figures and 11769 read with a thousands separator

## Phase 9: User Story 7, a phone and a new instance (P1)

**Independent test**: at 320, 768 and 1280 pixels nothing scrolls sideways, and an instance with no account shows zeros and an empty chart.

- [X] T026 [US7] Test in tests/Feature/Controllers/App/Admin/OverviewControllerTest.php: with no account the notice shows, every period answers 200 and the chart holds no bar taller than zero
- [ ] T027 [US7] Run the screen with agent-browser at 320, 768 and 1280 pixels in the default, 12 months, waiting queue and empty instance states, fix every overflow and 44 pixel target found, and inspect the screenshots
- [ ] T028 [US7] Check hover, keyboard and touch on the chart in the browser and record a short clip, with reduced motion on and off

## Phase 10: Polish

- [X] T029 Remove what the redesign left unused: `signedInLabel()` if replaced, old panel markup, and strings no code asks for any more
- [X] T030 Run `php artisan monica:localize` and translate every reported string in every locale with the translations skill, then `php artisan monica:localize --check`
- [ ] T031 Write the What's new entry with the changelog skill
- [ ] T032 Run the definition-of-done skill: Pint, PHPStan, `reuse lint`, the admin feature tests and the full suite
- [ ] T033 Walk the by hand table of quickstart.md

## Dependencies

- T001, then T002 and T003, then every story.
- US1 (T004 to T010) before US2, which extends its view model, partial and tests.
- US3, US4, US5 and US6 need only T009 and may follow in any order. They all edit index.blade.php, so their view tasks run one after another. Their test tasks marked [P] touch other files.
- US7 closes after US1 to US6.
- Polish closes everything.

## Parallel examples

- After T005: T006 and T007 together.
- After T009: T017 with T020 and T023, since each is a method in the view model, as long as they are merged by hand into one file.
- T019, T022 and T025 together once their methods exist.

## Strategy

MVP is Phase 1 to Phase 3: the Acquisition panel at the default period. Then US2 for the period choice, the other panels in priority order, and US7 to check phone and empty states before Polish.
