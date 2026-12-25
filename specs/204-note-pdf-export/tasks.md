# Tasks: Export a note as PDF

**Input**: `specs/204-note-pdf-export/` (spec.md, plan.md, research.md)

**Tests**: required by constitution principle III, as listed in plan.md.

No setup and no foundational phase: nothing to install, no route, no shared code.

## Phase 1: User Story 1, save a note as a PDF (P1) MVP

**Goal**: one button opens the browser's print window, and the paper holds the title and the formatted note only.

**Independent test**: print a note with every kind of formatting to PDF and compare it with the screen.

- [X] T001 [US1] In `tests/Feature/Controllers/App/Vaults/KnowledgeNoteControllerTest.php`, assert a note with text offers Export as PDF, and an empty note and an open editor do not; see the first fail
- [X] T002 [US1] Add the Export as PDF button, its `window.print()` call and the failure `<output>` to `resources/views/app/vaults/knowledge/note.blade.php`, and let the row of controls wrap (plan, The control)
- [X] T003 [US1] Add the `print:` utilities of plan.md (The paper) to `resources/views/app/vaults/knowledge/note.blade.php`
- [X] T004 [P] [US1] Hide the folder column on paper in `resources/views/app/vaults/knowledge/_folders.blade.php`
- [X] T005 [US1] Build the assets, then print to PDF from Chromium and read the text back: long note, wide table, long code line, long address, dark theme, source on display, A3 landscape
- [X] T006 [US1] Look at the screen at desktop and 375 px width, in light and dark; use the button from the keyboard; remove `window.print` and check the message

## Phase 2: User Story 2, a note in any language (P2)

**Goal**: the PDF reads as well as the screen in every shipped script. **Depends on**: T003.

**Independent test**: print one note holding every shipped script and an emoji.

- [X] T007 [US2] Print a note holding every shipped script, and one from the Arabic interface, and compare them with the screen; fix `resources/views/app/vaults/knowledge/note.blade.php` if they differ

## Phase 3: Polish

- [X] T008 [P] Describe the export in `docs/portal/en/11-knowledge/3-notes.md` with the `writer` skill
- [X] T009 [P] Write the entry in `changelog/` with the `changelog` skill
- [X] T010 Run `php artisan monica:localize` and translate the new strings of `lang/*.json` and the new passage of `docs/portal/*/11-knowledge/` through Sonnet subagents (depends on T002, T008, T009)
- [X] T011 Record the feature in `docs/FEATURES.md` with the `feature-documentator` skill
- [X] T012 Run the `definition-of-done` skill

## Dependencies

T001, T002, T003, then T005 to T007. T004 can run beside T002. T008 and T009 can run together, before T010. T012 is last.

## Implementation strategy

The MVP is phase 1. Phase 2 should need no code: it proves the choice made in research R1.
