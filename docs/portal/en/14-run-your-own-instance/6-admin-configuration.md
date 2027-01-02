---
id: admin.configuration
title: Change instance settings from the admin space
description: Change a setting of your instance from the admin space, put it back to the value of the deployment, read the warnings, and register the Telegram bot.
slug: change-instance-settings
section: run-your-own-instance
last_updated: 2026-12-20
---

# Change instance settings from the admin space

The **Instance settings** screen lets you change how your instance behaves without a terminal and without a restart. This page shows how to change a setting, how to put it back, and what the screen tells you along the way.

*For administrators of an instance.*

Every setting on this screen also has an environment variable. @doc(hosting.configuration) lists them all, with their defaults. Use the screen when you want a change now, and the environment when you want it written down with the rest of your deployment.

## Open the screen

Choose **Admin space** in the top bar, then **Instance settings**, under **Instance** in the sidebar. If you do not see **Admin space**, you are not an administrator yet: see @doc(admin.first-administrator).

The settings are sorted in groups: **This instance**, **Accounts**, **Signing in**, **Signing in with an outside provider**, **Reminders and notifications**, **Files**, **API**, **What’s new**, **Testimonials** and **Outbound services**. Under them come the **Telegram bot** panel and, when there is something in it, **No longer used**.

## What each setting shows

Each setting is one line, with a sentence saying what it decides and a field holding the value your instance obeys now. Next to them:

- **Environment variable**: the name of the variable that supplies the value when nobody changed it here, such as `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Put back**: this button is there only when the value was changed on this screen. A setting without it still runs on the value of the deployment.
- A sentence such as “This instance was deployed with 5. That value is no longer the one obeyed.”, when the value saved here differs from the one in the environment.

## Change a setting

Say sign in links expire too fast for the people on your instance. By default a link works for 5 minutes, and you want 15.

::::steps
:::step title="Find the setting"
Under **Signing in**, find “How long a sign in link stays usable.”
:::

:::step title="Type the new value"
Replace the value with `15`, then choose **Save**. A setting that is on or off offers **Yes** and **No** instead of a field.
:::

:::step title="Confirm it is you"
A card named **Confirm it is you** asks for your password. You can also use a passkey if you have one, or choose **Send me a link to confirm** to receive a link by email. Once you have confirmed, Monica saves the setting. You are not asked again for a little while.
:::
::::

The change applies to every account. It governs from the next page anybody opens, and background work picks it up within about a minute. Work that was already running finishes under the old value.

Monica refuses a value that makes no sense, and says why under the field. A number must be a whole number of at least 1. The default page size of the API cannot be above its largest page, and the free storage limit cannot be above the paid one.

## Put a setting back

A value saved here wins over the environment variable for as long as it is stored. Editing the environment has no effect on that setting until you remove the stored value.

To remove it, choose **Put back**, then **Put it back**, and confirm it is you. The instance goes back to the value its deployment supplies, and the **Put back** button disappears.

## Secrets

A secret, such as the password of your mail server, is never shown back. The field stays empty, and the screen only says “A secret is set. It is never shown back.” or “No secret is set.”

To replace a secret, type the new one, such as `your-new-secret`, and save. Saving an empty field keeps the secret as it is. To drop a secret stored here, choose **Clear**, then **Clear it**. If the environment supplies a secret, the instance uses that one again.

## Settings you cannot change here

A setting you cannot change stays on the screen, with the reason under it:

- “Settled by the deployment of this instance.” The setting describes the deployment itself. Whether the instance is self hosted is the one setting of this kind, and only the environment decides it.
- “Unavailable on this server, because its package is not installed.” The setting belongs to something that needs an optional package: Telegram, text messages, or one of the outside sign in providers. Install the package first.

## Warnings before a risky change

A few changes take something away. For those, the first click on **Save** shows a warning, and you choose **Save** again to go ahead.

| Change | What happens |
| --- | --- |
| Switching sign in links off | Links already emailed stop working, and whoever holds one needs another way in. |
| Opening registration | Anybody who reaches the instance can create an account until you close it again. |
| Switching testimonials off | Nobody can share or edit a testimonial any more. |
| Keeping notifications for fewer months | Older notifications are removed on the next clean up, for good. |
| Keeping unattached files for fewer days | Files detached longer ago can be removed, and restoring a record no longer brings them back. |
| Replacing the Telegram bot token or secret | Telegram stops reaching the instance until you register the bot again. |

The Telegram warning shows only while the bot is registered and up to date.

## The Telegram bot panel

People connect Telegram by talking to a bot, and Telegram only passes on what they say once it knows the address of your instance. The **Telegram bot** panel tells Telegram that address.

The panel shows whether the bot is registered and since when, and the **Address given to Telegram**. If something changed since the registration (the address of the instance, the bot token or the secret), it says the registration is out of date and asks you to register again.

:::note
Telegram needs the `laravel-notification-channels/telegram` package, which the Docker image does not carry. Without it, the three Telegram settings are read only and the buttons of the panel do nothing.
:::

1. Under **Outbound services**, save the token of your bot.
2. Choose **Generate a secret**. Monica stores a new random secret, which Telegram uses to prove its calls. You never see it. If a registration relies on the current secret, a warning asks you to choose **Generate a secret** a second time.
3. Choose **Register with Telegram** and confirm it is you.

When **Register with Telegram** is not available, the panel says what is missing: “Set the bot token first.”, “Set the secret first.”, or that Telegram only calls an HTTPS address it can reach from the internet. If the address of the bot is empty, registering fills it in from what Telegram reports.

**Check with Telegram** changes nothing and needs only the token. It tells you where Telegram sends messages now (to this instance, somewhere else, or nowhere) and whether the last delivery failed. It cannot confirm the secret, because Telegram does not say which one it holds.

## Values no longer used

When a newer version of Monica drops a setting, a value you saved for it stays stored, and nothing reads it any more. Monica keeps it and lists it under **No longer used** by its name, so an upgrade never removes one of your decisions silently.

To tidy the screen, choose **Remove**, then **Remove it**, and confirm it is you. This changes nothing in how the instance behaves.

## What is recorded

Every change, every value put back, every value removed and every registration of the bot is written in the **Administrator log**. For a secret, the log says that it changed and never what it holds.

## Next steps

- @doc(hosting.configuration) for every setting and its default.
- @doc(admin.flags) to release a capability that is still being built.
- @doc(admin.overview) for the rest of the admin space.
