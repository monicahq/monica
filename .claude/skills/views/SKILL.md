---
name: views
description: Conventions for Blade views and components, accessibility and right to left layout. Use when creating or modifying anything under resources/views.
---

# Views

## General

- `resources/views/app/<domain>/...`, mirroring the controller folders. Kebab-case names.
- Partials start with `_`, sit next to the view using them, and get every variable they need passed explicitly: `@include('app.settings.account.security._change-password', ['viewModel' => $viewModel])`. One needing nothing (copy and routes only) takes no second argument.
- No domain logic and no computed data: the view reads its view model. A `@php` block only shapes an existing value for display (class names, an alias, a route, a state mapped to a tone and label); never a query, an Action or a product decision. Same inside components.
- Every view responsive.
- Spacing between children with `space-x`/`space-y`, not margins on each child.

## Components

Anonymous, in `resources/views/components`, with `@props([...])` and one `@var` per prop. A class in `app/View/Components` only for a layout or a component with logic of its own. When to extract one: [components.md](../../rules/components.md).

## Accessibility

WCAG 2.2 AA on every screen touched (principle IX).

- Semantic HTML. `<button>` for actions, `<a>` for navigation, never a clickable `<div>` or `<span>`.
- A real label on every control, never a placeholder alone.
- `aria-label` on icon-only buttons and links. Decorative icons and images `aria-hidden="true"` or `alt=""`; meaningful images get short alt text.
- No ARIA where native HTML already says it. Every referenced id (`aria-labelledby`, `aria-describedby`, `aria-controls`) exists and is unique.

## Right to left

Arabic mirrors the page (`dir` on `<html>` from `AvailableLocales::direction()`). A physical class stays on its side and nothing fails, so every class, in Blade, `@php`, `resources/js` and `app.css`, works in both directions.

| Never | Always |
| --- | --- |
| `ml-*`, `mr-*`, `pl-*`, `pr-*` | `ms-*`, `me-*`, `ps-*`, `pe-*` |
| `left-*`, `right-*` | `start-*`, `end-*` |
| `text-left`, `text-right` (also with `rtl:`) | `text-start`, `text-end` |
| `border-l*`, `border-r*` | `border-s*`, `border-e*` |
| `rounded-l*`, `rounded-r*`, `rounded-tl*`… | `rounded-s*`, `rounded-e*`, `rounded-ss*`… |
| `scroll-ml-*`, `scroll-pl-*`… | `scroll-ms-*`, `scroll-ps-*`… |
| `float-left`, `clear-left`… | `float-start`, `clear-start`… |

- In `app.css`: `margin-inline-start`, `padding-inline-end`, `inset-inline-start`, `border-start-start-radius`, never `margin-left`, `right`, `border-top-left-radius`.
- Already direction aware: `mx-*`, `px-*`, `inset-x-*`, `space-x-*`, `divide-x`, `gap-*`, `justify-*`, `items-*`.
- Transforms are not: `translate-x-*`, `rotate-*`, `origin-left/right` that move or point sideways get their `rtl:` counterpart (`peer-checked:after:translate-x-4 rtl:peer-checked:after:-translate-x-4`). Exception: centring with `left-1/2 -translate-x-1/2`.
- An icon pointing along the reading direction (chevron, back or next arrow) gets `rtl:rotate-180` or `rtl:-scale-x-100`. One pointing nowhere stays.
- JavaScript computing an offset or reading arrow keys checks `document.documentElement.dir` (`x-screenshot-gallery`, `resources/js/mcp-docs.js`).
- `dir` on an element is for content only (`dir="ltr"` on a phone number, `dir="auto"` on user text), never to repair a layout.

Before calling a screen done, check your classes against the table and open it in Arabic.
