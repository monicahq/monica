---

description: "Task list for making “I was there” decide whether the user took part"
---

# Tasks: Make “I was there” decide whether the user took part

**Input**: Design documents from `specs/181-life-event-presence/`

**Prerequisites**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/life-event-presence.md](contracts/life-event-presence.md)

**Tests**: required by principle III; each rule is tested once, in the layer the plan’s Tests table names.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: can run in parallel (different files, no dependency on an unfinished task)
- **[Story]**: US1 to US4, from spec.md

---

## Phase 1: Setup

- [X] T001 Read `.claude/rules/policies.md`, `.claude/rules/testing.md`, `.claude/skills/migrations/SKILL.md` and `.claude/skills/actions/SKILL.md`; confirm `tests/TestCase.php` gives every vault its `is_me` contact the way `CreateVault` does, and note how the existing tests reach it

---

## Phase 2: Foundational

- [X] T002 Create `database/migrations/2026_12_07_000000_change_user_was_there_default_on_life_events_table.php`: `user_was_there` default `false` with `->change()`, comment kept (research R7, data-model.md `life_events.user_was_there`)

**Checkpoint**: the stored default is “was not there”.

---

## Phase 3: User Story 1 - The switch puts the user among the participants, or takes them out (P1) 🎯 MVP

**Goal**: after every save, the `is_me` contact is a participant exactly when `user_was_there` is true (data-model.md invariant), whatever the way in.

**Independent Test**: spec.md User Story 1, scenarios 1 to 5.

### Tests

- [X] T003 [P] [US1] In `tests/Unit/Actions/CreateLifeEventTest.php`: on adds `is_me` last and counts it; off drops `is_me` sent among participants without error; null is true when `is_me` is the contact or a participant and false otherwise; `participant_count`, `life_event_count` and `last_life_event_at` of `is_me` follow
- [X] T004 [P] [US1] In `tests/Unit/Actions/UpdateLifeEventTest.php`: switching on adds `is_me` last; switching off removes it and recounts its counters and Last in touch
- [X] T005 [P] [US1] Create `tests/Unit/Jobs/RecountLifeEventsOfContactsTest.php`: counters written again from the records for the ids given
- [X] T006 [P] [US1] Create `tests/Unit/Migrations/BackfillLifeEventPresenceTest.php` following `BackfillContactSortNamesTest`: an event before 2026-11-29 23:39:56 is untouched; `contact`/`dashboard`/`api`/`mcp` events move their participants to the switch; `group`/`import` events move the switch to the participants; position 0 `is_me` with the switch off is set on; trashed events included; `participant_count` rewritten; `RecountLifeEventsOfContacts` pushed on `low`
- [X] T007 [P] [US1] In `tests/Unit/Actions/WriteAccountExportTest.php` and `tests/Unit/Actions/WriteAccountImportItemTest.php`: `user_was_there` is written and read back; a life event without it derives from its participants

### Implementation

- [X] T008 [US1] In `app/Actions/CreateLifeEvent.php`: `?bool $userWasThere = null`; load the vault’s `is_me` contact (research R5); resolve null from the people, contact included (R2); append `is_me` last when on, drop it when off; store the resolved value (data-model.md `life_events.user_was_there`, `life_event_participants`)
- [X] T009 [US1] In `app/Actions/UpdateLifeEvent.php`: append or drop `is_me` in the list given to `syncParticipants()`, at the last position, before the recount
- [X] T010 [P] [US1] Create `app/Jobs/RecountLifeEventsOfContacts.php` (`php artisan make:job`), taking a list of contact ids and using `App\Actions\RecountsLifeEvents`; class docblock per code-style.md
- [X] T011 [US1] Create `database/migrations/2026_12_07_000001_backfill_life_event_presence.php` with the query builder, per data-model.md Backfill table and research R8; dispatch `RecountLifeEventsOfContacts` on `low`, delayed five minutes
- [X] T012 [P] [US1] In `app/Http/Controllers/Api/LifeEventController.php` create: pass `$validated['user_was_there'] ?? null`; update keeps the stored value when omitted (contract)
- [X] T013 [P] [US1] In `app/Http/Controllers/App/Vaults/GroupLifeEventController.php` and `app/Http/Controllers/Api/GroupLifeEventController.php`: pass no presence (R2)
- [X] T014 [P] [US1] In `app/Actions/WriteAccountExport.php` write `user_was_there`; in `app/Actions/WritesMonicaItems.php` pass `payload('user_was_there')`, null when absent; leave `app/Actions/WritesMonicaFourItems.php` passing nothing (R6)
- [X] T015 [US1] Run T003 to T007 and fix until green

