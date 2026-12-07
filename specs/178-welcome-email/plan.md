# Implementation Plan: Welcome email after sign up

**Branch**: `2026-12-07-welcome-email` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

## Summary

`CreateAccount` asks for one queued notification, `Welcome`, delayed by five minutes. It renders the
spec's copy in the user's locale at sending time, links to the instance's docs portal and, when
support is offered, to its support screen, and is recorded as `EmailType::Welcome`. Decisions and
their reasons are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel (current major)
**Primary Dependencies**: Laravel notifications and queue; no new package
**Storage**: none new; one enum case written to the existing emails sent table
**Testing**: PHPUnit, `Notification::fake()`, `Queue::fake()`
**Target Platform**: hosted and self hosted, same code
**Project Type**: web application (server rendered)
**Constraints**: one email per account, never before five minutes, nothing after the account is deleted
**Scale/Scope**: one notification, one enum case, one line in one action, 31 locales of copy

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass: the one call lives in `CreateAccount`. |
| II. Simplicity | Pass: no listener, no column, no template change (R1, R4, R6). |
| III. Tested | Pass: notification test and one assertion in the `CreateAccount` test. |
| IV. Laravel conventions | Pass: a delayed queued notification with `$deleteWhenMissingModels`. |
| V. Localised | Pass: every string through `__()`, translated with `monica:localize` in every locale. |
| VI, VII, VIII, IX | Not touched: no structure, no data removed, no screen. |
| X. API | Pass: nothing a person does; the email reaches the existing emails sent endpoint and tool. |
| XI. Short record | Pass: no `data-model.md` or `contracts/`, both would restate the spec. |
| Invariant: same product everywhere | Pass: sent on every instance; links point at the instance itself. |

No violation, so no complexity tracking.

## Project Structure

### Documentation

```text
specs/178-welcome-email/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
└── checklists/requirements.md
```

### Source Code

```text
app/Notifications/Welcome.php              new: the email, HasEmailType, ShouldQueueAfterCommit
app/Enums/EmailType.php                    + case Welcome = 'welcome'
app/Actions/CreateAccount.php              + notify the user, delayed five minutes
lang/*.json                                + the copy, through monica:localize
tests/Unit/Notifications/WelcomeTest.php   new
tests/Unit/Actions/CreateAccountTest.php   + the notification is sent, delayed
changelog/2026-12-07-…-welcome-email.md    new, through the changelog skill
```

**Structure decision**: existing folders only; one class per email in `app/Notifications`.

## Tests

| Layer | Proves |
| --- | --- |
| `WelcomeTest` | subject and copy rendered; guide link is the instance portal; support sentence present with its link when support is offered and absent otherwise; `emailType()` is `Welcome`; queued on `high`; `deleteWhenMissingModels` is set; renders in French with the French subject. |
| `CreateAccountTest` | `Notification::assertSentTo()` the new user with `Welcome`, delay of five minutes, once. |

The locale at sending time and the deleted user are Laravel's behaviour (research R2), proven by
the framework and not tested again here.

## Copy and translation

The English strings in the spec's Copy table are the keys. French takes the requester's wording,
with U+202F before `!` and `?` as `.claude/rules/translations.md` requires; the other locales are
written by subagents on `sonnet`, as the translations skill requires, then checked with
`php artisan monica:localize --check`.

## Definition of done

Run the `definition-of-done` skill: Pint, PHPStan, the affected tests then the full suite,
`monica:localize --check`, `reuse lint`, and the changelog entry. No API endpoint, API docs page,
MCP tool or product documentation page is added (Constitution Check, X).
