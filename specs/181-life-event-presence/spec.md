# Feature Specification: Make “I was there” decide whether the user took part

**Feature Branch**: `2026-12-07-life-event-presence`

**Created**: 2026-12-07

**Status**: Draft

**Input**: User description: “The ‘I was there’ switch must be the single source of truth for whether the user’s own contact is a participant of a life event. Checked: the user’s own contact is a participant once the event is saved. Unchecked: it is not. Recording or editing a life event from the user’s own contact page with the switch off is refused.”

**Context**: spec 171 added **I was there** and stored it on the life event without touching its participants (its research, R1). Spec 180 then derived “and you” on both timelines from that stored answer alone. The user’s own contact can still be added by hand in **Who else was there**, so the switch and the participants are two answers to one question, and nothing keeps them in step. Two of the four combinations are wrong today:

- Michael records a lunch on Jim’s page with the switch on. Both timelines read “With Jim and you”, but the lunch is missing from Michael’s own page, from the dashboard filter on Michael, and from his own count of life events.
- Michael records a lunch on Jim’s page with the switch off and adds himself by hand. The dashboard reads “With Jim, Michael Scott”, Jim’s page reads “With Michael”, and the lunch sits on Michael’s page although he was not there.

This specification reverses the decision of spec 171 R1. Its two reasons no longer hold or are settled here: every vault has a contact representing the user, which cannot be deleted or made partial; and being named on every timeline is what the user asked for, limited to the events they were at.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - The switch puts the user among the participants, or takes them out (Priority: P1)

Michael records or edits a life event. Whatever else he chooses, the event takes part in his own contact’s life exactly when the switch is on.

**Why this priority**: this is the defect. Every other story is a consequence of this one.

**Independent Test**: record and edit life events from Jim’s page with the switch in each state, then read Michael’s own page, the dashboard filtered on Michael, and Michael’s count of life events.

**Acceptance Scenarios**:

1. **Given** Jim’s page, **When** Michael records a lunch with the switch on, **Then** the lunch is on Michael’s own page, the dashboard filtered on Michael shows it, and Michael’s count of life events grows by one.
2. **Given** Jim’s page, **When** Michael records a lunch with the switch off, **Then** the lunch is not on Michael’s page, the dashboard filtered on Michael does not show it, and his count does not change.
3. **Given** a lunch recorded with the switch on, **When** Michael edits it and turns the switch off, **Then** it leaves his page and his count, and his Last in touch is worked out again without it.
4. **Given** a lunch recorded with the switch off, **When** Michael edits it and turns the switch on, **Then** it appears on his page and in his count.
5. **Given** the API or an assistant sends Michael’s own contact among the participants with presence off, **When** the event is saved, **Then** it is saved without Michael’s own contact, and no error is returned.

---

### User Story 2 - Every timeline names the user once, and only when they were there (Priority: P1)

Every line listing the people of a life event agrees with the switch, on the dashboard, on the page of each person who took part, and on the user’s own page.

**Why this priority**: it is what the user sees, and today it contradicts the switch.

**Independent Test**: record the events of the table below and read each line.

**Acceptance Scenarios**: with Jim as the page the event is recorded on and Pam optionally added,

| # | Event | Dashboard | Jim’s page | Pam’s page | Michael’s page |
| --- | --- | --- | --- | --- | --- |
| 1 | Jim alone, on | With Jim and you | With you | — | listed, “With Jim” |
| 2 | Jim alone, off | With Jim | no “With” line | — | not listed |
| 3 | Jim and Pam, on | With Jim, Pam and you | With Pam and you | With Jim and you | listed, “With Jim, Pam” |
| 4 | Jim and Pam, off | With Jim, Pam | With Pam | With Jim | not listed |
| 5 | From Michael’s page with Jim, on | With Jim and you | With you | — | listed, “With Jim” |
| 6 | From Michael’s page alone, on | With you | — | — | listed, no “With” line |
| 7 | From Michael’s page, off | refused | refused | — | refused |

1. **Given** any of rows 1 to 6, **When** each page is read, **Then** it shows exactly the line in its cell.
2. **Given** any life event, **When** the dashboard is read, **Then** the user’s own name never appears in its line; the user is “you”, last.
3. **Given** the user’s own page, **When** it is read, **Then** it never says “you”.

---

### User Story 3 - The user cannot say they missed their own life event (Priority: P2)

On Michael’s own page, the switch is on and cannot be turned off, with a sentence saying why. Every other way in refuses the same thing.

**Why this priority**: row 7 is a contradiction the product must not be able to store, but it is reached less often than rows 1 to 6.

**Independent Test**: open the form on Michael’s own page; then send the same request through the API and an assistant with presence off.

**Acceptance Scenarios**:

1. **Given** Michael’s own page, **When** he opens the form to record or edit a life event, **Then** the switch is on, cannot be changed, and a sentence next to it says why.
2. **Given** a request recording or editing a life event on Michael’s own contact with presence off, **When** it is sent through the form, the API or an assistant, **Then** it is refused with that same sentence and nothing is saved.
3. **Given** a person using a screen reader on Michael’s page, **When** they reach the switch, **Then** it is announced as unavailable, followed by its reason.

---

### User Story 4 - The user is never offered as somebody else who was there (Priority: P2)

**Who else was there** no longer lists the user’s own contact, on a contact page or on the dashboard. The switch is the one way to say the user took part.

**Why this priority**: removing the second way of saying it is what keeps the two answers from drifting apart again.

**Independent Test**: search for Michael’s own name in **Who else was there** on Jim’s page and on the dashboard.

