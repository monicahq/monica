# Research: The setup command waits for the database

## R1. How to ask whether the database answers

- **Decision**: `DB::connection()->getPdo()` inside a `try`. A failed attempt leaves the connection's PDO as the unresolved closure, so the next call connects again.
- **Rationale**: it asks the default connection exactly as `migrate` will, with no copy of its configuration. 5.x built a connector by hand through `ConnectionFactory`; nothing here needs that.
- **Alternatives**: `php artisan db:show` (what the entrypoint runs: a subprocess per attempt); `ConnectionFactory::createConnector()` as in 5.x (duplicates what the connection already does).

## R2. Timing

- **Decision**: 30 attempts, 2 seconds apart, through `Illuminate\Support\Sleep::for(2)->seconds()`.
- **Rationale**: the entrypoint's current numbers (spec, Assumptions). `Sleep` can be faked, so a test of the timeout takes no time.

## R3. A missing SQLite file (FR-005)

- **Decision**: catch `Illuminate\Database\SQLiteDatabaseDoesNotExistException`, `touch()` its `path`, print the path, and try again at once.
- **Rationale**: Laravel's SQLite connector throws it with the path it resolved, so the command creates the file the configuration names. 5.x did the same; its `chown www-data` is dropped, since the command runs as the user who owns `storage`.
- A path whose folder does not exist makes `touch()` fail: that error ends the command, since waiting cannot create a folder.

## R4. Where the wait sits

- **Decision**: in `handle()`, after `confirmToProceed()`, before both phases, only when `runs('deploy')` is true (FR-001, FR-004).
- **Rationale**: on a plain run the build phase already reads the cache table (`cacheStoreAnswers()`).

## R5. Proving the wait in tests

- **Timeout**: point the default connection at a MySQL connection on `127.0.0.1` port 1 (refused at once), `Sleep::fake()`, assert the failure line and `Sleep::assertSleptTimes(29)`.
- **Retry then success**: the same, with `Sleep::whenFakingSleep()` switching the default connection back to the test database after the first sleep; assert success and the migrate line.
- **SQLite file**: a default SQLite connection on a path under `sys_get_temp_dir()` that does not exist, run with `--deploy`; assert the file exists and the line naming it. Migrations then run on that empty file, which is slower but real.
- `pdo_mysql` is present locally and in CI; a refused port needs no server.

## R6. Entrypoint and docs

- `resources/docker/entrypoint.sh` loses its `until … db:show` loop and its SQLite `touch` block; `.env.docker` already sets `DB_DATABASE`, so the command creates the same file.
- `docs/portal/en/14-run-your-own-instance/3-install.md` loses the `touch database/database.sqlite` step and says the command waits up to a minute. Translated pages are not edited in this change.
