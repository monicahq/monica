# Research: Save a date whose year is unknown

## R1. Where the defect lies

- **Decision**: in the form alone. `SetFieldValue::readTheDate()` already replaces any year with
  `FieldValue::PLACEHOLDER_YEAR` (1904, a leap year) when the box is ticked, and the JSON API sends
  a full date with `year_is_unknown`, so it never had the problem.
- **Cause**: `x-field-input` draws `<input type="date">`, whose value is empty until day, month and
  year are all given. `field-input.blade.php` also reopens a year-less date in the current year.

## R2. How the month and the day reach the server

- **Decision**: in the browser. An Alpine component writes `YYYY-MM-DD` into the existing date input,
  `YYYY` being the latest leap year (so 29 February is valid), and sends it an `input` event. 1904 is
  never used there: `it_never_puts_the_placeholder_year_on_the_screen` forbids it in the markup. The request keeps its shape, so `FieldValueRules`, the two
  form requests, the web controllers, the repeatable rows and `field-reminder.js` stay untouched.
- **Rationale**: the field name differs per surface (`fields[id]`, `fields[id][n][values][child]`);
  composing on the server would mean a step in every controller and in both form requests.
- **Rejected**: new `month`/`day` inputs combined on the server (a step in every web controller and both
  form requests, beside rules shared with the API).
- **Without JavaScript**: the form behaves as today. Every form here already needs Alpine.

## R3. What the controls look like

- **Decision**: a month `x-select` offering the twelve names from `isoFormat('MMMM')` in the reader’s
  locale, and a day `x-select` from 1 to 31 whose days past the month’s length are disabled (29 for
  February). Both labelled, both in a `<fieldset>` carrying `x-show` and `:disabled`, as
  `.claude/rules/components.md` asks for controls that switch together.
- **Rejected**: a number input for the day (accepts 31 April and 0).
- **Order**: month then day. A locale that writes the day first still reads it correctly, since each
  control is labelled; following `date_format` is left for later.

## R4. Required, partial and unticked

| Situation | Behaviour |
| --- | --- |
| Box ticked | Date input hidden and not `required`; both selects `required` when the field is required, or when the other one holds a value |
| Only one of month and day | The browser asks for the other one before sending |
| Month changed to one without the chosen day | The day is cleared, so the browser asks for it; a date input given `2024-04-31` empties itself, which would lose the date silently |
| Box unticked | The year read when the box was ticked is put back with the chosen month and day; empty when there was none, or when that year lacks the day |
| Year-less value opened | Date input holds the leap year and `MM-DD`, the box is ticked, the selects are preselected |

A hidden `required` date input would block the form with a message nobody can see, which is why
`required` follows the box.

## R5. Tests

- `tests/Feature/Views/Components/FieldInputTest.php`: a year-less value opens with the box ticked,
  the month and day preselected, no current year in the date input, and the controls labelled.
- The suite has no JavaScript tests; the behaviour in the browser is checked with `quickstart.md`.
- No action or controller test: nothing on the server changes.
