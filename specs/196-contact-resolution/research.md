# Research: Contact Resolution V1

## Source data and index

**Decision**. Derive a fixed-size, type-qualified digest on eligible `field_values` rows and index `(vault_id, resolution_key)`. Verify the full normalized value after the indexed probe.

**Rationale**. `app/Models/FieldValue.php` and `database/migrations/2026_08_11_000002_create_field_values_table.php` show typed fields use `value_string`, with the vault, owner, field, repeater row and detached state kept on the source row. The existing index includes field ID and works on raw values. A derived key can support a vault-wide match across all eligible field IDs. Keeping the key on the source row gives it the same transaction and deletion lifecycle as the value. Source verification preserves exact matching regardless of database collation or digest collisions.

**Alternatives considered**. A separate projection table adds synchronization for copies and deletes. Applying normalization in the query makes the existing raw-value index insufficient. The general search engine is meant for discovery and has different matching and synchronization semantics.

## Phone context

**Decision**. Use the existing libphonenumber dependency to parse and validate numbers and format them as E.164. An international prefix supplies its own context. A national-format request uses optional explicit ISO 3166-1 alpha-2 `country`. If there is no reliable region for an existing national-format source value, skip it. Consume explicit, durable region metadata associated with the source if available.

**Rationale**. `app/Helpers/FieldValueFormatter.php` handles international presentation. The generic phone value is currently stored as text and has no dedicated country field. UI locale, user location, and contact addresses cannot reliably identify the numbering region of a stored phone. The caller's hint applies only to the submitted value and never reinterprets stored values.

**Alternatives considered**. Guessing a default country or trying the number against multiple regions could return a contact in the wrong numbering plan. A new phone-country editing flow expands V1. Reject extension-bearing input and skip stored extension-bearing values because E.164 does not preserve an extension.

## Access and public compatibility

**Decision**. Keep the requested unversioned REST URL as an alias to a canonical `/api/v1` route. Use public UUIDs for result IDs. Apply existing read access both at vault and contact level, including the credential's sensitive-field visibility when determining whether an identifier contributes a match.

**Rationale**. `routes/api.php` registers versioned endpoints. `ContactResource` exposes public UUIDs. `ContactPagesResource` suppresses sensitive fields unless the credential can read them. Even a minimal response would disclose a sensitive field's existence if matching ignored that restriction. The API mirroring convention in `MirrorsAnApiCapability` delegates directly to the controller, so checks relied upon by the shared operation must also run on mirrored calls.

**Alternatives considered**. An unversioned-only route disconnects the public contact capability from the versioned catalogue. Internal integer IDs are inconsistent with public contact routes. An unrestricted local CLI would bypass caller identity and vault boundaries.

## Request privacy

**Decision**. Exclude the REST resolution routes and MCP resolution tool from per-call retention, including failures. Exclude request and result bodies, raw parameters, and exception context from application logging and monitoring. Keep only payload-free aggregate operational metrics.

**Rationale**. `RecordApiCall` and `RecordedCallTool` can persist details before validation, so privacy must be enforced before those writes. Check Telescope request capture, Nightwatch payload and command capture, and Sentry exception context for both REST JSON and nested MCP arguments. CLI JSON arrives on stdin so identifiers are absent from process arguments and shell command history when input is supplied interactively or piped from a protected source.

**Alternatives considered**. Removing only the `value` argument still retains a per-call resolution record. Hashing input for logging still retains request-derived data. The derived database lookup key describes existing contact fields and is independent of resolution traffic.
