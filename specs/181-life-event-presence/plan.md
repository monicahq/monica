# Implementation Plan: Make “I was there” decide whether the user took part

**Branch**: `2026-12-07-life-event-presence` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/181-life-event-presence/spec.md`

## Summary

After every save, the user’s own contact is a participant of a life event exactly when the event
records that the user was there. `CreateLifeEvent` and `UpdateLifeEvent` enforce it for every way in;
presence nobody stated follows the people given; a new `ContactPolicy::recordAbsence` ability refuses
“I was not there” on the user’s own life event and locks the switch on their page; both candidate
lists leave the user out, and the dashboard records an event on the user when nobody is chosen. A new
migration makes the stored default `false`, and a backfill aligns the life events recorded since spec
171. The timelines need no change. Decisions: [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel (latest), Blade, Alpine.js

**Primary Dependencies**: none new

**Storage**: MySQL; a changed column default and a backfill, no new column ([data-model.md](data-model.md))

**Testing**: PHPUnit: action, policy, job, view model and controller tests

**Target Platform**: web application, JSON API, MCP server

**Project Type**: Laravel web application

**Performance Goals**: one extra query per save (the user’s own contact); no extra query on a timeline

**Constraints**: one new sentence translated in every configured locale by Sonnet subagents

**Scale/Scope**: 2 actions, 1 policy, 1 job, 2 migrations, 6 controllers, 2 importers, 1 export, 1 view model, 1 panel, docs

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass: the rule is in the two actions (R1); callers pass presence or nothing |
| II. Simplicity | Pass: one nullable argument replaces a per-caller default (R2) |
| III. Tested | Pass: each rule in the layer that owns it, see Tests below |
| IV. Laravel conventions | Pass: policy ability, `->change()` migration, query builder backfill |
| V. Localized | Pass: one new sentence through `monica:localize` |
| VI. Nothing changes under anybody’s feet | Pass with a note: events recorded before spec 171 are untouched (R8). Those recorded since are aligned, so the Last in touch of somebody on a group event or an import since 2026-11-29 that did not tick the user can move back. That is the rule the person asked for, recorded in the spec |
| VII. Stable core | Pass: no new mechanism |
| VIII. Nothing disappears silently | Pass: the user leaves an event only when they turn the switch off |
| IX. Accessible | Pass: the locked switch follows the refused control rule (`aria-disabled`, `aria-describedby`) |
| X. Through the API | Pass: same actions; API reference, API changelog and MCP descriptions updated ([contract](contracts/life-event-presence.md)) |
| XI. Short record | Pass |

Re-check after design: unchanged.

## Project Structure

### Documentation (this feature)

```text
specs/181-life-event-presence/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/life-event-presence.md
└── checklists/requirements.md
```

### Source Code

```text
app/Actions/CreateLifeEvent.php            # ?bool $userWasThere; derive, authorize, append or drop is_me
app/Actions/UpdateLifeEvent.php            # authorize on position 0; append or drop is_me before syncParticipants()
app/Policies/ContactPolicy.php             # recordAbsence
app/Jobs/RecountLifeEventsOfContacts.php   # new, uses RecountsLifeEvents
database/migrations/2026_12_07_000000_change_user_was_there_default_on_life_events_table.php
database/migrations/2026_12_07_000001_backfill_life_event_presence.php
app/Http/Controllers/App/Vaults/ContactLifeEventController.php     # catch AuthorizationException
app/Http/Controllers/App/Vaults/VaultLifeEventController.php       # contact_id optional when on; catch
app/Http/Controllers/App/Vaults/ContactLifeEventCandidateController.php  # leave out is_me
app/Http/Controllers/App/Vaults/VaultLifeEventCandidateController.php    # leave out is_me
app/Http/Controllers/App/Vaults/GroupLifeEventController.php       # pass no presence
app/Http/Controllers/Api/GroupLifeEventController.php              # pass no presence
app/Http/Controllers/Api/LifeEventController.php                   # null when omitted; 422 on refusal
app/Mcp/Tools/CreateLifeEvent.php, UpdateLifeEvent.php              # descriptions
app/Actions/WriteAccountExport.php         # write user_was_there
app/Actions/WritesMonicaItems.php          # read it, null when absent
app/ViewModels/Vaults/LifeEventFormBlock.php   # switch locked on the user's own contact, with its reason
resources/views/app/vaults/contacts/_life-event-panel.blade.php  # locked switch
resources/js/life-event-panel.js           # submit enabled by a subject or by the switch
resources/docs/api/22-life-events.php, 29-group-activities.php, resources/docs/api-changelog/2026-12-07.php
docs/portal/en/4-relationships-and-life-events/4-record-a-life-event.md
lang/*.json                                # one sentence
changelog/                                 # one What’s new entry
```

**Structure Decision**: existing Laravel layout; one new job, two new migrations.

### Tests

| Layer | Proves |
| --- | --- |
| `CreateLifeEventTest` | on adds `is_me` last; off drops it when sent; null derives from people, subject included; off on `is_me` refused; counts follow |
| `UpdateLifeEventTest` | on adds, off removes and recounts; off on an event about `is_me` refused |
| `ContactPolicyTest` | `recordAbsence` permitted, refused on `is_me`, refused with nobody signed in |
| `RecountLifeEventsOfContactsTest` | counters written from the records |
| `ContactTimelineBlockTest`, `DashboardTimelineBlockTest` | rows 1 to 6 of the spec table |
| `LifeEventFormBlockTest` | the switch is locked with its reason on `is_me`, free elsewhere |
| Controller tests | refusal reaches the form and the API as an error on `user_was_there`; both candidate lists leave out `is_me`; dashboard saves on `is_me` with nobody chosen |
| `WriteAccountExportTest`, `WriteAccountImportItemTest` | presence written and read back; absent derives |
| `tests/Unit/Migrations/BackfillLifeEventPresenceTest` | before the limit untouched; switch sources move the participants; other sources move the switch; position 0 `is_me` forced on; recount dispatched delayed on `low` |

## Complexity Tracking

No violation to justify.
