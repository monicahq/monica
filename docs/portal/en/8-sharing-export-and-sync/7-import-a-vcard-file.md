---
id: import.vcard
title: Import a vCard file
description: Bring the contacts of a .vcf file into a vault, see what the file holds first, and choose what happens to people the vault already has.
slug: import-a-vcard-file
section: sharing-export-and-sync
last_updated: 2026-12-10
---

# Import a vCard file

A vCard file, ending in `.vcf`, is what a phone, a mail provider or another contacts application exports. It holds one contact or many. Monica reads it, shows what it holds, and adds the contacts to a vault you choose once you confirm.

## Before you start

- **A way to confirm it is you.** The import screens ask for your password, or a link sent to your email address, before they open.
- **A vault for the contacts, or room for a new one.** The free plan limits how many contacts and vaults an account holds, as @doc(reference.limits) lists. If the file would cross a limit, Monica refuses to start and says which one.

## Import the file

::::steps
:::step title="Open the import screen"
Open **Settings**, then **Export and import**.
:::

:::step title="Choose the file"
Choose your `.vcf` file and select **Read this file**. Nothing is written yet. Monica lists how many contacts the file holds and how many emails, phone numbers, addresses and photos they carry.
:::

:::step title="Choose the vault"
Choose an existing vault, or name a new one. A vCard file never asks which contact is you, since it names nobody.
:::

:::step title="Start the import"
Select **Start the import**. When it ends, you receive an email and the screen shows how many contacts came over and which cards were left out.
:::
::::

## When people are already in the vault

Each imported contact remembers the identifier of the card it came from. When the vault you chose already holds contacts made from cards of this file, Monica says how many and asks once for all of them:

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

While the import is writing, select **Stop the import** to remove everything it wrote. Your account is left as it was before it started.

## Next steps

- @doc(export.vcard) to take a contact out as a file.
- @doc(import.monica-classic) to move from Monica Classic.
