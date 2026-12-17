# Policies

One class per model in `app/Policies`, discovered automatically. A policy answers whether somebody may do one thing, with the reason when not.

## When

Only when a rule is written twice: once where a screen decides whether to offer a control, once where the action refuses. A rule written once stays in the action. The screen and the action ask the ability; controllers only keep the shape of the refusal.

## How to ask

```php
$user->authorize('delete', $record);   // refuses, with the policy's wording
$user->inspect('delete', $record);     // answer and reason, for a screen
$user->can('delete', $record);         // bare boolean
```

Never `Gate::authorize()`: it asks about the session, while a job, a command or CardDAV must get the same answer for the action's own `$this->user`. Type policy methods `User $user`, never `?User`.

## Wording and refusals

- Take the wording the reader already sees, usually the controller's flash copy, not the old exception's message (they differed on all five capabilities in `specs/033-more-authorization-policies`). Two refusals worded differently stay two; the controller then reads `$e->getMessage()` in one `catch`.
- No bespoke refusal exception: `Response::deny($message)` and `AuthorizationException` carry it. Delete the old class and its `use`s.
- The controller answers as before (`back()->withErrors()` on a form, 422 on the API, `Forbidden` over CardDAV); only the caught type changes. A refusal that hides something uses `Response::denyAsNotFound()`.

## A refused control stays on the screen

Rendered, `aria-disabled="true"`, not activable, `aria-describedby` pointing at its reason. Where the row already prints the reason, point at it rather than adding a sentence; where it prints none, write one.

## Not an ability

- Validation of what was typed.
- A third party refusing (Stripe declining).
- A state found while the work runs.
- Scoping: route model binding and the action's `account_id` check stay exactly where they are; a policy only adds to them.
- A substituted control (the value list's Stop offering in place of Delete).

## Administrators

Never `Gate::before` or a policy `before()` granting them everything. Their capacity covers the instance (moderation, accounts, storage), never somebody's vaults, and stays a middleware over its route group.

## Tests

Every ability is proven permitted, refused, and refused with nobody signed in. `tests/Unit/Policies/PolicyCoverageTest.php` fails when `tests/Unit/Policies/<Name>Test.php` does not name each public ability or lacks a test whose name contains `nobody_is_signed_in`.

## Naming

camelCase, the CRUD words with `view` for `show`, otherwise the thing done: `share`, `absorb`, `addItem`, `removePassword`.
