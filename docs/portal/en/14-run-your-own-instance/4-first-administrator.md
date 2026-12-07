---
id: admin.first-administrator
title: Make yourself the administrator
description: Designate the first administrator of your instance from the command line, then grant and withdraw administrator access from the admin space.
slug: make-yourself-the-administrator
section: run-your-own-instance
last_updated: 2026-12-05
---

# Make yourself the administrator

A new instance has no administrator. This page shows you how to designate the first one from the command line, and how to give the same access to somebody else, or take it back, afterwards.

*For operators of a self hosted instance.*

## Why you need a command

Nobody becomes an administrator by signing up, not even the first person to create an account. Until you run the command below, the @doc(admin.overview, "admin space") answers "not found" to everybody.

The command only works on an account that already exists, so you create yours first, the same way anybody else does.

:::note
The one exception is the example account. Seeding the database on an instance that is not in production creates Monica Geller, and makes her an administrator.
:::

## Designate the first administrator

::::steps
:::step title="Create your account"
Open your instance in a browser and sign up. @doc(start.create-account) walks you through it.
:::

:::step title="Run the command"
On the server, from the folder Monica is installed in, run the command with the address you signed up with:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` is the only option. Capital letters in the address do not matter.
:::

:::step title="Open the admin space"
Reload Monica in your browser. An **Admin space** button now stands in the top bar, next to **Account settings**. Choose it.
:::
::::

When it worked, the command answers with your name:

```
Monica Geller now administers this instance.
```

It refuses in two cases, and changes nothing in either:

| The command answers | What it means |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | No account has that address. Check the spelling, or sign up first. |
| `Monica Geller already administers this instance.` | That person is an administrator already. |

## Give administrator access to somebody else

Once you are in, you no longer need the command line. The person has to hold an account on your instance already, since nobody is invited into the admin space from outside.

::::steps
:::step title="Open the list of administrators"
In the admin space, choose **Administrators**.
:::

:::step title="Start the grant"
Under **Add an administrator**, choose **Grant administrator access**.
:::

:::step title="Name the person"
Type the address of their account in **Their address**, then choose **Grant it**.
:::
::::

They see the **Admin space** button from their next page on. The list shows who granted the access and when. For the first administrator, it reads "designated from the console".

Before you grant it, know what you are giving. An administrator can look up any account, deactivate it or delete it, and change how the whole instance behaves. They cannot see what is held inside a vault. @doc(admin.overview) describes the limits.

If the address belongs to nobody, the form answers "Nobody on this instance uses that address."

## Take administrator access away

:::warning
Withdrawing access takes effect at once. The person loses every screen of the admin space, including one they already have open.
:::

On the **Administrators** screen, choose **Withdraw** next to the person, then **Withdraw it**. Their own account and everything in it stays as it was. You can grant the access again later.

Two rules keep an instance from losing its last administrator:

- You cannot withdraw your own access. Your row reads **This is you** and carries no button. Another administrator has to do it.
- While only one administrator is listed, nobody shows a **Withdraw** button, and the screen says: "There is one administrator on this instance, so access cannot be withdrawn from anybody. Grant it to a second person first."

If you ever lose access to the only administrator account, run the command again for another account.

## When an administrator is deactivated

An administrator whose account was deactivated (see @doc(admin.accounts)) cannot sign in, so they cannot reach the admin space. They stay on the **Administrators** list, marked **Cannot sign in**. Their access is kept, not withdrawn: it works again as soon as their account is reactivated.

You cannot deactivate your own account either, for the same reason.

Next, read @doc(admin.overview) to see what each area does, then review @doc(admin.configuration, "the instance settings").
