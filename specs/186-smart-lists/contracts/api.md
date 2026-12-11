# API contract: Smart lists

All routes sit in the authenticated API group, behind `flag:smart-lists`, vault and list addressed by uuid.
Reads answer `GET` and `QUERY`. A refused definition answers 422 with `errors.definition` holding one
entry per issue `{path, kind, reason}`. A list on hold answers 409 `{message, issues}`. A query over the
time budget answers 503 `{message}`. Without the `sensitive-fields` scope, a list naming a sensitive
field answers 403 and discovery omits those fields.

| Method | Path | Name | Answer |
| --- | --- | --- | --- |
| GET | `vaults/{vault}/smart-lists` | smartLists | `{data: [list]}` in position order |
| POST | `vaults/{vault}/smart-lists` | smartLists.create | 201, list |
| GET | `vaults/{vault}/smart-lists/{smartList}` | smartLists.show | list, with `definition` and `issues` |
| PUT | `vaults/{vault}/smart-lists/{smartList}` | smartLists.update | list; keeps what is left out, clears what is sent as null |
| DELETE | `vaults/{vault}/smart-lists/{smartList}` | smartLists.destroy | 204 |
| POST | `vaults/{vault}/smart-lists/{smartList}/duplicate` | smartLists.duplicate | 201, the copy, placed last |
| PUT | `vaults/{vault}/smart-lists/{smartList}/position` | smartLists.position.update | list |
| PUT | `vaults/{vault}/smart-lists/{smartList}/view` | smartLists.view.update | list; `sort`, `direction`, `hidden_column_ids` |
| GET | `vaults/{vault}/smart-lists/{smartList}/contacts` | smartLists.contacts | `{data: [contact], meta}`, `page`, `per_page`, `query`, `sort`, `direction` |
| GET | `vaults/{vault}/smart-lists/{smartList}/count` | smartLists.count | `{count}` |
| POST | `vaults/{vault}/smart-lists/preview` | smartLists.preview | `{count, issues, data: [contact], meta}` for `definition` and `template_ids` |
| GET | `vaults/{vault}/smart-list-criteria` | smartListCriteria | discovery for `template_ids[]` |

## List

`{id, name, description, icon, colour, position, template_ids, definition, sort, direction, hidden_column_ids, issues, links: {self, web}, created_at, updated_at}`

Create and update take `name` (required on create), `description`, `icon`, `colour`, `template_ids` (null for all), `definition`.

## Discovery

```json
{ "criteria": [ { "id": "last_in_touch", "label": "Last in touch", "group": "contact",
                  "operators": [ { "id": "more_than_ago", "label": "is more than", "value": "duration" } ] } ],
  "fields": [ { "identity": { "section": "<uuid>", "parent": null, "key": "birthday", "type": "date" },
                "label": "Birthday", "section": "Personal information", "parent_label": null,
                "templates": ["<template uuid>"], "historical_only": false, "repeatable": false,
                "value_list": null, "operators": ["is_on", "is_before", "occurs_within_the_next", "is_empty"] } ],
  "value_kinds": { "duration": { "amount": "integer >= 1", "unit": ["days", "weeks", "months", "years"] } },
  "domains": { "groups": [ {"id": "<uuid>", "name": "Friends"} ], "categories": [ ], "relationship_types": [ ],
               "life_event_types": [ ], "life_event_categories": [ ], "templates": [ ], "value_lists": { } } }
```

`fields[].label` is the label of the latest version holding the identity; `historical_only` is true when
no published version holds it any more. `value_list` names the list whose items a choice operator takes.

## MCP

Twelve tools, one per endpoint, each answering through it (`.claude/rules/mcp.md`): list, get, create,
update, duplicate, delete, set-position and set-view of smart lists, list-smart-list-contacts,
count-smart-list-contacts, preview-smart-list, list-smart-list-criteria. Set-view follows the precedent of
`set-contact-list-columns`.
