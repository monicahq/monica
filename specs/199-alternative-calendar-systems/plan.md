# Implementation Plan: Alternative calendar systems for recurring dates

**Branch**: `2026-12-17-alternative-calendar-systems` | **Date**: 2026-12-17 | **Spec**: [spec.md](spec.md)

## Summary

A `recurring_date` value carries its own calendar. Six calendars besides the Gregorian sit behind one contract: the two lunisolar ones read published tables (ICU disagrees with the Hong Kong Observatory on 15 month starts, research R1), the four arithmetic ones read ICU. Every Gregorian reader of `value_date` (birthday and age, reminder schedule, filters, CalDAV, vCard, API, MCP, snapshot, export) asks the value's calendar instead, and a projection of the coming days keeps smart list filtering in SQL. Decisions in [research.md](research.md), storage in [data-model.md](data-model.md), transport in [contracts/api.md](contracts/api.md).

## Technical Context

**Language/Version**: PHP 8.5, current Laravel, `ext-intl` (already required) | **Frontend**: Blade, Tailwind, Alpine.js, Alpine Ajax
**Storage**: five columns on `field_values`, one table `recurring_date_occurrences`, on SQLite, MySQL, MariaDB, PostgreSQL
**Testing**: PHPUnit, `composer test:parallel`; reference fixtures under `tests/Fixtures/Calendars`
**Performance Goals**: spec SC-005; the projection holds at most 400 rows per non-Gregorian value
**Constraints**: results independent of the ICU version (spec FR-008); no driver-specific SQL; no new folder; no flag
**Scale/Scope**: 7 calendars, 1 migration pair, about 25 classes touched, 3 API endpoints, 3 MCP tools, 1 job, 33 locales

## Constitution Check

| Principle | How it is met |
| --- | --- |
| I Actions | `SetFieldValue` stays the only writer; `ProjectRecurringDateOccurrences` is an action; calendars only compute |
| II Simplicity | One contract, the enum as registry, one class for both lunisolar tables; no adapter layer over ICU beyond the four classes using it |
| III Tested | Each calendar walked against its full fixture; customs table one test per row; the feature tests of birthdays, reminders, filters, CalDAV, vCard, API, export run across every enum case (spec FR-036) |
| IV Conventions | `up()` only, `foreignIdFor`, inline validation, one controller per non-resourceful action |
| V Localized | Calendar and month names, patterns and refusals through `__()`, translated in 33 locales by Sonnet subagents; Arabic checked right to left |
| VI Nothing moves | Gregorian values untouched; a rule's frozen zone and past deadlines kept; a calendar is changed only by the person editing the value |
| VII Core | No new concept: a value gains columns its type already owns; no new field type |
| VIII Nothing silent | A weekly or monthly rule goes quiet with `calendar_not_supported` and comes back; vCard and API writes never strip a calendar |
| IX Accessible | The calendar control is a disclosure button with `aria-expanded`, a fieldset with a legend, the next occurrence in a polite live region; leap months named in words, not marked by style |
| X API | Read and write through existing routes; three discovery endpoints and their MCP tools |
| XI Short | All artifacts within caps |

Gate: passes. Post-design re-check: passes. The brief's `app/Calendars` folder was the one violation and is avoided (R6).

## Project Structure

