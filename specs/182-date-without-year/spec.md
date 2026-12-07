# Feature Specification: Save a date whose year is unknown

**Feature Branch**: `2026-12-07-date-without-year`

**Created**: 2026-12-07

**Status**: Draft

**Input**: User description: “Even if you check the ‘I do not know the year’ to a person’s profile, you cannot save the birthday day and month without a year entered.” The person asking agrees: when “I do not know the year” is ticked, the date must save anyway, and wants the best solution.

**Context**: a recurring date field, such as a birthday, offers a box **I do not know the year**. The application already keeps such a date: once the box is ticked, it discards the year given and stores the day and the month. The defect is in the form. The date is typed into a single control that only holds a complete date, so a day and a month alone are no date at all: the form refuses to be sent, or sends the date empty and loses it. The only way through is to invent a year. The same control serves every recurring date field: a contact’s sections, an entity, a life event, and each row of a repeatable list.

**Chosen solution**: when the box is ticked, the full date control gives way to a month and a day, which is all the person knows. Unticking the box brings the full date back. Rejected: keeping the full date and filling in a year quietly (the person still sees a year they do not know); three controls for every date (changes how every date is entered).

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Record a birthday knowing only the day and the month (Priority: P1)

Michael knows Dwight’s birthday is on 20 January but not the year. On Dwight’s page he opens the birthday, ticks **I do not know the year**, picks January and 20, and saves. The birthday is recorded as 20 January, with no year.

**Why this priority**: this is the defect the person reported. Without it, the box does nothing useful.

**Independent Test**: on a contact whose template has a birthday, tick the box, give a month and a day, save, and read the birthday back on the contact page.

**Acceptance Scenarios**:

1. **Given** Dwight has no birthday, **When** Michael ticks **I do not know the year**, **Then** the form asks for a month and a day and no longer asks for a year.
2. **Given** the box is ticked, **When** Michael picks January and 20 and saves, **Then** the save succeeds and Dwight’s page shows the birthday as 20 January with no year and no age.
3. **Given** the birthday field is required, **When** Michael ticks the box and gives a month and a day, **Then** the form is accepted; the field counts as filled.
4. **Given** Michael had typed a full date before ticking the box, **When** he ticks it, **Then** the month and the day he had typed are kept and the year is no longer shown.

---

### User Story 2 - Edit a date that was recorded without a year (Priority: P1)

Dwight’s birthday is recorded as 20 January with no year. Michael opens the form again.

**Why this priority**: today the form shows such a date with the current year filled in, so opening and saving it again risks writing a year nobody knows. It is the same defect seen from the other side.

**Independent Test**: record a birthday without a year, open the form, check what it shows, save it unchanged, and read it back.

**Acceptance Scenarios**:

1. **Given** a birthday recorded without a year, **When** Michael opens the form, **Then** the box is ticked and the form shows January and 20, with no year anywhere.
2. **Given** the same form, **When** Michael saves without changing anything, **Then** the birthday is still 20 January with no year.
3. **Given** the same form, **When** Michael changes the day to 21 and saves, **Then** the birthday becomes 21 January with no year.
4. **Given** the same form, **When** Michael unticks the box and gives 20 January 1966, **Then** the birthday is recorded with its year and Dwight’s age appears.

---

### User Story 3 - The same behaviour everywhere a recurring date is entered (Priority: P2)

A recurring date field can sit in a contact’s template, an entity type’s template, a life event type, or inside a repeatable list such as several anniversaries. Each of them offers the box and must behave as in Stories 1 and 2.

**Why this priority**: the birthday is what was reported, but the defect lies in a control shared by every one of these places, so a fix in one alone would leave the others broken.

**Independent Test**: repeat Story 1 on an entity, on a life event with a recurring date field, and on two rows of a repeatable list of dates, one ticked and one not.

**Acceptance Scenarios**:

