# Contract: presence of the user on a life event

## API `POST /api/vaults/{vault}/contacts/{contact}/life-events` and the `create-life-event` tool

| `user_was_there` | Result |
| --- | --- |
| `true` | saved; the user’s own contact is a participant |
| `false` | saved without the user’s own contact, even if sent in `participants` |
| omitted | true exactly when the user’s own contact is the contact or among `participants` |
| `false` on the user’s own contact | 422, error on `user_was_there`: “This is the contact that represents you, so you were there.” |

## API `PUT .../life-events/{lifeEvent}` and the `update-life-event` tool

Same table; omitted keeps the stored value. Refused when its participant at position 0 is the user’s
own contact and presence is off.

## Group composer and `POST` on the group activities endpoint

No presence field. True exactly when the user’s own contact is among the people ticked.

## Web forms

- `user_was_there` refused as above, shown on the switch.
- Dashboard: `contact_id` may be omitted when `user_was_there` is on; the event is then recorded on the
  user’s own contact.
- Both candidate lists leave out the user’s own contact.

## Export file

Each life event carries `user_was_there`. An import without it applies the “omitted” row.
