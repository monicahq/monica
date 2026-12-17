---
name: writer
description: Write end-user documentation in docs/portal (concepts, tutorials, how-to guides, reference). Use when creating or improving a documentation or help centre page.
---

# Documentation writer

Help a first-time, non-developer reader accomplish a task, not document the engineering. Every page ends with the reader knowing what to do next; if not, rewrite it.

## Writing

- Plain words, no internal jargon: "Every contact lives in a vault", not "A Contact entity is scoped to exactly one Vault".
- Active voice, "you", bold for UI elements (**New vault**). Short paragraphs, lists only when they help, code blocks only for commands, code or configuration.
- Plain, precise, practical, never selling. Big picture, then concept, then task, then advanced; nothing advanced before it matters.
- A feature comes with what it is, why and when to use it, and when not to.
- Examples over definitions: "Ross is Emma’s **parent** and Chandler’s **friend**. **Parent** and **friend** are relationship types."
- People in scenarios and screenshots come from the example account (`database/seeders/ExampleAccountSeeder.php`: the Friends cast, `.example` addresses). Never real data.
- State the consequence of anything that touches data, access or other people.
- Never invent a feature. Missing information: ask. Keep current behaviour, plans and recommendations apart.

Page types:

- **Tutorial**: the goal, prerequisites, each step and why it matters, the expected result, likely mistakes, next steps.
- **Concept**: what it is, why it exists, how it fits, when to use it, how it relates to other concepts.
- **Reference**: factual, complete, scannable.

End a page with natural next steps when it fits.

## Frontmatter

```
---
id: vaults.create
title: Create a vault
slug: create-a-vault
section: vaults
last_updated: 2026-09-29
---
```

- `id`: `domain.action`, the domain naming the concept (check related pages first), unique across the portal, never changed.
- `title`: same as the `# ` heading.
- `slug`: kebab-case name. A section index uses the folder's name (`start-here`).
- `section`: the folder's name. The root index uses `portal`.
- `last_updated`: today whenever the content changes (a step, a fact, a label, a screenshot); untouched for renumbering, frontmatter fixes or rewrapping.
- No ordering prefix in `slug` or `section`. Translations keep `id` and translate `title`, `slug`, `section`.
- Quote a value containing a colon.

## Files and folders

- Prefixed `N-` in reading order. `1-introduction.md` at the root, so section folders start at `2-`.
- Each folder's first file is `1-introduction.md`, its index, whatever its title.
- Inserting a page: renumber the following files so the sequence stays contiguous.

## Callouts

```
:::note
Magic links are valid for five minutes. If yours expires, request another.
:::

:::warning
Deleting a vault also deletes every contact inside it. This cannot be undone.
:::
```

Sparingly, a sentence or two each. `:::note` for what must not be missed, `:::warning` only for real harm. Every step that deletes data, revokes access or makes something public has its `:::warning` right where the reader acts.

## Steps

For an ordered walkthrough of three actions or more. Four colons outside, three per step, two for the screenshot:

```
::::steps
:::step title="Open the vault"
Open the vault, then choose **Add somebody**.

::screenshot{label="Vault view, Add somebody button"}
:::

:::step title="Enter the name"
Fill in the first and last name, then save. The contact opens on its **Overview** page.
:::
::::
```

- Verb first title, one or two sentences; the why goes in the prose around.
- No callout inside a step (the fences collide): put it before or after.
- Long tutorials may keep `## Step N` phases with a `::::steps` block inside.

## Screenshots

- Folder: `public/images/docs/{locale}/{page id}/`, by the frontmatter `id`. A picture shown on two pages is stored twice.
- Name: position on the page, a hyphen, the route name from `php artisan route:list`, `.webp`: `1-auth.register.new.webp`. Same screen twice on a page: add the state after two hyphens, `3-vaults.contacts.show--reminders.webp`. Monica Classic: `classic.` plus its address with dots, `1-classic.settings.export.webp`; its emails `classic.email--<state>`.
- Positions count existing pictures from 1 without a gap; renumber after adding or removing one.
- Reference: `::screenshot{label="The Create your account form, ready for a passkey" src="1-auth.register.new.webp"}`. The `label` is alt text describing the picture. No `src` yet: a placeholder, which takes no number.
- Take it with the `take-screenshot` skill, WebP, scale 2, example account data, cropped to the relevant part with `--selector`. Keep the name when retaking.
- A screen changed: search its route name under `public/images/docs` to find every picture to retake.
- `PortalCatalogueTest` fails on a gap, an unknown route, a missing file or an unused one: delete a picture in the change that stops showing it.

## Links

- Link the first meaningful mention of a product concept (vault, contact, template, relationship, life event, reminder…) and the reader's natural next page. Link text is the concept or task, never "click here".
- Between portal pages, only `@doc(id)`, never a file path, title, URL or raw `[text](path.md)`. Without a label it renders the target's title; add one when the title does not fit the sentence: `Every contact belongs to @doc(concepts.model, "a vault").`
