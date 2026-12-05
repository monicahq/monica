---
id: hosting.introduction
title: Run your own instance
description: Learn what an instance of Monica is made of, what changes when you run your own, and which page to read for each job.
slug: run-your-own-instance
section: run-your-own-instance
last_updated: 2026-12-05
---

# Run your own instance

Monica is open source, and you can run a copy of it on a server of your own. That copy is called an instance. These pages are for the person who runs one.

*For operators of a self hosted instance.*

## The same product, without the limits

An instance you run is the same Monica as monicahq.com. No feature is kept for the hosted version, and this whole guide applies to the people who use your instance.

What changes is the limits. Once an instance is declared as self hosted, an account on it has no limit on vaults, contacts or storage, nothing is offered for sale, and AI assistants are not slowed down. @doc(reference.limits) lists every number and says which ones you can change.

:::note
An instance is not self hosted until you say so, by setting `MONICA_SELF_HOSTED` to `true`. Without it, the limits of the free plan on monicahq.com apply to every account. See @doc(hosting.configuration).
:::

## Two roles

These pages speak to two people, who are often the same person.

- **The operator** runs the server: installs Monica, sets its environment, keeps it running and backed up.
- **The administrator** has an account on the instance and holds administrator access. They work in the admin space, inside Monica, and never need a shell.

Every page says under its first paragraph which of the two it is written for.

## What an instance is made of

- **The web application.** Monica itself, written in PHP, answering in the browser, to the API and to the phones that synchronise with it.
- **A database.** SQLite, MySQL, MariaDB or PostgreSQL. It holds everything people record.
- **A queue worker.** A process that does work in the background, such as sending an email, so that nobody waits for it on a screen.
- **A scheduler.** A process that starts work at set times. It delivers the notifications that are due every five minutes, and tidies up every night.
- **Outgoing email.** Monica emails sign in links, security notices and reminders. Until you configure a mail service, it writes every email to its log and sends nothing.
- **File storage.** The files and photos people attach, on the disk of the server by default, or in a bucket compatible with S3.
- **A search engine.** Optional. Without one, Monica searches its own database.

## The licence

Monica is published under the GNU Affero General Public License, version 3 or later (`AGPL-3.0-or-later`). You may run it, study it and change it. If you let other people use a version you changed, the licence asks you to offer them the source of your changes. The full text is in the `LICENSE.md` file of the repository.

## Set up your instance

1. @doc(hosting.configuration). Every setting you give Monica through its environment.
2. @doc(hosting.install). Install an instance with Docker Compose or from the sources.

## Administer your instance

3. @doc(admin.first-administrator). Nobody is an administrator until you name one.
4. @doc(admin.overview). What an administrator can do, and what they never can.
5. @doc(admin.configuration). Change a setting without touching the server.
6. @doc(admin.accounts). Storage, access, deactivation and deletion.
7. @doc(admin.moderation). Review what people submit to the marketplace.
8. @doc(admin.flags). Decide who sees a capability that is still being built.
9. @doc(admin.other-areas). Support requests, agent reports, changelog feedback, the waiting list and billing.

:::note
This section is still being written. It does not yet cover email, file storage, sign in options, search, backups, upgrades and monitoring.
:::
