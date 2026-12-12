# Data model: Mark a contact as deceased

## `contacts`, new columns (`add_deceased_to_contacts_table`)

| Column | Type | Rule |
| --- | --- | --- |
| `is_deceased` | boolean, default false, after `is_archived` | the state; the source of truth |
| `deceased_on` | date, nullable | null when the date is unknown; placeholder year when the year is (R1) |
| `deceased_date_precision` | string(16), nullable | `DatePrecisionEnum` day, month or year; null with `deceased_on` |
| `deceased_year_is_unknown` | boolean, default false | day and month known, year not |
| `remembrance_reminder_id` | `foreignIdFor(Reminder::class)`, nullable, null on delete | the anniversary reminder the mark action made (R4) |

Index `(vault_id, is_deceased)` for the list filter. `Contact` gains the casts, the `#[Fillable]` entries,
`remembranceReminder()` and an accessor `deathDate()` returning the parts the screens and the API read.

Invariants: `is_deceased = false` implies the four other columns are null or false. `deceased_on` is not
after today in the user’s timezone, and not before the birthday at the precision both share (FR-002).

## `reminders`

No new column. `inactive_reason` accepts `contact_deceased`; `reminder_occurrences.cancelled_reason`
accepts the matching case, which is reversible.

## Transitions

| From | Action | Effect |
| --- | --- | --- |
| living | `MarkContactAsDeceased` | state and date set; chosen reminders deactivated `contact_deceased`; optional life event and remembrance; log `ContactMarkedAsDeceased` |
| deceased | `UpdateContactDeath` | date changed; remembrance moved, or deactivated when it can no longer recur; log `ContactDeathUpdated` |
| deceased | `RemoveContactDeceasedStatus` | columns cleared; ticked reminders reactivated; remembrance optionally deactivated `contact_deceased`; log `ContactDeceasedStatusRemoved` |

A remembrance deactivated on removal keeps `remembrance_reminder_id`, so marking again offers to
reactivate it instead of creating a second one.

## Untouched

Fields, field values, relationships, life events, groups, favourites, `is_archived`, the contact rhythm
and Last in touch.
