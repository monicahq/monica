# Data model: The account's currencies

## `value_list_items` (one new column)

| Column | Type | Rule |
| --- | --- | --- |
| `currency_code` | `string(3)`, nullable, after `country_code` | Upper case ISO 4217 code of a currency somebody picked on the Currencies list; null on every other list and on the supplied ten, which keep their code in `key` |

`ValueListItem::currencyCode()` reads `currency_code ?? key`, upper cased, and answers null unless
`CurrencyCodes::known()` holds it, as `countryCode()` does. Among the active values of one Currencies
list a code appears once (R9). Migration: `add_currency_code_to_value_list_items_table`, `up()` only,
commented.

## Possession amounts (no schema change)

| Table | Column | Change |
| --- | --- | --- |
| `possessions` | `declared_value_currency` | Cast to `CurrencyEnum` removed; plain lower case code |
| `possession_transactions` | `currency` | Same |
| `possession_valuations` | `currency` | Same |
| `possession_insurance_records` | `currency` | Same |
| `possession_maintenance_records` | `currency` | Same |
| `possession_loans` | `deposit_currency` | Same |

Every stored value is already a lower case code of one of the ten, so nothing is rewritten (R3, R4).
The `comment()` of these columns still says “a CurrencyEnum value”; migrations in `main` are not edited,
and `spec/models` carries the new meaning.

## Validation

| Where | Rule |
| --- | --- |
| Value list item, Currencies list | Code required on create, optional on editing a value that has none; known; unique among active values |
| Value list item, any other list | Code refused |
| Possession amount | Lower case code in `CurrencyCodes::offeredTo(account, kept)`, else 422 on the field |
