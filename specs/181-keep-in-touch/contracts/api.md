# Contract: API and MCP

All under `api/v1` with the existing middleware, scoped as `ContactReminderController` does (404 otherwise).

## Endpoints

| Method | Path | Name (`api.v1.`) | Answer |
| --- | --- | --- | --- |
| GET, QUERY | `vaults/{vault}/keep-in-touch?view=needs_attention\|upcoming\|all&page&per_page` | `keepInTouch` | 200 `{data, meta}` |
| GET, QUERY | `vaults/{vault}/contacts/{contact}/rhythm` | `contacts.rhythm.show` | 200, `status: disabled` and null fields when off |
| POST | `vaults/{vault}/contacts/{contact}/rhythm` | `contacts.rhythm.create` | 201; 422 when one exists or the policy refuses |
| PUT | `vaults/{vault}/contacts/{contact}/rhythm` | `contacts.rhythm.update` | 200; 404 when off |
| DELETE | `vaults/{vault}/contacts/{contact}/rhythm` | `contacts.rhythm.destroy` | 204 |
| PUT | `vaults/{vault}/contacts/{contact}/rhythm/snooze` | `contacts.rhythm.snooze.update` | 200 |
| DELETE | `vaults/{vault}/contacts/{contact}/rhythm/snooze` | `contacts.rhythm.snooze.destroy` | 200 |
| GET, PUT | `notification-preferences` (existing) | gains `keep_in_touch_digest` | 200 |

`view` defaults to `needs_attention`; an unknown value is 422. Order is the screen’s (spec story 2).

**Body**, create and update: `frequency` one of `weekly`, `fortnightly`, `monthly`, `quarterly`,
`half_yearly`, `yearly`, `days`; `days` integer 1 to 3650, required when `frequency` is `days`.
Snooze: `until` a date after the user’s today. The web snooze menu sends the date its choice gives.

## Resource `contact_rhythm`

```json
{
  "type": "contact_rhythm",
  "id": "<contact uuid>",
  "attributes": {
    "status": "overdue",
    "frequency": "monthly",
    "days": null,
    "started_on": "2026-12-07",
    "last_in_touch_on": "2026-12-06",
    "next_on": "2027-01-06",
    "effective_on": "2027-01-06",
    "snoozed_until": null,
    "overdue_days": 0
  },
  "contact": { "id": "<uuid>", "name": "Jim Halpert", "links": { "web": "...", "self": "..." } },
  "links": { "self": ".../rhythm", "web": ".../keep-in-touch" }
}
```

The list returns the same resource per row. Dates are the user’s local days, `Y-m-d`.

## MCP tools (`app/Mcp/Tools`, family “Keep in touch”)

| Tool | Mirrors | Annotation |
| --- | --- | --- |
| `list-keep-in-touch` | `keepInTouch` | read only |
| `get-contact-rhythm` | `contacts.rhythm.show` | read only |
| `create-contact-rhythm`, `update-contact-rhythm` | create, update | |
| `snooze-contact-rhythm`, `cancel-contact-rhythm-snooze` | snooze update, destroy | |
| `delete-contact-rhythm` | destroy | destructive |
| `get-notification-preferences`, `update-notification-preferences` | existing endpoint | read only, then none |

The server instructions gain one paragraph: a rhythm reads Last in touch, which only life events move;
“who should I reconnect with” is `list-keep-in-touch` with its default view.
