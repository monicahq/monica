# Implementation Plan: Keep in touch board

**Branch**: `2026-12-07-keep-in-touch` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

A vault page shows every eligible contact in one of eight lanes and moves them by drag, menu or
phone chip. One action applies a move through the existing rhythm actions; a session snapshot gives
Undo. The API and MCP get one lane list; moves use the existing rhythm endpoints. Decisions:
[research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel. **Frontend**: Blade, Tailwind, Alpine Ajax, no new package.
**Storage**: none new, [data-model.md](data-model.md). **Interfaces**: [contracts/web.md](contracts/web.md), [contracts/api.md](contracts/api.md).
**Testing**: PHPUnit, `RefreshDatabase`. **Scale**: a few hundred contacts per vault, lanes paged by 20.

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | `MoveContactToKeepInTouchLane`, `RestoreContactKeepInTouch`; controllers and tools call them |
| II. Simplicity | No schema change, one enum, one board helper; the existing rhythm actions do the work |
| III. Tested | Tests below |
| IV. Laravel | `up()` only migration, inline validation, one named route per line |
| V. Localized, safe | Strings through `__()`/`trans_choice()`; removing a rhythm is confirmed (R7) |
| VI. Nothing changes under feet | Undo restores the full snapshot (R3); Last in touch and life events untouched |
| VIII. Nothing disappears silently | A removed rhythm is confirmed, announced and undoable |
| IX. Accessible | Drag is never the only way; [contracts/web.md](contracts/web.md) |
| X. API | Lane list gets an endpoint and a tool; moves already have theirs |
| XI. Short record | Every artifact within its cap |

No violation, no complexity tracking.

## Project Structure

```text
app/Enums/KeepInTouchLaneEnum.php
app/Helpers/KeepInTouchBoard.php
app/Actions/MoveContactToKeepInTouchLane.php, RestoreContactKeepInTouch.php
app/Http/Controllers/App/Vaults/VaultKeepInTouchController.php, KeepInTouchLaneController.php,
  ContactKeepInTouchController.php, KeepInTouchUndoController.php
app/Http/Controllers/Api/KeepInTouchLaneController.php
app/Mcp/Tools/ListKeepInTouchLane.php; app/Mcp/Servers/MonicaServer.php
app/ViewModels/Vaults/KeepInTouchBoardViewModel.php, KeepInTouchCard.php
resources/js/keep-in-touch-board.js; resources/js/app.js (registration)
resources/views/app/vaults/keep-in-touch/board.blade.php, _lane.blade.php, _card.blade.php, _move-menu.blade.php, _status.blade.php, _confirm.blade.php
resources/views/components/vault/sidebar.blade.php; resources/views/app/vaults/_keep-in-touch.blade.php (link)
routes/web.php, routes/api.php; resources/docs/api (rhythm page); lang/*.json
docs/portal/en/4-relationships-and-life-events/6-keep-in-touch.md; changelog entry; docs/FEATURES.md
```

**Structure Decision**: existing folders only. The dashboard tab and its `_row`/`_snooze-menu` stay.

## Order of work

1. `KeepInTouchLaneEnum`.
2. `MoveContactToKeepInTouchLane` and `RestoreContactKeepInTouch`, with every transition of the data model.
3. `KeepInTouchBoard` and the view model (lanes, order, counts, paging, filter).
4. Web routes, controllers, board views, Alpine component; sidebar entry; dashboard link.
5. API lane list, API docs; the MCP tool.
6. Strings and translations, help centre page, changelog, FEATURES.md.
7. Side by side check with `design/` ([quickstart.md](quickstart.md)), the whole suite, `definition-of-done`.

## Tests

| Test | Proves |
| --- | --- |
| `MoveContactToKeepInTouchLaneTest` | Each transition row, snooze cleared, `days` refused, same lane no-op, account check, log, snapshot returned |
| `RestoreContactKeepInTouchTest` | Rhythm, start and snooze restored, or removed when there was none; another account refused |
| `KeepInTouchBoardTest` | Lane membership, eligibility, order per lane, counts, filter on name and nickname, other vault left out |
| `KeepInTouchBoardViewModelTest` | Card words and badges, lane lines, Show more, empty vault sentence |
| Web controller tests (4) | Routes answer, `lane` validation, status line and Undo, Undo of nothing, wrong vault 404 |
| `KeepInTouchLaneControllerTest` (API) | Shape, `meta.counts`, paging, filter, unknown lane 404, other account 404 and left out |
| `KeepInTouchBoardTest` (view) | The accessibility contract of [contracts/web.md](contracts/web.md) |
| `SidebarTest` | Entry above People only when the vault shows people |

MCP tools get no file of their own (`.claude/rules/mcp.md`).

## Answers of 2026-12-09

Don’t keep in touch merged into Not decided yet (R1); a move between rhythm lanes ends the snooze
(R4); the dashboard tab stays with a link (R9).
