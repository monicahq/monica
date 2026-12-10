# Research: Integration activity

Code read on 2026-12-10. The spec's “What the code already settles” is not repeated here.

## R1. One middleware for REST: source, connection, record

Decision: `RecordApiCall` resolves the connection, sets `log_source` and `log_source_detail` when no source is set (FR-001, FR-002), opens the entry, runs the request, closes it. The connection is resolved by one helper shared with `SetMcpLogSource`.
Rationale: the source and the entry need the same connection, resolved once (FR-041). Rejected: a separate `SetApiLogSource` middleware (two lookups, two places to keep in step).

## R2. Where it sits in the stack

Decision: alias `api.record` on the authenticated group of `routes/api.php`, and placed in the middleware priority right after `Authenticate`, so it wraps `throttle:api` and sees its 429. It skips an OAuth token without the API scope, the test `EnsureApiTokenIsAccepted` applies, so a token the API refuses is never recorded (FR-022).
Rationale: `throttleApi()` puts the throttle in the `api` group, which otherwise runs before any route middleware. To verify with a test that a 429 is recorded.

## R3. Reading the outcome without reading the body

Decision: the routing pipeline renders an exception into a response inside `$next()`, and sets `$response->exception`. The status gives the result (FR-020), the exception gives validation field names (R7). `$response->getContent()` is never called (FR-023). A `finally` leaves the entry interrupted if anything escapes.

## R4. One entry per MCP call

Decision: nothing to build. `answerThroughApi()` calls the controller in process, so route middleware never runs and the MCP source stays. A test calls a mirroring tool and asserts one MCP entry, no REST entry, journal source MCP (FR-026).

## R5. Operation types

Decision: `IntegrationOperationEnum::forRoute()`: `GET`, `HEAD`, `QUERY` read; `PUT`, `PATCH` update; `DELETE` delete; `POST` by route name: `*.create` create, `*.update` update, then an explicit map for the rest (`possessionTypes.import` create, `contacts.avatar.update` and `me.photo.update` update, `notificationChannels.proof.store` and `notificationChannels.test.store` null). MCP takes the type of the route its tool mirrors (FR-019).
Rationale: of 377 API routes, every search, preview and export already answers `GET` or `QUERY`; 64 of 71 `POST` routes end in `.create` and do create. A test walks every API route and fails on a `POST` the rule and the map leave undecided (FR-018, SC-005).

## R6. The allowlist

Decision: `IntegrationPayload` replaces `McpPayload`. A parameter is kept when its key is in a fixed list (`page`, `per_page`, `vault`, `contact` and the identifier keys of the tools’ schemas, listed in code) **and** its value is an integer, a boolean, a UUID or a ULID. Nested arrays, strings of any other shape and every other key are dropped. Route parameters of a REST request pass the same filter; the body is never read. Responses are never kept (FR-028).
Rationale: the value shape check means a key misnamed in the list still cannot carry free text. Rejected: masking by key name (the approach the spec forbids); filter values from enums (not worth a second rule now).

## R7. Error messages

Decision: `error_message` holds only the names of the fields a `ValidationException` reported, comma separated, for both protocols; otherwise null, and the screen shows the result’s own sentence (FR-030).
Rationale: a policy refusal can interpolate a contact’s name, and nothing proves one does not. Rejected: keeping sentences that match a translation key (interpolated ones never match).

## R8. Erasing labels on deletion (FR-033)

Decision: `DestroyVault` clears `vault_name` and `subject_label` of the vault’s entries before it deletes. A listener on Eloquent `deleted` (models without `SoftDeletes`) and `forceDeleted` clears `subject_label` for the model’s `subject_type` and `subject_id`, only for models using `ResolvesModelInAccount` or `ResolvesModelInVault`, the only ones an entry can name. Account deletion already cascades.
Residual: a delete written with the query builder fires no event. Contacts deleted through vault deletion are covered by the vault rule; the rest is listed in the tasks for review.

## R9. Historical MCP payloads (FR-035, answer A)

Decision: a backfill migration, with the query builder, applies R6 to `parameters` (unparseable or truncated JSON becomes null), sets `response` null and `response_truncated` false, applies R7’s rule to `error_message` (null, since old messages are free text). The allowlist is copied into the migration, which must keep running against its own day.

## R10. Schema changes, in place

Decision: rename `mcp_calls` to `integration_calls`, `tool` to `operation_name`, `json_rpc_id` to `external_request_id`, as `rename_mobile_sessions_to_oauth_connections` did. Add `protocol`, `client_id`, `client_name`, `http_method`, `http_status`; make `connection_id` nullable. Backfill: `protocol` mcp; for OAuth rows `client_id` takes the old `connection_id`, `client_name` the old `connection_name`, `connection_id` becomes null (only the client is known, FR-014). Details in [data-model.md](data-model.md).
Rejected: a new table and a copy (doubles the rows during the deployment, renumbers nothing useful).

## R11. The request identifier is the entry’s UUID

Decision: no `request_id` column. The entry’s `uuid` is the identifier, returned in `X-Request-Id` (FR-045) and addressable by `GET /api/v1/integration-calls/{uuid}`.
Rationale: a second generated identifier for one row adds nothing.

## R12. Audit write failure (FR-040, answer A)

Decision: the opening `create()` is not caught: REST answers 503 through an `HttpException` thrown before `$next()`, MCP keeps its current JSON-RPC error. The closing update is wrapped, `report()`ed with the entry’s id only.

## R13. Observability (FR-034)

Finding: Nightwatch captures no request payload (`NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD=false`) and redacts the auth headers. `config/sentry.php` sets no `max_request_body_size`, so the SDK default applies, and the SDK sends request bodies with an exception under that default.
Decision: set `max_request_body_size` to `never` in `config/sentry.php`. Verify the option and its default with Context7 before changing it. The report of R12 carries no payload.

## R14. Retention

Decision: `monica.integration_call_retention_in_days` reads `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS`, falling back to `MONICA_MCP_CALL_RETENTION_IN_DAYS`, then 90. Pruned by `MassPrunable`, as today.
