# Tasks: Welcome email after sign up

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III; each test task comes before the code it proves.

## Phase 1: Setup

- [X] T001 Add `case Welcome = 'welcome';` at the end of app/Enums/EmailType.php (research R7)

## Phase 2: User Story 1 - A warm welcome five minutes after signing up (P1) MVP

**Goal**: every new account gets one welcome email, five minutes after creation, recorded in its emails sent.
**Independent test**: create an account and assert the delayed notification; render it and read the copy.

- [X] T002 [US1] Write tests/Unit/Notifications/WelcomeTest.php: subject “Welcome to :app!” with the app name, greeting, the three paragraphs and the sign off rendered (`render()` cast to string), no `actionUrl`, `emailType()` is `EmailType::Welcome`, `via()` is mail, queue is `high`, `deleteWhenMissingModels` is true
- [X] T003 [US1] Create app/Notifications/Welcome.php, `HasEmailType` and `ShouldQueueAfterCommit`, `Queueable`, `onQueue('high')`, `public bool $deleteWhenMissingModels = true`, with the spec's Copy table built as research R6 says (greeting, `line()` per paragraph, bold lead as Markdown, `outroLine` then `salutation`), `:app` from `config('app.name')`
- [X] T004 [US1] Add a test to tests/Unit/Actions/CreateAccountTest.php: with `Notification::fake()`, the new user is sent `Welcome` once with a delay of five minutes (assert on `$notification->delay`)
- [X] T005 [US1] In app/Actions/CreateAccount.php, after `event(new Registered(...))`, notify the user with `new Welcome()->delay(now()->addMinutes(5))` (research R1)

## Phase 3: User Story 3 - Know where to go next (P2)

**Goal**: the guide link opens the instance's portal; the support paragraph appears only when support is offered.
**Independent test**: render the email with support offered and not offered.

- [X] T006 [US3] Extend tests/Unit/Notifications/WelcomeTest.php: the rendered body holds `route('docs.portal.index', ['locale' => 'en'])`; with `monica.support_enabled` true and an active administrator it holds `route('support.requests.new')` and the support sentence; with support off, or no active administrator, it holds neither
- [X] T007 [US3] In app/Notifications/Welcome.php add the guide sentence with the portal URL as a placeholder, and the support sentence only when `SupportAvailability::isOffered()` (research R5)

## Phase 4: User Story 2 - Read it in my own language (P1)

**Goal**: the email reads in every shipped locale.
**Independent test**: `monica:localize --check` passes and the French rendering matches the spec.

- [X] T008 [US2] Run `php artisan monica:localize` and write the French values in lang/fr_FR.json from the spec's Copy table, with U+202F before `!` and `?` and the typographic apostrophe (.claude/rules/translations.md)
- [X] T009 [US2] Translate the new strings in every other locale through the translations skill, one subagent per batch of locales on `sonnet`, following the glossary (template, section, field)
- [X] T010 [US2] Add a test to tests/Unit/Notifications/WelcomeTest.php: for a user whose locale is `fr_FR`, the notification sent through `Notification::fake()` renders “Bienvenue dans” in the subject
- [X] T011 [US2] Run `php artisan monica:localize --check` and correct what it reports in lang/*.json

## Phase 5: Polish

- [X] T012 [P] No changelog entry: only accounts created after release receive it, and none of the people reading What's new will (changelog skill, "when unsure, leave it out")
- [X] T013 Run the definition-of-done skill: `vendor/bin/pint --dirty --format agent`, PHPStan, the two test files, then the full suite, `reuse lint`
- [ ] T014 Walk quickstart.md by hand and record anything it could not confirm

## Dependencies

- T001 before T002 to T005. T002 before T003, T004 before T005.
- Phase 3 depends on T003 (same file). Phase 4 depends on every string being final, so on Phase 3.
- T012 can run any time after T005; T013 and T014 come last.

## Parallel opportunities

- T004 and T005 (CreateAccount) can run beside T006 and T007 (Welcome) once T003 is done.
- T009's locale batches run in parallel subagents.

## Implementation strategy

MVP is Phase 2 alone: the email goes out in English with the paragraphs, and every other locale
falls back to the English source until Phase 4. Phases 3 and 4 complete the spec; they ship in the
same pull request.
