# Tasks: Life events that last several days

**Input**: [spec.md](./spec.md), [plan.md](./plan.md), [research.md](./research.md), [contracts/interfaces.md](./contracts/interfaces.md), [quickstart.md](./quickstart.md)

**Tests**: required by constitution principle III. Each test task is seen failing before the task that makes it pass.

No setup phase: there is no migration, dependency or new folder.

## Phase 1: Foundational

**Purpose**: the rule on dates, which stories 1 and 4 both send through.

- [X] T001 [P] Test that an end before the start is refused, an equal end is stored as null, and an import keeps the life event but drops an end that is not after the start (R1), in tests/Unit/Actions/CreateLifeEventTest.php
- [X] T002 [P] Test that an update keeps an absent end, removes null, replaces a date, refuses a kept end before the new start, refuses a new end below day precision and keeps the stored one, also through a change of type (R1), in tests/Unit/Actions/UpdateLifeEventTest.php
- [X] T003 Create the exception, shaped as LifeEventCannotBeInPerson, in app/Exceptions/LifeEventPeriodIsInvalid.php
- [X] T004 Apply the rule to `endedOn`, imports included (R1), in app/Actions/CreateLifeEvent.php
- [X] T005 Add `changesEndedOn` and `endedOn` and apply the rule (R1) in app/Actions/UpdateLifeEvent.php

**Checkpoint**: T001 and T002 pass, and no screen or endpoint has changed.

## Phase 2: User Story 1 - Record and correct a period (Priority: P1) 🎯 MVP

**Goal**: the end date can be added, changed and removed in both forms.

**Independent Test**: quickstart, browser steps 1 to 3, reading the period in the details of the life event.

- [X] T006 [P] [US1] Test that the end date is stored and its refusal lands on `ended_on` with the input kept, in tests/Feature/Controllers/App/Vaults/VaultLifeEventControllerTest.php
- [X] T007 [P] [US1] Test the same on creation and update, and that an empty `ended_on` removes the end date, in tests/Feature/Controllers/App/Vaults/ContactLifeEventControllerTest.php
- [X] T008 [P] [US1] Test the same on creation in tests/Feature/Controllers/App/Vaults/GroupLifeEventControllerTest.php
- [X] T009 [P] [US1] Test the end date of the projection when new, when editing, after a refusal, and on an imprecise date with and without a stored end, in tests/Unit/ViewModels/Vaults/LifeEventFormBlockTest.php
- [X] T010 [P] [US1] Test the markup contract of contracts/interfaces.md in tests/Feature/Views/Components/LifeEventEndDateTest.php (new)
- [X] T011 [US1] Add `ended_on` as a nullable date in app/Http/Requests/SaveLifeEventRequest.php
- [X] T012 [US1] Pass the end date and turn the exception into an error on `ended_on` in app/Http/Controllers/App/Vaults/VaultLifeEventController.php
- [X] T013 [US1] Do the same in `create()` and `update()`, the update always sending `changesEndedOn: true`, in app/Http/Controllers/App/Vaults/ContactLifeEventController.php
- [X] T014 [US1] Validate and pass the end date, with the same error, in app/Http/Controllers/App/Vaults/GroupLifeEventController.php
- [X] T015 [P] [US1] Write the state of the end date (add, remove, focus, reset, count of days read as UTC, plural wording) (R5) in resources/js/life-event-period.js (new)
- [X] T016 [US1] Write the Add button, date input, hidden `ended_on`, live count, error and Remove (R5) in resources/views/components/life-event-end-date.blade.php (new)
- [X] T017 [US1] Add the end date and the count wordings to `projection()` in app/ViewModels/Vaults/LifeEventFormBlock.php
- [X] T018 [US1] Merge the state into the panel and reset it in `cancel()` in resources/js/life-event-panel.js
- [X] T019 [US1] Place the component under the date in resources/views/app/vaults/contacts/_life-event-panel.blade.php
- [X] T020 [US1] Add the end date to `composer()`, with its value after a refusal, in app/ViewModels/Vaults/GroupOverviewViewModel.php and test it in tests/Unit/ViewModels/Vaults/GroupOverviewViewModelTest.php
- [X] T021 [US1] Merge the state and bind the start date in resources/js/group-composer.js and resources/views/app/vaults/groups/_composer.blade.php
- [X] T022 [US1] Run quickstart browser steps 1 to 3 on the three forms, with the keyboard alone too, over resources/views/components/life-event-end-date.blade.php