```text
app/Contracts/CalendarSystem.php
app/Enums/CalendarSystemEnum.php, ReminderInactiveReasonEnum.php (+ CalendarNotSupported)
app/Helpers/CalendarDate.php, GregorianCalendar.php, LunarTableCalendar.php, ChineseCalendar.php,
            KoreanCalendar.php, UmmAlQuraCalendar.php, IntlBackedCalendar.php, HebrewCalendar.php,
            IslamicCivilCalendar.php, PersianCalendar.php
app/Helpers/Birthday.php, ReminderSchedule.php, FilterDates.php, VaultReminderDates.php, DeathDate.php,
            FieldValueInput.php, FieldValueRules.php, FieldValueFormatter.php, VCardFieldMatching.php
app/ViewModels/Vaults/ContactAges.php, ContactViewModel.php (birthday line), ReminderViewModel.php
app/Models/FieldValue.php (holdsADate, calendarDate), RecurringDateOccurrence.php + factory
app/Actions/SetFieldValue.php, SetFieldValues.php, CreateReminder.php, UpdateReminder.php,
            ReactivateReminders.php, ProjectRecurringDateOccurrences.php, CreateRecordSnapshot.php,
            WriteAccountExport.php, ReadMonicaFile.php, WritesMonicaItems.php, ImportVCard.php,
            CreateLifeEvent.php, UpdateLifeEvent.php, CreateEntity.php, UpdateEntity.php
app/Jobs/ExtendRecurringDateOccurrences.php        routes/console.php, daily 02:40, queue low
app/Http/Dav/CalendarBackend.php, ICalendarWriter.php, CollectionChanges.php, VCardMerger.php
app/Http/Controllers/App/CalendarDateControlController.php   JSON state of the control (show)
app/Http/Controllers/Api/CalendarController.php, CalendarYearController.php, CalendarOccurrenceController.php
app/Mcp/Tools/ListCalendars.php, GetCalendarYear.php, ListCalendarOccurrences.php
resources/views/components/field-input.blade.php, field-calendar-date.blade.php (new)
resources/js/date-without-year.js, field-reminder.js
database/migrations/…_add_calendar_to_field_values.php, …_create_recurring_date_occurrences_table.php
tests/Fixtures/Calendars/hko-month-starts.txt, kasi-month-starts.txt, hebcal.csv, …
```

**Structure Decision**: existing folders only; calendar classes flat in `app/Helpers` beside the helpers that call them.

## Delivery order

Each step is a pull request. No flag: nothing lets anybody choose a calendar until step 6, so steps 1 to 5 change nothing anybody sees.

1. Calendar layer: contract, enum, `CalendarDate`, seven classes, the fixtures and the reference tests. Proves spec SC-001, SC-002.
2. Storage: migrations, `SetFieldValue` and the copies listed in data-model.md, `holdsADate()` in every presence check, formatter, birthday line.
3. Reminders: `ReminderSchedule` delegation, cadence refusal, the quiet reason, regeneration.
4. Projection, job and filters.
5. CalDAV, vCard, snapshot, export and import, API reads and discovery.
6. The way in, together: the control, its fragment and help bubble, API and MCP writes. User Stories 1 to 4 reach people here.
7. Definition of done: `spec/models/022` updated, `spec/models/078-recurring-date-occurrence` written, help centre page, API reference, changelog entry.

## Screens

Under a recurring date: a quiet text button Use another calendar opens a select of offered calendars. A non-Gregorian choice swaps the Gregorian input for year (a number, or I do not know the year), month (a select from that year's months, leap ones named in words) and day (a select up to the month's length), redrawn as the year or month changes, with the next Gregorian occurrence beneath. Built differently from the plan: the control asks `calendarDateControl.show` for JSON (months, days, next day, refusal) and Alpine redraws the selects with `x-for`, rather than Alpine Ajax swapping a server rendered fragment, because a recurring date sits inside forms and repeater rows whose ids an `x-target` fragment would have to rebuild for every row. Picking Gregorian again restores today's control. Reused: `x-select`, `x-checkbox`, `x-help` (sunset and observance, research R3 and spec edge cases).

## Complexity Tracking

| Violation | Why needed | Simpler alternative rejected because |
| --- | --- | --- |
| Lunar tables as constants in code | ICU is wrong on 15 Chinese month starts and changes between versions | ICU alone gives wrong birthdays in 2027 and 2030 |
| A projection table | Occurrences of a lunar date cannot be computed in SQL | Paginating in PHP breaks counts and the time budget |
