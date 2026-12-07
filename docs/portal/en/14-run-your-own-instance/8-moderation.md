---
id: admin.moderation
title: Moderate marketplace submissions
description: Read what somebody sent to the marketplace, let it into the catalogue or refuse it with a reason, and know what the author is told.
slug: moderate-marketplace-submissions
section: run-your-own-instance
last_updated: 2026-12-05
---

# Moderate marketplace submissions

Nothing reaches the marketplace of your instance before an administrator has read it. This page shows where submissions wait, how to accept or refuse one, and what the author receives.

*For administrators of an instance.*

@doc(marketplace.overview, "The marketplace") is the public catalogue of templates and sections that people built and offer to everybody else on the instance.

## The queue is empty for now

People cannot submit anything yet. The screen where somebody shares a template says **Writing a listing is not open yet**, and no setting of the instance opens it earlier. Until publishing is built, **Marketplace review** shows **Nothing is waiting**, and everything below describes what you will do once submissions arrive.

The catalogue itself is held back by the `marketplace` flag. @doc(admin.flags) explains how a flag is switched on.

## Where submissions wait

In the admin space, choose **Marketplace review**, under **To handle**. The **Overview** also says how many submissions are waiting, with a link named **Open moderation**.

The list holds every version that waits for a decision, the oldest first. Each author sends a version of a listing, so a listing that is already in the catalogue comes back here whenever its author sends a new version. A line gives the name of the listing, its author, its category, the version number, the day it was sent and how long it has waited.

## Read a submission

::::steps
:::step title="Open the submission"
Choose **Read it** on its line. The top of the screen repeats the author, the category, the version and the day it was submitted.
:::

:::step title="Read what the author says"
**What the author says** holds the **Summary** and the **Description** people will read in the catalogue. When the author explained an update, **What changed in this version** shows it.
:::

:::step title="Read what people will install"
**What people will install** shows the structure this version copies into an account, exactly as it was submitted. It is shown as structured text (JSON), not as a preview of the template. Check that it matches the description and that no field holds something that should not be public.
:::

:::step title="Decide"
**Your decision** holds the two choices described below.
:::
::::

:::warning
A decision is final. Once a version is accepted or refused, the screen only says who decided, and the admin space has no way to reverse it.
:::

## Let it into the catalogue

Choose **Let it into the catalogue**. Monica confirms with **It is in the catalogue.**

- The version becomes the one people install from the catalogue, from that moment.
- Nobody holding an earlier version is moved. A copy somebody already installed stays exactly as it is.
- The author receives an email titled with the name of the listing followed by **is in the marketplace**. It names the version that was approved and carries a button, **See it in the marketplace**.

## Refuse it

Write the reason in **Why it is being refused**, then choose **Refuse this version**. The reason is required, and the author reads it word for word, so write what they would need to fix.

For example, Ross Geller submits version 2 of a template named Museum colleagues, and one field asks for a home address the description never mentions. You could write: “The Home address field is not mentioned in the description. Remove it or explain what it is for, then send a new version.”

- The version stays out of the catalogue.
- When an earlier version of the same listing is already in the catalogue, that earlier version stays there and people keep installing it.
- The author receives an email that says the version was not accepted and shows your reason. It also tells them that nothing they built was touched and nothing was removed from their account.

The author answers a refusal by submitting a new version, which comes back to this queue.

## What is kept

Both decisions are written in the **Administrator log**, with your name, the version number and the name of the listing. The listing also keeps the name of the administrator who decided, which is what another administrator sees when they open a version that is already decided.

## Next steps

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
