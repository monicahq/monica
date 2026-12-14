# Tasks: Testimonials

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/http.md](contracts/http.md), [contracts/mcp.md](contracts/mcp.md)

**Tests**: required by constitution principle III, written in the layer `.claude/rules/testing.md` assigns, with Office characters. `[API]` is the API and MCP phase, which carries FR-010 (the spec has no story of its own for it). Read the `actions`, `models`, `migrations`, `controllers`, `view-models`, `views`, `routes`, `api-writer` and `mcp-development` skills before the phase that uses them.

## Phase 1: Setup

- [X] T001 [P] Add `testimonials_enabled` (`env('TESTIMONIALS_ENABLED', false)`) to config/monica.php and `TESTIMONIALS_ENABLED=false` to .env.example (R1)
- [X] T002 [P] Create `TestimonialModerationStatusEnum` (pending, approved, rejected), `TestimonialPublicationStatusEnum` (unpublished, published, removal_requested) and `TestimonialEventKindEnum` (submitted, resubmitted, approved, rejected, published, withdrawn), all `Translatable`, with the values of data-model.md `Testimonial.moderation_status`, `Testimonial.publication_status` and `TestimonialEvent.kind`, in app/Enums/
- [X] T003 [P] Add cases for submit, revise and withdraw to app/Enums/UserActionEnum.php, for approve, reject, publish and confirm removal to app/Enums/AdministratorActionEnum.php, and `TestimonialSubmitted`, `TestimonialRemovalRequested`, `TestimonialApproved`, `TestimonialRejected` to app/Enums/EmailType.php, with their log sentences
- [X] T004 [P] Create `TestimonialAvailability` with `isEnabled()`, `isOffered()` and `administrators()` copied from `SupportAvailability` (R2) in app/Helpers/TestimonialAvailability.php
- [X] T005 [P] Test the three enums (labels, every case translatable) in tests/Unit/Enums/
- [X] T006 [P] Test `TestimonialAvailability` (off, on without an active administrator, on with one, deactivated administrator left out) in tests/Unit/Helpers/TestimonialAvailabilityTest.php

## Phase 2: Foundational

- [X] T007 Migration `testimonials` per data-model.md, citing `Testimonial.user_id` (nullable, nullOnDelete), `Testimonial.display_name` (string 100), `Testimonial.website` (string 2048, nullable), `Testimonial.photo_disk`, `Testimonial.photo_path`, `Testimonial.resubmitted_from`, `Testimonial.version`, `Testimonial.consent_destination`, the seven timestamps and the two indexes, in database/migrations/2026_12_14_000000_create_testimonials_table.php
- [X] T008 Migration `testimonial_events` (`TestimonialEvent.testimonial_id` cascade, `TestimonialEvent.actor_name` nullable) in database/migrations/2026_12_14_000001_create_testimonial_events_table.php
- [X] T009 [P] Model `Testimonial` (`#[RouteKey('uuid')]`, `HasUuids`, no `ResolvesModelInAccount`, enum casts, `DESTINATION`, `events()`, `author()`, `forTheWebsite()` returning exactly `quote`, `name`, `website`, `avatar` per R9, a photo path built by the model and never from a request, `removeFiles()`) in app/Models/Testimonial.php
- [X] T010 [P] Model `TestimonialEvent` (written once) in app/Models/TestimonialEvent.php
- [X] T011 Add `testimonials()` to app/Models/User.php
- [X] T012 [P] Factories with states `pending`, `approved`, `rejected`, `published`, `removalRequested`, `authorDeleted` in database/factories/Testimonial{,Event}Factory.php
- [X] T013 [P] Model tests: `forTheWebsite()` holds exactly four keys whatever the author has (SC-003), the photo path stays under `testimonials/{uuid}/`, in tests/Unit/Models/TestimonialTest.php
- [X] T014 [P] `TestimonialPolicy` with `update` and `publish` (R7), returning `Response::deny()` with the wording the reader sees, in app/Policies/TestimonialPolicy.php
- [X] T015 [P] `TestimonialPolicyTest`: each ability permitted, refused with its reason, refused with nobody signed in, in tests/Unit/Policies/TestimonialPolicyTest.php
- [X] T016 Rate limiter `testimonials` (3 a minute, 10 an hour per user, R11) in app/Providers/AppServiceProvider.php

