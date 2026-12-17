# Data model: Alternative calendar systems for recurring dates

## `field_values`, five new columns (one migration, `up()` only)

| Column | Type | Meaning |
| --- | --- | --- |
| `calendar_system` | string(32), default `gregorian`, not null | a `CalendarSystemEnum` value |
| `calendar_year` | integer, nullable | year in that calendar (research R4), null when unknown |
| `calendar_month` | tinyint, nullable | ordinal among ordinary months, null when unknown |
| `calendar_day` | tinyint, nullable | day of the month, null when the month is unknown |
| `calendar_is_leap_month` | boolean, default false | the month is the intercalary one |

Existing rows take the default and nothing else: no Gregorian row is read or rewritten (spec SC-003). For a Gregorian value the four `calendar_*` parts stay null; `value_date` remains its only truth.

| Shape of a non-Gregorian value | `calendar_year` | `calendar_month`, `calendar_day` | `value_date` | `year_is_unknown` | `month_is_unknown` |
| --- | --- | --- | --- | --- | --- |
| Complete | set | set | the Gregorian equivalent | false | false |
| Year unknown | null | set | null | true | false |
| Reduced to a year | set | null | null | false | true |

Rules, enforced in `SetFieldValue`: only a `recurring_date` may carry a calendar other than Gregorian; the date must exist in that calendar (leap month included) and sit in its supported range; `value_date` is computed, never accepted, for a non-Gregorian value. `emptyColumns()` resets the five columns like the others. `dateSignature()` adds them, so a change of calendar regenerates the rule's deadlines.

`FieldValue::holdsADate(): bool` answers presence for every reader (spec FR-005): a known month and day, or a known year, in the value's calendar. `FieldValue::calendarDate(): ?CalendarDate` builds the value object.

Copies of the five columns, which are written out by hand today: `CreateRecordSnapshot`, `WriteAccountExport`, `ReadMonicaFile::VALUE_KEYS`, `WritesMonicaItems::setAnExportedValue`, `FieldValueInput::of`.

## `recurring_date_occurrences` (new table)

| Column | Type | Meaning |
| --- | --- | --- |
| `id` | id | |
| `account_id` | foreignIdFor Account, cascade on delete | every table holding user data carries it (spec/models/README.md) |
| `vault_id` | foreignIdFor Vault, cascade on delete | so a filter never needs a join to scope |
| `field_value_id` | foreignIdFor FieldValue, cascade on delete | the value it projects |
| `occurs_on` | date | one Gregorian day the value falls on |

Index (`vault_id`, `occurs_on`) and unique (`field_value_id`, `occurs_on`). Rows exist only for non-Gregorian values that hold a month and day, from the first day of yesterday's month to 400 days ahead, so occurs this month also finds the days of the month already gone, for a reader whose day is still yesterday too (research R7). `ProjectRecurringDateOccurrences` replaces a value's rows when it is saved; the job `ExtendRecurringDateOccurrences` runs daily at 02:40 and projects every non-Gregorian value again, which moves the window and gives its days to a value copied without them. Detached values keep their rows; filters already skip them through `field_values`.

## `CalendarDate` (value object, `app/Helpers`)

`calendar` (enum), `year` (?int), `month` (?int), `day` (?int), `isLeapMonth` (bool). Immutable, compared by value.

## `CalendarSystem` (contract) and `CalendarSystemEnum`

Enum cases: `Gregorian`, `Chinese` (`chinese`), `Korean` (`dangi`), `Hebrew` (`hebrew`), `IslamicCivil` (`islamic-civil`), `IslamicUmmAlQura` (`islamic-umalqura`), `Persian` (`persian`). `->system()` resolves the class; `->label()` the English key of its name, translated by the caller.

Contract (one calendar, raw parts): `supportedRange()`, `hasLeapMonths()`, `monthsOf(int $year)` (ordinal, leap, length), `mayExist()` for a date without a year, `toGregorian()`, `fromGregorian()`, `occurrenceIn()` (applies research R5), `monthName()`, `format(CalendarDate)`. `CalendarDate` holds the rest: `isValid()`, `toGregorian()`, `occurrencesBetween($from, $to)`, `nextOccurrence($from)`, `yearsCountedOn($occurrence)`, `format()`. Classes: `GregorianCalendar`; `LunarTableCalendar` reading a per year table, under `ChineseCalendar`, `KoreanCalendar` (its subclass, own table) and `UmmAlQuraCalendar`; `IntlBackedCalendar` under `HebrewCalendar`, `IslamicCivilCalendar`, `PersianCalendar`.

## Reminders

`ReminderInactiveReasonEnum::CalendarNotSupported` (`calendar_not_supported`): a weekly or monthly rule whose value moved to a non-Gregorian calendar. `ReactivateReminders` revives it when the value returns to Gregorian, matched on that reason only. No column changes.
