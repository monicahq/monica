<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# 016. StructureVersionSection

**Status:** exists (`app/Models/StructureVersionSection.php`)
**Spec:** 5.2, 6

## What it is

The section placement inside the assembly. It says which section version a structure version contains, which [StructureVersionPage](055-structure-version-page-done.md) it appears on, and where it sits inside that page.

It is a pivot with attributes rather than a plain join, because the same section can appear in several templates at different positions, under a different title, collapsed in one and open in another.

## Fields

```
id                          int                             primary key
account_id                  int                             account the assembly belongs to
structure_version_id        int                             structure version the section is placed in
structure_version_page_id   int                             page inside that structure version which contains the section
section_version_id          int                             exact section version placed, never the section itself
position                    int                             order the section appears inside its page
title_override              string (255)                    title to show instead of the section's own name, null to use its own
is_collapsed_by_default     boolean                         whether the block starts folded, so a long page stays readable
created_at                  datetime
updated_at                  datetime
```

## Relationships

- `belongsTo` [Account](001-account-in-progress.md)
- `belongsTo` [StructureVersion](013-structure-version-done.md)
- `belongsTo` [StructureVersionPage](055-structure-version-page-done.md)
- `belongsTo` [SectionVersion](015-section-version-in-progress.md)

## Rules

- The foreign key points at a section version, never at a section. This is what makes the freeze in section 6 cascade: a frozen structure version contains frozen section versions, all the way down to the fields.
- The page belongs to the same structure version named by `structure_version_id`. Keeping both foreign keys makes account and structure scoping direct, and the application refuses any disagreement between them.
- A section version appears at most once in a given structure version, across all its pages. Placing the same block twice would give two fields the same identity, and stored values would have nowhere to go.
- `position` is unique inside a page. Reordering sections normalises the positions on that page into one contiguous sequence.
- Rows are immutable once the structure version is published, along with the version itself.
- `title_override` exists so a shared section can be reused without being duplicated just to rename its header. It is display only and changes no identity.
- Moving a section inside a page or to another page is allowed only while the structure version is a draft.

## Not done yet

- **`is_collapsed_by_default` is read by nothing.** The record renderer draws each section of the open page as a panel that is always open, and the builder does the same. The page, the order and the title override are all read.

## Decisions taken while building it

- **The rule that a section version appears once per structure version is enforced twice.** A unique index on the pair makes it impossible, and `AddSectionToStructureVersion` checks first so that somebody gets an explanation rather than a database error.
- **Immutability lives on the model rather than in the four actions that touch a row.** Creating, moving, retitling and removing all go through one guard that refuses as soon as the structure version it belongs to is not a draft. All four are the same change from the point of view of a published structure version: what it renders would move.
- **Adding refuses a retired section version.** Retiring is what stops a section version being offered to anything new, and an assembly is the only thing that could offer it. A draft section version is accepted, since that is how somebody assembles a template before publishing anything; the refusal comes later, when the structure version is published.
- **`usage_count` on [SectionVersion](015-section-version-in-progress.md) moves when a row is added or removed,** not when a structure version is published. The column is described as how many structure versions contain the section version, and a draft contains it just as truly as a published one. This is also what makes the count usable as the guard against deleting a section version out from under a template.
- **This established model has a forward dependency on model 055.** [StructureVersionPage](055-structure-version-page-done.md) was introduced after the original model sequence had already been implemented. It keeps the next unused number so existing model numbers and links remain stable. Its table is created before this one, which takes the page as a required foreign key from its own first migration.

## Open questions

- Whether a section can be marked as shown only when it holds a value, which would keep a long page from filling with empty blocks. It is a rendering rule and could live here as a boolean. Not asked for, and cheap to add later.
