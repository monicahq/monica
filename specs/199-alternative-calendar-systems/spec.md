# Feature Specification: Alternative calendar systems for recurring dates

**Feature Branch**: `2026-12-17-alternative-calendar-systems` | **Created**: 2026-12-17 | **Status**: Draft

**Input**: the brief of 2026-12-17, kept in `brief.md` and cited by section (§). Issues #7343, #3355, #7627; earlier attempt #4659. Answers of 2026-12-17: calendar customs (FR-025), the next month M (FR-030), years counted in the date's calendar (FR-015).

**Context**: a `recurring_date` value today is a Gregorian `value_date`, with a placeholder year 1904 when the year is unknown. Every reader of it is Gregorian: birthdays and ages, reminder schedules, the vault's upcoming dates, smart list occurrence operators (SQL on month and day), CalDAV (`FREQ=YEARLY`), vCard (`--MMDD`), API, MCP, snapshots, export and import. This lets a value carry its own calendar and makes each of those readers honour it.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Record a lunar birthday and see when it falls (Priority: P1)

Lucie opens Wei's birthday, chooses Use another calendar, picks Chinese, enters the 15th day of the 1st month with no year, and sees the next Gregorian occurrence before saving. The contact page shows the original date, the calendar's name and the next birthday.

**Why this priority**: it is the request behind every linked issue. **Independent Test**: on 17 December 2026, save that value; the page reads “15th day of the 1st month, Chinese calendar, next birthday 20 February 2027” (brief §4.2; Hong Kong Observatory table, where ICU 78 says the 21st).

**Acceptance Scenarios**:

1. **Given** a complete Gregorian birthday, **When** its calendar is switched to Hebrew, **Then** the form shows the same historical day in Hebrew and saving keeps it.
2. **Given** a Gregorian birthday with an unknown year, **When** its calendar is switched, **Then** the form asks for the date again rather than inventing one.
3. **Given** a Chinese year with a leap 4th month, **When** that year is entered, **Then** the month list offers both 4th months, named apart.
4. **Given** a day that does not exist in the chosen month and year, **When** saved, **Then** it is refused with a sentence saying why.

### User Story 2 - Be reminded on the right day, every year (Priority: P1)

Lucie adds a yearly reminder to Wei's lunar birthday. Each year the deadline falls on that year's Gregorian day of the 15th of the 1st month, in her frozen zone, at her chosen time.

**Why this priority**: a date shown correctly but reminded on the wrong day fails the whole feature. **Independent Test**: generate twenty years of deadlines for each calendar's reference cases and compare with the reference tables.

**Acceptance Scenarios**:

1. **Given** a rule on a non-Gregorian value, **When** the value or its calendar changes, **Then** deadlines after today are cancelled and regenerated, and past ones and their answers stay.
2. **Given** a weekly or monthly rule, **When** its value switches to another calendar, **Then** the rule goes quiet saying why, and switching back revives it.
3. **Given** an Islamic date, **When** two of its occurrences fall in one Gregorian year, **Then** both produce a deadline.

### User Story 3 - Find who celebrates soon, whatever their calendar (Priority: P2)

The smart list Upcoming birthdays shows Wei among the Gregorian birthdays when the lunar date falls within the next 30 days, paginated and counted correctly.

**Why this priority**: lists and the vault's upcoming dates are where people look ahead. **Independent Test**: a vault mixing calendars; occurs today, this month, within the next N days and in month M return exactly the expected contacts on every database.

### User Story 4 - Keep the calendar through every door (Priority: P2)

Lucie edits the contact on her phone over CardDAV, sees the dates in her phone's calendar over CalDAV, uses the API and an assistant over MCP, exports her account and imports it elsewhere. The calendar, the original date, its unknown parts, its leap month and its reminder survive each trip.

**Why this priority**: silent loss is the failure principle VIII forbids. **Independent Test**: one value per calendar and shape (complete, yearless, leap month) through each door and back, compared field by field.

### Edge Cases

- A Hebrew or Islamic day starts at sunset; conversion maps the civil day, and the form says a birth after sunset may need the next day.
- Islamic dates are computed from tables; local observance can differ by a day or two, which the calendar picker says.
- A leap-month date, or a day 30, in a year that lacks it follows its calendar's custom (FR-025).
- A date or an occurrence outside a calendar's supported range is refused, or not generated, with a sentence; never approximated.
- A non-Gregorian value whose year is unknown has no Gregorian equivalent: no age, no historical comparison, no vCard date; it still recurs.
- A non-Gregorian date reduced to a year is kept and shown, and produces no occurrence.
- An unknown-year Gregorian 29 February sent over CalDAV in a non-Gregorian year lands on 28 February, not on 1 March as today.
- A client unaware of calendars resends a value: an unchanged date changes nothing, a changed complete date is converted into the stored calendar, an empty one clears it as for any field.
- Chinese and Korean lunar dates differ on some days in about 80 years of 1900 to 2100; each is tested on such a day.

## Requirements *(mandatory)*

