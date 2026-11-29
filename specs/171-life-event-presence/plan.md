# Implementation Plan: Say whether you were there

**Branch**: `2026-11-29-life-event-presence` | **Date**: 2026-11-29 | **Spec**: [spec.md](spec.md)

## Summary

A life event records whether the user was there, and Last in touch counts it only then. The details
step of the life event panel is redrawn as design 3a around a new **I was there** switch, and the
dashboard starts by asking who the event happened to. Decisions: [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel major. **Frontend**: Blade, Tailwind, Alpine Ajax.

**Storage**: one new column, [data-model.md](data-model.md). **Interfaces**: [contracts/api.md](contracts/api.md), [contracts/form.md](contracts/form.md).

**Testing**: PHPUnit with `RefreshDatabase`. No new dependency.

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | The rule lives in `CreateLifeEvent`, `UpdateLifeEvent`, `RecountsLifeEvents` and the nightly job; controllers pass a boolean |
| II. Simplicity | One column, one condition added in three places, no new abstraction |
| III. Tested | Action, job, view model, controller and component tests below |
| IV. Laravel | Migration with `up()` only, inline validation as the controllers already do |
| V. Localized | New strings through `__()` and `monica:localize`; R7 covers gendered languages |
| VI. Nothing changes under anybody's feet | Existing events default to attended, so no Last in touch moves |
| VII. Stable core | Life event is a fixed concept; it gains a fixed attribute, not a personalisable one |
| VIII. Nothing disappears | Nothing is deleted |
| IX. Accessible | Switch with role, name and state, radiogroups named, labels kept for screen readers, reduced motion respected |
| X. API | API field, resource attribute and MCP schema in the same change |
| XI. Short record | Within caps |

No violation, no complexity tracking.

## Project Structure

```text
database/migrations/2026_11_29_*_add_user_was_there_to_life_events_table.php   # new
app/Models/LifeEvent.php, database/factories/LifeEventFactory.php
app/Actions/CreateLifeEvent.php, UpdateLifeEvent.php, RecountsLifeEvents.php
app/Jobs/RecordLastInTouchOfTheDay.php
app/Http/Requests/SaveLifeEventRequest.php
app/Http/Controllers/App/Vaults/ContactLifeEventController.php, VaultLifeEventController.php
app/Http/Controllers/Api/LifeEventController.php, app/Http/Resources/LifeEventResource.php
app/Mcp/Tools/CreateLifeEvent.php, UpdateLifeEvent.php
app/Enums/VaultColourEnum.php                                   # faintTint()
app/ViewModels/Vaults/LifeEventFormBlock.php, VaultDashboardViewModel.php
resources/views/app/vaults/contacts/_life-event-panel.blade.php, _life-event-fields.blade.php
resources/views/components/switch.blade.php, field-input.blade.php, input.blade.php,
  select.blade.php, textarea.blade.php, label.blade.php
resources/js/life-event-panel.js
lang/*.json                                                      # monica:localize
docs/portal/en/4-relationships-and-life-events/4-record-a-life-event.md (+ screenshot)
docs/portal/en/9-templates-and-customisation/8-life-event-types.md
API reference, changelog entry, docs/FEATURES.md                 # their skills
```

**Structure Decision**: existing folders only. Test files go where the tests of each class already are;
confirm each before editing.

## Order of work

1. Column, model, factory; the rule in the three readers (R2); `CreateLifeEvent` and `UpdateLifeEvent`
   parameters (R3). Tests first for the rule.
2. Web controllers and `SaveLifeEventRequest`; API controller, resource and MCP schemas (R9).
3. `x-switch`, `x-field-input` and the label prop (R6, R8), then the whole suite.
4. Dashboard subject (R4), then the details step as 3a (R5) with Duration and pills (R8).
5. Strings and translations, documentation, screenshot, API reference, changelog.
6. Side by side check with 3a (quickstart step 7), then `definition-of-done`.

## Tests

| Test | Proves |
| --- | --- |
| `CreateLifeEventTest` | Off: no `last_interaction_at`; on: set; on with a type that does not count: not set; default `true` |
| `UpdateLifeEventTest` | Turning off recounts back to the previous event or null; turning on recounts with it |
| `DestroyLifeEventTest` | A recount after a deletion skips an event with presence off |
| `RecordLastInTouchOfTheDayTest` | Today's event with presence off is not counted |
| `LifeEventFormBlockTest` | Dashboard projection starts on `pick` with no subject and carries `me`; a refused `contact_id` is kept; copy carries both sentences |
| `ContactLifeEventControllerTest` | Create and update store the switch, absent means false; a refused form keeps it |
| `Api\LifeEventControllerTest` | Absent on create is true, false is stored, absent on update keeps, non boolean is 422, read returns it |
| `SwitchTest`, `FieldInputTest` | `role="switch"` and its label; a hidden label keeps the control's accessible name |
| Life event panel view test | The form contract in [contracts/form.md](contracts/form.md) |

No MCP test file: the tools add a schema property and nothing else (`.claude/rules/mcp.md`).

## Done

`definition-of-done` before the commit: tests, `monica:localize --check`, PHPStan, Pint, changelog,
API reference, MCP documentation, product documentation.
