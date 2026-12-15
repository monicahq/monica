# Feature Specification: Integration activity and API audit trail

**Feature Branch**: `2026-12-10-integration-activity` | **Created**: 2026-12-10 | **Status**: Draft

**Input**: “On veut faire un CLI pour monica, mais avant ça, on a besoin de cette spec: Unified integration activity and API audit trail”, a twenty section brief, with its section 11 replaced by the stricter “Privacy by design” text. The brief is the source; this spec keeps its decisions, states the ones the code settled, and records where the privacy text overrides an earlier section.

**Context**: Monica keeps two records today. The account journal (`Log`) says what happened to the data. The MCP history (`McpCall`, spec 082) says what an assistant asked for, reads and refusals included. A mobile app or a script calling the REST API leaves no record of access at all, and the CLI to come would be one more such client. This feature makes the MCP history the history of every external client, and fixes the journal, which files every REST change as a web change.

**What the code already settles** (read on 2026-12-10):

- No middleware sets the API source. `LogUserAction` falls back to `web`, so every change made through the REST API is journalled as made on the web. `specs/087-location-api-mcp/research.md` (R7) recorded it and left it.
- An MCP tool reaches the REST controller in process (`MirrorsAnApiCapability::answerThroughApi()`), without running the route's middleware, on the same request the MCP server received. A REST recorder placed on the route group therefore never runs for an MCP call, and the journal keeps the MCP source. The spec still requires a test of both, because nothing else holds the line.
- `McpCall` identifies an OAuth connection by its client id, so two phones signed in through the one mobile client read as one connection. `OAuthConnection` already follows one app across its token renewals.
- `McpOperationEnum` reads `POST` as create, so a search or a preview mirrored through `POST` is filed as a creation. It has no `QUERY` case; a `GET` and `QUERY` route reads as `GET`, but a route answering `QUERY` alone reads as nothing.
- The MCP history stores the parameters and the response of every call, masked by key name (`McpPayload`), up to 16 KiB each. That is the approach the privacy section below forbids: accept everything, then mask.
- No MCP tool exposes the MCP history. `GET /api/v1/mcp-calls` and the web screen sit behind the `mcp-server` flag.
- An account holds exactly one user and carries no role; a vault belongs to an account and has no membership. “Vault and resource permissions” in the brief therefore mean: the account the record belongs to, and whether the record still exists.

## Clarifications

### Session 2026-12-10

- Q: Remediation of the payloads already in the MCP history? → A: Re-filter parameters through the new allowlist, erase every response, keep an error message only when FR-030 allows it (FR-035).
- Q: What happens when the activity entry cannot be written? → A: The opening write failing refuses the request; the closing write failing is reported and the answer goes through (FR-040).

## User Scenarios & Testing *(mandatory)*

### User Story 1 - The journal names the interface a change came through (Priority: P1)

Dwight renames a contact from his phone. Today the journal reads “web”. After this change it reads “API”, with the name of the connection: “Dwight’s iPhone”, or the API key “Beet farm sync” when a script did it.

**Why this priority**: it is a defect in a record people already read, and every later story relies on knowing the origin of a request. **Independent Test**: make the same change through the web, the REST API with an API key, the REST API with an OAuth connection, the MCP server and DAV, and read the five journal entries.

**Acceptance Scenarios**:

1. **Given** a change through the REST API with an API key, **Then** its journal entry has the source API and the key’s name.
2. **Given** a change through the REST API from the mobile app, **Then** its entry has the source API and the connection’s name (the label the app gave itself, or else the client’s name).
3. **Given** a change through an MCP tool, **Then** its entry still has the source MCP, although the tool ran the REST controller.
4. **Given** a change on the web or over DAV, **Then** its entry keeps the source it has today.
5. **Given** the journal job runs on the queue after the request ended, **Then** the entry carries the source and detail captured during the request.
6. **Given** entries written before this change, **Then** none is altered.

---

### User Story 2 - Every REST request of a known account is recorded (Priority: P1)

Angela’s phone lists her contacts, opens one, edits a note and fails to delete a vault it may not delete. Each request is one entry of her integration activity: which connection, which operation, when, how long it took, and what happened.

**Why this priority**: this is what MCP clients already have and REST clients lack, and it is what the CLI needs. **Independent Test**: make a read, a `QUERY` read, a write, a refused request, a request failing validation and a request raising a server error, then read the history.

**Acceptance Scenarios**:

