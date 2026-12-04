# Implementation Plan: Reminders on the dates of an entity

**Branch**: `2026-12-03-entity-date-reminders` | **Date**: 2026-12-03 | **Spec**: [spec.md](spec.md)

## Summary

Give every entity record the date reminder a contact already has, on the form, on the page, in the
vault's reminders, through the API and through MCP. The storage and scheduling already accept an
entity; the work is the screens, the input paths and the readers that assume a contact or a group.
The decisions are in [research.md](research.md), the API changes in [contracts/api.md](contracts/api.md).

## Technical Context

| | |
| --- | --- |
| Language | PHP 8.5, Laravel, Blade, Alpine.js |
| Storage | No migration. `reminders.remindable_type` already holds entities |
| Testing | PHPUnit, layers as in `.claude/rules/testing.md` |
| Scope | 1 model, 2 actions, 3 view models, 3 controllers, 1 resource, 2 MCP tools, 2 views, docs |

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass. `CreateEntity` and `UpdateEntity` pass reminders to `SetFieldValues`; controllers only shape input |
| II. Simplicity | Pass. One renamed block serves both records (R1) |
| III. Tested | Pass. Tests listed below, one per layer |
| V. Localized, warns before destroying | Pass. Control and warning reused; new strings go through `monica:localize` |
| VI. Nothing changes under anybody's feet | Pass. An API update keeps reminders it was not told about (R3) |
| VIII. Nothing disappears silently | Pass. Clearing a date silences its reminder, as on a contact |
| IX. Accessible | Pass. `x-field-reminder` reused unchanged |
| X. Through the API | Pass. Entity create and update take `reminders`; vault list shows entity reminders |
| XI. Short record | Pass. All artifacts under their caps. No `data-model.md`: no schema change |

Re-checked after design: no change.

## Source changes

| File | Change |
| --- | --- |
| `app/Models/Entity.php` | Add `reminders()` morph many, as on `Contact` |
| `app/ViewModels/Vaults/ContactReminderBlock.php` | Rename to `FieldReminderBlock`, record typed `Contact|Entity` (R1) |
| `app/ViewModels/Vaults/ContactViewModel.php`, `app/Helpers/CountedPhraseWordings.php` | Follow the rename |
| `app/ViewModels/Vaults/EntityFormViewModel.php` | Each top level date field gains `reminder`, a block holding its rule or none; other fields get null |
| `app/ViewModels/Vaults/EntityViewModel.php` | Each field gains `reminderMark` |
| `resources/views/app/vaults/entities/form.blade.php` | Pass `$field['reminder']` |
| `resources/views/app/vaults/entities/show.blade.php` | Pass `$field['reminderMark']` to `x-field-value` |
| `app/Actions/CreateEntity.php`, `app/Actions/UpdateEntity.php` | Take `reminders` and `keptReminderFieldIds`, pass them on |
| `app/Http/Controllers/App/Vaults/EntityController.php` | Validate `reminders`, split `repeat` (R2) |
| `app/Http/Controllers/Api/EntityController.php` | Validate and pass `reminders` as `Api/ContactSectionController` does (R3) |
| `app/Http/Controllers/Api/VaultReminderController.php` | `about=entity` |
| `app/Http/Resources/ReminderResource.php` | `entity` attribute (R4) |
| `app/ViewModels/Vaults/ReminderRow.php` | Name and link an entity (R5) |
| `app/Mcp/Tools/CreateEntity.php`, `app/Mcp/Tools/UpdateEntity.php` | `reminders` in the schema, wording copied from `UpdateContactSection` |
| `resources/docs/api/07-entity-types.php`, `20-reminders.php`, `api-changelog/2026-12-03.php` (exists, append) | Document the input, the attribute and `about=entity` |
| Product docs on reminders, What's new | Say a reminder can be set on any record's date |

The entity form for a new record has no record yet. The block needs one only for its placeholder,
so `FieldReminderBlock` takes `Contact|Entity|null` and falls back to the field label alone.

## Tests

| Layer | File | Proves |
| --- | --- | --- |
| Action | `tests/Unit/Actions/UpdateEntityTest.php`, `CreateEntityTest.php` | A reminder is created, changed, removed; a kept date keeps its reminder |
| View model | `EntityFormViewModelTest`, `EntityViewModelTest`, `FieldReminderBlockTest` (renamed) | Reminder state per date; placeholder with and without a record |
| View model | `tests/Unit/ViewModels/Vaults/ReminderRowTest.php` | An entity row has its name and its link |
| Controller | Web and Api `EntityControllerTest` | Input accepted and refused; update without `reminders` keeps the reminder |
| Controller | `VaultReminderControllerTest` | `about=entity`, and the `entity` attribute |
| Action | `NotifyReminderOccurrenceTest` | The payload names an entity |

## Structure Decision

Existing Laravel layout. No new folder, no migration, no new route.
