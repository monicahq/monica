# Research: Thank you email after paying for full access

## R1. When an account becomes paid

**Decision**: thank in the two places that already announce paid access: `RecordSubscription`
(monthly or annual, run on Stripe's `customer.subscription.created`) and `SettleOrder` (lifetime,
run on Stripe's `checkout.session.completed` or `async_payment_succeeded`, or on the buyer's return,
whichever comes first). No new trigger.

**Rationale**: both already send `AccessUnlocked` exactly once per payment confirmed.
`HandleStripeEvent` writes each event id in the same transaction as its effect, and `SettleOrder`
claims the order in one conditional write, so a repeated event or a race between the webhook and the
return never unlocks twice. `RecordSubscription` skips the notification when the account already
holds lifetime access (it cancels and refunds instead). A change between monthly and annual is a
`customer.subscription.updated`, which sends nothing.

**Alternatives considered**: listening to `invoice.paid`. Rejected: it fires on every renewal.

## R2. One email, not two (clarification Q1)

**Decision**: rewrite `AccessUnlocked`. Its subject, greeting and opening become the requester's
copy; the facts it carries today follow.

**Rationale**: the requester found the current email cold and chose to fold the thanks into it. It
keeps `EmailType::AccessUnlocked`, so the list of emails sent, its API endpoint and its MCP tool need
nothing.

Order of the message:

1. Subject: “Thank you for supporting :app!”
2. Greeting: “Hello,”
3. Paragraph 1 of the copy (the thanks).
4. Paragraph 2 of the copy (why :app exists).
5. What was bought, as today (`what()`), then “Nothing is capped any more…”.
6. The button to the billing screen, as today.
7. What comes next, as today (`whatComesNext()`).
8. Paragraph 3 of the copy (support), only when `SupportAvailability::isOffered()`, as in `Welcome`.
9. Outro “Thank you for being part of the journey,” and salutation “The :app team”, as in `Welcome`.
10. The receipt panel, as today.

## R3. Access restored after a refund fails or a dispute is won

**Decision**: `AccessUnlocked` takes `restored: bool = false`. `RestoreAccess` passes
`restored: true`, and that email keeps exactly today's copy: the old subject, the old greeting, no
thanks, no support sentence, no sign off.

**Rationale**: `RestoreAccess` sends the same notification with `AccessKindEnum::Lifetime`, so the
kind cannot tell a purchase from a restore. FR-003 forbids thanking somebody who paid nothing new.
Keeping today's copy for that path changes nothing for it.

**Alternatives considered**:

- A new `AccessKindEnum::Restored` case. Rejected: that enum describes what an account holds and
  feeds the billing screen; a restore still holds lifetime access.
- A separate `AccessRestored` notification. Rejected: it would add an `EmailType` and move that email
  to a new kind in the journal, which the spec does not ask for.

**Known and left alone**: the restored email says “Your payment went through”, which is inaccurate
for a restore. It is today's wording and out of this change's scope.

## R4. Every new paid access is thanked (clarification Q2)

**Decision**: nothing to build. `AccessUnlocked` is already sent on every new subscription and every
lifetime purchase, including after earlier access ended.

## R5. Language

**Decision**: nothing to build. `AccessUnlocked` is a queued notification and `User` implements
`HasLocalePreference`, so Laravel renders it in the user's locale at sending time, as for `Welcome`.

## R6. Strings

The new strings are added; the three strings only the restored path still uses (“Your :app account
now has full access”, “Full access is yours”, and the lifetime `what()` sentence) stay. French takes
the requester's wording with U+00A0 before `:` and U+202F before `!`, per
`.claude/rules/translations.md`. “Hello,” and “The :app team” already exist from `Welcome`.