**Checkpoint**: the stored data obeys the invariant; the timelines already read correctly.

---

## Phase 4: User Story 2 - Every timeline names the user once, and only when they were there (P1)

**Goal**: the seven rows of the table in spec.md User Story 2, with no display change (research R9).

**Independent Test**: each row, read on the dashboard and on each contact page.

- [X] T016 [P] [US2] In `tests/Unit/ViewModels/Vaults/DashboardTimelineBlockTest.php`: rows 1 to 6, events built through `CreateLifeEvent`, asserting `with` and `userWasThere`
- [X] T017 [P] [US2] In `tests/Unit/ViewModels/Vaults/ContactTimelineBlockTest.php`: rows 1 to 6 on Jim’s, Pam’s and the user’s own page, including the event listed on the user’s page exactly when on
- [X] T018 [US2] Run T016 and T017; a failure means R9 was wrong: fix `app/ViewModels/Vaults/DashboardTimelineBlock.php` or `app/ViewModels/Vaults/ContactTimelineBlock.php` and record it in research.md

**Checkpoint**: SC-002 holds.

---

## Phase 5: User Story 3 - The user cannot say they missed their own life event (P2)

**Goal**: row 7 is refused everywhere, and the switch is locked on the user’s own page.

**Independent Test**: spec.md User Story 3, scenarios 1 to 3.

### Tests

- [X] T019 [P] [US3] In `tests/Unit/Policies/ContactPolicyTest.php`: `recordAbsence` permitted on a contact, refused on `is_me` with its sentence, refused when nobody is signed in (`nobody_is_signed_in` in the name)
- [X] T020 [P] [US3] In `tests/Unit/Actions/CreateLifeEventTest.php` and `tests/Unit/Actions/UpdateLifeEventTest.php`: off on an event about `is_me` throws `AuthorizationException`, nothing saved
- [X] T021 [P] [US3] In `tests/Unit/ViewModels/Vaults/LifeEventFormBlockTest.php`: on `is_me` the switch is on, locked, with the reason; elsewhere free
- [X] T022 [P] [US3] In `tests/Feature/Controllers/App/Vaults/ContactLifeEventControllerTest.php` one refusal reaching the form as an error on `user_was_there`; in `tests/Feature/Controllers/Api/LifeEventControllerTest.php` one 422 on `user_was_there`

### Implementation

- [X] T023 [US3] Add `recordAbsence` to `app/Policies/ContactPolicy.php` with “This is the contact that represents you, so you were there.” (R3)
- [X] T024 [US3] In `app/Actions/CreateLifeEvent.php` and `app/Actions/UpdateLifeEvent.php`: when presence resolves to off, `$this->user->authorize('recordAbsence', $subject)`; the subject is the contact on create and the position 0 participant on update
- [X] T025 [P] [US3] In `app/Http/Controllers/App/Vaults/ContactLifeEventController.php` and `app/Http/Controllers/App/Vaults/VaultLifeEventController.php` catch `AuthorizationException` into `withErrors(['user_was_there' => ...])`; in `app/Http/Controllers/Api/LifeEventController.php` answer 422 on `user_was_there`
- [X] T026 [US3] In `app/ViewModels/Vaults/LifeEventFormBlock.php` expose whether the switch is locked and its reason through `$user->inspect('recordAbsence', $subject)`; `userWasThere()` returns true when locked
- [X] T027 [US3] In `resources/views/app/vaults/contacts/_life-event-panel.blade.php` and `resources/js/life-event-panel.js`: the locked switch is on, `aria-disabled="true"`, not activable, `aria-describedby` pointing at the reason, and still submits `user_was_there`
- [X] T028 [US3] Run T019 to T022 and `tests/Unit/Policies/PolicyCoverageTest.php`