**Checkpoint**: tables, models, policy and factories exist; stories can start.

## Phase 3: User Story 1, an operator switches testimonials on from the configuration (P1) MVP

**Independent test**: switch the setting on and off from `/admin/configuration` and watch the Settings navigation.

- [X] T017 [US1] Add `TestimonialsEnabled` to app/Enums/InstanceSettingEnum.php: kind Boolean, `environmentVariable()` answering `TESTIMONIALS_ENABLED` (not the `MONICA_` default), description, `warnsWhen()` `switchedOff` and a warning; add `Testimonials` to app/Enums/InstanceSettingGroupEnum.php with its label
- [X] T018 [US1] Make the warning name how many testimonials are pending, approved and published and say all are kept, and drop it when none exist, in app/ViewModels/Admin/ConfigurationViewModel.php (R1, FR-002)
- [X] T019 [P] [US1] Extend tests/Unit/Enums/InstanceSettingEnumTest.php (boolean, off by default, group, variable name, translatable description and warning) and tests/Unit/ViewModels/Admin/ConfigurationViewModelTest.php (counted warning, none when nothing exists)
- [X] T020 [US1] Controller test: switching on and off from the configuration is journalled, reverting returns authority to the variable, in tests/Feature/Controllers/App/Admin/InstanceSettingControllerTest.php

**Checkpoint**: the operator can switch the feature; nothing else is reachable yet.

## Phase 4: User Story 2, a user shares a testimonial and follows it (P1)

**Independent test**: Michael Scott ticks the box, submits, and reads his status screen.

