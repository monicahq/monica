# Alternative calendar systems for recurring dates (brief of 2026-12-17)

The brief as it was given, kept so the specification can refer to it by section. Where the two disagree, `spec.md` wins and says why.

## 1. Objective

Allow users to record recurring dates using calendar systems other than the Gregorian calendar. Monica must preserve the original date and calculate its future occurrences according to its calendar system. This feature applies to all fields of type `RecurringDate`, not only birthdays.

Related issues: #7343, #3355, #7627 and pull request #4659.

## 2. Product principles

- The calendar system is a property of a field value.
- The Gregorian calendar remains the default.
- No new setting at the user, account or vault level.
- No new field type.
- Existing dates and reminders remain unchanged.
- The rest of the application continues to operate using the Gregorian calendar.
- Calendar conversions must be performed locally, without external services.
- Adding another calendar system should not require changes to individual features.

## 3. Supported calendars

| Calendar | Identifier | V1 |
| --- | --- | --- |
| Gregorian | `gregorian` | Yes |
| Chinese | `chinese` | Yes |
| Korean | `dangi` | Yes |
| Hebrew | `hebrew` | Yes |
| Islamic civil | `islamic-civil` | Yes |
| Islamic Umm al-Qura | `islamic-umalqura` | Yes |
| Persian | `persian` | Yes |
| Vietnamese | `vietnamese` | Future |
| Nepali Bikram Sambat | `bikram-sambat` | Future |

Use PHP's existing `ext-intl` dependency and ICU wherever possible. Each calendar must pass conversion and recurrence tests before being exposed to users.

## 4. User experience

### 4.1. Editing a recurring date

The existing date input remains unchanged by default. Add a discreet `Use another calendar` link underneath the date input. Clicking this link reveals a calendar selector. Selecting another calendar adapts the date input to the selected calendar, including available months and days, year numbering, intercalary months when applicable, and unknown year support.

Changing the calendar of an existing complete date should preserve the actual historical day by converting it. For partial dates, the user must explicitly confirm or re-enter the date.

Display the next occurrence in the Gregorian calendar underneath the input.

### 4.2. Displaying a recurring date

For Gregorian dates, nothing changes. For other calendars, display the original date, the calendar name, and the next occurrence in the Gregorian calendar. Example:

> Birthday: **15th day of the 1st month**, Chinese lunar calendar, Next birthday: February 20, 2027
>
> Wedding anniversary: **June 12, 2015**

### 4.3. Multiple calendars for the same contact

A contact may have several recurring dates using different calendars. If someone celebrates their birthday according to two calendars, the user can create an additional recurring date field with its own reminder. Monica does not automatically create multiple celebrations for a single birthday.

## 5. Data model

Extend the existing `field_values` table.

| Column | Type | Default |
| --- | --- | --- |
| `calendar_system` | string | `gregorian` |
| `calendar_year` | nullable integer | null |
| `calendar_month` | nullable integer | null |
| `calendar_day` | nullable integer | null |
| `calendar_is_leap_month` | boolean | false |

The original calendar date is the source of truth for non-Gregorian dates. The existing `value_date` column continues to hold the Gregorian equivalent when the complete historical date is known. For non-Gregorian dates with an unknown year, `value_date` remains null. No artificial historical date should be generated.

```json
{
  "calendar_system": "chinese",
  "calendar_year": null,
  "calendar_month": 1,
  "calendar_day": 15,
  "calendar_is_leap_month": false,
  "year_is_unknown": true,
  "value_date": null
}
```

Existing Gregorian dates require no conversion or data migration beyond the default value of `calendar_system`.

## 6. Calendar abstraction

Introduce a reusable calendar layer: `app/Calendars/` holding `CalendarDate`, `CalendarSystem`, `CalendarRegistry`, `GregorianCalendar`, `IntlCalendarAdapter`, and `app/Enums/CalendarSystemEnum`.

The abstraction must provide date validation, conversion to and from Gregorian dates, available months for a given year, number of days in a month, intercalary month handling, calculation of the next occurrence, calculation of occurrences within a date range, and localized date formatting. Calendar-specific logic must remain inside the calendar layer. Controllers, models and reminder services must not contain calendar-specific algorithms.

## 7. Recurrence rules

Every recurring date must be calculated according to its original calendar system.

| Case | Behaviour |
| --- | --- |
| Unknown year | Calculate occurrences without calculating age. |
| Unknown month or day | Do not generate an exact occurrence. |
| Day does not exist in the target month | Use the last valid day, subject to calendar-specific conventions. |
| Intercalary month does not exist | Apply the calendar adapter's documented recurrence policy. |
| Invalid date | Reject the value. |
| Unsupported conversion range | Reject explicitly rather than silently returning an incorrect date. |