**Checkpoint**: row 7 cannot be stored.

---

## Phase 6: User Story 4 - The user is never offered as somebody else who was there (P2)

**Goal**: both candidate lists leave out `is_me`; the dashboard records an event on the user when nobody is chosen and the switch is on.

**Independent Test**: spec.md User Story 4, scenarios 1 to 4.

- [X] T029 [P] [US4] In the feature tests of `ContactLifeEventCandidateController` and `VaultLifeEventCandidateController` (under `tests/Feature/Controllers/App/Vaults/`): the user’s own contact is not offered
- [X] T030 [P] [US4] In `tests/Feature/Controllers/App/Vaults/VaultLifeEventControllerTest.php`: no `contact_id` with the switch on saves on `is_me`; with it off is refused on `contact_id`
- [X] T031 [P] [US4] Add `->where('is_me', false)` to `app/Http/Controllers/App/Vaults/ContactLifeEventCandidateController.php` and `app/Http/Controllers/App/Vaults/VaultLifeEventCandidateController.php`
- [X] T032 [US4] In `app/Http/Controllers/App/Vaults/VaultLifeEventController.php`: `contact_id` required unless `user_was_there` is on; without it, use the vault’s `is_me` contact (R4)
- [X] T033 [US4] In `resources/js/life-event-panel.js` and `resources/views/app/vaults/contacts/_life-event-panel.blade.php`: the submit button is enabled by a subject or by the switch
- [X] T034 [US4] Run T029 and T030

**Checkpoint**: SC-003 holds.

---

## Phase 7: Polish

- [X] T035 [P] Update `resources/docs/api/22-life-events.php` (default, the user added or dropped, the refusal) and `resources/docs/api/29-group-activities.php` (presence from the people ticked); add the change to `resources/docs/api-changelog/2026-12-07.php` (api-docs-writer skill)
- [X] T036 [P] Update the `user_was_there` descriptions in `app/Mcp/Tools/CreateLifeEvent.php` and `app/Mcp/Tools/UpdateLifeEvent.php`
- [X] T037 [P] Update `docs/portal/en/4-relationships-and-life-events/4-record-a-life-event.md`: your own page lists the event when the switch is on, the switch is locked on your own page, and the dashboard records an event about you alone with nobody chosen (writer skill)
- [X] T038 Run `php artisan monica:localize` and have Sonnet subagents translate the new sentence in every `lang/*.json` (translations skill), then `php artisan monica:localize --check`
- [X] T039 [P] Write the What’s new entry under `changelog/` (changelog skill)
- [X] T040 Run `vendor/bin/pint --dirty --format agent`, then `composer test:parallel`
- [X] T041 Run the `definition-of-done` skill and walk `quickstart.md` by hand

---

## Dependencies & Execution Order

- Phase 1 → Phase 2 → US1.
- US2 depends on US1 (it only verifies its result).
- US3 depends on US1 (T024 edits the actions T008 and T009 change).
- US4 depends on US1 (the dashboard relies on the `is_me` contact being appended).
- US3 and US4 are independent of each other, apart from `life-event-panel.js` and the panel template (T027, T033): do those two in sequence.
- Polish after the stories it documents.

## Parallel Examples

- US1: T003, T004, T005, T006, T007 together; then T010, T012, T013, T014 beside T008 → T009 → T011.
- US2: T016 and T017 together.
- US3: T019 to T022 together; T025 beside T023.
- US4: T029, T030, T031 together.

## Implementation Strategy

1. MVP: Phases 1 to 3, which fix the stored data and so every timeline and counter.
2. US2 confirms the display without changing it.
3. US3 and US4 close the two remaining ways to contradict the switch.
4. Polish, then the definition of done.
