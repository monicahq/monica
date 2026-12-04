---
name: views
description: Conventions for defining views. Use when the user wants to create or modify views, including Blade templates.
---

<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Views

## General

- View names MUST be kebab-case, and views MUST be stored in the `resources/views` folder.
- Views of the logged in app live under `resources/views/app`. They MUST be grouped by major domains of the application (`admin`, `auth`, `marketplace`, `settings`, `vaults` and so on), and they MUST match the controller folder structure.
- View partials MUST be prefixed with an underscore, and MUST be stored in the same folder as the view that uses them.
- You MUST NOT put domain logic in a view.
- You MUST NOT compute data in a view. The controller builds a view model and hands it to the view,
  and the view only reads it.
- A `@php` block is for presentation and nothing else: naming a set of classes, aliasing a view model
  call into a local variable, building a route, mapping a state to a tone and a label. It MUST NOT
  query the database, call an Action, or decide anything the product cares about. It turns a value
  that was already computed into what the screen shows. The same rule applies inside a component.
- Every view and component opens with the `{{-- --}}` line, the licence notice and the `@var` block
  described in [code-style.md](../../rules/code-style.md).
- When passing variables to a partial using `@include`, you MUST explicitly pass all required variables. Relying on the parent scope is not enough, even though Blade makes those variables reachable, because a partial that names what it needs can be read on its own.

```blade
{{-- Good: the partial says what it needs. --}}
@include('app.settings.account.security._change-password', ['viewModel' => $viewModel])

{{-- Bad: it happens to work, and nothing says why. --}}
@include('app.settings.account.security._change-password')
```

  A partial that needs no variable of its own, such as one built only out of copy and routes, is included without a second argument.

- You MUST make sure each view is responsive.


## Accessibility

- Every screen a change touches MUST meet WCAG 2.2 AA. The constitution makes that a delivery condition (principle IX).
- You MUST use semantic HTML elements when possible.
- You MUST NOT use a clickable <div> or <span>. Use a <button> for actions and an <a> for navigation.
- Placeholder text MUST NOT be used as the only label for a form control.
- Icon-only buttons and links MUST have an explicit aria-label.
- Decorative icons and images MUST be hidden from assistive technologies using aria-hidden="true" or an empty alt="".
- Meaningful images MUST have concise, descriptive alt text.
- You MUST NOT add ARIA attributes when native HTML already provides the correct semantics.
- When ARIA is necessary, all referenced IDs, such as aria-labelledby, aria-describedby, and aria-controls, MUST point to existing unique elements.

## CSS

- Instead of using margin and padding between elements, you MUST use `space-x` or `space-y` in div to create consistent spacing between child elements.

### Right to left

Arabic (`ar_SA`) is written right to left, and every layout sets `dir` on `<html>` from
`AvailableLocales::direction()`. A class that names a physical side stays on that side when the page
is mirrored, so the screen is wrong for an Arabic reader and nothing fails. Every class you write
MUST therefore hold in both directions. This applies to Blade, to a class string built in a `@php`
block or in `resources/js`, and to `resources/css/app.css`.

You MUST write the logical utility, never the physical one:

| Never | Always |
| --- | --- |
| `ml-*`, `mr-*` | `ms-*`, `me-*` |
| `pl-*`, `pr-*` | `ps-*`, `pe-*` |
| `left-*`, `right-*` | `start-*`, `end-*` |
| `text-left`, `text-right` | `text-start`, `text-end` |
| `border-l*`, `border-r*` | `border-s*`, `border-e*` |
| `rounded-l*`, `rounded-r*`, `rounded-tl*`, `rounded-tr*`, `rounded-bl*`, `rounded-br*` | `rounded-s*`, `rounded-e*`, `rounded-ss*`, `rounded-se*`, `rounded-es*`, `rounded-ee*` |
| `scroll-ml-*`, `scroll-mr-*`, `scroll-pl-*`, `scroll-pr-*` | `scroll-ms-*`, `scroll-me-*`, `scroll-ps-*`, `scroll-pe-*` |
| `float-left`, `float-right`, `clear-left`, `clear-right` | `float-start`, `float-end`, `clear-start`, `clear-end` |
| `text-left rtl:text-right` | `text-start` |

In `app.css`, the same rule reads `margin-inline-start`, `padding-inline-end`, `inset-inline-start`
and `border-start-start-radius`, never `margin-left`, `right` or `border-top-left-radius`.

- `mx-*`, `px-*`, `inset-x-*`, `space-x-*`, `divide-x`, `gap-*`, `justify-*` and `items-*` already
  follow the direction of the page. Write them as they are.
- A transform does not follow the direction. `translate-x-*`, `-translate-x-*`, `rotate-*`,
  `origin-left` and `origin-right` MUST come with their `rtl:` counterpart whenever they move or
  point something to one side: `peer-checked:after:translate-x-4 rtl:peer-checked:after:-translate-x-4`.
- An icon that points along the reading direction (a chevron, a back arrow, a "next" arrow) MUST be
  mirrored with `rtl:rotate-180` or `rtl:-scale-x-100`. An icon that points nowhere (a check, a
  bin, a clock) is left alone.
- One exception: centring. `left-1/2 -translate-x-1/2` puts the middle of an element on the middle
  of its parent, which is the same place in both directions, so it stays as it is.
- JavaScript that computes an offset or reads an arrow key is the same defect in another place. Read
  the direction from `document.documentElement.dir` before you decide, as `x-screenshot-gallery`
  and `resources/js/mcp-docs.js` do.
- Never set `dir` on an element to repair a layout. It is for content: `dir="ltr"` on a phone
  number, `dir="auto"` on a line somebody wrote. Running text keeps its own direction through the
  `unicode-bidi: plaintext` rule in `app.css`.

Before you call a screen done, read every class you added against the table above, then open the
screen in Arabic and look at it. Nothing else catches a physical class.

## Blade components

- Components are anonymous. You MUST write the blade file in `resources/views/components`, declare
  what it takes with `@props([...])`, and document it in a `{{-- --}}` block at the top with one
  `@var` per prop. A component class in `app/View/Components` is
  written only when an anonymous component is not enough: a layout (`Shell`, `AccountLayout`,
  `AdminLayout`, `GuestLayout`, `MarketplaceLayout`), or a component that needs logic of its own
  (`NotificationBar`, `Breadcrumb\Vault`, `Vault\Sidebar`).
- Every template, a component included, MUST open with a one line `{{-- --}}` comment saying what the
  view is, then the licence notice, before the `@var` block. The rule and its examples are in
  [code-style.md](../../rules/code-style.md).
- Extract a component when the same markup stands in three files, or in two when it carries an
  accessibility contract. The rule is in [components.md](../../rules/components.md).
