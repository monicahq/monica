# Implementation Plan: Support requests redrawn, and linked to GitHub issues

**Branch**: `2026-12-03-support-github-links` | **Date**: 2026-12-03 | **Spec**: [spec.md](spec.md)

## Summary

The admin support queue splits into a list screen and a request screen drawn as the two artboards, and
a request gains links to GitHub issues an administrator adds and removes from the screen, the API and
the MCP server. Decisions: [research.md](research.md). Storage: [data-model.md](data-model.md).
Interfaces: [contracts/api.md](contracts/api.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel major. **Frontend**: Blade, Tailwind, Alpine.

**Storage**: one new table. **Testing**: PHPUnit with `RefreshDatabase`. No new dependency, no call to GitHub.

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | `LinkSupportIssue` and `UnlinkSupportIssue` hold the rules; controllers and tools delegate |
| II. Simplicity | One table, one parser, no GitHub client, no shared history abstraction (R1, R4) |
| III. Tested | Tests below |
| IV. Laravel | Migration with `up()` only, `foreignIdFor()->constrained()`, inline validation |
| V. Localized | New strings through `__()` and `monica:localize` |
| VI. Nothing changes under anybody's feet | Existing requests start with no link; the request address is kept |
| VII. Stable core | Not concerned |
| VIII. Nothing disappears | An unlinked row stays, with who removed it (R1) |
| IX. Accessible | Remove control named per issue and confirmed, links panel named, breadcrumb `nav`, tabs as today |
| X. API | Two API routes, a resource field, a filter and two MCP tools in the same change |
| XI. Short record | Within caps |

No violation, no complexity tracking.

## Project Structure

```text
database/migrations/2026_12_03_*_create_support_issue_links_table.php        # new
app/Models/SupportIssueLink.php, database/factories/SupportIssueLinkFactory.php  # new
app/Models/SupportRequest.php                                      # issueLinks(), activeIssueLinks()
app/Helpers/GithubIssueReference.php                               # new, R2
app/Helpers/SupportQueue.php                                       # linked filter, R6
app/Actions/LinkSupportIssue.php, UnlinkSupportIssue.php           # new
app/Enums/AdministratorActionEnum.php                              # two cases
app/Http/Controllers/App/Admin/SupportController.php               # show renders its own view
app/Http/Controllers/App/Admin/SupportIssueLinkController.php      # new, create and destroy
app/Http/Controllers/Api/Admin/SupportIssueLinkController.php      # new, create and destroy
app/Http/Controllers/Api/Admin/SupportRequestController.php        # linked filter, eager load
app/Http/Resources/Admin/SupportRequestResource.php, SupportIssueLinkResource.php (new)
app/Mcp/Tools/LinkSupportIssue.php, UnlinkSupportIssue.php (new), ListSupportQueue.php
app/ViewModels/Admin/SupportQueueViewModel.php                     # list only
app/ViewModels/Admin/SupportRequestViewModel.php                   # new, R5
routes/administrator.php, routes/api.php, the MCP server's tool list
resources/views/app/admin/support/index.blade.php, _row.blade.php  # redrawn as Main
resources/views/app/admin/support/show.blade.php, _issue-links.blade.php  # new, Detail
resources/views/app/admin/support/_context.blade.php, _composer.blade.php, _message.blade.php
lang/*.json                                                         # monica:localize
API reference, MCP documentation                                    # their skills
```

**Structure Decision**: existing folders only. Test files go beside the existing tests of each class.

## Order of work

1. Migration, model, factory, relationships; `GithubIssueReference` with its tests.
2. The two actions and the log cases, tests first.
3. API routes, controller, resources, filter; MCP tools and the `linked` property.
4. `SupportQueueViewModel` reduced to the list, `SupportRequestViewModel` (R4, R5).
5. List screen as `Main`, request screen as `Detail`, links panel (R7, R8); the whole suite.
6. Strings and translations, API reference, MCP documentation.
7. Side by side check (quickstart), the accessibility reviewer, then `definition-of-done`.

## Tests

| Test | Proves |
| --- | --- |
| `GithubIssueReferenceTest` | Both forms, `pull` addresses, query and fragment ignored; `#12`, other hosts, empty refused |
| `LinkSupportIssueTest` | Row written with author; duplicate refused case ignored; relink after unlink allowed; non administrator not found; status untouched; log dispatched |
| `UnlinkSupportIssueTest` | `unlinked_at` and author set; already unlinked or other request not found; log dispatched |
| `SupportIssueLinkTest` | `reference` and `url` accessors, `active()` scope |
| `SupportQueueTest` | `linked` yes and no filter rows and counts |
| `SupportQueueViewModelTest` | Rows carry reference, access and age; GitHub filter options |
| `SupportRequestViewModelTest` | Links oldest first; history merges linking and unlinking with status changes |
| `Feature\...\App\Admin\SupportIssueLinkControllerTest` | Create and destroy redirect with flash and queue parameters; refusal in the `issueLink` bag |
| `Feature\...\Api\Admin\SupportIssueLinkControllerTest` | 201 shape, 422 on `reference`, 204, 404 on an inactive link |
| `Feature\...\Api\Admin\SupportRequestControllerTest` | `issue_links` in the show answer; `linked` filter |
| User side `SupportRequestControllerTest` (API) | No `issue_links` in the user's answer |
| Admin support screen tests | List and request screens render; the links panel form contract |

`SupportQueueToolsTest` gains one test for `unlink-support-issue`, which adds its own lookup and sentence (`.claude/rules/mcp.md`).

## Done

`definition-of-done` before the commit: tests, `monica:localize --check`, PHPStan, Pint, changelog,
API reference, MCP documentation.
