# Research: Welcome email after sign up

## R1. Where the email is asked for

- **Decision**: `CreateAccount::execute()` calls `$this->user->notify(new Welcome()->delay(now()->addMinutes(5)))` right after `event(new Registered(...))`, outside the transaction.
- **Rationale**: every way into an account (password, passkey, provider, preview list) ends in `CreateAccount`, so one call covers FR-001. Nothing else listens to `Registered` in `app/`, so a listener would add a file and an indirection for one line.
- **Alternatives**: a listener on `Registered` (rejected: indirection, and the event is also the framework's verification hook); a scheduled command scanning new accounts (rejected: a second clock and a column to remember what was sent).

## R2. The five minutes, and a deleted account

- **Decision**: a queued notification (`ShouldQueueAfterCommit`) delayed by five minutes, carrying `public bool $deleteWhenMissingModels = true`.
- **Rationale**: Laravel reads that property on the notification (`SendQueuedNotifications`, line 112) and drops the job when the user no longer exists, which is FR-002. The job unserialises the user from the database, so the address and the locale are the ones held at sending time (FR-003): `NotificationSender` asks `User::preferredLocale()` when it sends, not when it queues.
- **Alternatives**: a `shouldSend()` checking the user exists (rejected: the job would already have failed to unserialise).

## R3. Queue

- **Decision**: the `high` queue, as all 31 other notifications.
- **Rationale**: a five minute delay is the timing the spec asks for; a slower queue would add an unknown wait on top.

## R4. Exactly once

- **Decision**: rely on the notification job's single attempt as every other email does; no stored flag.
- **Rationale**: `CreateAccount` runs once per account, so the email is asked for once. A stored "welcomed at" column would only guard against a retry after a successful send, which the other 31 emails accept too.

## R5. Links

- **Decision**: guide link `route('docs.portal.index', ['locale' => 'en'])`; support paragraph only when `SupportAvailability::isOffered()`, linking `route('support.requests.new')`.
- **Rationale**: `isOffered()` is what the MCP tool and the API docs already ask: support switched on and an active administrator to read the request. `isEnabled()` alone would link to a screen nobody answers. The portal has only `docs/portal/en` today.

## R6. Markup

- **Decision**: `greeting(__('Hello,'))`, as a heading like every other email; the three paragraphs and the guide and support sentences are `line()`; the bold lead and the inline links are Markdown inside the translated string, the URL passed as a placeholder; the sign off is `outroLine(__('See you soon,'))` then `salutation(__('The :app team'))`. No `action()` button, no panel.
- **Rationale**: `resources/views/vendor/notifications/email.blade.php` renders lines as Markdown, so a link stays inside its sentence and the sentence stays one translatable string. It escapes the salutation, so a `<br>` cannot join the two sign off lines; two strings do it with no template change.

## R7. Recording and surfaces

- **Decision**: notification `App\Notifications\Welcome` and new case `EmailType::Welcome = 'welcome'`; the notification implements `HasEmailType`, and `RecordEmailSent` writes the row with no change.
- **Rationale**: FR-007. The emails sent list, its API and its MCP tool read the stored type, so nothing else changes.
