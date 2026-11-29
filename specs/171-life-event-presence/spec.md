# Feature Specification: Say whether you were there when you record a life event

**Feature Branch**: `2026-11-29-life-event-presence` | **Created**: 2026-11-29 | **Status**: Draft

**Input**: “Fix issue 8074. Change the life event form to match design 3a exactly. On the dashboard, the form no longer picks the user by default. Add an ‘I was there’ switch: when on, Last in touch is updated if the type allows it; otherwise not. Check the API and the MCP server. Update the end user documentation on life events.”

**Design reference**: block `3a` of `design/meal-entry-options.dc.html`. Turns 1 and 2 of that file are earlier explorations.

**Context**: issue 8074. Pam tells you Jim and Dwight argued. You record it with both of them, and Last in touch moves on both pages as if you had seen them, because today only the type decides. Whether you were there belongs to each life event.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Record something you only heard about (Priority: P1)

You add an Argument on Jim's page with Dwight, leave **I was there** off as it starts, and save. It is on both timelines; neither Last in touch moves.

**Independent Test**: record events with the switch in each state, on types that do and do not update Last in touch, and read each participant's Last in touch.

1. **Given** the panel opened to add, **When** the details step appears, **Then** **I was there** is off.
2. **Given** a type that updates Last in touch and a past date, **When** saved with the switch off, **Then** no participant's Last in touch changes.
3. **Given** the same, **When** saved with the switch on, **Then** every participant's Last in touch moves to that date if it is later.
4. **Given** a type that does not update it (Move), **When** saved with the switch on, **Then** nothing changes.
5. **Given** a future date and the switch on, **When** the day comes, **Then** Last in touch is updated; with the switch off, it is not.

### User Story 2 - Correct whether you were there (Priority: P1)

You edit a lunch you had recorded as attended, turn the switch off and save: Michael's Last in touch goes back to the latest event that still counts, or to nothing.

1. **Given** an event that counts, **When** the switch is turned off and saved, **Then** each participant's Last in touch is worked out again without it.
2. **Given** an event with the switch off, **When** turned on and saved, **Then** it is worked out again with it, if its type allows.
3. **Given** an event recorded before this feature, **When** opened for editing, **Then** the switch is on.

### User Story 3 - The form looks like design 3a (Priority: P1)

The details step is redrawn as 3a: a tinted header with the type's mark, category, name and **Change type**; one row per piece with its label in a left column (**When**, **I was there**, **Who else was there**, each opened detail, **Add a detail**); **Cancel** left and the submit button right.

**Independent Test**: compare the details step with 3a side by side, from a contact page, the dashboard and in editing, light and dark, desktop and phone width.

1. **Given** the switch on, **Then** its row has the success tint, the track is green with the knob at the end, and the text reads “Yes, I took part in this [type]”.
2. **Given** the switch off, **Then** no tint, a neutral track with the knob at the start, and “No, someone told me about it”.
3. **Given** keyboard focus on the switch, **When** Space is pressed, **Then** it changes and is announced as a switch with its state.
4. **Given** a detail chosen under **Add a detail**, **Then** its row shows its label, its hint if any, its control and a remove button, and its chip leaves the list.
5. **Given** a custom field offering a short list of choices, **Then** its choices show as selectable pills.
6. **Given** the Duration detail, **Then** it takes a number in minutes or hours and stores the same duration either way.

### User Story 4 - On the dashboard, the people are added in their row (Priority: P2)

1. **Given** the vault dashboard, **When** **Add a life event** is opened, **Then** the reader chooses the category and the type first, and on the details step nobody is chosen; **Who else was there** offers **Add someone**, and the first person added is the one it is recorded for.
2. **Given** a refused form after a person was chosen, **When** the panel reopens, **Then** that person is still chosen.

### User Story 5 - The API and an assistant can say it (Priority: P2)

1. **Given** an API client, **When** it creates an event with the field false, **Then** Last in touch does not move and reading the event returns false.
2. **Given** a client that omits the field, **When** it creates an event, **Then** the user is taken to have been there.
3. **Given** the MCP tools that create and update an event, **When** they send the field, **Then** the result equals the API's.

### User Story 6 - The documentation explains it (Priority: P3)

