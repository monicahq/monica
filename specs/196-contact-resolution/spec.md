# Feature Specification: Contact Resolution V1

**Feature Branch**: `codex/contact-resolution`
**Created**: 2026-12-14
**Status**: Draft
**Input**: Resolve Monica contacts by exact email address or phone number within a specified vault through REST, MCP, or CLI.

## User Scenarios & Testing

### User Story 1 - Resolve an email address (Priority: P1)

An authorized integration supplies an email address and learns which contacts in the selected vault use it.

**Why this priority**: An exact email lookup lets an integration associate an external record with the right Monica contact.

**Independent Test**: Look up a secondary email address using different casing and surrounding whitespace.

1. **Given** one contact has the email address in a secondary email field, **when** an authorized caller submits the address with surrounding whitespace and different casing, **then** the result is `matched` and includes that contact.
2. **Given** two active contacts share the normalized address and one stores it twice, **when** the caller resolves it, **then** the result is `ambiguous` and includes both contacts once each.
3. **Given** the address exists only on a deleted contact or in another vault, **when** the caller searches the selected vault, **then** the result is `not_found` with an empty contact list.

### User Story 2 - Resolve a phone number (Priority: P1)

An authorized caller supplies a phone number in international format or in a national format that has enough country context.

**Why this priority**: Equivalent phone formats should lead callers to the same contact without risking a match in the wrong numbering region.

**Independent Test**: Resolve an international and a national representation of a stored secondary phone number with sufficient country context, then repeat the national lookup without that context.

1. **Given** a secondary phone number and sufficient country context, **when** the caller submits an equivalent format, **then** both representations resolve to the same contact.
2. **Given** a national number whose country is ambiguous, **when** the caller submits it, **then** the channel returns a validation error before matching.
3. **Given** two active contacts have the same normalized number, **when** the caller resolves it, **then** the result is `ambiguous` and includes both contacts.

### User Story 3 - Resolve contacts from the caller's channel (Priority: P1)

A caller chooses REST, MCP, or CLI and receives equivalent results under the existing access rules.

**Why this priority**: Integrations and operators need a consistent result and permission model across entry points.

**Independent Test**: Run the same fixtures and requests through all three entry points with authorized and unauthorized identities.

1. **Given** equivalent authorized access, vault, identifier and country context, **when** each entry point resolves the identifier, **then** each yields the same status and matching contact IDs and names.
2. **Given** a caller lacks access to the selected vault, **when** the caller tries to resolve an identifier, **then** the channel denies access before lookup and reveals no contact data.
3. **Given** valid and invalid requests through each entry point, **when** the requests are processed, **then** contact data remains unchanged and raw lookup identifiers are absent from application logs.

### Edge Cases

- Blank or malformed identifiers and unsupported identifier types produce the channel's normal validation error without echoing the submitted identifier in application logs.
- Similar email addresses and partial phone numbers never count as exact matches. Email aliases and plus tags retain their literal meaning.
- Multiple relevant fields or values on the same contact produce one result for that contact.
- A stored phone value without enough context for E.164 normalization cannot contribute a match. An international number with sufficient information can resolve without an additional country hint.
- Existing contact values are eligible. Subsequent identifier edits and contact deletion or restoration must be reflected in lookups.

## Requirements

### Functional Requirements

- **FR-001**: Resolution MUST require one specified vault and enforce existing authentication, credential scopes and vault access permissions before any matching lookup. It MUST return only contacts the caller may read.
- **FR-002**: V1 MUST accept `email` and `phone`. The shared contract MUST support adding identifier types without changing its request or result shape.
- **FR-003**: The resolver MUST search all relevant email or phone values attached to readable, non-deleted contacts in the specified vault, including secondary values.
- **FR-004**: Email matching MUST trim surrounding whitespace and compare the entire address case-insensitively. Apply the same normalization to submitted and stored values.
- **FR-005**: Phone matching MUST compare complete E.164 numbers using the available unambiguous country context for submitted and stored values. Reject submitted numbers that cannot be normalized and skip stored values that cannot be normalized. Ambiguous country context MUST never be guessed.
- **FR-006**: Successful resolution MUST return `matched` for exactly one distinct contact, `ambiguous` for multiple distinct contacts, and `not_found` for zero contacts. Each matching contact appears once with its ID and display name. Return an empty array for `not_found`.
- **FR-007**: Resolution MUST be read-only. It MUST never create, merge, or update a contact.
- **FR-008**: REST MUST expose `POST /api/vaults/{vault}/contacts/resolve` with a JSON body containing `type` and `value`. The JSON result MUST contain `status` and `contacts`. Permission and validation failures follow the channel's existing conventions.
- **FR-009**: MCP and CLI MUST expose equivalent resolution capabilities and reuse the same operation as REST. Document the inputs, statuses, and applicable permission and country-context rules for all three entry points.
- **FR-010**: Resolution MUST use indexed database lookups scoped to the requested vault. Existing eligible values and subsequent contact changes MUST be reflected in lookup results.
- **FR-011**: The application MUST NOT persist resolution requests or expose raw identifiers in application logs, including validation and error paths.

#### REST contract example

Request

```json
{"type": "email", "value": "thomas@example.com"}
```

Response

```json
{"status": "matched", "contacts": [{"id": 123, "name": "Thomas Martin"}]}
```

### Key Entities

- **Vault** — The scope of a lookup and the boundary for access control.
- **Contact** — An existing record with an ID, display name and potentially multiple email and phone values.
- **Resolution request** — A transient identifier type and value submitted for a specified vault under the caller's credentials.
- **Resolution result** — A status and the list of distinct matching contacts.

## Success Criteria

### Measurable Outcomes

- **SC-001**: All exact-match acceptance fixtures produce the expected contact set and status for both identifier types, including secondary values and duplicate values on the same contact.
- **SC-002**: REST, MCP, and CLI agree on the contact set and status for every shared authorized fixture. Permission tests reveal zero contacts from unauthorized vaults.
- **SC-003**: All ambiguous-country fixtures are rejected before lookup. Equivalent phone formats with sufficient country context resolve to identical contact sets.
- **SC-004**: Privacy and side-effect checks find zero contact changes, zero retained resolution requests, and zero raw test identifiers in application logs across successful and failed requests.

## Assumptions

- Missing or conflicting country context for a national-format input is treated as a validation error, distinct from a completed lookup with zero matches.
- An identifier is a contact email or phone value, including values in custom fields of the corresponding type. Incidental text in notes or other free-text fields is outside the lookup.
- Browser extensions can consume the REST capability through existing access controls. Building an extension is outside V1.
- Fuzzy matching, name-based and AI-based resolution, external identity synchronization, automatic contact creation, and contact deduplication are outside V1.