**Acceptance Scenarios**:

1. **Given** Jim’s page, **When** Michael searches for his own name in **Who else was there**, **Then** he is not offered.
2. **Given** the dashboard, **When** Michael searches for his own name, **Then** he is not offered.
3. **Given** the dashboard, **When** Michael chooses nobody and turns the switch on, **Then** the event can be saved, and it is about Michael’s own contact (row 6).
4. **Given** the dashboard, **When** Michael chooses nobody and leaves the switch off, **Then** the event cannot be saved, as today without a person.

---

### Edge Cases

- The user’s own contact is the page the event is recorded on and other people are added: row 5. The switch is locked on.
- An event is edited from Jim’s page while the user is among its participants and the switch is turned off: the user’s own contact is removed, Jim stays.
- An event recorded from the user’s own page is later edited from Jim’s page with the switch turned off: refused, since the user is the person it is about. [Assumption: the event is about whoever it was recorded on, its first participant.]
- An event whose only participants are the user and Jim, recorded on Jim’s page, has the switch turned off: it stays on Jim’s timeline only.
- A life event recorded on a group, through the group API, or by an import never shows the switch: the user was there exactly when their own contact is among the people ticked or imported.
- Life events recorded since spec 171: aligned once, as FR-012 says. Those recorded before it are left as they are, and may still disagree until somebody edits them.
- An export written before this change carries no presence: the import reads it from the people, as for a group.
- The life event is in the trash: restoring it restores its participants as they were, the user’s own contact included.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: After any life event is saved, the user’s own contact MUST be among its participants if and only if the event records that the user was there.
- **FR-002**: FR-001 MUST hold whatever the way in: the form on a contact page, the form on the dashboard, the API, an assistant, a group, the group API and both imports. The ways in that never show the switch (a group, the group API, both imports) MUST record that the user was there exactly when the user’s own contact is among the people they were given.
- **FR-003**: When presence is off, the user’s own contact MUST be left out of the participants even when it was sent among them, without an error.
- **FR-004**: When presence is on, the user’s own contact MUST be added once, after the people chosen.
- **FR-005**: Saving a life event whose subject is the user’s own contact with presence off MUST be refused, with one sentence that is the same in the form, the API and an assistant.
- **FR-006**: On the user’s own contact page, the form MUST show the switch on and unavailable, with that sentence attached to it, as the project shows every refused control.
- **FR-007**: **Who else was there** MUST NOT offer the user’s own contact, on a contact page or on the dashboard. On the dashboard, choosing nobody with the switch on MUST record the event on the user’s own contact.
- **FR-008**: Each person’s count of life events, their latest life event and their Last in touch MUST follow the participants after every save, the user’s own contact included.
- **FR-009**: The dashboard line, each contact page line and the user’s own page MUST read as the table of User Story 2.
- **FR-010**: The export MUST carry whether the user was there, and the import MUST restore it; an export without it is read as **FR-002** decides for imports.
- **FR-011**: A life event MUST record that the user was not there unless something says they were. This holds for the stored default and for the API and an assistant when presence is omitted.
- **FR-012**: Life events that exist when this ships MUST be aligned once:
  - recorded before spec 171 was merged (2026-11-29 23:39:56 UTC): left exactly as they are;
  - recorded since by a way in that never shows the switch: the switch follows the participants, so the user was there exactly when their own contact is a participant;
  - recorded since through the form, the API or an assistant: the participants follow the switch, so the user’s own contact is added or removed;
  - an event about the user’s own contact is marked as attended either way (row 7 cannot be stored);
  - the counts, latest life event and Last in touch of every contact touched are worked out again.

### Key Entities

- **Life event**: something that happened, on a date, of a type. Records whether the user was there.
- **Participant**: a contact who took part in a life event, in an order; the first is the person the event is about.
- **The user’s own contact**: the one contact of a vault that represents the user. Always present, never deleted, never partial.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: For every life event saved after the change, from every way in, the switch and the presence of the user’s own contact among its participants agree, every time.
- **SC-002**: Each of the 7 rows of the table in User Story 2 reads exactly as written, on the dashboard and on each contact page.
- **SC-003**: The user’s own name is offered in **Who else was there** on no screen.
- **SC-004**: A keyboard only or screen reader user hears, on their own page, that the switch is unavailable and why, without having to try it.
- **SC-005**: The same event sent through the form, the API and an assistant ends with the same participants.

## Assumptions

- The person an event is about is its first participant, as today; it is the contact page it was recorded on, or the first person chosen on the dashboard.
- The display code merged with spec 180 already produces the table of User Story 2 once the participants agree with the switch; this specification changes what is stored, not how a line is worded.
- The refusal sentence is new copy and is translated into every shipped locale.
- The limit between “before spec 171” and “since” is the time its pull request (#8086) was merged into `main`.
- On an update through the API or an assistant, omitting presence keeps what is stored, as today.

## Clarifications

### Session 2026-12-07

- Q: How is a life event about the user alone recorded from the dashboard, once the user is no longer offered as a person? → A: choosing nobody with the switch on records it on the user’s own contact.
- Q: What presence do a group, the group API and the imports record, since they never show the switch? → A: it follows the people given: the user was there exactly when their own contact is among them. The export carries presence and the import restores it.
- Q: Are the life events recorded before this change aligned, and in which direction? → A: the stored default becomes “was not there”, in a new migration. Life events recorded since spec 171 are aligned; those recorded before it are not touched, because every one of them says “was there” and almost none lists the user, so aligning them would either put the user on nearly every event or move Last in touch back for almost every contact.
