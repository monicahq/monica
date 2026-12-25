# Quickstart: Create the default life event types with fewer queries

## 1. The tests

```bash
php artisan test --filter=CreateDefaultLifeEventTypesTest
```

Expected: every test that exists today passes unchanged, and so do the four added ones.

## 2. The accounts that use the result

```bash
php artisan test tests/Unit/Actions/{CreateAccount,AccountTransferRoundTrip,WriteAccountImportItem,RollBackAccountImport}Test.php
```

Expected: all pass.

## 3. Same rows as before (SC-003)

On a throwaway database, run the job from `main` and the job from this branch on two new accounts, then compare the ten tables of the plan by position rather than by identifier.

Expected: no difference besides `uuid`, identifiers and dates.

## 4. In the product (US1, scenario 2)

Create an account, open a contact, and record a restaurant and a medical appointment.

Expected: the forms ask for the fields and offer the choices they do on `main`.

## 5. Every database (SC-004)

The `Unit tests` workflow runs the suite on SQLite, MySQL, MariaDB and PostgreSQL.

Expected: all green.