**Value and calendars**
- **FR-001**: A `recurring_date` value MUST carry a calendar (Gregorian by default), its year, month and day in that calendar, and whether the month is the intercalary one; no other field type gains one.
- **FR-002**: V1 calendars MUST be Gregorian, Chinese, Korean (dangi), Hebrew, Islamic civil, Islamic Umm al-Qura and Persian; a calendar is offered only once its reference and recurrence tests pass.
- **FR-003**: A month MUST be identified by its ordinal among the calendar's ordinary months plus an intercalary flag, and a year by the calendar's conventional number (the Gregorian year the lunar year starts in for Chinese and Korean), independent of ICU's internal numbering.
- **FR-004**: The original date MUST be the source of truth; the Gregorian equivalent MUST be kept only when the full historical date is known, and never fabricated.
- **FR-005**: Whether a value holds a date MUST be judged in its own calendar, everywhere, including presence filters and reminder eligibility.
- **FR-006**: An invalid date, a missing intercalary month and a date outside the calendar's supported range MUST be refused with a translated reason.
- **FR-007**: Conversion MUST run locally, with no external service.
- **FR-008**: Each calendar MUST name its reference authority; where ICU disagrees with it (ICU 78 starts the Chinese year 2027 a day late), the authority MUST win, and results MUST not change with the ICU version a server runs.

**Editing and display**
- **FR-010**: The date control MUST stay unchanged until Use another calendar is chosen; the chosen calendar then drives months, day counts, year numbering, the intercalary month and the unknown year.
- **FR-011**: Switching calendar MUST convert a complete date and ask for a partial one again.
- **FR-012**: The form MUST show the next Gregorian occurrence before saving, computed by the server.
- **FR-013**: A non-Gregorian value MUST be shown as its original date, its calendar's name and its next Gregorian occurrence, wherever a value is shown (page, list cell, share, markdown, search text); Gregorian values look as today.
- **FR-014**: Month names and dates MUST read naturally in every configured locale, right to left included, never as raw ICU output (“Second Monthbis”).
- **FR-015**: Age MUST come from the Gregorian equivalent only; the line announcing a non-Gregorian birthday MUST count years in the date's own calendar and name it (“turns 34 in Hijri years”).

**Recurrence and reminders**
- **FR-020**: Next occurrence and occurrences within a range MUST be computed in the value's calendar, by one engine every feature uses.
- **FR-021**: A non-Gregorian value MUST accept once and yearly rules (interval counted in its own years) and refuse weekly and monthly ones.
- **FR-022**: Deadlines MUST stay concrete Gregorian local dates in the rule's frozen zone; delivery is unchanged; a rule or notification naming the date MUST show it in its calendar.
- **FR-023**: A changed date or calendar MUST cancel and regenerate future deadlines and keep past ones, their notifications and answers.
- **FR-024**: Gregorian rules MUST produce exactly the deadlines they produce today.
- **FR-025**: A date missing from a year MUST follow its calendar's custom: Chinese and Korean leap month to the ordinary month of the same number, day 30 to 29; Hebrew Adar of an ordinary year to Adar II, and 30 Heshvan, Kislev or Adar I to the next month's 1st; Islamic and Persian day 30 to 29.

**Lists, sync and transport**
- **FR-030**: Occurs today, this month, within the next N days and in month M (the next month M to come, the current one included) MUST match non-Gregorian values by their Gregorian occurrences, with correct pagination and counts, on SQLite, MySQL, MariaDB and PostgreSQL, without depending on reminders.
- **FR-031**: Historical operators (on, before, after, between, relative) MUST use the Gregorian equivalent and skip values without one.
- **FR-032**: CalDAV MUST place each non-Gregorian occurrence on its correct Gregorian day in clients that ignore non-Gregorian rules, over a window that moves forward unattended and notifies devices through sync.
- **FR-033**: A vCard MUST carry the Gregorian equivalent when it exists, no date otherwise, and the original calendar date in a property other clients ignore; reading that card back MUST restore it, and a device edit MUST never strip a calendar.
- **FR-034**: The API and MCP MUST read and write the calendar, list calendars, give a year's months and their lengths, and preview the next occurrence; a write without calendar keys follows the edge case above.
- **FR-035**: Snapshots, account export and import MUST carry every calendar property and the reminder; a file without them imports as Gregorian.
- **FR-036**: Adding a calendar MUST need only its adapter, registration, translations and tests: every feature test runs across every registered calendar.

### Key Entities

- **Calendar date**: calendar, year (optional), month (optional), day, intercalary flag; the stored truth of a non-Gregorian value.
- **Calendar**: validates, converts both ways, lists a year's months, counts days, applies its recurrence convention, formats, and declares its supported range.
- **Occurrence projection**: upcoming Gregorian days of non-Gregorian values, readable by filters, independent of reminders.

## Success Criteria *(mandatory)*

- **SC-001**: For every calendar, 100% of at least 200 reference dates from an independent source (Hong Kong Observatory, KASI, Hebcal, the Umm al-Qura tables, the Iranian calendar tables) convert correctly both ways.
- **SC-002**: Each calendar's convention cases yield the right Gregorian day in each of the next 20 years.
- **SC-003**: The existing suite passes unchanged and no Gregorian row's value changes after migration.
- **SC-004**: Lucie records a lunar birthday with an unknown year in under one minute on first attempt.
- **SC-005**: In a vault of 10,000 contacts, 2,000 of them non-Gregorian, a smart list page and its count arrive within two seconds.
- **SC-006**: 100% of round trips of User Story 4 return every calendar property intact.

## Assumptions

- Supported range defaults to Gregorian 1900 to 2100 per calendar, narrowed to what independent tables verify (Umm al-Qura); the plan fixes each.
- No flag (decided 2026-12-17): the choice of a calendar reaches people only once every reader honours it.
- Remembrance of a death (Hebrew yahrzeit) is out: the death date is not a field value. So is everything in brief §10.
- The brief's `app/Calendars` folder would need a constitution amendment; where the layer lives is the plan's decision.
- `spec/models/022` and the field value invariant “exactly one value column” must be updated by the pull request: a yearless non-Gregorian value holds none.
