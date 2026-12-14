---
description: "Implementation tasks for Contact Resolution V1"
---

# Tasks: Contact Resolution V1

**Input** [Specification](spec.md), [plan](plan.md), [research](research.md), [data model](data-model.md), [contracts](contracts/contact-resolution.md), and [quickstart](quickstart.md).

**Tests** Cover the acceptance scenarios in the spec and the regression checks in the plan. Write story tests before the corresponding implementation. Paths are relative to the repository root. `[P]` marks tasks that can run alongside another task once their prerequisites are met.

## Phase 1: Setup

- [x] T001 Trace identifier writes in `app/Actions/SetFieldValue.php`, `app/Actions/MoveRecordToStructureVersion.php`, `app/Actions/MergeContacts.php` and `app/Actions/UndoContactMerge.php`. Identify bypasses of the central write path, including import, CardDAV, vault copy and snapshot restoration, and use the findings to scope T005 and T023.

## Phase 2: Foundational

- [x] T002 [P] Add the nullable derived key and composite vault index in a timestamped migration under `database/migrations/`, and map the attribute in `app/Models/FieldValue.php`. Implement [Derived key.resolution_key](data-model.md) and [Vault.id](data-model.md).
- [x] T003 [P] Add read-only lookup authorization and visible candidate selection in `app/Actions/ResolveContact.php`, using the existing vault addressing, contact visibility and sensitive-field rules. Scope the indexed probe to the authorized vault and derive status after filtering and deduplication. Implement [Vault.public address](data-model.md), [Contact.vault ownership](data-model.md), [Contact.deletion and visibility state](data-model.md), [Field value.owner, attachment and visibility](data-model.md), and [Result.status and contacts](data-model.md).
- [x] T004 [P] Define the shared type dispatch, validation interface and type-qualified digest in `app/Helpers/ContactIdentifierNormalizer.php`. Keep request and outcome shapes independent of the currently supported types. Implement [Request.identifier type and raw value](data-model.md) and [Derived key.resolution_key](data-model.md).
- [x] T005 Integrate derivation and invalidation into `app/Actions/SetFieldValue.php` and the bypass paths found in T001. Keep updates transactional. Cover owner and interpretation changes, and rely on live visibility checks for detach or delete. Implement [Field value.owner and source value](data-model.md) and [Field value.field type](data-model.md).
- [x] T006 Implement a bounded, restartable backfill in a timestamped migration under `database/migrations/` paired with T002. Guard against overwriting a newer key and reconcile changed rows before release. Backfill existing sources without modifying contact data. Implement the lifecycle for [Derived key.resolution_key](data-model.md). Validate after both normalizers are implemented.

## Phase 3: User Story 1 (P1) Resolve an email address

**Goal** Resolve any eligible exact email address in one vault by REST.

**Independent test** Submit a secondary email with different casing and surrounding whitespace. Verify the returned UUID and name. Repeat with duplicate values, another active matching contact and an identifier found only in Trash or another vault.

- [x] T007 [P] [US1] Add acceptance cases for case and whitespace normalization, exact equality, secondary and repeater values, duplicates, deleted and detached records, and a foreign vault in `tests/Unit/Actions/ContactResolutionEmailTest.php`.
- [x] T008 [P] [US1] Add REST contract coverage for both routes, public UUID responses, empty results, unsupported input, and access failures in `tests/Feature/Controllers/Api/ContactResolutionControllerTest.php`.
- [x] T009 [US1] Normalize and validate the full email consistently for sources and requests in `app/Helpers/ContactIdentifierNormalizer.php`. Preserve literal aliases and plus tags and confirm full equality after the digest probe in `app/Actions/ResolveContact.php`. Implement [Request.raw value](data-model.md) and [Field value.source value](data-model.md).
- [x] T010 [US1] Wire the versioned route and requested alias in `routes/api.php` to `app/Http/Controllers/Api/ContactResolutionController.php`. Apply identical existing credential and throttle behavior, generic validation errors, sanitized serialization and no-store headers. Implement [Request.vault and actor credential](data-model.md), [Contact.public UUID and display name](data-model.md), and [Result.status and contacts](data-model.md).
- [x] T011 [US1] Exempt both REST routes from resolution call persistence in `app/Http/Middleware/RecordApiCall.php` before it writes. Verify authorized, denied, malformed and failed requests in `tests/Feature/Controllers/Api/ContactResolutionControllerTest.php`.

## Phase 4: User Story 2 (P1) Resolve a phone number

**Goal** Resolve equivalent phone formats with reliable country context.

**Independent test** Submit an international number and its national form with an explicit region for a stored secondary phone. Both return the same public UUID. Omit the region and verify a validation error.

- [x] T012 [P] [US2] Add national and international equivalence, conflicting or missing region, invalid and extension-bearing numbers, and identical normalized values on multiple contacts in `tests/Unit/Actions/ContactResolutionPhoneTest.php`.
- [x] T013 [US2] Implement strict libphonenumber normalization and source eligibility in `app/Helpers/ContactIdentifierNormalizer.php`. Preserve the distinction between request country and stored context. Reject invalid submitted numbers and skip unresolved stored values. Implement [Request.phone country](data-model.md) and [Field value.source value](data-model.md).
- [x] T014 [US2] Extend `app/Http/Controllers/Api/ContactResolutionController.php` for the phone country contract and add HTTP coverage for valid, missing, invalid and conflicting country context in `tests/Feature/Controllers/Api/ContactResolutionControllerTest.php`.

## Phase 5: User Story 3 (P1) Resolve contacts from the caller’s channel

