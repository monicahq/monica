# Quickstart: Integration activity

Each step names the spec item it proves. Data from The Office.

## Automated

```bash
composer test:parallel
php artisan test --compact --filter=Integration
vendor/bin/phpstan analyse --memory-limit=2G
php artisan monica:localize --check
```

The migration of R10 and the backfill of R9 run on SQLite, MySQL, MariaDB and PostgreSQL in CI (FR-049).

## By hand, on a local instance

1. Create an API key “Beet farm sync” for Dwight. `PUT /api/v1/vaults/{vault}/contacts/{contact}` renaming Mose. The journal reads source API, detail “Beet farm sync” (US1). The response carries `X-Request-Id`.
2. `GET /api/v1/integration-calls/{that id}`: protocol `rest`, operation `update`, result `succeeded`, status 200, its `logs` list the rename (US6, US7).
3. Send `QUERY /api/v1/vaults` with a body; the entry reads `read` (US2).
4. Send a `POST` with an empty name: result `invalid_parameters`, status 422, `error.fields` names `name`, no value stored (US2, US5).
5. Ask for a contact of Michael’s account with Dwight’s key: `refused`, 404, no vault or subject named.
6. Exceed the rate limit: the 429s are recorded as `refused` (R2).
7. Sign in on the mobile app twice (two device names): Security shows two connections; renew one token, the next request keeps its connection (US4).
8. Through the MCP server, call `update-contact-name`: one entry, protocol `mcp`, none `rest`; journal source MCP (FR-026).
9. Call `create-life-event` with a sensitive field and a free text note: `parameters` keeps only identifiers (US5).
10. Delete the contact permanently from the trash: its entries read “a deleted record” (FR-033).
11. Turn `mcp-server` off for the account: **View integration activity** still opens and lists the REST entries; `/api/v1/mcp-calls` answers not found (FR-042, FR-046).
12. Revoke the key: its entries keep “Beet farm sync”, marked no longer connected (US3).
13. Set `MONICA_MCP_CALL_RETENTION_IN_DAYS=1` only, run `php artisan model:prune`: entries older than a day go, journal entries stay (FR-038, FR-037).
14. Make the `integration_calls` table unwritable: a REST request answers 503 and is reported (R12).
