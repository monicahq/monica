---
id: import.vcard
title: Import a vCard file
description: Bring the contacts of a .vcf file into a vault, see what the file holds first, and choose what happens to people the vault already has.
slug: import-a-vcard-file
section: sharing-export-and-sync
last_updated: 2026-12-20
---

# Import a vCard file

A vCard file, ending in `.vcf`, is what a phone, a mail provider or another contacts application exports. It holds one contact or many. Monica reads it, shows what it holds, and adds the contacts to a vault once you confirm.

You can start the import in two places:

- **From the People page of a vault.** The contacts go into that vault, and nothing asks you where.
- **From the Import screen of your settings.** You choose the vault, or name a new one, once the file is read.

## Before you start

- **A way to confirm it is you.** When you choose **Read this file**, Monica asks you to confirm it is you, with your password, a passkey or a link sent to your email address.
- **A vault for the contacts, or room for a new one.** The free plan limits how many contacts and vaults an account holds, as @doc(reference.limits) lists. If the file would cross a limit, Monica refuses to start and says which one.

## Import the file into a vault

::::steps
:::step title="Open the import from the vault"
Open the vault, then **People**. In the menu next to **Add somebody**, choose **Import a vCard file**. The screen names the vault the contacts will go into.
:::

:::step title="Choose the file"
Choose your `.vcf` file and select **Read this file**. Nothing is written yet. Monica lists how many contacts the file holds and how many emails, phone numbers, addresses and photos they carry.
:::

:::step title="Start the import"
The vault is shown, and cannot be changed. Select **Start the import**. When it ends, you receive an email and the screen shows how many contacts came over and which cards were left out.
:::
::::

This way takes a vCard file only. An export of Monica sent from a vault is refused once read, and the reason sends you to the Import screen of your settings.

## Import the file from the settings

::::steps
:::step title="Open the import screen"
Open **Settings**, then **Import**. The screen lists each kind of file it accepts: an export of Monica 4 and an export of Monica, both ending in `.json`, and a vCard file, ending in `.vcf`.
:::

:::step title="Choose the file"
Choose your `.vcf` file and select **Read this file**. Nothing is written yet, and Monica lists what the file holds.
:::

:::step title="Choose the vault"
Choose an existing vault, or name a new one. A vCard file never asks which contact is you, since it names nobody.
:::

:::step title="Start the import"
Select **Start the import**. When it ends, you receive an email and the screen shows how many contacts came over and which cards were left out.
:::
::::

## When people are already in the vault

Each imported contact remembers the identifier of the card it came from. When the vault already holds contacts made from cards of this file, Monica says how many and asks once for all of them:

- **Leave them out.** This is the choice already selected.
- **Add them again as new contacts.** Each pair then appears on the Duplicates screen, where you can merge them.

An import only adds contacts. It never changes, merges into or replaces a contact the vault already holds.

## What comes over

Every name, email address, phone number, postal address, birthday and embedded photo comes over. What the contact template has no field for stays on the contact’s card, and the report counts it. A photo given as a web address is not downloaded, and the report counts it as not brought over.

Some cards are left out, and the report lists each one with its position in the file and the name it carried:

- a card that is damaged or cut off;
- a card with no name, organisation, nickname, email address or phone number;
- a group card, which lists other cards as members.

Every card of the file is either imported or listed, so none disappears silently.

## Undo an import

While the import is writing, select **Stop the import**, then **Stop and undo it**, to remove everything it wrote. Your account is left as it was before it started.

## Next steps

- @doc(export.vcard) to take a contact out as a file.
- @doc(import.monica-classic) to move from Monica Classic.
