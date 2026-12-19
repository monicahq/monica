# Data model: Record the application version and seed only when it changes

## `seeded_versions` (new table, no model)

One row per successful seed made by `monica:setup`. The row with the highest `id` is the recorded version.

| Column | Type | Comment |
| --- | --- | --- |
| `id` | `id()` | primary key |
| `version` | `string` | the commit, or the release when no commit is known, whose reference data was seeded |
| `created_at`, `updated_at` | `timestamps()` | when the seed finished |

- No foreign key: the value belongs to the instance, not to an account.
- No index beyond the primary key: the table holds one row per release an instance has run.
- Written only by `SetupApplicationCommand`; never read by a screen, the API or the MCP server.

## State

| Recorded (newest row) | Running identifier | Setup, database steps |
| --- | --- | --- |
| none | known | seed, then insert |
| X | X | skip, say so |
| X | Y | seed, then insert Y |
| any | unknown (empty or `0.0.0`) | seed, insert nothing |
