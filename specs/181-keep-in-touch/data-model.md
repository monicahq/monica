# Data model: Keep in touch

## `contact_rhythms` (new, model `ContactRhythm`)

| Column | Type | Rule |
| --- | --- | --- |
| `id` | id | |
| `contact_id` | `foreignIdFor(Contact::class)->unique()->constrained()->cascadeOnDelete()` | one rhythm per contact |
| `interval_count` | unsigned small integer | 1 to 3650 for days; 1, 2, 3 or 6 as the predefined choices give |
| `interval_unit` | string(16), `RhythmUnitEnum` | `day`, `week`, `month`, `year` |
| `started_on` | date | the user’s today when it was turned on |
| `snoozed_until` | date, nullable | after the user’s today when written |
| timestamps | | |

The row exists only while Keep in touch is on. Turning it off deletes it. `Contact::rhythm(): HasOne`,
`ContactRhythm::contact(): BelongsTo`. `ContactRhythmFactory` with `snoozedUntil()` and `everyDays()` states.
`ContactRhythm` uses no `ResolvesModelIn*` trait: no route binds it, the contact is the address.

The predefined choices are stored as `(1, week)`, `(2, week)`, `(1, month)`, `(3, month)`, `(6, month)`,
`(1, year)`; a custom one as `(N, day)`. `RhythmFrequencyEnum` lists the six and `days`, and the form and the
API accept either a choice key (`weekly`, `fortnightly`, `monthly`, `quarterly`, `half_yearly`, `yearly`)
or `days` with a count.

## `notification_preferences` (existing)

Gains `keep_in_touch_digest`, string(16), `KeepInTouchDigestEnum` (`off`, `daily`, `weekly`), default `off`,
in `add_keep_in_touch_digest_to_notification_preferences_table`. Existing rows take the default; no backfill.

## Computed, never stored (`KeepInTouchSchedule`)

| Value | Rule |
| --- | --- |
| last in touch | date part of `contacts.last_interaction_at`, else null |
| next date | (last in touch ?? `started_on`) + interval |
| effective date | max(next date, `snoozed_until` when after today) |
| status | `KeepInTouchStatusEnum`: `disabled`, `snoozed`, `upcoming`, `due_today`, `overdue` (spec FR-005) |
| overdue days | today minus next date, when overdue |

## Enums

`RhythmUnitEnum`, `RhythmFrequencyEnum`, `KeepInTouchViewEnum`, `KeepInTouchStatusEnum`, `KeepInTouchDigestEnum`. `UserActionEnum` gains
`ContactRhythmCreation`, `ContactRhythmUpdate`, `ContactRhythmSnooze`, `ContactRhythmSnoozeCancellation`,
`ContactRhythmDeletion`. `EmailType` gains `KeepInTouchDigest`.
