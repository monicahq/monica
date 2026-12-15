# Quickstart: The account's currencies

## Tests that must pass

| Layer | Proves |
| --- | --- |
| `CurrencyCodes` | 179 known codes, no FRF; names in English and French; `offeredTo` keeps list order, drops disabled, adds the kept code |
| `ValueListItem` | `currencyCode()` from `key` and from `currency_code`; label `Indonesian rupiah (IDR)` |
| `CreateValueListItem`, `UpdateValueListItem` | Code required on Currencies, refused elsewhere, unknown and duplicate refused, typed value editable without one |
| The eleven possession actions | IDR accepted once listed; a disabled or unlisted code refused on its field; the kept code accepted on update |
| Possession view models | Picker options in list order, flag null outside the ten, the empty state |
| Web and API controllers | One refusal each reaches the form and a 422; `GET currencies` shape and another account's values left out |
| `McpCatalogueTest` and the tool walk | `ListCurrencies` registered and mirroring its route |
| `x-code-picker` | Countries render as before; Currencies render without a typed name |

## By hand

1. `composer install`, `bun run build`, `php artisan migrate`, then sign in.
2. Settings, Value lists, Currencies, **Add a value**: type “rup”, then “IDR”; both find Indonesian
   rupiah. Pick it: “Indonesian rupiah (IDR)”. Switch to French: “Roupie indonésienne (IDR)”.
3. Pick US dollar: “This currency is already on the list.”
4. A possession, Valuations: the picker lists the eleven in list order, IDR with its code in the flag's
   place. Save 45,000,000 IDR; the possession, its timeline and its valuations read rupiah.
5. Disable Swiss franc: gone from a new valuation, still selected when editing an insurance in CHF.
6. Disable every currency: the picker says so and links to the list.
7. `curl` `GET api/v1/currencies`, then `POST` a valuation in `idr`, then one in `xyz`: 201, then 422.

Every amount recorded before step 2 reads as it did.
