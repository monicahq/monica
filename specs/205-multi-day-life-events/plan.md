# Implementation Plan: Life events that last several days

**Branch**: `2026-12-29-multi-day-life-events` | **Date**: 2026-12-29 | **Spec**: [spec.md](./spec.md)

## Summary

The column `life_events.ended_on` gets its missing writers and readers. Both life event actions apply one rule to the end date, the forms, API and MCP pass it on, Last in touch reads it, and the timelines write the period. Decisions are in [research.md](./research.md), interfaces in [contracts/interfaces.md](./contracts/interfaces.md).

## Technical Context

**Language/Version**: PHP 8.4, Laravel (latest); Blade, Tailwind CSS, Alpine.js, Alpine Ajax

**Primary Dependencies**: existing only (`GroupPeriod`, `Duration`, `CountedPhraseWordings`, `user-date-input.js`)

**Storage**: SQLite, MySQL, MariaDB, PostgreSQL; no migration

**Testing**: PHPUnit; the forms are checked in a browser with [quickstart.md](./quickstart.md)

**Target Platform**: Linux server and current browsers

**Project Type**: web application

**Performance Goals**: no query added to any timeline or to the recount

**Constraints**: the tool list of an ordinary account is 19 bytes under its cap (R7)

**Scale/Scope**: 2 actions, 1 trait, 1 job, 7 controller methods, 3 tools, 4 readers, 2 forms

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I. Actions hold the business logic | Pass. The rule on dates is in the two actions; controllers check the format and relay the refusal. |
| II. Simplicity | Pass. One view helper with four callers, one component with two; the date rule is a few lines written in both actions. |
| III. Tested before merged | Pass. Tests are listed below. |
| IV. Laravel conventions | Pass. |
| V. Localized | Pass. New strings go through `monica:localize`, counts through `trans_choice()`, dates through the reader's format. |
| VI. Nothing changes under anybody's feet | Pass, with a note: Last in touch can move for people of an imported period, the only periods that exist today. That is FR-010. |
| VII. Stable core | Pass. The end date is already an attribute of the life event. |
| VIII. Nothing disappears silently | Pass. An end date goes only when somebody removes it. |
| IX. Accessible | Pass. The count is announced, focus follows Add and Remove, and "happening now" is text. |
| X. Everything goes through the API | Pass. API and MCP ship in the same change. |
| XI. The written record is short | Pass. No data model: the schema does not change. |

Re-checked after design: no change.

## Project Structure

### Documentation (this feature)

```text
specs/205-multi-day-life-events/
├── spec.md, plan.md, research.md, quickstart.md
├── contracts/interfaces.md
└── checklists/requirements.md
```

### Source Code (repository root)

```text
app/Exceptions/LifeEventPeriodIsInvalid.php                        # new (R1)
app/Actions/CreateLifeEvent.php, UpdateLifeEvent.php               # the rule (R1)
app/Actions/RecountsLifeEvents.php                                 # Last in touch (R2)
app/Jobs/RecordLastInTouchOfTheDay.php                             # periods under way (R3)
app/Http/Requests/SaveLifeEventRequest.php                         # ended_on
app/Http/Controllers/App/Vaults/{Vault,Contact,Group}LifeEventController.php
app/Http/Controllers/Api/{LifeEvent,GroupLifeEvent}Controller.php
app/Mcp/Tools/{CreateLifeEvent,UpdateLifeEvent,CreateGroupLifeEvent}.php  # schema (R7)
app/ViewModels/Vaults/LifeEventPeriod.php                          # new, wording (R4)
app/ViewModels/Vaults/Dashboard{TimelineBlock,TimelineEvent}.php, ContactTimelineBlock.php
app/ViewModels/Vaults/GroupHistoryBlock.php, ContactMarkdownViewModel.php
app/ViewModels/Vaults/LifeEventFormBlock.php, GroupOverviewViewModel.php  # projections
resources/views/components/life-event-end-date.blade.php           # new (R5)
resources/views/app/vaults/_timeline.blade.php, contacts/_life-event-panel.blade.php, groups/_composer.blade.php
resources/js/life-event-period.js                                  # new (R5)
resources/js/life-event-panel.js, group-composer.js
lang/*.json, resources/docs/api/{22,29}-*.php, resources/docs/api-changelog/, docs/portal/en/, docs/FEATURES.md, changelog/
spec/models/036-life-event-not-yet.md                              # end date rules, timelines
```

**Structure Decision**: existing folders only. Each test goes in the existing test file of its class.

## Tests

| Layer | Proves |
| --- | --- |
| Both actions | end before start refused, equal end cleared, absent end kept, new end refused below day precision, imported end kept |
| `RecountsLifeEvents`, job | the table of days of User Story 3 (day before, first, middle, last, day after), user not there, missed nights |
| Controllers (web, API) | the end date is passed on, its refusal lands on `ended_on`; the API update tells absent, null and new apart |
| View models | period within a month, across years, listed once, under way, over, beside a duration, imprecise |
| `McpToolListSizeTest` | unchanged, still passes |

## Order of work

1. The rule in both actions, then Last in touch and the job, tests first.
2. API and MCP, then the web controllers and request.
3. `LifeEventPeriod` and the four readers.
4. The end date in both forms, then days in the duration (R6), with browser checks.
5. Translations, API reference, help pages, model specification, changelog.
