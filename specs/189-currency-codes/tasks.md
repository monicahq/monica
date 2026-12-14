# Tasks: The account's currencies

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md), [quickstart.md](quickstart.md)
**Tests**: required by constitution principle III, written with each piece, per `.claude/rules/testing.md`. Data from The Office. Mirror `CountryCodes`, `countryCode()` and the Countries list for every currency counterpart.
**Prerequisite**: the Alpine image ships `icu-data-full` (research R2) in its own pull request first.

## Phase 1: Setup

- [X] T001 Require `moneyphp/money` ^4.10 directly in `composer.json` with `composer require`, so only `composer.json` and the lock's hash change (research R1)
- [X] T002 [P] Update `spec/models/010-value-list-item-done.md` for `value_list_items.currency_code` (data-model.md), and `spec/models/062`, `066`, `067`, `068`, `074`, `077` for a currency that is a lower case code of the account's list rather than a `CurrencyEnum` value

## Phase 2: Foundational

- [X] T003 Create `app/Helpers/CurrencyCodes.php` with `known()` from `ISOCurrencies` (upper case), `all($locale)` named through `ResourceBundle` `ICUDATA-curr`, first letter capitalised, sorted by `LocaleCollation`, and `nameOf()` falling back to the code (research R1); `tests/Unit/Helpers/CurrencyCodesTest.php`: 179 codes, no FRF, IDR in English and French
- [X] T004 Create `database/migrations/2026_12_14_000000_add_currency_code_to_value_list_items_table.php` with `make:migration`, then renamed: `value_list_items.currency_code` per data-model.md, `after('country_code')`, commented
- [X] T005 In `app/Models/ValueListItem.php` add `currency_code` to the fillable attributes and the docblock, `currencyCode()` per data-model.md (`value_list_items.currency_code`, else `key`), `readsAsItsCurrency()`, and the label `:currency (:code)` for a picked currency (research R10); extend `tests/Unit/Models/ValueListItemTest.php`

## Phase 3: User Story 1, add a currency to the account (P1) MVP

Independent test: add Indonesian rupiah in the settings and find “Indonesian rupiah (IDR)”, and “Roupie indonésienne (IDR)” in French.

- [X] T006 [US1] `app/Actions/CreateValueListItem.php`: `currencyCode` per research R9 and data-model.md (`value_list_items.currency_code`; Currencies list only, required there, known, “This currency is already on the list.” on `currency_code`); extend its test
- [X] T007 [US1] `app/Actions/UpdateValueListItem.php`: the same, except a Currencies value without a code may stay without one; extend its test
- [X] T008 [US1] Rename `resources/views/components/country-picker.blade.php` and `resources/js/country-picker.js` to `code-picker` taking `options` and `labels` (research R7); pass `CountryCodes` and the country wordings at the three call sites; run every test touching an address or the Countries list and check the country screens by eye
- [X] T009 [US1] `app/ViewModels/Settings/Account/ValueLists/ValueListsViewModel.php`: `holdsCurrencies` and the currency options from `CurrencyCodes::all()`; extend its test
- [X] T010 [US1] `resources/views/app/settings/account/value-lists/_list.blade.php` (adding) and `_value.blade.php` (editing, so a typed value gains a currency): on the Currencies list, `x-code-picker` without a typed name, “Choose a currency”, and an `x-help` saying why a currency comes from the list, per the help-bubbles skill
- [X] T011 [US1] `app/Http/Controllers/App/Settings/Account/ValueLists/ValueListItemController.php`: `currency_code` upper cased, `size:3`, passed to both actions; one refusal reaches the form in its feature test

## Phase 4: User Story 2, record an amount in any of the account's currencies (P1)

Independent test: with Indonesian rupiah on the list, record a valuation in IDR and read it on the possession, its timeline and its valuations.

