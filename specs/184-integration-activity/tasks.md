# Tasks: Integration activity and API audit trail

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md), [quickstart.md](quickstart.md)

**Tests**: requested (the brief’s section 17). One layer each, as the plan’s table says; The Office for data.

## Phase 1: Setup

- [X] T001 Generate the migrations with `php artisan make:migration` and number them after `2026_12_07_000003`, in the order of plan.md: rename, add columns, backfill, remediate, logs column, in database/migrations/
- [X] T002 Add `integration_call_retention_in_days` reading `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS`, then `MONICA_MCP_CALL_RETENTION_IN_DAYS`, then 90 (R14), and remove `mcp_call_retention_in_days`, in config/monica.php
- [X] T003 Verify with Context7 the Sentry Laravel option `max_request_body_size` and its default, then set it to `never` (R13) in config/sentry.php

## Phase 2: Foundational (blocks every story)

- [X] T004 Rename table `mcp_calls` to `integration_calls`, column `tool` to `operation_name` and `json_rpc_id` to `external_request_id` (data-model.md `integration_calls.operation_name`, `integration_calls.external_request_id`) in database/migrations/…_rename_mcp_calls_to_integration_calls.php
- [X] T005 Add `protocol`, `client_id`, `client_name`, `http_method`, `http_status`, make `connection_id` nullable, add the three indexes (data-model.md `integration_calls.protocol`, `.client_id`, `.client_name`, `.http_method`, `.http_status`, `.connection_id`) in database/migrations/…_add_protocol_and_client_to_integration_calls_table.php
- [X] T006 Backfill `protocol` mcp, and for `oauth_client` rows move `connection_id` to `client_id`, `connection_name` to `client_name`, set `connection_id` null (R10, data-model.md `integration_calls.connection_id`) with `DB::table()` in database/migrations/…_backfill_integration_call_protocol_and_clients.php
- [X] T007 [P] Rename the enums to `IntegrationCallResultEnum`, `IntegrationConnectionTypeEnum` (label “Connected app”), `IntegrationOperationEnum`, and add `IntegrationProtocolEnum` (data-model.md Enums), updating every use, in app/Enums/
- [X] T008 Replace `McpCall` by `IntegrationCall` with the new fillable, casts, `logs()`, `scopeMatching()` over period, protocol, connection (three forms), operation, result and operation name, and pruning on the new setting (data-model.md Model) in app/Models/IntegrationCall.php, and update `Account::integrationCalls()` in app/Models/Account.php
- [X] T009 [P] Rename the factory and give it `rest()` and `mcp()` states in database/factories/IntegrationCallFactory.php
- [X] T010 Create `IntegrationConnection::of(Request)`: API key id and name; for an OAuth token the `OAuthConnection` matched by `access_token_id`, with its client, in one query; else the client alone (FR-013 to FR-017, data-model.md `integration_calls.connection_id`, `.client_id`) in app/Helpers/IntegrationConnection.php
- [X] T011 Make `SetMcpLogSource` use `IntegrationConnection` and set the request attributes the recorder reads, in app/Http/Middleware/SetMcpLogSource.php
- [X] T012 [P] Test key, two installations of one client, renewal keeping the connection, client only, nothing read from headers, in tests/Unit/Helpers/IntegrationConnectionTest.php
- [X] T013 Port the model test (scope filters, pruning on both variables) to tests/Unit/Models/IntegrationCallTest.php and delete tests/Unit/Models/McpCallTest.php

**Checkpoint**: schema, model and identity exist; MCP still records (run tests/Feature/Mcp/McpCallRecordingTest.php).

## Phase 3: User Story 1, the journal names the interface (P1)

**Independent test**: one change through web, REST with a key, REST with OAuth, MCP, DAV; read five journal sources.

- [X] T014 [US1] Add `integration_call_id` to `logs` (data-model.md `logs.integration_call_id`) in database/migrations/…_add_integration_call_id_to_logs_table.php, and `integrationCall()` in app/Models/Log.php
- [X] T015 [US1] Capture `integration_call_id` from the request attribute `integration_call` in the constructor, and write it in `handle()`, in app/Jobs/LogUserAction.php
- [X] T016 [US1] Create `RecordApiCall` setting `log_source` API and the connection name when no source is set (FR-001, FR-002) and skipping an OAuth token without the API scope, in app/Http/Middleware/RecordApiCall.php
- [X] T017 [US1] Alias it `api.record`, place it after `Authenticate` in the priority (R2) in bootstrap/app.php, and add it to the authenticated group in routes/api.php
- [X] T018 [P] [US1] Test API source and detail for a key and an OAuth connection, MCP and DAV kept, web unchanged, captured before queueing, in tests/Feature/RecordApiCallTest.php (REST) and tests/Feature/Mcp/IntegrationCallRecordingTest.php (MCP)

