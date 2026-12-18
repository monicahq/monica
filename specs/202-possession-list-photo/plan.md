# Implementation Plan: Main photo in the list of possessions

**Branch**: `2026-12-18-possession-list-photo` | **Date**: 2026-12-18 | **Spec**: [spec.md](./spec.md)

## Summary

The list of a vault's possessions draws each possession's main photo preview in the slot of its type
icon, in the featured cards and the other rows. The view model eager loads only the main photo and
adds its preview URL to each row; the view swaps the icon for the image when there is one. No data,
route, action or API change. Decisions are argued in [research.md](./research.md).

## Technical Context

| | |
| --- | --- |
| Language | PHP 8.4, Laravel (current major) |
| Frontend | Blade, Tailwind CSS; no JavaScript change |
| Storage | No change. Reads `possession_file` (pivot `is_main`) and the 256 pixel preview of spec 201 |
| Testing | PHPUnit: `PossessionsViewModelTest`, `PossessionControllerTest` |
| Performance | One extra query per page, constant in the number of possessions (R1, R5) |
| Scope | One view model, one view, one help page in every locale, one changelog entry |

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I. Actions hold the logic | Pass: read only, view model and view |
| II. Simplicity | Pass: no new class, relation or component (R1, R3) |
| III. Tested | Pass: view model tests for the URL, the fallback and the query count |
| IV. Laravel conventions | Pass: constrained eager load, `route()` |
| V. Localized | Pass: no new string; the help page is updated in every locale |
| VI. Nothing changes under anybody's feet | Pass: the photo is the possession's own, chosen by its owner |
| VII. Stable core | Pass: no new concept or field |
| VIII. Nothing disappears silently | Pass: nothing is removed; the icon returns without a photo |
| IX. Accessible | Pass if: `alt=""`, no new focus stop, the name stays the only link (FR-004) |
| X. API | Pass: the API already returns a possession's photos and which is main (spec 201, FR-016) |
| XI. Short record | Pass: `data-model.md` and `contracts/` omitted, no data or interface change |

Re-checked after design: no violation, no complexity to track.

## Project Structure

```text
specs/202-possession-list-photo/
├── spec.md · plan.md · research.md · quickstart.md
└── checklists/requirements.md

app/ViewModels/Vaults/PossessionsViewModel.php        # constrained eager load, photoUrl in row()
resources/views/app/vaults/possessions/index.blade.php # image or icon, featured cards and rows
tests/Unit/ViewModels/Vaults/PossessionsViewModelTest.php
docs/portal/*/9-templates-and-customisation/16-possessions.md  # "Find what you own", 33 locales
changelog/2026-12-18-<ulid>-possession-list-photo.md
```

## Design

**View model.** `possessions()` adds
`'photos' => fn (BelongsToMany $query) => $query->wherePivot('is_main', true)` to its `with()`.
`row()` gains `'photoUrl' => ?string`: the preview route of `$possession->photos->first()`, or null.
The two `@return` shapes of `featured()`, `others()` and `row()` gain `photoUrl: ?string`.

**View.** In both loops of `index.blade.php`, `@if ($possession['photoUrl'])` draws
`<x-image :src alt="" width="32" height="32" class="size-8 flex-none rounded-md bg-card object-cover ring-1 ring-hairline" />`,
`@else` the existing tinted icon span. Nothing else in the row or card moves.

**Tests** (extend `PossessionsViewModelTest`, The Office data):

1. A featured and a non featured possession holding two photos each give the preview URL of the
   **main** one, not the first attached (attach the secondary first, as `PossessionViewModelTest` does).
2. A possession without a photo gives `photoUrl` null (extend
   `it_describes_each_possession_with_its_type_place_value_and_whether_it_is_lent`).
3. The query count of `featured()` plus `others()` is the same for 3 and 12 possessions with photos.

No controller or view test: the view model owns what the screen shows, and the markup carries no new
contract beyond `alt=""`, checked by hand per [quickstart.md](./quickstart.md).

## Delivery

Definition of done per `.claude/skills/definition-of-done`: Pint, PHPStan, the suite, `monica:localize
--check` (expected clean), `reuse lint`, the help page in every locale (writer skill), a changelog
entry (changelog skill), and screenshots of the list light, dark and right to left.
