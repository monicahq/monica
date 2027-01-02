---
id: signin.magic-link
title: Sign in with a link sent by email
description: Get a one time link by email that signs you in without a password, and learn how long it lasts and why it works only once.
slug: sign-in-with-a-link
section: your-account-and-security
last_updated: 2026-12-23
---

# Sign in with a link sent by email

Sign in without a password: Monica emails you a link, and opening it signs you in.

::::steps
:::step title="Ask for a link"
On the sign in screen, choose **Send me a link instead**. The screen **Get a link to sign in** opens.
:::

:::step title="Enter your address"
Type your **Email address**, then choose **Email me a link**.

::screenshot{label="The Get a link to sign in form, with an email address field and the Email me a link button" src="1-auth.magicLink.new.webp"}
:::

:::step title="Open the email"
Monica says **Check your inbox**. Open the email with the subject **Your sign-in link for Monica**, and choose **Sign in to Monica**.
:::
::::

You are signed in. If you turned on two factor authentication, Monica asks for a code first.

## What to know about the link

- **It works once.** After you use it, it stops working.
- **It lasts a few minutes.** Five by default. The email says how long yours lasts.
- **It works on any device.** You can ask for it on your computer and open it on your phone.
- **The confirmation is the same for everybody.** **Check your inbox** appears even when the address has no account, so nobody can use this screen to find out who is registered.
- **An address you never confirmed starts afresh.** If the email address of the account was not confirmed yet, the link also replaces its password and removes its API keys, connected apps, passkeys, outside sign in services, and the phone number and Telegram conversation that receive its notifications, in case somebody else created the account with your address. To have a password again, see @doc(signin.forgot-password).

If the link has expired or was already used, Monica says **That link no longer works. Ask for another one.**

After you sign in this way, Monica emails you with the subject **You signed in to Monica without a password**, so you would notice if somebody else used a link from your mailbox.

:::note
Whoever runs your Monica can switch sign in links off. The option then does not appear on the sign in screen.
:::

## Nothing arrived

Wait a minute, and look in your spam folder. Then ask for another link.
