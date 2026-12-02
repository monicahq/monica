# Data model: Say whether you were there when you record a life event

## `life_events`, one new column

| Column | Type | Null | Default | Meaning |
| --- | --- | --- | --- | --- |
| `user_was_there` | boolean | no | `true` | Whether the user took part in the life event. It decides, with the type's `updates_last_in_touch` and the date, whether the event counts towards Last in touch |

One new migration, `up()` only, adding the column after `participant_count`. Every existing row takes
the default, so every Last in touch stays as it is (FR-004).

`App\Models\LifeEvent`: `user_was_there` in `#[Fillable]`, cast to `boolean`, and a `@property bool
$user_was_there` line with a sentence in the model docblock. `LifeEventFactory` sets it to `true`.

## The rule

A life event counts towards a participant's `contacts.last_interaction_at` when all three hold:

1. `life_events.user_was_there` is true;
2. its type's `updates_last_in_touch` is true;
3. `happened_on` is today or earlier.

`last_interaction_at` is the latest `happened_on` among the participant's life events that count, or
null. Nothing else about `contacts` changes.

## Transitions

| Event | Effect on `last_interaction_at` |
| --- | --- |
| Creation | Moved forward for every participant when the event counts |
| Update (any field, including `user_was_there`) | Worked out again for the participants before and after |
| Deletion, restoration, merge, undo merge, import roll back | Worked out again, as today |
| A type's `updates_last_in_touch` changes | Worked out again for that type's participants, as today |
| The day of a future event arrives | Worked out again by the nightly job, for events that count |

No other entity changes. `life_event_types.updates_last_in_touch` keeps its meaning.
