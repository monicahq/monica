# Implementation Plan: Thank you email after paying for full access

**Branch**: `2026-12-07-paid-access-thank-you` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

## Summary

`AccessUnlocked`, already sent once per confirmed payment by `RecordSubscription` and `SettleOrder`,
is rewritten to open with the requester's thanks and close with the support sentence and a warm sign
off, keeping the facts it carries today. `RestoreAccess` passes `restored: true` and keeps today's
copy, so nobody is thanked for a payment they did not make. Decisions are in
[research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel (current major)
**Primary Dependencies**: Laravel notifications; no new package
**Storage**: none
**Testing**: PHPUnit, `Notification::fake()`
**Target Platform**: any instance with Stripe configured; an instance without billing never sends it
**Project Type**: web application (server rendered)
**Constraints**: one email per confirmed payment (already guaranteed, research R1); no thanks on a restore
**Scale/Scope**: one notification rewritten, one argument in one action, 31 locales of copy

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass: when to send stays in `RecordSubscription`, `SettleOrder` and `RestoreAccess`. |
| II. Simplicity | Pass: no new trigger, notification, enum case or column (R1, R2, R3). |
| III. Tested | Pass: `AccessUnlockedTest` grows; `RestoreAccessTest` asserts `restored`. |
| IV. Laravel conventions | Pass: a queued notification, as today. |
| V. Localised | Pass: every string through `__()`, translated with `monica:localize` in every locale. |
| VI, VII, VIII, IX | Not touched: no structure, no data, no screen. |
| X. API | Pass: nothing a person does; the email already reaches the emails sent endpoint and tool. |
| XI. Short record | Pass: no `data-model.md` or `contracts/`; there is no data and no interface. |
| Invariant: same product everywhere | Pass: no plan or deployment is read. |

No violation, so no complexity tracking.

## Project Structure

### Documentation

```text
specs/179-paid-access-thank-you/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
└── checklists/requirements.md
```

### Source Code

```text
app/Notifications/AccessUnlocked.php              + restored flag; new subject, greeting, thanks, support, sign off
app/Actions/RestoreAccess.php                     pass restored: true
lang/*.json                                       + the new strings, through monica:localize
tests/Unit/Notifications/AccessUnlockedTest.php   + copy, support present and absent, restored keeps the old copy
tests/Unit/Actions/RestoreAccessTest.php          the notification sent is restored
changelog/2026-12-07-…-paid-access-thank-you.md   new, through the changelog skill
```

`RecordSubscription` and `SettleOrder` do not change: they keep `restored` at its default.

**Structure decision**: existing files only.

## Tests

| Layer | Proves |
| --- | --- |
| `AccessUnlockedTest` | the thank you subject and the thanks for `Subscription` and `Lifetime`; the billing button stays; the support sentence and its link when support is offered, absent otherwise; with `restored: true`, the old subject and no thanks; renders in French with the French subject. |
| `RestoreAccessTest` | the `AccessUnlocked` sent has `restored` true. |

`RecordSubscriptionTest` and `SettleOrderTest` already prove the email is sent once per payment and
not for a duplicate subscription; they need no change. Feature tests asserting the old subject, if
any, are rewritten to the new one.

## Copy and translation

The English strings in the spec's Copy table are the keys. French takes the requester's wording;
the other locales are written by subagents on `sonnet`, as the translations skill requires, then
checked with `php artisan monica:localize --check`.

## Definition of done

Run the `definition-of-done` skill: Pint, PHPStan, the affected tests then the full suite,
`monica:localize --check`, `reuse lint`, and the changelog entry. No API endpoint, API docs page,
MCP tool or product documentation page is added (Constitution Check, X).
