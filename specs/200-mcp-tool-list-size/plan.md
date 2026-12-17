# Implementation Plan: A tool list small enough for the Claude directory

**Branch**: `2026-12-17-mcp-tool-list-size` | **Date**: 2026-12-17 | **Spec**: [spec.md](./spec.md)

## Summary

Shrink what `tools/list` returns from 292 KB to at most 200 KB (ordinary account: 250 KB to at most 170 KB) without
changing any tool's name, parameters or behaviour. Three mechanical cuts first, then hand rewriting of descriptions from
the largest tool down, guarded by a size test. Figures and choices are in [research.md](./research.md).

## Technical Context

**Language/Version**: PHP 8.4, Laravel (current major)
**Primary Dependencies**: `laravel/mcp` (tool serialization), existing `App\Mcp\Tools\MirrorsAnApiCapability` trait
**Storage**: N/A
**Testing**: PHPUnit; new `tests/Feature/Mcp/McpToolListSizeTest.php`, existing `McpCatalogueTest`
**Target Platform**: the hosted and self hosted MCP endpoint `/mcp`
**Project Type**: web service (MCP server inside the Laravel application)
**Performance Goals**: N/A (smaller payload is a side benefit)
**Constraints**: caps FR-001 to FR-004; FR-005 and FR-011 forbid any schema or behaviour change
**Scale/Scope**: 312 tool classes in `app/Mcp/Tools`, nearly all touched by text only

## Constitution Check

| Principle or gate | How this change satisfies it |
| --- | --- |
| X. API first, MCP exposes the API | No tool gains or loses a capability; only its wording changes |
| XI. The written record is short | spec 119 lines, plan under 100, research under 80; no data model or contract file |
| Layout fixed | Code stays in `app/Mcp/Tools` and `tests/Feature/Mcp`; no new folder |
| No dashes as punctuation | Applies to the rewritten descriptions too; checked in review |
| Tests, Pint, PHPStan, localize | Gates in Phase 4 below |
| Accessibility gates | No screen changes, except the MCP reference page, whose text shortens and layout does not |

Gate result: pass, before and after design. No complexity to justify.

## Project Structure

```text
specs/200-mcp-tool-list-size/
├── spec.md  plan.md  research.md  quickstart.md
├── checklists/requirements.md
└── tasks.md                      (next: speckit-tasks)

app/Mcp/Tools/
├── MirrorsAnApiCapability.php   toArray() drops annotations.title (R2)
└── *.php                        descriptions shortened (R1)
app/Mcp/Servers/MonicaServer.php instructions keep the one account log sentence (FR-006)
tests/Feature/Mcp/
├── McpToolListSizeTest.php      new: caps FR-001 to FR-004 (R4)
└── McpCatalogueTest.php         unchanged, must stay green
```

**Structure Decision**: existing Laravel layout; no new folder, no data model, no contract (the tool interface is
unchanged by FR-005, so the current schemas are the contract).

## Phases

**Phase 1: guard first.** Write `McpToolListSizeTest` with the caps; it fails today with the measured sizes. This also
gives the measuring helper every later step uses.

**Phase 2: mechanical cuts.** In order, each its own commit, measuring after each:
1. `toArray()` in `MirrorsAnApiCapability` unsets `annotations.title`.
2. Rewrite every `The id of the X, as list-x gives it.` to `The id from list-x.` (keeping any trailing clause), by
   script, then review the diff.
3. Remove `The change is written to the account log.` from tool descriptions; confirm the server instructions say it.
4. Factor other repeated sentences (page number, reminder object, cadence interval) into one shared constant or
   helper in the trait where the wording is identical.

**Phase 3: rewrite prose.** From the largest tool down (list printed by the test), shorten the tool description and
each parameter description: one sentence for what it does, then only the rules an assistant would get wrong without
them (what it deletes or sends, refusals, shapes, one example). Work by domain (contacts, possessions, templates,
knowledge, reminders, relationships, life events, support and admin) so each commit is reviewable. Stop when both caps
hold with at least 5 KB margin.

**Phase 4: verify.** Full suite on SQLite, Pint, PHPStan, `monica:localize`; the checks in
[quickstart.md](./quickstart.md), including the plugin review cases against a local server.

**Phase 5: ship.** Pull request, deploy, then resubmit the plugin (outside this repository).

## Risks

| Risk | Mitigation |
| --- | --- |
| Prose cut of about half loses a rule an assistant relied on | Phase 3 keeps every refusal, shape and side effect; review cases in quickstart |
| A later tool pushes the list over again | The size test fails in CI with the offenders named |
| The reviewer measures differently (escaping, instructions included) | Caps keep 50 KB or more of margin under 250 KB |
