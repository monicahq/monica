# Feature Specification: Reminders on the dates of an entity

**Feature Branch**: `2026-12-03-entity-date-reminders` | **Created**: 2026-12-03 | **Status**: Draft

**Input**: User description: "Reminders on entity dates (GitHub issue monicahq/monica#8125, support MON-906545). A user wants Monica to remind them every year of their dogs' birthdays, the way it reminds them of a contact's birthday. An entity (animal, object, place, or any entity type an account creates) whose template has a date field must offer the same reminder control as a contact's date field. This applies to every entity type, not only animals. Once set, the reminder appears in the vault's reminders and sends its notification like any other, naming the entity and linking to its page. The JSON API and MCP tools that write entity field values accept the same reminder input as the contact section endpoint."

## Context

A contact's date field carries a control that asks Monica to remind the reader of that date: repeat, time, time zone, the wording of the reminder, and a line announcing the next one. A record of any other entity type (an animal, an object, a place, or a type the account created) has date fields too, through its template, but its form shows no such control. Somebody who records the date of birth of their dog therefore cannot be reminded of it.

Storing, scheduling, silencing and erasing a reminder already accept an entity. What a person sees or calls does not, which [research.md](research.md) lists.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Ask to be reminded of a date on an entity (Priority: P1)

Dwight Schrute keeps his farm animals in Monica, under the Animal type. On the record of his goat, Mose Junior, he fills in the date of birth, ticks "Remind me about this date", leaves the repeat on every year, and saves. A year later Monica reminds him of it, as it would of a contact's birthday.

**Why this priority**: This is the request from support. Everything else in this spec makes the reminder visible or reachable elsewhere.

**Independent Test**: On a record of any entity type whose template holds a date field, tick the reminder control, save, and check a reminder now exists for that date with the repeat, time, time zone and wording chosen.

**Acceptance Scenarios**:

1. **Given** an entity record of any type whose template has a recurring or a specific date field, **When** the reader opens its form, **Then** each such field shows the same reminder control as a contact's date field.
2. **Given** the reader ticks the control and saves, **When** the record is saved, **Then** a reminder exists for that date, with the settings chosen.
3. **Given** a record with a reminder on a date, **When** the reader reopens its form, **Then** the control is ticked and shows the settings saved.
4. **Given** a record with a reminder, **When** the reader unticks the control, **Then** the form warns that saving removes the reminder and keeps the date, before anything is saved.
5. **Given** the reader unticks the control and saves, **When** the record is saved, **Then** the reminder is removed and the date is unchanged.
6. **Given** the reader ticks the control on a date left empty, **When** the record is saved, **Then** the save is refused with the same message a contact receives, and nothing is written.
7. **Given** a new record being created, **When** the reader fills a date and ticks the control, **Then** the record is created with its reminder.

### User Story 2 - See and receive the reminder like any other (Priority: P1)

Mose Junior's birthday comes. Dwight receives the reminder email, which names Mose Junior. In the vault's reminders, the reminder is listed under Mose Junior's name, and the name opens the record.

**Why this priority**: A reminder that arrives without saying what it is about, or that is listed without a name, is the same as no reminder. Story 1 is not usable without it.

**Independent Test**: Give an entity a reminder whose next date has come, deliver the due reminders, and check the email names the entity; open the vault's reminders and check the row names the entity and links to its page.

**Acceptance Scenarios**:

1. **Given** a reminder about an entity is due, **When** it is delivered, **Then** the email names the entity.
2. **Given** a reminder about an entity, **When** the reader opens the vault's reminders, **Then** the row shows the entity's name, and the name opens the entity's page.
3. **Given** the entity is deleted, **When** the reader opens the vault's reminders, **Then** its reminder is no longer listed as upcoming, as for a deleted contact, and it comes back when the entity is restored.
4. **Given** the reader answers a delivered reminder about an entity (remembered or forgotten), **When** the answer is saved, **Then** it is recorded as for any other reminder.

### User Story 3 - The entity page shows that a date carries a reminder (Priority: P2)

Dwight opens Mose Junior's page, not the form. Beside the date of birth he sees that a reminder is set on it, as he would on a contact's page.

**Why this priority**: Without it, the reader has to open the form to find out. It is a convenience, and story 1 already works without it.

**Independent Test**: Give an entity a reminder on a date, open its page, and check the date shows that it carries a reminder.

**Acceptance Scenarios**:

