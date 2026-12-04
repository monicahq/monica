# Tasks: Support requests redrawn, and linked to GitHub issues

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III; each test task comes before the code it proves.

## Phase 1: Setup

- [X] T001 Create the migration for `support_issue_links` with every column and the index of data-model.md (`SupportIssueLink.*`), `up()` only, with `php artisan make:migration --no-interaction` in database/migrations/
- [X] T002 Create app/Models/SupportIssueLink.php with the fields, relationships, `reference` and `url` accessors and `active()` scope of data-model.md, full model docblock, and database/factories/SupportIssueLinkFactory.php with an `unlinked()` state
- [X] T003 Add `issueLinks()` and `activeIssueLinks()` (data-model.md, `SupportRequest`) and their `@property-read` lines to app/Models/SupportRequest.php

## Phase 2: Foundational

- [X] T004 [P] Test in tests/Unit/Models/SupportIssueLinkTest.php the `reference` and `url` accessors and the `active()` scope
- [X] T005 [P] Test in tests/Unit/Helpers/GithubIssueReferenceTest.php both accepted forms, `pull` addresses, query and fragment ignored, and `#12`, another host, an empty string refused (research R2)
- [X] T006 Write app/Helpers/GithubIssueReference.php returning `array{owner: string, repository: string, number: int}|null` (research R2, R3)
- [X] T007 Add `SupportIssueLinked` and `SupportIssueUnlinked` with their wording and `mail` icon (data-model.md, Administrator log) to app/Enums/AdministratorActionEnum.php, in every match the support cases sit in

**Checkpoint**: the table, the model and the parser exist; nothing writes links yet.

## Phase 3: User Story 1 - Link a request to the GitHub issues it waits on (P1) MVP

**Independent Test**: action and controller tests below, then quickstart steps 3 and 4.

- [X] T008 [US1] Test in tests/Unit/Actions/LinkSupportIssueTest.php: row written with `user_id` and `user_name`, duplicate refused case ignored on `reference`, relinking after an unlink allowed, malformed refused, non administrator not found, status and `last_activity_at` untouched, `LogAdministratorAction` dispatched on `low`
- [X] T009 [US1] Write app/Actions/LinkSupportIssue.php (administrator, request, reference) per data-model.md Rules, throwing `ValidationException` on `reference`, modelled on app/Actions/AddSupportNote.php
- [X] T010 [US1] Test in tests/Feature/Controllers/App/Admin/SupportIssueLinkControllerTest.php that `create` redirects to the request with “Issue linked.”, and a refusal of the action lands under the field with the input kept
- [X] T011 [US1] Write `create` in app/Http/Controllers/App/Admin/SupportIssueLinkController.php (`reference` required, string, max 255) and its route in routes/administrator.php per contracts/api.md

## Phase 4: User Story 2 - Remove a link (P1)

**Independent Test**: action and controller tests below, then quickstart step 5.

- [X] T012 [US2] Test in tests/Unit/Actions/UnlinkSupportIssueTest.php: `unlinked_at`, `unlinked_by_user_id`, `unlinked_by_name` set; an inactive link or one of another request not found; non administrator not found; log dispatched
- [X] T013 [US2] Write app/Actions/UnlinkSupportIssue.php (administrator, request, link) per data-model.md Rules
- [X] T014 [US2] Add the `destroy` test to tests/Feature/Controllers/App/Admin/SupportIssueLinkControllerTest.php: redirect with “Issue unlinked.”, a wrong request's link not found
- [X] T015 [US2] Write `destroy` in app/Http/Controllers/App/Admin/SupportIssueLinkController.php and its route in routes/administrator.php

## Phase 5: User Story 3 - The list and the request look like the design (P1)

**Independent Test**: view model and screen tests below, then quickstart steps 1, 2, 6 and 9.

