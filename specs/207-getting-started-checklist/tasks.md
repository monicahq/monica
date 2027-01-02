# Tasks: Getting started checklist

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution principle III, in the layer that owns the rule (`.claude/rules/testing.md`).

**Design**: only phase 7 waits for the requester's design.

## Phase 1: Foundational (progress is recorded)

**Blocks**: every story. No setup phase: nothing to install.

- [X] T001 Write `app/Enums/GettingStartedStepEnum.php` with the values, order and sections of `data-model.md`, and a translated label for each step and section
- [X] T002 Write `database/migrations/2027_01_01_000001_create_getting_started_completions_table.php` per `data-model.md`: `getting_started_completions.user_id`, `getting_started_completions.step`, `getting_started_completions.completed_at` and the unique index
- [X] T003 Write `database/migrations/2027_01_01_000002_add_getting_started_guide_to_users_table.php` per `data-model.md`: `users.shows_getting_started_guide` and `users.is_getting_started_guide_minimized`, leaving the default of `users.shows_vault_list` alone
- [X] T004 Write `app/Models/GettingStartedCompletion.php` and its factory in `database/factories`, and add the `gettingStartedCompletions` relation, fillable, casts and `$attributes` default to `app/Models/User.php`
- [X] T005 Write `app/Actions/CompleteGettingStartedStep.php` per research R1 and R2, with `tests/Unit/Actions/CompleteGettingStartedStepTest.php`: recorded once, first moment kept, nothing after a rollback
- [X] T006 [P] Complete `first_contact` in `app/Actions/CreateContact.php` and `app/Actions/PromotePartialContact.php`; prove in their tests that Me and a partial contact do not count, and a promoted one does
- [X] T007 [P] Complete `first_relationship` in `app/Actions/CreateRelationship.php`; prove in its test that a new full contact completes `first_contact` too, and a partial one does not
- [X] T008 [P] Complete `first_life_event` in `app/Actions/CreateLifeEvent.php`, with its test
- [X] T009 [P] Complete `first_keep_in_touch` in `app/Actions/CreateContactRhythm.php`, with its test
- [X] T010 [P] Complete `first_manual_reminder` in `app/Actions/CreateManualReminder.php`, with its test for a contact and for a group
- [X] T011 [P] Complete `first_knowledge_note` in `app/Actions/CreateKnowledgeNote.php` and `app/Actions/UpdateKnowledgeNote.php`; prove in their tests that an empty or blank body does not count, nor a change of title on an empty note
- [X] T012 [P] Complete `custom_life_event_type` in `app/Actions/CreateLifeEventType.php` and `app/Actions/ImportLifeEventType.php`, with their tests
- [X] T013 [P] Complete `custom_contact_template` in `app/Actions/PublishStructureVersion.php` per research R3; prove in its test a created template, a supplied one with an added field, a moved section and an added page, and that an unchanged version, an animal template and a life event type do not count
- [X] T014 Prove in `tests/Unit/Actions/CreateAccountTest.php` that a new account, once seeded, has completed no step

**Checkpoint**: progress is right on every surface, and nothing is drawn.

## Phase 2: User Story 1, learn Monica by using it (P1) MVP

**Goal**: a new person lands in their vault and follows the eight steps from the panel.

**Independent test**: quickstart scenarios 1 to 6.

- [X] T015 [US1] Set `users.shows_vault_list` and `users.shows_getting_started_guide` to the new person values of `data-model.md` in `app/Actions/CreateUser.php`, with `tests/Unit/Actions/CreateUserTest.php`; fix the existing tests that register an account and expect the list of vaults
- [X] T016 [US1] Prove in `tests/Feature/Controllers/App/WelcomeControllerTest.php` that Let me in leads a new account to the dashboard of its default vault
- [X] T017 [US1] Write `app/ViewModels/GettingStarted/GettingStartedGuideViewModel.php` (sections, steps, count, completed state, links carrying the vault of the current route), with its test in `tests/Unit/ViewModels/GettingStarted`
- [X] T018 [US1] Add the route `gettingStarted.steps.show` at `getting-started/{step}/{vault?}` in `routes/web.php` and write `app/Http/Controllers/App/GettingStarted/GettingStartedStepController.php` per research R5
- [X] T019 [US1] Write `app/ViewModels/GettingStarted/GettingStartedContactViewModel.php` and `resources/views/app/getting-started/contact.blade.php`, a searchable list of links per research R5, with a link to add a contact; test the accepted contacts
- [X] T020 [P] [US1] Write `resources/views/app/getting-started/preparing.blade.php`, saying the types are being prepared, with a link to try again
- [X] T021 [US1] Carry `getting_started_step` through `resources/views/app/vaults/contacts/form.blade.php` and return to the step in `app/Http/Controllers/App/Vaults/ContactController.php` per research R6, with its test, unknown step refused
- [X] T022 [US1] Test T018 in `tests/Feature/Controllers/App/GettingStarted/GettingStartedStepControllerTest.php`: the destination of each step, default vault without one in the URL, no vault left, vault of another account, types being prepared, step 4 without an accepted contact
- [X] T023 [US1] Write `resources/views/components/getting-started/index.blade.php` and `expanded.blade.php` with existing components: the `x-sync` container, title, count through `trans_choice()`, progress bar, sections, links, completed steps and completed message (research R7, R8)
- [X] T024 [US1] Draw it in `resources/views/layouts/shell.blade.php` and `resources/views/layouts/account.blade.php`, raised above a footer and with room at the end of the page; prove in `tests/Feature/Views/Layouts/ShellTest.php` and `AccountLayoutTest.php` that it is present when shown and an empty container when hidden
- [X] T025 [US1] Test the accessibility contract in `tests/Feature/Views/Components/GettingStartedTest.php`: names, progress values, links of open steps, state of completed ones in words

