# Quickstart: The setup command waits for the database

## 1. The tests

```bash
php artisan test --filter=SetupApplicationCommandTest
```

Expected: the timeout, the retry and the SQLite file tests pass, with no real sleep.

## 2. A database that starts late (US1, scenario 1)

```bash
docker compose stop mariadb
(sleep 10 && docker compose start mariadb) &
DB_CONNECTION=mariadb php artisan monica:setup --deploy --force
```

Expected: one line saying the command waits, then the migrate line, then success.

## 3. A database that never answers (scenario 3)

```bash
DB_CONNECTION=mariadb DB_PORT=1 php artisan monica:setup --deploy --force; echo $?
```

Expected: after about 60 seconds, the last connection error and exit status 1.

## 4. A missing SQLite file (FR-005)

```bash
DB_CONNECTION=sqlite DB_DATABASE=$PWD/storage/quickstart.sqlite php artisan monica:setup --deploy --force
```

Expected: a line naming `storage/quickstart.sqlite`, then the migrations run on it. Delete the file afterwards.

## 5. `--build` alone (FR-004)

```bash
DB_CONNECTION=mariadb DB_PORT=1 php artisan monica:setup --build --force
```

Expected: no wait line, success.