1. **Given** a date with a reminder, **When** the reader opens the entity's page, **Then** the date shows the same mark a contact's date shows when it carries a reminder.
2. **Given** a date without a reminder, **When** the reader opens the entity's page, **Then** no mark is shown.

### User Story 4 - Set the reminder through the API or an assistant (Priority: P2)

Jim Halpert asks his assistant to record that his cat was born on 12 May and to remind him every year. The assistant creates or updates the record through the MCP server and asks for the reminder at the same time.

**Why this priority**: The constitution asks that what a person can do on a screen can be done through the API and by an assistant. It depends on story 1.

**Independent Test**: Update an entity through the API with a date and a reminder input shaped as for a contact section, then read the vault's reminders through the API and check the reminder is there, about that entity.

**Acceptance Scenarios**:

1. **Given** an entity, **When** it is created or updated through the API with a date and a reminder input for that date, **Then** the reminder is created with the settings given, using the same input shape as the contact section endpoint.
2. **Given** an entity with a reminder, **When** it is updated through the API without any reminder input for that date, **Then** the reminder is kept unchanged.
3. **Given** an entity with a reminder, **When** it is updated through the API with the reminder explicitly switched off, **Then** the reminder is removed and the date is kept.
4. **Given** a reminder input naming a field that is not a date of that entity's template, **When** the request is sent, **Then** it is refused as invalid, as for a contact.
5. **Given** the same request made through the MCP tool that creates or updates an entity, **When** the assistant calls it, **Then** it answers exactly as the API does.
6. **Given** a vault holding reminders about contacts, groups and entities, **When** its reminders are listed through the API, **Then** the reminders about entities are included, each saying which entity it is about and how to reach it, and the list can be narrowed to reminders about entities.

### Edge Cases

- A date inside a repeating group of fields (several rows of the same fields) offers no reminder, as on a contact.
- A date whose year is unknown can carry a yearly reminder, as on a contact, and the line announcing the next reminder says so the same way.
- Clearing the date of a record that has a reminder silences the reminder rather than deleting it, as on a contact, and filling the date again offers it back.
- Moving a record to another version of its template, where the date field is gone, treats its reminder as it treats a contact's in the same situation.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The form of an entity record MUST show the reminder control on every top level date field of its template, recurring or specific, for every entity type.
- **FR-002**: The control MUST behave as it does on a contact: the same choices, the same defaults, the same line announcing the next reminder, the same warning before a reminder is removed, and the same refusal when a reminder is asked for on an empty date.
- **FR-003**: Saving the form MUST create, change or remove the reminder of each date as the control asks, on creation as well as on update, and reopening the form MUST show it as saved.
- **FR-004**: The page of an entity record MUST mark a date that carries a reminder, the same way a contact's page does.
- **FR-005**: The vault's list of reminders MUST name the entity a reminder is about and link to the entity's page.
- **FR-006**: The reminder email MUST name the entity a reminder is about.
- **FR-007**: The JSON API that creates and updates an entity MUST accept the reminder input the contact section endpoint accepts, with the same validation and the same refusals.
- **FR-008**: An API or MCP update that does not mention a date's reminder MUST keep that reminder unchanged.
- **FR-009**: The JSON API that lists a vault's reminders MUST include reminders about entities, MUST describe the entity each one is about, and MUST let the caller narrow the list to them.
- **FR-010**: The MCP tools that create and update an entity MUST accept the reminder input and answer exactly as the API does.
- **FR-011**: Every new string the reader sees MUST be translated into every configured locale.
- **FR-012**: The API reference, the product documentation on reminders, and the changelog MUST say that a reminder can be set on the date of any record, not only of a contact.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A reader can ask to be reminded of a date on a record of any entity type in one save of its form, with no step beyond what the same request takes on a contact.
- **SC-002**: Every reminder about an entity is listed in the vault's reminders with the entity's name and a working link, in 100% of cases, including on the same day as reminders about contacts.
- **SC-003**: Every delivered reminder about an entity names that entity.
- **SC-004**: A reminder set through the API or an assistant is indistinguishable, in the vault's reminders and in the email, from one set on the form.

## Assumptions

- The reminder control, its settings and its wording are reused as they exist on a contact. Nothing about how a reminder looks or behaves is redesigned.
- An entity has no Reminders tab of its own, unlike a contact. A reminder about an entity is reached from the date on its form and page, and from the vault's reminders. A page listing one entity's reminders is out of scope.
- Manual reminders, the ones a reader writes on a contact without a date field, are out of scope for entities.
- Related issues #6089 and #4690 are read for context only. This spec covers the dates of entities and nothing else they may ask for.
