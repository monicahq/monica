# Implementation Plan: Remove the vault dashboard header

**Branch**: `2026-12-11-vault-dashboard-header` | **Date**: 2026-12-11 | **Spec**: [spec.md](spec.md)

## Summary

Drop the dashboard header (tile, visible name, description, figures), keep an `sr-only` `<h1>` with the vault name, and move **Add somebody** with its paywall prompt into the Timeline heading row next to **Add a life event**. The view model loses the methods that only fed the header. Decisions are in [research.md](research.md).

## Technical Context

| | |
| --- | --- |
| Language | PHP 8.5, Laravel, Blade, Tailwind CSS, Alpine.js |
| Storage | None changes; no migration |
| Testing | PHPUnit (`VaultControllerTest`, `VaultDashboardViewModelTest`) |
| Scope | One screen, `vaults.show` and its four sibling views |

## Constitution Check

| Principle | Status |
| --- | --- |
| II Simplicity | Pass: removes markup and code, adds no component |
| III Tested | Pass: the screen test is rewritten to the new copy |
| V Localized | Pass: three phrases fall out of `lang/*.json` through `monica:localize`; no new phrase |
| VIII Nothing disappears silently | Pass: the description is data and stays stored and editable; only its display goes, as the user chose |
| IX Accessible | Pass: one `<h1>` stays; the refused button keeps `aria-disabled` and `aria-describedby`, and its reason stays on the same view |
| X API | Pass: no capability changes |
| XI Short record | Pass: `data-model.md`, `contracts/` and `quickstart.md` are omitted, as nothing here would fill them |

Re-checked after design: unchanged.

## Project Structure

```text
resources/views/app/vaults/show.blade.php            # header removed; h1 sr-only; buttons moved
app/ViewModels/Vaults/VaultDashboardViewModel.php    # tile(), figures(), description(), lifeEventsSince() removed
tests/Feature/Controllers/App/Vaults/VaultControllerTest.php   # it_opens_a_vault rewritten; ceiling test added
lang/*.json                                          # unused phrases dropped by monica:localize
changelog/2026-12-11-<ulid>-vault-dashboard-header.md
```

## Design

1. **Header**: replace the `<header>` with `<h1 class="sr-only">{{ $vault->name }}</h1>`. The `<section id="contact-timeline">` keeps its place; its top margin shrinks to none, since nothing sits above it.
2. **Timeline row**: the heading row becomes heading plus a `flex flex-wrap gap-2` group holding **Add somebody** (primary, small, unchanged attributes) then **Add a life event** (secondary, as today, still behind `@if ($lifeEventForm !== null)`). On a narrow screen both take full width, as **Add a life event** does today.
3. **Paywall prompt**: `<x-paywall-prompt id="contact-ceiling">` moves into the Timeline block, under the heading row, so `aria-describedby="contact-ceiling"` always resolves on the view that draws the button.
4. **Other views**: untouched; they draw neither the button nor the prompt.
5. **View model**: delete `tile()`, `figures()`, `description()` and `lifeEventsSince()`, and any import left unused. `favouriteContacts()`, `attention()` and `today()` stay, as the tabs and the timeline use them.

## Tests

- `it_opens_a_vault`: assert the vault name, the **Add somebody** link to `contacts.new`, and `assertDontSee` the description and `148 people`.
- New: at the contact ceiling, the Timeline view carries `aria-disabled="true"` and `aria-describedby="contact-ceiling"` with the prompt's `id`.
- New: **Add somebody** is absent on the Favourite people view.
- No view model test changes: no test covers the removed methods.

## Definition of done

`monica:localize` (removes three phrases), Pint, PHPStan, the two test files, then the whole suite, `reuse lint`, a changelog entry, a screenshot with Iris of the Timeline view at desktop and narrow widths, and a pass of the `accessibility-reviewer` agent.