1. **Given** an authenticated REST request, **When** it ends, **Then** one entry exists with protocol REST, the connection, the route name as operation name, the operation type, the HTTP method and status, the result, the start and the duration.
2. **Given** a `QUERY` request, **Then** its operation is read.
3. **Given** a `POST` that searches, previews or exports, **Then** its operation is read or null, never create (FR-018).
4. **Given** responses of status 2xx, 3xx, 400, 401, 403, 404, 409, 410, 413, 415, 422, 423, 429 and 500, **Then** each result follows FR-020 and the exact status is kept.
5. **Given** a request whose processing never finishes, **Then** its entry stays interrupted.
6. **Given** a request without valid credentials, **Then** no account holds an entry for it.
7. **Given** a request answered with a file or a picture, **Then** nothing of the body is read or stored.
8. **Given** the record is opened, **Then** the response and the exception the client receives are exactly what they would be without it.

---

### User Story 3 - One history for every protocol (Priority: P1)

In Security, Michael follows **View integration activity** and reads “Integration activity: See how connected applications and assistants access your Monica account, including what they read, change and request.” Claude’s calls and his phone’s requests are in one list, newest first. He narrows it to the last week, to REST, to his iPhone, to deletions, to refused requests.

**Why this priority**: recording without a place to read it gives the person nothing. **Independent Test**: produce MCP and REST entries over two connections, then filter by each criterion.

**Acceptance Scenarios**:

1. **Then** each row shows the connection’s name, a readable operation name, the operation type, the result, the date and time, the vault or record when known, and the duration.
2. **Given** the filters period, protocol, connection, operation type, result and (for MCP) tool, **Then** the list holds only the entries matching all of them.
3. **When** a row is opened, **Then** it shows the connection and its type, the protocol, the operation name, the result, the HTTP status when there is one, the request identifier, the duration, the address, the kept parameters, and the journal entries the request produced.
4. **Given** an entry whose parameters were not kept, **Then** the detail says “Not recorded” rather than showing an empty block.
5. **Given** the `mcp-server` flag is off for the account, **Then** the page and its link are still there, holding the REST entries.
6. **From** a row of Connected apps or of API keys, **Then** a link opens the history filtered to that connection.
7. **Given** a revoked API key or a disconnected app, **Then** its past entries still carry its name and are marked as no longer connected.

---

### User Story 4 - Telling two installations of one app apart (Priority: P2)

Pam’s Android phone and her iPad are both signed in through the Monica mobile client. Her history shows two connections, each kept across its token renewals.

**Why this priority**: a connection a person cannot tell apart is a connection they cannot revoke with confidence. **Independent Test**: sign in twice through one client, renew one token, make a request from each, read the history.

**Acceptance Scenarios**:

1. **Then** the two installations are two connections, each with the client’s identifier and name kept beside it.
2. **Given** a token renewal, **Then** the connection’s identity does not change.
3. **Given** an MCP entry written before this change, which names only a client, **Then** it reads as that client and is not attached to any one installation.
4. **Given** an API key, **Then** the entry names the key and claims nothing about the software that used it.

---

### User Story 5 - The history keeps no copy of personal data (Priority: P1)

Oscar’s accountant script reads every contact of a vault. His history says the script listed contacts in the Accounting vault, page 3, and succeeded. It does not hold the contacts.

**Why this priority**: an audit trail that duplicates the directory is a second place for the data to leak from, and the privacy text makes it a condition of the feature. **Independent Test**: send requests carrying passwords, tokens, sensitive field values, free text and unknown keys over both protocols, then read every stored column of every entry.

**Acceptance Scenarios**:

1. **Then** no entry holds a request or response body as received or sent, for any protocol.
2. **Then** a kept parameter is one named on the allowlist (FR-028); any other key is absent, not masked.
3. **Then** no entry holds a credential, a cookie, an authorization code, binary content, a file’s content or a sensitive field’s value.
4. **Given** a refusal whose wording carries a name taken from the account or a value sent by the client, **Then** the stored error is the generic sentence of the result, not that wording.
5. **Given** a record permanently deleted, or a vault deleted, **Then** the entries that named it no longer show its label or the vault’s name, and say a deleted record or a deleted vault.
6. **Given** the account is deleted, **Then** all its entries are gone.
7. **Then** no payload, credential or error detail of an integration call reaches an external monitoring service.

---

### User Story 6 - From a change back to its request, and from a request to its changes (Priority: P2)

