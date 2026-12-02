# Contract: JSON API and MCP

## `POST /api/v1/vaults/{vault}/life-events`

New optional body field:

| Field | Type | Rule | When absent |
| --- | --- | --- | --- |
| `user_was_there` | boolean | `boolean` | `true` |

```json
{
  "life_event_type": "9b1c…",
  "happened_on": "2026-11-11",
  "participants": ["jim…", "dwight…"],
  "user_was_there": false
}
```

A value that is not a boolean answers 422 with an error on `user_was_there`.

## `PUT /api/v1/vaults/{vault}/life-events/{lifeEvent}`

Same field, `sometimes|boolean`. Absent: the stored value is kept. Changing it works Last in touch
out again for every participant.

## Every response carrying a life event

`data.attributes.user_was_there`, a boolean, placed after `location`. Returned by `index`, `show`, `create`, `update`, and by the group
endpoints that return a `LifeEventResource`.

```json
{
  "type": "life_event",
  "id": "…",
  "attributes": {
    "name": "Argument",
    "happened_on": "2026-11-11",
    "user_was_there": false
  }
}
```

## Unchanged

- `POST /api/v1/vaults/{vault}/groups/{group}/life-events` does not accept the field and records
  `true`.
- No other endpoint changes.

## MCP

| Tool | Change |
| --- | --- |
| `create-life-event` | New optional boolean `user_was_there`: “Whether the person you are working for was there. Without it, they are taken to have been there. A life event counts towards Last in touch only when they were.” |
| `update-life-event` | New optional boolean `user_was_there`, same description minus the default. |
| `get-life-event`, `list-life-events` | No schema change; the answer carries the attribute through the API resource. |
| `create-group-life-event` | Unchanged. |
