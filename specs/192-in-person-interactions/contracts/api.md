# Contract: API, MCP and CLI

Additive only: no existing field changes meaning, and a client that ignores the new fields behaves as today (FR-015). MCP tools mirror the controllers ([rules](../../../.claude/rules/mcp.md)); the CLI follows this page.

## Life event types

| Endpoint | Change |
| --- | --- |
| `GET /life-event-types`, `GET /life-event-types/{id}` | Response adds `is_in_person`: `true`, `false` or `null`. |
| `POST /life-event-types` | Accepts `is_in_person` (nullable boolean). Absent means `null`. |
| `PUT /life-event-types/{id}` | Accepts it. Absent keeps it, `null` clears it. Never recounts and never touches events. |

## Write matrix

Resolve eligibility from the final participants: the user took part with at least one other contact. Group creation derives presence from Me among the selected members.

| `is_in_person` | Omitted | Explicit null | Explicit true or false |
| --- | --- | --- | --- |
| Eligible creation, vault or group | Copy current type default | Unspecified | Store answer |
| Eligible update, even after changing type | Keep saved answer | Clear | Replace |
| Ineligible creation or update | Clear | Clear | Reject Yes (422); No becomes unspecified |
| Eligible historical import | Unspecified | Unspecified | Restore answer |

Reject invalid values before writing. Losing eligibility clears a retained answer without error; the form explains the loss before saving and omits hidden inputs. Regaining eligibility on edit never reapplies a default.

## Life events

Vault and group lists accept `in_person=true|false|unspecified` before totals and paging; omission leaves results unchanged and invalid filters return 422. Return `is_in_person` on events. Use the existing vault update route for group events.

## Contacts

Contact list and detail responses add the following field, resolving the source UUID inside the contact’s account and vault without exposing internal IDs:

```json
"last_seen": {
  "from": "2025-04-01",
  "to": "2025-04-30",
  "precision": "month",
  "life_event": "<uuid>"
}
```

- Meeting recorded, date unknown: `from`, `to` and `precision` are `null`, `life_event` is set.
- No recorded meeting: `"last_seen": null`.
- The Me contact always answers `null`.

## MCP

The existing type, event and contact tools, including `CreateGroupLifeEvent` and `ListGroupLifeEvents`, mirror the corresponding controllers. Preserve explicit null and false through validation.

## CLI (separate repository)

Coordinate type default reads and writes, event creation and correction, group creation, both list filters and contact display in `monicahq/cli`. Distinguish an omitted option from an explicit clear. Track client delivery separately from server acceptance.

## Not changed

Public shares, vCard export, webhooks with a bespoke payload and the contact list columns carry nothing new.
