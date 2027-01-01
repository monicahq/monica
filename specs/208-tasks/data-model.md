# Data model: Tasks

Every table has `id` and, unless said otherwise, timestamps. Foreign keys to `users` that record history are nullable and become null when the person is deleted. Every column carries a `comment()`.

## New tables

| Table | Columns | Keys and indexes |
| --- | --- | --- |
| `tasks` | `uuid` unique; `account_id`, `vault_id`, cascade; `title` string 255; `description` text, null; `status` string 32, default `pending`; `due_date` date, null; `created_by_user_id`; `completed_by_user_id`, `completed_at`; `cancelled_by_user_id`, `cancelled_at`; `is_sensitive` boolean, default false (R6) | (`vault_id`, `status`, `due_date`), (`vault_id`, `completed_at`) |
| `task_assignments` | `task_id`, `user_id`, cascade; `assigned_by_user_id` | unique (`task_id`, `user_id`), index (`user_id`, `task_id`) |
| `task_links` | `uuid` unique; `task_id`, cascade; `linkable_type`, `linkable_id`, a morph without foreign key; `created_by_user_id` | unique (`task_id`, `linkable_type`, `linkable_id`), index (`linkable_type`, `linkable_id`) |
| `task_relationships` | `uuid` unique; `task_id`, `related_task_id`, cascade; `type` string 32; `created_by_user_id` | unique (`task_id`, `related_task_id`, `type`), index (`related_task_id`, `type`, `task_id`) |
| `task_generations` | `reminder_id`, cascade; `task_id`, null on delete; `local_date` date | unique (`reminder_id`, `local_date`), index (`task_id`) |
| `reminder_recipients` | `reminder_id`, `user_id`, cascade | unique pair |
| `reminder_task_assignees` | `reminder_id`, `user_id`, cascade | unique pair |

The brief's (`vault_id`, `status`) index is left out: it is a prefix of (`vault_id`, `status`, `due_date`).

## `reminders` gains

| Column | Rule |
| --- | --- |
| `requires_action_from` timestamp, null, indexed | null means the reminder generates no task; otherwise only dates falling due from that moment do (R5) |
| `notifies_assignees` boolean, default false | only read when the reminder is about a task |

`remindable_type` accepts `Task`. `ReminderInactiveReasonEnum` and `ReminderOccurrenceCancelledReasonEnum` gain `TaskClosed`, reversible.

## Enums

| Enum | Cases |
| --- | --- |
| `TaskStatusEnum` | `pending`, `completed`, `cancelled` |
| `TaskRelationshipTypeEnum` | stored: `relates_to`, `blocks`; `blocked_by` is accepted and returned, never stored |
| `TaskLinkKindEnum` | `contact`, `entity`, `group`, `life_event`, `possession`, `note`, `list`, each naming its model, its label and whether the account has it (groups behind their flag) |

## Invariants

| Rule | Kept by |
| --- | --- |
| A move between statuses happens once | an update conditioned on the current status, so the second of two requests changes nothing |
| `relates_to` is stored once | the smaller task id always goes in `task_id` |
| `blocks` has no loop | the vault row is locked, the edge inserted, then the graph walked; a loop rolls back (R4) |
| One task per reminder and day | the unique pair of `task_generations`, inserted before the task in one transaction |
| An assignee has access to the vault | `VaultPeople`, asked by every action that names a person (R2) |
| A link stays in its vault | the action looks the record up by kind, identifier and `vault_id` together |

## Status

| From | complete | cancel | reopen |
| --- | --- | --- | --- |
| pending | completed, person and moment written | cancelled, person and moment written | refused |
| completed | unchanged | refused | pending, both cleared |
| cancelled | refused | unchanged | pending, both cleared |