Calendar-specific recurrence conventions must be documented and validated before release.

## 8. Impact on existing features

### 8.1. Fields

Update `FieldValue`, `SetFieldValue`, `SetFieldValues`, `FieldValueInput`, `FieldValueRules`, `FieldValueFormatter` and `field-input.blade.php`. Introduce a common method to determine whether a field contains a valid date, independently of whether `value_date` is populated. Ensure that changing templates, duplicating records and moving field values preserves calendar information.

### 8.2. Birthdays and age

Update `Birthday`, `ContactAges` and `DeathDate`. The next birthday must be calculated using the original calendar. Chronological age must be calculated using the Gregorian equivalent of the complete historical birth date, independently of when the birthday is celebrated.

### 8.3. Reminders

Update `ReminderSchedule` to delegate annual recurrence calculations to the calendar layer. For non-Gregorian recurring dates, V1 supports one-time and yearly reminders. Weekly and monthly reminders are outside the initial scope for these values. Existing Gregorian reminder behaviour remains unchanged. `ReminderOccurrence` continues to store concrete Gregorian dates and timestamps. When the original date or calendar system changes: cancel obsolete future occurrences, regenerate future occurrences, preserve past occurrences and notification history. The notification delivery engine remains unchanged.

### 8.4. Smart Lists and filters

Update `FilterDates` and the underlying occurrence calculation. The following conditions must work independently of the original calendar: occurs today, occurs this month, occurs within the next N days, occurs in a specific Gregorian month. Introduce an indexed projection of upcoming occurrences for non-Gregorian recurring dates if required to preserve SQL filtering and pagination performance. This projection must not depend on the existence of a reminder. Historical date comparisons continue to use the Gregorian equivalent when available.

### 8.5. CalDAV

Do not export non-Gregorian recurring dates using a standard Gregorian yearly recurrence rule. Support accurate recurrence export through either `RSCALE` (RFC 7529) where compatible, or precomputed Gregorian occurrences using `RDATE`, with a mechanism to extend the exported date range. Client compatibility must be validated before selecting the final implementation.

### 8.6. CardDAV and vCard

Export the Gregorian equivalent of complete historical dates when available. Do not export fabricated dates for non-Gregorian partial dates. Preserve the original calendar information through a Monica-specific extension where possible, without breaking compatibility with external clients.

### 8.7. API and MCP

Extend existing field value contracts to accept and return calendar information. Existing clients that do not provide a calendar system continue to use the Gregorian calendar. Updates from older clients must not silently overwrite or discard existing calendar metadata.

### 8.8. Import and export

Account exports must preserve all calendar properties. Importing an exported account must restore the original calendar, the original date, unknown date components, intercalary month information, and associated reminder rules.

## 9. Testing

Gregorian non-regression; conversion in both directions for every supported calendar; known historical reference dates; unknown years; intercalary months; invalid dates; recurrences across multiple years; reminder generation and regeneration; reminder time zones; Smart List filtering and pagination; contact age calculation; CalDAV and CardDAV compatibility; API and MCP round trips; account export and import. Calendar tests must use independently verified reference dates, rather than relying exclusively on ICU to validate ICU's own results.

## 10. Out of scope

User-level calendar preferences; vault-level calendar preferences; alternative calendars for fields of type `Date`; alternative calendars for life event timelines; global alternative calendar display; alternative calendars in statistics and dashboards; automatic calendar selection based on language or nationality; automatic creation of multiple birthday celebrations; weekly and monthly recurrence in non-Gregorian calendars; Vietnamese and Nepali calendar implementations.

## 11. Acceptance criteria

A user can record a birthday using a supported alternative calendar. Monica displays the original date and its next Gregorian occurrence. The birthday reminder arrives on the correct day every year. Smart Lists identify upcoming birthdays regardless of their calendar system. Calendar information survives editing, synchronization and account export/import without silent data loss. Existing users experience no change to their Gregorian dates. Adding another calendar requires only a new calendar adapter, its registration and associated tests.

## 12. Open technical decisions

Before implementation, validate ICU's year numbering and supported conversion ranges, calendar-specific intercalary month recurrence conventions, the most compatible CalDAV export strategy, and the storage and refresh strategy for indexed recurring date occurrences. These decisions require a technical prototype. The specification deliberately avoids introducing global calendar preferences or rewriting the existing reminder engine.
