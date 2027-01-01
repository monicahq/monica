# Feature Specification: Editorial guidelines for What's new entries

**Feature Branch**: `2027-01-01-changelog-editorial-guidelines`

**Created**: 2027-01-01

**Status**: Draft

**Input**: User description: "Mets à jour la skill qui écrit les entrées dans le changelog par ce texte", followed by the
full text of the new skill, which is now [the changelog skill](../../.claude/skills/changelog/SKILL.md).

Replaces the wording rule of that skill ("now" in every title, "Until now, …" then "Now …" in every body). The skill
holds the guidelines themselves; this file only states what they must achieve.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Entries that do not all sound the same (Priority: P1)

Pam opens What's new and reads several entries in a row. Each says what changed in the way that suits the change, in the
voice of a small team talking to her.

**Why this priority**: It is the reason for the change. The former rule gave every entry the same title and opening.

**Independent Test**: Write entries for a fix, an improvement and a feature with the skill, then read them beside the 10
most recent ones.

**Acceptance Scenarios**:

1. **Given** the 10 most recent entries open with "Until now", **When** an author writes the next one, **Then** it opens
   another way and its title does not rely on "now".
2. **Given** a minor fix, **When** its entry is written, **Then** a clear title and one sentence are enough.
3. **Given** a change about death, privacy, security, billing or data loss, **When** its entry is written, **Then** the
   tone is sober and holds no joke.

---

### User Story 2 - Entries that stay accurate (Priority: P1)

Jim relies on an entry to know what a change does to his data and what it does not cover.

**Why this priority**: A livelier voice must not cost the reader a limitation or promise something untrue.

**Independent Test**: Compare every claim of an entry with the implemented behaviour.

**Acceptance Scenarios**:

1. **Given** a change with a limitation or a consequence for existing data, **When** its entry is written, **Then** the
   entry states it, even beyond the target length.
2. **Given** a draft with a claim the change does not support, **When** the author reviews it, **Then** the claim is
   removed.

---

### User Story 3 - The same personality in every language (Priority: P2)

Somebody reading Monica in French gets the meaning and the personality of the entry, not a word for word rendering.

**Why this priority**: Every entry ships in every configured locale.

**Independent Test**: Read a playful entry in two other locales and check that it sounds natural and says the same thing.

**Acceptance Scenarios**:

1. **Given** a title with a play on words, **When** it is translated, **Then** the translation keeps its meaning and tone.

### Edge Cases

- The most recent entries follow the former rule: they are read to avoid repeating them, and the guidelines win.
- An avoided expression is the most precise wording: it is allowed, as an exception and not as a habit.
- The title already says everything: the body is shorter than the target length.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The skill MUST hold the text supplied by the requester, word for word, and nothing of the former wording rule.
  The requester approved three additions: the guidelines win over entries published before 2027-01-02, and FR-008 and
  FR-009.
- **FR-002**: The author MUST read the 10 most recent entries before writing, and review the new entry beside them.
- **FR-003**: The skill MUST guide voice, titles, body, narrative variety, everyday examples, humor and length, and name
  the expressions to avoid.
- **FR-004**: The skill MUST present its examples and narrative approaches as possibilities, never as templates.
- **FR-005**: The skill MUST forbid inventing features, benefits, user feedback, performance gains or implementation
  details, and sacrificing accuracy for concision, personality or humor.
- **FR-006**: Translations MUST preserve the meaning and personality of the entry rather than its exact words.
- **FR-007**: The rules on when to write an entry, its identifier, fields, date and screenshots MUST NOT change.
- **FR-008**: The skill MUST ask for plain words that somebody who has never written code understands, and name the habits
  of generated text to avoid.
- **FR-009**: Translations MUST NOT add a joke or an image the English does not have.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Among the first 10 entries written with the skill, at most 2 open with the same expression.
- **SC-002**: Among the same 10 entries, at most 3 titles contain "now".
- **SC-003**: Every claim in those entries matches the behaviour of the change.
- **SC-004**: Every entry written with the skill passes the existing validation of entries.

## Assumptions

- The thresholds of SC-001 and SC-002 are proposed here: the supplied text asks for variety without a number.
- Variety and tone are judged by the author and the reviewer. No automated check is added.
- Out of scope: rewriting or translating again the entries already published, and the API changelog, which has its own
  skill.