1. **Given** a repeatable list of anniversaries, **When** Michael ticks the box on one row only, **Then** that row asks for a month and a day while the other rows keep their full date, and each row is saved as given.
2. **Given** an entity or a life event with a recurring date field, **When** the box is ticked and a month and a day are given, **Then** the record is saved with that date and no year.

---

### User Story 4 - A reminder on a date without a year (Priority: P3)

The birthday field can carry a reminder, and the form already tells Michael when that reminder will next fall. With the box ticked, that sentence must still be right.

**Why this priority**: reminders on a year-less birthday already work once saved; this only keeps the preview in the form honest.

**Independent Test**: tick the box, give a month and a day, turn on a yearly reminder, and read the next date the form announces.

**Acceptance Scenarios**:

1. **Given** the box is ticked with 20 January and a yearly reminder, **When** today is 7 December 2026, **Then** the form announces the next reminder on 20 January 2027.
2. **Given** the box is ticked and only a month has been given, **When** the reminder is on, **Then** the form announces no date.

### Edge Cases

- **29 February without a year**: it is offered and saved, since the stored placeholder year is a leap year. Its reminder falls as reminders on 29 February already do.
- **A day the month does not have**, such as 31 April: it cannot be chosen, and the application refuses it if it arrives anyway.
- **A month without a day, or a day without a month**: the form asks for the missing part before it is sent.
- **Box ticked, nothing given, field optional**: the field is saved empty, as an empty date is today. A date that was there before is cleared, as when the full date control is emptied.
- **Box ticked, nothing given, field required**: refused with the field’s usual required message.
- **Unticking the box**: the full date comes back with the year given before ticking and the month and day chosen since. A date that never had a year comes back empty, since a year would have to be invented.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: When **I do not know the year** is ticked on a recurring date field, the form MUST ask for a month and a day only, and MUST NOT ask for or show a year.
- **FR-002**: When the box is unticked, the form MUST ask for the full date, as it does today.
- **FR-003**: A month and a day given with the box ticked MUST be saved as a date without a year, on every form where a recurring date field appears: a contact’s section, an entity, a life event, and each row of a repeatable list.
- **FR-004**: A required recurring date field MUST count as filled when the box is ticked and both a month and a day are given.
- **FR-005**: A date recorded without a year MUST open in the form with the box ticked and its month and day shown, and with no year shown anywhere, including the current year.
- **FR-006**: Saving the form unchanged MUST leave a date recorded without a year exactly as it was.
- **FR-007**: Ticking the box MUST keep the month and the day of a full date already given, and unticking it MUST give that date back with its year.
- **FR-008**: A month without a day, a day without a month, or a day the month does not have MUST be refused before anything is saved. 29 February MUST be accepted.
- **FR-009**: The month MUST be offered by its name in the reader’s language, and the month and day controls MUST each carry a label a screen reader announces.
- **FR-010**: The next date a reminder will fall on, shown in the form, MUST be worked out from the month and the day when the box is ticked.
- **FR-011**: How a date is stored, displayed, exported, synchronised and reminded MUST stay as it is. The defect and its fix are confined to how the date is entered in the web forms.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A person can record a birthday knowing only its day and month in one attempt, without typing any year, on every form listed in FR-003.
- **SC-002**: Opening and saving unchanged a date recorded without a year never gives it a year: zero year-less dates gain a year this way.
- **SC-003**: No date given with the box ticked is lost silently: every attempt ends saved as given, or with the form saying what is missing.
- **SC-004**: The behaviour is the same in every supported browser, since it no longer depends on how a browser treats an incomplete date.

## Assumptions

- The JSON API and the MCP tools are out of scope. They already accept a date with `year_is_unknown` set and discard the year given, so they never suffered from the defect.
- The existing **I do not know the year** box stays, with its wording. Only what appears next to it changes.
- The ordinary date field, which offers no such box, is not touched.
- Like every other form in the application, a form shown again after a refusal shows what is stored, not what was sent.
- The change is visible to people using Monica and gets an entry in What’s new, as the definition of done requires.
