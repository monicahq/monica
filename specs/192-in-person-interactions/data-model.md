# Data Model: In-person interactions

| Table | Column | Type | Meaning |
| --- | --- | --- | --- |
| `life_event_types` | `is_in_person` | nullable boolean | Default suggested when recording. true yes, false remote, null depends. |
| `life_events` | `is_in_person` | nullable boolean | The answer for the whole event. null is unspecified. |
| `contacts` | `last_seen_from` | nullable date | Latest of the qualifying meetings' earliest possible days. |
| `contacts` | `last_seen_to` | nullable date | Latest of their possible final days. |
| `contacts` | `last_seen_life_event_id` | nullable unsigned big integer | The meeting shown by the link. No foreign key. |

Each column carries a `comment()`, as the neighbours do. `last_seen_*` are derived like `last_interaction_at` and are never written by a form or the API.

## Reading the contact columns

| `from` / `to` | `life_event_id` | Meaning |
| --- | --- | --- |
| set | set | Last seen, at the precision that covers the range |
| null | set | Meeting recorded, date unknown |
| null | null | No recorded meeting |

Precision shown is the smallest of day, month, year, decade whose single period holds both `from` and `to`; `from` earlier than `to` across periods widens it.

## Qualifying meeting (input to the range)

A life event qualifies for contact C when it is not deleted, is in C's vault, `is_in_person` is true, `user_was_there` is true, and C and the Me contact are both participants. The type's `updates_last_in_touch` is not read.

Range per event:

| Precision | From | To |
| --- | --- | --- |
| Day, start day not yet reached | does not qualify | does not qualify |
| Day, single day | `happened_on` | `happened_on` |
| Day, multiple days, started | min(today, `ended_on`) | same as From |
| Month, year, decade | first day | last day, qualifying only after it has passed |
| Unknown | none | none (undated) |

Bounds express uncertainty, never duration. Ignore time and zone as for `last_interaction_at`. Take the maximum of each bound independently across dated candidates. Choose the source by greatest From, then finest precision, earliest creation and lowest id. If only undated candidates remain, use the earliest created, then lowest id.

## Rules

- Apply the [write matrix](contracts/api.md) after resolving participants; historical imports never inherit a default.
- Eligibility: `user_was_there` and at least one non-Me participant; otherwise null (FR-003, FR-005).
- Type changes of an event keep the answer (FR-005).
- The nightly selection and recovery rules are in [R4](research.md#r4-how-fresh).

## Migrations

1. Add the two `is_in_person` columns and fill supplied types by `key` from the FR-001 table.
2. Add the three contact columns. Every old event is null, so no recount is needed: no contact has a recorded meeting until somebody records one.

Only `up()`, per project rules.
