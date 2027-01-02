# Contract: the end date of a life event

## API and MCP

| Endpoint | Tool | `ended_on` |
| --- | --- | --- |
| `api.v1.lifeEvents.create` | `create-life-event` | optional, nullable, `YYYY-MM-DD` |
| `api.v1.groups.lifeEvents.create` | `create-group-life-event` | optional, nullable, `YYYY-MM-DD` |
| `api.v1.lifeEvents.update` | `update-life-event` | absent keeps, null removes, a date replaces |

```json
{ "title": "Weekend in Paris", "happened_on": "2026-12-19", "ended_on": "2026-12-22" }
```

- An end equal to `happened_on` is accepted and answered as `"ended_on": null`.
- A refusal is a 422 on `ended_on`, and nothing is written. It covers a wrong format, an end before the start (stored or sent), and a new end on a date less precise than the day.
- The answer keeps its shape: it already holds `ended_on`. The `slice` parameter keeps following `happened_on`.

## Web forms

`vaults.lifeEvents.create`, `contacts.lifeEvents.create`, `contacts.lifeEvents.update` and `groups.lifeEvents.create` take:

| Field | Value |
| --- | --- |
| `ended_on` | a day, or empty for a single day |
| `duration_in_minutes` | unchanged; the unit "days" is converted before sending |

A refusal comes back with everything typed, the end date open, and the error tied to it.

## What a view test may assert

- the hidden `name="ended_on"`, and its value after a refusal and when editing;
- the label of the end date tied to its input, and `aria-describedby` pointing at its error;
- the live region of the count;
- the copy "Add an end date" and the accessible name of Remove.
