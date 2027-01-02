# Tasks: Editorial guidelines for What's new entries

**Input**: `specs/206-changelog-editorial-guidelines/` (spec.md, plan.md, research.md)

**Tests**: none to write, no application behavior changes. Trial entries are drafts kept out of the repository.

No setup phase: nothing to install.

## Phase 1: Foundational

- [X] T001 Replace the content of `.claude/skills/changelog/SKILL.md` with the supplied text
- [X] T002 Say in step 1 of `.claude/skills/changelog/SKILL.md` that the guidelines win over entries published before 2027-01-02

## Phase 2: User Story 1, entries that do not all sound the same (P1) MVP

**Goal**: the skill produces entries that differ in title, opening and length.

**Independent test**: read the drafts beside the 10 most recent entries in `changelog/`.

- [X] T003 [US1] Following `.claude/skills/changelog/SKILL.md`, draft new versions of `changelog/2026-12-25-01MAPCREX812YR65AN418H2MQR-export-note-as-pdf.md` (feature), `changelog/2026-12-29-01MAPR6R7K2QM079YZN39007SF-search-double-names.md` (fix) and `changelog/2026-12-24-01MAJF17M9695XJ8MN18BZ3HAS-sensitive-fields-need-permission.md` (sensitive subject)
- [X] T004 [US1] Check the drafts against the scenarios of User Story 1 in `specs/206-changelog-editorial-guidelines/spec.md`, and show them to the requester beside the originals

## Phase 3: User Story 2, entries that stay accurate (P1)

**Goal**: no draft loses a limitation or adds a claim. **Depends on**: T003.

**Independent test**: compare every claim with the original entry and the code.

- [X] T005 [US2] Check every claim and limitation of the three drafts against their original in `changelog/` and the code of the change

## Phase 4: User Story 3, the same personality in every language (P2)

**Goal**: a translation keeps the meaning and the tone. **Depends on**: T003.

**Independent test**: read one draft in two other locales.

- [X] T006 [US3] Translate the most playful draft into French and German per `.claude/skills/translations/SKILL.md`, without writing to `lang/`, and check its meaning and tone

## Phase 5: Polish

- [X] T007 Add the plain words, the habits of generated text and the limit on translations (FR-008, FR-009) to `.claude/skills/changelog/SKILL.md`
- [X] T008 Run the checks of `.claude/skills/definition-of-done/SKILL.md`

## Dependencies

T001, T002, T003 in order. T004, T005 and T006 can follow T003 in any order. T007 follows them, and T008 is last.

## Implementation strategy

Phase 1 delivers the request. Phases 2 to 4 only test it: if a draft fails, report the guideline at fault to the requester
before changing the supplied text.