- [X] T016 [P] [US3] Test in tests/Unit/Helpers/SupportQueueTest.php that `linked` `yes` and `no` filter rows and counts, other values ignored, and that it counts in `hasFilters()` and `parameters()`
- [X] T017 [US3] Add `linked` to app/Helpers/SupportQueue.php over `activeIssueLinks` (research R6)
- [X] T018 [US3] Update tests/Unit/ViewModels/Admin/SupportQueueViewModelTest.php for the list only: rows carry reference, access and age, no `current`, GitHub filter options
- [X] T019 [US3] Reduce app/ViewModels/Admin/SupportQueueViewModel.php to the list (research R5); access comes from `$account->accessKind()` as app/Helpers/SupportRequestFacts.php reads it
- [X] T020 [US3] Test in tests/Unit/ViewModels/Admin/SupportRequestViewModelTest.php: summary, links oldest first with remove URLs, history merging status changes, linkings and unlinkings newest first (research R4), breadcrumb back URL keeps the queue parameters
- [X] T021 [US3] Write app/ViewModels/Admin/SupportRequestViewModel.php from the request parts moved out of SupportQueueViewModel, plus `links()` and the merged `history()`
- [X] T022 [US3] Make `show` in app/Http/Controllers/App/Admin/SupportController.php render `app.admin.support.show` with SupportRequestViewModel, and read `linked` instead of offering `user` in `queue()`
- [X] T023 [US3] Redraw resources/views/app/admin/support/index.blade.php and _row.blade.php as artboard `Main.dc.html` with the components of research R8; GitHub select in place of User
- [X] T024 [US3] Write resources/views/app/admin/support/show.blade.php as artboard `Detail.dc.html`: breadcrumb `nav`, header with status badge and Move, thread, composer, side column
- [X] T025 [US3] Write resources/views/app/admin/support/_issue-links.blade.php: named region, list of links opening in a new tab, `x-delete-action` per link (research R7), empty sentence, link field with its error
- [X] T026 [US3] Move the history out of resources/views/app/admin/support/_context.blade.php into show.blade.php with the merged lines; restyle _composer.blade.php and _message.blade.php to the artboard where they differ
- [X] T027 [US3] Update tests/Feature/Controllers/App/Admin/SupportControllerTest.php: the list and the request screens each render; the links panel contract (form action, field `name`, `aria-label` of each remove control)

## Phase 6: User Story 4 - Through the API and the MCP server (P2)

**Independent Test**: API tests below, then quickstart step 7.

- [X] T028 [P] [US4] Test in tests/Feature/Controllers/Api/Admin/SupportIssueLinkControllerTest.php: 201 and its shape, 422 on `reference`, 204, 404 on an inactive link or another request's link
- [X] T029 [US4] Write app/Http/Resources/Admin/SupportIssueLinkResource.php and app/Http/Controllers/Api/Admin/SupportIssueLinkController.php, with both routes in routes/api.php per contracts/api.md
- [X] T030 [US4] Add to tests/Feature/Controllers/Api/Admin/SupportRequestControllerTest.php: `issue_links` in show, the `linked` filter
- [X] T031 [US4] Add `issue_links` to app/Http/Resources/Admin/SupportRequestResource.php and `linked` plus the eager load to app/Http/Controllers/Api/Admin/SupportRequestController.php
- [X] T032 [US4] Add to tests/Feature/Controllers/Api/SupportRequestControllerTest.php that the user's answer holds no `issue_links`
- [X] T033 [US4] Write app/Mcp/Tools/LinkSupportIssue.php and UnlinkSupportIssue.php modelled on app/Mcp/Tools/AddSupportNote.php (research R9), add `linked` to app/Mcp/Tools/ListSupportQueue.php, register both in app/Mcp/Servers/MonicaServer.php

## Phase 7: Polish

- [X] T034 Run `php artisan monica:localize`, translate the new strings with the translations skill, then `monica:localize --check`
- [X] T035 [P] Update the API reference with the api-docs-writer skill and the MCP documentation for the two tools
- [X] T036 Run the whole suite, PHPStan and `vendor/bin/pint --dirty --format agent`
- [X] T037 Compare both screens with the artboards (quickstart), run the accessibility-reviewer and rules-reviewer agents, then `definition-of-done`

## Dependencies

- Phase 1 then Phase 2 before every story.
- US1 before US2 (unlinking needs a link). US3 needs US1 and US2 for the panel, but T016 to T021 can start after Phase 2.
- US4 needs the actions of US1 and US2; it is independent of US3.

## Parallel examples

- Phase 2: T004 and T005 together.
- After US2: T016 to T021 (US3) beside T028 to T033 (US4); they touch different files except routes/api.php, which only US4 edits.

## Implementation strategy

MVP is US1, proven by its tests; the panel that shows it on screen lands with T025. Then US2, then the redraw (US3) and the API and MCP (US4)
in parallel, then Polish. One pull request carries all four.
