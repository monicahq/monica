---
id: customise.possessions
title: Add something you own
description: Record something you own in a vault, with its type, where it is kept, what it is worth and its tags.
slug: possessions
section: templates-and-customisation
last_updated: 2026-12-20
---

# Add something you own

A possession is something you own, recorded in one vault: a car, a watch, the good camera. It is of one @doc(customise.possession-types, "type"), may be kept at a @doc(customise.locations, "location"), and may carry @doc(customise.possession-tags, "tags").

Open a vault and choose **All possessions** in the sidebar. While the vault holds nothing yet, the screen explains what a possession keeps. Choose **Add your first possession**, or pick one of your types under **Or start from a type** to open the form with that type already chosen. Once the vault holds something, choose **Add a possession**.

## Find what you own

Once the vault holds something, **All possessions** opens on **All locations**: how many possessions the vault holds, across how many locations, and what they are declared to be worth. The possessions you featured come first under **Featured here**, and everything else follows by name, with its type, where it is kept and its value. A possession you lent carries a **Lent** badge. A possession with photos shows its main photo before its name, so you can spot it at a glance; the others show the icon of their type.

The column on the left lists your locations, each nested under the place it sits inside, with how many of this vault's possessions are kept there or anywhere inside it. Choose one to see only what it holds. The panel at the top gives its address, or the address it takes from the place around it, and a bar splitting its possessions between the places inside it. Possessions kept at the place itself are counted as **No specific spot**. Each location has its own address in the browser, so you can bookmark it or go back to it.

Values are added per currency and never converted, so a vault holding euros and dollars shows two totals. **Manage** beside the list opens your locations in the settings.

## Open a possession

Choose a possession in **All possessions** to open its page. The top of the page gives its type, where it is kept, its name, a star when it is featured, and its tags.

**Overview** shows its description, then under **Details** the fields of its type you filled in, in the groups the type defines. Fields left empty are not shown. Beside them, **Current estimated value** gives its latest @doc(customise.possession-valuations, "valuation"), where it comes from and how it moved from the one before, or its declared value while it has no valuation. A short list gives its type, where it is kept, its status, how and when you got it and who it came from (both read from its @doc(customise.possession-transactions, "transactions")), who insures it and for how much (read from its @doc(customise.possession-insurance, "insurance")), and how many you have when it is more than one.

**Timeline** gathers everything recorded in the other sections in one list, as @doc(customise.possession-timeline) shows. **Transactions** records the money and ownership changing hands for it, **Insurance** records how it is insured, one record per policy period, **Valuations** records what it is worth over the years, **Provenance** records @doc(customise.possession-provenance, "where it comes from") and who has held it, **Maintenance** records the @doc(customise.possession-maintenance, "work done on it"), one record per job, **Loans** records @doc(customise.possession-loans, "who has it") when it leaves your hands without changing owner, and **Locations** records @doc(customise.possession-locations, "where it is kept") now and everywhere it has been. The last section of the page, **Documents**, is listed but comes in a later release.

**Edit** opens the form you added the possession with, filled with what it holds: its name, its description, the fields of its type, where it is kept, its declared value, its tags and whether it is featured. Change what you need and choose **Save changes**. Its type cannot be changed. Emptying a field removes what it held.

Open the menu beside **Edit** to:

- **Add to featured** or **Remove from featured**. A possession you feature goes after the ones already featured.
- **Record a valuation**, which opens the form in **Valuations**.
- **Delete this possession**. You are asked first, and the possession goes with the values of its fields, its transactions, its insurance records, its maintenance records, its valuations, its provenance events and its photos. This cannot be undone.

## Change its tags

The tags under the name of a possession can be changed from its page.

- **Add a tag** opens a list of every tag of your account, each with the number of other possessions carrying it. Tick a tag to put it on the possession, and the list closes.
- Type to narrow the list. When no tag has the name you typed, **Create** makes it a new tag of your account and puts it on the possession. It takes the next colour of the palette, which you can change in @doc(customise.possession-tags, "Possession tags").
- The cross on a tag, or unticking it in the list, takes it off. You are asked first. The tag stays in your account for your other possessions.

