# Implementation Plan: Admin overview redesign

**Branch**: `192-admin-overview-redesign` | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/192-admin-overview-redesign/spec.md`

## Summary

Rewrite the body of the Overview screen (`admin.overview.index`) in the order of the design. The new part
is an Acquisition panel: a period choice in the address, two figures and a bar chart of new accounts
drawn on the server, with a small Alpine component for the readout and the keyboard. Every other
figure already exists in `OverviewViewModel` and is only presented differently. Nothing is stored, no
route is added, the frame is untouched. Reasoning is in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4+, Laravel (current major), Blade, Tailwind, Alpine.js, Turbo

**Primary Dependencies**: none added

**Storage**: none added. Reads `accounts.created_at`, `users.last_login_at`, `emails_sent`, `marketplace_listing_versions`

**Testing**: PHPUnit. Unit tests of the view models, one feature test of the controller

**Target Platform**: responsive web, 320 px and up, signed in administrator only

**Performance Goals**: SC-002 and SC-003 of the spec, met with one query per figure and one `created_at` read for the period

**Constraints**: portable across SQLite, MySQL and PostgreSQL, so no database date functions

**Scale/Scope**: one screen, one controller method, two view model classes, one partial, one Alpine file

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass. The screen only reads. No action is needed |
| II. Simplicity | Pass. One partial, no new component, no charting library |
| III. Tested | Pass. Tests listed below |
| IV. Laravel conventions | Pass. Query string read with `$request->string()`, route unchanged |
| V. Localized | Pass. Every string through `__()` or `trans_choice()`, then `monica:localize` |
| VI, VIII | Not concerned. Nothing is frozen, nothing disappears |
| VII. Stable core | Not concerned. No concept added |
| IX. Accessible | Pass by design: bars are real buttons, one tab stop, arrow keys, text on every colour, reduced motion honoured |
| X. API | A capability without an endpoint. It is a read only statistics screen, as every other admin statistic. Stated in the spec |
| XI. Short record | Exception: `spec.md` is longer than 120 lines. `data-model.md` and `contracts/` are omitted, nothing is stored or exposed |

No violation. Complexity Tracking is empty. The post design check gives the same result.

## Project Structure

```text
app/Http/Controllers/App/Admin/OverviewController.php          # reads ?period, passes it on
app/ViewModels/Admin/OverviewViewModel.php                     # activity, delivered share, acquisition()
app/ViewModels/Admin/OverviewAcquisition.php                   # new: period, bars, figures, scale, labels
resources/views/app/admin/overview/index.blade.php             # rewritten in the order of the design
resources/views/app/admin/overview/_acquisition.blade.php      # new: panel, chips, readout, chart
resources/js/acquisition-chart.js                              # new: readout and roving focus
resources/js/app.js                                            # registers the component
tests/Unit/ViewModels/Admin/OverviewViewModelTest.php          # extended
tests/Unit/ViewModels/Admin/OverviewAcquisitionTest.php        # new
tests/Feature/Controllers/App/Admin/OverviewControllerTest.php # extended
changelog/                                                     # one What's new entry
lang/*.json                                                    # written by monica:localize
```

**Structure Decision**: follows the existing admin layout. The rich block gets its own small view
model next to the main one, as `MarketplaceStatistics` does. The chart stays in a partial because it
stands in one file, below the three file bar of the components rule.

## Design

| Part | Decision |
| --- | --- |
| Period | `7`, `30`, `90`, `12m`, default `30`, anything else falls back. `OverviewAcquisition::periodFrom()` mirrors `ChangelogModerationViewModel::periodFrom()` |
| Period choice | Four `x-chip` links with `data-turbo="true"`, as **Count again** does. The link keeps the period, and so does **Count again** |
| Buckets | Days in the administrator's time zone for 7, 30 and 90. Calendar months for 12m. Empty buckets are kept |
| Counting | One read of `created_at` for the window, grouped in PHP, so no driver specific SQL |
| Best | Highest count, latest bucket wins a tie. A period without account has no best bucket and no black bar |
| Scale | Tidy ceiling above the busiest bar from a step of 1, 2 or 5 times a power of ten, at least 4 |
| Date labels | First bar, then a regular step, last bar. A step label too close to the last is dropped |
| Chart markup | One `<button>` per bar with its own `aria-label`, grey, the best one black. Heights as percentages |
| Chart behaviour | `acquisitionChart` keeps the readout, moves it on hover, focus and tap, and returns to the best bucket. Home, End and arrows move focus, one tab stop |
| Activity | Share is `round(signed in / accounts)`, never 0 above zero people. A bar through `x-meter` |
| Delivery | Delivered share to one decimal, rounded down when below 100 so it never reads 100. Bar and counts reused from today |
| Waiting | `x-panel` without a header, `check-circle` in the success tone only when the queue is empty |
| Removed | "Coming and going" and the figure signed up in 30 days, replaced by Activity and Acquisition |

## Tests

| Layer | Proves |
| --- | --- |
| `OverviewAcquisitionTest` | Period fallback, bucket count per period, the time zone cut at midnight, a tie, an empty period, scale and labels, months |
| `OverviewViewModelTest` | Activity share and its rounding, delivered share never 100, existing figures unchanged |
| `OverviewControllerTest` | The screen answers with the copy a reader recognises, the chosen period is marked, **Count again** keeps it, a bad period answers 200 |
| Existing | `AdminAccessTest`, `NoVaultContentTest`, `RouteProtectionTest` stay green unchanged |

Then check the 320, 768 and 1280 widths and the hover, focus and tap behaviour in a browser.
