# Data model: Keep in touch board

No table or column changes (research R1).

## `KeepInTouchLaneEnum` (new, not stored)

| Case | Value | Holds | Accepts a card |
| --- | --- | --- | --- |
| `Undecided` | `undecided` | no rhythm | yes |
| `Weekly` … `Yearly` | the `RhythmFrequencyEnum` values | rhythm of that frequency | yes |
| `Days` | `days` | rhythm of a number of days | no |

`fromRhythm(?ContactRhythm)` gives a contact’s lane; `frequency()` maps a rhythm lane to its
`RhythmFrequencyEnum`.

## Transitions (`MoveContactToKeepInTouchLane`)

| From → To | Effect | Log |
| --- | --- | --- |
| Undecided → rhythm | create rhythm | existing rhythm created |
| rhythm → other rhythm | update frequency, clear snooze | existing rhythm updated |
| rhythm → Undecided | destroy rhythm (confirmed on screen) | existing rhythm removed |
| any → `Days`, or same lane | refused / nothing | none |

## Snapshot (session only)

`{contact_id, frequency|null, days|null, started_on|null, snoozed_until|null}`, written before the
move, read once by Undo (`RestoreContactKeepInTouch`), then forgotten.