**Goal** Expose equivalent results and access rules across REST, MCP and CLI.

**Independent test** Run shared authorized and denied fixtures on all entry points and compare results, then verify no retained request or raw identifier on success and failure.

- [x] T015 [P] [US3] Add MCP contract tests for input schema, read-only annotations, API parity, scoped failure and call-record suppression in `tests/Feature/Mcp/ContactResolutionToolTest.php`.
- [x] T016 [P] [US3] Add CLI tests for stdin input, bearer credential forwarding, stdout JSON, sanitized stderr, and exit codes in `tests/Unit/Console/Commands/ResolveContactCommandTest.php`.
- [x] T017 [US3] Add `app/Mcp/Tools/ResolveContact.php` and register it in `app/Mcp/Servers/MonicaServer.php`. Mirror the versioned controller. Verify controller checks used by the direct-call bridge apply to both MCP token classes and sensitive fields. Implement [Request.actor credential, identifier type, raw value and phone country](data-model.md).
- [x] T018 [US3] Exempt the tool from call retention before any write in `app/Mcp/Servers/RecordedCallTool.php`. Exercise nested payload and failure paths with T015.
- [x] T019 [US3] Add `app/Console/Commands/ResolveContactCommand.php` using the versioned route, stdin JSON, the configured token and sanitized errors. Send the token only to the configured instance and prevent redirect-based credential forwarding. Implement [Request.vault, actor credential and raw value](data-model.md) and [Result.status and contacts](data-model.md).
- [x] T020 [US3] Prove parity and information hiding with shared fixtures in `tests/Feature/Mcp/ContactResolutionToolTest.php` and `tests/Feature/Controllers/Api/ContactResolutionControllerTest.php`. Cover credentials with and without sensitive-field access, cross-vault denial, and zero retained resolution calls.

## Phase 6: Polish and cross-cutting concerns

- [x] T021 Verify capture exclusions for both REST routes and nested MCP arguments in `app/Providers/TelescopeServiceProvider.php`, `config/nightwatch.php` and `config/sentry.php`. Exercise validation, SQL failure and diagnostics in `tests/Feature/ContactResolutionPrivacyTest.php`. Keep changes scoped to the feature.
- [x] T022 [P] Add human guidance in `docs/portal/en/13-reference/contact-resolution.md`, the REST and OpenAPI source in `resources/docs/api/06-contacts.php`, MCP discovery in `app/ViewModels/Docs/McpDocsViewModel.php`, and the durable behavior in `spec/spec.md`. Document the country hint, ambiguous status, and sensitivity and privacy behavior.
- [ ] T023 [P] Verify backfill from existing data, repeat runs, concurrent edit safety, copies, merges, structure transitions and restore in `tests/Unit/Migrations/ContactResolutionBackfillTest.php` and `tests/Unit/Actions/ContactResolutionLifecycleTest.php`.
- [ ] T024 Run the end-to-end checks in `specs/196-contact-resolution/quickstart.md`, confirm the vault-and-key probe on representative data, and verify migrations and focused tests on the database matrix in `.github/workflows/tests.yml`. Run localization, Pint, PHPStan and the project tests.
- [x] T025 Record the verified feature in `docs/FEATURES.md` using the local `feature-documentator` skill.

## Dependencies & execution order

- T001 precedes T005. T002, T003 and T004 can run concurrently. T005 depends on T002 and T004. T006 follows T005 and can be drafted before the normalizers are complete.
- US1 uses the foundation. US2 starts with independent phone tests, then extends the shared normalizer and REST contract after US1's overlapping edits land. US3 tests and the CLI can be written against the contract. MCP parity depends on both REST behaviors and the privacy exemptions.
- T021 follows the route and tool registration. T022 and T023 can run independently once the relevant behavior lands. T024 follows all implementation and verification tasks. T025 is last.

## Parallel examples

- US1: T007 and T008 exercise separate action and HTTP test files.
- US2: T012 can be written while the US1 REST contract is being wired. T013 and T014 integrate in order.
- US3: T015 and T016 can run concurrently. Once their contracts are established, MCP and CLI production changes touch separate files.

## Implementation strategy

1. Validate email resolution through both REST URLs as the first increment.
2. Add the phone normalizer and prove its context and ambiguity rules with the same REST surface.
3. Validate transport parity and privacy, then verify the indexed lookup and migration across supported engines before releasing V1.


## Implementation verification

The REST, MCP, CLI, and privacy coverage is consolidated in `tests/Feature/Controllers/Api/ContactResolutionControllerTest.php`, `tests/Feature/Mcp/ContactResolutionToolTest.php`, `tests/Unit/Console/Commands/ContactResolutionCommandTest.php`, and `tests/Unit/Helpers/ContactResolutionPrivacyTest.php`. The REST test file also covers restartable backfill, bulk ownership changes, detach, soft deletion, secondary fields, and SQLite index selection. T023 still calls for dedicated coverage of live backfill concurrency and every import or copy path. The focused tests passed on SQLite and MySQL, and SQLite used the composite index for the lookup. The 281 targeted regression tests and 319 import, CardDAV, and snapshot tests passed on SQLite. PHPStan, Pint, and localization checks passed. T024 remains open for MariaDB and PostgreSQL.

The full SQLite suite ran 10,536 tests. Its four feature-related failures were corrected in route reservations and documentation. A follow-up run passed 240 tests with a disposable OpenSSL state file and the expected free-plan limit. The isolated OAuth-key test passed with local OpenSSL access. The search engine setup test still timed out in that run.
