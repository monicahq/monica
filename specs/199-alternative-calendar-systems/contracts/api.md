# Contract: API and MCP

Every endpoint takes a personal access token, as the rest of `routes/api.php`. Each has an MCP tool answering through it (`MirrorsAnApiCapability`).

## Reading a value

`input` of a `recurring_date` in `ContactPagesResource`, `EntityResource` and `LifeEventResource` gains five keys; `value` stays the formatted text (spec FR-013).

```json
{
  "value": "1990-06-15",
  "calendar": "chinese",
  "calendar_date": { "year": 1990, "month": 5, "day": 23, "is_leap_month": false },
  "year_is_unknown": false,
  "month_is_unknown": false,
  "next_occurrence_on": "2027-06-27"
}
```

`value` is the Gregorian equivalent, or null when there is none (never the 1904 placeholder for a non-Gregorian value). For a Gregorian value `calendar` is `gregorian` and `calendar_date` null. `next_occurrence_on` is null when the month or day is unknown.

## Writing a value

On `contacts.sections.update`, the two entity routes and the two life event routes, beside the existing `fields`, `year_is_unknown` and `month_is_unknown` maps keyed by field id:

| Key | Shape | Rule |
| --- | --- | --- |
| `calendars` | `{field_id: "hebrew"}` | a `CalendarSystemEnum` value |
| `fields` | `{field_id: {"year": 5750, "month": 9, "day": 22, "is_leap_month": false}}` | the object form, required when `calendars` names a non-Gregorian calendar for that field |

A repeater row takes `calendars`, keyed by the child field id, beside `unknown_year`, and the object form in `values`. Without a `calendars` entry the stored calendar is kept: a Y-m-d string equal to the stored Gregorian equivalent changes nothing, another complete date is converted into the stored calendar, an empty value clears the field. Errors are 422 with `errors.fields.<id>`: “This day does not exist in that month”, “This year has no leap month 4”, “This calendar covers 1945 to 2077 only”.

A reminder on a non-Gregorian value accepts `once` and `yearly`; `weekly` and `monthly` answer 422 “Only once or yearly for a date in this calendar”.

## Calendars

| Method and URI | Name | Answer |
| --- | --- | --- |
| `GET api/v1/calendars` | `api.v1.calendars` | each calendar: `id`, `name`, `supported_from`, `supported_to`, `has_leap_months` |
| `GET api/v1/calendars/{calendar}/years/{year}` | `api.v1.calendars.years.show` | `months`: `month`, `is_leap_month`, `name`, `days`, in calendar order |
| `GET api/v1/calendars/{calendar}/occurrences` | `api.v1.calendars.occurrences` | query `month`, `day`, `is_leap_month`, optional `year`, `from` (default today in the user's zone), `count` (1 to 10, default 1): `gregorian_equivalent` when the year is given, then `occurrences` as Y-m-d |

An unknown calendar answers 404; a year or date outside its range 422 with the sentence above.

MCP tools: `list-calendars`, `get-calendar-year`, `list-calendar-occurrences`. `update-contact-section`, `create-entity`, `update-entity`, `create-life-event` and `update-life-event` describe `calendars` and the object form; `get-contact-pages` describes the new `input` keys.

## Account export

Each exported value gains `calendar` and `calendar_date` (same shape as above). A file without them imports as Gregorian; the export `version` stays `2.0-preview.1` since the keys are additive.

## vCard

`X-MONICA-CALENDAR-DATE;X-MONICA-FIELD=birthday:chinese,,1,0,15` (calendar, year empty when unknown, month, leap 0 or 1, day; commas, since a semicolon in an unregistered property is escaped). Written once per non-Gregorian value beside `BDAY` or `X-ABDATE` when a Gregorian equivalent exists. A year alone leaves both month and day empty, as in `hebrew,5744,,0,`, and has no Gregorian property.
