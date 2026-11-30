# Tasks: Reliable account deletion

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Format**: `- [ ] ID [P] [Story] Description with path`. [P] means a different file and no unfinished dependency.

## Phase 1: Setup

- [X] T001 Install the dependencies in the working copy with `composer install`, since the worktree has no `vendor/` and no test can run without it
- [ ] T002 Confirm a MySQL test database answers with the `DB_TEST_*` variables of [quickstart.md](quickstart.md), and stop and ask when none does

## Phase 2: Foundational

- [X] T003 Create `app/Exceptions/AccountDeletionFailed.php` extending `RuntimeException`, as `app/Exceptions/ProviderUnreachable.php` does

## Phase 3: User Story 1, deleting an account always works (P1, MVP)

- [X] T004 [US1] Add a test to `tests/Unit/Actions/DestroyAccountTest.php`: an account with a vault default template, a record snapshot, an entity, and contact A with a relation field value pointing at contact B is deleted and none of it remains
- [X] T005 [US1] Extend T004 in the same file with a data provider that creates the two contacts in both orders (FR-003)
- [ ] T006 [US1] Run T004 and T005 on MySQL before any change and keep the error 1451 output as the proof that they reproduce MY-MONICA-2G
- [X] T007 [US1] In `app/Actions/DestroyAccount.php` delete the installations of the account's own listings, then `field_values`, `vault_default_templates`, `record_snapshots`, `contacts`, `entities` by `account_id` with `DB::table()` before `$this->account->delete()`, in that order, and say why in the class docblock ([research.md](research.md) R3)
- [X] T008 [US1] Add a test to `tests/Unit/Actions/DestroyAccountTest.php` comparing every foreign key whose rule is `no action` or `restrict` (from `Schema::getForeignKeys()`) with the nine of [research.md](research.md) R1
- [ ] T009 [US1] Run `tests/Unit/Actions/DestroyAccountTest.php` on SQLite and on MySQL and see it pass (SQLite passes, MySQL not run: no database to run it on)

## Phase 4: User Story 2, a failed deletion changes nothing (P1)

- [X] T010 [US2] Add a test to `tests/Unit/Actions/DestroyAccountTest.php` that makes `delete from accounts` fail with a listener on the account `deleting` event, then asserts records, API key, sessions and flags unchanged, `AccountDeletionFailed` thrown, and the original exception reported
- [X] T011 [US2] Add a test to the same file: a running subscription, a failed deletion, then a good one, with Stripe asked once and the second attempt succeeding (FR-007)
- [X] T012 [US2] In `app/Actions/DestroyAccount.php` wrap the removals of T007, the API keys, the sessions, the flags and the account in `DB::transaction`, inside a `try` that calls `report()` on any `Throwable` and throws `AccountDeletionFailed` carrying "Something went wrong, so nothing was deleted. Please try again in a moment."
- [X] T013 [P] [US2] Catch `AccountDeletionFailed` next to `ProviderUnreachable` in `app/Http/Controllers/App/Settings/Account/AccountController.php` and add a test to `tests/Feature/Controllers/App/Settings/Account/AccountControllerTest.php` that shows the sentence on the confirmation field and deletes nothing

## Phase 5: User Story 3, files go last (P1)

- [X] T014 [US3] Add tests to `tests/Unit/Actions/DestroyAccountTest.php`: every file stays on disk when the deletion fails, and when one directory cannot be removed after the commit the account is gone, nothing is thrown, the failure is reported with the account number and the disk, and the other directories are removed
- [X] T015 [US3] In `app/Actions/DestroyAccount.php` read the photo paths and the disks of files, exports, imports and support attachments before the transaction, delete them after it, and `report()` each failing directory without stopping the loop

## Phase 6: User Story 4, an administrator gets the same guarantees (P2)

- [X] T016 [US4] Add tests to `tests/Unit/Actions/DestroyAccountAsAdministratorTest.php`: a failed deletion throws `AccountDeletionFailed` with the same sentence and dispatches no administrator log, and a good one still logs
- [X] T017 [P] [US4] Catch `AccountDeletionFailed` next to `ProviderUnreachable` in `app/Http/Controllers/App/Admin/AccountController.php` and add a test to `tests/Feature/Controllers/App/Admin/AccountControllerTest.php` that shows the sentence and deletes nothing

## Phase 7: Polish

- [X] T018 Add a test to `tests/Unit/Actions/DestroyAccountTest.php` that deleting the same account twice reports no failure, and fix `app/Actions/DestroyAccount.php` if it does
- [X] T019 Run `php artisan monica:localize` and have the translations skill translate the new sentence in every locale
- [X] T020 Add the changelog entry with the `changelog` skill
- [X] T021 Run `vendor/bin/pint --dirty --format agent` and PHPStan and fix what they report
- [ ] T022 Run the quickstart on MySQL and the whole suite on SQLite, and keep both outputs (SQLite suite passes, 9222 tests; MySQL not run: no database to run it on)
- [X] T023 Run the `definition-of-done` skill
- [X] T024 Record the feature in `docs/FEATURES.md` with the feature-documentator skill (always the last task)

## Dependencies

- T001 first. T002 blocks T006, T009 and T022.
- T003 blocks T010, T012, T013, T016 and T017.
- T004, T005, T008, T010, T011, T014, T018 edit one test file and run in that order.
- T007, T012, T015 and T018 edit `app/Actions/DestroyAccount.php` and run in that order.
- US1 stands alone and is the MVP. US2 needs T007. US3 needs T012. US4 needs T012.
- T013 and T017 are the only parallel tasks, after T012.
- T019 to T024 come after every story.
