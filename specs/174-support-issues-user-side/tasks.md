# Tasks: A support request as its author reads it, with its GitHub issues

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [contracts/api.md](contracts/api.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III; each test task comes before the code it proves.

## Phase 1: Setup

- [X] T001 Create branch `2026-12-03-support-issues-user-side` from an up to date `main`, carrying `specs/174-support-issues-user-side/`

## Phase 2: Foundational

- [X] T002 Test in tests/Unit/ViewModels/Support/SupportRequestViewModelTest.php `hasActiveIssueLinks()` (an active link counts, an unlinked one does not) and `progress()` for every row of research R2, as `{steps, details, current}`
- [X] T003 Add `hasActiveIssueLinks()` and `progress()` to app/ViewModels/Support/SupportRequestViewModel.php per research R2, reading `activeIssueLinks`
- [X] T004 Eager load `activeIssueLinks` in `show` of app/Http/Controllers/App/Support/SupportRequestController.php
- [X] T005 Add the `track` variant, `details` and `label` to resources/views/components/steps.blade.php, tested in tests/Feature/Views/Components/StepsTest.php (research R3)
- [X] T006 Redraw the head of resources/views/app/support/show.blade.php as the artboards' status panel: badge, reference, category, opened date, title, then `<x-steps variant="track">` fed by `progress()`

**Checkpoint**: both layouts show the right progress line; the panel's lower band is still empty.

## Phase 3: User Story 1 - Waits on GitHub (P1) MVP

**Independent Test**: quickstart step 3, compared with `UserRequest.dc.html`.

- [X] T007 [US1] Test in tests/Unit/ViewModels/Support/SupportRequestViewModelTest.php `issueLinks()` (active only, oldest first, `reference` and `url`), and `statusLabel()`, `statusTone()`, `statusIcon()` answering “In progress”, `info`, `activity` while tracked and not solved (research R2)
- [X] T008 [US1] Add `issueLinks()` and the tracked branch of the three status methods to app/ViewModels/Support/SupportRequestViewModel.php
- [X] T009 [US1] Test in tests/Feature/Controllers/App/Support/SupportRequestControllerTest.php that a linked request renders “Tracked on GitHub” and an issue link with its address and `target="_blank"`
- [X] T010 [US1] Add the tracked band to resources/views/app/support/show.blade.php: `link` icon, “Tracked on GitHub”, the counted sentence of research R6 through `trans_choice()`, and one row per issue (dot, reference, arrow) opening in a new tab with its accessible name saying so
- [X] T011 [US1] Add the success notice “Nothing needed from you.” above the reply form of resources/views/app/support/show.blade.php when tracked and not solved (research R6)

**Checkpoint**: a linked request reads as `UserRequest.dc.html`, without the thread line.

## Phase 4: User Story 2 - Nothing linked (P1)

**Independent Test**: quickstart step 2, compared with `UserRequestNoIssue.dc.html`.

- [X] T012 [US2] Test in tests/Unit/ViewModels/Support/SupportRequestViewModelTest.php that `userEmail()` answers the signed in user's address
- [X] T013 [US2] Add `userEmail()` to app/ViewModels/Support/SupportRequestViewModel.php
- [X] T014 [US2] Test in tests/Feature/Controllers/App/Support/SupportRequestControllerTest.php that an unlinked request renders “Someone from the team will read this and answer here” and no “Tracked on GitHub”
- [X] T015 [US2] Add the untracked band (`mail` icon, the two lines of research R6 with `:email`) and the quiet “Forgot something?” notice to resources/views/app/support/show.blade.php; keep today's solved notice in place of either notice on a solved request

**Checkpoint**: both layouts render; reply, attachments and “Mark as solved” work as before.

## Phase 5: User Story 3 - The thread records the linking (P2)

**Independent Test**: quickstart steps 3 and 4, the thread lines.

- [X] T016 [US3] Test in tests/Unit/ViewModels/Support/SupportRequestViewModelTest.php `thread()`: messages and link lines merged by time; links with no visible message between them become one line counted at the first link's time; unlinked links still counted; no line for an unlink; internal notes absent (research R4)
- [X] T017 [US3] Add `thread()` to app/ViewModels/Support/SupportRequestViewModel.php returning a list of `{kind: 'message'|'linked', ...}`, reading `issueLinks` and `visibleMessages`
- [X] T018 [P] [US3] Write resources/views/app/support/_issue-link-line.blade.php: the centred line, `link` icon, `trans_choice('Linked to :count GitHub issue|Linked to :count GitHub issues', ...)` and its time
- [X] T019 [P] [US3] Redraw resources/views/app/support/_message.blade.php as research R5: the author's messages on the right as “You”, the team's on the left with its badge, files unchanged
- [X] T020 [US3] Replace the messages loop of resources/views/app/support/show.blade.php with a “Conversation” section looping `thread()` and including either partial

## Phase 6: User Story 4 - Through the API and the MCP server (P2)

**Independent Test**: quickstart step 7 against contracts/api.md.

- [X] T021 [US4] In tests/Feature/Controllers/Api/SupportRequestControllerTest.php replace the `assertJsonMissingPath('data.attributes.issue_links')` assertion with: active links present with `reference`, `url`, `linked_at`, an unlinked one absent, no `linked_by`
- [X] T022 [P] [US4] Write app/Http/Resources/SupportIssueLinkResource.php in the shape of contracts/api.md
- [X] T023 [US4] Add `issue_links` through `whenLoaded('activeIssueLinks')` to app/Http/Resources/SupportRequestResource.php, and load `activeIssueLinks` in `show` and `create` of app/Http/Controllers/Api/SupportRequestController.php
- [X] T024 [P] [US4] Document `issue_links` in resources/docs/api/32-support-requests.php with the api-docs-writer skill

## Phase 7: Polish

- [X] T025 Run `php artisan monica:localize` and translate the new strings with the translations skill, then `php artisan monica:localize --check`
- [X] T026 [P] Write the changelog entry with the changelog skill
- [X] T027 Walk quickstart.md steps 1 to 6, light and dark, phone width, keyboard and VoiceOver, side by side with the two artboards
- [X] T028 Run the accessibility-reviewer and rules-reviewer agents on the change and fix what they confirm
- [X] T029 Run `vendor/bin/pint --dirty --format agent`, the whole suite, then the definition-of-done skill

## Dependencies

Setup → Foundational → US1 and US2 (either order, same file `show.blade.php`, so not in parallel) → US3 → Polish. US4 depends on Setup only and can run beside US1 to US3. Within a story, tests come first.

## Parallel examples

- US3: T018 and T019 together, after T017.
- US4: T022 and T024 together, while another agent works on US1.

## Implementation strategy

MVP is Phases 1 to 3: the linked layout, which is the reason for the change. US2 follows at once, since an unlinked request must not look broken. US3 and US4 complete the spec; Polish closes with `definition-of-done`.
