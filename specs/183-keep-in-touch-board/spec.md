# Feature Specification: Keep in touch board

**Feature Branch**: `2026-12-07-keep-in-touch` | **Created**: 2026-12-09 | **Status**: Draft

**Input**: “Je veux au dessus de l'onglet People, un onglet Keep in touch, qui affiche ceci: https://claude.ai/code/artifact/8bece8cb-179a-4c8f-a5fd-4e58fa01f2ea. Match how it looks, using this codebase's own components and conventions. On doit pouvoir bouger un item, en fait un contact entre les différentes lanes.”

**Context**: spec 181 gave each contact a rhythm, a suggested moment from Last in touch and a snooze, chosen one person at a time on the contact page. Commit `3de301606` took Keep in touch out of the vault navigation. This brings it back as a board where every person sits in one lane and moves between lanes.

**Design**: copied in `design/`: `Main.dc.html` (desktop board), `States.dc.html` (four moments of a move), `Phone.dc.html`. The note in `canvas.json` lists six decisions; all are taken except decision 2: Don’t keep in touch is merged into Not decided yet (answer of 2026-12-09), so the board has eight lanes.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See everybody by rhythm (Priority: P1)

In the Family vault, **Keep in touch** sits in the People group above **People**. The board lists eight lanes with their counts: **Not decided yet**, **Every week**, **Every two weeks**, **Every month**, **Every three months**, **Every six months**, **Every year**, **Another rhythm**. Jim, in Every week, reads “Last in touch 7 days ago” and “Due today”; Andy reads “Snoozed until 14 December”; Erin, in Another rhythm, “Every 10 days”.

**Why this priority**: the board is the feature. **Independent Test**: place contacts in every state and read the board.

1. **Given** a vault that shows people, **Then** the entry is above People and marked current on the board; absent otherwise.
2. **Then** every eligible person of the vault (FR-003) is in exactly one lane, and each count is the number it holds.
3. **Given** a rhythm lane, **Then** a card shows avatar, name (opening the contact), Last in touch or “Never in touch”, and one badge (Overdue by, Due today, Next in, Snoozed until); most overdue first, snoozed last.
4. **Given** Not decided yet, **Then** cards have no badge, are ordered by name, and the lane reads “Nobody has chosen for them. Nothing is suggested.”
5. **Then** a contact of another vault is neither shown nor counted.

### User Story 2 - Move by dragging (Priority: P1)

Michael drags Pam from Every week to Every month. Over the lane it is outlined and reads “Keep in touch with Pam Beesly every month”. On drop, Pam moves, her badge shows the new next moment, and the line above the board reads “Pam Beesly: every month. Next in 19 days.” with **Undo**.

**Why this priority**: moving people between lanes is the request. **Independent Test**: drag a card from every lane into every other lane.

1. **Given** no rhythm, **When** dropped on a rhythm lane, **Then** they gain it as on their contact page.
2. **Given** a rhythm, **When** dropped on another rhythm lane, **Then** the rhythm changes and any snooze ends.
3. **Given** a rhythm, **When** dropped on Not decided yet, **Then** User Story 4 applies.
4. **Given** a card over Another rhythm, **Then** the lane refuses it with “A number of days is chosen on the person’s page. Drop them in another column, or open their page.”
5. **Given** a drop on its own lane or outside every lane, **Then** nothing changes.
6. **Given** any move, **Then** the line announces it to screen readers, and Undo restores the previous lane, rhythm, start and snooze.

### User Story 3 - Move without dragging (Priority: P1)

Each card has a Move button opening “Move to”: the seven lanes that accept a card, the current one checked, then “Another rhythm, on their page”. Picking a lane does what a drop does; Escape closes the menu and returns focus to its button.

**Why this priority**: dragging is never the only way (WCAG 2.2, 2.5.7). **Independent Test**: move a person to every lane with the keyboard alone.

### User Story 4 - Confirm before removing a rhythm (Priority: P1)

