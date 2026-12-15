# Feature Specification: SPDX copyright notices

**Created**: 2026-12-04

**Status**: Draft

**Input**: User description: "Generate a SPDX file copyright, and add a notice to every files of the project. Update the require skills to automate that for every new files created."

## User Scenarios & Testing *(mandatory)*

### User Story 1: Every file states who owns it and under which licence (Priority: P1)

Somebody who copies one file out of Monica, or a tool that audits licences, reads its copyright holder
and its licence from the file itself, or from one declaration at the root for a file that cannot hold
a comment, without opening `LICENSE.md` and guessing that it applies.

**Why this priority**: it is the request. Without it nothing else in this feature has a subject.

**Independent Test**: run a licence compliance check over the repository and see it report every
tracked file as covered, with Monica's own files under the Monica holder and AGPL-3.0-or-later.

**Acceptance Scenarios**:

1. **Given** a PHP class, a Blade template, a script or a Markdown page written for Monica, **When** it is opened, **Then** it carries the copyright line and the licence identifier in a comment.
2. **Given** a file that cannot hold a comment (JSON, a lock file, an image, a vCard), **When** the check reads it, **Then** it finds its holder and licence in the central declaration.
3. **Given** a file Monica did not write (a Spec Kit extension, a view a package published), **When** the check reads it, **Then** it reports that file's own holder and licence, not Monica's.

---

### User Story 2: A new file gets its notice without anybody remembering (Priority: P2)

An agent or a person creating a file through a project skill writes the notice in the same step,
because the skill and the rules say to.

**Why this priority**: without it the coverage of story 1 decays from the next pull request on.

**Independent Test**: ask an agent to create an action, a migration and a component through their
skills and see each new file carry the notice.

**Acceptance Scenarios**:

1. **Given** any project skill that tells its reader to create a file, **When** it is followed, **Then** the file it produces carries the notice.
2. **Given** the project rules on comments and on the first line of a Blade template, **When** they are read next to the notice, **Then** they no longer contradict it.

---

### User Story 3: A file without a notice is caught before it is merged (Priority: P3)

A file added by hand, by a generator or by a skill nobody updated is reported by the
definition of done and by continuous integration, which names the file.

**Why this priority**: skills only reach files an agent creates; the check is what makes "every new
file" true.

**Independent Test**: add a file with no notice and see the check fail, naming it.

**Acceptance Scenarios**:

1. **Given** a tracked file with no licensing information, **When** the check runs, **Then** it fails and names the file.
2. **Given** every file covered, **When** the check runs, **Then** it passes.

---

### Edge Cases

- A file that must start with a fixed line (`<?php`, a shebang, a `declare` statement) keeps it first, with the notice after it.
- A Blade template keeps its one line description, and the rule saying where it sits is amended to state where the notice goes relative to it.
- A migration already in `main` gets the notice like any other file, and the rule that shipped migrations are never edited gains that one exception.
- A Markdown file under `specs/` is covered centrally; every other Markdown file carries the notice, after its front matter where it has one.
- A file a tool regenerates (a lock file, the Laravel Boost block of `CLAUDE.md`, a published vendor view) is covered centrally, since an inline notice would be lost on the next regeneration.
- A file with a licence of its own (the MIT Spec Kit extensions under `.specify/extensions`) is never relabelled.
- An empty placeholder (`.gitkeep`) and the `.gitignore` files are covered centrally.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Every tracked file MUST carry licensing information in the SPDX form, inline where its format allows a comment and in one central declaration otherwise.
- **FR-002**: Monica's own files MUST declare the holder `2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>` and the licence `AGPL-3.0-or-later`.
- **FR-003**: The repository MUST hold the full text of every licence it declares, in the location the SPDX conventions expect.
- **FR-004**: Files Monica did not author MUST keep their own holder and licence, read from their source and not assumed.
- **FR-005**: The notice MUST NOT change what any file does: no test, view, script or generated output changes behaviour.
- **FR-006**: A file created by following a project skill MUST end up with the notice: written by a tool where one does it, and otherwise by an instruction in the skill that shows the notice for that file type.
- **FR-007**: `code-style.md` MUST list the licence notice as an allowed comment, including in tests, and the Blade first line rule MUST state its place relative to the notice.
- **FR-008**: The definition of done and continuous integration MUST run a check that fails on any tracked file without licensing information, naming the file.
- **FR-009**: The application generators the project uses (the `make:` commands) MUST produce files that carry the notice, or the check MUST catch them before merge.

### Key Entities

- **Notice**: two lines, the copyright holder and the licence identifier, in the comment syntax of the file.
- **Central declaration**: one file at the root mapping paths to holder and licence for files that cannot carry a notice or must not be edited.

## Success Criteria *(mandatory)*

- **SC-001**: A licence compliance check over the repository reports 100% of tracked files covered.
- **SC-002**: The full test suite, static analysis and the code style check pass unchanged after the notices are added.
- **SC-003**: A file created through any updated skill passes the check without manual correction.
- **SC-004**: A pull request adding a file with no notice fails continuous integration with the file named.
- **SC-005**: No file under a third party licence declares Monica as its holder.

## Assumptions

- The holder line is used verbatim as the user gave it, including the year range 2016-2026, which is fixed and not advanced each year.
- "Skills" means the project skills in `.claude/skills` and the rules in `CLAUDE.md` and `.claude/rules`, since both tell an agent how to create a file.
- The REUSE specification is the reference for where notices and licence texts go.
- Skills published by a third party (the Laravel Boost skills) are updated only where the project already maintains its own copy.
- Copying the project's history of contributors into per file holders is out of scope.
