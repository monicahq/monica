# Data model: Integration activity

## `integration_calls` (renamed from `mcp_calls`, R10)

Columns kept as they are: `id`, `uuid`, `account_id`, `user_id`, `connection_type`, `connection_name`, `operation`, `vault_id`, `vault_name`, `subject_type`, `subject_id`, `subject_label`, `result`, `error_code`, `error_message`, `parameters`, `parameters_truncated`, `response`, `response_truncated`, `ip_address`, `started_at`, `duration_in_milliseconds`, timestamps.

| Column | Change | Meaning |
| --- | --- | --- |
| `protocol` | new, string | `mcp`, `rest`, `dav`; backfilled `mcp` |
| `operation_name` | renamed from `tool` | MCP tool name or REST route name |
| `external_request_id` | renamed from `json_rpc_id` | JSON-RPC id; null for REST |
| `connection_id` | now nullable | API key id, or `OAuthConnection` id; null when only the client is known |
| `client_id` | new, nullable string | Passport client id, OAuth only; backfilled from the old `connection_id` |
| `client_name` | new, nullable string | client name at the time; backfilled from `connection_name` |
| `http_method` | new, nullable string | REST only |
| `http_status` | new, nullable small integer | REST only |
| `response` | kept, always null from now on | FR-028; erased in history (R9) |

New indexes: `(account_id, protocol)`, `(account_id, client_id)`, `(subject_type, subject_id)` for R8. The existing four stay.

## `logs`

| Column | Change |
| --- | --- |
| `integration_call_id` | new, `foreignIdFor(IntegrationCall::class)->nullable()->constrained()->nullOnDelete()` |

Existing rows stay null (FR-004). Pruning a call nulls the link, the entry stays (FR-037).

## Enums (renamed, `Enum` suffix kept)

| Was | Becomes | Change |
| --- | --- | --- |
| `McpCallResultEnum` | `IntegrationCallResultEnum` | values unchanged |
| `McpConnectionTypeEnum` | `IntegrationConnectionTypeEnum` | values unchanged; `oauth_client` reads “Connected app” |
| `McpOperationEnum` | `IntegrationOperationEnum` | `fromHttpMethod()` gives way to `forRoute()` (R5) |
| | `IntegrationProtocolEnum` | `mcp`, `rest`, `dav` |

## Model

`IntegrationCall` replaces `McpCall`: same casts, `PERIODS`, pruning (R14), plus `logs()` (has many). `scopeMatching()` takes period, protocol, connection, operation, result and operation name. The `connection` filter value is `api_key:{id}`, `oauth_connection:{id}` or `oauth_client:{client_id}`, the last one matching every entry of that client, old ones included.

`Log` gains `integrationCall()` (belongs to). `LogUserAction` captures `integration_call_id` from the request attribute `integration_call` in its constructor (FR-003).

## Lifecycle

`interrupted` on open → one update to its result on close. Never edited again except R8 (labels erased) and pruning.
