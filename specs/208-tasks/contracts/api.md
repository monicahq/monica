# API and assistant contract: Tasks

Under `/api/v1/vaults/{vault}`, in `app/Http/Controllers/Api/Tasks`. Identifiers are uuids, except people, whose id is the one `GET /me` returns. A record of another vault or account is 404 in the address and 422 in the body, worded as one that does not exist.

| Method | Path | Tool | Answer |
| --- | --- | --- | --- |
| GET, QUERY | `tasks` | `list-tasks` | 200, `{data, meta}` |
| POST | `tasks` | `create-task` | 201 |
| GET, QUERY | `tasks/{task}` | `get-task` | 200 |
| PUT | `tasks/{task}` | `update-task` | 200; title, description, due day |
| DELETE | `tasks/{task}` | `delete-task` | 204 |
| PUT | `tasks/{task}/completion` | `complete-task` | 200 |
| PUT | `tasks/{task}/cancellation` | `cancel-task` | 200 |
| PUT | `tasks/{task}/reopening` | `reopen-task` | 200 |
| GET, QUERY | `tasks/{task}/assignees` | through `get-task` | 200 |
| POST | `tasks/{task}/assignees` | `assign-task` | 200, adds `assignees` |
| PUT | `tasks/{task}/assignees` | `set-task-assignees` | 200, replaces them |
| DELETE | `tasks/{task}/assignees/{user}` | `unassign-task` | 204 |
| GET, QUERY | `tasks/{task}/links` | through `get-task` | 200 |
| POST | `tasks/{task}/links` | `link-task` | 201; `type`, `id` |
| DELETE | `tasks/{task}/links/{link}` | `unlink-task` | 204 |
| GET, QUERY | `task-link-kinds` | the enum of `link-task` | 200, `[{type, label}]` the account has |
| GET, QUERY | `tasks/{task}/relationships` | `list-task-relationships` | 200, `{data, meta}` |
| POST | `tasks/{task}/relationships` | `create-task-relationship` | 201; `type`, `related_task` |
| DELETE | `tasks/{task}/relationships/{relationship}` | `delete-task-relationship` | 204 |
| GET, QUERY | `tasks/{task}/reminders` | `list-task-reminders` | 200, `{data, meta}` |
| POST | `tasks/{task}/reminders` | `create-task-reminder` | 201 |
| GET, QUERY | `tasks/{task}/reminders/{reminder}` | through the list | 200 |
| PUT | `tasks/{task}/reminders/{reminder}` | `update-task-reminder` | 200 |
| DELETE | `tasks/{task}/reminders/{reminder}` | `delete-task-reminder` | 204, to the trash like any reminder |
| PUT | `tasks/{task}/reminder-occurrences/{occurrence}/answer` | `answer-task-reminder-occurrence` | 200 |
| PUT | `reminders/{reminder}/task-generation` | `set-reminder-task-generation` | 200; `requires_action`, `assignees` |

## Task

`type` is `task`, `id` the uuid, `links.self` its address. `attributes`: `title`, `description`, `status`, `due_date`, `is_overdue`, `is_blocked`, `assignees` (`{id, name}`), `links` (`{id, type, record: {id, name}}`), `relationships` (`{id, type, task: {id, title, status}}`, type as seen from this task), `generated_from` (`{reminder, date}` or null), `created_by`, `completed_by`, `cancelled_by` (`{id, name}`, or null once the person has no access), `completed_at`, `cancelled_at`, `created_at`, `updated_at`. Lists are empty arrays, never null.

Creation takes `title` (required), `description`, `due_date`, `assignees` (ids) and `links` (`{type, id}`).

## Filters of `tasks`

| Parameter | Value |
| --- | --- |
| `status`, `overdue`, `blocked`, `unassigned`, `has_due_date` | a status, or a boolean |
| `link_type`, `link_id`, `contact`, `note` | a kind; an id, which needs `link_type`; the two shortcuts |
| `assignee`, `created_by`, `completed_by` | a person's id, or `me` |
| `due_on`, `due_before`, `due_after`, `completed_before`, `completed_after` | a day, excluded for before and after, in the reader's time zone |
| `reminder`, `related_to`, `search` | a reminder; a task, whatever the relationship; words of the title or description |
| `sort` | `due_date` (default), `created_at`, `updated_at`, `completed_at`, `title`, with `-` to reverse |

## Changes to what exists

A reminder gains `task` beside `contact`, `entity` and `group`, `requires_action`, `task_assignees`, `recipients` and `notifies_assignees`. The vault's reminder lists accept `about=task`. A vault gains `open_task_count`.
