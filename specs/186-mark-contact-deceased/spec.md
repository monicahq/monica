# Feature Specification: Mark a contact as deceased

**Feature Branch**: `2026-12-11-mark-contact-deceased` | **Created**: 2026-12-11 | **Status**: Draft

**Input**: “je veux implementer la feature mark as deceased”, with the product brief “Mark a contact as deceased” (sections 1 to 7) pasted in the conversation of 2026-12-11, and the design `design/Mark as Deceased.dc.html` (copied from the Claude Design project). The brief is the source for every behaviour; this file decides only what the brief leaves open or what the codebase changes.

**Context**: today nothing records a death except a life event. The Monica 4 importer turns `is_dead` with a date into a death life event and drops `is_dead` without one. Reminders already stop with a reason (`value_cleared`, `record_archived`, …) and come back when the reason goes. Birthday is a template field. Keep in touch is the contact rhythm of spec 181. There are no SmartLists and no calendar in the product.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Mark as deceased (Priority: P1)

From the actions menu of Mike Hannigan, the user picks **Mark as deceased**. One dialog, titled “Mark Mike Hannigan as deceased”, holds four parts: the date of death (day, month, year, each optional), a Keep or Suspend choice for every active reminder with **Keep all** and **Suspend all**, an optional death life event, and an optional remembrance reminder. A line says Keep in touch is paused and its setting kept. **Mark as deceased** applies everything at once.

**Why this priority**: the state is the feature; everything else reads it. **Independent Test**: mark a contact with each date precision and each reminder choice, then reload.

1. **Given** the dialog opens, **Then** the birthday reminder is set to Suspend and every other reminder to Keep, whatever its name or field.
2. **Given** a year after today, or a death before the known birth, **Then** the date refuses with “The date of death cannot be in the future.” or its birth counterpart, and nothing is applied.
3. **Given** no year, **Then** the life event option is disabled with “Needs at least the year of death, like any life event.”; **given** no day or month, **Then** the remembrance option is disabled with “Available once you know the day and month.”
4. **Given** the life event part, **Then** the user creates one of a chosen or new type dated with the death, or links an existing event without creating a second one; Last in touch is unchanged.
5. **Given** a partial contact, **Then** it can be marked; **given** any contact, **Then** it is not archived and no field, relationship, favourite or life event changes.
6. **Given** the confirmation, **Then** a flash reads “Mike Hannigan is marked as deceased” and the account log records the change and whether it came from the interface, the API or an assistant.

### User Story 2 - Edit death information and remove the status (Priority: P1)

A deceased contact’s menu offers **Edit death information** and **Remove deceased status** instead. Editing changes or clears the date and moves the remembrance reminder with it. Removing lists the reminders the death suspended, each ticked to be reactivated, and offers to suspend the remembrance reminder.

**Why this priority**: every change must be reversible (brief section 7). **Independent Test**: mark, edit, remove, and compare reminders and Keep in touch with the starting state.

1. **Given** a remembrance reminder, **When** the date changes, **Then** it moves to the new day and month; **when** day or month is cleared, **Then** the dialog says it will no longer recur.
2. **Given** removal, **Then** only reminders suspended by the death are offered; one stopped for another reason stays stopped.
3. **Given** removal, **Then** Keep in touch resumes with its previous rhythm and every life event stays.

### User Story 3 - The contact page reads the state (Priority: P2)

Next to the name, a quiet “Deceased · 1958–2024 · Aged 66” (or “Deceased · Aged 66”, or “Deceased”). Born and Died replace Birthday and Age in the summary. The birthday countdown and the Keep in touch controls are gone. The reminders block lists suspended reminders after active ones, each saying why (“Suspended when Mike was marked as deceased.”) with **Reactivate**.

**Independent Test**: open the page of a deceased contact at each date precision.

1. **Given** no birth year or no death year, **Then** no age is shown, never a current one.
2. **Given** any section, **Then** it stays visible and editable, and new reminders and life events can be added, including ones dated after the death.

### User Story 4 - Everywhere else (Priority: P2)

The rest of the product follows the state without being told.

