# Implementation Plan: Keep in touch

**Branch**: `2026-12-07-keep-in-touch` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

## Summary

A contact gains an optional rhythm. One helper computes, from Last in touch, the next date and the
status every surface shows; lists are computed in PHP and paged. A new vault page, a dashboard tab, an
hourly digest, the API, MCP and the docs read the same helper. Decisions: [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel. **Frontend**: Blade, Tailwind, Alpine Ajax, no new package.
**Storage**: one table, one column, [data-model.md](data-model.md). **Interfaces**: [contracts/api.md](contracts/api.md), [contracts/web.md](contracts/web.md).
**Testing**: PHPUnit, `RefreshDatabase`, `travelTo` for every date rule. **Scale**: 1,000 rhythms per vault (R3).

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | Five rhythm actions and `SendKeepInTouchDigest`; controllers, tools and the job call them |
| II. Simplicity | One table, one helper for the rule, one for the list; no observer, no listener |
| III. Tested | Tests below |
| IV. Laravel | `up()` only migrations, inline validation, one named route per line |
| V. Localized | Strings through `__()`/`trans_choice()`, `monica:localize`; Turn off is confirmed first |
| VI. Nothing changes under feet | Last in touch and life events untouched; existing preferences default to off |
| VII. Stable core | A contact attribute, not a personalisable concept |
| VIII. Nothing disappears silently | A hidden (trashed, archived) contact keeps its rhythm and gets it back |
| IX. Accessible | [contracts/web.md](contracts/web.md) contract; refused button stays with its reason |
| X. API | Every capability has an endpoint and a tool in the same change |
| XI. Short record | Within caps |

No violation, no complexity tracking.

## Project Structure

```text
database/migrations/*_create_contact_rhythms_table.php, *_add_keep_in_touch_digest_to_notification_preferences_table.php
app/Models/ContactRhythm.php, Contact.php (rhythm()), NotificationPreference.php; database/factories/ContactRhythmFactory.php
app/Enums/RhythmUnitEnum.php, KeepInTouchStatusEnum.php, KeepInTouchDigestEnum.php, RhythmFrequencyEnum.php, KeepInTouchViewEnum.php, UserActionEnum.php, EmailType.php
app/Helpers/KeepInTouchSchedule.php, KeepInTouchList.php
app/Policies/ContactPolicy.php                                    # keepInTouch()
app/Actions/CreateContactRhythm.php, UpdateContactRhythm.php, DestroyContactRhythm.php,
  SnoozeContactRhythm.php, CancelContactRhythmSnooze.php, SendKeepInTouchDigest.php, UpdateKeepInTouchDigest.php
app/Jobs/SendKeepInTouchDigests.php; routes/console.php (hourly, low)
app/Notifications/KeepInTouchDigest.php
app/Http/Controllers/App/Vaults/ContactRhythmController.php, ContactRhythmSnoozeController.php, VaultKeepInTouchController.php
app/Http/Controllers/App/Settings/Account/LastInTouch/LastInTouchController.php
app/Http/Controllers/Api/ContactRhythmController.php, ContactRhythmSnoozeController.php, VaultKeepInTouchController.php,
  NotificationPreferenceController.php; app/Http/Resources/ContactRhythmResource.php
app/Mcp/Tools/* (nine, contracts/api.md); app/Mcp/Servers/MonicaServer.php
app/ViewModels/Vaults/ContactViewModel.php, VaultKeepInTouchViewModel.php, KeepInTouchRow.php,
  VaultDashboardViewModel.php, VaultDashboardKeepInTouch.php
app/ViewModels/Settings/Account/LastInTouch/LastInTouchViewModel.php, SettingsViewModel.php; app/ViewModels/Docs/McpDocsViewModel.php
resources/views/app/vaults/contacts/show.blade.php, _facts.blade.php, _keep-in-touch.blade.php, _rhythm-button.blade.php, panels.blade.php
resources/views/app/vaults/keep-in-touch/index.blade.php, _tabs.blade.php, _row.blade.php
resources/views/app/vaults/show.blade.php, _keep-in-touch.blade.php; resources/views/components/vault/sidebar.blade.php
resources/views/app/settings/account/last-in-touch/index.blade.php; resources/views/components/settings/sidebar.blade.php
resources/views/vendor/mail (only if the digest needs a layout the message cannot build)
resources/docs/api/NN-keep-in-touch.php, notification preferences page; lang/*.json
docs/portal/en/4-relationships-and-life-events/6-keep-in-touch.md, 4-record-a-life-event.md, 5-the-timeline.md
changelog entry, docs/FEATURES.md
```

**Structure Decision**: existing folders only; tests sit beside the existing tests of each class.

## Order of work

1. Migrations, model, factory, enums; `KeepInTouchSchedule` with its calendar tests first (SC-004).
2. Policy ability, the five actions, `KeepInTouchList`.
3. API controllers, resource, preference field, API docs; then the MCP tools and the server paragraph.
4. Contact page: button, dialog (`Flow2`), strip (`Flow3`, `Flow4`, `Snooze1` to `Snooze3`).
5. Keep in touch page, sidebar entry, dashboard tab.
6. Settings › Last in touch with the preview (`Settings`), digest action, job, notification.
7. Strings and translations, help centre page and help bubbles, changelog, FEATURES.md.
8. Side by side check with the design (quickstart), the whole suite, `definition-of-done`.

## Tests

| Test | Proves |
| --- | --- |
| `KeepInTouchScheduleTest` | Each unit; no Last in touch uses `started_on`; 31 Jan, 29 Feb, year end; due today; overdue days; snooze before and after the next date; past snooze ignored; user timezone |
| `KeepInTouchListTest` | View membership and order, eligibility filter, another vault left out, paging |
| `ContactPolicyTest` | `keepInTouch`: permitted, own, archived, partial, trashed, nobody signed in |
| `Create`/`Update`/`DestroyContactRhythmTest`, `Snooze`/`CancelContactRhythmSnoozeTest` | Rules, refusals, account check, log entry, snooze leaves Last in touch and rhythm alone |
| `SendKeepInTouchDigestTest`, `SendKeepInTouchDigestsTest` | Grouped by vault, empty sends nothing, snoozed and ineligible left out, daily and Monday slot, no second send, disabled channel |
| `KeepInTouchDigestTest` | Subject, lines, links, `emailType()` |
| `UpdateNotificationPreferenceTest` | Digest choice stored and logged |
| `ContactViewModelTest`, `VaultKeepInTouchViewModelTest`, `VaultDashboardViewModelTest`, `LastInTouchViewModelTest` | Words, counters, empty states, tab present only with a rhythm |
| Web controller tests (3) | Routes answer, validation, redirect back to the page with `return`, wrong vault 404 |
| API controller tests (3) | Shape, codes, `view` validation, another account 404, list leaves other accounts out |
| View tests | The contract of [contracts/web.md](contracts/web.md) |

MCP tools get no file of their own (`.claude/rules/mcp.md`); the catalogue and compartment walks cover them.
