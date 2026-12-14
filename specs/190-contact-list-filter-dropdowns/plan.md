# Implementation Plan: Contact list filters in dropdowns

**Branch**: `190-contact-list-filter-dropdowns` | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

## Summary

Replace the chips, the living or deceased chips and the categories form on the People screen with one row of dropdowns (**Show**, **Status**, **Category**, **Group**), a **Clear** link, **Customise view** and the search, following design 1b. Every entry is a link that reloads the list in place, as the chips do today, so the address keeps every choice. Groups of the vault become a new filter on the screen, the API and the MCP tool, behind the existing `groups` flag. **Statistics** moves into **More actions**. Decisions are in [research.md](research.md).

## Technical Context

| | |
| --- | --- |
| Language | PHP 8.5, Laravel, Blade, Tailwind CSS, Alpine.js with Alpine Ajax and the anchor plugin |
| Storage | No migration. Reads `groups` and `group_members` |
| Testing | PHPUnit: `ContactsViewModelTest`, `ContactTest`, both `ContactControllerTest` (web and API), `ActionsMenuTest` |
| Scope | One screen (`contacts.index`), one API endpoint (`api.v1.contacts`), one MCP tool (`ListContacts`) |
| Constraints | Fits 320 px with no sideways scroll; WCAG 2.2 AA; every locale translated |

## Constitution Check

| Principle | Status |
| --- | --- |
| I Actions | Pass: reading only; no action changes. The filter is a model scope used by the view model and the API controller |
| II Simplicity | Pass: reuses `x-actions-menu` and `x-actions-menu.item`; one new scope; no new component |
| III Tested | Pass: scope, view model, both controllers and the menu component get tests (see Tests) |
| IV Laravel | Pass: inline validation, named routes, one query scope |
| V Localized | Pass: new phrases through `monica:localize`; counted phrases through `trans_choice()` |
| VII Stable core | Pass: Group is a fixed concept, read as it is |
| VIII Nothing disappears | Pass: every filter of today stays reachable, including several categories |
| IX Accessible | Pass: menus keep `aria-haspopup`, `aria-expanded`, `menuitemradio` with `aria-checked`, Escape returning focus; triggers are 32 px high |
| X API | Pass: the group filter is added to `api.v1.contacts`, its documentation and `ListContacts` |
| Flags | Pass: the group dropdown, the API parameter and the MCP field follow `FlagState::isOn('groups', $account)` |

Re-checked after design: unchanged.

## Project Structure

```text
app/Models/Contact.php                                # scopeInAnyGroup()
app/ViewModels/Vaults/ContactsViewModel.php           # groupIds; menus; clearUrl(); lifeStates() wording; groups()
app/Http/Controllers/App/Vaults/ContactController.php # validates groups[]; passes them; keeps them on the redirect
app/Http/Controllers/Api/ContactController.php        # validates and applies groups[]
app/Mcp/Tools/ListContacts.php                        # groups field in the schema and description
resources/views/components/actions-menu/index.blade.php  # width "filter": anchored, kept on screen, scrolls inside
resources/views/app/vaults/contacts/index.blade.php   # one row of dropdowns; Statistics into More actions
resources/docs/api/06-contacts.php                    # groups[] parameter
docs/portal/{en,fr_FR,nl_NL}/3-people/4-find-people.md   # Filter the list section rewritten
lang/*.json                                           # through monica:localize
changelog/2026-12-14-<ulid>-contact-list-filter-dropdowns.md
tests/...                                             # see Tests
```

## Design

