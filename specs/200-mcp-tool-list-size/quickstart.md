# Quickstart: checking the tool list size

Caps are in [spec.md](./spec.md); how they are measured is in [research.md](./research.md) R1, R3 and R4.

## 1. The size test

```bash
php artisan test --filter=McpToolListSizeTest
```

Expected before the change: fails, reporting about 292 KB for the full list and about 250 KB for an ordinary account,
with the five largest tools. Expected after: passes.

## 2. Nothing else moved

```bash
php artisan test tests/Feature/Mcp tests/Unit/Mcp
```

Expected: green, `McpCatalogueTest` included (every tool still offered, hints declared, id parameters name their tool).

## 3. Schemas unchanged apart from text

Dump every tool's `inputSchema` with all `description` keys removed, on `main` and on this branch, and diff:

```bash
php artisan tinker --execute='...'   # write tool name => schema without descriptions to a JSON file
diff main.json branch.json
```

Expected: no difference (FR-005).

## 4. An assistant still gets it right

Serve this branch locally, point the plugin at it, and run the review cases in the plugin repository
(`docs/review-cases.json`). Expected: every case that passes against `main` still passes (SC-003).

## 5. Gates

```bash
vendor/bin/pint --test && vendor/bin/phpstan analyse && php artisan monica:localize
```

Expected: clean, and `monica:localize` reports no new string.
