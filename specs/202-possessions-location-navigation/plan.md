# Implementation Plan: Moving through the possessions screens without reloading

**Branch**: `2026-12-18-possessions-location-navigation` | **Date**: 2026-12-18 | **Spec**: [spec.md](./spec.md)

## Summary

The locations list of All possessions and the sections list of a possession's page become Alpine Ajax links
(`x-target.push`) that replace one container per screen. The current entry takes focus. A listener in `app.js` copies
the tab's title and makes back to the first page work. No route, controller, view model or data changes: the server
still renders the whole page and the browser keeps one region of it. Decisions: [research.md](./research.md).

## Technical Context

| | |
| --- | --- |
| Stack | Blade, Alpine.js, Alpine Ajax 0.12.7 (merge by morph by default), Turbo with drive off |
| Storage | none |
| Testing | PHPUnit feature tests on the rendered markup; the browser behaviour through [quickstart.md](./quickstart.md) |
| Constraints | WCAG 2.2 AA; right to left; works as plain links with scripts off |
| Scale | one container per screen; the nine section views share `_sections` |

## Constitution Check

| Principle | How it is met |
| --- | --- |
| I. Actions | nothing written; no action touched |
| II. Simplicity | the app's existing `x-target.push` and `x-merge="replace"`; one listener of a few lines |
| III. Tests | the two controllers' feature tests assert the target, the merge and the autofocus |
| IV. Laravel | no PHP change |
| V. Localized | no new string |
| VI to VIII | no data, no structure, nothing removed |
| IX. Accessible | `aria-current` kept, focus on the picked entry, busy state on the container |
| X. API | navigation only; nothing to expose |
| XI. Short | `data-model.md` and `contracts/` omitted: no data and no interface change |

Gates pass, before and after design.

## Project Structure

```text
resources/views/app/vaults/possessions/index.blade.php      grid: id possessions-browser, x-merge="replace";
                                                             each location: x-target.push, x-autofocus when current
resources/views/app/vaults/possessions/_sections.blade.php  each section: x-target.push="possession-section",
                                                             x-autofocus when current
resources/views/app/vaults/possessions/{show,timeline,transactions,insurance,valuations,provenance,maintenance,
  loans,locations}.blade.php                                 grid: id possession-section, x-merge="replace"
resources/js/app.js                                          ajax:send marks the first history entry;
                                                             ajax:after copies the response's title
tests/Feature/Controllers/App/Vaults/PossessionLocationControllerTest.php
tests/Feature/Controllers/App/Vaults/PossessionControllerTest.php  (show, one section suffices: _sections is shared)
changelog/2026-12-18-*-possessions-navigation.md
```

The `dim-when-busy` recipe goes on both containers so a pending pick is visible.

## Order of work

1. Ids, merge and targets on All possessions; its feature test.
2. `_sections` and the nine containers; the show test. Walk every section once in the browser for FR-010.
3. The `app.js` listener (title, first history entry); quickstart in full, including the overlap check (research R6).
4. Changelog entry, `definition-of-done`.

## Risks

- A section whose Alpine component reads the page once on load (`possession-photos.js`, the loan form's
  `$nextTick`) misbehaves after a swap: replacing rather than morphing starts it fresh; the walk in step 2 confirms it.
- The `app.js` listener applies to every pushing link, so contacts and reminders change too: their titles are constant,
  and their back to the first page starts working.
- An overlapping slow pick can leave the address on the earlier one (research R6): checked, fixed only if seen.
