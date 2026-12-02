# Implementation Plan: Reliable account deletion

**Branch**: `2026-11-29-robust-account-deletion` | **Date**: 2026-11-29 | **Spec**: [spec.md](spec.md)

## Summary

Reorder `DestroyAccount` so that everything in the database is removed in one transaction, with the
records that block the cascade removed first and explicitly, and everything outside the database
(Stripe first, files last) kept out of it. A failure becomes a message to the person and a report to
the people who run the instance. The causes and the decisions are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel major.

**Primary Dependencies**: Laravel, Cashier (Stripe), Pennant. No new dependency.

**Storage**: SQLite, MySQL and PostgreSQL, all three in CI (`tests.yml`). The fix is a query builder
delete by `account_id`, portable on all three. No migration.

**Testing**: PHPUnit, `RefreshDatabase`. The failing case needs MySQL, so the CI mysql job is the proof.

## Constitution Check

I, II, III, IV and V pass: the change is inside the action, as five ordered deletes and one
transaction, with tests and one new translated sentence. VI and VIII are the reason for the approach:
a cascade in a migration would weaken the keys that protect records from a deleted version
([research.md](research.md) R2). X is unchanged: account deletion has no API, as
`specs/166-admin-account-deletion` decided. XI: `data-model.md` and `contracts/` are omitted, since
there is no new data and no new interface.

No violation, so no complexity tracking.

## Project Structure

```text
app/Actions/DestroyAccount.php                          # reordered, transaction, reports
app/Actions/DestroyAccountAsAdministrator.php           # lets the new exception through unchanged
app/Exceptions/AccountDeletionFailed.php                # new
app/Http/Controllers/App/Settings/Account/AccountController.php   # catches it
app/Http/Controllers/App/Admin/AccountController.php              # catches it
lang/*.json                                             # one new sentence, by monica:localize
tests/Unit/Actions/DestroyAccountTest.php               # new cases
tests/Unit/Actions/DestroyAccountAsAdministratorTest.php          # one new case
tests/Feature/Controllers/App/Settings/Account/AccountControllerTest.php  # one new case
tests/Feature/Controllers/App/Admin/AccountControllerTest.php             # one new case
changelog entry                                         # the `changelog` skill
```

**Structure Decision**: existing folders only. The test paths are the ones the controllers' tests
already use. Confirm each before editing it.

## Design

`execute()` runs, in this order:

1. `stopTheSubscription()`, unchanged.
2. Read what leaves the disk: the photo variant paths, and the disks of the account's files, exports,
   imports and support attachments. Nothing is deleted yet.
3. `DB::transaction`, inside a `try` that turns any `Throwable` into `report($exception)` and
   `throw new AccountDeletionFailed(...)`:
   1. delete `field_values`, `vault_default_templates`, `record_snapshots`, `contacts`, `entities`
      for the account with `DB::table()`, in that order;
   2. delete the API keys and the sessions, and forget the flags;
   3. `$this->account->delete()`.
4. After the commit, delete the photo variants and the file directories read in step 2. Each failure
   is `report()`ed with the account number and the disk, and the loop goes on.

`ProviderUnreachable` is thrown before step 2 and is untouched. The class docblock says why the five
tables come first, in two sentences.

`AccountDeletionFailed` carries the sentence "Something went wrong, so nothing was deleted. Please try
again in a moment." Both controllers catch it with `ProviderUnreachable` and answer as they already do:
`back()->withErrors()` on the confirmation field. `DestroyAccountAsAdministrator` rewraps
`ProviderUnreachable` in admin wording and lets the new exception through, so the words are the same
for both (FR-008). Its `log()` runs after `destroy()` and so never runs on a failure.

## Tests

| Test | Proves |
| --- | --- |
| An account with a contact pointing at another contact, an entity, a snapshot and a vault default | Deleted, nothing left (US1). Fails on MySQL today. |
| The same, with the contacts created in both orders | The order of removal does not matter (FR-003) |
| A deletion made to fail inside the transaction | Everything unchanged, the failure reported, `AccountDeletionFailed` thrown (US2, US3, FR-004, FR-005, FR-008, FR-010) |
| A failed deletion, then a good one, with a running subscription | Stripe asked once, the second succeeds (US2.2, FR-007) |
| A file that cannot be removed after the commit | Account gone, no exception, file reported, other files removed (FR-009) |
| A second deletion of the same account | No failure (edge cases) |
| The list of keys with no delete rule | Equals the nine in [research.md](research.md) R1 (R6) |
| Administrator: success and failure | Logged on success, not logged on failure (US4) |
| Both controllers: a failure | The form shows the sentence, nothing deleted |

The failure is injected with a listener on the account's `deleting` model event that throws, removed
at the end of the test. Factories for the field value, the snapshot and the vault default are checked
first and added where missing. Per `.claude/rules/testing.md`, the action tests own the rules and each
controller keeps one refusal test.

## Done

The `definition-of-done` skill before the commit. No API endpoint, MCP tool or documentation page:
nobody can do anything new.
