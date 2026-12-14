# Implementation Plan: In-person interactions

**Branch**: `main` (specification only) | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

## Summary

Store the answer on each life event and derive Last seen through `RecountsLifeEvents`. Creation currently uses `CreateLifeEvent::countOn()` instead, so it needs explicit wiring. See [research](research.md), [data model](data-model.md) and [contract](contracts/api.md).

## Technical Context

| Area | Context |
| --- | --- |
| Stack | PHP 8.4 or newer, Laravel 13, Blade, Alpine.js, PHPUnit |
| Storage | Five new columns, no new table; SQLite, MySQL and PostgreSQL |
| Dependencies | None added. Smart Lists (story 4) lives on branch `2026-12-10-smart-lists`, the CLI in `monicahq/cli` |
| Scale | Read candidates in batches without a query per contact; eager load source UUIDs on lists |
| Verification | Action, view model, controller, job and migration tests; browser checks in [quickstart](quickstart.md) |

## Constitution Check

| Principle | Result |
| --- | --- |
| I, II | Pass. One action path; the range computation is a private part of the existing trait, not a new service. |
| III, IX | Pass at design. The quickstart lists the test, accessibility and RTL gates. |
| V | Pass. New copy goes through `monica:localize`; counted phrases use `trans_choice()`. |
| VI | Pass. The type default is copied, never followed; no backfill of history (R2). |
| VII, VIII | Pass. No new concept: the answer is a property of Life event and Life event type. Deleted events stop counting and return on restore. |
| X | US1 through US3 ship together, including group API and MCP parity. Verify existing action notifications without assuming custom webhook bodies use API resources. |
| XI | Pass. Spec, plan, research, data model, quickstart and one contract are within caps. |

Rechecked after design: no exceptions. A day passing is picked up by the nightly job, as for Last in touch (R4).

## Project Structure

```text
database/migrations/2026_12_14_000002_add_is_in_person_to_life_event_types_and_life_events.php
database/migrations/2026_12_14_000003_add_last_seen_to_contacts_table.php
app/Enums/LifeEventTypeEnum.php           # inPersonDefault(), beside updatesLastInTouch()
app/Models/{LifeEvent,LifeEventType,Contact}.php
app/Actions/RecountsLifeEvents.php        # computes the Last seen range with the counts it already writes
app/Actions/{CreateLifeEvent,UpdateLifeEvent,CreateLifeEventType,UpdateLifeEventType}.php
app/Actions/{WriteAccountExport,WritesMonicaItems,WritesMonicaFourItems,ReadMonicaFile,ImportLifeEventType}.php
app/Helpers/{StructureFile,StructureFileReader}.php
app/Jobs/RecordLastInTouchOfTheDay.php    # nightly: also picks up in-person events whose day has arrived
app/Http/{Requests/SaveLifeEventRequest,Resources/*,Controllers/Api/*,Controllers/App/**}
app/Mcp/Tools/{Create,Update,List}LifeEvent*.php, {Create,List}GroupLifeEvent*.php, GetContact.php, ListContacts.php
app/ViewModels/Vaults/{ContactViewModel,LifeEventFormBlock,GroupOverviewViewModel}.php
app/ViewModels/Settings/Account/LifeEventTypes/LifeEventTypeFormViewModel.php
resources/views/app/{settings/account/life-event-types/form,vaults/contacts/_life-event-panel,vaults/groups/_composer}.blade.php
resources/js/life-event-panel.js
resources/docs/{api,api-changelog}/ ; changelog/ ; docs/portal/en/ ; docs/FEATURES.md
```

## Design

1. **Columns** ([data model](data-model.md)). `life_event_types.is_in_person` and `life_events.is_in_person`, nullable. Contacts gain `last_seen_from`, `last_seen_to` and `last_seen_life_event_id`.
2. **Supplied defaults.** `LifeEventTypeEnum::inPersonDefault()` holds the FR-001 table, keyed like `updatesLastInTouch()`. A data migration fills existing supplied types by `key`; `CreateDefaultLifeEventTypes` fills new accounts. Custom types stay null.
3. **Recording.** Pass key presence separately from the nullable value to event and type actions using `array_key_exists` on validated input. Apply the [write matrix](contracts/api.md#write-matrix) after resolving participants, with a common refusal for explicit Yes without eligibility. Never trigger the Last in touch type recount solely for a mode change.
4. **Derivation.** Add a batched Last seen calculation to the recount trait, scoped by account, vault and contact participation. Use the [range table](data-model.md), including identical bounds for a trip’s latest elapsed day. Keep `countOn()` for existing counters and call only the new calculation after participant creation. On full recount include the three new values in the unchanged check, even for mode-only edits. Update already recounts the union of old and new contacts.
5. **Time.** Extend the existing 02:15 job per [R4](research.md#r4-how-fresh), including ongoing trips and missed runs. Keep Last in touch selection and writes independent for contacts selected only for Last seen.
6. **Screens.** Share the accessible three-choice control between the contact/dashboard panel and the separate group composer. `GroupOverviewViewModel` identifies Me among selectable members. Retain deliberate overrides and validation input, announce eligibility changes and warn before clearing. Keep historical suggestions opt-in. Add Interaction in type settings and link the contact fact through `vaults.lifeEvents.show`.
7. **Interfaces.** Apply the contract in both vault and group controllers, mirrored MCP tools and contact resources. Test scoped dates, links, totals, pagination and public share exclusion. Do not expose the source ID directly.
8. **Export and import.** Carry type defaults through `StructureFile` and its reader. Reuse a destination type only if the default matches or the old file omits it; otherwise import a separate copy without overwriting local preferences. Pass precision and end day into creation before counting. Never infer a mode in `WritesMonicaFourItems`, including synthetic events.
9. **Story 4.** Deferred to a change on top of the Smart Lists branch: it needs only the range columns and the comparison rule in R5. This plan ships no Smart List code.
10. **Docs.** API reference and dated API changelog entry, a changelog entry, `docs/FEATURES.md`, one help page, and a help bubble on the new control.

## Delivery order

Foundation → US1 → US2 and US3 → verification and documentation. Release all three P1 stories together. Coordinate CLI separately; deliver US4 after Smart Lists lands.
