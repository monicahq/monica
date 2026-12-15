# Implementation Plan: Contact Resolution V1

**Branch**: `codex/contact-resolution` | **Date**: 2026-12-14 | **Spec**: [Contact Resolution V1](spec.md)

## Summary

Resolve exact email and phone identifiers within one authorized vault. Add a shared read action backed by a derived index on typed contact field values. REST and MCP use the API controller. The CLI calls REST with a scoped credential. All three surfaces return the same status and public contact references.

## Technical Context

| Area | Design |
| --- | --- |
| Runtime | PHP 8.4, Laravel 13, Laravel MCP, existing libphonenumber lite dependency |
| Storage | Existing relational source rows and a nullable derived key. Exercise SQLite, MySQL, MariaDB and PostgreSQL in CI. |
| Testing | PHPUnit action, API, MCP and command coverage, migration and lifecycle tests, and query plan checks against representative vault data |
| Performance | An indexed equality probe scoped to the authorized vault, followed by matching-row joins. Query work must not scale with unrelated contacts or unrelated vaults. |
| Privacy | Read-only operation with no retained call record or request payload. Existing hosted throttling and credential restrictions apply. |
| Scope | Two identifier types, three entry points, public documentation, and a backfill for existing values |

## Constitution Check

| Gate | Pre-research | Post-design |
| --- | --- | --- |
| I, II, IV. Shared action, simple design and repository conventions | Pass | Pass. One action owns authorization and matching. Use the existing field storage and API mirroring convention. |
| III. Tests before merge | Pass | Pass. Cover transport parity, backfill, lookup plans, field lifecycle, access and privacy. Run CI on the supported engines. |
| V, IX. Localized, safe and accessible behavior | Pass | Pass. Use translatable validation and command errors, stable machine-readable output, and no UI changes. |
| VI, VII, VIII. Preserve records and histories | Pass | Pass. Only derived metadata is backfilled. Published structures, contact content and record history are unaffected by resolution. |
| X. API and MCP parity | Pass | Pass. A canonical versioned API route and the explicitly requested alias share one controller and policy. MCP mirrors the canonical route. Resolution reads records and emits no mutation webhook. |
| XI. Documentation and merge gates | Pass | Pass. Update product spec, human docs, API catalogue and MCP catalogue. Run localization, Pint, PHPStan and CI during implementation. |

## Project Structure

### Documentation

- [Research decisions](research.md)
- [Data model and lifecycle](data-model.md)
- [REST, MCP and CLI contracts](contracts/contact-resolution.md)
- [End-to-end validation](quickstart.md)

### Source Code

| Existing location | Implementation responsibility |
| --- | --- |
| `app/Actions/`, `app/Helpers/` | Shared lookup and identifier normalization, integrated with existing field-value write paths |
| `app/Models/FieldValue.php`, `database/migrations/` | Derived key, composite index, and bounded backfill |
| `routes/api.php`, `app/Http/Controllers/Api/` | Authenticated routes, validation and minimal response |
| `app/Mcp/Tools/`, `app/Mcp/Servers/`, `app/ViewModels/Docs/` | Read-only tool, privacy exemption and public catalogue |
| `app/Console/Commands/` | Token-authenticated command with JSON input on stdin |
| `app/Http/Middleware/`, `config/` | Route-scoped exclusion from call retention and transport telemetry capture |
| `tests/`, `resources/docs/api/06-contacts.php`, `docs/portal/en/`, `spec/` | Regression coverage, public documentation and durable product description |

## Delivery Order

1. Add normalization, derived key maintenance, backfill and query verification.
2. Implement the shared action and API routes with authorization, sensitive-field filtering and privacy protections.
3. Add MCP and CLI adapters with contract parity and capture exemptions.
4. Publish documentation and verify legacy values, lifecycle changes, permission boundaries, transport parity and supported engines before release.
