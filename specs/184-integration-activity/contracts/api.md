# Contract: integration activity API

Both routes in the authenticated group, without the `mcp-server` flag, `GET` and `QUERY`.

## `GET /api/v1/integration-calls` (`api.v1.integrationCalls`)

| Query | Rule |
| --- | --- |
| `period` | `day`, `week`, `month`, `all` |
| `protocol` | `mcp`, `rest` |
| `connection` | `api_key:{id}`, `oauth_connection:{id}`, `oauth_client:{client_id}` |
| `operation` | `read`, `create`, `update`, `delete` |
| `result` | the five results |
| `operation_name` | string, 255 at most |
| `page`, `per_page` | as every list |

Answer: `{data: [entry], meta: {page, per_page, total}}`, newest first. Another account’s entries never appear.

## `GET /api/v1/integration-calls/{integrationCall}` (`api.v1.integrationCalls.show`)

UUID. Not found when it belongs to another account. Answer: `{data: entry}`.

## Entry

Same shape as `McpCallResource` (`type`, `id`, `attributes`, `links`), with `type` `integration_call` and `links.self` on `api.v1.integrationCalls.show`. Attributes:

| Attribute | Value |
| --- | --- |
| `protocol` | `mcp` or `rest` |
| `started_at_in_milliseconds`, `duration_in_milliseconds` | as in `mcp_call` |
| `connection` | `{type, id, name, connected, client: {id, name} or null}`; `id` null when only the client is known; `connected` false once revoked or disconnected |
| `operation_name`, `operation`, `result` | as stored |
| `http` | `{method, status}` or null |
| `error` | `{code, fields}` or null; `fields` the names R7 keeps |
| `vault`, `subject` | as in `mcp_call`, labels null once erased (R8) |
| `parameters`, `parameters_truncated` | kept parameters (R6) or null |
| `external_request_id`, `ip_address` | as stored |

The detail adds `logs`: `[{id, action, created_at}]`.

## Header on every recorded REST answer

`X-Request-Id: {uuid of the entry}`.

## Unchanged

`GET /api/v1/mcp-calls` and its detail keep their resource, filters, flag and refusals, over `protocol = mcp`. For OAuth entries their `connection.id` is the client id, as before; `tool` and `json_rpc_id` read the renamed columns; `response` is now null and `error.message` holds the field names of R7.

## Changed additively

`GET /api/v1/logs` and its detail gain `integration_call` (the entry’s UUID or null).