**Checkpoint**: the guide works from registration to "You're all set!".

## Phase 3: User Story 2, put the guide out of the way (P1)

**Goal**: minimize, close, and show again from Preferences. **Depends on**: T023, T024.

**Independent test**: quickstart scenarios 7 and 8.

- [X] T026 [P] [US2] Add `GettingStartedGuideVisibilityUpdate` with its label to `app/Enums/UserActionEnum.php`
- [X] T027 [US2] Write `app/Actions/UpdateGettingStartedGuideVisibility.php`, logging the change, with its test
- [X] T028 [P] [US2] Write `app/Actions/UpdateGettingStartedGuideMinimization.php`, with its test
- [X] T029 [US2] Write `app/Http/Controllers/App/GettingStarted/GettingStartedGuideController.php` with its routes: `update` minimizes or expands, `destroy` closes with a message naming Preferences; both return to the current screen; test both
- [X] T030 [US2] Write `resources/views/components/getting-started/minimized.blade.php`, add Minimize, Expand and Close, and show one form per width until a choice exists; move focus and announce the count per research R8
- [X] T031 [US2] Add `showsGettingStartedGuide()` to `app/ViewModels/Settings/Account/Preferences/PreferencesViewModel.php`, `_getting-started.blade.php` with its help bubble to `resources/views/app/settings/account/preferences`, and `GettingStartedController.php` with its route to `app/Http/Controllers/App/Settings/Account/Preferences`, modelled on the list of vaults; the panel follows the switch without a reload; test the controller

**Checkpoint**: the two P1 stories can ship, once phase 7 is done.

## Phase 4: User Story 3, ask for the guide on an existing account (P2)

**Goal**: past work is recognised when the guide is turned on. **Depends on**: T027.

**Independent test**: quickstart scenarios 9 and 10.

- [X] T032 [US3] Write `app/Actions/CompleteProvenGettingStartedSteps.php` per research R4, with `tests/Unit/Actions/CompleteProvenGettingStartedStepsTest.php`: each proof by record, the four proofs by log, and seeded data, Me, a partial contact, an empty note and a computed reminder proving nothing
- [X] T033 [US3] Call it from `app/Actions/UpdateGettingStartedGuideVisibility.php` when the guide is turned on, and prove in its test that earlier completions keep their moment

## Phase 5: User Story 4, follow the guide from another application (P3)

**Goal**: read and change the guide through the API. **Depends on**: T027, T028.

**Independent test**: read `GET me`, hide the guide, and see the panel gone.

- [X] T034 [US4] Add the three fields of [contracts/api.md](contracts/api.md) to `app/Http/Resources/UserResource.php`, and update `tests/Feature/Controllers/Api/MeControllerTest.php`
- [X] T035 [US4] Write `app/Http/Controllers/Api/MeGettingStartedController.php` and its route in `routes/api.php`, with `tests/Feature/Controllers/Api/MeGettingStartedControllerTest.php`: each field alone, a value that is not a boolean
- [X] T036 [P] [US4] Document the endpoint, the new fields and the new default of `shows_vault_list` in `resources/docs/api` and `resources/docs/api-changelog`, with the `api-docs-writer` skill

## Phase 6: Documentation

- [X] T037 [P] Describe the guide and the new default of the list of vaults in `docs/portal/en/10-your-account-and-security/15-preferences.md` and `docs/portal/en/2-start-here/2-create-your-account.md`, and the new default in `2-create-a-vault.md` and `4-delete-a-vault.md` of `docs/portal/en/6-vaults`, with the `writer` skill, then in every other language of `docs/portal`

## Phase 7: Design (waits for the requester)

- [ ] T038 Compare the design with [spec.md](spec.md), and correct the specification first wherever they differ in behaviour
- [ ] T039 Apply it to `resources/views/components/getting-started/*.blade.php`, `resources/views/app/getting-started/*.blade.php` and the labels in `app/Enums/GettingStartedStepEnum.php`
- [ ] T040 Go through every scenario and the Look section of [quickstart.md](quickstart.md) in a browser, and retake the Preferences picture of the user guide

## Phase 8: Polish

- [ ] T041 Translate the strings of `lang/*.json` whose wording T039 changed, and correct the user guide where it quotes them (the first wording was translated with T037, which quotes it)
- [ ] T042 [P] Write the What's new entry in `changelog/` with the `changelog` skill
- [ ] T043 Run the checks of the `definition-of-done` skill, stating research R9 for the MCP item

## Dependencies

- T001 to T005 in order, then T006 to T013 together, then T014.
- Phase 2 needs phase 1. Phase 3 needs T023 and T024. Phases 4 and 5 need phase 3 and not each other.
- T036 follows T035, T037 follows T031.
- T039 needs phases 2 and 3. T041 to T043 come last.

## Parallel examples

- **Foundational**: T006 to T013, one action and its test each.
- **US1**: T020 beside T019.
- **US2**: T026 and T028.
- **US4**: T036 beside phase 4.

## Implementation strategy

Phases 1 to 6 can be built before the design arrives, with the panel drawn from existing components. The first version to ship is phases 1 to 3 with phases 7 and 8. Phases 4 and 5 are small and belong in the same pull request: without phase 4, an existing account that turns the guide on sees work it has done as not done, and principle X requires phase 5.
