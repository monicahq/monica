# Tasks: Alternative calendar systems for recurring dates

**Input**: `spec.md`, `plan.md`, `research.md` (R1 to R11), `data-model.md`, `contracts/api.md`, `quickstart.md`.
**Tests**: required by principle III; written beside each piece, in the layer that owns the rule (`.claude/rules/testing.md`).
Format: `- [ ] Tnnn [P] [USn] what, in which file`. `[P]` runs alongside the other `[P]` tasks of its phase.

## Phase 1: Setup (verifications that gate the calendars)

- [X] T001 Check the reuse terms of every source (the Observatory refuses commercial reuse, so sxtwl replaces it) and declare each fixture with its source and licence in REUSE.toml, adding LICENSES/BSD-3-Clause.txt and LICENSES/CC0-1.0.txt (research R2)
- [X] T002 [P] Compare ICU with the Umm al-Qura table (740 months differ, so it becomes a table calendar) and with the Iranian New Years (all 293 agree), recorded in research.md R2 and R3
- [X] T003 [P] Export a real Apple Contacts card holding a lunar birthday into tests/Fixtures/Calendars/apple-lunar-birthday.vcf, or record in research.md R9 that none could be captured
- [X] T004 [P] Commit the month starts in tests/Fixtures/Calendars/chinese-month-starts.txt (sxtwl, 1901 to 2100), korean-month-starts.txt (KASI, 1900 to 2050) and umm-al-qura-month-starts.txt (hijridate, 1343 to 1500 AH, with its end sentinel), one `Y-m-d year month [leap]` line each
- [X] T005 [P] Commit 216 Hebrew and 216 Islamic civil dates from convertdate in tests/Fixtures/Calendars/hebrew.csv and islamic-civil.csv, and the Iranian New Years in persian-new-years.txt
- [X] T006 No flag (decided 2026-12-17); recorded in spec.md Assumptions and plan.md Delivery order

## Phase 2: Foundational (calendar layer and storage; blocks every story)

