# Quickstart: Record the application version and seed only when it changes

## Automated

```bash
php artisan test --filter=SetupApplicationCommandTest
```

Expected: every row of the state table in [data-model.md](data-model.md) passes, plus `--build` leaving `seeded_versions` untouched.

## By hand, in a checkout with a fresh SQLite database

1. `php artisan monica:setup --deploy --force`: prints `Filling the reference data`; `seeded_versions` holds one row equal to `git rev-parse HEAD`; the marketplace categories and the example account exist.
2. Run it again: prints `The reference data is already up to date for this version`; still one row.
3. `MONICA_COMMIT=abc php artisan monica:setup --deploy --force`: seeds again, a second row holds `abc`.
4. `php artisan monica:setup --build --force`: no seed line, no new row.

## Container

Start the image twice on the same volume: the first start seeds, the second prints the skip line, and `entrypoint.sh` no longer calls `db:seed`.
