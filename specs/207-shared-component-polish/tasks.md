# Tasks: First polish pass on the shared components

**Input**: `specs/207-shared-component-polish/` (spec.md, plan.md, research.md, quickstart.md)

**Tests**: required by constitution principle III for the contracts in the markup. Scripts and styles are checked in a browser.

R1 to R8 are the decisions of [research.md](research.md). "Check" means the line of that name in [quickstart.md](quickstart.md).

## Phase 1: Setup

- [X] T001 Before any change, capture the six screens at rest and record five interactions on `main` outside the repository, for SC-005 and SC-006: save a contact, press a button, open the actions menu, filter the contact list, change the theme

No foundational phase: each story changes its own rules.

## Phase 2: User Story 2, Monica says that it is saving, then that it saved (P1) MVP

**Goal**: a form is sent once, shows that it is being sent, and its confirmation can be read.

**Independent test**: with every POST delayed by 1.5 s, press "Create the contact" five times and count the contacts.

- [X] T002 [US2] Repeat the "SC-003, guard" check on the unchanged code and see it create five contacts
- [X] T003 [US2] Add the submission guard of R1 to `resources/js/form-submission.js`, for every form whose method is not GET, cleared on `pageshow`
- [X] T004 [US2] Set `aria-busy` on the pressed button after 150 ms in `resources/js/form-submission.js`, for the browser's own submissions and for `ajax:send` and `ajax:sent` (R2)
- [X] T005 [US2] Draw the working state in `resources/views/components/button/index.blade.php` and `resources/css/app.css`: hidden label, centred spinner, full opacity, same width
- [X] T006 [US2] Add a live region that says "Working…" to the form being sent, in `resources/js/form-submission.js`, with its text in `resources/views/partials/meta.blade.php`
- [X] T007 [US2] Remove the guard that T003 replaces in `resources/views/app/vaults/contacts/_deletion.blade.php`, and keep `submitting` in the smart list form, which serves its unsaved changes
- [X] T008 [P] [US2] Prove in a new `tests/Feature/Views/Components/ToasterTest.php` that a confirmation binds its pause to the pointer and the focus, and that its dismiss button is named; see it fail
- [X] T009 [US2] Pause and resume the countdown and its bar in `resources/views/components/toaster.blade.php` (R6), and give the dismiss button `focus-ring`
- [X] T010 [US2] Translate "Working…" in every locale with the `translations` skill
- [X] T011 [US2] Run the checks from "SC-003, guard" to "Width", then "Confirmation", and also sign in, confirm a password, import a file and export an account

## Phase 3: User Story 1, controls answer the hand (P1)

**Goal**: every shared control shows each of its states, in both themes, and motion stops when asked.

**Independent test**: go through the components of the plan's table with a mouse, a keyboard and a touch screen.

- [X] T012 [US1] Add the `pressed-overlay` utility (R3) and the reduced motion rule (R4) to `resources/css/app.css`, and remove the list of `.animate-*` classes the rule replaces
- [X] T013 [P] [US1] Apply `pressed-overlay` in `resources/views/components/button/index.blade.php`, `button/split-item.blade.php`, `chip.blade.php`, `row.blade.php` (with a link only), `actions-menu/item.blade.php` and `dropdown.blade.php`
- [X] T014 [P] [US1] Apply it with ink text while pressed in `resources/views/components/icon-button.blade.php`, `tabs/item.blade.php`, `menu-button.blade.php` and `theme-toggle.blade.php`, keeping the light text of the `inverted` tone
- [X] T015 [P] [US1] Add the hover border and the pressed state to the drawn box of `resources/views/components/checkbox.blade.php` and `switch.blade.php`
- [X] T016 [P] [US1] Add `focus-ring` and the pressed underline to `resources/views/components/link.blade.php`
- [X] T017 [US1] Run the "SC-001, SC-002" and "SC-004" checks, with unavailable controls, and measure the contrast of pressed text on the rendered page

## Phase 4: User Story 3, things arrive and leave without a jolt (P2)

**Goal**: every shared menu fades the same way, lists dim while they refresh, and the theme changes at once.

**Independent test**: open and close each menu of the plan's table, filter the contact list on a slowed server, change the theme.

- [X] T018 [P] [US3] Give the fade of `x-dropdown` (R5) to `resources/views/components/actions-menu/index.blade.php`, `multi-select.blade.php`, `language-picker.blade.php`, `currency-picker.blade.php`, `searchable-list.blade.php` and `notification-bar.blade.php`
- [X] T019 [P] [US3] Delay `dim-when-busy` by 150 ms in `resources/css/app.css` and add it to `#contacts` in `resources/views/app/vaults/contacts/index.blade.php` (R7)
- [X] T020 [P] [US3] Suspend transitions while the theme changes, in the theme store of `resources/js/app.js` (R8)
- [X] T021 [US3] Run the "Menus" and "Theme" checks, and open each dialog reached from the actions menu to confirm where the focus goes

## Phase 5: User Story 4, shared pieces line up (P3)

**Goal**: the three alignment corrections of the plan, and no handwritten menu item on a contact record.

**Independent test**: compare the six screens with the captures of T001.

- [X] T022 [P] [US4] Raise `resources/views/components/icon-button.blade.php` from 30 to 32 px and look at its 39 uses for a place that no longer fits
- [X] T023 [P] [US4] Give a label the same height with and without "optional" or "required" in `resources/views/components/label.blade.php`
- [X] T024 [P] [US4] Let the timeline column shrink at 390 px in `resources/views/app/vaults/contacts/show.blade.php`
- [X] T025 [US4] Prove in `tests/Feature/Views/Components/ActionsMenuItemTest.php` that an item without `href` is a button and that an unavailable one says so; see it fail
- [X] T026 [US4] Render that button in `resources/views/components/actions-menu/item.blade.php`, after checking the existing uses without `href`
- [X] T027 [US4] Replace the handwritten items of `resources/views/app/vaults/contacts/show.blade.php` and `_deceased.blade.php`, and of `resources/views/components/contact-bulk-actions.blade.php` and `account-menu.blade.php`, with the component, keeping `aria-haspopup` and the refusal
- [X] T028 [US4] Run the "SC-005" check

## Phase 6: Polish

- [X] T029 Open the six screens in Arabic and check every sideways movement and the centred spinner
- [ ] T030 Record the five interactions of T001 again and give both sets to a maintainer (SC-006)
- [X] T031 [P] Write the What's new entry in `changelog/` with the `changelog` skill
- [X] T032 Run the checks of the `definition-of-done` skill

## Dependencies

- T001 comes before every change. No story needs another one to work.
- User Story 2: T002 to T007 in order, T008 before T009, T010 after T006, T011 last.
- User Story 1: T012, then T013 to T016 together, then T017.
- User Story 3: T018 to T020 together, then T021.
- User Story 4: T022 to T024 together; T025, T026, T027 in order; T028 last.
- Shared files across stories: `app.css` (T005, T012, T019), `form-submission.js` (T003, T004, T006), `button/index` (T005, T013), `icon-button` (T014, T022), `actions-menu/item` (T013, T026), `contacts/show` (T024, T027). Do not run two of these at once.
- T014 and T018 wait for a rebase when pull request 8594 or 8596 is merged first.

## Implementation strategy

Everything ships in one pull request, built in the order of the phases with one commit or more per story, so a reviewer can
read them apart. Phase 2 comes first because it stops duplicated records. Each phase ends with its checks before the next one.
