# API contract: The account's currencies

## New: list the account's currencies

`GET api/v1/currencies` (also `QUERY`), route `api.v1.currencies`, MCP tool `ListCurrencies`.

```json
{
  "data": [
    { "code": "usd", "name": "US dollar (USD)", "position": 1, "value_list_item_id": 812 },
    { "code": "idr", "name": "Indonesian rupiah (IDR)", "position": 11, "value_list_item_id": 940 }
  ]
}
```

The account's active Currencies values that stand for a currency, in list order, named in the reader's
language. `code` is what the possession endpoints take. Documented beside Possessions in
`resources/docs/api/27-possessions.php`.

## Changed: value list items

| Endpoint | Change |
| --- | --- |
| `POST value-lists/{valueList}/items` | Takes `currency_code` (three letters, any case). Required on the Currencies list, refused elsewhere; an unknown or already listed code answers 422 on `currency_code` |
| `PUT value-lists/{valueList}/items/{valueListItem}` | Same, except a value of the Currencies list that has no code may stay without one |
| Every item read | `attributes.currency_code`: the upper case code on the Currencies list, null elsewhere |

MCP `CreateValueListItem` and `UpdateValueListItem` take `currency_code` the same way.

## Changed: possession amounts

`declared_value_currency`, `currency` and `deposit_currency` on possessions, transactions, valuations,
insurance records, maintenance records and loans:

- accept any code returned by `GET currencies`, in any case, stored and returned in lower case;
- on update, also accept the code the record already holds;
- refuse any other code with 422 on the field, the message naming the Currencies list;
- in MCP, become a plain string described as “one of the account's currencies, from List currencies”
  instead of the fixed list of ten.

Responses are unchanged: amounts still carry their lower case code.
