---
id: reference.contact-resolution
title: Contact resolution
description: Resolve a Monica contact from an email address or phone number.
slug: contact-resolution
section: reference
last_updated: 2026-12-14
---

# Contact resolution

Use Contact Resolution to find a person in a vault when you know their email address or phone number. Integrations can use the Contacts API endpoint or the MCP tool `resolve-contact`. On the command line, use `php artisan monica:resolve-contact --url=<instance> --vault=<uuid>` with an API token in `MONICA_API_TOKEN` and the request JSON on standard input.

Monica checks the full identifier against the contact fields your credential can read, including secondary values. For email addresses, Monica trims surrounding whitespace and ignores case. For phone numbers, use international format or supply a two-letter country code with a national number. A stored national number without a reliable country cannot be matched.

- `matched` returns one contact.
- `ambiguous` returns every matching contact, so the caller can choose.
- `not_found` returns an empty contact list.

Results contain public contact IDs and display names. Monica leaves contact data as entered and discards the resolution request.
