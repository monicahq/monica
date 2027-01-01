# Implementation Plan: Newest support requests first

**Branch**: `2026-12-31-support-queue-newest-first` | **Date**: 2026-12-31 | **Spec**: [spec.md](./spec.md)

## Summary

Reverse the order in `SupportQueue::query()`, the one query behind the admin screen, the API and MCP, and correct the
texts that state the order. Decisions are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4, Laravel 13

**Primary Dependencies**: none new

**Storage**: no change; the index on `status` and `created_at` already exists

**Testing**: PHPUnit

**Project Type**: web application

**Constraints**: same order on SQLite, MySQL and PostgreSQL, so ties are settled by `id`

**Scale/Scope**: one query, one label, two descriptions

## Constitution Check

| Principle | Result |
| --- | --- |
| II. Simplicity | Pass: two sort keys reversed, no option added |
| III. Tested | Pass: the order is proven in `SupportQueueTest`, the class that owns it |
| V. Localized | Pass: "Newest first" is already translated in every locale; "Oldest first" is still used elsewhere |
| IX. Accessible | Pass: the order is written in words above the list, as before |
| X. API | Pass: the API and MCP read the same query, and their documentation changes with it |
| XI. Short record | Pass: no data model, contract or quickstart, since nothing in them would be new |
| Others | Not touched |

Re-checked after design: no change.

## Project Structure

```text
app/Helpers/SupportQueue.php                              # the order
resources/views/app/admin/support/index.blade.php         # "Newest first"
app/Mcp/Tools/ListSupportQueue.php                        # description
resources/docs/api/33-support-administration.php          # description
resources/docs/api-changelog/2026-12-31.php               # new entry
app/ViewModels/Docs/ApiDocsViewModel.php                  # LAST_GENERATED
docs/FEATURES.md                                          # one line
tests/Unit/Helpers/SupportQueueTest.php                   # the order in every view, ties, pages
tests/Unit/ViewModels/Admin/SupportQueueViewModelTest.php # rows follow the new order
```

**Structure Decision**: existing files only, apart from the API changelog entry of the day.
