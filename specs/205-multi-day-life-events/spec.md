# Feature Specification: Life events that last several days

**Feature Branch**: `2026-12-29-multi-day-life-events`

**Created**: 2026-12-29

**Status**: Draft

**Input**: User description: "Support multi-day events ([#8293](https://github.com/monicahq/monica/issues/8293)): an optional end date in the form, the API and MCP, periods on the timelines, Last in touch that follows the end date, and days as a unit of duration. One pull request, no database migration."

**Context**: a sleepover, a conference or a trip can only be recorded on its first day. Monica already stores an end date, shows it in the details of a life event, returns it through the API, carries it in account exports and imports, and follows it for Last seen. Nobody can enter it, and the timelines and Last in touch ignore it.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Record and correct a period (Priority: P1)

Michael records "Weekend in Paris" with Jan. The form shows one date, as today. He chooses **Add an end date**, picks December 22, and reads "4 calendar days" beside it. Later he changes the end date, or removes it.

**Why this priority**: without it, no other part has anything to show.
**Independent Test**: record, edit and shorten a period from each of the three places, and read its details each time.

**Acceptance Scenarios**:
1. **Given** the form of the dashboard, a contact or a group, **When** it opens for a new life event, **Then** it shows one date and an **Add an end date** button.
2. **Given** a start on December 19, **When** Michael adds December 22 as the end date, **Then** the form reads "4 calendar days", and saving records one life event with that period and all its participants.
3. **Given** a start on December 19, **When** he saves with an end on December 18, **Then** it is refused beside the end date, and everything he typed is still there.
4. **Given** a saved period, **When** he edits it, **Then** the end date is already open and filled in.
5. **Given** a saved period, **When** he removes the end date or sets it to the start date, and saves, **Then** the life event is on a single day again.

### User Story 2 - Read periods on the timelines (Priority: P1)

Michael opens the dashboard, Jan's page or the page of a group and sees at a glance that Paris lasted from December 19 to 22, 4 days.

**Why this priority**: a period that reads as a single day looks like it was not saved.
**Independent Test**: record a period and a single day event, and read both on each timeline.

**Acceptance Scenarios**:
1. **Given** a period from December 19 to 22, **When** any timeline lists it, **Then** it appears once, at December 19, with both dates and "4 days".
2. **Given** a period from December 30, 2026 to January 2, 2027, **When** a timeline lists it, **Then** it is filed under 2026 and both years are written.
3. **Given** the period runs from December 19 to 22 and today is December 20, **When** the dashboard lists it, **Then** it says the event is happening now, not "Yesterday".

### User Story 3 - Last in touch follows the period (Priority: P2)

Michael spends December 19 to 22 with Jan. Last in touch on her page moves each day, as Last seen already does, and stops on the 22nd.

**Why this priority**: the issue asks for it, and reminders to keep in touch depend on it.
**Independent Test**: record the trip ahead of time, let each day pass, and read both dates on Jan's page.

**Acceptance Scenarios**:
1. **Given** that trip, spent together in person with nothing later recorded, **When** the days pass, **Then** Last seen and Last in touch are both unchanged on December 18, read the current day from December 19 to 22, and stay on December 22 from the 23rd.
2. **Given** a trip already over, **When** its end date is changed or removed, **Then** Last in touch is worked out again for everybody who took part.
3. **Given** a period Michael was not there for, **When** its days pass, **Then** Last in touch does not move.

### User Story 4 - Use periods through the API and an assistant (Priority: P2)

A client or an assistant records, changes and clears the end date with the endpoints and tools that already exist.

**Why this priority**: what the interface can do, the API must do.
**Independent Test**: create, update and clear a period through each endpoint and tool, and read it back.

**Acceptance Scenarios**:
1. **Given** a creation with a start and an end date, on a vault or a group, **When** it is sent, **Then** the answer returns the period.
2. **Given** a saved period, **When** an update leaves the end date out, sends null, or sends a new date, **Then** it is respectively kept, removed or replaced.
3. **Given** a period ending December 22, **When** an update moves only the start to December 25, **Then** it is refused with an error on the end date, and nothing changes.

### User Story 5 - Write a duration in days (Priority: P3)

Michael records that he spent 3 days actually working at a 5 day conference, without converting to hours.

**Why this priority**: asked for in the issue's comments, and useful without an end date.
**Independent Test**: save a duration of 3 days with and without an end date, then edit it.

**Acceptance Scenarios**:
1. **Given** the duration in the form, **When** Michael picks days and types 3, **Then** the life event lasts 3 days and the form reopens on "3 days".
2. **Given** a period of 5 days, **When** he sets, changes or removes a duration, **Then** the period does not change, and the reverse holds too.

### Edge Cases

- The night's update is missed: the next one catches up, even when the trip ended in between.
- An imported life event known only to the month, the year or the decade already has an end date: it keeps it until somebody removes it.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Users MUST be able to add, change and remove an optional end date wherever they record a life event (dashboard, contact, group) and when they edit one.
- **FR-002**: The form MUST show the number of calendar days, first and last included, and update it as either date changes.
- **FR-003**: An end date before the start date MUST be refused, with the same rule in the interface, the API and MCP.
- **FR-004**: An end date equal to the start date MUST be saved as no end date.
- **FR-005**: A new end date MUST be refused on a life event whose date is less precise than the day.
- **FR-006**: A period MUST stay one life event, whose participants took part in all of it, whatever its length.
- **FR-007**: The dashboard, contact and group timelines, and the Markdown export of a contact, MUST show both dates and the number of days of a period, in the reader's language and date format.
- **FR-008**: Timelines MUST list, order, group and count a period once, by its start date.
- **FR-009**: The dashboard MUST say a period is happening now from its first to its last day, and count from its last day once it is over.
- **FR-010**: Last in touch MUST use the last day of a period already reached, never a future day, and MUST advance daily while the period runs.
- **FR-011**: The rules deciding which life events count for Last in touch and Last seen MUST NOT otherwise change.
- **FR-012**: The existing API endpoints and MCP tools that create or update a life event MUST accept the end date, and an update MUST tell apart a date left out, null and a new date.
- **FR-013**: The form MUST accept a duration in minutes, hours or days, within today's limit of 365 days.
- **FR-014**: The period and the duration MUST stay independent, and a timeline showing both MUST make clear which is which.
- **FR-015**: The API reference and the help pages on recording a life event, the timeline and Last in touch MUST describe periods.

### Key Entities

- **Period**: the calendar days from the start date to the end date, both included; worked out, never typed.
- **Duration**: how long it effectively lasted, optional and typed by the user (a 4 day trip can hold 72 hours).

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The scenario of the issue (a sleepover or a conference) is recorded with one life event and no custom field.
- **SC-002**: Adding an end date takes at most two actions more than recording a single day.
- **SC-003**: The same period recorded through the form, the API and an assistant gives the same life event, Last seen and Last in touch.
- **SC-004**: Every life event without an end date shows the same dates, order and Last in touch as before.

## Assumptions

- The API and MCP field is `ended_on`, the name reading already returns, on `create-life-event`, `update-life-event` and `create-group-life-event`. No endpoint or tool is added.
- A period under way sits under "Past" on the dashboard from its second day, because timelines follow the start date.
- The date of the latest life event, search results, smart list criteria and the trash keep using the start date.
- [The life event model](../../spec/models/036-life-event-not-yet.md) asks whether a period appears on each day of the journal. The journal does not exist yet, so that question stays open; this feature only settles the timelines.