Creed’s journal shows a contact deleted through the API. Kevin opens the entry, follows it to the request that did it, and from that request sees the two other changes the same call made.

**Why this priority**: it is what makes the two records answer each other, and it is cheap once both exist. **Independent Test**: one request producing three journal entries; one request producing none; prune the request.

**Acceptance Scenarios**:

1. **Given** a request that changed three things, **Then** its three journal entries point at it and its detail lists them.
2. **Given** a read, **Then** it has no journal entry and its detail says so.
3. **Given** the request was pruned, **Then** the journal entries stay and display, without the link.

---

### User Story 7 - The history through the API (Priority: P2)

The CLI pages through `GET /api/v1/integration-calls` with the same filters as the screen, and opens one entry with `GET /api/v1/integration-calls/{integrationCall}`. Existing clients of `GET /api/v1/mcp-calls` see no difference.

**Why this priority**: the CLI and the mobile apps read the history this way. **Independent Test**: call both pairs of endpoints across two accounts, with and without the flag.

**Acceptance Scenarios**:

1. **Then** the list is paged as every list of the API is, newest first, and filtered like the screen.
2. **Given** another account’s entry, **Then** the answer is not found.
3. **Given** `GET /api/v1/mcp-calls`, **Then** it returns MCP entries only, with its current fields, filters, flag and refusals.
4. **Given** the CLI reads its own history, **Then** each read is one entry, and reading that entry back is one more, never a cascade.
5. **Given** any recorded REST request, **Then** the response carries its request identifier, so a client can find the entry it caused.

---

### Edge Cases

- **MCP tool calling a REST controller**: one entry, protocol MCP; no REST entry; the journal says MCP.
- **Unknown MCP tool**: recorded as today, invalid parameters, operation null.
- **MCP tool failing with HTTP 200**: classified from the JSON-RPC and tool result, as today.
- **Streamed MCP answer**: closed on its last message, as today; a stream abandoned midway stays interrupted.
- **OAuth token without a recorded connection** (an assistant connected before connections were recorded): attributed to the client, without inventing an installation.
- **Revoked key used again**: authentication fails, nothing is recorded for the account; it belongs to instance level monitoring.
- **Route bound to a record of another account**: answered not found and recorded as refused, naming neither that vault nor that record.
- **Request refused by the rate limit**: recorded as refused with status 429 when the credential was valid. A client hammering the API writes one row per request, bounded by the rate limit and by retention.
- **Request reaching no named route**: not recorded; with no operation name it cannot be identified.
- **The account deleted during a request**: the entry goes with the account.
- **Record moved to the trash**: its label stays, since it can still be restored; it goes when the record is permanently deleted.
- **The audit write fails**: at the opening, the request is refused before any work; at the closing, the client gets its answer and the entry stays interrupted (FR-040).

## Requirements *(mandatory)*

### Functional Requirements

**Journal source**

- **FR-001**: An authenticated REST API request MUST set the journal source to API and the source detail to the connection’s name, before any action runs.
- **FR-002**: A source already set by another interface (MCP, DAV, an import) MUST NOT be overwritten.
- **FR-003**: The source, its detail and the integration call identifier MUST be captured when the journal job is created, not when it runs.
- **FR-004**: Journal entries written before this change MUST NOT be altered.

**One history for every protocol**

- **FR-005**: The MCP history MUST become the integration history: one store, one record per external request, for MCP and REST. No separate store per protocol or per client.
- **FR-006**: An entry MUST state its protocol: MCP, REST or DAV. DAV is declared and not recorded in this release.
- **FR-007**: An entry MUST state its connection type (API key or OAuth connection), its connection identifier and the connection’s name at the time, and for OAuth the client identifier and the client name.
- **FR-008**: The result MUST be one of succeeded, refused, invalid parameters, error, interrupted, with the meanings spec 082 gave them.
- **FR-009**: The operation type MUST be read, create, update, delete, or empty when it cannot be determined.
- **FR-010**: An entry MUST hold its operation name (the MCP tool, or the REST route’s name, never its address), the HTTP method and status when there are some, a protocol error code when there is one, a request identifier generated by Monica, the protocol’s own identifier when it has one (the JSON-RPC id), the address, the start to the millisecond and the duration.
- **FR-011**: The vault and the record an entry names MUST be ones found inside the account, after the request was allowed to reach them; their names are copied at the time, subject to FR-033.
- **FR-012**: An entry MUST be written before the work runs, as interrupted, and closed once with the real result.

