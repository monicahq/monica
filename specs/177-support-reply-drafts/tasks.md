# Tasks: Draft replies to support requests

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III; each test task comes before the code it proves.

## Phase 1: Setup

- [X] T001 Create the migration `2026_12_06_000000_create_support_reply_drafts_table.php` with `SupportReplyDraft.uuid`, `SupportReplyDraft.support_request_id`, `SupportReplyDraft.author_user_id`, `SupportReplyDraft.author_name`, `SupportReplyDraft.body` and the timestamps of data-model.md, `up()` only, in database/migrations/
- [X] T002 Create app/Models/SupportReplyDraft.php (data-model.md, Model `SupportReplyDraft`) with a full model docblock, and database/factories/SupportReplyDraftFactory.php
- [X] T003 Add `replyDraft()` and its `@property-read` line (data-model.md, `SupportRequest`) to app/Models/SupportRequest.php

## Phase 2: Foundational

- [X] T004 Add `SupportReplyDraftSaved` and `SupportReplyDraftDiscarded` with their wording and `mail` icon (data-model.md, Administrator log) to app/Enums/AdministratorActionEnum.php, in every match the support cases sit in

**Checkpoint**: the table and the model exist; nothing writes a draft yet.

## Phase 3: User Story 1 - Save a reply as a draft without sending it (P1) MVP

**Independent Test**: tests below, then quickstart steps 1 and 3.

- [X] T005 [US1] Test in tests/Unit/Actions/SaveSupportReplyDraftTest.php: creates the row, a second save replaces body and author, status and `last_activity_at` untouched, `Notification::assertNothingSent()`, non administrator not found, `LogAdministratorAction` dispatched on `low`
- [X] T006 [US1] Write app/Actions/SaveSupportReplyDraft.php (administrator, request, body) per data-model.md Rules, trimming `SupportReplyDraft.body` and writing `SupportReplyDraft.author_user_id` and `SupportReplyDraft.author_name`, modelled on app/Actions/AddSupportNote.php (research R2)
- [X] T007 [P] [US1] Add to tests/Unit/ViewModels/Admin/SupportRequestViewModelTest.php that `draft()` gives body, author name and saved time, or null
- [X] T008 [US1] Add `draft()` to app/ViewModels/Admin/SupportRequestViewModel.php and eager load `replyDraft` where the request is loaded
- [X] T009 [US1] Test in tests/Feature/Controllers/App/Admin/SupportReplyDraftControllerTest.php that `update` redirects to the request with “Your draft is saved.” and an empty body is refused under the field
- [X] T010 [US1] Write `update` in app/Http/Controllers/App/Admin/SupportReplyDraftController.php (`body` per data-model.md `SupportReplyDraft.body`) and its route in routes/administrator.php per contracts/api.md
- [X] T011 [US1] In resources/views/app/admin/support/_composer.blade.php fill the reply textarea with `old('body')`, else the draft; add the line naming who saved it and when; add **Save draft** as a second submit button with `formaction` and `name="_method" value="PUT"` (research R4)
- [X] T012 [P] [US1] Add to tests/Feature/Controllers/Api/SupportRequestControllerTest.php that the user's answer holds no draft text while one exists

## Phase 4: User Story 2 - Edit, send or discard the draft (P1)

**Independent Test**: tests below, then quickstart steps 4 to 6.

- [X] T013 [US2] Add to tests/Unit/Actions/SendSupportReplyTest.php: the draft it is given is deleted; a draft it is not given stays
- [X] T014 [US2] Add the optional `?SupportReplyDraft $draft` to app/Actions/SendSupportReply.php, deleted inside the existing transaction (research R3)
- [X] T015 [P] [US2] Test in tests/Unit/Actions/SendSupportReplyDraftTest.php: reply written with the draft's body and signed by the sender, draft gone, `SupportReplySent` sent, status honoured, no draft not found, non administrator not found
- [X] T016 [US2] Write app/Actions/SendSupportReplyDraft.php (administrator, request, status) calling `SendSupportReply` with the draft, never inside a second transaction (research R3)
- [X] T017 [P] [US2] Test in tests/Unit/Actions/DiscardSupportReplyDraftTest.php: draft gone, no draft not found, non administrator not found, `LogAdministratorAction` dispatched on `low`
- [X] T018 [US2] Write app/Actions/DiscardSupportReplyDraft.php per data-model.md Rules
- [X] T019 [US2] Add to tests/Feature/Controllers/App/Admin/SupportControllerTest.php, beside the existing reply tests, that sending from the composer removes the draft
- [X] T020 [US2] Pass the request's draft to `SendSupportReply` in app/Http/Controllers/App/Admin/SupportReplyController.php
- [X] T021 [US2] Add to tests/Feature/Controllers/App/Admin/SupportReplyDraftControllerTest.php that `destroy` redirects with “Your draft is discarded.” and answers not found with no draft
- [X] T022 [US2] Write `destroy` in app/Http/Controllers/App/Admin/SupportReplyDraftController.php and its route in routes/administrator.php
- [X] T023 [US2] Add **Discard draft** with `x-delete-action`, outside the reply form, warning that the text cannot be recovered, in resources/views/app/admin/support/_composer.blade.php; add to tests/Feature/Controllers/App/Admin/SupportControllerTest.php the screen test asserting Save draft and Discard draft are offered when a draft exists

