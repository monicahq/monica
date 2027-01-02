---
id: export.vcard
title: Export a contact as a vCard
description: Download one contact as a .vcf file that any address book can import, to hand it over once.
slug: export-a-vcard
section: sharing-export-and-sync
last_updated: 2026-12-20
---

# Export a contact as a vCard

A vCard is a small file, ending in `.vcf`, that any address book can read: the contacts app on a phone, an email program, or another copy of Monica. Export one when you want to hand a contact over once, or keep a copy of somebody before you delete them.

## Export a contact

::::steps
:::step title="Open the contact"
Open the page of the person you want to export, such as Joey Tribbiani.
:::

:::step title="Export"
Open the menu next to **Edit contact** and choose **Export as vCard**. Your browser downloads a file named after the contact, such as `joey-tribbiani.vcf`.

::screenshot{label="The top of Joey Tribbiani’s page, with the Edit contact button and the menu button beside it" src="1-contacts.show.webp"}
:::

:::step title="Open it elsewhere"
Open the file on the device or in the program that should receive the contact. Most address books import it straight away.
:::
::::

## What the file holds

The file holds what an address book understands: the name, the nickname, the birthday and the other yearly dates, the email addresses, the phone numbers, the postal addresses, the website, the categories and the photo. Everything else you wrote in Monica, such as notes, relationships and life events, stays in Monica.

:::warning
The file includes fields you marked sensitive. Anybody who receives it can read them. To share only some details, use @doc(sharing.create-link, "a sharing link") instead.
:::

## More than one contact

- **A group.** On a group’s page, open the menu next to **Add somebody** and choose **Export as vCard**. The file holds the group’s own card, then a card for each person in it.
- **A whole vault or your whole account.** **Export** in your settings, or **Export this vault** in the vault’s settings, prepares a Monica export, a `.json` file rather than a vCard, that you can download for seven days.

To bring a file of contacts in, follow @doc(import.vcard). To bring contacts in from a phone, or keep a phone and a vault in step all the time, set up [CardDAV and CalDAV](/docs/carddav). It works in both directions.

## Next steps

- @doc(integrations.overview, "Connect Monica to other tools") for continuous sync.
