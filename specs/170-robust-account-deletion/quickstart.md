# Quickstart: prove the deletion on MySQL

The failure of MY-MONICA-2G only happens on MySQL ([research.md](research.md) R1), so the new tests
must be run there, not only on the default SQLite.

## Prerequisites

- A MySQL database for tests and these variables, as `config/database.php` describes for the
  `testing` connection: `DB_TEST_DRIVER=mysql`, `DB_TEST_DATABASE`, `DB_TEST_HOST`, `DB_TEST_USERNAME`,
  `DB_TEST_PASSWORD`.
- Dependencies installed in the working copy (`composer install`).

## Steps

1. Before the change, run the new data shape against the old action and see it fail:

   ```bash
   DB_TEST_DRIVER=mysql php artisan test --compact tests/Unit/Actions/DestroyAccountTest.php
   ```

   Expected: the test with a vault default and linked contacts fails with error 1451.

2. After the change, run the same file, then the controllers and the administrator action:

   ```bash
   DB_TEST_DRIVER=mysql php artisan test --compact tests/Unit/Actions tests/Feature/Controllers/App
   ```

   Expected: all green, including the failure cases.

3. Run the same files without the variable (SQLite). Expected: green too. CI runs all three.

## What a pass shows

An account holding linked contacts, entities, snapshots and a vault default is deleted. A deletion
made to fail leaves the account, its files, keys, sessions and flags as they were, and the person
reads that nothing was deleted.
