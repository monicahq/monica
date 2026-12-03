# Tasks: Read a contact's sheet through the API and MCP

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [contracts/contact-pages.md](contracts/contact-pages.md)

**Tests**: required by the constitution (principle III) and named in the plan's design notes.

## Phase 1: Setup

- [X] T001 Read `.claude/skills/api-writer/SKILL.md`, `.claude/skills/api-docs-writer/SKILL.md`, `.claude/skills/changelog/SKILL.md`, `.claude/rules/mcp.md` and `.claude/rules/testing.md` before writing code

## Phase 2: Foundational (blocks every story)

- [X] T002 Create `App\Helpers\FieldValueInput` mapping one `FieldValue` to the `input` object of [contracts/contact-pages.md](contracts/contact-pages.md), per type (research R4, R7), reading `SetFieldValues` to confirm how an unknown year or month and an address country are stored, in `app/Helpers/FieldValueInput.php`
- [X] T003 Test every type branch, an empty value, an unknown year and month, an address with a country code and with a typed country name, and a relation to a contact and to an entity in `tests/Unit/Helpers/FieldValueInputTest.php`

## Phase 3: User Story 1 - Read every value, organised as the page shows it (P1) MVP

**Independent test**: fill fields on two pages and a repeater, read `…/pages`, and find every page, section, field, row and value in page order.

- [X] T004 [US1] Create `ContactPagesResource` building pages, sections, fields and rows per [contracts/contact-pages.md](contracts/contact-pages.md) and the plan's loading, order and field selection notes, with `value` from `FieldValueFormatter` and `input` from `FieldValueInput`, in `app/Http/Resources/ContactPagesResource.php`
- [X] T005 [US1] Create `ContactPagesController::show()` with string `vault` and `contact` looked up inside the account (research R9) and the eager loads of the plan, in `app/Http/Controllers/Api/ContactPagesController.php`
- [X] T006 [US1] Register `Route::match(['GET', 'QUERY'], 'vaults/{vault}/contacts/{contact}/pages', …)->name('contacts.pages.show')` next to `contacts.markdown.show` in `routes/api.php`
- [X] T007 [US1] Test the answer and its `$jsonStructure`, the order across two pages, a renamed section title, an empty field listed with null values, a repeater with three rows in order, a divider left out, the wrong vault answering 404, and a fixed query count whatever the number of rows in `tests/Feature/Controllers/Api/ContactPagesControllerTest.php`
- [X] T008 [P] [US1] Create the `get-contact-pages` tool (`IsReadOnly`, `IsDestructive(false)`, `IsOpenWorld(false)`, `$mirrors = 'api.v1.contacts.pages.show'`) on the model of `GetContact` in `app/Mcp/Tools/GetContactPages.php`
- [X] T009 [US1] Register `GetContactPages` after `GetContactMarkdown` in `app/Mcp/Servers/MonicaServer.php`, and add `get-contact-pages` after `get-contact-markdown` in the Contacts family of `app/ViewModels/Docs/McpDocsViewModel.php` (FR-011)

## Phase 4: User Story 2 - Read a value, then write it back (P2)

**Independent test**: read the pages, send every section back through `PUT …/sections/{section}` built from `input`, and find no stored value changed.

- [X] T010 [US2] Test the round trip on a contact holding a text, a select, a multiselect, a phone with a label, a recurring date without a year, an address and a repeater, building each request with the table of [contracts/contact-pages.md](contracts/contact-pages.md), in `tests/Feature/Controllers/Api/ContactPagesControllerTest.php`
- [X] T011 [US2] Correct `FieldValueInput` and its test for every branch the round trip shows to drift, in `app/Helpers/FieldValueInput.php` and `tests/Unit/Helpers/FieldValueInputTest.php`

## Phase 5: User Story 3 - Sensitive values stay behind their key scope (P2)

**Independent test**: read the same contact with a key holding `sensitive-fields` and with one lacking it.

- [X] T012 [US3] Withhold sensitive values per research R6, including a sensitive child inside a repeater row and a sensitive repeater, with the private `reachesSensitiveFields()` the API controllers repeat, in `app/Http/Controllers/Api/ContactPagesController.php` and `app/Http/Resources/ContactPagesResource.php`
- [X] T013 [US3] Test sensitive values withheld and marked `is_hidden` without the scope and returned with it in `tests/Feature/Controllers/Api/ContactPagesControllerTest.php`

## Phase 6: Polish

- [X] T014 [P] Document the endpoint, its answer and the `input` table, written as the `api-docs-writer` skill says, in `resources/docs/api/06-contacts.php` (FR-010)
- [X] T015 [P] Add the API changelog entry for `GET /vaults/{vault}/contacts/{contact}/pages` in `resources/docs/api-changelog/2026-12-03.php` (FR-010)
- [X] T016 [P] Add the product changelog entry as the `changelog` skill says, in the file it names
- [X] T017 Run `php artisan monica:localize --check` and, if a new string needs translating, follow the `translations` skill with Sonnet subagents
- [X] T018 Run `vendor/bin/pint --dirty --format agent`, PHPStan and `composer test:parallel`, then the `definition-of-done` skill

## Dependencies

- T002 → T003, T004. T004 → T005 → T006 → T007, T008. T008 → T009.
- US2 (T010–T011) and US3 (T012–T013) each need US1 done, and are independent of each other.
- Polish after the stories; T014, T015 and T016 can run in parallel.

## Parallel examples

- US1: T008 (MCP tool) while T007 (controller test) is written.
- After US1: US2 and US3 in parallel, since they touch different tests and only US3 changes the resource.
- Polish: T014, T015, T016 together.

## Implementation strategy

MVP is US1: the read and its tool, which already answers the request. US2 then proves the `input` shape against the real write, and US3 closes the leak before anything is merged. Nothing ships without US3.
