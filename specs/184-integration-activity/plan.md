# Implementation Plan: Integration activity and API audit trail

**Branch**: `2026-12-10-integration-activity` | **Date**: 2026-12-10 | **Spec**: [spec.md](spec.md)

## Summary

The MCP history becomes the history of every external client: `mcp_calls` is renamed in place to `integration_calls`, `RecordedCallTool` keeps writing MCP entries, and a new `RecordApiCall` middleware writes one entry per authenticated REST request and sets the journal source the API never set. What is kept shrinks to metadata and allowlisted identifiers. Decisions are in [research.md](research.md), the schema in [data-model.md](data-model.md), the API in [contracts/api.md](contracts/api.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel (current major) | **Primary Dependencies**: Sanctum, Passport, laravel/mcp, Pennant, Sentry, Nightwatch
**Storage**: SQLite, MySQL, MariaDB, PostgreSQL | **Testing**: PHPUnit
**Project Type**: web application with JSON API and MCP server
**Performance Goals**: one insert and one update per request, at most one extra query to resolve the connection (FR-041), SC-004
**Constraints**: no response body read (FR-023); nothing widens the allowlist (FR-031)
**Scale/Scope**: 377 API routes, every MCP tool, one settings screen, two endpoints

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Recording is transport (middleware, MCP method), as `RecordedCallTool` already is; label erasure on vault deletion goes in `DestroyVault`. Pass |
| II. Simplicity | One table, one middleware, one helper for connections, one for payloads; no request id column (R11). Pass |
| III. Tested | Tests per layer below. Pass |
| V. Localized | New strings through `monica:localize`, translated by Sonnet subagents. Pass |
| VI. Nothing changes under anybody's feet | Journal rows untouched; old MCP payloads reduced by decision of 2026-12-10 (FR-035). Pass |
| VIII. Nothing disappears silently | Erased labels read “a deleted record”; withheld payloads read “Not recorded”. Pass |
| IX. Accessible | Screen reuses `x-list-panel`, filters and the existing expandable row. Pass, checked by `accessibility-reviewer` |
| X. Through the API | The history gets its endpoints; MCP keeps answering through the API. Pass |
| XI. Short record | `spec.md` exceeds 120 lines, see Complexity Tracking |
| Scoping by account | Every query through `$account->integrationCalls()`; vault and subject named only when found inside the account (FR-011). Pass |
| Two kinds of history | Journal and integration activity stay apart, linked by an optional key. Pass |

## Project Structure

```text
app/Http/Middleware/RecordApiCall.php                   new (R1 to R3, R12)
app/Http/Middleware/SetMcpLogSource.php                 uses the connection helper
app/Helpers/IntegrationConnection.php                   new: identity from the credential (FR-013 to FR-017)
app/Helpers/IntegrationPayload.php                      replaces McpPayload (R6, R7)
app/Mcp/Servers/RecordedCallTool.php                    writes IntegrationCall, sets the request attribute for the journal
app/Models/IntegrationCall.php                          replaces McpCall
app/Models/Log.php, app/Jobs/LogUserAction.php          integration_call_id (FR-003, FR-036)
app/Enums/Integration*Enum.php                          renamed and new (data-model)
app/Listeners/EraseIntegrationCallSubjectLabel.php      new (R8)
app/Actions/DestroyVault.php                            erases vault names and labels (R8)
app/Http/Controllers/Api/IntegrationCallController.php  new; Api/McpCallController reads IntegrationCall
app/Http/Resources/IntegrationCallResource.php          new; McpCallResource keeps its shape
app/Http/Controllers/App/Settings/Account/Security/IntegrationCallController.php  replaces McpCallController
app/ViewModels/Settings/Account/Security/IntegrationCallsViewModel.php            replaces McpCallsViewModel
resources/views/app/settings/account/security/integration-calls.blade.php (+ row partial), _api-keys, _connected-apps, index
resources/views/... journal entry row: link to its request
routes/api.php, routes/web.php, bootstrap/app.php (alias, priority)
config/monica.php (R14), config/sentry.php (R13)
database/migrations: rename, add columns, backfill (R10), payload remediation (R9), logs column
resources/docs/api: integration calls page, logs field; docs/portal configuration; changelog entry
```

Order of migrations: rename table and columns; add columns and indexes; backfill protocol and clients; remediate payloads; add `integration_call_id` to `logs`.

## Tests, one layer each

| Layer | Proves |
| --- | --- |
| `RecordApiCall` (Feature, through the real API routes) | result per status (FR-020), exception passthrough, no body read, interrupted on escape, 503 on failed open, source kept when set, OAuth token without scope ignored, 429 recorded |
| `IntegrationConnection` | key, two installations, renewal, client only, nothing from headers |
| `IntegrationPayload` | allowlist with shape check, credentials and sensitive values never kept, validation field names only |
| `IntegrationOperationEnum` | every API route decided (SC-005) |
| `RecordedCallTool` (existing 082 tests, ported) | MCP behaviour unchanged; mirrored tool gives one entry and source MCP |
| `LogUserAction` | API source and detail, `integration_call_id` captured before queueing |
| Listener, `DestroyVault` | labels erased; only reachable models |
| Migrations | backfill and remediation on a seeded `mcp_calls` |
| `IntegrationCallsViewModel` | filters, “Not recorded”, related journal entries, revoked connections |
| API controllers | shape, filters, other account not found, `mcp-calls` unchanged and flagged, self reading recorded once |

## Complexity Tracking

| Exceeded | Why | Simpler alternative rejected |
| --- | --- | --- |
| `spec.md` over 120 lines (XI) | the brief carried twenty sections, including a migration, two protocols, privacy rules and a backward compatible API | splitting into several specs would separate the privacy rules from the recording they constrain |
