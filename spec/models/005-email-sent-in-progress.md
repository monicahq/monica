<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# 005. EmailSent

**Status:** exists (`app/Models/EmailSent.php`), minor changes
**Spec:** 3.7, 10.4

## What it is

A record of every email the application sent, with what the provider did with it afterwards. It exists so that a question like "did the reminder actually reach me" has an answer that does not require reading provider logs.

## Fields

```
id                          int                             primary key
account_id                  int                             account the email was sent on behalf of
user_id                     int                             user who received it, null when it went to someone with no account
provider_uuid               string (255)                    identifier the provider gave the email, which is theirs and not ours
email_type                  string (255)                    type of email sent
email_address               string (255)                    address it was sent to
locale                      string (5)                      language it was rendered in
subject                     text                            subject line
body                        text                            body, with the links stripped
sent_at                     datetime                        when it was sent
delivered_at                datetime                        when it was delivered
bounced_at                  datetime                        when it bounced, or when the provider never managed to send it
complained_at               datetime                        when the recipient marked it as spam
created_at                  datetime
updated_at                  datetime
```

## What changes

- Rename `uuid` to `provider_uuid`. The column exists today and holds the identifier Resend gave the email. Everywhere else in the product `uuid` now means our own public identifier, so leaving this one named `uuid` would make it the single exception to a rule applied across fifty tables. This is the one existing column this specification renames purely for clarity.
- Add `locale` (3.7). Every email is rendered in a language and the record should say which, otherwise a translation bug is invisible after the fact.
- ~~Add `complained_at`.~~ Done. It is written when the provider reports a complaint, and the delivery status reads it above a bounce, since the recipient saying they did not want the email is the stronger statement. Suppressing further sending is still outstanding, and is listed under Rules below.
- Extend `EmailType` as the product grows: reminder digest, marketplace update available, webhook subscription disabled, share link expiring.

- `bounced_at` now carries two facts, a bounce and a send the provider never managed. They differ in whose fault they are and agree on the one thing the journal has to answer: the email reached nobody. A `failed_at` of its own would need a fourth word in nine locales for a state no screen distinguishes.
- `uuid` is indexed. Every delivery report is a lookup on it, which nothing did before the webhooks arrived.

## Relationships

- `belongsTo` [Account](001-account-in-progress.md)
- `belongsTo` [User](002-user-done.md)

## Rules

- `user_id` is nullable and stays that way. A private share link can send an email to somebody with no account (4.4).
- The body is stored with links stripped. It is a trace, not a copy of a credential. A magic link or a share token must never be readable from this table.
- A bounce or a complaint marks the address as undeliverable and suppresses further sending to it. Where that suppression is stored is a separate concern and does not belong on this row. **Not built.** The three moments are recorded, and nothing yet reads them to stop sending.

## Open questions

- Retention. Bodies are the bulk of the table and lose their value quickly. A policy that drops `subject` and `body` after a period while keeping the delivery outcome is probably right, but the specification does not say.
