# Implementation Plan: First polish pass on the shared components

**Branch**: `2027-01-01-shared-component-polish` | **Date**: 2027-01-01 | **Spec**: [spec.md](./spec.md)

## Summary

Put each behaviour in the one place every screen already goes through: `app.css` for states and motion, one script for forms,
`app.js` for the theme, and the shared components for the rest. Decisions and measurements are in [research.md](research.md).
The submission guard comes first: today, pressing a save button five times can create five records (R1).

## Technical Context

**Language/Version**: PHP 8.4, Laravel 13, Blade, Tailwind CSS 4, Alpine.js 3

**Primary Dependencies**: none new

**Storage**: no change

**Testing**: PHPUnit for the contracts in the markup; the browser checks of [quickstart.md](quickstart.md) for the rest, since
the project has no browser tests

**Project Type**: web application

**Constraints**: no new colour; WCAG 2.2 AA; right to left; transitions of 300 ms at most

**Scale/Scope**: about 20 shared components, 6 screens checked, one new string in every locale

## Constitution Check

| Principle | Result |
| --- | --- |
| II. Simplicity | Pass: one listener, two CSS rules and one utility instead of an edit per screen |
| III. Tested | Pass with a limit: the scripts are proven by hand in a browser, as the rest of `resources/js` |
| V. Localized | Pass: "Working…" goes through `monica:localize` and is translated in every locale |
| IX. Accessible | Pass: closes the reduced motion gap (R4), and announces the working state |
| X. API | Pass: no capability added. The guard protects the web forms only |
| XI. Short record | Pass: no data model or contract, since no data or interface changes |
| Others | Not touched |

Re-checked after design: no change.

## Design

### States by component

"Overlay" is the pressed state of R3. Each component keeps the states it has and gains what is listed.

| Component | Gains |
| --- | --- |
| Buttons, every variant | Overlay, working state (R2) |
| Icon buttons, tabs, menu button, theme toggle | Overlay with ink text |
| Links | `focus-ring`, ink underline while pressed |
| Chips, list rows with a link, menu items, dropdown options, links of the two sidebars | Overlay |
| Checkboxes, switches | Hover border, overlay on the drawn box through `peer-active` |
| Text fields, choice lists | Nothing: hover, focus, invalid and unavailable already exist |
| Actions menu, multi-select, language, currency, searchable list, notification panel | The fade of `x-dropdown` (R5) |
| Confirmations | Pause (R6), `focus-ring` on the dismiss button |
| Dialogs, tooltips, help bubbles, copy buttons, list panels | Nothing of their own: their buttons and R4 cover them |

### Alignment corrections (SC-005)

| Where | Today | After |
| --- | --- | --- |
| Icon button beside a small button (contact list, relationship types) | 30 px beside 32 px | 32 px |
| Fields side by side, one label marked "optional" (new contact) | 1 px apart | Aligned |
| Timeline column of a contact record at 390 px | 393 px wide in a 358 px column, "Add a life event" cut off | 358 px |

### Handwritten copies replaced (FR-003)

`x-actions-menu.item` becomes a button when it has no `href`. It then replaces the handwritten items of `contacts/show`,
`contacts/_deceased`, `contact-bulk-actions` and `account-menu`. The underlined text buttons of the relationship types and the copies on other screens stay.

## Project Structure

```text
resources/css/app.css                      # pressed-overlay, working state, reduced motion, dim delay, theme change
resources/js/form-submission.js            # submission guard, working state
resources/js/app.js                        # theme store
resources/views/components/                # the components of the table above, label, toaster
resources/views/partials/meta.blade.php    # the text "Working…"
resources/views/app/vaults/contacts/       # index (dimming), show, _deceased, width of the timeline column
lang/*.json                                # written by monica:localize
changelog/                                 # one What's new entry
tests/Feature/Views/Components/            # ActionsMenuItemTest (button without href), toaster pause
```

**Structure Decision**: existing files only, apart from the script, `ToasterTest` and the What's new entry.

## Order of work

One pull request carries the four steps.

1. Submission guard and working state (User Story 2). It fixes duplicated records, so it comes first.
2. Reduced motion and the pressed state (User Story 1).
3. Menus, lists and the theme change (User Story 3).
4. Alignment corrections and handwritten copies (User Story 4).

`x-tabs.item` is also changed by pull request 8594, and the notification panel by 8596: rebase before touching either.
