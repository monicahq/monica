# Feature Specification: Name the user last on a timeline when they were there

**Feature Branch**: `2026-12-07-timeline-presence`

**Created**: 2026-12-07

**Status**: Draft

**Input**: User description: “On the timeline, a life event where the user was there shows, in its line listing the people who took part, every participant and then the user, always last. Keep the decision of spec 171: do not add the user’s own contact as a participant; derive the last entry from whether the user was there.”

**Context**: spec 171 added **I was there** to the life event form. It records presence on the life event and adds nobody to its participants, so once the event is saved, nothing on a timeline says the user was there. Michael records a lunch on Jim’s page with Dwight and ticks the switch: Jim’s timeline reads “With Dwight”, as if Michael had only heard about it.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See that you were there on a contact’s timeline (Priority: P1)

Michael opens Jim’s page. The lunch he attended with Jim and Dwight reads “With Dwight, you”. The argument Pam told him about, recorded with the switch off, reads “With Dwight”.

**Why this priority**: the contact page is where life events are recorded and read most, and it is where the missing information is noticed.

**Independent Test**: record life events on a contact page with the switch in each state, with and without other people, and read the line on that contact’s timeline.

**Acceptance Scenarios**:

1. **Given** a life event on Jim’s page with Dwight and the switch on, **When** Jim’s timeline is read, **Then** the line lists Dwight, then the user, last.
2. **Given** the same event with the switch off, **When** Jim’s timeline is read, **Then** the line lists Dwight only.
3. **Given** a life event with nobody but Jim and the switch on, **When** Jim’s timeline is read, **Then** the line shows only the user.
4. **Given** a life event with nobody but Jim and the switch off, **When** Jim’s timeline is read, **Then** no line is shown, as today.
5. **Given** an event edited from on to off, **When** the timeline is read again, **Then** the user is no longer in the line; and the reverse.

---

### User Story 2 - See it on the vault dashboard (Priority: P1)

The vault dashboard timeline lists every participant of a life event. When the user was there, they come after all of them.

**Why this priority**: the dashboard is the second place the timeline is read, and the two must not disagree.

**Independent Test**: record the same events as in story 1 and read the dashboard timeline.

**Acceptance Scenarios**:

1. **Given** a life event with Jim and Dwight and the switch on, **When** the dashboard is read, **Then** the line lists Jim, Dwight, then the user.
2. **Given** the switch off, **When** the dashboard is read, **Then** the line lists Jim and Dwight only.

---

### Edge Cases

- The user’s own contact was added by hand as a participant and the switch is on: the user appears once, last, not twice.
- The user’s own contact was added by hand and the switch is off: it is listed where it was added, under its own name, as today. The switch is what this feature reads; a participant is never removed from the line.
- On the timeline of the user’s own contact, the user is the subject of the page and is not named again.
- The vault holds no contact for the user: the user is still named, since the entry comes from the switch and not from a contact.
- A life event recorded before spec 171 is recorded as attended, so it now names the user. That is the stored truth, not a regression.
- A life event recorded from a group’s page has no switch and is recorded as attended (spec 171), so it names the user on contact pages and on the dashboard.
- The group history is left as it is (FR-007).
- Languages where “and you” or the case of “you” changes the rest of the line are handled by the translation of the line, not by joining words.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: On a contact’s timeline and on the vault dashboard timeline, a life event the user was there for MUST name the user in its line of people, after every participant.
- **FR-002**: A life event the user was not there for MUST NOT name the user, unless the user’s own contact is one of its participants, in which case it is listed as any participant is today.
- **FR-003**: The user MUST appear at most once in a line.
- **FR-004**: When the user is the only person left in the line, the line MUST be shown with the user alone.
- **FR-005**: The user MUST be named with the same word the life event details screen already uses for them (“You”, written in the case the line needs), and MUST NOT be a link.
- **FR-006**: Recording presence MUST still add nobody to the life event’s participants. Participant counts, search, Last in touch and every other use of participants MUST be unchanged.
- **FR-007**: The group history MUST NOT name the user. Its line (“2 of 5 were there: Jim and Pam”) counts the group’s members, which the user is not, and every event recorded from a group is recorded as attended, so naming the user there would add them to every entry.

### Key Entities

- **Life event**: already records whether the user was there. Nothing new is stored.
- **Line of people**: what a timeline entry shows under its title, “With …”. It gains a last entry derived from presence.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: For every life event on a contact timeline and on the dashboard, the line names the user exactly when the user was there or their own contact took part, and never twice.
- **SC-002**: When the user is named, they are the last entry in 100% of lines.
- **SC-003**: No count, search result or Last in touch date changes as a result of this feature.
- **SC-004**: The line reads naturally in every shipped locale that a check of the translation covers, with no fragment joined outside a translated phrase.

## Assumptions

- “You” is the word, as on the life event details screen, rather than the user’s own name: the product addresses the reader, and a vault may have no contact for them.
- The line keeps its present separator between names; only the last entry is added.
- The life event details screen, the Markdown export of a contact and the delete confirmation sentence are out of scope; this feature is about the timeline lines only.
- The API and the MCP server already return whether the user was there, so neither changes.

## Clarifications

### Session 2026-12-07

- Q: Does the group history also name the user? → A: No. It stays as it is (FR-007).