## Phase 5: User Story 4 - Through the API and the MCP server (P1)

**Independent Test**: API tests below, then quickstart steps 7 and 8.

- [X] T024 [US4] Write app/Http/Resources/Admin/SupportReplyDraftResource.php in the shape of contracts/api.md (`saved_by` from `SupportReplyDraft.author_name`, `saved_at` from `updated_at`)
- [X] T025 [US4] Test in tests/Feature/Controllers/Api/Admin/SupportReplyDraftControllerTest.php: `PUT` 200 shape, 422 on `body`, `DELETE` 204, 404 with no draft
- [X] T026 [US4] Write app/Http/Controllers/Api/Admin/SupportReplyDraftController.php (`update`, `destroy`, `body` per data-model.md `SupportReplyDraft.body`) and its routes in routes/api.php per contracts/api.md
- [X] T027 [US4] Test in tests/Feature/Controllers/Api/Admin/SupportReplyDraftSendControllerTest.php: 201 with the reply shape of `replies.create`, `status` honoured, 404 with no draft
- [X] T028 [US4] Write app/Http/Controllers/Api/Admin/SupportReplyDraftSendController.php (`create`, `status` as app/Http/Controllers/Api/Admin/SupportReplyController.php) and its route in routes/api.php
- [X] T029 [US4] Add to tests/Feature/Controllers/Api/Admin/SupportRequestControllerTest.php: `reply_draft` in show, null without a draft
- [X] T030 [US4] Add `reply_draft` to app/Http/Resources/Admin/SupportRequestResource.php and eager load `replyDraft` in `show` of app/Http/Controllers/Api/Admin/SupportRequestController.php
- [X] T031 [US4] Write app/Mcp/Tools/SaveSupportReplyDraft.php and SendSupportReplyDraft.php modelled on app/Mcp/Tools/SendSupportReply.php, annotations per contracts/api.md
- [X] T032 [US4] Add to tests/Unit/Mcp/Tools/SupportQueueToolsTest.php that `discard-support-reply-draft` answers “Draft discarded.”, then write app/Mcp/Tools/DiscardSupportReplyDraft.php
- [X] T033 [US4] Register the three tools in app/Mcp/Servers/MonicaServer.php

## Phase 6: User Story 3 - Know which requests hold a draft (P2)

**Independent Test**: tests below, then quickstart step 2.

- [X] T034 [US3] Add to tests/Unit/Helpers/SupportQueueTest.php that only the request holding a draft reports one
- [X] T035 [US3] Add `withExists('replyDraft')` to `query()` in app/Helpers/SupportQueue.php (research R7)
- [X] T036 [US3] Carry `hasDraft` on each row of app/ViewModels/Admin/SupportQueueViewModel.php, with its test in tests/Unit/ViewModels/Admin/SupportQueueViewModelTest.php
- [X] T037 [US3] Show an `x-badge` reading “Draft” in resources/views/app/admin/support/_row.blade.php
- [X] T038 [US3] Add `has_draft` to app/Http/Resources/Admin/SupportRequestResource.php, with its assertion in tests/Feature/Controllers/Api/Admin/SupportRequestControllerTest.php

## Phase 7: Polish

- [X] T039 Run `php artisan monica:localize`, translate the new strings with the translations skill, then `monica:localize --check`
- [X] T040 [P] Update the API reference with the api-docs-writer skill and the MCP documentation for the three tools
- [X] T041 Run the whole suite, PHPStan and `vendor/bin/pint --dirty --format agent`
- [X] T042 Walk the quickstart, run the accessibility-reviewer and rules-reviewer agents, then `definition-of-done`

## Dependencies

- Setup, then Foundational, block everything.
- US1 comes first: US2 edits the composer US1 builds and sends the draft US1 saves.
- US4 needs the actions of US1 and US2; it is independent of US3.
- US3 needs only Setup; it touches `SupportRequestResource` after US4 (T030 before T038).

## Parallel examples

- In US1: T007 and T012 beside T005 and T006.
- In US2: T015 and T017 beside T013 and T014.
- After US2: T034 to T037 (US3) beside T024 to T033 (US4); only T038 waits for T030.

## Implementation strategy

US1 alone is a usable increment: drafts saved and kept from the user. Then US2, US4 and US3, then
Polish. One pull request carries all four.
