<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# 044. MarketplaceCategory

**Status:** exists (`app/Models/MarketplaceCategory.php`)
**Spec:** 7

## What it is

One of the categories an author picks from when publishing: Health, Finance, Animals, and so on.

Section 7 is specific and the reasoning is worth keeping: the list is maintained by us, and there are no free tags. A catalogue with open keywords becomes unreadable, and the whole value of the marketplace is that somebody can find the medical follow up block without wading through forty near duplicates.

This is the one model in the folder that is not owned by an account. It is instance level data, shared by every account, seeded from `database/data`.

## Fields

```
id                          int                             primary key
key                         string (64)                     stable identifier, used in URLs and by the API
name_translation_key        string (255)                    translation key of the name, since the catalogue reads in the user's language
description_translation_key string (255)                    translation key of the description
icon                        string (64)                     icon shown on the category card
parent_id                   int                             category it sits under, null for a top level one
position                    int                             order categories are listed in
is_active                   boolean                         whether new content can be published into it
listing_count               int                             how many published listings it holds
created_at                  datetime
updated_at                  datetime
```

## Relationships

- `belongsTo` self as parent
- `hasMany` self as children
- `hasMany` [MarketplaceListing](045-marketplace-listing-done.md)

## Rules

- Only we create categories. There is no user path to adding one, and no free tagging (7).
- Names and descriptions are translation keys, not stored strings. The catalogue is browsed by people in every language the product supports (3.7), and categories are ours to translate, unlike the content inside them.
- One level of nesting at most. Deeper trees are how a catalogue becomes unbrowsable again by a different route.
- Deactivating a category stops new publications into it and keeps existing listings reachable.
- `listing_count` is maintained on publication and on withdrawal.

## Open questions

- ~~The actual list of categories.~~ Answered. Eight top level categories ship, and no nesting: Health, Family, Work, Finance, Animals, Home, Hobbies, Travel. They live in `App\Enums\MarketplaceCategoryEnum` and are seeded by `Database\Seeders\MarketplaceCategorySeeder`, which is written to be run again on every deployment. The list grows from what people actually publish, and `parent_id` is there for the day one of them needs splitting.