- [X] T007 Create the immutable `CalendarDate` (data-model.md CalendarDate) in app/Helpers/CalendarDate.php
- [X] T008 Declare the contract of data-model.md in app/Contracts/CalendarSystem.php
- [X] T009 Create `CalendarSystemEnum` with the seven cases, `system()` and `label()` in app/Enums/CalendarSystemEnum.php
- [X] T010 [P] Implement `GregorianCalendar` with today's customs (29 February to 28 February, `addYearsNoOverflow`) in app/Helpers/GregorianCalendar.php
- [X] T011 Write the one-off script turning the T004 fixtures into one row per lunar year (start, month lengths, leap month), and keep its output as constants (research R2) in app/Helpers/ChineseCalendar.php, KoreanCalendar.php and UmmAlQuraCalendar.php
- [X] T012 Implement `LunarTableCalendar` (Chinese, Korean and Umm al-Qura, numbering R4, customs R5, ranges R2) in app/Helpers/LunarTableCalendar.php
- [X] T013 [P] Implement `HebrewCalendar` on `IntlCalendar` with `setDate()`, ICU's thirteen indices mapped to R4, customs R5 in app/Helpers/HebrewCalendar.php
- [X] T014 [P] Implement `IslamicCivilCalendar` in app/Helpers/IslamicCivilCalendar.php
- [X] T015 [P] Implement `UmmAlQuraCalendar` on its own table, written from the T004 fixture (research R2), in app/Helpers/UmmAlQuraCalendar.php
- [X] T016 [P] Implement `PersianCalendar` on `IntlCalendar` (research R3) in app/Helpers/PersianCalendar.php
- [X] T017 Add calendar names, month names (Chinese locale writes 正月 and 腊月), date patterns and refusals as `__()` keys used by `format()` in app/Helpers/*Calendar.php (research R10)
- [X] T018 [P] Test Chinese and Korean against every line of their fixture both ways, including 2027-02-06, 1987's leap 6th month and a day where the two differ, in tests/Unit/Helpers/ChineseCalendarTest.php and KoreanCalendarTest.php
- [X] T019 [P] Test Hebrew, Islamic civil, Umm al-Qura and Persian against their fixtures both ways in tests/Unit/Helpers/HebrewCalendarTest.php, IslamicCivilCalendarTest.php, UmmAlQuraCalendarTest.php, PersianCalendarTest.php
- [X] T020 [P] Test each row of research R5, the supported range refusals and invalid dates in tests/Unit/Helpers/CalendarDateTest.php
- [X] T021 Write the migration adding data-model.md FieldValue.calendar_system, .calendar_year, .calendar_month, .calendar_day, .calendar_is_leap_month in database/migrations/2026_12_17_000001_add_calendar_to_field_values_table.php
- [X] T022 Add the five columns to the fillable list and casts, `holdsADate()` and `calendarDate()` in app/Models/FieldValue.php, with their docblock, tested in tests/Unit/Models/FieldValueTest.php
- [X] T023 Make `SetFieldValue` accept a calendar date, enforce the rules of data-model.md FieldValue (shapes table, `value_date` computed for FieldValue.calendar_system other than gregorian), reset the five columns in `emptyColumns()` and add them to `dateSignature()`, in app/Actions/SetFieldValue.php
- [X] T024 Test every shape, a refused leap month, a refused out of range date, a calendar refused on a `date` field, an untouched Gregorian row, in tests/Unit/Actions/SetFieldValueTest.php
- [X] T025 Replace every presence check reading `value_date` by `holdsADate()` in app/Actions/CreateReminder.php, GenerateReminderOccurrences.php, ReactivateReminders.php, app/Http/Dav/CalendarBackend.php, app/ViewModels/Vaults/ContactDeceasedBlock.php and the presence operators of app/Helpers/TemplateFieldCriterion.php
- [X] T026 Carry the calendar keys through `SetFieldValues` (top level and repeater rows) and `SaveFieldValuesRequest`, and pass the unknown year and calendar keys from app/Actions/CreateLifeEvent.php and UpdateLifeEvent.php (research R11), in app/Actions/SetFieldValues.php
- [X] T027 [P] Add the calendar keys to app/Helpers/FieldValueRules.php and app/Helpers/FieldValueInput.php (contracts/api.md Reading a value)

**Checkpoint**: a non-Gregorian value can be stored, read and refused correctly; Gregorian behaviour is unchanged (`composer test:parallel` green).

## Phase 3: User Story 1, record a lunar birthday and see when it falls (P1) MVP

**Independent test**: spec.md User Story 1; quickstart rows 1 and 2.

- [X] T028 [US1] Format a non-Gregorian value as its date, calendar name and next occurrence in app/Helpers/FieldValueFormatter.php, so pages, list cells, shares, markdown and search text follow, tested in tests/Unit/Helpers/FieldValueFormatterTest.php
- [X] T028a [US1] Give every month its own key for the form it takes inside a date (`:day Nisan`, `Day :day of the first month`) and keep the bare names for pickers, since Russian, Polish, Lithuanian, Greek, Turkish and Uzbek decline a month after a number; then retranslate those keys and the bare names in the nominative, in app/Helpers/*Calendar.php
- [X] T029 [US1] Delegate `next()` to the value's calendar and add the count of years in its calendar in app/Helpers/Birthday.php, tested in tests/Unit/Helpers/BirthdayTest.php
- [X] T030 [P] [US1] Read age from the Gregorian equivalent only in app/ViewModels/Vaults/ContactAges.php and app/Helpers/DeathDate.php, tested in their test files
- [X] T031 [US1] Write the birthday line “turns 34 in Hijri years” (spec FR-015) with `trans_choice()` in app/ViewModels/Vaults/ContactViewModel.php, tested in tests/Unit/ViewModels/Vaults/ContactViewModelTest.php
- [X] T032 [US1] Create the `field-calendar-date` component (calendar select, year or unknown year, month select naming leap months in words, day select, live next occurrence) in resources/views/components/field-calendar-date.blade.php
- [X] T033 [US1] Show Use another calendar under a recurring date, swap the Gregorian control, and ask again for a partial date when the calendar changes, in resources/views/components/field-input.blade.php and resources/js/date-without-year.js
- [X] T034 [US1] Create `CalendarDateControlController@show` returning the control fragment for a calendar, year and month, and its route in routes/web.php, in app/Http/Controllers/App/CalendarDateControlController.php
- [X] T035 [P] [US1] Add a help bubble on the calendar select (sunset, Islamic observance) and its help centre page in docs/portal, through the `help-bubbles` skill
- [X] T036 [US1] Test the fragment (months of a leap year, refused year, next occurrence) and the contact section save with a calendar in tests/Feature/Controllers/App/CalendarDateControlControllerTest.php and ContactSectionControllerTest.php
- [X] T036a [US1] Pass `year_is_unknown`, `month_is_unknown` and `calendars` from the web life event forms (research R11) in app/Http/Requests/SaveLifeEventRequest.php, app/Http/Controllers/App/Vaults/ContactLifeEventController.php, GroupLifeEventController.php and VaultLifeEventController.php, and `calendars` from app/Http/Controllers/App/Vaults/ContactSectionController.php and EntityController.php, tested in their controller tests

**Checkpoint**: User Story 1 works by hand.

## Phase 4: User Story 2, be reminded on the right day every year (P1)

**Independent test**: spec.md User Story 2; quickstart rows 3 to 5.

- [X] T037 [US2] Delegate `nextDate()` and `occurrencesBetween()` for a non-Gregorian value to its calendar (once, and yearly with an interval in its own years) in app/Helpers/ReminderSchedule.php
- [X] T038 [US2] Test twenty years of deadlines per calendar, two Islamic occurrences in one Gregorian year, the frozen zone, in tests/Unit/Helpers/ReminderScheduleTest.php
- [X] T039 [US2] Refuse weekly and monthly rules on a non-Gregorian value in app/Actions/CreateReminder.php and app/Actions/UpdateReminder.php, tested in their action tests
- [X] T040 [US2] Add `CalendarNotSupported` (data-model.md Reminders) to app/Enums/ReminderInactiveReasonEnum.php; deactivate on a calendar change in app/Actions/SetFieldValue.php and revive on the way back in app/Actions/ReactivateReminders.php, tested in both action tests
- [X] T041 [US2] Test that a changed date or calendar cancels and regenerates future deadlines and keeps past ones and their answers, in tests/Unit/Actions/SetFieldValueTest.php
- [X] T042 [P] [US2] Name the date in its calendar in app/ViewModels/Vaults/ReminderViewModel.php, app/ViewModels/Vaults/FieldReminderBlock.php and app/Notifications/ReminderDue.php, tested in their test files
- [X] T043 [P] [US2] Ask the server for the next deadline of a non-Gregorian value in resources/js/field-reminder.js and resources/views/components/field-reminder.blade.php

## Phase 5: User Story 3, find who celebrates soon (P2)

**Independent test**: spec.md User Story 3; quickstart row 6.

- [X] T044 [US3] Write the migration for data-model.md RecurringDateOccurrence.vault_id, .field_value_id, .occurs_on in database/migrations/2026_12_17_000002_create_recurring_date_occurrences_table.php
- [X] T045 [P] [US3] Create the model and factory in app/Models/RecurringDateOccurrence.php and database/factories/RecurringDateOccurrenceFactory.php
- [X] T046 [US3] Implement `ProjectRecurringDateOccurrences` (replace one value's rows, yesterday to 400 days) called by app/Actions/SetFieldValue.php, in app/Actions/ProjectRecurringDateOccurrences.php, tested in tests/Unit/Actions/ProjectRecurringDateOccurrencesTest.php
- [X] T047 [US3] Implement the daily job and schedule it at 02:40 on `low` in app/Jobs/ExtendRecurringDateOccurrences.php and routes/console.php, tested in tests/Unit/Jobs/ExtendRecurringDateOccurrencesTest.php
- [X] T048 [US3] Split occurs today, this month, within the next N days and in month M (next month M to come) between today's SQL for Gregorian values and the projection for the others in app/Helpers/FilterDates.php
- [X] T049 [US3] Test each operator on a vault mixing calendars, pagination and counts, on every driver, in tests/Unit/Helpers/TemplateFieldCriterionDateTest.php
- [X] T050 [P] [US3] Use the calendar for the vault's upcoming birthdays without a rule and their ages in app/Helpers/VaultReminderDates.php, tested in tests/Unit/Helpers/VaultReminderDatesTest.php

## Phase 6: User Story 4, keep the calendar through every door (P2)

**Independent test**: spec.md User Story 4; quickstart rows 7 to 10.

- [X] T051 [US4] Export one all-day event per occurrence for non-Gregorian values, fix the yearless 29 February (research R11), in app/Http/Dav/ICalendarWriter.php and app/Http/Dav/CalendarBackend.php
- [X] T052 [US4] Carry the year in the dates collection's sync token and report non-Gregorian contacts changed on 1 January in app/Http/Dav/CollectionChanges.php
- [X] T053 [US4] Test events, UIDs, the window and the year change in tests/Feature/Dav/CalendarBackendTest.php
- [X] T054 [US4] Write `X-MONICA-CALENDAR-DATE` (contracts/api.md vCard) and keep `BDAY` or `X-ABDATE` to the Gregorian equivalent in app/Helpers/VCardFieldMatching.php and app/Http/Dav/VCardMerger.php
- [X] T055 [US4] Read the extension and convert a changed Gregorian date into the stored calendar, never strip a calendar, and read the T003 Apple form if captured, in app/Actions/ImportVCard.php and app/Http/Dav/VCardReader.php
- [X] T056 [US4] Test card round trips per calendar and shape, a device edit of another property, a device change of the birthday, in tests/Unit/Actions/ImportVCardTest.php and tests/Feature/Dav/AddressBookBackendTest.php
- [X] T057 [P] [US4] Copy the five columns in app/Actions/CreateRecordSnapshot.php, tested in its test
- [X] T058 [US4] Export and import the calendar keys (contracts/api.md Account export) in app/Actions/WriteAccountExport.php, app/Actions/ReadMonicaFile.php and app/Actions/WritesMonicaItems.php, tested by one round trip per calendar in tests/Unit/Actions/WriteAccountExportTest.php
- [X] T059 [US4] Accept `calendars` and the object form, keep the stored calendar on a write without one, in app/Http/Controllers/Api/ContactSectionController.php, EntityController.php, LifeEventController.php and GroupLifeEventController.php (the two life event routes also gain `year_is_unknown` and `month_is_unknown`, research R11), tested in their controller tests
- [X] T060 [P] [US4] Add the `input` keys of contracts/api.md to app/Http/Resources/ContactPagesResource.php, EntityResource.php and LifeEventResource.php
- [X] T061 [P] [US4] Create the three discovery controllers and routes (contracts/api.md Calendars) in app/Http/Controllers/Api/CalendarController.php, CalendarYearController.php, CalendarOccurrenceController.php and routes/api.php, tested in tests/Feature/Controllers/Api/
- [X] T062 [US4] Create the MCP tools `list-calendars`, `get-calendar-year`, `list-calendar-occurrences` and update the schemas of the five writing tools and `get-contact-pages`, in app/Mcp/Tools/, tested in tests/Unit/Mcp/Tools/
- [X] T063 [US4] Add the discovery routes to tests/Feature/RouteProtectionTest.php

## Phase 7: Polish and release

- [X] T064 Run the feature tests of birthdays, reminders, filters, CalDAV, vCard, API and export across every `CalendarSystemEnum` case through a `#[DataProvider]` (spec FR-036), in the test files of Phases 3 to 6
- [X] T065 [P] Run `php artisan monica:localize` and translate the new keys in lang/*.json, all 33 locales, through Sonnet subagents (`translations` skill)
- [X] T066 [P] Update the API reference and its changelog in resources/docs/api and resources/docs/api-changelog through the `api-docs-writer` skill
- [X] T067 [P] Update spec/models/022-field-value-done.md and write spec/models/078-recurring-date-occurrence-done.md
- [X] T068 [P] Write the entry in changelog/ through the `changelog` skill and the feature entry through `feature-documentator`
- [X] T069 Run the accessibility reviewer on resources/views/components/field-calendar-date.blade.php and check it right to left in Arabic
- [X] T071 Run the `definition-of-done` skill and every row of quickstart.md

## Dependencies

- Phase 1 before T011 to T016 (fixtures and verdicts)
- Phase 2 blocks every story. T021 before T022 before T023; T023 before T025 and T026.
- US1, US2, US3 and US4 depend on Phase 2 only, except T046, which hooks into T023, and T040, which edits T023's file after it.
- Phase 7 after the stories it covers; T071 last.

## Parallel examples

- Phase 1: T002, T003, T004, T005 together.
- Phase 2: T010, T013, T014, T015, T016 together once T008 lands; then T018, T019, T020 together.
- US4: T057, T060, T061 together while T051 to T056 proceed.

## Implementation strategy

No flag, so the order of pull requests is the safeguard (plan.md Delivery order): the calendar layer, storage, reminders (US2), the projection (US3) and the doors (US4) first, none of them reachable by anybody; then the control (T031 to T035) together with the API and MCP writes (T059, T062), which open the feature to people at once. A date shown correctly but reminded on the wrong day fails the feature, which is why the way in comes last.
