---
id: admin.overview
title: What the admin space is for
description: Understand what an administrator can do in the admin space, what each area holds, what stays out of reach, and how every action is recorded.
slug: admin-space
section: run-your-own-instance
last_updated: 2026-12-20
---

# What the admin space is for

The admin space is where you look after the instance as a whole: the accounts on it, what people submit, its settings and its record of decisions. This page explains what each area does, and what an administrator can never do.

*For administrators of an instance.*

## The instance, not the vaults

Everybody on Monica has an account of their own, and what they keep in it is theirs alone. An administrator holds one extra capacity on top of their own account: governing the instance. It is the only elevated capacity Monica has.

You enter with the **Admin space** button in the top bar, and go back to your own account with **Leave the admin space**. While you are inside, a banner reminds you: "You are looking at the instance, not at your own account. Anything you change here applies to every account on it."

To get in for the first time, see @doc(admin.first-administrator).

## The areas

The admin space opens on **Overview**. It counts what the instance holds since it was installed (accounts, people, vaults, contacts, storage and emails sent), how many marketplace submissions wait for a decision, how many people signed in or signed up lately, and what became of the emails the instance sent: delivered, bounced, marked as spam or still on their way. **Count again** refreshes the figures.

The other areas are grouped by what you do there.

**To handle** holds what waits for a decision:

- **Marketplace review**: the templates people submitted to the @doc(marketplace.overview, "marketplace"), which you approve or reject. See @doc(admin.moderation).
- **Agent reports**: problems AI agents met while working in somebody’s account, each with what was asked and the fix the agent suggests.
- **Waiting list**: the addresses visitors left to wait for an account while registration is closed. Admitting one emails that person a link to create their account.

**People** holds who is on the instance:

- **Accounts**: look up an account, change its limits, deactivate it or delete it. See @doc(admin.accounts).
- **Administrators**: everybody who can reach the admin space, and the place to grant or withdraw that access.

**Instance** holds how the instance runs:

- **Instance settings**: what governs the instance, changed without touching the server. See @doc(admin.configuration).
- **Search engine**: which search engine the instance uses, whether it answers, and what each index holds.
- **Billing**: whether the instance can take a payment through Stripe, and what billing has brought in. A self hosted instance takes no payment, so the screen has nothing to show there.
- **Feature flags**: capabilities still being built, switched on for every account or for one. See @doc(admin.flags).
- **Administrator log**: the record of everything done in the admin space.

@doc(admin.other-areas) covers the areas that have no page of their own.

## Areas that appear only when switched on

Three areas are absent until the capability behind them is on. All three are off by default.

- **Support requests** appears under **To handle** when people may write to the administrators from inside Monica. You read each request there and reply to it. It is switched on with `MONICA_SUPPORT_ENABLED`.
- **Changelog feedback** appears when the instance shows What’s new. It holds the comments and votes people left there. It is switched on with `MONICA_CHANGELOG_ENABLED`, or from **Instance settings**.
- **Testimonials** appears under **To handle** when people may share a testimonial, and stays as long as one exists. You read each one, approve or reject it, mark it as published once it is on the website, and confirm the removal of one its author took back. It is switched on with `TESTIMONIALS_ENABLED`, or from **Instance settings**.

While one of them is off, its screens answer "not found", even to an administrator, except the testimonials ones, which keep working so that what was written can still be decided and removed. @doc(hosting.configuration) lists the settings.

## What an administrator can never do

Monica promises people that what they record about their lives stays theirs. The admin space is built around that promise.

- Read what is inside a vault. You see what an account is: who is on it, how they sign in, how many vaults and contacts it holds, how much storage it uses. You never see a contact, a note, a field or a file kept in a vault, and no screen links to one. What does reach you is what a person chose to send: the text and files of a support request, and an agent report, which the agent words without names or details from the vault.
- Sign in as somebody else. The admin space has no way to act as another person or to open their account.
- Give yourself access, or take it from yourself. Access comes from another administrator or from the command line, and only another administrator can withdraw it.
- Deactivate or delete your own account from here. This keeps an administrator from locking themselves out by accident.
- Change the record. Nothing in the administrator log can be edited or removed.

@doc(concepts.privacy) explains the same boundary from the side of the people using your instance.

## Who can reach it

Only an administrator who can sign in. For everybody else, every address of the admin space answers "not found", as though it did not exist: a visitor, a person with an ordinary account, and an administrator whose account was deactivated.

Some changes ask you to confirm it is you first, with your password, a passkey or a link sent by email, because they reach every account: changing an instance setting, switching a flag for every account, and rebuilding a search index.

## The administrator log

Every action taken in the admin space is written in the **Administrator log**, newest first, with who did it and when. The entries are grouped by day. You can narrow the record to one administrator, and an account’s page has a button, **See the record for this account**, that narrows it to that account.

The log records:

- approving or rejecting a marketplace submission;
- deactivating, reactivating or deleting an account, and changing its storage limit or lifetime access;
- granting or withdrawing administrator access, including from the command line;
- changing an instance setting or putting it back, and registering the Telegram bot;
- switching a flag, for one account or for every account;
- starting the rebuild of a search index, and reading the Stripe catalogue again;
- replying to a support request, changing its status, or leaving a note on it;
- reviewing, hiding or answering a comment on What’s new;
- changing the status of an agent report, or leaving a note on it.

When an account is deleted, the log keeps its account number and nothing else about whose it was.

:::note
Entries are written in the background, by the queue worker. If a new action does not show up in the log, check that the worker is running.
:::