1. **Given** a deceased contact, **Then** they are left out of birthday wishes, Keep in touch lists, counts, the board and its digest, and no suspended reminder reaches any channel.
2. **Given** a kept or remembrance reminder, **Then** it appears in vault reminders and the dashboard like any other.
3. **Given** a relationship, family tree node, contact list row, search result or contact picker showing a deceased person, **Then** it carries the Deceased indicator (with years on a tree node) and the person stays selectable; a partner reads “Partner” rather than “Current partner”, and nothing is renamed or ended.
4. **Given** the contact list, **Then** a filter offers All, Living and Deceased, All by default.

### User Story 5 - API, MCP, export and import (Priority: P2)

1. **Given** the API, **Then** a contact exposes its deceased state, date and precision, and endpoints mark, edit and remove it with the same choices as the dialog.
2. **Given** MCP, **Then** three tools mirror those endpoints.
3. **Given** an export and its import, **Then** the state, date, precision and each reminder’s suspension reason survive the round trip.
4. **Given** a Monica 4 file with `is_dead`, **Then** the contact is marked deceased with the file’s date, if any, and its death life event is still written.

### Edge Cases

- A contact with no active reminder: the reminder part is absent, not empty.
- Day 31 in a 30 day month: “April has 30 days.”; a day without month: “Choose a month to go with the day.”
- Marking twice is impossible: the menu no longer offers it.
- Deleting or editing the death life event never changes the state.
- Archiving or restoring a deceased contact keeps the state; a reminder suspended by the death is not reactivated by a restore.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: A contact MUST carry a deceased state (false by default), an optional date of death and its precision, as other dates do.
- **FR-002**: The date MUST NOT be in the future nor before the known date of birth, compared at the precision both have.
- **FR-003**: Marking, editing and removing MUST each be one operation: all of its changes apply or none do.
- **FR-004**: A reminder suspended by the death MUST say so and MUST be reactivable on its own; Monica MUST NOT infer a reminder’s meaning from its name or field.
- **FR-005**: Keep in touch MUST stop for a deceased contact without losing its rhythm, and resume on removal.
- **FR-006**: The remembrance reminder MUST recur yearly on the death’s day and month and follow later edits of the date.
- **FR-007**: Age MUST be the age at death when both years are known, and absent otherwise.
- **FR-008**: Every state change MUST be written to the account log with its origin.
- **FR-009**: Every screen listed in User Story 4 MUST show the indicator; none MUST hide the person.
- **FR-010**: The capability MUST be reachable through the API and MCP (constitution principle X) and carried by export and import.
- **FR-011**: An account imported before this feature MUST be marked only where the import itself wrote a death life event from `is_dead`; taking part in a death life event alone MUST NOT mark anybody.
- **FR-012**: SmartList criteria and calendar display are out of scope, since neither feature exists (answer of 2026-12-11); the contact list filter of User Story 4 stands in for them.
- **FR-013**: Wording MUST stay neutral and respectful, and every string MUST be translated.

### Key Entities

- **Contact**: gains the deceased state, the date of death and its precision.
- **Reminder**: gains a new stop reason, “deceased”, and may be the contact’s single remembrance reminder.
- **Contact rhythm**: unchanged; read as paused while its contact is deceased.

## Success Criteria *(mandatory)*

- **SC-001**: A user marks a contact as deceased, with a date, reminder choices, a life event and a remembrance, in one dialog and under two minutes.
- **SC-002**: Marking then removing the status leaves every field, relationship, life event, reminder and rhythm as it was, except the life event and remembrance the user chose to keep.
- **SC-003**: No birthday wish, Keep in touch suggestion or suspended reminder about a deceased contact reaches the user on any channel.
- **SC-004**: Every dialog part is operable with the keyboard alone and announced by a screen reader (WCAG 2.2 AA).

## Assumptions

- “Suspended independently” means stopped for any other existing reason; no manual Suspend button is added to reminders. The design’s “Suspended by you” row is illustrative.
- The birthday reminder is the reminder reading the contact’s Birthday field; the design’s **One page** dialog layout is used, not **Steps**.