**Checkpoint**: a period can be recorded, corrected and read in the details.

## Phase 3: User Story 2 - Read periods on the timelines (Priority: P1)

**Goal**: the three timelines and the Markdown export write the period.

**Independent Test**: quickstart, browser steps 4, 5 and 7, with periods from factories.

- [X] T023 [P] [US2] Test the dates within a month, across years, with and without the year, below day precision, and the number of days, in tests/Unit/ViewModels/Vaults/LifeEventPeriodTest.php (new)
- [X] T024 [P] [US2] Test that a period is listed once under its start, and its relative line before, on the first, middle and last day, and after, in tests/Unit/ViewModels/Vaults/DashboardTimelineBlockTest.php
- [X] T025 [P] [US2] Test a period alone and beside a duration, and a duration alone unchanged, in tests/Unit/ViewModels/Vaults/ContactTimelineBlockTest.php
- [X] T026 [P] [US2] Test a period in tests/Unit/ViewModels/Vaults/GroupHistoryBlockTest.php
- [X] T027 [P] [US2] Test a period alone and beside a duration in tests/Unit/ViewModels/Vaults/ContactMarkdownViewModelTest.php
- [X] T028 [US2] Write the dates and the number of days (R4) in app/ViewModels/Vaults/LifeEventPeriod.php (new)
- [X] T029 [US2] Select `ended_on`, write the period and its relative line in app/ViewModels/Vaults/DashboardTimelineBlock.php and DashboardTimelineEvent.php
- [X] T030 [US2] Show the number of days under the dates, and check the narrow date column (R8, #8364), in resources/views/app/vaults/_timeline.blade.php
- [X] T031 [P] [US2] Select `ended_on` and `date_precision`, write the period and label the duration beside it in app/ViewModels/Vaults/ContactTimelineBlock.php
- [X] T032 [P] [US2] Write the period in app/ViewModels/Vaults/GroupHistoryBlock.php
- [X] T033 [P] [US2] Write the period and label the duration beside it in app/ViewModels/Vaults/ContactMarkdownViewModel.php
- [X] T034 [US2] Run quickstart browser steps 4, 5 and 7 and capture each timeline, over resources/views/app/vaults/_timeline.blade.php, contacts/_timeline.blade.php and groups/_history.blade.php

**Checkpoint**: stories 1 and 2 answer the issue on screen.

## Phase 4: User Story 3 - Last in touch follows the period (Priority: P2)

**Goal**: Last in touch advances each day of a period and stops on its last day.

**Independent Test**: quickstart, Last in touch.

- [X] T035 [P] [US3] Test Last in touch for a period over, under way, ahead, not attended, imprecise, beside a later single day, and after its end is changed or removed, in tests/Unit/Actions/RecountsLifeEventsTest.php
- [X] T036 [P] [US3] Test each day from December 18 to 24, several missed nights ending after the trip, and no remembered run (R3), in tests/Unit/Jobs/RecordLastInTouchOfTheDayTest.php
- [X] T037 [US3] Take the latest last day capped at today (R2, #8421) in app/Actions/RecountsLifeEvents.php and update its docblock
- [X] T038 [US3] Apply the same in `countOn()`, keeping `last_life_event_at` on the start, in app/Actions/CreateLifeEvent.php
- [X] T039 [US3] Select the periods under way or ended since the last run (R3) in app/Jobs/RecordLastInTouchOfTheDay.php

**Checkpoint**: Last seen and Last in touch agree on every day of User Story 3.

## Phase 5: User Story 4 - Use periods through the API and an assistant (Priority: P2)

**Goal**: the two creations and the update take `ended_on`.

**Independent Test**: quickstart, API.

- [X] T040 [P] [US4] Test creation, the three updates, a wrong format, and the refusal when only the start moves, in tests/Feature/Controllers/Api/LifeEventControllerTest.php
- [X] T041 [P] [US4] Test creation and its refusal in tests/Feature/Controllers/Api/GroupLifeEventControllerTest.php
- [X] T042 [US4] Accept `ended_on` on creation and update, with `changesEndedOn` from its presence, in app/Http/Controllers/Api/LifeEventController.php
- [X] T043 [US4] Accept `ended_on` on creation in app/Http/Controllers/Api/GroupLifeEventController.php
- [X] T044 [US4] Add `ended_on` to the schemas and shorten descriptions by as many bytes (R7) in app/Mcp/Tools/CreateLifeEvent.php, UpdateLifeEvent.php and CreateGroupLifeEvent.php, until tests/Feature/Mcp/McpToolListSizeTest.php passes unchanged
- [X] T045 [US4] Describe the field in resources/docs/api/22-life-events.php, 29-group-activities.php and a new entry of resources/docs/api-changelog/ with the api-docs-writer skill

**Checkpoint**: the same period gives the same result from the form, the API and MCP (SC-003).

## Phase 6: User Story 5 - Write a duration in days (Priority: P3)

**Goal**: the duration takes days.

**Independent Test**: quickstart, browser step 6.

- [X] T046 [US5] Test that 4,320 minutes open as 3 days, 1,500 as 25 hours and 90 as 90 minutes in tests/Unit/ViewModels/Vaults/LifeEventFormBlockTest.php
- [X] T047 [US5] Open a duration in the largest unit that divides it (R6) in `duration()` of app/ViewModels/Vaults/LifeEventFormBlock.php
- [X] T048 [US5] Add the unit "days" in resources/js/life-event-panel.js and resources/views/app/vaults/contacts/_life-event-panel.blade.php, then run quickstart step 6

## Phase 7: Polish

- [X] T049 [P] Record the end date rules and the choice made for timelines, leaving the journal question open, in spec/models/036-life-event-not-yet.md
- [X] T050 [P] Describe periods in docs/portal/en/4-relationships-and-life-events/4-record-a-life-event.md, 5-the-timeline.md and 6-keep-in-touch.md with the writer skill, and add the help bubble with the help-bubbles skill in resources/views/components/life-event-end-date.blade.php
- [X] T051 Run `php artisan monica:localize` and translate every new string with the translations skill in lang/*.json
- [X] T052 Write the What's new entry with the changelog skill in changelog/
- [X] T053 Run the definition-of-done skill, whole suite included, over the files listed in specs/205-multi-day-life-events/plan.md
- [X] T054 Record the feature in docs/FEATURES.md with the feature-documentator skill

## Dependencies

- Phase 1 comes before stories 1 and 4. Stories 2 and 3 need no other phase: their tests write periods themselves.
- T038 edits the file of T004, T047 and T048 those of T017 to T019: they follow them.
- In story 1, T011 comes before T012 and T013, T015 to T017 before T018 to T021.
- In story 2, T028 comes before T029 to T033. In story 3, T037 comes before T039.
- T050 comes before T051, which comes after every string is written. T054 is last.

## Parallel execution

- Phase 1: T001 with T002.
- Story 1: T006 to T010 together, then T015 beside the controllers.
- Story 2: T023 to T027 together, then T031 to T033 after T028.
- Stories 3 and 4: T035 with T036, T040 with T041. Stories 2, 3 and 4 can run side by side after Phase 1.

## Implementation strategy

The MVP is Phase 1 and story 1. Story 2 follows at once, because a period that reads as one day looks unsaved. All stories ship in one pull request.
