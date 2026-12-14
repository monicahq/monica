# Research: The account's currencies

**R1. Which currencies exist, and their names.** `moneyphp/money`'s `ISOCurrencies` decides which codes
exist: 179 current ISO 4217 codes, no historical ones (no FRF). It already ships as a dependency of
Cashier and becomes a direct one, so Cashier cannot take it away. Names come from `intl`
(`ResourceBundle` `ICUDATA-curr`), already required and already formatting every amount: IDR reads
“roupie indonésienne” in French, first letter capitalised, the code when ICU has no name. A helper
`CurrencyCodes` mirrors `CountryCodes`: `known()`, `all($locale)` sorted by `LocaleCollation`,
`nameOf()`. Rejected: `intl` alone (283 codes with the historical ones), a list kept in the repository,
`laravel-lang/native-currency-names` (development only, and native rather than the reader's language).

**R2. The Alpine image carries English ICU data only.** Checked in `php:8.5-fpm-alpine` with `intl`
built as the Dockerfile builds it: only `icu-data-en` is installed, IDR reads “Indonesian Rupiah” in
French and 1,234.50 euros reads “€1,234.50” in `fr_FR`, today. The fix is `icu-data-full` in the
Alpine `apk add`, about 30 MB, shipped first in its own pull request since it already affects amounts.
The `fpm` and `apache` images are Debian based and carry every language.

**R3. One schema change, no data rewritten.** `value_list_items` gains `currency_code`, mirroring
`country_code`. The supplied currencies already stand for their code through `key` (`usd`, `eur`…), read
the way `countryCode()` reads countries. The Currencies list exists in every account: it was added on
2026-08-09, before the first preview (2026-11-24). A value typed by hand is never matched by guessing
its name, and a supplied value the account deleted stays deleted.

**R4. Casing.** `currency_code` holds upper case, as `country_code` does. Possession columns keep the
lower case they hold today (`usd`, and now `idr`), so none of the six tables is rewritten; the code is
upper cased where shown, as `PossessionValueFormatter` already does. `CurrencyCodes` converts at the
boundary, nowhere else.

**R5. The enum stops typing amounts.** The six possession models drop the `CurrencyEnum` cast and hold a
plain lower case code. `CurrencyEnum` stays as the seed of new accounts (its labels and `ValueListEnum`)
and as the source of the ten drawn flags. Rejected: a currency value object (one more name for a
string), keeping `tryFrom()` (cannot hold IDR).

**R6. One place decides what an account may use.** `CurrencyCodes::offeredTo(accountId, kept)` returns
the active values' codes in list order, plus the code the edited record holds. The view models build the
pickers from it, and the actions refuse anything else with a `ValidationException` on the field, so the
web, the API and MCP (through the API) give the same answer. Controllers validate only the shape
(`string`, three letters). Not a policy: it is a property of what was sent, not of who sends it.

**R7. The settings picker is the country combo, generalised.** `x-country-picker` and
`country-picker.js` become `x-code-picker` taking its `options` and `labels`; the three country call
sites pass `CountryCodes`, the Currencies list passes `CurrencyCodes` without a typed name. Its keyboard
and ARIA contract stays in one file, as `components.md` requires at the second use. Rejected: a native
`<select>` (no search by code), a copy of the combo.

**R8. The possession picker takes its options.** `x-currency-picker` receives `options` (code, name, flag
or null) from the form's view model instead of reading the enum. A currency outside the ten shows its
code in the flag's place. An empty list shows one sentence and a link to the Currencies list.

**R9. Adding and editing a value.** `CreateValueListItem` and `UpdateValueListItem` take `currencyCode`,
accepted on the Currencies list only and checked against `known()`. Creating on that list requires it;
editing a value typed before the change may leave it out. A code already held by an active value is
refused with “This currency is already on the list.”, as countries are.

**R10. A picked currency's label.** Like a picked country, it has no label of its own and reads
`:currency (:code)` in the reader's language (R1); the supplied ten keep their translation keys.

**R11. API and MCP.** `GET api/v1/currencies` lists the account's active currencies, as `countries`
lists countries; `ListCurrencies` mirrors it. The value list item endpoints and tools take and return
`currency_code`. The possession tools' currency becomes a string described as one of the account's
currencies. Shapes in [contracts/api.md](contracts/api.md).

**R12. No flag, no new journal case.** The change ships whole in one pull request, so no flag. Value
list changes are already journaled by their actions.