1. **Scope** `Contact::scopeInAnyGroup(Builder, list<int> $groupIds)`: `whereHas('groupMembers', whereNull('left_on')->whereIn('group_id', ids)->whereHas('group'))`. Soft deleted memberships and groups drop out through `SoftDeletes`; `whereHas` lists a person once however many memberships match. Applied after `holdingAnyCategory()` in `ContactsViewModel::matching()`, in `matchingCount()`'s base, and in the API query.
2. **Identifier**: a group travels as its `uuid` (`groups[]=…`), as `GroupResource` exposes it. Controllers validate `groups.*` as a uuid existing in `groups` with this `vault_id` and no `deleted_at`, then resolve uuids to ids once. A uuid of another vault answers 422 (API) and is refused by validation (web, redirected back as categories are).
3. **Flag**: when `groups` is off, the web controller and the API drop the parameter without refusing, as `VaultReminderController` drops group reminders; the view model offers no group dropdown.
4. **View model** gains `groupIds` and these methods, each returning plain arrays the view loops over:
   - `scopeMenu()`, `lifeStateMenu()`, `categoryMenu()`, `groupMenu()`: `{label, entries: list<{label, count, url, checked}>}`. `label` is what the trigger reads.
   - Category and group entries carry the URL with that id toggled; the first entry (**Any category**, **Any group**) carries the URL with the list emptied. Labels: none chosen, the one name, or `trans_choice(':count category|:count categories', n)` (same for groups).
   - `groupMenu()` returns `null` when the flag is off or the vault holds no group; groups ordered by name, each counted over the current grouping with `inAnyGroup([id])` in one grouped query (`group_members` joined to `contacts` in the grouping, `count(distinct contact_id)` by `group_id`).
   - `clearUrl()`: grouping Everyone, no life state, no categories, no groups; keeps query, sort, direction, size and template parameters. `hasFilters()` drives whether **Clear** shows.
   - The private `url()` gains the parameters it lacks so every URL carries `groups`; `lifeStates()` and `filters()` fold into the menus and go; `categories()` and `categoryIds()` go once the form is gone; `isNarrowed()` counts groups.
5. **Component**: `x-actions-menu` gains `width="filter"`: the panel uses `x-anchor.bottom-start.offset.6` on the trigger (the anchor plugin applies `flip()` and `shift({padding: 5})`, so it never leaves the screen), `w-64 max-w-[calc(100vw-2rem)] max-h-[min(24rem,60vh)] overflow-y-auto`. No other width changes, so no other screen moves.
6. **View**: the filter row is `flex flex-wrap items-center gap-2`: the four dropdowns (each `x-actions-menu variant="secondary" align="left" width="filter"` with an icon glyph, the trigger text truncated at `max-w-48`), then **Clear** (`x-button variant="ghost" size="small"`), then a group `ms-auto` holding **Customise view** and the search. Below `sm` the search group takes `w-full` and drops to its own line under the dropdowns. Each entry is `x-actions-menu.item :href :checked x-target.push="contacts"`, with the count in a muted span and a check glyph for the chosen one, as on the trash screen. Each menu has an `x-caption` title (**Show**, **Status**, **Category**, **Group**). The categories form and the life state chips go; the template chips row stays as it is.
7. **Header**: the `max-sm:hidden` **Statistics** button goes; the menu entry loses `sm:hidden` and stays first.
8. **Search form** hidden inputs carry `groups[]` like `categories[]`.

## Tests

- `ContactTest`: `inAnyGroup` lists current members of any chosen group, leaves out a member who left, a deleted membership and a deleted group, lists twice-joined somebody once.
- `ContactsViewModelTest`: trigger labels (default, one name, `2 categories`, `2 groups`); a category entry URL toggles on and off; **Any group** empties; `groupMenu()` null with no group and with the flag off; group counts follow the grouping; `clearUrl()` keeps query and sort and drops the four filters; **Living and deceased** is the default status label; a group plus a category narrows to both.
- Web `ContactControllerTest`: one render asserting the four titles and **Clear** absent by default; `groups[]` of another vault refused; the redirect without a filter keeps `groups`.
- API `ContactControllerTest`: `groups[]` narrows; another vault's group answers 422; the parameter is ignored with the flag off.
- `ActionsMenuTest`: `width="filter"` binds the panel to the trigger through `x-anchor`.
- MCP: nothing of its own (`.claude/rules/mcp.md`); the catalogue test covers the schema.

## Definition of done

`monica:localize` then translations by Sonnet subagents, Pint, PHPStan, the files above, the whole suite, `reuse lint`, API docs, product docs in three languages, a changelog entry, and screenshots at 1280, 430, 375 and 320 px with each menu open, inspected.
