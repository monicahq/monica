# Tasks: Clear labels in the currency picker

## Phase 1: Setup (existing local environment; see [quickstart.md](quickstart.md))

## Phase 2: Foundation (no new infrastructure or schema)

## Phase 3: US1 (P1, MVP): Recognize a currency by name

- [X] T001 [P] [US1] Update `tests/Unit/Helpers/CurrencyCodesTest.php` to prove the option shape for a supplied currency, a currency added later and a code without a separate name, in account order.
- [X] T002 [P] [US1] Update `tests/Feature/Views/Components/CurrencyPickerTest.php` to prove visible option text, the accessible selection state, the code-only fallback and the unchanged submitted value.
- [X] T003 [US1] Change `pickerOptions()` in `app/Helpers/CurrencyCodes.php` to deliver the [picker contract](contracts/picker.md) using the localized name lookup, without changing the API label or availability rules.
- [X] T004 [US1] Update `resources/views/components/currency-picker.blade.php` to render the [picker contract](contracts/picker.md) in both states, preserving keyboard selection, visible focus and the existing form bindings.
- [X] T005 [US1] Update the option annotations in `app/ViewModels/Vaults/PossessionFormViewModel.php`, `app/ViewModels/Vaults/PossessionInsuranceViewModel.php`, `app/ViewModels/Vaults/PossessionLoansViewModel.php`, `app/ViewModels/Vaults/PossessionMaintenanceViewModel.php`, `app/ViewModels/Vaults/PossessionTransactionsViewModel.php` and `app/ViewModels/Vaults/PossessionValuationViewModel.php`; remove `flag()` from `app/Enums/CurrencyEnum.php` after confirming no callers remain.
- [X] T006 [US1] Run the independent test in [spec.md](spec.md#user-scenarios--testing-mandatory), then the six-form browser checks and accessibility checks in [quickstart.md](quickstart.md#browser-checks-after-implementation); inspect captures of the open and closed states and a short pointer recording.

## Phase 4: Polish and verification

- [X] T007 Record the user-visible picker change in `changelog/` using the changelog skill.
- [X] T008 Run the targeted and shared-component checks in [quickstart.md](quickstart.md#automated-checks-after-implementation), including the existing currency API test and the full suite.
- [X] T009 Record the change in `docs/FEATURES.md` using the feature-documentator skill.

## Dependencies and execution order

- T001 and T002 can run in parallel because they edit different test files. Run them against the current code before T003 and T004 to confirm that the new expectations catch the old behavior.
- T003 → T004 → T005 → T006. US1 is the entire MVP; the browser check is its acceptance gate.
- After US1, complete T007 → T008 → T009. There are no later user stories or independent delivery slices.
