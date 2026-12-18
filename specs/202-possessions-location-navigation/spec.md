# Feature Specification: Moving through the possessions screens without reloading

**Feature Branch**: `2026-12-18-possessions-location-navigation` · **Created**: 2026-12-18 · **Status**: Draft

**Input**: "Quand on est dans la section des possessions, cliquer sur un lien dans la sidebar de possession dans les
locations fait des page reload en entier. Il faut changer ça." Then: "Ajoute aussi les onglets de la page d'une
possession au périmètre."

## Context

Two lists down the side of the possessions screens reload the whole page on every click: the **locations** of the All
possessions screen (All locations, Home, Garage, and the places inside them), and the **sections** of a possession's
page (Overview, Timeline, Transactions, Insurance, Valuations, Provenance, Maintenance, Loans, Locations). Each click
redraws the vault navigation, the header and the list itself, and feels slower than the contacts list or the
reminders, which already change only the part that moved.

**Scope**: those two lists only. The vault navigation, the links and forms inside a section and the timeline's own
filters are out. Documents, not built yet, stays unavailable.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Browsing locations in place (Priority: P1)

Dwight looks for the night vision goggles. He picks Garage, then Beet barn, then Office. Each time only what is kept
there changes, and the chosen location is marked as current.

**Independent Test**: with possessions in two locations, pick one then the other; the possessions change, the page does
not reload, the marking follows.

1. **Given** All locations, **When** Dwight picks Garage, **Then** the selection panel, the featured and the other
   possessions show Garage's, without a full page reload.
2. **Given** Garage picked, **When** he picks Office, **Then** Office is marked current and Garage no longer is, for
   sighted readers and screen readers alike.
3. **Given** the page scrolled down to a location near the end of the list, **When** he picks it, **Then** the page
   does not jump to the top.

### User Story 2 - Moving between the sections of a possession (Priority: P1)

Angela opens her cat figurine and goes from Overview to Transactions, Insurance, then Loans. Only the section changes;
the possession's header and photo stay still, and the picked section is marked current.

**Independent Test**: on a possession with transactions and a loan, pick Transactions then Loans; the section changes,
the page does not reload, the marking follows.

1. **Given** Overview, **When** Angela picks Transactions, **Then** its transactions show without a full page reload,
   and the header stays as it was.
2. **Given** Transactions picked, **When** she picks Insurance, **Then** Insurance is marked current, Transactions not.
3. **Given** a section picked, **Then** the browser tab carries that section's title ("Insurance of Cat figurine"), as
   a full page load does.
4. **Given** a section reached this way, **When** she adds, edits or deletes an entry there, **Then** it works as after
   a full page load, and the counts beside the sections are current.

### User Story 3 - Coming back and sharing (Priority: P2)

Angela picks two locations, or two sections, then presses back. She copies the address and Oscar opens it.

**Independent Test**: pick two, press back, then forward, then reload; each time the screen shows what the address names.

1. **Given** a pick, **Then** the address bar shows its address, the same one a full page load shows.
2. **Given** two picks, **When** she presses back, **Then** the first is shown; forward shows the second.
3. **Given** a pick, **When** she reloads or opens its address in a new tab, **Then** the same location or section shows.

### User Story 4 - Keyboard and screen reader use (Priority: P2)

Oscar picks a location or a section with Enter, with a screen reader running.

**Independent Test**: with the keyboard only, pick a location, then a section; focus is not lost and the change is
announced.

1. **Given** focus on an entry, **When** Oscar presses Enter, **Then** focus lands on the picked entry, never back at the
   start of the page.
2. **Given** a pick, **Then** a screen reader hears the picked location's or section's name and that it is current.

### Edge Cases

- Opened in a new tab (middle click, Ctrl or Cmd click), or with scripts off: a normal full page load.
- The location or the possession was deleted meanwhile, or the server errors: the same answer a full load gives.
- No connection: what was shown stays, marked as waiting; a reload tries again.
- Two picks in quick succession: the screen ends on the last one picked.
- A section left with a form half filled loses what was typed, as a full load does today; no warning is added.
- A location or section with nothing in it shows the same empty state a full load shows.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Picking a location MUST replace only the locations list and what is kept there, without a full reload.
- **FR-002**: Picking a section of a possession MUST replace only the list of sections and the section, without a full
  reload.
- **FR-003**: What a pick shows MUST be identical to a full page load of that address, the browser tab's title included.
- **FR-004**: The address bar MUST show the picked address, and back and forward MUST show the right location or section.
- **FR-005**: The picked entry MUST be marked current, visually and for assistive technologies.
- **FR-006**: After a pick, focus MUST be on the picked entry.
- **FR-007**: A new tab, or scripts off, MUST keep the full page load.
- **FR-008**: A not found or a server error MUST show what a full load shows; no connection MUST leave the screen as it
  was.
- **FR-009**: When picks overlap, the screen MUST end on the last one.
- **FR-010**: Everything a section does once shown (forms, menus, confirmations, photo viewer) MUST work as after a full
  page load.
- **FR-011**: The behaviour MUST hold in every language, right to left included.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Over 10 picks of each list, the vault navigation and the page header are never redrawn.
- **SC-002**: The new content appears in under half the time a full page load of the same address takes.
- **SC-003**: Back and forward across 5 picks show the right location or section every time.
- **SC-004**: A keyboard only reader picks 3 locations, then 3 sections, without tabbing back from the page's start.
- **SC-005**: In every section reached by a pick, adding, editing and deleting an entry works on the first try.

## Assumptions

- The way the contacts list and the reminders already change part of a screen is reused; no new technique.
- Every address stays as it is today.
- The All possessions title and breadcrumb do not change with the pick; on a possession's page the breadcrumb does not
  either, the tab's title does.
- A pick returns exactly what the full page would: no data, model or permission changes.
