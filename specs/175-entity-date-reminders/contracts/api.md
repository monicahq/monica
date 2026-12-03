# API contract: reminders on entity dates

Additions only. Nothing existing changes shape.

## `POST /api/v1/vaults/{vault}/entity-types/{entityType}/entities` and `PUT /api/v1/vaults/{vault}/entities/{entity}`

New optional key `reminders`, identical to `PUT …/contacts/{contact}/sections/{section}`:

```json
{
  "fields": { "412": "2019-05-12" },
  "reminders": {
    "412": { "cadence": "yearly", "interval": 1, "time": "09:00", "timezone": "Europe/Paris", "name": null }
  }
}
```

| Rule | Answer |
| --- | --- |
| Key is not a top level date field of the record's template | 422 on `reminders` |
| Record's template has no date field and `reminders` is sent | 422, `prohibited` |
| `reminders.{id}` is `{}` | Yearly reminder at 09:00 in the user's time zone |
| `reminders.{id}` is `null` | Reminder removed, date kept |
| Date absent from `reminders` | Its reminder is kept unchanged, even when the date changes |
| Reminder asked on an empty date | 422 on `fields`, the contact wording |

The MCP tools `create-entity` and `update-entity` take the same `reminders` object.

## `GET /api/v1/vaults/{vault}/reminders`

`about` accepts `entity` beside `contact` and `group`. Without `about`, all three are listed.

## Reminder resource

New attribute beside `contact` and `group`, null when the reminder is about something else:

```json
"entity": { "id": "9b1c…", "name": "Mose Junior" }
```

`links.self` is null for a reminder about an entity: it is read through the vault list and changed
through the entity update.
