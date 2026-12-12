# Implementation Plan: Dashboard with a side column

**Branch**: `2026-12-11-vault-dashboard-header` | **Date**: 2026-12-12 | **Spec**: [spec.md](spec.md)

## Summary

Redraw the dashboard as the design's *Side column* variant: a visible header with both buttons, the current timeline in the main column, four collapsible sections beside it, collapsed by default and remembered per user in a new `users` column. Redraw the shared shell: switcher and plan card in the sidebar, user controls at its foot, a lighter top bar. Remove the four view pages. Decisions in [research.md](research.md); storage in [data-model.md](data-model.md); API in [contracts/dashboard-sections.md](contracts/dashboard-sections.md).

## Technical Context

| | |
| --- | --- |
| Stack | PHP 8.5, Laravel, Blade, Tailwind CSS, Alpine.js and Alpine AJAX |
| Storage | One JSON column on `users` |
| Testing | PHPUnit: action, view model, controller (web and API), shell view tests |
| Scope | `vaults.show`; the shell drawn by `x-shell` (vault screens, settings, support) |

## Constitution Check

| Principle | Status |
| --- | --- |
| I Actions | Pass: `UpdateDashboardSections` holds the write; both controllers delegate |
| II Simplicity | Pass: the toggle is a plain form answered through Alpine AJAX; no client store |
| III Tested | Pass: see Tests |
| V Localized | Pass: new copy goes through `__()`; old dashboard phrases drop out |
| VIII Nothing disappears silently | Pass: the four pages' content is reachable from **View all**; nothing stored is lost |
| IX Accessible | Pass: toggles carry `aria-expanded`/`aria-controls`; the refused **Add somebody** keeps its reason; every shell control stays reachable |
| X API | Pass: `PUT /api/v1/me/dashboard-sections` and the field on `/me`; no MCP tool, as `/me/contact-list-view` has none |
| XI Short record | Pass; `quickstart.md` omitted |

Re-checked after design: unchanged.

## Project Structure

```text
database/migrations/2026_12_12_000000_add_dashboard_expanded_sections_to_users_table.php
app/Enums/DashboardSectionEnum.php
app/Actions/UpdateDashboardSections.php
app/Http/Controllers/App/Vaults/DashboardSectionController.php      # web toggle
app/Http/Controllers/Api/MeDashboardSectionController.php           # API
app/Http/Resources/UserResource.php                                  # + dashboard_expanded_sections
app/ViewModels/Vaults/VaultDashboardViewModel.php                    # sections(), tabs()/currentView() removed
app/ViewModels/Vaults/VaultDashboardAttention.php, VaultDashboardKeepInTouch.php   # people() for the side column
resources/views/app/vaults/show.blade.php, app/vaults/_dashboard-section.blade.php
resources/views/layouts/shell.blade.php, components/nav-drawer/container.blade.php,
  components/vault/sidebar.blade.php, components/breadcrumb/vault.blade.php, components/bar-links.blade.php
removed: VaultDashboardController, VaultKeepInTouchViewModel (+ test), _attention-dates, keep-in-touch/_row
routes/web.php, routes/api.php, resources/docs/api/03-profile.php, resources/docs/api-changelog/2026-12-12.php
```

## Design

1. **Header** (`show.blade.php`): `x-page-header` titled “Dashboard” with the line and an `actions` slot holding **Add a life event** (secondary) and **Add somebody** (primary, refused at the ceiling), the paywall prompt under it. The `lifeEventPanel` `x-data` moves up to wrap header and body, so the button keeps opening the panel.
2. **Body**: a two-column flex (`flex-[3_1_30rem]` timeline, `flex-[1_1_16rem]` side column), wrapping under on a narrow screen. The timeline block is today's, minus its buttons.
3. **Sections**: `_dashboard-section` partial, one per `DashboardSectionEnum` the view model offers (Keep in touch only when offered). Heading `h2 > button[aria-expanded][aria-controls]` inside a `<form method="put" x-target="dashboard-section-{key}">`; the list, empty line and **View all** render only when expanded. Attention takes the warning tint and edge.
4. **Saving**: `PUT vaults/{vault}/dashboard/sections/{section}` with `expanded=0|1` calls the action and redirects back; Alpine AJAX swaps the one section. Without JavaScript the page reloads in the new state.
5. **Shell**: the container's top row becomes the vault switcher (moved out of `breadcrumb.vault`) on vault screens, the product link elsewhere; the plan card (today's `x-full-access-offer`, recast as a card, same meters and dismiss form) sits above a footer row with `x-account-menu` (trigger: avatar and name), `x-notification-bar` and `x-theme-toggle`. The top bar keeps menu button, breadcrumb (vault name as a link, then the trail) and `x-bar-links` without the three moved controls; the search field leaves the top bar, the sidebar's ⌘K entry stays. Each sidebar keeps its navigation.
6. **Removals**: the four `vaults.dashboard.*` routes and their controller. `KeepInTouchViewEnum` keeps its cases for the API filter and loses `routeName()`; the rhythm and snooze controllers drop the `return` branch (only the removed rows sent it); `ContactRhythmResource` and `SendKeepInTouchDigest` link to `vaults.keepInTouch.index`.

## Tests

- Action: writes the list, de-duplicates, ignores a repeat; `RefreshDatabase`.
- View model: sections offered and their order, five people each, empty lines, Keep in touch absent without a rhythm, expanded state read from the user, **View all** targets.
- Web controller: toggle saves and redirects; an unknown section is 404; another account's vault is 404.
- API: `PUT /me/dashboard-sections` saves, refuses an unknown key with 422, `/me` returns the field.
- Views: section toggle carries `aria-expanded`/`aria-controls`; shell renders account menu, notifications, theme, plan card and the switcher on a vault screen; old dashboard URLs are 404.
- Update the tests naming the removed routes, `RouteProtectionTest` included.

## Definition of done

`definition-of-done` skill in full: migration run, `monica:localize` with Sonnet translations, Pint, PHPStan, whole suite, `reuse lint`, API docs and API changelog (`api-docs-writer`), the portal page on the dashboard (`writer`), the 187 changelog entry rewritten for this design with new screenshots (`changelog`, `take-screenshot`), `accessibility-reviewer` and `rules-reviewer` agents.
