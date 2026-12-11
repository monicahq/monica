# Implementation Plan: Smart lists

**Branch**: `2026-12-10-smart-lists` | **Date**: 2026-12-10 | **Spec**: [spec.md](spec.md)

## Summary

A filtering engine that narrows a contact query by a tree of groups and conditions, resolving template fields across every version contacts still use, and smart lists on top: a vault’s saved definitions with their own screen, builder, live preview, API and MCP. Decisions are in [research.md](research.md); storage in [data-model.md](data-model.md); endpoints in [contracts/api.md](contracts/api.md).

## Technical Context

**Language/Version**: PHP 8.5, current Laravel | **Frontend**: Blade, Tailwind, Alpine.js, Alpine Ajax
**Storage**: one new table `smart_lists`, two columns on `field_values` (R2), on SQLite, MySQL and PostgreSQL
**Testing**: PHPUnit, `composer test:parallel`
**Performance Goals**: spec SC-002; caps and timeout in R8 and R9
**Constraints**: no driver-specific SQL unguarded; no new folder; behind the `smart-lists` flag
**Scale/Scope**: 6 criteria, about 40 operators, 4 screens or fragments, 12 API endpoints, 12 MCP tools

## Constitution Check

| Principle | How it is met |
| --- | --- |
| I Actions | Create, update, duplicate, destroy, reposition and save a list’s view are actions; the engine only reads |
| II Simplicity | The engine is a concept worth naming (four classes, six criteria); no other abstraction |
| III Tested | Engine semantics in unit tests per criterion; brief §18 table as one test per row |
| IV Conventions | Inline validation, one route per line, `foreignIdFor`, `up()` only |
| V Localized | Every sentence through `__()`, counted phrases through `trans_choice()`, month names localized |
| VI Nothing moves | Lists read versions; they never move a contact or follow “the latest” |
| VII Core | No user data attached anywhere new; a list is a saved query, not a concept to amend |
| VIII Nothing silent | Invalid conditions keep their reference and say why (FR-034) |
| IX Accessible | Builder operable by keyboard: move up and down buttons, not drag only; live region for counts |
| X API | Every screen operation has an endpoint and an MCP tool mirroring it |
| XI Short | `spec.md` exceeds its cap by 20 lines; the pull request says why |

Gate: passes. Post-design re-check: passes, no new violation.

## Project Structure

```text
app/Contracts/FilterCriterion.php
app/Enums/FilterOperatorEnum.php, FilterCriterionEnum.php, FilterMatchEnum.php
app/Helpers/FilterDefinition.php        parse and validate (R8)
app/Helpers/FilterQuery.php             apply to Builder<Contact> (R1, R9)
app/Helpers/FilterCatalogue.php         criteria, fields, value domains for a scope
app/Helpers/FieldIdentity.php           resolve an identity across versions (R4)
app/Helpers/ContactPropertyCriterion.php, TemplateFieldCriterion.php, GroupCriterion.php,
            ContactCategoryCriterion.php, RelationshipCriterion.php, LifeEventCriterion.php
app/Helpers/OccurrenceWindow.php        month and day ranges, leap day (R3)
app/Exceptions/FilterTimedOut.php
app/Features/SmartLists.php
app/Models/SmartList.php + factory
app/Actions/CreateSmartList, UpdateSmartList, DuplicateSmartList, DestroySmartList,
            SetSmartListPosition, UpdateSmartListView
app/Models/FieldValue.php               saving event writes the folded columns (R2)
app/Http/Controllers/App/Vaults/SmartListController, SmartListPreviewController,
            SmartListCountController, SmartListPositionController, SmartListDuplicateController
app/Http/Controllers/Api/SmartList*Controller (contracts/api.md)
app/Mcp/Tools/*SmartList*.php           12 tools through answerThroughApi()
app/ViewModels/Vaults/SmartListViewModel.php, SmartListBuilderViewModel.php
resources/views/app/vaults/smart-lists/{index,show,edit,new}.blade.php + partials
resources/js/smart-list-builder.js      tree state, serialised to one hidden `definition` field
database/migrations/…_create_smart_lists_table.php, …_add_folded_values_to_field_values.php
```

**Structure Decision**: existing folders only; the engine files are flat in `app/Helpers` as no subfolder exists there. Nothing in the engine names a smart list, so a later consumer reuses it.

## Delivery order

1. Folded columns and their backfill; `FieldIdentity`; `OccurrenceWindow`.
2. Engine: definition, query, contact property and template field criteria, the §18 lifecycle tests. This alone proves User Story 2.
3. Smart list model, actions, flag, screens (list, builder, preview, sidebar counts). User Story 1 ships here.
4. Group, category, relationship and life event criteria. User Story 3.
5. API, then MCP, then the API reference. User Story 4.
6. Suggestions in the empty state. User Story 5.
7. Definition of done: translations by Sonnet subagents, help bubbles on the builder, product documentation, changelog entry, accessibility review.

## Screens

Follows `design/Smart Lists.dc.html`: Smart lists under People in the vault sidebar; a list shows its header (name, description, Edit conditions) over the contact table with search, sort, columns and bulk actions; the builder holds details, template scope, the condition tree and a preview below with the five states of FR-042. Reused components: `x-page-header`, `x-page-section`, `x-list-panel`, `x-delete-section`, `x-actions-menu`, `x-help`, `x-combo-box`, `x-sortable-row` with `x-position-form` for the sidebar order.

## Complexity Tracking

| Violation | Why needed | Simpler alternative rejected because |
| --- | --- | --- |
| `spec.md` 140 of 120 lines | The brief is 24 sections | Cutting further dropped requirements |
| Two columns copying values | SQLite cannot compare Unicode case-insensitively | `LOWER()` is wrong on one of three drivers |
