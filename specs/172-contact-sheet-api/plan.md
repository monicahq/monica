# Implementation Plan: Read a contact's sheet through the API and MCP

**Branch**: `2026-12-03-contact-sheet-api` | **Date**: 2026-12-03 | **Spec**: [spec.md](spec.md)

## Summary

One read, `GET /vaults/{vault}/contacts/{contact}/pages`, returns the contact's template pages, their sections and their fields, each field with its formatted `value` and the `input` the section update accepts. The MCP tool `get-contact-pages` answers through it. The shape is in [contracts/contact-pages.md](contracts/contact-pages.md), the decisions in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel (installed major)

**Primary Dependencies**: Laravel Sanctum (API keys and scopes), Laravel MCP

**Storage**: MySQL, read only; no migration

**Testing**: PHPUnit, `composer test:parallel` for the full suite

**Project Type**: web service (JSON API and MCP server in the existing application)

**Performance Goals**: a fixed number of queries whatever the number of pages, sections, fields and rows (SC-004)

**Constraints**: sensitive values withheld without the `sensitive-fields` scope; additive change, nothing existing changes

**Scale/Scope**: one endpoint, one resource, one helper, one MCP tool, documentation

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the business logic | Pass. A read that writes nothing has no action, as `contacts.show` has none |
| II. Simplicity | Pass. One helper (R4), no new layer |
| III. Tested before merged | Pass. Helper unit tests, controller feature test |
| IV. Laravel conventions | Pass. `show` controller, API resource, one named route |
| V. Localized | Pass. `value` goes through `FieldValueFormatter`, in the reader's formats |
| VI. Nothing changes under anybody's feet | Pass. New endpoint and tool only |
| IX. Accessible | Not concerned, no screen |
| X. Everything through the API | Pass. This closes the gap; the tool answers through the controller |
| XI. Short record | Pass. No `data-model.md` (no schema change), no `quickstart.md` (the contract and the tests carry it) |

Re-checked after design: unchanged.

## Project Structure

```text
specs/172-contact-sheet-api/
├── spec.md · plan.md · research.md
└── contracts/contact-pages.md
```

```text
app/Helpers/FieldValueInput.php                      new: FieldValue → input, per type (R4)
app/Http/Resources/ContactPagesResource.php          new: pages → sections → fields → rows
app/Http/Controllers/Api/ContactPagesController.php  new: show, string vault and contact looked up in the account (R9)
app/Mcp/Tools/GetContactPages.php                    new: IsReadOnly, mirrors api.v1.contacts.pages.show
app/Mcp/Servers/MonicaServer.php                     register the tool
app/ViewModels/Docs/McpDocsViewModel.php             add the tool to the Contacts family (FR-011)
routes/api.php                                       Route::match(['GET', 'QUERY'], …/pages)->name('contacts.pages.show')
resources/docs/api/06-contacts.php                   the endpoint and its answer (FR-010)
resources/docs/api-changelog/2026-12-03.php          the entry (FR-010)
tests/Unit/Helpers/FieldValueInputTest.php           one test per type branch, empty and unknown parts
tests/Feature/Controllers/Api/ContactPagesControllerTest.php
```

**Structure Decision**: the existing application layout; nothing new at the top level.

## Design notes

- **Loading.** The controller eager loads `structureVersion.pages` and `structureVersion.assembly`, which already brings each section and its fields with their value lists. The resource reads the contact's attached values once, with `field`, `valueListItem`, `file.vault`, `relatedContact.vault` and `relatedEntity.vault`, then splits them into top level values keyed by field id and row values grouped by row. Rows come in one query per contact, ordered per R5.
- **Order.** Pages by `position`, sections as `assembly` orders them on the page, fields by `position`, children of a repeater under each row.
- **Which fields.** `storesValue()` true and `parent_field_id` null at the top; children only inside rows.
- **Round trip.** The helper is tested against `SetFieldValues`: one feature test reads a filled contact, sends each section back built from `input`, and asserts no value changed (story 2).
- **Tests by layer.** Helper: every type, empty value, unknown year and month, address with a code and with a typed country. Controller: the answer and its structure, order across two pages, a repeater with rows, sensitive withheld and returned depending on the scope, the round trip, the wrong vault. Another account, since the controller runs its own query. The MCP tool adds nothing beyond `answerThroughApi()`, so it gets no test file (`.claude/rules/mcp.md`).
- **Changelog.** One entry for the product changelog, as the `changelog` skill says.

## Complexity Tracking

No violation.
