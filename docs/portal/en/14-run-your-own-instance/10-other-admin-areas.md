---
id: admin.other-areas
title: Other areas of the admin space
description: Look up what the support, agent reports, changelog feedback, waiting list and billing areas are for, what switches each one on, and what you can do there.
slug: other-admin-areas
section: run-your-own-instance
last_updated: 2026-12-05
---

# Other areas of the admin space

Five areas of the admin space matter only on some instances. For each one, this page says what it is for, what switches it on and what you can do there.

*For administrators of an instance.*

@doc(admin.overview) presents the admin space as a whole. Every change you make in the areas below is written in the **Administrator log**.

## Support requests

**For:** reading and answering what people send from **Help and support**, in the menu under their picture. Useful on any instance where the administrator is not the only person using it.

**Switched on by:** `MONICA_SUPPORT_ENABLED=true` in the environment. It is off by default and cannot be changed from **Instance settings**. While it is off, this area and every support screen are absent, and requests already written are kept. People see the entry only when the instance has at least one active administrator, so that a request never waits for nobody.

**What you can do:**

- **Read the queue.** The views are **To handle**, **Waiting on the user**, **Solved** and **All**. New requests, and replies from people you were waiting on, land in **To handle**. You can search, and filter by **Category**, **GitHub** and **Age**.
- **Reply.** Open a request and write under **Reply**. The reply is emailed to the person and shown in their requests, signed with your name. **Then move it to** chooses the status the request takes when you choose **Send reply**.
- **Leave an internal note.** Choose **Internal note**, write, then **Add note**. Only administrators see it, and the person is never told it exists.
- **Change the status.** Pick one under **Status** and choose **Move**. **Status history** keeps who moved it and when.
- **Link a GitHub issue.** Under **Linked GitHub issues**, write the issue as `owner/repository#number` or paste its address, then choose **Link**. It needs no GitHub account or token: Monica stores the reference and never contacts GitHub. The person sees the linked issues on their request. **Unlink** takes one off.
- **Read attachments.** Files the person sent appear under their message, and you can download them. A reply cannot carry a file.

**About this request** shows the account, its access, its language, the version of Monica, how much the account holds and when it signed up, with **Open this account**.

## Agent reports

**For:** reading the problems an AI assistant met while working in somebody’s account. When a tool of Monica fails, is missing or is badly described, the assistant can send a report with the `submit-feedback` tool.

**Switched on by:** nothing. The area is always there, and it stays empty until an assistant sends a report. Reports stay on your instance and are sent nowhere else, so the area is useful wherever people connect an assistant.

**What a report holds:** a kind (**Bug**, **Missing tool**, **Unclear description** or **Improvement**), a severity (**Blocks the task**, **Needs a workaround** or **Minor**), **What the person asked** (paraphrased by the assistant, without names or details from the vault), **What the agent tried**, **What went wrong** and a **Proposed fix** that nobody has checked. The person the assistant worked for sees one line about it in their own log.

**What you can do:** filter by status, **Kind** and **Severity**. A **New** report can be moved with **Accept** or **Dismiss**, an accepted one with **Mark as fixed** or **Dismiss**, and a fixed or dismissed one with **Reopen**. **Add note** leaves a note for the other administrators. **Copy as Markdown** copies the whole report, for example to paste it into an issue.

## Changelog feedback

**For:** reading the comments and votes people leave on What’s new, the list of changes made to Monica.

**Switched on by:** `MONICA_CHANGELOG_ENABLED=true`, off by default, or the same setting under **What’s new** in **Instance settings** (see @doc(admin.configuration)). While it is off, What’s new, its link and this area are absent. Comments and votes are kept. They stay on your instance, so switching it on makes sense only if you want to hear from the people who use it.

**What you can do:**

- **Review.** New comments wait under **To review** until you choose **Mark as reviewed**. The other views are **Private**, **Hidden** and **All comments**.
- **Reply.** A reply to a public comment is shown under it for everyone, signed with your name and an **Administrator** badge. A reply to a private comment is emailed to its author, and nobody else sees it. Replying also marks the comment as reviewed.
- **Hide.** **Hide from What’s new** takes a public comment off the page for everybody but its author. **Show it again** puts it back. Hiding a comment also marks it as reviewed. A private comment cannot be hidden, since nobody else sees it.
- **Read the votes.** **Votes** lists the changes published in the last 30 days with how many people like or dislike each one.

## Waiting list

**For:** letting people in one at a time while registration is closed. A visitor leaves an email address, and you decide when that address may create an account.

**Switched on by:** `MONICA_PREVIEW_LIST_ENABLED=true`, off by default, or the same setting under **Signing in** in **Instance settings**. It does something only while registration is closed: the address of the instance then shows a card that takes an email address. While registration is open it does nothing. The area itself is always shown, and entries already on the list can still be admitted while the waiting list is off. It serves any instance that keeps registration closed.

**What you can do:**

- **Admit one person.** Choose **Admit** next to an address such as `rachel.green@fortunata.example`. Monica emails a link, with a button named **Create my account**, that lets that person and nobody else create an account. The link works once, for 14 days. **Admit again** sends a new link, which replaces the earlier one.
- **Admit the oldest.** Under **Admit the oldest**, enter **How many** (up to 100 at a time) and choose **Admit them**. The oldest waiting addresses are admitted first, and an address that already holds an account is skipped.
- **Remove an entry.** Choose **Remove**.

:::warning
Removing an entry also ends the link already sent to that address. No account is touched.
:::

## Billing

**For:** checking that an instance that sells access can take a payment through Stripe. This makes sense on monicahq.com and on no ordinary self hosted instance.

**Switched on by:** the area is always shown. When `MONICA_SELF_HOSTED` is true, which is what the example environment file sets, the screen only says **This instance takes no payment, so there is nothing to show about Stripe.** That value is set in the environment and is read only in **Instance settings**. Without the variable, Monica behaves as an instance that sells access.

**What it shows otherwise:**

- **What is on sale.** Each offer and its amount in each currency, read from Stripe. The instance reads this catalogue again once an hour. **Read the catalogue again** reads it at once, so a price changed in Stripe reaches every pricing screen without waiting.
- **Confirmations from Stripe.** Whether Stripe holds an enabled endpoint for this instance, which confirmations it does not send, and how many arrived in the last 7 and 30 days.
- **What billing brings in.** How many accounts hold full access and through what, the state of subscriptions, refunds and disputes of the last 30 days, and payments by month.

**Check again** runs the whole check once more.

## Next steps

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
