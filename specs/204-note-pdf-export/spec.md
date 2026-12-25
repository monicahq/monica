# Feature Specification: Export a note as PDF

**Feature Branch**: `204-note-pdf-export`

**Created**: 2026-12-25

**Status**: Draft

**Input**: User description: "Ajoute la possibilité d'exporter une note en pdf sur une note dans la section knowledge. Check si on a besoin d'une nouvelle librairie pour ça."

Precedent: `158-note-markdown-actions`, which copies, shows and downloads a note as Markdown.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Save a note as a PDF (Priority: P1)

Somebody reading a Knowledge note wants to hand it to a person who does not use Monica, or keep it
outside the product. They choose Export as PDF, their browser opens its own save or print window, and
they keep a PDF that holds the note and nothing else of the screen.

**Why this priority**: it is the request.

**Independent Test**: open a note with headings, a list, tasks, a quote, a table and code, export it, and
compare the PDF with the note on screen.

**Acceptance Scenarios**:

1. **Given** a note with text, **When** the reader chooses Export as PDF and confirms in the browser, **Then** the PDF holds the title followed by the formatted text, and no navigation, folder list, button, folder name or edit date.
2. **Given** a note with ticked and unticked tasks, **When** it is exported, **Then** each task shows whether it is done.
3. **Given** the dark theme, **When** a note is exported, **Then** the PDF has dark text on a white page.
4. **Given** a note titled "Weekend", **When** the browser proposes a file name, **Then** that name is built from "Weekend".
5. **Given** the reader cancels the browser window, **When** they return to the note, **Then** the screen is as they left it.

---

### User Story 2 - Export a note written in any language (Priority: P2)

Somebody who writes in Arabic, Hindi, Tamil, Thai or Japanese gets a PDF as readable as the screen.

**Why this priority**: the product ships in these languages, and a PDF full of empty boxes is a broken
export for those readers.

**Independent Test**: export one note holding a sentence in every script the product ships in, and an
emoji, and compare it with the screen.

**Acceptance Scenarios**:

1. **Given** a note mixing Arabic and English, **When** it is exported, **Then** the letters join and each language reads in its own direction, as on screen.
2. **Given** a note in any script the reader's device displays, **When** it is exported, **Then** no character is replaced by an empty box.

### Edge Cases

- An empty note, or a note open in its editor: the action is absent, as the Markdown menu is.
- The Markdown source is on display (View as MD): the PDF still holds the formatted note.
- A long note: it runs over as many pages as it needs, and no heading is left alone at the foot of a page.
- A code line or a table wider than the page: it wraps, and nothing is cut off.
- An image written in the note: it stays a link to its address, as on screen, and nothing is fetched.
- The reader uses the browser's own print command: they get the same document.
- The browser cannot print: the reader is told, and pointed at the Markdown download.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The reading view of a Knowledge note MUST offer Export as PDF, reachable in at most two clicks.
- **FR-002**: The action MUST open the browser's own window for printing or saving as PDF.
- **FR-003**: The document MUST hold the note's title and its whole formatted text, and nothing else of the screen.
- **FR-004**: The document MUST keep the formatting shown on screen: headings, lists, tasks with their state, quotes, tables, code, bold text and links.
- **FR-005**: The document MUST be dark on white whatever the theme, and MUST NOT cut off any content.
- **FR-006**: The document MUST show the formatted note even while its Markdown source is on display.
- **FR-007**: Text MUST keep the script, the joining and the direction it has on screen.
- **FR-008**: The action MUST be absent when the note is empty or being edited.
- **FR-009**: The reader MUST be told, in words announced to a screen reader, when the browser cannot print.
- **FR-010**: The action MUST be usable with the keyboard alone and announced by a screen reader.
- **FR-011**: Every new wording MUST be translatable and translated into every shipped locale.
- **FR-012**: The help centre page about notes MUST describe the export.
- **FR-013**: The export MUST NOT change the note, store a file, or send its text to an outside service.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A reader goes from the note to the browser's save window in at most two clicks and under 2 seconds.
- **SC-002**: For a test note holding every supported kind of formatting, everything readable on screen is readable in the PDF.
- **SC-003**: For a test note holding every script the product ships in, no character is missing, reversed or replaced.
- **SC-004**: A note of 20 pages exports whole, with no line cut off.

## Assumptions

- No new library is needed: the reader's browser makes the PDF. The comparison is in [research.md](research.md).
- The reader confirms in the browser's window, which decides the page size and adds its own header or footer if they left that on. A file that downloads in one click is out of scope, since it would need a library.
- The API and the MCP server do not change. They return the note's title and Markdown, and a PDF made by the browser has no equivalent there. This is an exception to constitution principle X, to state in the pull request.
- The action stands apart from the Markdown menu, whose name would not announce it.
- Knowledge lists, notes on contacts and groups, and exporting several notes at once are out of scope.
- No journal entry is written, as for the Markdown download.
