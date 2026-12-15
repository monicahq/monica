---
id: admin.accounts
title: Manage accounts
description: Find an account from the admin space, change its storage limit or lifetime access, stop its owner signing in, switch a flag for it, or delete it for good.
slug: manage-accounts
section: run-your-own-instance
last_updated: 2026-12-05
---

# Manage accounts

From the admin space you can find any account on your instance and act on it. This page goes through each thing you can do, and what it changes for the person the account belongs to.

*For administrators of an instance.*

You see what an account is, never what is inside its vaults. @doc(admin.overview) explains that boundary. Everything you do here is written in the administrator log, against your name.

## Find an account

In the admin space, choose **Accounts**. The list shows every account, newest first, 20 to a page by default. Each row gives the name and address of the person, the day they joined, and "deactivated" or "deleted" when that applies.

Type part of an address or a name in **Address or name**, then choose **Look it up**. You can narrow the list further:

- **State**: accounts that can sign in, deactivated ones, ones whose person was deleted, or ones with nobody on them.
- **Joined**: the last 7 days, 30 days or 12 months.
- **Flag**: accounts a given flag is switched on for.
- **Access**: how the account holds the full product. This filter is absent on a self hosted instance, which bills nobody.

**Clear** brings the whole list back. Choose a name to open the account.

## Read the account’s page

**The account** shows when it was created, how many vaults and contacts it holds, and where it runs. **The person** shows their name, their address and whether it is confirmed, how they sign in, whether two factor authentication is on, and when they last signed in.

On an instance that bills people, a **Billing** panel adds what the account pays for. A self hosted instance does not show it.

:::note
An instance counts as self hosted only when `MONICA_SELF_HOSTED` is on, and the default is off. Until you switch it on, your instance meters storage and shows the billing screens. See @doc(hosting.configuration).
:::

When the account is your own, a notice says so. You can change your own storage limit and lifetime access, but you cannot deactivate or delete yourself from here.

## Change the storage limit

Under **Limits and access**, the **Storage** row shows how much the account holds, and its limit if it has one.

::::steps
:::step title="Open the form"
Choose **Change limit**.
:::

:::step title="Type the limit"
Type the new limit in **Limit in bytes**. Leave it empty for no limit at all.
:::

:::step title="Save"
Choose **Save the limit**.
:::
::::

A limit below what the account already holds deletes nothing. It refuses the next upload until the account is back under the limit. @doc(reference.limits) lists the limits an account starts with.

On a self hosted instance no account is metered. The row reads "no limit", and although the button is there, a figure you save is not applied.

## Grant or withdraw lifetime access

Lifetime access gives an account the full product, with no payment and no invoice, as though the one time purchase had been made.

In the **Lifetime access** row, choose **Grant lifetime access**, then **Grant it**. It takes effect at once.

To take it back, choose **Withdraw lifetime access**, then **Withdraw it**. The account goes back to the free plan. If the access had been bought, the order stays on the record, marked as refunded. Nothing is deleted.

On a self hosted instance the free plan’s limits apply to nobody, so the buttons are there but granting changes nothing for the person.

## Deactivate an account

Deactivating stops a person using Monica without deleting anything. Use it when you need to shut somebody out and may want to let them back in.

:::warning
Deactivating shuts the person out at once, on every device and through every key. Nothing is deleted, and you can undo it at any time.
:::

Under **Deactivate this account**, choose **Deactivate account**, then **Deactivate them**. From that moment:

- They cannot sign in, whether with a password, a link sent by email, a passkey or a provider such as Google.
- A session they have open stops on their next click, and sends them to the sign in page.
- Their @doc(security.api-keys, "API keys") are refused. This includes devices that synchronise contacts over CardDAV, since they use an API key.
- Their @doc(security.assistants, "connected assistants") and @doc(security.mobile-app, "the mobile app") are refused.

Their vaults, contacts, API keys and connections all stay where they are. None of them is revoked.

To undo it, open the account, choose **Reactivate account**, then **Reactivate them**. They can sign in again, and their keys and connections work as before.

## Switch a flag for one account

The **Feature flags** section of the account’s page lists every flag with **Switch on** or **Switch off**. A flag switched here applies to this account alone, until somebody switches it for every account. @doc(admin.flags) explains what flags are for.

## Delete an account

Deleting removes the account and everything in it: every vault, every contact, every file it stored, every API key and every session. On an instance that bills people, a running subscription is stopped first, and the days already paid for are not refunded.

You can delete any account except your own. To delete yours, see @doc(account.delete).

:::warning
Deleting an account cannot be undone. Nothing can be recovered afterwards, by you or by the person. If you only need to shut somebody out, deactivate the account instead.
:::

::::steps
:::step title="Open the confirmation"
At the foot of the account’s page, under **Delete this account**, choose **Delete account**.
:::

:::step title="Type the address"
In **Email address**, type the address of the account exactly as the dialog shows it, for example `rachel.green@fortunata.example`. Capital letters do not matter. When nobody is on the account, the dialog asks for the **Account number** instead.
:::

:::step title="Confirm"
Choose **Delete the account**. You are taken back to the list, with the message "The account is deleted."
:::
::::

The administrator log keeps the number of the account and nothing else about whose it was. If something goes wrong, for example Stripe cannot be reached to stop the subscription, nothing is deleted and the dialog tells you to try again.
