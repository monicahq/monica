# Tasks: Sentry metrics and profiling

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)

## Phase 1: Setup

- [X] T001 Install the dependencies in the working copy with `composer install --quiet` when `vendor/` is missing, since no test runs without it

## Phase 2: Foundational

- [X] T002 Create `app/Enums/MeasurementEnum.php` with the six cases and metric names of [research.md](research.md) R3
- [X] T003 Write `tests/Unit/Helpers/MeasurementTest.php`: nothing is collected without an address, a count inside a rolled back transaction is not collected, a count inside a committed one is, an enum attribute is collected as its backing value, and with the fake off a hub that throws does not make `count()` throw
- [X] T004 Create `app/Helpers/Measurement.php` with `count()`, `fake()` and `counted()` as the Design of [plan.md](plan.md) says, and see T003 pass
- [X] T005 In `tests/TestCase.php` `setUp()`, call `Measurement::fake()` and set `sentry.dsn` to a placeholder address, then run the whole suite to see nothing else changed

## Phase 3: User Story 1, see what the instance is doing (P1)

**Independent test**: each task below asserts, in the test it names, one collected unit with its attributes.

- [X] T006 [P] [US1] Add a promoted `method` string to `app/Actions/CreateAccount.php`, count `AccountCreated` with it, and assert it in `tests/Unit/Actions/CreateAccountTest.php`
- [X] T007 [US1] (Done instead by deriving the method inside `CreateAccount`, so no caller changed.) Pass `method` from the four callers of T006: `password` in `app/Http/Controllers/App/Auth/RegistrationController.php` and `app/Http/Controllers/Api/Auth/RegistrationController.php`, `passkey` in `app/Http/Controllers/App/Auth/RegistrationPasskeyController.php`, `provider` in `app/Actions/CreateAccountFromProvider.php`
- [X] T008 [P] [US1] Add `byAdministrator: bool = false` to `app/Actions/DestroyAccount.php`, count `AccountDeleted` with `requested_by` after the deletion commits, and assert in `tests/Unit/Actions/DestroyAccountTest.php` that a good deletion counts one unit and a failed one counts none
- [X] T009 [US1] Pass `byAdministrator: true` in `app/Actions/DestroyAccountAsAdministrator.php` and assert `requested_by: administrator` in `tests/Unit/Actions/DestroyAccountAsAdministratorTest.php`
- [X] T010 [P] [US1] In `app/Actions/AttemptLogin.php` count `SignIn` with `method: password`: `refused` in `fail()` and at the lockout, `accepted` after a good attempt unless the call is not stateless and the user uses a second factor; assert the three cases in `tests/Unit/Actions/AttemptLoginTest.php`
- [X] T011 [P] [US1] In `app/Actions/ConsumeMagicLink.php` count `SignIn` with `method: email_link`: `refused` at both refusals, `accepted` in the branch where no second factor is pending; assert in `tests/Unit/Actions/ConsumeMagicLinkTest.php`
- [X] T012 [P] [US1] In `app/Actions/SignInWithProvider.php` count `SignIn` with `method: provider`: `refused` at each of its four refusals, `accepted` in the branch where no second factor is pending; assert in `tests/Unit/Actions/SignInWithProviderTest.php`
- [X] T013 [P] [US1] Count `SignIn` with `method: passkey`, `accepted` in `app/Listeners/HandlePasskeyLogin.php` and `refused` in `app/Actions/RefusePasskeyLogin.php`; assert in `tests/Unit/Listeners/HandlePasskeyLoginTest.php` and `tests/Unit/Actions/RefusePasskeyLoginTest.php`
- [X] T014 [P] [US1] In `app/Http/Controllers/App/Auth/TwoFactorChallengeController.php` count `SignIn` `accepted` in `signIn()` and `refused` on a wrong code, with the method kept in the session or `password` when none is kept; assert in `tests/Feature/Controllers/App/Auth/TwoFactorChallengeControllerTest.php`
- [X] T015 [P] [US1] In `app/Listeners/RecordEmailSent.php` count `EmailSent` for every email on the mail channel, with its `EmailType` value or `other`, before the `HasEmailType` check; assert both in `tests/Unit/Listeners/RecordEmailSentTest.php`
- [X] T016 [P] [US1] In `app/Mcp/Servers/RecordedCallTool.php` count `McpToolCalled` at every exit with the tool name and the `McpCallResultEnum` value, sending `unknown` when no tool matched, whether or not a row was opened; assert a good call, a refused call and an unknown name in `tests/Feature/Mcp/McpCallRecordingTest.php`
- [X] T017 [P] [US1] In `app/Jobs/BuildAccountExport.php` count `DataTransferred` with `kind: account_export`, `succeeded` at `Ready` and `failed` at `Failed`; assert in `tests/Unit/Jobs/BuildAccountExportTest.php`
- [X] T018 [P] [US1] Count `DataTransferred` with `kind: account_import`, `succeeded` in `app/Jobs/WriteAccountImportBatch.php` at `Completed` and `refused` in `app/Jobs/ReadAccountImport.php` at `Refused`; assert in `tests/Unit/Jobs/WriteAccountImportBatchTest.php` and `tests/Unit/Jobs/ReadAccountImportTest.php`
- [X] T019 [P] [US1] Count `DataTransferred` with `kind: vcard_export` and `succeeded`, once in `app/Actions/ExportContactVCard.php` and once per card in `app/Actions/ExportGroupVCard.php`; assert in `tests/Unit/Actions/ExportContactVCardTest.php` and `tests/Unit/Actions/ExportGroupVCardTest.php`
- [X] T020 [US1] Grep `Measurement::count(` across `app/` and check every attribute value against [research.md](research.md) R3: none is an identifier, an address or text somebody wrote (FR-003)