- [X] T021 [US2] Action `SubmitTestimonial` (user, display name, body, website, photo, consent): refuses while the setting is off, a second live row under a lock on the user row (R3), an unticked agreement, `Testimonial.body` over 1,000 characters, a website that is not http or https, a photo that is not JPG, PNG or WebP of 2 MB; stores the photo through `ResizeImage` under `testimonials/{uuid}/` (R5); records `Testimonial.consented_at` and `Testimonial.consent_destination`; writes the `submitted` event, `LogUserAction`, and emails administrators except the author, in app/Actions/SubmitTestimonial.php
- [X] T022 [P] [US2] Notification `TestimonialSubmitted` (`HasEmailType`, queued, link to the review screen) in app/Notifications/TestimonialSubmitted.php
- [X] T023 [P] [US2] Components `x-testimonial.card`, `x-testimonial.status`, `x-testimonial.progress` (R15), each opening with its comment and `@var` block, in resources/views/components/testimonial/
- [X] T024 [US2] `TestimonialViewModel` (author side: form or card, status labels including the rejection reason, agreement line, which actions are offered) in app/ViewModels/Testimonials/TestimonialViewModel.php
- [X] T025 [US2] Controllers `TestimonialController` (index, create) and `TestimonialPhotoController` (show, the author's own photo only) with inline validation, in app/Http/Controllers/App/Testimonials/
- [X] T026 [US2] Routes `settings.testimonials.index`, `.create`, `.photo.show`, `throttle:testimonials` on create, in routes/web.php (contracts/http.md)
- [X] T027 [US2] Views index and the form (unchecked agreement naming monicahq.com, counter, hints, error beside each field) in resources/views/app/testimonials/index.blade.php, plus the "Testimonials" entry in resources/views/components/settings/sidebar.blade.php shown only while `TestimonialAvailability::isOffered()` or the user has a row
- [X] T028 [P] [US2] Tests: `SubmitTestimonialTest` (each refusal, the stored row, agreement recorded, journal, administrators emailed except the author, photo re-encoded), notification test, `TestimonialViewModelTest` in tests/Unit/
- [X] T029 [US2] Controller test: the screen renders its copy, submit redirects with a confirmation, validation refuses, one refusal from the action reaches the form, off hides the entry, in tests/Feature/Controllers/App/Testimonials/TestimonialControllerTest.php

**Checkpoint**: a user can share a testimonial and see it pending.

## Phase 5: User Story 3, an administrator reviews and publishes (P1)

**Independent test**: Jordan Lee approves one, copies the block, marks it published, then rejects another.

- [X] T030 [P] [US3] Actions `ApproveTestimonial` and `RejectTestimonial` (administrator only, `ModelNotFoundException` otherwise, refuse a stale `Testimonial.version` per R6, refuse a row in `removal_requested`, a reason required, event, `LogAdministratorAction`, email the author) in app/Actions/
- [X] T031 [P] [US3] Action `PublishTestimonial` (administrator only, checks `publish`, sets `Testimonial.published_at`, event, log) in app/Actions/PublishTestimonial.php
- [X] T032 [P] [US3] Notifications `TestimonialApproved` and `TestimonialRejected` (reason in the body, to the author only) in app/Notifications/
- [X] T033 [US3] Shared reads `ListTestimonialQueue` (five views, oldest first, counts) and `GetTestimonialForReview` in app/Actions/
- [X] T034 [US3] View models `TestimonialQueueViewModel` and `TestimonialReviewViewModel` (labels New, Resubmitted, Edited after approval, "Account deleted", details, activity from events, the block for the website) in app/ViewModels/Admin/; count of pending plus removal requests in `AdminNavigationViewModel`
- [X] T035 [US3] Admin controllers `TestimonialController`, `TestimonialApprovalController`, `TestimonialRejectionController`, `TestimonialPublicationController`, `TestimonialPhotoController` (download as `{slug}.webp`), taking the uuid as a string, in app/Http/Controllers/App/Admin/
- [X] T036 [US3] Admin routes of contracts/http.md in routes/administrator.php, and the "Testimonials" entry with its count in the To handle group of resources/views/layouts/admin.blade.php
- [X] T037 [US3] Views index (five tabs) and show (card, decision, copyable block with `x-copy-button`, publication, details, activity) in resources/views/app/admin/testimonials/
- [X] T038 [P] [US3] Tests: the three action tests (each transition and refusal, a non administrator not found, a stale version refused, no way to change the words), the two notification tests, the two view model tests in tests/Unit/
- [X] T039 [US3] Controller tests for the admin set: views and counts, approve, reject without a reason refused, publish, non administrator not found, in tests/Feature/Controllers/App/Admin/

**Checkpoint**: a testimonial goes from pending to published by hand.

## Phase 6: User Story 4, an author withdraws or leaves, and it is removed from the website (P1)

**Independent test**: withdraw an unpublished and a published testimonial, then delete an account holding a published one.

- [X] T040 [US4] Action `WithdrawTestimonial` (author; deletes an unpublished row and its photo at once; for a published one sets `Testimonial.consent_revoked_at`, `Testimonial.withdrawn_at` and `removal_requested`, event, `LogUserAction`, emails administrators) in app/Actions/WithdrawTestimonial.php
- [X] T041 [P] [US4] Notification `TestimonialRemovalRequested` in app/Notifications/TestimonialRemovalRequested.php
- [X] T042 [US4] Action `ConfirmTestimonialRemoval` (administrator only, refuses a row not in `removal_requested`, deletes the row, events and photo, `LogAdministratorAction` with the uuid only) in app/Actions/ConfirmTestimonialRemoval.php
- [X] T043 [US4] `DestroyAccount` deletes unpublished rows with their photos and withdraws published ones, setting `Testimonial.author_deleted_at`, before the cascade, in app/Actions/DestroyAccount.php (R4)
- [X] T044 [US4] Withdraw and confirm controllers and routes (`DELETE settings/testimonials`, `DELETE admin/testimonials/{testimonial}`), the warning dialogs, the Removal requests tab with its banner and "Account deleted" rows, in the files of T025, T026, T035, T036 and the views of T027, T037
- [X] T045 [P] [US4] Tests: `WithdrawTestimonialTest`, `ConfirmTestimonialRemovalTest`, notification test, `DestroyAccountTest` extended (unpublished and photos gone, published kept with a null `user_id` and its photo, deletion by owner and by administrator) in tests/Unit/
- [X] T046 [US4] Controller tests: withdraw both cases, confirm, non administrator not found, in the two controller test files

**Checkpoint**: consent can be withdrawn and every trace is removed on confirmation.

## Phase 7: User Story 5, an author edits and resubmits (P2)

**Independent test**: edit a rejected, an approved and a published testimonial.

- [X] T047 [US5] Action `ReviseTestimonial` (checks `update`; pending or rejected goes back to pending with `Testimonial.resubmitted_from` set; approved unpublished is voided; published sends the row to removal and inserts a new pending row; raises `Testimonial.version`, records a new agreement, `resubmitted` event, log) in app/Actions/ReviseTestimonial.php
- [X] T048 [US5] `edit` and `update` on the author controller, routes `settings.testimonials.edit` and `.update` with `throttle:testimonials`, the filled form view in resources/views/app/testimonials/edit.blade.php (R3, contracts/http.md)
- [X] T049 [P] [US5] `ReviseTestimonialTest` (the three cases, version raised, agreement renewed, refused while off or while in the queue, `PublishTestimonial` refused for the new row until the removal is confirmed) in tests/Unit/Actions/
- [X] T050 [US5] Controller test for edit and update in the author controller test file

**Checkpoint**: an author can answer a rejection.

## Phase 8: [API] The same capabilities through the API and MCP (P2, FR-010)

**Independent test**: run the journeys of phases 4 to 7 with tokens only.

- [X] T051 [P] [API] `TestimonialResource` and `Admin/TestimonialResource` (the user one never carries `author` or `events`) in app/Http/Resources/
- [X] T052 [API] User API controllers `TestimonialController`, `TestimonialRevisionController`, `TestimonialPhotoController` and routes in routes/api.php (`testimonial`, `testimonial/revisions`, R13)
- [X] T053 [API] Admin API controllers (list, show, approval, rejection, publication, destroy, photo) in app/Http/Controllers/Api/Admin/ and routes under the `administrator` and `administration` middleware
- [X] T054 [API] The ten MCP tools of contracts/mcp.md in app/Mcp/Tools/, registered in app/Mcp/Servers/MonicaServer.php, with `shouldRegister()` as written there
- [X] T055 [P] [API] Controller tests for the user and admin API (structure, validation, 404 for a non administrator, 422 for a stale version and for the feature off) in tests/Feature/Controllers/Api/
- [X] T056 [P] [API] Extend `McpCatalogueTest` and the walk of foreign records, in tests/Feature/Mcp/
- [X] T057 [P] [API] API reference pages resources/docs/api/ (testimonials, testimonials administration) and an api-changelog entry

## Phase 9: Polish and cross-cutting

- [X] T058 Run `php artisan monica:localize` and translate every string in every locale through Sonnet subagents (translations skill)
- [X] T059 [P] One portal guide for authors in docs/portal/ and a help bubble on the form (help-bubbles skill)
- [X] T060 [P] Changelog entry (changelog skill)
- [X] T061 Run Pint, PHPStan, the whole suite, and `reuse lint`; review every screen with the `accessibility-reviewer` agent and the diff with `rules-reviewer`
- [X] T062 Record the feature in docs/FEATURES.md with the feature-documentator skill (always the last task)

---

## Dependencies

- Phase 1 then Phase 2 block everything. T017 to T018 need T001 and T004.
- US1 has no dependency on the other stories. US2 needs only Phase 2 and T004. US3 needs US2 for rows to review. US4 needs US2 and US3 (T044 edits their files). US5 needs US2, US3 and T040. `[API]` needs the actions of every story it exposes.
- T033 before T034, T034 before T035, T035 before T036 and T037.
- T062 is last.

## Parallel examples

- Phase 1: T001 to T006 touch different files.
- Phase 2: T009, T010, T012 and T014 after T007 and T008.
- US3: T030, T031 and T032 together, then T033.

## Strategy

Ship in order: Phase 1, 2 and US1 prove the switch. US2 plus US3 is the first usable loop (submit, approve, publish). US4 must land before the feature is switched on anywhere, since consent has to be revocable. US5 and `[API]` follow, and nothing is released with the setting on by default.