**Connection identity**

- **FR-013**: An OAuth request MUST be attributed to the `OAuthConnection` of its access token, which stays the same across renewals and differs between two installations of one client.
- **FR-014**: When no connection matches the token, the entry MUST name the client and no installation.
- **FR-015**: An API key request MUST be attributed to the key and its name.
- **FR-016**: Identity MUST come only from the authenticated credential, never from a header or any value the client chose.
- **FR-017**: No key, access token or refresh token, nor any part of one, may be stored.

**Operation classification**

- **FR-018**: Every route of the API MUST have an operation type decided for it, from what it does: `GET`, `HEAD` and `QUERY` are reads, `PUT` and `PATCH` updates, `DELETE` deletions, and a `POST` is a creation only when it creates. A `POST` that searches, previews, exports or computes is a read; one that triggers a command without a clear type is empty. A test fails when a route of the API has no decision.
- **FR-019**: MCP and REST MUST use the same classification, so a tool and the route it mirrors carry the same type.

**REST recording**

- **FR-020**: The result of a REST request MUST follow its status: 2xx and 3xx succeeded; 400, 413, 415, 422 and any other 4xx not listed here invalid parameters; 401, 403, 404, 409, 410, 423 and 429 refused; 5xx error. A request whose processing never finishes stays interrupted.
- **FR-021**: An exception MUST be classified by the status it is rendered with, and recording MUST NOT change the status, the body, the headers (FR-045 apart) or the exception the client receives.
- **FR-022**: A request that no account can be trusted to own (no credential, an invalid or revoked one, one the API refuses) MUST NOT appear in any account’s history.
- **FR-023**: The response body MUST NOT be read, buffered or serialized for recording; a streamed or binary answer is passed through untouched.
- **FR-024**: The duration MUST be measured with a monotonic clock.

**MCP recording**

- **FR-025**: MCP recording MUST keep what spec 082 does: recording before the tool runs, the tool name, connection, result from the JSON-RPC and tool answer and never the HTTP status, streamed answers, interrupted calls, duration, account and vault isolation, and the `McpToolCalled` measurement.
- **FR-026**: An MCP call MUST produce one entry; the REST controller it reaches MUST NOT produce a second, nor change the journal source.

**Privacy by design**

- **FR-027**: Integration activity is an audit trail, not a store of personal information. It MUST record only what identifies the request, its authenticated origin, its target and its outcome.
- **FR-028**: Raw request and response bodies MUST NOT be stored, for any protocol. A parameter is kept only when its key is on an explicit allowlist of non personal values: record and vault identifiers, paging, sorting, and filter values chosen from a fixed list. Any other key is left out, not masked. Responses are not kept.
- **FR-029**: An allowlisted key MUST still never carry a credential, a cookie, an authorization code, binary content, a file’s content or the value of a field marked sensitive.
- **FR-030**: A stored error MUST be the names of the fields that failed validation (never their values or messages), or a refusal sentence carrying no value sent by the client nor taken from the account’s records; otherwise the generic sentence of the result.
- **FR-031**: The allowlist and these rules MUST apply identically to the cloud instance and to self hosted instances; no setting widens them.
- **FR-032**: Only the account the entry belongs to MAY read it, through the screen, the API and nothing else. An administrator of the instance MUST NOT.
- **FR-033**: When a record is permanently deleted, the label of every entry naming it MUST be erased; when a vault is deleted, its name likewise. Deleting the account deletes its entries. Revoking a connection keeps its entries, readable by the account.
- **FR-034**: No payload, credential or error detail of an integration call may be sent to an external monitoring service.
- **FR-035**: Before historical MCP entries are migrated, their stored parameters, responses and error messages MUST be audited, and then remediated: parameters are passed through the allowlist of FR-028 and every key not on it is removed, every response is erased, and an error message is kept only when FR-030 would keep it, otherwise replaced by the generic sentence of the result. The remediation runs before or within the migration, so no migrated entry holds what a new entry could not.

**Journal correlation**

- **FR-036**: A journal entry MUST optionally point at the integration call that caused it; one call may be pointed at by any number of entries.
- **FR-037**: Pruning or erasing an integration call MUST leave its journal entries in place and readable.

**Retention and reliability**

