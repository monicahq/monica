# Implementation Plan: Sentry metrics and profiling

**Branch**: `2026-12-01-sentry-metrics-profiling` | **Date**: 2026-12-01 | **Spec**: [spec.md](spec.md)

## Summary

One helper records a count in Sentry, and six places in the application call it. Profiling needs no
application code: the settings already exist, and the image gains the profiler extension. The
decisions are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel major.

**Primary Dependencies**: `sentry/sentry-laravel` 4.31, already installed. No new dependency.

**Storage**: none. No migration.

**Testing**: PHPUnit. `Measurement::fake()` replaces only the send, so no test reaches Sentry.

**Constraints**: recording never fails or alters what it observes (FR-006), and carries no personal data (FR-003).

**Scale/Scope**: one helper, one enum, about fourteen call sites, two lines of `Dockerfile`, one documentation page.

## Constitution Check

| Principle | Result |
| --- | --- |
| I. Actions hold the logic | Pass. Each count sits in the action, the job or the listener that does the thing, never in a controller, except the second factor challenge, which signs the person in itself today. |
| II. Simplicity | Pass. One static helper, justified in [research.md](research.md) R2 by four rules it keeps out of fourteen sites. |
| III. Tested | Pass. The helper has its own test, and each site asserts its count inside the test that already covers it. |
| IV. Laravel conventions | Pass. `DB::afterCommit()`, config read through `config()`. |
| V. Localized | Not concerned. No copy reaches a reader. |
| VI, VII, VIII | Not concerned. No record, template or deletion behaviour changes. |
| IX. Accessible | Not concerned. No screen changes. |
| X. Through the API | Not concerned. Nothing a person can do is added. |
| XI. Short record | Pass. `data-model.md` and `contracts/` are omitted: no data and no interface. |

No violation to justify.

## Project Structure

```text
app/Enums/MeasurementEnum.php                 # new: the six names
app/Helpers/Measurement.php                   # new: count(), fake(), counted()
app/Actions/CreateAccount.php                 # method parameter, count
app/Actions/CreateAccountFromProvider.php     # passes the method
app/Http/Controllers/App/Auth/RegistrationController.php          # passes the method
app/Http/Controllers/App/Auth/RegistrationPasskeyController.php   # passes the method
app/Http/Controllers/Api/Auth/RegistrationController.php          # passes the method
app/Actions/DestroyAccount.php                # byAdministrator parameter, count
app/Actions/DestroyAccountAsAdministrator.php # passes true
app/Actions/AttemptLogin.php                  # sign-in counts
app/Actions/ConsumeMagicLink.php              # sign-in counts
app/Actions/SignInWithProvider.php            # sign-in counts
app/Actions/RefusePasskeyLogin.php            # refused count
app/Listeners/HandlePasskeyLogin.php          # accepted count
app/Http/Controllers/App/Auth/TwoFactorChallengeController.php    # accepted and refused counts
app/Listeners/RecordEmailSent.php             # email count
app/Mcp/Servers/RecordedCallTool.php          # tool call count
app/Jobs/BuildAccountExport.php               # export counts
app/Jobs/WriteAccountImportBatch.php, ReadAccountImport.php   # import counts
app/Actions/ExportContactVCard.php, ExportGroupVCard.php      # vCard export counts
Dockerfile                                    # excimer
.env.example                                  # four Sentry keys
docs/portal/en/...                            # the monitoring page, placed by the writer skill
tests/Unit/Helpers/MeasurementTest.php        # new
tests/...                                     # one assertion added to each existing test of a site above
```

## Design

1. `MeasurementEnum`: six string cases, the metric names of [research.md](research.md) R3.
2. `Measurement::count()`:
   1. return when `config('sentry.dsn')` is empty;
   2. inside `DB::afterCommit()`: when faking, append to the collected list, otherwise call
      `\Sentry\traceMetrics()->count()` in a `try` that drops any `Throwable`.
   Attribute values are given as backed enums or strings, and the helper sends the backing value.
3. Each site of R4 gains one `Measurement::count(...)` line. An outcome is a literal at the branch that knows it, so no site compares or maps anything.
4. `RecordedCallTool` sends `unknown` when no tool matched the name.
5. `Dockerfile`: install and enable Excimer with the other PECL extensions.
6. `.env.example` and the monitoring page, per R6.

## Tests

| Test | Proves |
| --- | --- |
| `MeasurementTest` | nothing is recorded without an address; a count inside a rolled back transaction is not recorded; a failing SDK call does not throw; the enum value of an attribute is what is sent |
| each action, job and listener test of R4 | doing the thing records one unit with its attributes, and a refusal records the refused outcome or nothing, as FR-001 says |
| `RecordedCallTool` test | a name that matches no tool is recorded as `unknown` |

`tests/TestCase.php` calls `Measurement::fake()` and sets a placeholder address in `setUp()`, so no
test reaches Sentry and every site test still goes through the address check and the commit. The
"failing SDK call" case of `MeasurementTest` turns the fake off and binds a hub that throws. SC-004
and SC-005 are checked by hand with [quickstart.md](quickstart.md).

## Complexity Tracking

None.