Moving Pam from Every week to Not decided yet asks “Stop keeping in touch with Pam Beesly?”, explains that Monica stops suggesting a moment while Last in touch and life events stay, and offers **Keep the rhythm** and **Stop keeping in touch**.

**Why this priority**: it throws away a chosen rhythm, which the contact page already confirms. **Independent Test**: by drag and by menu, cancel once, accept once.

1. **Given** Keep the rhythm, **Then** nothing changes. **Given** Stop keeping in touch, **Then** the rhythm goes and Undo is offered.

### User Story 5 - Filter and page (Priority: P2)

Not decided yet holds most of a vault; it shows its first people and **Show more**. **Filter people** narrows every lane by name and nickname, and the counts follow; a lane matching nobody stays, empty, and still accepts a card.

**Independent Test**: fill a vault beyond one page, page through it, filter.

### User Story 6 - Phone width (Priority: P2)

At phone width a row of chips with counts picks one lane at a time; each card has a **Move** button opening the same menu, with the confirmation and Undo of stories 3 and 4. Controls are at least 44 px high.

**Independent Test**: at 390 px, pick each chip and move a person.

### Edge Cases

- A person changed elsewhere since the board loaded: the move applies to their current state and the board shows the result.
- A number of days equal to a fixed rhythm: the lane follows how the rhythm is stored, as the contact page reads it.
- The user’s own contact, archived, partial and trashed contacts are in no lane.
- A vault with nobody eligible: every lane is empty and Not decided yet says so.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The vault navigation MUST list Keep in touch in the People group above People when the vault shows people.
- **FR-002**: The board MUST show the eight lanes in order with title, count and the design’s lines.
- **FR-003**: Every eligible contact MUST be in exactly one lane; eligibility is that of the existing Keep in touch lists.
- **FR-004**: Cards MUST show avatar, linked name, Last in touch and, in rhythm lanes, a status badge, in the order of User Story 1.
- **FR-005**: A card MUST move to any lane but Another rhythm by drag and by a Move menu, with the same outcome.
- **FR-006**: Entering a rhythm lane MUST set that rhythm as the contact page does; a move between rhythm lanes MUST also end the snooze.
- **FR-007**: Moving from a rhythm to Not decided yet MUST ask first, with the wording of User Story 4, then remove the rhythm.
- **FR-008**: Another rhythm MUST refuse a card and say why; the Move menu MUST link to the contact page instead.
- **FR-009**: Each move MUST be announced in a polite live region with Undo restoring the full previous state, for the last move on that page.
- **FR-010**: A filter MUST narrow every lane by name and nickname, and counts MUST follow it.
- **FR-011**: A lane longer than one page MUST show the first page and Show more.
- **FR-012**: At phone width one lane MUST show at a time, chosen from chips with counts.
- **FR-013**: A move on a contact of another account or vault MUST answer not found.
- **FR-014**: Each change MUST be written to the account log as the same change made elsewhere is.
- **FR-015**: Reading a lane MUST be possible through the API and MCP, documented; a move is the existing rhythm endpoints and tools.
- **FR-016**: The dashboard Keep in touch tab MUST link to the board with “See them by rhythm”.
- **FR-017**: The board MUST meet WCAG 2.2 AA, keyboard and screen reader included.

### Key Entities

- **Lane**: not stored; derived from a contact’s rhythm (spec 181), or its absence.

## Success Criteria *(mandatory)*

- **SC-001**: A person gets a rhythm from the board in one drag, or two activations of the Move menu.
- **SC-002**: Every move except removing a rhythm completes without a dialog, and each can be undone in one activation.
- **SC-003**: Every move is possible with the keyboard alone and at 390 px wide.
- **SC-004**: After a move, the contact page, dashboard tab, API and an assistant report the same rhythm.
- **SC-005**: A vault of 500 eligible people opens on the board about as fast as its People list.

## Assumptions

- The board belongs to one vault (design decision 1) and sits beside the dashboard tab, which stays.
- A move between rhythm lanes ends a snooze, as the design draws it; the contact page keeps its behaviour.
- Paging and the eligibility rule follow the existing Keep in touch lists.
