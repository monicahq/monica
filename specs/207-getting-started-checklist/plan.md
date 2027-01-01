# Implementation Plan: Getting started checklist

**Branch**: `2027-01-01-getting-started-checklist` | **Date**: 2027-01-01 | **Spec**: [spec.md](./spec.md)

## Summary

Each of the actions behind the eight steps records the step once its transaction commits. The signed-in layouts draw one panel from that record, and every open step leads to one controller that finds the right screen on click. Decisions are in [research.md](research.md), storage in [data-model.md](data-model.md), the API in [contracts/api.md](contracts/api.md) and the checks by hand in [quickstart.md](quickstart.md).

The look waits for the requester's design. It is confined to one component and its two partials, so the rest can be built first.

## Technical Context

**Language/Version**: PHP 8.4, Laravel 13

**Primary Dependencies**: Blade, Alpine.js, Alpine Ajax, Tailwind CSS, Sanctum. Nothing new.

**Storage**: one table, `getting_started_completions`, and two columns on `users`

**Testing**: PHPUnit

**Project Type**: web application and JSON API

**Performance Goals**: one query per screen while the guide is shown, none while it is hidden

**Constraints**: WCAG 2.2 AA, right to left, every string in every shipped locale, SQLite, MySQL and PostgreSQL

**Scale/Scope**: eight steps recorded by eleven actions, two layouts, one chooser screen, one preference, one endpoint

## Constitution Check

| Principle | Result |
| --- | --- |
| I. Actions | Pass: four new actions; controllers and view models write nothing |
| II. Simplicity | Pass: an explicit call in each action, no event, listener or observer |
| III. Tested | Pass: table below |
| V. Localized | Pass: every phrase through `__()` or `trans_choice()` |
| VI. Nothing changes underfoot | Pass: column defaults keep existing people as they are; `CreateUser` sets the new values |
| VIII. Nothing disappears | Pass: closing says where the guide can be shown again |
| IX. Accessible | Pass: research R8; checked again once the design is applied |
| X. API | Pass: read on `GET me`, changed on `PUT me/getting-started`. No new MCP tool: research R9 |
| XII. Portable | Pass: a preference and its progress, not personal content (spec, Assumptions) |

Re-checked after design: no change.

## Project Structure

```text
database/migrations/2027_01_01_000001_create_getting_started_completions_table.php
database/migrations/2027_01_01_000002_add_getting_started_guide_to_users_table.php
app/Enums/{GettingStartedStepEnum,GettingStartedSectionEnum}.php   # identities and labels
app/Enums/UserActionEnum.php                            # GettingStartedGuideVisibilityUpdate
app/Models/GettingStartedCompletion.php, User.php       # relation, casts, defaults
app/Actions/CompleteGettingStartedStep.php              # R1, R2
app/Actions/CompleteProvenGettingStartedSteps.php       # R4
app/Actions/UpdateGettingStartedGuideVisibility.php     # show or hide, logged; showing runs R4
app/Actions/UpdateGettingStartedGuideMinimization.php
app/Actions/CreateUser.php                              # list of vaults off, guide shown
app/Actions/{CreateContact,PromotePartialContact,CreateRelationship,CreateLifeEvent,CreateContactRhythm,
  CreateManualReminder,CreateKnowledgeNote,UpdateKnowledgeNote,CreateLifeEventType,ImportLifeEventType,
  PublishStructureVersion}.php                          # one call each
app/Http/Controllers/App/GettingStarted/GettingStartedStepController.php    # show: R5
app/Http/Controllers/App/GettingStarted/GettingStartedGuideController.php   # update (minimize), destroy (close)
app/Http/Controllers/App/Settings/Account/Preferences/GettingStartedController.php
app/Http/Controllers/App/Vaults/ContactController.php   # returns to the step, R6
app/Http/Controllers/Api/MeGettingStartedController.php
app/Http/Resources/UserResource.php
app/ViewModels/GettingStarted/{GettingStartedGuideViewModel,GettingStartedContactViewModel}.php
app/ViewModels/Settings/Account/Preferences/PreferencesViewModel.php
app/View/Components/GettingStarted.php                  # builds the view model for both layouts
resources/views/components/getting-started/{index,expanded,minimized}.blade.php   # the look lives here
resources/views/app/getting-started/{contact,preparing}.blade.php
resources/views/layouts/{shell,account}.blade.php       # draw the component
resources/views/app/settings/account/preferences/_getting-started.blade.php
routes/web.php, routes/api.php
docs/portal/*/10-your-account-and-security/15-preferences.md, 2-start-here/2-create-your-account.md, 6-vaults/{2,4}-*.md
API reference and its changelog, lang/*.json, What's new entry
```

**Structure Decision**: the existing tree. `GettingStarted` is a subfolder of existing folders.

## Order of work

1. Storage, enum, `CompleteGettingStartedStep` and the hooked actions. Progress is right before anything is drawn.
2. `CreateUser`, visibility, proof of past steps, preference and API.
3. Step controller, chooser and return to the step.
4. Panel, built with existing components, then given the design when it arrives.
5. Translations, documentation, What's new.

## Tests

| File | Proves |
| --- | --- |
| `Unit/Actions/CompleteGettingStartedStepTest` | Recorded once, first moment kept, nothing when the transaction rolls back |
| The existing test of each hooked action | Its step is completed; Me, partial contact and empty note are not; an unchanged copy of a supplied template is not |
| `Unit/Actions/CompleteProvenGettingStartedStepsTest` | Each proof, and supplied data proving nothing |
| `Unit/Actions/UpdateGettingStartedGuide*Test`, `CreateUserTest` | Log, minimization, values of a new person |
| `Unit/ViewModels/GettingStarted/*Test` | Count, sections, completed state, accepted contacts |
| `Feature/Controllers/App/GettingStarted/*Test` | Destination per step, vault of another account, no vault, types being prepared, return after adding a contact |
| `Feature/Controllers/Api/MeGettingStartedControllerTest` | Shape, partial update, refusal |
| `Feature/Views/Components/GettingStartedTest` | Names, progress values, links, empty container once hidden |
