# Data model: Getting started checklist

## `getting_started_completions`

| Column | Type | Note |
| --- | --- | --- |
| `id` | big integer | |
| `user_id` | foreign key to `users` | Deleted with the person |
| `step` | string | A value of `GettingStartedStepEnum` |
| `completed_at` | datetime | When the action was saved, or when R4 found the proof |

Unique on `user_id`, `step`. Rows are never updated, and only leave with the person. No `created_at` or `updated_at`: `completed_at` says it.

## `users`

| Column | Type | Default | New person |
| --- | --- | --- | --- |
| `shows_getting_started_guide` | boolean | `false` | `true`, set by `CreateUser` |
| `is_getting_started_guide_minimized` | boolean, nullable | `null` | `null`: never chosen, so the width of the screen decides |
| `shows_vault_list` (existing) | boolean | `true`, unchanged | `false`, set by `CreateUser` |

## `GettingStartedStepEnum`

In display order. The value is stored and public, so it never changes.

| Value | Section |
| --- | --- |
| `first_contact` | Discover Monica |
| `first_relationship` | Discover Monica |
| `first_life_event` | Discover Monica |
| `first_keep_in_touch` | Discover Monica |
| `first_manual_reminder` | Discover Monica |
| `first_knowledge_note` | Discover Monica |
| `custom_life_event_type` | Make Monica yours |
| `custom_contact_template` | Make Monica yours |

## States of the guide

| From | Action | To |
| --- | --- | --- |
| Expanded | Minimize | Minimized |
| Minimized | Expand | Expanded |
| Expanded | Close | Hidden, minimization kept |
| Hidden | Switch on in Preferences or the API | As it was, with proven steps completed |
