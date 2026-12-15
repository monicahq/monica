# Implementation Plan: Name the user last on a timeline when they were there

**Branch**: `2026-12-07-timeline-presence` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/180-timeline-presence-line/spec.md`

## Summary

The contact timeline and the vault dashboard timeline end their “With …” line with the user when the
life event records that the user was there. The flag already exists (spec 171); this is a read-only
change in two view models and two templates, plus two translated phrases. Decisions: [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel (latest), Blade, Alpine.js

**Primary Dependencies**: none new

**Storage**: none new; reads `life_events.user_was_there`

**Testing**: PHPUnit, view model unit tests and one feature test per screen

**Target Platform**: web application

**Project Type**: Laravel web application

**Performance Goals**: no extra query on either timeline

**Constraints**: phrases translated in every configured locale through `monica:localize`

**Scale/Scope**: 2 view models, 2 Blade templates, 2 strings

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass: view models only read; no action changes |
| II. Simplicity | Pass: one boolean per entry, no helper |
| III. Tested | Pass: both view model tests and one screen test each |
| IV. Laravel conventions | Pass |
| V. Localized | Pass: whole phrases per R2, translated by subagents per the translations skill |
| VI. Nothing changes under anybody’s feet | Pass: shows stored data, writes nothing |
| VII. Stable core | Pass: no new data mechanism |
| VIII. Nothing disappears silently | Not concerned |
| IX. Accessible | Pass: plain text in an existing paragraph; “you” is not a link |
| X. Through the API | Pass: the API already returns `user_was_there`; nothing new to expose |
| XI. Short record | Pass: data model and contracts omitted, nothing stored and no interface added |

Re-check after design: unchanged.

## Project Structure

### Documentation (this feature)

```text
specs/180-timeline-presence-line/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
└── checklists/requirements.md
```

### Source Code

```text
app/ViewModels/Vaults/ContactTimelineBlock.php      # entry(): userWasThere, is_me left out of `with` when it is set
app/ViewModels/Vaults/DashboardTimelineBlock.php    # select user_was_there; entry(): same
resources/views/app/vaults/contacts/_timeline.blade.php  # pick With :names / With :names and you / With you
resources/views/app/vaults/_timeline.blade.php           # same
lang/*.json                                          # two phrases, via monica:localize
tests/Unit/ViewModels/Vaults/ContactTimelineBlockTest.php
tests/Unit/ViewModels/Vaults/DashboardTimelineBlockTest.php
tests/Feature/Controllers/App/Vaults/ContactLifeEventControllerTest.php  # the line reads on the contact page
tests/Feature/Controllers/App/Vaults/VaultControllerTest.php             # the line reads on the dashboard
changelog/                                           # one What’s new entry (changelog skill)
```

**Structure Decision**: existing Laravel layout; no new file outside `lang/` and `changelog/`.

### Rules per file

- `ContactTimelineBlock`: `userWasThere` is `user_was_there` and the page contact is not `is_me`.
  When it is true, an `is_me` participant is left out of `with`.
- `DashboardTimelineBlock`: `userWasThere` is `user_was_there`; an `is_me` participant is left out of
  `with` when it is true.
- Templates: show the paragraph when `with` is not empty or `userWasThere` is true. The phrase is
  `With you` when `with` is empty, `With :names and you` when both, `With :names` otherwise.
- The group history, the details screen, the Markdown export and the delete sentence are not touched.

## Complexity Tracking

No violation to justify.