## Phase 4: User Story 2, every REST request recorded (P1)

**Independent test**: a read, a `QUERY`, a write, a 403, a 422, a 500, a 429; read the entries.

- [X] T019 [US2] Add `IntegrationOperationEnum::forRoute()` with the method rule and the `POST` map of R5 in app/Enums/IntegrationOperationEnum.php, and use it in `RecordedCallTool::operation()`
- [X] T020 [P] [US2] Test that every route of `api.v1.` gets a decision, `QUERY` is read, and the five mapped routes, in tests/Unit/Enums/IntegrationOperationEnumTest.php, deleting tests/Unit/Enums/McpOperationEnumTest.php
- [X] T021 [US2] Open the entry before `$next()` (protocol rest, route name, method, kept route and paging parameters, `integration_call` attribute), close it from the status and `$response->exception` (FR-020, FR-021), add `X-Request-Id`, keep it interrupted in `finally`, throw 503 when the open fails (R12), name the vault from the route parameter only when found in the account (FR-011), in app/Http/Middleware/RecordApiCall.php
- [X] T022 [US2] Test the result for each status of FR-020, unchanged body and exception, body never read on a streamed answer, interrupted on escape, 503 on failed open, 429 recorded, no entry without valid credentials, vault of another account not named, through the real API routes in tests/Feature/RecordApiCallTest.php, and the status table in tests/Unit/Actions/CompleteIntegrationCallTest.php

## Phase 5: User Story 5, no copy of personal data (P1)

**Independent test**: send credentials, sensitive values, free text and unknown keys on both protocols; read every column.

- [X] T023 [US5] Replace `McpPayload` by `IntegrationPayload`: key list plus value shape (R6), validation field names only (R7), the 16 KiB cap kept, in app/Helpers/IntegrationPayload.php, and use it in RecordApiCall and RecordedCallTool
- [X] T024 [US5] Stop writing `response` and keep `error_message` to R7 in app/Mcp/Servers/RecordedCallTool.php (data-model.md `integration_calls.response`)
- [X] T025 [P] [US5] Port tests/Unit/Helpers/McpPayloadTest.php to tests/Unit/Helpers/IntegrationPayloadTest.php: credentials, cookies, sensitive fields, free text, unknown keys, nested arrays all absent
- [X] T026 [US5] Remediate historical `parameters`, `response`, `error_message` with an allowlist copied inline (R9) in database/migrations/…_remediate_integration_call_payloads.php, with a test on seeded rows in tests/Unit/Migrations/RemediateIntegrationCallPayloadsTest.php
- [X] T027 [US5] Create `EraseIntegrationCallSubjectLabel` on `deleted` and `forceDeleted`, only for models using `ResolvesModelInAccount` or `ResolvesModelInVault` (R8), in app/Listeners/EraseIntegrationCallSubjectLabel.php, registered in app/Providers/AppServiceProvider.php
- [X] T028 [US5] Clear `vault_name` and `subject_label` of the vault’s entries before deleting, in app/Actions/DestroyVault.php
- [X] T029 [P] [US5] Test the listener (contact force deleted, contact trashed kept, unreachable model ignored) in tests/Unit/Listeners/EraseIntegrationCallSubjectLabelTest.php, and the vault rule in tests/Unit/Actions/DestroyVaultTest.php
- [X] T030 [US5] Review every query builder delete in app/Actions for models an entry can name, and add the erasure where one bypasses the listener (R8 residual): reminders deleted with their person or group in app/Actions/DestroyTrashItem.php, records of a rolled back import in app/Actions/RollBackAccountImport.php

## Phase 6: User Story 3, one history for every protocol (P1)

**Independent test**: MCP and REST entries over two connections; filter by each criterion with the flag off.

