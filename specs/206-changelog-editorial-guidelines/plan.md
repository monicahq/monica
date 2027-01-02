# Implementation Plan: Editorial guidelines for What's new entries

**Branch**: `2027-01-01-changelog-editorial-guidelines` | **Date**: 2027-01-01 | **Spec**: [spec.md](./spec.md)

## Summary

Replace the content of the changelog skill with the supplied text, then write trial entries with it to see whether the
guidelines produce the variety and accuracy the spec asks for. Decisions are in [research.md](research.md).

## Technical Context

**Language/Version**: Markdown, read by the agents that write entries

**Primary Dependencies**: none new

**Storage**: N/A

**Testing**: trial entries read by a person; `ChangelogEntriesTest` still validates the format of every entry

**Project Type**: development guidance, no application code

**Constraints**: the supplied text is kept word for word, apart from the approved additions (FR-001)

**Scale/Scope**: one file

## Constitution Check

| Principle | Result |
| --- | --- |
| II. Simplicity | Pass: one file replaced, no script or check added |
| III. Tested | Pass: no application behavior changes, and the existing test of entries is untouched |
| V. Localized | Pass: entries still go through `monica:localize`; the guidance on translating them is refined |
| XI. Short record | Pass: no data model, contract or quickstart, since nothing in them would be new |
| Others | Not touched |

Re-checked after design: no change.

## Project Structure

```text
.claude/skills/changelog/SKILL.md   # the supplied text
```

**Structure Decision**: one existing file. `docs/FEATURES.md` lists product features, so it has no line for this change.
The `take-screenshot` and `definition-of-done` skills point at the changelog skill and its "Screenshots" section, which
both remain, so they do not change.
