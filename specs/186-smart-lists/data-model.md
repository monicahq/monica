# Data model: Smart lists

## `smart_lists` (new)

| Column | Type | Notes |
| --- | --- | --- |
| id | id | |
| uuid | uuid, unique | route key and API id |
| account_id | foreignIdFor(Account) cascade | scoping, `ResolvesModelInVault` |
| vault_id | foreignIdFor(Vault) cascade | |
| name | string 255 | required |
| description | text, nullable | |
| icon | string 64, nullable | a name `x-icon` knows |
| colour | string 16 | `VaultColourEnum` value |
| position | unsigned int | unique with vault_id, starting at 1 |
| template_ids | json, nullable | template uuids; null means every template, future ones included |
| definition | json | the tree below, in the API shape (R7) |
| sort, direction | string 32, string 4, nullable | a `ContactSortEnum` value; null falls back to the user’s list view |
| hidden_column_ids | json, nullable | ids of the vault’s `contact_list_columns` this list hides |
| timestamps | | |

Deleting a template, group or value list item does not cascade into a list: the reference stays and the condition becomes invalid (FR-034).

## `field_values` (two columns added)

| Column | Type | Written for |
| --- | --- | --- |
| value_folded | text, nullable | text, url, email, phone, textarea: `mb_strtolower` of the value |
| value_parts_folded | json, nullable | address: each of `FieldValue::ADDRESS_PARTS` folded |

Written by a `saving` event on `FieldValue`; no bulk query writes text values. The migration fills existing rows.

## Definition tree

```json
{ "match": "all", "conditions": [
  { "match": "any", "conditions": [
    { "criterion": "template", "operator": "is_any_of", "value": ["<template uuid>", "<template uuid>"] } ] },
  { "criterion": "field", "operator": "occurs_within_the_next", "value": { "amount": 30, "unit": "days" },
    "fields": [ { "section": "<section uuid>", "parent": null, "key": "birthday", "type": "date" } ] },
  { "criterion": "relationship", "operator": "has",
    "parameters": { "type": 4, "contact": "<contact uuid>", "status": "current" } },
  { "criterion": "field", "operator": "is", "value": "montreal",
    "fields": [ { "section": "<uuid>", "parent": null, "key": "address", "type": "address" } ],
    "parameters": { "part": "city" } } ] }
```

| Node | Keys |
| --- | --- |
| Group | `match` (all, any), `conditions` (1 or more nodes), depth at most 5 |
| Condition | `criterion`, `operator`, `value` when the operator takes one, `fields` for `field`, `parameters` when the criterion has any |

Criteria: `name`, `template`, `favourite`, `partial`, `created`, `modified`, `last_in_touch`, `profile_picture`, `field`, `group`, `category`, `relationship`, `life_event`, `last_life_event`.

## Validation issue (computed, not stored)

`{ path: [0, 1], kind: incomplete | invalid, reason: <translated sentence> }`. A list with any invalid issue is on hold: no member, no count.

**Account log**: new `UserActionEnum` cases: smart list created, updated, duplicated, deleted, repositioned.
