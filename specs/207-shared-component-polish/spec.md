# Feature Specification: First polish pass on the shared components

**Feature Branch**: `2027-01-01-shared-component-polish` | **Created**: 2027-01-01 | **Status**: Draft

**Input**: User description: "Perform a first UI polish pass across Monica. The goal is not to redesign the interface, but to
make it feel more refined […] Start with shared UI components and the most frequently used interactions."

## Strategic alignment

- **Problem**: Monica answers unevenly. No shared control shows that it is pressed, the most used menu appears abruptly while
  two others fade in, and a form that reloads the page shows nothing while it is being sent.
- **Primary audience**: [Individuals](../../docs/STRATEGY.md#individuals), and everybody else who uses the web application.
- **Strategic pillar**: None directly. It serves two [principles](../../docs/STRATEGY.md#product-principles), personality and accessibility.
- **User benefit**: People can tell that Monica received their action, what it is doing and what changed.
- **Privacy and ownership**: No record, access right or stored data changes.
- **Boundaries**: No celebration, streak or sound, and nothing that makes a task slower.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Controls answer the hand (Priority: P1)

Pam uses a contact record with a mouse, a keyboard, then her phone. Each control shows its state the same way everywhere.

**Why this priority**: Buttons, fields and links are on every screen, so this reaches the most interactions.
**Independent Test**: Go through each component of FR-001 with a mouse, a keyboard and a touch screen, in both themes.

**Acceptance Scenarios**:

1. **Given** a button at rest, **When** Pam holds it down, **Then** it looks pressed at once, and returns to rest on release.
2. **Given** a touch screen, **When** Pam taps a row, **Then** the row looks pressed and keeps no hover look after the tap.
3. **Given** a keyboard, **When** Pam moves through a screen, **Then** each control in turn shows a visible focus indicator.
4. **Given** an unavailable control, **When** Pam points at it or presses it, **Then** it shows no hover or pressed state.

### User Story 2 - Monica says that it is saving, then that it saved (Priority: P1)

Jim saves a form on a slow connection, sees that the save is under way, and has time to read the confirmation.

**Why this priority**: Doubt about a save makes people press twice or leave too early.
**Independent Test**: On a slowed connection, save, be refused and delete, and watch the button, the form and the message.

**Acceptance Scenarios**:

1. **Given** a completed form, **When** Jim presses save twice, **Then** the button shows that it is working, keeps its width,
   and the form is sent once.
2. **Given** a refused save, **When** the answer arrives, **Then** the button is usable again and the errors show.
3. **Given** a confirmation, **When** Jim points at it or moves the focus into it, **Then** its countdown waits until he leaves.

### User Story 3 - Things arrive and leave without a jolt (Priority: P2)

Angela opens menus and dialogs, then loads more rows. Things of one kind behave alike, and the rest of the screen stays still.

**Why this priority**: It removes the most visible inconsistency, but the interface can be used without it.
**Independent Test**: Open and close each kind of menu, dialog and tooltip, then filter and extend a list.

**Acceptance Scenarios**:

1. **Given** any shared menu, **When** Angela opens or closes it, **Then** it uses the same transition as every other menu.
2. **Given** a list being refreshed, **When** the answer takes time, **Then** the current rows stay, dimmed, until it arrives.
3. **Given** a system that asks for reduced motion, **When** Angela does any of this, **Then** nothing moves, scales or fades.

### User Story 4 - Shared pieces line up (Priority: P3)

Oscar goes from a list to a record to the settings, and finds the same spacing, alignment and text hierarchy in both themes.

**Why this priority**: Each difference is small. They count once the interactions are right.
**Independent Test**: Compare the screens of FR-002 side by side in both themes, at phone and desktop widths.

**Acceptance Scenarios**:

1. **Given** two components of the same size on one line, **When** Oscar compares them, **Then** their heights and text align.

### Edge Cases

- An answer arrives almost at once: the working state does not flash.
- The connection fails, or the person comes back with the Back button: the form can be sent again.
- Several buttons submit one form: the pressed one decides what is sent, and only it shows the working state.
- Scripting is unavailable: every form and link works as it does today.
- A right to left language: every sideways movement is mirrored.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The pass MUST cover the shared buttons, icon buttons, links, text fields, choice lists, checkboxes, switches,
  tabs, chips, list rows, menus, dialogs, tooltips, help bubbles, confirmations, copy buttons and list panels.
- **FR-002**: The result MUST be checked on the vault list, the vault dashboard, the contact list, a contact record, the form
  that adds a contact, and one settings list.
- **FR-003**: On those screens, a handwritten copy of a shared component MUST be replaced by it when both do the same job.
- **FR-004**: The rest, hover, focus, pressed and unavailable states of a component MUST be distinct, and look alike across
  components.
- **FR-005**: A hover, focus or pressed state MUST NOT move or resize anything around the control.
- **FR-006**: A button that submits a form MUST show that it is working until the answer arrives, announce it to screen
  readers, and prevent a second submission.
- **FR-007**: A confirmation MUST pause its countdown while it is pointed at or holds the focus.
- **FR-008**: Each successful action MUST be confirmed once: no message is added where one already shows.
- **FR-009**: Components of the same kind MUST appear and leave with the same transition.
- **FR-010**: A transition MUST last at most 300 ms and never delay the next action. The countdown and the drawn mark of a
  confirmation are exempt.
- **FR-011**: Every animation and transition MUST stop when the system asks for reduced motion, without losing information.
- **FR-012**: Only confirmations and loading indicators may move on page load or in a loop.
- **FR-013**: Spacing, alignment and text sizes in the components of FR-001 MUST use the existing scale.
- **FR-014**: Every state MUST meet WCAG 2.2 AA in both themes.
- **FR-015**: The pass MUST NOT change the palette, the typefaces, the layout of a screen, existing wording, the order of the
  focus or the steps of a task, and MUST NOT add a dependency.

## Success Criteria *(mandatory)*

- **SC-001**: Every component of FR-001 shows all its applicable states in both themes.
- **SC-002**: A press is visible within 100 ms on every interactive component of FR-001.
- **SC-003**: On a slowed connection, pressing a save button five times saves once.
- **SC-004**: With reduced motion on, no movement or fade is seen on the screens of FR-002.
- **SC-005**: At rest, those screens keep every block in the same place, apart from alignment corrections the plan lists.
- **SC-006**: Shown five interactions recorded before and after, a maintainer prefers each new version and finds none slower.

## Assumptions

- The problems above were read in the code on 2027-01-01, and the screens of FR-002 chosen without usage figures.
- Specs [014](../014-favourite-toast/spec.md) (confirmations) and [084](../084-delete-action-danger-styling/spec.md) (delete buttons) stand.
- No capability is added, so the API and the MCP server do not change.
- Out of scope: administration, documentation, emails, print, and other screens beyond what they inherit from the components.
