---
id: signin.forgot-password
title: Choose a new password when you forgot it
description: Ask for an email link that lets you choose a new password, and learn how long the link lasts and what Monica does next.
slug: forgot-your-password
section: your-account-and-security
last_updated: 2026-12-23
---

# Choose a new password when you forgot it

Ask Monica for a link by email, and use it to choose a new password.

If you only want to get in, a link that signs you in is faster: see @doc(signin.magic-link).

::::steps
:::step title="Ask for a link"
On the sign in screen, choose **Forgot your password?** Type your **Email address**, then choose **Email me a link**.

::screenshot{label="The Forgot your password form, with an email address field and the Email me a link button" src="1-auth.password.new.webp"}
:::

:::step title="Open the email"
Monica says a link is on its way if the address has an account. Open the email with the subject **Choose a new password for Monica**, and choose **Choose a new password**. The link works for an hour.
:::

:::step title="Choose the new password"
Type it in **New password** and again in **Confirm password**. It needs at least 12 characters, with upper and lower case letters, a number and a symbol, and must not be one known from a data leak. Choose **Change my password**.
:::

:::step title="Sign in"
Monica says **Your password is changed. You can sign in with it now.** Sign in with the new password.
:::
::::

Monica then emails you with the subject **Your Monica password was changed**, so you would notice if somebody else did it.

## What to know

- **The message is the same for everybody.** Monica confirms that a link is on its way whether or not the address has an account, so nobody can use this screen to find out who is registered.
- **One link a minute.** Asking again straight away sends nothing new. Wait a minute.
- **An old link stops working.** Once the hour has passed or you have used it, Monica refuses the link. Ask for another one.
- **You are signed out elsewhere.** Changing your password signs you out in every other browser where you were signed in. Connected apps and API keys keep working.
- **An address you never confirmed starts afresh.** If the email address of the account was not confirmed yet, choosing a new password also removes its API keys, connected apps, passkeys, outside sign in services, and the phone number and Telegram conversation that receive its notifications, in case somebody else created the account with your address.

If no email arrives, look in your spam folder, then ask again.
