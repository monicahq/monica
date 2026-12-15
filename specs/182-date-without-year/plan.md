# Implementation Plan: Save a date whose year is unknown

**Branch**: `2026-12-07-date-without-year` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

## Summary

The server already stores a date without its year; the browser’s date control cannot hold one. When
**I do not know the year** is ticked, `x-field-input` swaps the date control for a month and a day,
and a small Alpine component writes the date in a recent leap year into the hidden date input, so the request, the
server and the reminder preview are unchanged. Decisions are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel, Blade, Alpine.js, Tailwind CSS

**Primary Dependencies**: none added

**Storage**: unchanged (`field_values.value_date`, `year_is_unknown`)

**Testing**: PHPUnit view test of `x-field-input`; manual browser pass in [quickstart.md](quickstart.md)

**Target Platform**: the web forms of contacts, entities and life events

**Project Type**: web application

**Performance Goals / Constraints / Scale**: none beyond today’s form

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass. No server logic changes; the browser only fills the existing input |
| II. Simplicity | Pass. One component, one Blade branch, no new request shape |
| III. Tested | Pass. View test for the markup contract; no PHP behaviour changes to test |
| V. Localized | Pass. Month names from the reader’s locale; two new strings translated by Sonnet subagents |
| VI, VII, VIII | Pass. No structure, schema or deletion involved |
| IX. Accessible | Pass. Both controls labelled, native selects, keyboard operable; checked in quickstart 13 |
| X. API | Pass. The API already accepts a year-less date (R1) |
| XI. Short record | Pass. No data model or contract file: nothing changes there |

Re-checked after design: no change.

## Project Structure

```text
resources/views/components/field-input.blade.php   # RecurringDate branch: month and day fieldset, $dateShown
resources/js/date-without-year.js                  # new Alpine component dateWithoutYear
resources/js/app.js                                # registers it
tests/Feature/Views/Components/FieldInputTest.php  # year-less value opens as month and day
lang/*.json                                        # "Month", "Day"
changelog/                                         # What's new entry
```

`field-repetitions.blade.php` needs nothing: it passes `year-name` and the new markup follows.

## Design notes

- The component is mounted on the `RecurringDate` wrapper with the ids of the date input and the box,
  and the latest leap year. It listens to the box’s `change`, as `field-reminder.js` already does.
- Ticking reads month and day from the date input; unticking clears it (R4).
- Writing the date input dispatches `input`, which is what `field-reminder.js` listens to (FR-010).
- `$dateShown` for a year-less value uses the latest leap year instead of the current year, which also
  stops a year-less 29 February opening on a date that does not exist.
- The box state and the date input’s `required` are set on the server for first paint, so nothing
  flickers before Alpine starts.

## Complexity Tracking

None.
