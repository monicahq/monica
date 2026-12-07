# Data model: Make “I was there” decide whether the user took part

No new table and no new column.

## `life_events.user_was_there`

- Default becomes `false` (new migration, R7). Existing values are kept, apart from the backfill below.
- Invariant from now on: `user_was_there` is true if and only if a `life_event_participants` row links
  the event to the vault’s `is_me` contact.
- An event whose participant at position 0 is the `is_me` contact always has `user_was_there` true.

## `life_event_participants`

- The `is_me` row is written and removed by `CreateLifeEvent` and `UpdateLifeEvent` only, at the last
  position. `life_events.participant_count` counts it.

## Backfill (R8), life events with `created_at >= 2026-11-29 23:39:56`, trashed included

| `created_from` | Step |
| --- | --- |
| `contact`, `dashboard`, `api`, `mcp` | position 0 is `is_me` → `user_was_there = true`; then add the `is_me` row when true and missing, remove it when false and present |
| `group`, `import`, `day`, `module` | `user_was_there` = whether an `is_me` row exists |
| every event touched | `participant_count` written again; its contacts recounted by `RecountLifeEventsOfContacts` |

Older life events are not read.
