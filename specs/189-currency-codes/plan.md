# Implementation Plan: The account's currencies

**Branch**: `feat/currency-codes` | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

## Summary

The Currencies value list becomes the source of every currency picker in Possessions. Its values gain
a `currency_code`, as Countries values have a `country_code`, picked from the ISO list that
`moneyphp/money` supplies and named through `intl`. One helper, `CurrencyCodes`, says which codes exist
and which an account offers; the view models build the pickers from it and the actions refuse the rest.
The possession models drop the `CurrencyEnum` cast and keep their lower case codes, so no data moves.
Decisions in [research.md](research.md), shapes in [data-model.md](data-model.md), the API in
[contracts/api.md](contracts/api.md), checks in [quickstart.md](quickstart.md).

## Technical Context

| | |
| --- | --- |
| Language | PHP 8.5, Laravel (current major), Blade, Tailwind, Alpine.js |
| Dependencies | `moneyphp/money` ^4.10 made direct (already locked); `ext-intl` |
| Storage | One nullable column on `value_list_items`; no data rewritten |
| Testing | PHPUnit: helper, model, value list actions, possession actions, view models, controllers, MCP |
| Scale | 179 currencies in the settings picker; a handful per account in Possessions |
| Constraints | SQLite, MySQL, MariaDB, PostgreSQL; WCAG 2.2 AA; every wording translated; depends on the Alpine ICU fix (R2) shipping first |

## Constitution Check

| Principle | Status |
| --- | --- |
| I Actions | Pass. The value list and possession actions hold the rules; one helper answers what is offered (R6) |
| II Simplicity | Pass. No value object, no policy, no flag; the enum loses its cast rather than a new type appearing (R5) |
| III Tested | Pass. Every layer in quickstart |
| IV Laravel | Pass. One new migration, `up()` only, commented |
| V Localized | Pass. Names in the reader's language (R1, R2); new wordings through `__()` |
| VI Nothing changes | Pass. Every recorded amount reads the same; a disabled currency only stops being offered for new amounts, and a record keeps its own (FR-005) |
| VII Stable core | Pass. No new concept: the value list already exists and already claims this role |
| VIII Nothing disappears | Pass. Values are disabled, never deleted; amounts keep their currency |
| IX Accessible | Pass. The country combo's keyboard and ARIA contract is reused, not copied (R7) |
| X API | Pass. Endpoint, fields and tools in the contract |
| XI Short record | Pass. Every artifact within its cap |

Re-checked after design: unchanged.

## Project Structure

```text
composer.json, composer.lock                                 moneyphp/money required directly
database/migrations/2026_12_14_000000_add_currency_code_to_value_list_items_table.php   new
app/Helpers/CurrencyCodes.php                                new (known, all, nameOf, offeredTo, refuse)
app/Models/ValueListItem.php                                 currency_code, currencyCode(), label (R10)
app/Models/Possession{,Transaction,Valuation,InsuranceRecord,MaintenanceRecord,Loan}.php   cast removed
app/Actions/{Create,Update}ValueListItem.php                 currencyCode (R9)
app/Actions/{Create,Update}Possession{,Transaction,InsuranceRecord,MaintenanceRecord,Loan}.php, CreatePossessionValuation.php   ?string code, refusal (R6)
app/Helpers/Possession{DeclaredValue,TransactionAttributes,InsuranceRecordAttributes,MaintenanceRecordAttributes,LoanAttributes}.php   string codes
app/Http/Controllers/App/Vaults/Possession*Controller.php (6), Api/Possessions/*Controller.php (6)   shape only
app/Http/Controllers/App/Settings/Account/ValueLists/ValueListItemController.php, Api/ValueListItemController.php   currency_code
app/Http/Controllers/Api/CurrencyController.php              new (index)
app/Http/Resources/ValueListItemResource.php, ValueListResource.php   currency_code
app/Mcp/Tools/ListCurrencies.php                             new; registered on the server
app/Mcp/Tools/{Create,Update}ValueListItem.php, the eleven possession tools   schemas
app/ViewModels/Vaults/Possession{Form,Insurance,Loans,Maintenance,Transactions,Valuation}ViewModel.php   picker options
app/ViewModels/Settings/Account/ValueLists/ValueListsViewModel.php   holdsCurrencies, currency options
resources/views/components/code-picker.blade.php, resources/js/code-picker.js   renamed from country-picker (R7)
resources/views/components/currency-picker.blade.php         options prop, code in place of a flag, empty state
resources/views/app/vaults/possessions/_*-form.blade.php (5), _declared-value.blade.php
resources/views/app/settings/account/value-lists/_list.blade.php   currency picker and help
routes/api.php; resources/docs/api/27-possessions.php, 11-templates.php
spec/models/010-value-list-item-done.md, 062, 066, 067, 068, 074, 077 (currency meaning)
docs/portal/en/9-templates-and-customisation/10-value-lists.md, 16-possessions.md
docs/FEATURES.md, changelog entry, lang/*.json
```

## Order of work

1. Make `moneyphp/money` direct; `CurrencyCodes` with its test (R1).
2. Migration, `ValueListItem::currencyCode()` and its label (R3, R10).
3. Value list actions, controllers, resources and tools (R9, R11).
4. `x-code-picker` from the country combo; country screens unchanged; the Currencies list (R7).
5. Possession models, attribute helpers, actions and their refusal (R5, R6).
6. View models, `x-currency-picker` and the forms (R8).
7. Possession controllers web and API down to shape; possession tool schemas.
8. `GET currencies`, `ListCurrencies`, API reference.
9. `spec/models`, portal pages, FEATURES.md, changelog, translations, PHPStan, Pint, whole suite; the
   screens by hand in English and French.

## Complexity Tracking

| Item | Why |
| --- | --- |
| A shared component renamed | The combo's contract cannot be copied a second time (R7) |
| Two casings of one code | Upper on the value, lower on amounts, so no possession row is rewritten (R4) |
