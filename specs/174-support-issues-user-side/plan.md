# Implementation Plan: A support request as its author reads it, with its GitHub issues

**Branch**: `2026-12-03-support-issues-user-side` | **Date**: 2026-12-03 | **Spec**: [spec.md](spec.md)

## Summary

The author's request screen is redrawn as the two artboards: a status panel holding the badge, the
four step progress line and either the linked issues or the line about the team's answer, then the
thread with a line where issues were linked, then the reply form under a notice. The user API
resource gains the active links, and its MCP tool follows through the API. Nothing is stored that
spec 173 does not already store. Decisions: [research.md](research.md). Interface:
[contracts/api.md](contracts/api.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel major. **Frontend**: Blade, Tailwind, Alpine.

**Storage**: none new; reads `support_issue_links`. **Testing**: PHPUnit with `RefreshDatabase`.
No new dependency, no call to GitHub.

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | No write, so no action; the view model reads (R1) |
| II. Simplicity | One view model gains methods, one partial, `x-steps` gains a variant (R3) |
| III. Tested | Tests below |
| IV. Laravel | No migration; inline validation untouched |
| V. Localized | New strings through `__()` and `trans_choice()`, then `monica:localize` |
| VI. Nothing changes under anybody's feet | Same address, same reply and solve routes; the API only gains a field |
| VII. Stable core | Not concerned |
| VIII. Nothing disappears | An unlinked issue leaves the panel, its row is kept as in 173 |
| IX. Accessible | Progress line as an `ol` with `aria-current="step"` and a done marker for screen readers; issue links named and marked as opening a new tab |
| X. API | `issue_links` on the user resource in the same change; MCP follows through `answerThroughApi()` |
| XI. Short record | Within caps; no data model file, nothing new to model |

No violation, no complexity tracking.

## Project Structure

```text
app/ViewModels/Support/SupportRequestViewModel.php   # hasActiveIssueLinks(), progress(), issueLinks(), thread(), userEmail()
app/Enums/SupportRequestStatusEnum.php               # nothing; the "In progress" badge is the view model's (R2)
app/Http/Controllers/App/Support/SupportRequestController.php  # eager load activeIssueLinks
app/Http/Controllers/Api/SupportRequestController.php  # load activeIssueLinks on show and create
app/Http/Resources/SupportRequestResource.php        # issue_links, whenLoaded
app/Http/Resources/SupportIssueLinkResource.php      # new, author's shape: reference, url, linked_at
resources/views/app/support/show.blade.php           # redrawn as both artboards
resources/views/components/steps.blade.php           # track variant with details and label (R3)
resources/views/app/support/_issue-link-line.blade.php  # new, "Linked to :count GitHub issues" line
resources/views/app/support/_message.blade.php       # author on the right, team on the left (R5)
resources/docs/api/32-support-requests.php           # issue_links documented
lang/*.json                                           # monica:localize
```

**Structure Decision**: existing folders only. The admin `SupportIssueLinkResource` stays as it is,
since it carries the administrator's name (FR-005).

## Order of work

1. View model methods with their tests (R1, R2, R4).
2. User resource, new link resource, controller loading; flip the test that asserted no `issue_links`.
3. `show.blade.php`, `x-steps`, `_issue-link-line`, `_message` as the artboards, light and dark, phone width.
4. Strings, translations, API reference, changelog entry.
5. Side by side check (quickstart), the accessibility reviewer, the whole suite, then `definition-of-done`.

## Tests

| Test | Proves |
| --- | --- |
| `Unit\ViewModels\Support\SupportRequestViewModelTest` | `issueLinks()` active only, oldest first; `progress()` for each status, linked or not; `thread()` merges link lines per R4; badge label and tone when tracked |
| `Feature\Controllers\Api\SupportRequestControllerTest` | `issue_links` present with reference, url, linked_at; no `linked_by`; unlinked left out |
| `Feature\Controllers\App\Support\SupportRequestControllerTest` | The screen renders "Tracked on GitHub" and an issue link when linked, the team line when not |

No MCP test: `GetSupportRequest` adds nothing beyond `answerThroughApi()` (`.claude/rules/mcp.md`).

## Done

`definition-of-done` before the commit: tests, `monica:localize --check`, PHPStan, Pint, changelog, API reference.
