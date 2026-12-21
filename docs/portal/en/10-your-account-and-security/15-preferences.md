---
id: account.preferences
title: Choose your language, formats and time zone
description: Set the language, time and date formats, number separators, time zone and the list of vaults Monica uses for you on every device.
slug: preferences
section: your-account-and-security
last_updated: 2026-12-20
---

# Choose your language, formats and time zone

Open your settings and choose **Preferences**. Each option saves as soon as you pick it, and follows you to every device you sign in from.

::screenshot{label="The Preferences screen, with Language, Time format, Date format, Number format, Links and the time zone picker" src="1-settings.preferences.index.webp"}

## Language and formats

- **Language** is the language Monica is shown in. Monica speaks 33 languages. The names of your contacts are also sorted the way that language sorts them.
- **Time format** is **24-hour**, as in 14:00, or **12-hour**, as in 2:00 PM.
- **Date format** decides the order of the day, the month and the year. The list shows each choice as an example date, such as 21/09/2026. The first one follows the usual order of your language.
- **Number format** decides the separators in a number. The list shows each choice as an example, such as 1,234.56. The first one follows your language.
- **Links** decides what the address of a vault or a person is written with: **Readable names**, such as `/vaults/personal/contacts/rachel-green`, or **Identifiers**, a string of letters and digits that never changes with a name. Addresses you already saved keep working either way.

The line at the foot of the section shows the time and the date as Monica will write them.

## Gravatar

Gravatar, at gravatar.com, is a free service where people attach a picture to their email address. Many websites use it to show a face next to a name. If Rachel Green has a Gravatar for `rachel@friends.example`, any site that knows that address can show her picture.

Turn on **Use Gravatar for contacts without a photo** to let Monica do the same. A person you have not given a photo then appears with the picture they chose on Gravatar, instead of their initials, everywhere Monica draws them: in lists, on their page, in search and on the dashboard. Monica tries their email addresses in the order their page shows them, and uses the first one that has a picture. A person with no Gravatar keeps their initials.

The setting is off until you turn it on. A photo you upload always comes first, so turning it on never replaces a picture you chose.

### What Gravatar learns

Monica asks Gravatar on your behalf, from its own server, never from your browser. Gravatar receives a scrambled form of the email address, which it cannot turn back into the address. It never receives the address itself, the person's name, your name or your IP address, and it never learns that the request came from you.

Monica keeps the picture it receives for up to a week, so Gravatar is asked rarely. The picture is only shown: it is not saved as the person's photo, and it is not part of an export or of what your phone synchronises.

:::note
An email address marked as sensitive is never sent to Gravatar.
:::

## Time zone

Search for the city you are in, or its country, and pick it from the list. You can also click the map, or choose **Use my device** to take the time zone your browser reports.

Your time zone decides how dates and times are written for you. It does not move the reminders you already set: each keeps the time zone it was created with, as @doc(reminders.how-they-work) explains.

## The list of vaults

When you sign in, Monica shows **Your vaults**, with one card for each of your vaults. If you keep everything in one vault, that list holds a single card you open every time.

In **Vaults**, turn off **Show the list of vaults** to skip it. Signing in, clicking the logo and leaving the settings then take you straight to your default vault. To open another vault, use the vault switcher at the top of the screen, which also offers **New vault**.

While the list is off, your default vault cannot be deleted, since it is where Monica takes you. Its **Delete this vault** button is greyed out and says why. To delete it, turn **Show the list of vaults** back on first. Your other vaults can still be deleted. @doc(vaults.delete) explains what deleting a vault removes.

If you have no vault at all, Monica shows **Your vaults** anyway, so you can make your first one.

## The language on the sign in screen

The language you pick on the sign in screen applies to that screen and to the rest of that visit, even over the one saved here. To change it for good, change it here.