- **FR-038**: Entries MUST be pruned after `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` days, 90 by default, falling back to `MONICA_MCP_CALL_RETENTION_IN_DAYS` when only that is set. Journal retention is unaffected.
- **FR-039**: Recording MUST stay outside the transaction of the work, so a failed request keeps its entry.
- **FR-040**: A failure to write an entry MUST be reported to monitoring, without payload. When the opening write fails, the request MUST be refused without running (a REST request answers 503, an MCP call a JSON-RPC internal error), so no access goes unrecorded; this makes deliberate what MCP does today. When the closing write fails, the response MUST reach the client unchanged and the entry stays interrupted.
- **FR-041**: Resolving the connection MUST cost no more than one query per request beyond what authentication already does.

**Screen**

- **FR-042**: The Security link reads **View integration activity** and opens **Integration activity**, with the description of User Story 3, the filters, the list and the detail. It does not depend on the `mcp-server` flag. The current address of the MCP history keeps answering, by sending to the new page filtered to MCP.
- **FR-043**: Connected apps and API keys MUST each offer a link to the history filtered to that connection.

**API**

- **FR-044**: `GET /api/v1/integration-calls` and `GET /api/v1/integration-calls/{integrationCall}` MUST expose the history with the API’s paging and the screen’s filters, and not depend on the `mcp-server` flag.
- **FR-045**: Every recorded REST response MUST carry its request identifier in a response header.
- **FR-046**: `GET /api/v1/mcp-calls` and its detail MUST keep their fields, filters, flag and refusals, returning MCP entries only. Fields this feature no longer fills (the response, and the parameters left out by FR-028) are returned empty.
- **FR-047**: Reading the history through the API MUST be recorded like any request, one entry per request, and MUST NOT record anything else.

**Migration**

- **FR-048**: Existing MCP entries MUST move to the integration history keeping their identifiers, UUIDs, ownership, connection, timestamps, results and snapshots, with protocol MCP and their JSON-RPC id as protocol identifier, subject to FR-035. Nothing missing is invented.
- **FR-049**: The migration MUST run on every database Monica supports: SQLite, MySQL, MariaDB and PostgreSQL.

### Key Entities

- **Integration call**: one external request of an account: protocol, connection, operation, target, result, timing, kept parameters. Belongs to the account and its user; names a vault and a record by snapshot.
- **Connection**: what authenticated the request: an API key, or an OAuth connection with its client. Not a new record; identified by type and identifier.
- **Journal entry** (existing `Log`): one change to the data, now optionally pointing at the integration call that caused it.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: For any authenticated REST or MCP request, the account holder can find within one minute which connection made it, what it asked, when, and with which result.
- **SC-002**: 100% of journal entries written by a REST request carry the API source, and 0% of those written by MCP or DAV change source.
- **SC-003**: Across the privacy test set (credentials, sensitive fields, free text, unknown keys, binary answers, refusals naming a contact), no stored column of any entry contains a value from the set.
- **SC-004**: A REST request takes at most 5 ms longer at the median with recording than without.
- **SC-005**: Every API route carries a decided operation type, checked by the suite.
- **SC-006**: Every existing MCP history test passes, and every pre-existing MCP entry is readable after the migration on the four databases.
- **SC-007**: An entry from another account is unreachable through the screen and both APIs.

## Assumptions

- **The privacy text overrides sections 6, 11, 13 and 15 of the brief where they disagree.** The brief kept MCP responses, preserved historical payloads and showed “sanitized parameters and response”. Under FR-027 and FR-028 the response is never kept and parameters only from the allowlist; the screen shows what remains.
- **REST payload capture through instance configuration (old section 11) is dropped.** The privacy text forbids storing bodies on any protocol and FR-031 refuses a setting that widens the rules.
- **The snapshot of a label survives revocation of a connection but not permanent deletion of the record** (FR-033), which reconciles “history stays understandable” with “never a way to deleted data”.
- **3xx counts as succeeded**, and the brief’s open statuses are settled in FR-020: 409, 410 and 423 refused (the state forbids it), 413 and 415 invalid parameters.
- **A `POST` with no clear type is empty** rather than guessed.
- **Requests reaching no named route are not recorded.**
- **The CLI, DAV recording, instance level monitoring of failed authentications, and an administrator view are out of scope**, as the brief says.
- **The class names of the brief (`IntegrationCall`, `IntegrationProtocolEnum`, `RecordApiCall`) are provisional**; the plan follows the codebase, including the `Enum` suffix and how `McpConnectionTypeEnum`, `McpCallResultEnum` and `McpOperationEnum` are renamed or generalized.
- **Retention stays per instance**, not per account.