1. **Given** the page on recording a life event, **When** followed, **Then** every control it names exists, **I was there** included.
2. **Given** the section on Last in touch, **When** read, **Then** it says an event counts only when you were there and its type allows it.

### Edge Cases

- Changing an event's type works Last in touch out again with the new type and the stored presence.
- Switching a type's **Updates “Last in touch”** off and on: events with presence off still do not count.
- Deleting, restoring, merging, undoing a merge, rolling back an import: events with presence off are left out.
- A language where the demonstrative depends on the noun's gender, or where nouns keep a capital.
- An event recorded from a group's page has no switch and is recorded as attended, as today.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Every life event MUST record whether the user was there.
- **FR-002**: A life event MUST count towards Last in touch only when the user was there, its type updates Last in touch, and its date is not in the future.
- **FR-003**: Every place that works Last in touch out again MUST apply FR-002.
- **FR-004**: Existing life events MUST be recorded as attended, so no Last in touch shown today changes.
- **FR-005**: Changing presence on an existing event MUST work Last in touch out again for its participants.
- **FR-006**: The details step MUST match block 3a: layout, rows, label column, colours, tints, borders, radii, spacing, type sizes, the switch and its transitions, the detail rows, the **Add a detail** chips and the footer, except where this specification says otherwise.
- **FR-007**: The panel MUST offer the **I was there** switch in creation and editing, from a contact page and from the dashboard.
- **FR-008**: The switch text MUST read “Yes, I took part in this [type]” when on and “No, someone told me about it” when off.
- **FR-009**: The switch MUST be keyboard operable, expose its role and state, and be named by its label.
- **FR-010**: In creation the switch MUST start off, a deliberate departure from 3a; in editing it MUST start at the stored value.
- **FR-011**: A refused form MUST come back with the switch as the user set it.
- **FR-012**: On the dashboard, the panel MUST start with the category and the type and choose nobody; the row, named **Who else was there**, MUST add the other people, the user being covered by **I was there**.
- **FR-013**: The Duration detail MUST accept minutes or hours and store the same duration as today.
- **FR-014**: A custom field offering a short list of choices MUST show as selectable pills.
- **FR-015**: The API MUST accept presence on creation and update, return it on every read, treat a creation without it as attended, and keep the stored value on an update without it.
- **FR-016**: The MCP tools that create, update and read a life event MUST behave as the API does.
- **FR-017**: The API reference and the MCP documentation MUST describe the field.
- **FR-018**: The end user pages on recording a life event and on life event types MUST describe the switch, its effect on Last in touch and the dashboard's first step.
- **FR-019**: Every new string MUST be translated in every configured locale.

### Key Entities

- **Life event**: gains whether the user was there, true for every existing event. **Life event type** and **Contact** are unchanged.

## Success Criteria *(mandatory)*

- **SC-001**: The reporter's scenario leaves Last in touch unchanged on both pages, every time.
- **SC-002**: Last in touch on every existing contact page is identical before and after the change.
- **SC-003**: A reviewer comparing the details step with 3a finds no difference beyond those this specification and the plan list.
- **SC-004**: A keyboard only user can record a life event, switch included.
- **SC-005**: One event created through the form, the API and an assistant ends with the same presence and the same Last in touch.

## Assumptions

- Only the details step is redrawn; the steps that choose the person and the type keep their design.
- The design's sample content (Note, Occasion, Meal, the placeholders) belongs to the Meal type and is not product copy. Fixed details keep their labels (Summary, Description, Place, Duration). The form's own labels are adopted: **When**, **I was there**, **Who else was there**, **Add a detail**, **Optional**.
- The switch records presence only; it does not add the user's own contact as a participant.
- The group composer and the group API keep their behaviour and record events as attended.
- An integration that omits the field gets “attended”, unlike the form, because it cannot show the choice to a person.

## Clarifications

### Session 2026-11-29

- Q: Does **I was there** start on, as 3a shows, or off? → A: Off, in creation, from every entry point.
- Q: The type tile at 12%, as everywhere else, or 16% as in 3a? → A: 12%.
- Q: On the dashboard, ask who it happened to before the type? → A: No: category, type, then the others in **Who else was there**; the switch covers the user, so no **Add yourself**.
