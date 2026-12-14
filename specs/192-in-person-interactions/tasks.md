# Tasks: In-person interactions

## Phase 1: Setup

- [X] T001 Run the targeted baseline in [quickstart.md](quickstart.md) against a disposable database and confirm the existing `routes/console.php` schedule.

## Phase 2: Foundation

- [X] T002 [P] Add `database/migrations/2026_12_14_000002_add_is_in_person_to_life_event_types_and_life_events.php` for `life_event_types.is_in_person` and `life_events.is_in_person` per [data-model.md](data-model.md); seed only supplied type keys and prove custom namesakes and history stay untouched in a new `tests/Unit/Migrations/InPersonDefaultsTest.php`.
- [X] T003 [P] Add `database/migrations/2026_12_14_000003_add_last_seen_to_contacts_table.php` for `contacts.last_seen_from`, `contacts.last_seen_to` and `contacts.last_seen_life_event_id` per [data-model.md](data-model.md).
- [X] T004 [P] Implement FR-001 for new accounts in `app/Enums/LifeEventTypeEnum.php` and `app/Jobs/CreateDefaultLifeEventTypes.php`; compare all supplied defaults with the migration in T002 during verification.
- [X] T005 Update `app/Models/{LifeEvent,LifeEventType,Contact}.php` and `database/factories/LifeEventFactory.php` for casts and the scoped source relation; keep derived fields out of user input.
- [X] T006 Implement FR-006 to FR-010 in `app/Actions/RecountsLifeEvents.php` using [data-model.md](data-model.md) for `contacts.last_seen_from`, `contacts.last_seen_to` and `contacts.last_seen_life_event_id`; batch candidates, clear stale results and include source-only changes in the equality check.
- [X] T007 Extend `app/Jobs/RecordLastInTouchOfTheDay.php` per [R4](research.md#r4-how-fresh), keeping existing Last in touch writes separate; test starts, ongoing and completed trips, all period rollovers, missed runs, failure and replay in `tests/Unit/Jobs/RecordLastInTouchOfTheDayTest.php`.

## Phase 3: US1 (P1): Tell a visit from a call

- [X] T008 [US1] Cover the [write matrix](contracts/api.md#write-matrix), unchanged Last in touch and rhythm, mode-only edits, eligibility loss and return, equal trip bounds, overlapping dates, ties and undated fallback in `tests/Unit/Actions/{CreateLifeEvent,UpdateLifeEvent}Test.php`.
- [X] T009 [US1] Apply the matrix to final participants in `app/Actions/{CreateLifeEvent,UpdateLifeEvent}.php`; persist precision and end date before counting, retain `countOn()` and run the new calculation once for creation, then recount old and new participants on edits.
- [X] T010 [US1] Implement omitted, cleared and explicit defaults in `app/Actions/{CreateLifeEventType,UpdateLifeEventType}.php`; verify no historical changes or mode-only Last in touch recount in `tests/Unit/Actions/{CreateLifeEventType,UpdateLifeEventType}Test.php`.
- [X] T011 [P] [US1] Implement Interaction settings in `app/Http/Controllers/App/Settings/Account/LifeEventTypes/LifeEventTypeController.php`, `app/ViewModels/Settings/Account/LifeEventTypes/LifeEventTypeFormViewModel.php` and `resources/views/app/settings/account/life-event-types/form.blade.php`.
- [X] T012 [P] [US1] Preserve field presence in `app/Http/Requests/SaveLifeEventRequest.php` and `app/Http/Controllers/App/Vaults/{ContactLifeEvent,VaultLifeEvent,GroupLifeEvent}Controller.php`; test submission and refusals in `tests/Feature/Controllers/App/Vaults/{ContactLifeEvent,VaultLifeEvent,GroupLifeEvent}ControllerTest.php`.
- [X] T013 [US1] Create `resources/views/components/meeting-mode.blade.php` for the accessible three choices, help, eligibility announcements and warning before clearing; disable hidden inputs and preserve explicit overrides across type changes and validation failures.
- [X] T014 [P] [US1] Wire the shared control into `resources/views/app/vaults/contacts/_life-event-panel.blade.php`, `resources/js/life-event-panel.js` and `app/ViewModels/Vaults/LifeEventFormBlock.php`; cover contact and dashboard states in `tests/Feature/Views/Vaults/LifeEventPanelTest.php`.
- [X] T015 [P] [US1] Supply Me identity and type suggestions in `app/ViewModels/Vaults/GroupOverviewViewModel.php`; bind the control to actual member selections in `resources/views/app/vaults/groups/_composer.blade.php`, excluding notes and Me alone.
- [X] T016 [P] [US1] Render the linked fact, empty, undated and Me cases per FR-010 in `app/ViewModels/Vaults/ContactViewModel.php` and verify them in `tests/Unit/ViewModels/Vaults/ContactViewModelTest.php`.

## Phase 4: US2 (P1): Keep an honest history

- [X] T017 [P] [US2] Offer FR-012 only on explicit review in `app/ViewModels/Vaults/LifeEventFormBlock.php` and `resources/views/app/vaults/contacts/_life-event-panel.blade.php`; verify unrelated edits preserve unknown in `tests/Unit/ViewModels/Vaults/LifeEventFormBlockTest.php`.
- [X] T018 [P] [US2] Prove fallback, restoration and participant transfers in `tests/Unit/Actions/{DestroyLifeEvent,RestoreLifeEvent,MergeContacts,UndoContactMerge,RestoreContact,RollBackAccountImport}Test.php`; exercise the shared recount through each action.
- [X] T019 [US2] Preserve type defaults in `app/Helpers/{StructureFile,StructureFileReader}.php` and `app/Actions/ImportLifeEventType.php`; cover missing, null and false in `tests/Unit/Actions/ImportLifeEventTypeTest.php`.
- [X] T020 [US2] Preserve answers in `app/Actions/{WriteAccountExport,ReadMonicaFile,WritesMonicaItems}.php`, distinguish conflicting destination defaults, and move precision and end day out of the post-create write into T009.
- [X] T021 [US2] Prevent default inference at every `CreateLifeEvent` call in `app/Actions/WritesMonicaFourItems.php`, including synthetic events; verify missing answers in both importers and round-trip a prepared month and trip immediately in `tests/Unit/Actions/{WriteAccountExport,WriteAccountImportItem}Test.php`.

## Phase 5: US3 (P1): Record and find meetings outside the form

- [X] T022 [P] [US3] Test the [contract](contracts/api.md) in `tests/Feature/Controllers/Api/{LifeEventType,LifeEvent,GroupLifeEvent}ControllerTest.php` for omission, clearing, invalid modes, group presence, unfiltered compatibility and totals before paging.
- [X] T023 [P] [US3] Prove FR-016 in `tests/Feature/Controllers/Api/ContactControllerTest.php` and `tests/Feature/Controllers/App/SharedContactControllerTest.php`: exclude foreign dates, links and UUIDs and expose neither mode nor result publicly; check foreign vault and account totals in T022.
- [X] T024 [US3] Return the contract in `app/Http/Resources/{LifeEventType,LifeEvent,Contact}Resource.php`; load scoped sources in `app/Http/Controllers/Api/ContactController.php` for lists and details without per-contact queries.
- [X] T025 [US3] Validate writes in `app/Http/Controllers/Api/{LifeEventType,LifeEvent,GroupLifeEvent}Controller.php`; apply the same mode filter to vault and group histories before counting and pagination.
- [X] T026 [US3] Mirror the controllers in `app/Mcp/Tools/{CreateLifeEvent,UpdateLifeEvent,ListLifeEvents,CreateLifeEventType,UpdateLifeEventType,CreateGroupLifeEvent,ListGroupLifeEvents}.php`; verify null and false survive and `app/Mcp/Tools/{GetContact,ListContacts}.php` return scoped results.
- [X] T027 [US3] Update `resources/docs/api/{06-contacts,18-life-event-categories,19-life-event-types,22-life-events,29-group-activities}.php` and `resources/docs/api-changelog/`; verify existing action notifications and record the separate CLI handoff in [contracts/api.md](contracts/api.md).

## Phase 6: US4 (P2): Smart Lists, deferred until its branch lands

- [ ] T028 [US4] After integration, add Last seen to `app/Enums/FilterCriterionEnum.php`, `app/Helpers/ContactPropertyCriterion.php` and `app/ViewModels/Vaults/SmartListBuilderViewModel.php` using [R5](research.md#r5-comparing-a-range); test Story 4, undated versus absent, overlap and boundary equality across counts and results.

## Phase 7: Release checks for US1 through US3

- [X] T029 Update `docs/portal/en/`, `changelog/` and `docs/FEATURES.md`; localize all new copy under `lang/` through the translations workflow.
- [X] T030 Run [quickstart.md](quickstart.md) across contact, dashboard, group and API paths, record SC-001 to SC-004 results separately from deferred US4, and run the full suite, localization, Pint, PHPStan and REUSE gates.

## Dependencies and execution order

- T001 → T002, T003 and T004 in parallel → T005 → T006 → T007. US1: T008 to T010 → T011 and T012 → T013 → T014 to T016 in parallel.
- After US1, US2 and US3 can run together. T017 and T018 are independent of T019 → T020 → T021. T022 and T023 precede T024 to T027.
- The first server release requires US1, US2 and US3 plus T029 and T030. Skip T028 until Smart Lists lands; run its four-contact check then. CLI delivery belongs to `monicahq/cli`.
