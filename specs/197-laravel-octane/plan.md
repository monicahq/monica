# Implementation Plan: Serve Monica from a long lived application server

**Branch**: `197-laravel-octane` | **Date**: 2026-12-15 | **Spec**: [spec.md](spec.md)

## Summary

Install Laravel Octane, publish a fourth image, `octane-frankenphp`, that serves web requests with it, reset
the two pieces of application state that Octane does not reset, prove isolation with
Octane's fake worker, and check the image in CI. Decisions and their reasons are in
[research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13

**Primary Dependencies**: `laravel/octane` 2.x (new), FrankenPHP through `dunglas/frankenphp`

**Storage**: no change

**Testing**: PHPUnit, with Octane's `FakeWorker` and `FakeClient`

**Target Platform**: Linux container

**Project Type**: web application

**Performance Goals**: none (clarification of 2026-12-15)

**Constraints**: same limits as the apache image (research R5); no Swoole only feature (FR-011)

**Scale/Scope**: one new image, two listeners, one Caddyfile, one workflow change, one docs section

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | Pass: no user operation is added or moved |
| II. Simplicity | Pass: two small listeners, the package's defaults except no time limit and `frankenphp` as the server |
| III. Tested | Pass: isolation tests per reset state and per User Story 1 scenario (R7) |
| IV. Laravel conventions | Pass: the published `config/octane.php`, listeners declared in `config/octane.php` |
| V. Localized | Pass: no new UI string; the docs section is translated into every portal locale |
| VI, VII, VIII, IX | Not affected |
| X. API | Pass: the API and MCP behave as today (FR-004); no new capability |
| XI. Short record | `spec.md` exceeds its cap, which the pull request states, see Complexity Tracking |
| Self hosted equals hosted | Pass: the image is published for both (FR-010) |

Re-checked after design: unchanged.

## Project Structure

### Documentation (this feature)

```text
specs/197-laravel-octane/
├── plan.md
├── research.md
├── quickstart.md
└── tasks.md          (created by /speckit-tasks)
```

`data-model.md` and `contracts/` are omitted: nothing is stored and no interface is added.

### Source Code (repository root)

```text
composer.json, composer.lock             laravel/octane
config/octane.php                         published, two RequestReceived listeners added
app/Listeners/
├── ReapplyInstanceSettingsForRequest.php InstanceSettings::apply(), not discovered
└── ForgetAddressPreferences.php          Account::forgetAddressPreferences(), not discovered
app/Helpers/InstanceSettings.php          apply() also sets auth.guards.web.remember
app/Providers/AppServiceProvider.php      that line removed
resources/docker/
├── entrypoint.sh                         gate also matches octane:frankenphp
└── frankenphp/
    ├── Dockerfile
    └── Caddyfile                         Octane's stub plus trusted proxies and the trailing slash (R4)
.github/workflows/docker.yml              octane-frankenphp in the matrix, start and /up check
tests/Feature/Octane/                     isolation tests on FakeWorker
docs/portal/*/14-run-your-own-instance/3-install.md
changelog/                                one entry
```

**Structure Decision**: every path sits in an existing folder; `resources/docker/octane-frankenphp` follows
the three image folders beside it.

## Complexity Tracking

| Violation | Why Needed | Simpler Alternative Rejected Because |
| --- | --- | --- |
| `spec.md` above the 120 line cap | User Story 1 lists five isolation scenarios and FR-003 the kinds of state; both drive the tests | Cutting the scenarios removes the tests they define |
