# Implementation Plan: Tasks

**Branch**: `2027-01-01-tasks` | **Date**: 2027-01-01 | **Spec**: [spec.md](./spec.md)

## Summary

A task is a record of a vault, with assignments, links to records, relationships to other tasks and reminders, all reached through the API and 22 assistant tools. Most of the work is plugging into what exists: the reminder pipeline delivers and silences a task's reminders, and a new job next to it turns due dates into tasks. Decisions: [research.md](./research.md). Schema: [data-model.md](./data-model.md). Addresses and tools: [contracts/api.md](./contracts/api.md).

## Technical Context

| | |
| --- | --- |
| Stack | PHP 8.4, Laravel, Sanctum, Laravel MCP; no new dependency, no asset |
| Storage | seven new tables, two columns on `reminders` |
| Testing | PHPUnit on SQLite, MySQL, MariaDB and PostgreSQL |
| Performance | a filtered page of a 10,000 task vault under one second, with a fixed number of queries whatever the page size |
| Constraints | assistant tool list under 201,000 bytes (R10); no screen; titles in no log (R9) |

## Constitution Check

| Principle | How it is met |
| --- | --- |
| I. Actions | every write is an action; API controllers only validate and translate refusals; tools mirror the controllers |
| II. Simplicity | an enum instead of a contract and a trait (R1); reminders silenced by the existing actions (R8); one cleanup job (R3) |
| III. Tests | each action, job, helper, controller and model rule; loops, double generation and round trip named below |
| IV. Laravel | `up()` only migrations, inline validation, route names as the neighbours write them |
| V. Localized | refusals through `__()`; `monica:localize` in every locale |
| VI. Nothing changes | existing reminders generate nothing until asked; switching it on ignores past dates (R5) |
| VII. Stable core | Task is the twenty seventh concept, amended in this pull request |
| VIII. Nothing disappears | links return with a restored record; a task's reminders are silenced with a reason and come back |
| IX. Accessible | no new screen; the changed reminder rows keep their markup |
| X. API | the contract is the feature; answering a task's reminder, which the web offers, has its address too |
| XI. Short | `quickstart.md` omitted, the spec's independent tests carry it; only `spec.md` passes its cap |
| XII. Portable | export, import and round trip ship in the same step as what they carry; the known gap is declared |

Gates pass before and after design. Nothing to justify.

## Project Structure

```text
app/Models/                 Task, TaskAssignment, TaskLink, TaskRelationship, TaskGeneration; Reminder, ReminderOccurrence, Vault
app/Enums/                  TaskStatusEnum, TaskRelationshipTypeEnum, TaskLinkKindEnum; the two reminder reasons, UserActionEnum
app/Helpers/                VaultPeople (R2), TaskFilters (the query behind the list); IntegrationPayload keeps the task ids
app/Actions/                CreateTask, UpdateTask, DestroyTask, CompleteTask, CancelTask, ReopenTask,
                            AssignTask, UnassignTask, SetTaskAssignees, LinkTaskToRecord, UnlinkTaskFromRecord,
                            CreateTaskRelationship, DestroyTaskRelationship, SetReminderTaskGeneration,
                            GenerateTaskFromReminder, RemovePersonFromVaultTasks, EraseReminders (R8)
  changed                   CreateManualReminder, UpdateReminder, DestroyReminder, RestoreReminder, DeactivateReminders,
                            ReactivateReminders, NotifyReminderOccurrence, DeliverNotifications, DestroyTrashItem,
                            MergeContacts, UndoContactMerge, WriteAccountExport, ReadMonicaFile, WritesMonicaItems,
                            WriteAccountImportItem, RollBackAccountImport
app/Jobs/                   GenerateTasksFromReminders (every five minutes), PurgeOrphanedTaskLinks (daily)
app/Http/Controllers/Api/Tasks/    one controller per address group of the contract
app/Http/Resources/         TaskResource, TaskLinkResource, TaskRelationshipResource; ReminderResource,
                            ReminderOccurrenceResource, VaultResource
app/Mcp/                    22 tools; MirrorsAnApiCapability (lookups), MonicaServer (registration, paging wording),
                            RecordedCallTool (R9); shortened descriptions across Tools
app/ViewModels/Vaults/      VaultsViewModel (open task count), ReminderRow, ReminderViewModel, VaultDeadlines and the
                            sent and history lists (R12), with their reminder templates where a link becomes optional
database/migrations, database/factories, routes/api.php, routes/console.php
resources/docs/api, resources/docs/api-changelog, docs/portal, changelog, lang
```

## Order of work

Everything ships in one pull request, #8652. Each step leaves the branch green. API pages come with their routes. The guide, What's new entry, translations and `definition-of-done` come once, at the end.

1. **Room in the tool list** (R10). Shorten descriptions until the ordinary list is at most 187,000 bytes, with no name, parameter or rule changed. If that fails, stop and ask the maintainer.
2. **Tasks, assignees, links and relationships** (US1, US2, US5, US7). Schema, models, `VaultPeople`, actions, API, 16 tools, contact merge, link purge, open task count, export and import. `RemovePersonFromVaultTasks` covers assignments.
3. **Reminders about a task** (US3). Recipients, `TaskClosed`, `EraseReminders`, existing reminder screens, CalDAV, 5 tools, their export and import.
4. **Tasks from reminders** (US4, FR-022). Setting, job, generation records, sensitive tasks, last tool, their export and import. `RemovePersonFromVaultTasks` covers reminders.

US6 is proven again at each of steps 2, 3 and 4.

## Tests that decide

| Risk | Test |
| --- | --- |
| A loop slips in | indirect loop, `blocked_by` loop, and two real connections closing it at once on MySQL and PostgreSQL |
| A task generated twice | job run twice, task deleted then rerun, reminder rescheduled the same day, import the same day |
| Past dates generated | a reminder with unanswered old dates switched on generates none of them |
| A date answered before its hour | the task is still generated |
| A closed task still notifies | completed while a notification waits for quiet hours; reopened after a missed date |
| A hidden record leaks | trashed contact, groups switched off, sensitive reminder, also after that reminder is deleted |
| A title leaks | account activity and integration history read after every operation |
| A merge duplicates a link | both contacts linked to one task, merged, then undone |
| Slow lists | query count equal for 1 and 50 tasks; 10,000 tasks timed once by hand |

## Risks

- Step 1 asks for about a tenth less prose in tools already shortened once. Its review compares each rule before and after.
- Existing reminder readers assume three kinds of record (R12). Step 3 lists every `remindable` reader with `rg` and tests a task in each screen.
- An actionable reminder leaves two things to close, the date and the task (FR-023). That is the specification's choice; changing it later only adds a call in `CompleteTask`.
