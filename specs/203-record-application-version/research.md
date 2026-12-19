# Research: Record the application version and seed only when it changes

## R1. Where the commit comes from

- **Decision**: a new `monica.commit` config key, `env('MONICA_COMMIT', readVersion(__DIR__.'/.commit', 'git rev-parse HEAD', ''))` (the empty default keeps `trim()` away from null), next to `monica.version` in `config/monica.php`.
- **Rationale**: `.github/workflows/docker.yml` and `package.yml` already write `config/.commit` (the full `GITHUB_SHA`) into every image and package, and nothing reads it yet. A checkout answers through git, as `monica.version` already does with `readVersion()`.
- **Alternatives considered**: `config/.release` (a tag, or a short hash between tags: two formats for one value); a Docker build argument (the file is already there).

## R2. The identifier and when it is unknown

- **Decision**: `config('monica.commit') ?: config('monica.version')`. It is unknown when the result is empty or `0.0.0`, the fallback `readVersion()` returns when neither a file nor git answers.
- **Rationale**: FR-006 forbids recording a value that would never change; `0.0.0` is exactly that value.

## R3. Where the identifier is stored

- **Decision**: a new table `seeded_versions` (see [data-model.md](data-model.md)), written and read with the query builder inside the command. One row is appended per successful seed; the newest row is the recorded version.
- **Rationale**: an append is one insert with no update path, and the rows double as a history of when each release reached the database. The query builder is already used this way in jobs (`app/Jobs/RecordVaultVisit.php`); a model would carry no behaviour.
- **Alternatives considered**: a case of `InstanceSettingEnum` (every case is listed and editable on the admin Configuration screen, which FR-011 forbids); a single row updated in place (an upsert for no gain); the cache (cleared by setup itself).

## R4. How the seed runs

- **Decision**: in `deploy`, after `migrate()` and before `syncSearchIndexSettings()`, call `db:seed --force` through the command's existing `artisan()` helper, then insert the row.
- **Rationale**: the seeders need the tables the migrations create; `artisan()` already prints the line and honours `-v`. An exception in a seeder propagates out of `call()` and `callSilent()`, so a failed seed stops the command before the insert (FR-005).
- **Alternatives considered**: calling `DatabaseSeeder` directly (skips the `--force` production guard the seed command applies).

## R5. Testing without the example account

- **Decision**: the tests that seed run `--deploy` in the production environment, where `DatabaseSeeder` seeds only the marketplace categories. The existing tests insert a `seeded_versions` row with the running identifier in `setUp()` so they keep not seeding.
- **Rationale**: the example account seeder writes hundreds of rows; it is not what this feature proves.

## R6. The container start script and the docs

- **Decision**: delete `php artisan db:seed --force -vvv` from `resources/docker/entrypoint.sh`. `docs/DEVELOPER_SETUP.md` says setup creates the example account on its first run; the install page of the portal says the first command also fills the reference data.
