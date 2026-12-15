---
description: "Tasks for saving a date whose year is unknown"
---

# Tasks: Save a date whose year is unknown

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III; one view test file, no server behaviour changes (research R5).

## Phase 1: Setup

- [X] T001 Create the Alpine component `dateWithoutYear` (licence header, config `{dateId, yearId, placeholderYear, month, day}`, `daysIn(month)`) in resources/js/date-without-year.js
- [X] T002 Register it with `Alpine.data('dateWithoutYear', ...)` beside `fieldReminder` in resources/js/app.js

## Phase 2: Foundational

- [X] T003 In the `RecurringDate` branch of resources/views/components/field-input.blade.php, mount `x-data="dateWithoutYear(...)"` on the wrapper, passing the date input id, `$id.'-year-unknown'` and the latest leap year (research R2)

## Phase 3: User Story 1 - Record a birthday knowing only the day and the month (P1) MVP

**Independent test**: quickstart rows 1, 2, 5 to 9.

- [X] T004 [US1] Add a `<fieldset>` with a month `x-select` (twelve names from `isoFormat('MMMM')`) and a day `x-select` (1 to 31), each labelled, shown and enabled only while the box is ticked, in resources/views/components/field-input.blade.php (research R3)
- [X] T005 [US1] Hide the date input while the box is ticked and drop its `required` then; make month and day `required` when the field is, or when the other holds a value, in resources/views/components/field-input.blade.php (research R4)
- [X] T006 [US1] On a change of month or day, write `placeholderYear-MM-DD` (or empty when either is missing) into the date input and dispatch `input`; disable days past `daysIn(month)`, keeping 29 for February, in resources/js/date-without-year.js
- [X] T007 [US1] On ticking, read month and day from the date input; on unticking, clear the date input, in resources/js/date-without-year.js
- [X] T008 [US1] View tests: ticked box offers a labelled month and day; a required field makes the date input not `required` while ticked, in tests/Feature/Views/Components/FieldInputTest.php

## Phase 4: User Story 2 - Edit a date recorded without a year (P1)

**Independent test**: quickstart rows 3, 4, 10.

- [X] T009 [US2] Set `$dateShown` for a year-less value to the latest leap year and `m-d` instead of the current year, and preselect month and day from `value_date`, in resources/views/components/field-input.blade.php
- [X] T010 [US2] Render the first paint on the server (date input hidden, fieldset shown) when the stored value has no year, so nothing flickers before Alpine, in resources/views/components/field-input.blade.php
- [X] T011 [US2] View test: a year-less value opens with the box ticked, its month and day selected and no current year in the date input, in tests/Feature/Views/Components/FieldInputTest.php

## Phase 5: User Story 3 - The same behaviour everywhere (P2)

**Independent test**: quickstart row 12.

- [X] T012 [US3] Check that the month and day ids derive from `$id`, so each repeatable row, blank rows inside `<template x-if>` included, gets its own, in resources/views/components/field-repetitions.blade.php (read only unless a clash is found)
- [X] T013 [US3] View test: a recurring date inside a repetition carries the row’s year name and distinct month and day ids, in tests/Feature/Views/Components/FieldInputTest.php

## Phase 6: User Story 4 - A reminder on a date without a year (P3)

**Independent test**: quickstart row 11.

- [X] T014 [US4] Confirm `field-reminder.js` picks up the `input` dispatched by T006 and anchors on the current year when the box is ticked; adjust only if it reads the date before the component writes it, in resources/js/field-reminder.js

## Phase 7: Polish

- [X] T015 Run `php artisan monica:localize` and have Sonnet subagents translate the new strings ("Month", "Day") in every locale under lang/
- [X] T016 [P] Write the What’s new entry in changelog/ following the changelog skill
- [ ] T017 Run `bun run build`, then walk quickstart.md in a browser, keyboard and screen reader included
- [X] T018 Run `vendor/bin/pint --dirty --format agent` and `composer test:parallel`, since a shared component changed
- [X] T019 Run the definition-of-done skill, and the accessibility-reviewer and rules-reviewer agents on the diff

## Dependencies

- T001 → T002 → T003 → every story. US1 before US2 (same markup). US3 and US4 need US1 only.
- T015, T016 can run once US1 is done; T017 to T019 come last.

## Parallel

- T016 beside any story phase. T008, T011 and T013 touch one file: run them in sequence.

## Strategy

MVP is US1 + US2 together: US1 alone saves a year-less date, but reopening it would still show the current year until US2 lands.
