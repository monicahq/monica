# Components

## Look in `resources/views/components` before writing markup

List the folder before every new screen and every block copied from another one. Hand written copies drift. The ones most often rewritten by hand:

| Component | What it draws |
| --- | --- |
| `x-settings.page` | The whole shell of a settings screen: the way back, the list of settings, the body |
| `x-auth-page` | The whole shell of a sign-in screen: the card on one side, the quote on the other |
| `x-page-header` | The title of a screen, the line under it, and an `actions` slot |
| `x-page-section` | One band of a screen: a heading, a line saying what it is for, and the thing itself |
| `x-list-panel` | A panel holding a list, its empty state, and the way to ask for more |
| `x-detail-list` + `x-detail-list.row` | A run of labelled values, one to a line |
| `x-sortable-row` + `x-position-form` | A row reordered by dragging, and the form recording where it landed |
| `x-delete-action` | A quiet destroy button, the card that asks first, and the warning that it is final |
| `x-delete-section` | A red panel deleting the screen's own record, what goes with it, and the button |
| `x-actions-menu` + `x-actions-menu.item` | The button unfolding the other actions, its menu, and one line of it |
| `x-copy-button` | Puts a value on the clipboard and says whether it worked |
| `x-help` | A help bubble (see the `help-bubbles` skill) |
| `x-code-value` | A value meant to be copied exactly, in a fixed-width face |
| `x-caption` | The small capitals word naming what sits under it |
| `x-timestamp` | A moment, machine readable, spelled out on hover |
| `x-back-link` | The way back out of a screen, in the top bar |
| `x-auth-footnote` | The line under a sign-in card offering the other way in |
| `x-breadcrumb.vault` | A trail inside a vault, starting at the vault |
| `x-combo-box` | A list of labels that turns into a free text box when the open one is picked |

Each component opens with a line saying what it is and a `@var` block of its props: read it before calling it.

## Named class recipes

Write `focus-ring`, `focus-ring-inset`, `focus-ring-field` and `dim-when-busy` (declared with `@utility` in `resources/css/app.css`), never their long form. `focus-ring` answers the element's own `:focus-visible`; a control styled from a sibling or parent (`peer-focus-visible:`, `has-focus-visible:`, `focus-within:`) writes its ring out.

## When to extract

- At **three files** holding the same markup. Count files, not occurrences: copies inside one file are that file's business.
- At **two files** when the markup carries a behavioural or accessibility contract: ARIA naming and state, the keyboard way out, the dismissal, and the Alpine state tying them (as `x-actions-menu`). The exception covers the contract only, not the content placed inside it.
- Read every call site first. Two blocks doing the same job are not always the same markup; where sites differ on a property, that is a prop with a `match`, never one look forced on all of them.

## Writing a component

- **A property belongs to the base or to the variants, never both.** In a `$base` plus `match` class string, two utilities on the same property have equal specificity and Tailwind's emission order decides, not the string. Read `$base` and every branch side by side; check a suspected clash in the built CSS (the later byte offset wins). The same holds for classes a caller passes through `$attributes`: a property the base names gets a prop, or the caller accepts the base.
- **A slot binds to the component tag lexically enclosing it.** A component cannot fill its caller's slot, so a block that must reach into an enclosing component is extracted with it (why "Load more" is part of `x-list-panel`).
- **A wrapper forwards every slot of what it wraps.** `x-shell` reads `breadcrumb`, `sidebar`, `actions`, `footer`; an unforwarded slot silently renders nothing.
- **No Alpine attribute on `x-dynamic-component`**: its attributes become PHP variables (`$@click`) and the screen returns a 500. Use the real tag (`<x-button :variant="$variant" @click="...">`).
- **`$el` is the clicked element, `$root` the nearest `x-data`**, often a shared component's (`x-icon-button` has its own). To find its own markup, a component takes the acted element and walks up to a marker: `@click="addField($el)"`, then `el.closest('[data-field-editor]')` (`resources/js/life-event-type-fields.js`). Otherwise `querySelector` returns null and the button silently does nothing.
- **`@js()` is not compiled inside a component tag**, and can swallow the surrounding `@if`/`@else` into a 500. Put the Alpine expression on real markup; controls switching together go in a `<fieldset>` carrying `x-show` and `:disabled`, which also keeps hidden ones out of the submission.
- **A Blade comment inside `@php` prints the block to the page.** Use `//`.
- **Accept a collection or an array**: `$holdsNothing = is_array($items) ? $items === [] : $items->isEmpty();`

## A list somebody reorders

Dragging is never the only way (WCAG 2.5.7). Every row of a reorderable list also carries a "Move :name up" and a "Move :name down" button, each a form posting the new position to the same route the drag uses. The first row has no up button and the last no down button.

- The status says what moved and where: `__('“:name” is moved to position :position.')`.
- The position sent is the row's place on the screen (`$loop->iteration ± 1`), not the stored `position`, which has gaps after a deletion.
- A list reordered in the browser before it is saved (`resources/js/life-event-type-fields.js`) moves the row, calls `el.focus()` again since moving a node drops its focus, and writes what happened into an `aria-live="polite"` region, emptied first so the same text is read twice in a row.
- Where the focus goes afterwards: "Keyboard focus" in the `views` skill.

## A panel that floats

A tooltip, a menu or a picker inside a panel that clips (`overflow-hidden`, `overflow-y-auto`) is cut off when placed with `absolute`. Anchor it to its trigger instead: `x-ref="trigger"` on the trigger, `x-anchor.fixed.top.offset.6="$refs.trigger"` on the bubble, with `z-70` and no `absolute`, `bottom-full` or `start-0`. A panel that can grow past the viewport gets a `max-h-[calc(100dvh-...)]` and `overflow-y-auto`, so its last entry stays in reach.

## Changing a shared component

It changes every screen using it: run the whole suite. A feature test failing on a literal class string or piece of Alpine was describing the old markup; rewrite it to assert the behaviour.