- [X] T012 [US2] `CurrencyCodes::offeredTo(int $accountId, ?string $kept)` (lower case codes of active values in list order, plus `kept`) and `takeOffered()` throwing a `ValidationException` on the named field (research R6); tests for order, disabled values, typed values and the kept code
- [X] T013 [US2] Remove the `CurrencyEnum` cast and type the currency as `?string` in `app/Models/Possession.php`, `PossessionTransaction.php`, `PossessionValuation.php`, `PossessionInsuranceRecord.php`, `PossessionMaintenanceRecord.php`, `PossessionLoan.php`, per data-model.md (`possessions.declared_value_currency`, `possession_transactions.currency`, `possession_valuations.currency`, `possession_insurance_records.currency`, `possession_maintenance_records.currency`, `possession_loans.deposit_currency`)
- [X] T014 [US2] Replace `->value` and `CurrencyEnum::tryFrom()` on those columns in `app/Helpers/PossessionDeclaredValue.php`, `PossessionTransactionAttributes.php`, `PossessionInsuranceRecordAttributes.php`, `PossessionMaintenanceRecordAttributes.php`, `PossessionLoanAttributes.php` and every view model reading them; existing tests stay green unchanged
- [X] T015 [US2] The eleven possession actions (`{Create,Update}Possession`, `…Transaction`, `…InsuranceRecord`, `…MaintenanceRecord`, `…Loan`, `CreatePossessionValuation`) take `?string` codes, lower case them and call `takeOffered()` with the record's current code as `kept` on update; each test proves IDR accepted once listed and refused when not
- [X] T016 [US2] `resources/views/components/currency-picker.blade.php`: an `options` prop of code, name and flag or null (research R8), the code in a badge where no flag is drawn, `value` a string; its view test asserts the announced name and the submitted code
- [X] T017 [US2] `PossessionFormViewModel`, `PossessionInsuranceViewModel`, `PossessionLoansViewModel`, `PossessionMaintenanceViewModel`, `PossessionTransactionsViewModel`, `PossessionValuationViewModel`: picker options from `offeredTo()` with the edited record's code, preselection as a code; extend their tests
- [X] T018 [US2] The forms `_valuation-form`, `_loan-form`, `_transaction-form`, `_maintenance-form`, `_insurance-form` and `_declared-value.blade.php` in `resources/views/app/vaults/possessions/` read the old input as a string and pass the options
- [X] T019 [US2] The six web controllers in `app/Http/Controllers/App/Vaults/Possession*Controller.php` validate only `string`, `size:3` and pass the code; one feature test reaches the form with an unoffered code

## Phase 5: User Story 3, withdraw a currency without losing anything (P2)

Independent test: record an amount in CHF, disable Swiss franc, and find the amount unchanged, CHF absent from a new form and selected when editing.

- [X] T020 [US3] The empty state of `x-currency-picker`: one sentence and a link to the account's value lists when `options` is empty; extend its view test
- [X] T021 [US3] Tests: a disabled currency left out of a new valuation's options and accepted when editing a record in it, in `PossessionValuationViewModelTest` and `UpdatePossessionInsuranceRecordTest`

## Phase 6: User Story 4, apps and assistants use the same currencies (P2)

Independent test: `GET api/v1/currencies` lists IDR; a valuation in `idr` is created through the API and MCP; one in `xyz` answers 422.

- [X] T022 [P] [US4] `app/Http/Controllers/Api/CurrencyController.php` `index` per contracts/api.md, route `api.v1.currencies` beside `countries` in `routes/api.php`; feature test leaves another account's values out
- [X] T023 [P] [US4] `app/Http/Controllers/Api/ValueListItemController.php`, `app/Http/Resources/ValueListItemResource.php` and `ValueListResource.php`: `currency_code` per contracts/api.md; extend their tests
- [X] T024 [US4] The six API controllers in `app/Http/Controllers/Api/Possessions/` validate only the shape; one 422 test on an unoffered code
- [X] T025 [P] [US4] `app/Mcp/Tools/ListCurrencies.php` mirroring `api.v1.currencies`, registered in `app/Mcp/Servers/MonicaServer.php`; `currency_code` on `CreateValueListItem` and `UpdateValueListItem`
- [X] T026 [US4] The eleven possession tools in `app/Mcp/Tools/`: currency schemas become strings described per contracts/api.md; `McpCatalogueTest` and the tool walk stay green
- [X] T027 [US4] Document `GET currencies` in `resources/docs/api/27-possessions.php`, `currency_code` in `11-templates.php`, and the currency parameters of the possession endpoints

## Phase 7: Polish

- [X] T028 [P] `docs/portal/en/9-templates-and-customisation/10-value-lists.md` and `16-possessions.md`, in the writer skill's voice; `docs/FEATURES.md`
- [X] T029 [P] A changelog entry per the changelog skill
- [X] T030 `php artisan monica:localize`, translations per the translations skill, then `monica:localize --check`
- [X] T031 PHPStan, Pint, `reuse lint`, the whole suite on SQLite
- [X] T032 The screens by hand per quickstart.md in English and French, the country screens included, screenshots for the pull request

## Dependencies

- T001 before T003; T003 before T005, T009 and T012; T004 before T005; T005 before T006 and T007.
- US1 (T006 to T011) needs Phase 2 only. US2 (T012 to T019) needs Phase 2 and T009's options shape, not the rest of US1.
- US3 needs US2. US4 needs T006, T007 (value list API) and T015 (possession refusals).
- In a phase, tasks marked [P] touch different files and run side by side; T013 to T015 run in order.

## Implementation strategy

MVP is US1 and US2 together: a currency added in the settings and used in Possessions. US3 and US4 follow on the same branch, and the pull request ships all four, since a list that has effects must be safe to withdraw from and reachable from the API (principle X).
