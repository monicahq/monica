# Implementation Plan: Export a note as PDF

**Branch**: `204-note-pdf-export` | **Date**: 2026-12-25 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/204-note-pdf-export/spec.md`

## Summary

The reading view of a Knowledge note gains an Export as PDF button that opens the browser's print window,
and print rules that leave only the title and the formatted text on paper. The work is one Blade screen,
its folder column and their translations. Decisions are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4 or later, current major version of Laravel

**Primary Dependencies**: Blade, Alpine.js, Tailwind CSS; no new dependency

**Storage**: N/A, nothing stored or migrated

**Testing**: PHPUnit for the control, a real browser for the paper

**Target Platform**: web application, desktop, tablet and phone browsers

**Project Type**: web application (Laravel monolith)

**Performance Goals**: no request to the server when exporting

**Constraints**: WCAG 2.2 AA; right to left layout; no change to how other screens print

**Scale/Scope**: one screen and one partial, no route, no controller, no JavaScript module

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the business logic | Pass. No business rule, nothing written |
| II. Simplicity | Pass. `window.print()` called in place, `print:` utilities already used by the shell |
| III. Tested before merged | Pass. Tests below |
| IV. Laravel conventions | Pass. No route or class added |
| V. Localized and safe | Pass. Two new wordings, in every locale |
| VI, VII, VIII | Pass. Additive, no concept added, nothing removed |
| IX. Accessible | Pass. A real button with a visible label; the failure is announced |
| X. Everything through the API | **Exception**, justified below |
| XI. Short record | Pass. No data model, contract or quickstart: nothing stored, no interface, checks listed below |

Same result after the design.

## Project Structure

```text
resources/views/app/vaults/knowledge/note.blade.php       # button, failure message, print rules
resources/views/app/vaults/knowledge/_folders.blade.php   # hidden on paper
lang/*.json                                               # two wordings, every locale
tests/Feature/Controllers/App/Vaults/KnowledgeNoteControllerTest.php   # the control
docs/portal/*/11-knowledge/3-notes.md                     # the export, per the writer skill
changelog/                                                # one entry, per the changelog skill
```

**Structure Decision**: existing Laravel layout. The print rules stay beside the markup they act on, as `resources/css/print.css` asks.

### The control

- A secondary small button, Export as PDF, between the Markdown menu and Edit, inside the existing `@unless ($viewModel->isEmpty())`. The editor is another branch of the template, so it never shows there.
- It calls `window.print()` when the browser has it. Otherwise it shows the failure message, in an `<output>` like the copy one.
- The row of controls gets `flex-wrap`: with a fourth control it is 404 px wide and overflows a 375 px screen.

### The paper

| Element | On paper |
| --- | --- |
| Folder column, controls, folder name, edit date, messages, rename field, Markdown source | Hidden |
| Formatted note | Always shown, even when Alpine hides it for the source view (`print:block!`) |
| Grid of the screen | A block, so a wide sheet does not reserve the folder column |
| Section and text widths | Full width of the page |
| Code blocks | Wrapped, nothing scrolls |
| Long words, addresses, table cells | Broken when wider than their line |

### New wordings

"Export as PDF" and "This browser cannot print. Download the note as MD instead."

### Tests and checks

- `KnowledgeNoteControllerTest`: a note with text offers Export as PDF; an empty note and an open editor do not.
- In Chromium, print to PDF and read the text back: a long note with a wide table, a long code line and a long address, in the dark theme with the source on display; a note in every shipped script; an A3 landscape sheet; an Arabic interface.
- On screen: keyboard, 375 px width, and the failure message with `window.print` removed.
- By hand in Firefox and Safari before release: only Chromium is available to the automated check.

## Complexity Tracking

| Violation | Why needed | Simpler alternative rejected because |
| --- | --- | --- |
| Principle X: no API or MCP endpoint | The reader's browser makes the PDF, so the server has none to return. Both surfaces already return the title and the Markdown | A server side PDF needs a library that breaks several shipped scripts, one whose licence conflicts with ours, or a browser on every instance ([R1](research.md)) |