- [X] T031 [US3] Port `McpCallsViewModel` to `IntegrationCallsViewModel`: the six filters, connections offered (revoked ones marked), rows, “Not recorded”, generic result sentence, erased labels, related journal entries in one query, in app/ViewModels/Settings/Account/Security/IntegrationCallsViewModel.php
- [X] T032 [US3] Port the controller to app/Http/Controllers/App/Settings/Account/Security/IntegrationCallController.php, route `settings.integrationCalls.index` without the flag, and redirect `settings.mcpCalls.index` to it filtered to MCP, in routes/web.php
- [X] T033 [US3] Port the views to resources/views/app/settings/account/security/integration-calls.blade.php and _integration-call-row.blade.php with the page title and description of User Story 3, reusing `x-list-panel` and the existing row disclosure
- [X] T034 [US3] Replace the link with **View integration activity**, outside the flag, in resources/views/app/settings/account/security/index.blade.php
- [X] T035 [US3] Add a link to the history filtered on each key and each connection in resources/views/app/settings/account/security/_api-keys.blade.php and _connected-apps.blade.php
- [X] T036 [US3] Add the link from a journal entry to its request in the journal row view
- [X] T037 [P] [US3] Port tests/Unit/ViewModels/Settings/Account/Security/McpCallsViewModelTest.php to IntegrationCallsViewModelTest.php, and the controller test to tests/Feature/Controllers/App/Settings/Account/Security/IntegrationCallControllerTest.php (renders, flag off, redirect)

## Phase 7: User Story 4, two installations of one app (P2)

**Independent test**: two sign-ins through the mobile client, one renewal, a request from each.

- [X] T038 [US4] Feature test through `/api/v1/me` with two `OAuthConnection` rows of one client: two connections recorded, renewal keeps one, in tests/Feature/RecordApiCallTest.php

## Phase 8: User Story 6, change to request and back (P2)

- [X] T039 [US6] Set the `integration_call` attribute when opening an MCP entry in app/Mcp/Servers/RecordedCallTool.php
- [X] T040 [US6] Add `integration_call` to the log resource and controller (contracts/api.md, Changed additively) in app/Http/Resources/LogResource.php
- [X] T041 [P] [US6] Test three journal entries linked to one REST request, none for a read, link nulled and entries kept after pruning, in tests/Feature/RecordApiCallTest.php and tests/Unit/Models/IntegrationCallTest.php

## Phase 9: User Story 7, the history through the API (P2)

- [X] T042 [US7] Create `IntegrationCallResource` (contracts/api.md, Entry) in app/Http/Resources/IntegrationCallResource.php
- [X] T043 [US7] Create `Api\IntegrationCallController` with `index` and `show` (contracts/api.md) in app/Http/Controllers/Api/IntegrationCallController.php, routes `api.v1.integrationCalls` and `.show` in routes/api.php
- [X] T044 [US7] Make `Api\McpCallController` and `McpCallResource` read `IntegrationCall` where protocol is mcp, keeping every field name (contracts/api.md, Unchanged)
- [X] T045 [P] [US7] Test shape, filters, paging, another account not found, self reading recorded once, in tests/Feature/Controllers/Api/IntegrationCallControllerTest.php, and keep tests/Feature/Controllers/Api/McpCallControllerTest.php passing unchanged except for the renamed model

## Phase 10: MCP regression (cross-story)

- [X] T046 Port tests/Feature/Mcp/McpCallRecordingTest.php and tests/Fixtures/Mcp/Tools/ReadOwnCallHistory.php to the new model; add: a mirroring tool gives one MCP entry, no REST entry, journal source MCP (R4)

## Phase 11: Polish

- [X] T047 [P] Write the API reference for integration calls and the `integration_call` field of logs with the api-docs-writer skill in resources/docs/api/
- [X] T048 [P] Document `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` and the fallback in docs/portal/en/14-run-your-own-instance/2-configuration.md
- [X] T049 [P] Write the changelog entry with the changelog skill
- [X] T050 Run `php artisan monica:localize` and have every new string translated by Sonnet subagents (translations skill)
- [X] T051 Run the definition-of-done skill: `composer test:parallel`, Pint, PHPStan, `reuse lint`, and the accessibility-reviewer and rules-reviewer agents on the changed files

## Dependencies

Phase 1 → Phase 2 → US1 → US2 (needs `RecordApiCall`) → US5 (payload rules for both recorders) → US3, US4, US6, US7 in any order → Phase 10 → Phase 11. T026 needs T004 to T006. T040 needs T014.

Parallel: T007 and T009 within Phase 2; T012 beside T011; the [P] tests of each story beside its next implementation task; T047 to T049 together.

MVP: Phases 1 to 4 (journal fixed, REST recorded). It ships no new screen and leaves MCP payloads as they are, so it is not releasable before US5.
