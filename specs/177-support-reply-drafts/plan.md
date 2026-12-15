# Implementation Plan: Draft replies to support requests

**Branch**: `2026-12-06-support-reply-drafts` | **Date**: 2026-12-06 | **Spec**: [spec.md](spec.md)

## Summary

A support request gains one draft reply, shared by administrators, which they save, send or discard on
the request screen, through the administrator API and through MCP. A draft lives in a table of its own,
so nothing the user reads can reach it. Decisions: [research.md](research.md). Storage:
[data-model.md](data-model.md). Interfaces: [contracts/api.md](contracts/api.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel major. **Frontend**: Blade, Tailwind, Alpine.

**Storage**: one new table. **Testing**: PHPUnit with `RefreshDatabase`. No new dependency.

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | `SaveSupportReplyDraft`, `SendSupportReplyDraft`, `DiscardSupportReplyDraft` hold the rules |
| II. Simplicity | One table, one row per request, no version history, no policy (R1, R2, R5) |
| III. Tested | Tests below |
| IV. Laravel | Migration with `up()` only, `foreignIdFor()->constrained()`, inline validation |
| V. Localized | New strings through `__()` and `monica:localize` |
| VI. Nothing changes under anybody's feet | Existing requests start with no draft; replies behave as today |
| VII. Stable core | Not concerned |
| VIII. Nothing disappears | Discard is confirmed and warned; a direct API reply never erases a draft (R3) |
| IX. Accessible | Draft status in words, Save draft a named button, discard confirmed with focus returned |
| X. API | Three API routes, two resource fields and three MCP tools in the same change |
| XI. Short record | Within caps |

No violation, no complexity tracking.

## Project Structure

```text
database/migrations/2026_12_06_000000_create_support_reply_drafts_table.php   # new
app/Models/SupportReplyDraft.php, database/factories/SupportReplyDraftFactory.php  # new
app/Models/SupportRequest.php                                      # replyDraft()
app/Actions/SaveSupportReplyDraft.php, SendSupportReplyDraft.php, DiscardSupportReplyDraft.php  # new
app/Actions/SendSupportReply.php                                   # optional draft to delete, R3
app/Enums/AdministratorActionEnum.php                              # two cases
app/Helpers/SupportQueue.php                                       # withExists('replyDraft'), R7
app/Http/Controllers/App/Admin/SupportReplyDraftController.php     # new, update and destroy
app/Http/Controllers/App/Admin/SupportReplyController.php          # passes the request's draft
app/Http/Controllers/Api/Admin/SupportReplyDraftController.php     # new, update and destroy
app/Http/Controllers/Api/Admin/SupportReplyDraftSendController.php # new, create
app/Http/Controllers/Api/Admin/SupportRequestController.php        # eager load the draft
app/Http/Resources/Admin/SupportRequestResource.php, SupportReplyDraftResource.php (new)
app/Mcp/Tools/SaveSupportReplyDraft.php, SendSupportReplyDraft.php, DiscardSupportReplyDraft.php (new)
app/Mcp/Servers/MonicaServer.php                                   # registers the three tools
app/ViewModels/Admin/SupportRequestViewModel.php                   # draft(), R4
app/ViewModels/Admin/SupportQueueViewModel.php                     # row carries hasDraft
routes/administrator.php, routes/api.php
resources/views/app/admin/support/_composer.blade.php              # Save draft, draft line, Discard
resources/views/app/admin/support/_row.blade.php                   # Draft badge
lang/*.json                                                         # monica:localize
API reference, MCP documentation                                    # their skills
```

**Structure Decision**: existing folders only. Test files go beside the existing tests of each class.

## Order of work

1. Migration, model, factory, `replyDraft()`.
2. The three actions, the change to `SendSupportReply`, the log cases; tests first.
3. API routes, controllers, resources; the three MCP tools and their registration.
4. View models, composer and queue row; the whole suite.
5. Strings and translations, API reference, MCP documentation.
6. Quickstart by hand, the accessibility reviewer, then `definition-of-done`.

## Tests

| Test | Proves |
| --- | --- |
| `SaveSupportReplyDraftTest` | Creates, then replaces body and author; status and last activity untouched; nothing sent or notified; non administrator not found; log dispatched |
| `SendSupportReplyDraftTest` | Reply written with the draft's body, signed by the sender; draft gone; email sent; no draft not found; non administrator not found |
| `DiscardSupportReplyDraftTest` | Draft gone; no draft not found; non administrator not found; log dispatched |
| `SendSupportReplyTest` | Deletes the draft it is given; leaves the draft alone when given none |
| `SupportQueueTest` | `has_draft` true only on the request holding one |
| `SupportRequestViewModelTest` | `draft()` gives body, author and time, or null |
| `Feature\...\App\Admin\SupportReplyDraftControllerTest` | Update and destroy redirect with flash; body refused when empty |
| `Feature\...\App\Admin\SupportControllerTest` | Sending from the composer removes the draft |
| `Feature\...\Api\Admin\SupportReplyDraftControllerTest` | 200 shape, 422 on `body`, 204, 404 with no draft |
| `Feature\...\Api\Admin\SupportReplyDraftSendControllerTest` | 201 shape, `status` honoured, 404 with no draft |
| `Feature\...\Api\Admin\SupportRequestControllerTest` | `reply_draft` in the show answer, `has_draft` in the list |
| User side `SupportRequestControllerTest` (API) | No draft anywhere in the user's answer |
| Admin support screen test | The composer offers Save draft and Discard when a draft exists |

`SupportQueueToolsTest` gains one test for `discard-support-reply-draft`, which answers its own sentence
(`.claude/rules/mcp.md`).

## Done

`definition-of-done` before the commit: tests, `monica:localize --check`, PHPStan, Pint, changelog,
API reference, MCP documentation.
