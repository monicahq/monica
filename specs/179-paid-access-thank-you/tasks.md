# Tasks: Thank you email after paying for full access

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III; each test task comes before the code it proves.

## Phase 1: Setup

- [X] T001 Create branch `2026-12-07-paid-access-thank-you` from an up to date `main`, carrying specs/179-paid-access-thank-you/

## Phase 2: User Story 1 - Be thanked after paying (P1) MVP

**Goal**: the email sent on a new subscription or a lifetime purchase carries the thanks, the facts it carries today, the support sentence and the sign off; a restore keeps today's copy.
**Independent test**: render `AccessUnlocked` for `Subscription`, `Lifetime` and `restored: true`, and assert what `RestoreAccess` sends.

- [X] T002 [US1] Extend tests/Unit/Notifications/AccessUnlockedTest.php: for `AccessKindEnum::Subscription` and `AccessKindEnum::Lifetime`, the subject is “Thank you for supporting :app!” with the app name, the greeting is “Hello,”, the rendered body (`render()` cast to string) holds paragraphs 1 and 2 of the spec's Copy table, the kind's sentence, the billing `actionUrl`, the outro “Thank you for being part of the journey,” and the salutation “The :app team”, and the receipt panel stays
- [X] T003 [US1] Add to tests/Unit/Notifications/AccessUnlockedTest.php: with support offered (`monica.support_enabled` true and an active administrator, as `WelcomeTest` sets it up) the body holds the support sentence and `route('support.requests.new')`; with support off it holds neither
- [X] T004 [US1] Add to tests/Unit/Notifications/AccessUnlockedTest.php: with `restored: true` the subject is “Your :app account now has full access”, the greeting is “Full access is yours”, and the body holds none of the thanks, the support sentence or the sign off
- [X] T005 [US1] Rewrite app/Notifications/AccessUnlocked.php: add a promoted `public readonly bool $restored = false` after `$kind`; when restored, build today's message unchanged; otherwise build it in the order of research R2, with `:app` from `config('app.name')` and the support sentence only when `SupportAvailability::isOffered()`
- [X] T006 [US1] In tests/Unit/Actions/RestoreAccessTest.php, change the `assertSentToTimes` assertions to also check the notification has `restored` true (closure on `Notification::assertSentTo`)
- [X] T007 [US1] In app/Actions/RestoreAccess.php `notify()`, pass `restored: true` (research R3)
- [X] T008 [US1] Run tests/Unit/Actions/RecordSubscriptionTest.php, tests/Unit/Actions/SettleOrderTest.php, tests/Unit/Listeners/HandleStripeEventTest.php and tests/Feature/Webhooks/StripeWebhookTest.php, and rewrite any assertion on the old subject or greeting to the new one

## Phase 3: User Story 2 - Read it in my own language (P1)

**Goal**: the email reads in every shipped locale.
**Independent test**: `monica:localize --check` passes and the French rendering matches the spec.

- [X] T009 [US2] Run `php artisan monica:localize` and write the French values in lang/fr_FR.json from the spec's Copy table: typographic apostrophe, U+00A0 before `:`, U+202F before `!` and `?` (.claude/rules/translations.md)
- [X] T010 [US2] Translate the new strings in every other locale through the translations skill, subagents on `sonnet`, following the glossary
- [X] T011 [US2] Add a test to tests/Unit/Notifications/AccessUnlockedTest.php: for a user whose locale is `fr_FR`, the notification sent through `Notification::fake()` renders “Merci de soutenir” in the subject
- [X] T012 [US2] Run `php artisan monica:localize --check` and correct what it reports in lang/*.json

## Phase 4: Polish

- [X] T013 [P] Write the changelog entry through the changelog skill in changelog/: people who pay are now thanked in the email confirming their access
- [X] T014 Run the definition-of-done skill: `vendor/bin/pint --dirty --format agent`, PHPStan, the affected test files, then the full suite, `reuse lint`
- [ ] T015 Walk quickstart.md by hand and record anything it could not confirm

## Dependencies

- T001 first. T002 to T004 before T005. T006 before T007. T008 after T005.
- Phase 3 needs every string final, so it follows T005.
- T013 can run any time after T005; T014 and T015 come last.

## Parallel opportunities

- T006 and T007 (RestoreAccess) can run beside T002 to T005 (AccessUnlocked): different files.
- T010's locale batches run in parallel subagents.

## Implementation strategy

MVP is Phase 2 alone: the email carries the thanks in English, and every other locale falls back to
the English source until Phase 3. Both phases ship in the same pull request.