Move through the list with the arrow keys, press Enter to tick or untick, and Escape to close it.

## Add photos

A photo makes a possession easy to recognise, and shows what it looked like when you recorded it. The photos sit in **Photos**, under the top of the possession's page, and the main one also appears in a circle beside its name.

While it has none, choose **Choose photos**, or drop JPEG, PNG or WebP images on the block. Once it has some, choose **Add photos** or the **Add** square beside the small photos, or drop images on the block. The photos are sent one after the other, each with its progress. You can cancel one that has not finished, and keep using the page meanwhile. A photo that cannot be added says why, and **Dismiss** takes the line away.

A possession holds up to ten photos. Once it holds ten, **Add photos** stays on the page but cannot be used, and the block says to remove one first.

Each photo is made smaller, to at most 2048 pixels on its longest side, and saved as WebP, without the place it was taken or the camera it came from. This keeps your photos small in your account's storage. The original image is not kept, so keep your own copy when you need it at full size.

The first photo you add becomes the **Main photo**. One photo is shown large, and the others sit beside it, smaller, in the order you added them, the main one marked with a star.

- Choose a small photo, or the previous and next buttons, to show another one large.
- Choose the large photo to see it full screen. Move between photos with the arrow keys or the previous and next buttons. Press Escape, choose **Close** or click beside the photo to close it.
- **Make main photo** under the large photo puts it in the main place.
- **Remove** under the large photo deletes it, once you confirm with **Remove photo**. Removing the main photo makes the next one the main photo.

:::warning
A removed photo cannot be brought back. To show it again, add it from your own copy.
:::

## Name it and pick its type

::::steps
:::step title="Name it"
Type what it is in **Name**, such as `World’s Best Boss mug`. The name and the type are the only things you have to fill in.
:::

:::step title="Pick its type"
Open **Type** and choose one. Type a few letters to narrow the list, move with the arrow keys and press Enter, or press Escape to close it. The types you used last in this vault are listed first, and offered again as quick choices under the picker.
:::

:::step title="Fill in its fields"
The fields of the type appear under the picker, in the groups the type defines. They are all optional. Choosing another type replaces them.

::screenshot{label="The Add a possession form for a Jewellery possession, showing the name, the type and its fields, the location, the declared value and the tags" src="1-possessions.new.webp"}
:::
::::

## Say where it is kept

Choose a place under **Location**. Each place is shown with the places it sits inside, such as `Home › Living room`. When the place or one around it has an address, the form shows it and says where it comes from. A place that is missing is added from **Add a location**. The place you choose opens the first @doc(customise.possession-locations, "stay") of the possession, and changing it later on the edit form records a move.

## Say what it is worth

Under **What it is worth**, **Declared value** is what it would cost to replace today, in the currency you pick. The currencies offered are the ones of your @doc(customise.value-lists, "Currencies list"), and the first one is the currency of your language when the list holds it. To count in another currency, add it to that list first. Once the possession is added, what it is worth on a given day is better recorded as a @doc(customise.possession-valuations, "valuation"), which then takes the place of the declared value.

How you got it is not asked here. Once the possession is added, record the purchase, gift or inheritance as a @doc(customise.possession-transactions, "transaction").

## Tag it

Type a tag and press Enter or a comma. A tag your account already has is reused, even written in different capitals, and suggested as you type. Any other word becomes a new tag of your account when you save. Backspace in the empty box removes the last tag.

## Feature it

Tick **Feature this possession** to place it at the top of **All possessions**, after the possessions already featured.

Photos are added from the page of the possession once it is added, under **Photos**.

## From the API or an assistant

Everything on this screen can also be done through the [API reference](/docs/api) and by an assistant connected as the [MCP guide](/docs/mcp) explains. Photos are listed, added, made main and removed through the API; an assistant sees the photos of a possession it reads, but does not add or remove them.