## Phase 4: User Story 2, find where a slow request spends its time (P2)

**Independent test**: the image builds and `php -m` inside it lists `excimer`.

- [X] T021 [US2] In `Dockerfile`, add `pecl install excimer;` after the redis line and `excimer` to the `docker-php-ext-enable` list
- [X] T022 [US2] (Checked on the `php:8.4-apache` base image, not a full build.) Build the image and run `php -m` in it to see `excimer`, or say that no Docker was available to check

## Phase 5: User Story 3, the documentation says how to turn both on (P3)

**Independent test**: the page names the six measurements and the four settings.

- [X] T023 [P] [US3] Add `SENTRY_LARAVEL_DSN`, `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` and `SENTRY_ENABLE_METRICS` to `.env.example`, each empty, under one comment line
- [X] T024 [US3] Write the monitoring page under `docs/portal/en` with the `writer` skill, as `hosting.monitoring` of `docs/portal/ROADMAP.md`: the six measurements and their attributes, the four settings, that a profiling share needs a tracing share and the Excimer extension, and that nothing personal leaves the instance

## Phase 6: Polish

- [X] T025 Run `vendor/bin/pint --dirty --format agent` and PHPStan and fix what they report
- [X] T026 Run `PAO_DISABLE=1 php artisan test --parallel --compact` and keep the output
- [ ] T027 (No Sentry project available.) Run the "By hand" part of [quickstart.md](quickstart.md) against a Sentry project, or say that none was available (SC-004, SC-005)
- [X] T028 Run the `definition-of-done` skill
- [X] T029 Record the feature in `docs/FEATURES.md` with the feature-documentator skill (always the last task)

## Dependencies

- T001 first. T002 blocks T003. T003 blocks T004. T004 blocks T005. T005 blocks every task of US1.
- US1 is the MVP. US2 and US3 need nothing from US1 or from each other, except that T024 names what T006 to T019 built.
- T006 blocks T007. T008 blocks T009.
- T006, T008 and T010 to T019 touch different files and run in parallel after T005.
- T020 comes after T006 to T019.
- T021 blocks T022. T023 is parallel with everything.
- T025 to T029 come after every story, in that order.
