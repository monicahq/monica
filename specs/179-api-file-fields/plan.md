# Implementation Plan: File and image fields across the API

**Branch**: `2026-12-07-api-file-fields` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

## Summary

Every API endpoint that writes field values accepts a file as multipart under `fields[<id>]`; an update
carries one as `POST` with `_method=PUT`. A file field left out keeps its file, one sent empty loses it,
one sent a file is replaced. Life events and entities read each file field with the file object contact
pages already give, and two download routes serve their bytes. Decisions are in [research.md](research.md),
the surface in [contracts/api.md](contracts/api.md). No schema change, so there is no `data-model.md`.

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13 | **Storage**: MySQL/SQLite, files on the configured disk

**Testing**: PHPUnit (`composer test:parallel`) | **Project Type**: web application with a JSON API and an MCP server

**Constraints**: no change to what the interface does; the MCP server carries no bytes

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass. The keep, replace and remove rule lives in `SetFieldValues`; controllers only pass the flag |
| II. Simplicity | Pass. One flag instead of a second removal mechanism; download controllers repeated, not abstracted (R7) |
| III. Tested | Pass. Action rule once in `SetFieldValuesTest`; each controller proves its HTTP |
| IV. Laravel conventions | Pass. Method override is Laravel's own; no new route for updates |
| V. Localized | Pass. No new copy: refusals are existing validation messages |
| VI. Nothing changes under anybody's feet | Pass. Read shape is additive (`file` beside `value`) |
| VIII. Nothing disappears silently | Pass. Removal and replacement detach through `DetachFile`, with its grace period |
| IX. Accessible | Not concerned: no screen changes |
| X. Everything through the API | The purpose of this change |
| XI. Short record | Pass. spec 120, plan, research, contract and quickstart under their caps |

Re-checked after design: no violation, nothing in Complexity Tracking.

## Project Structure

```text
app/Helpers/FieldValueRules.php                       withoutFiles() deleted (R1)
app/Actions/SetFieldValues.php                        removesAFileSentEmpty, required check (R3, R4)
app/Actions/UpdateLifeEvent.php, UpdateEntity.php     forward removesAFileSentEmpty
app/Http/Controllers/Api/ContactSectionController.php FieldValueRules::for, flag on
app/Http/Controllers/Api/LifeEventController.php      for(), sometimes on update files, fields from files too, flag on
app/Http/Controllers/Api/GroupLifeEventController.php for(), fields from files too
app/Http/Controllers/Api/EntityController.php         flag on in update
app/Http/Controllers/Api/LifeEventFileContentController.php  new (R7)
app/Http/Controllers/Api/EntityFileContentController.php     new (R7)
app/Http/Resources/LifeEventResource.php, EntityResource.php  `file` per field (R6)
routes/api.php                                        two download routes
resources/docs/api/{06-contacts,07-entity-types,22-life-events,29-group-activities}.php
resources/docs/api-changelog/2026-12-07.php           new entry
app/Mcp/Servers/MonicaServer.php, app/Mcp/Tools/*     wording checked, "cannot be written" stays true
tests/Unit/Actions/SetFieldValuesTest.php, UpdateLifeEventTest.php, UpdateEntityTest.php
tests/Feature/Controllers/Api/{ContactSection,LifeEvent,GroupLifeEvent,Entity}ControllerTest.php
tests/Feature/Controllers/Api/{LifeEvent,Entity}FileContentControllerTest.php  new
```

## Order of work

1. `SetFieldValues` flag and required check, with its unit tests (keep, remove, replace, inside a
   repetition, required refused when emptied, default unchanged for the interface).
2. Forward the flag through `UpdateLifeEvent` and `UpdateEntity`.
3. Contact section endpoint (US1): rules, flag, `_method=PUT` test, quota and flag refusals once.
4. Life event and group life event endpoints (US2), then entity update (US3).
5. Resources and download controllers with routes.
6. Delete `withoutFiles`, rewrite the tests that asserted a file is refused (`LifeEventControllerTest`
   `it_refuses_a_value_for_a_file_field` becomes the JSON-value refusal).
7. API reference, API changelog, MCP wording, then `definition-of-done`.

## Testing layers

| Layer | Proves |
| --- | --- |
| `SetFieldValuesTest` | the keep, remove, replace rule, in and out of a repetition; the default keeps the interface's behaviour |
| `UpdateLifeEventTest`, `UpdateEntityTest` | the flag reaches `SetFieldValues` (one test each) |
| API controller tests | multipart accepted, `POST` + `_method=PUT` answers as `PUT`, a JSON value refused with 422, one quota or flag refusal per controller, the `file` object in the answer |
| File content controller tests | bytes served; 404 for another record's file, hidden sensitive field, missing bytes, wrong vault |

`RouteProtectionTest` covers sign in for the two new routes. No MCP test: the walk over every tool and
`answerThroughApi()` already prove the relay.

## Changelog

One entry in `changelog/` with `area: API`, as earlier API changes have (`2026-12-03-…-contact-pages-api.md`),
and one in the API changelog.
