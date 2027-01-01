---

description: "Task list for tasks"
---

# Tasks: Tasks

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md)

**Tests**: required by principle III, in the layer that owns each rule (`.claude/rules/testing.md`). Each test is written before the code it proves. In every action test, another account's record is not found and the log is asserted without a title (research R9).

**Pull requests**: Phase 1 is the first, Phases 2 to 8 the second, Phases 9 and 10 the third, Phases 11 and 12 the fourth. Each starts from an up to date `main`.

## Phase 1: Setup, room in the tool list (first pull request)

- [ ] T001 Lower `ORDINARY_LIST_CAP` to 187,000 and see it fail, in tests/Feature/Mcp/McpToolListSizeTest.php
- [ ] T002 Write "From list-x." for "The id from list-x." in every parameter (research R10) in app/Mcp/Tools/*.php
- [ ] T003 Say once how `page` and `per_page` work in app/Mcp/Servers/MonicaServer.php, and drop their descriptions in app/Mcp/Tools/*.php
- [ ] T004 Shorten the longest tool and parameter descriptions until T001 passes, keeping every name, type, accepted value, refusal and side effect, in app/Mcp/Tools/*.php; if it cannot pass, stop and ask the maintainer
- [ ] T005 Compare the tool list before and after: only `description` values differ, and each rule removed from one is still stated somewhere, in app/Mcp/Tools/*.php
- [ ] T006 Run the definition-of-done skill over the branch, then open the first pull request

**Checkpoint**: the ordinary list is at most 187,000 bytes. T001 stays at that cap until T013 raises it back.

## Phase 2: Foundational (second pull request starts)

- [ ] T007 [P] Create `TaskStatusEnum`, `TaskRelationshipTypeEnum` and `TaskLinkKindEnum` (data-model.md Enums, research R1), with a test of the kinds an account has when groups are off, in app/Enums/ and tests/Unit/Enums/TaskLinkKindEnumTest.php
- [ ] T008 Create the tables of data-model.md `tasks` (every column but `tasks.is_sensitive`), `task_assignments`, `task_links` and `task_relationships`, one migration each, with the migrations skill in database/migrations/
- [ ] T009 Create `Task`, `TaskAssignment`, `TaskLink`, `TaskRelationship` and their factories with the models skill; `Task` gives its title as `name` (research R12), in app/Models/ and database/factories/
- [ ] T010 [P] Test and create `VaultPeople`: the people with access to a vault, and whether one has it (research R2), in app/Helpers/VaultPeople.php and tests/Unit/Helpers/VaultPeopleTest.php
- [ ] T011 [P] Add the task cases of research R9, naming no task, in app/Enums/UserActionEnum.php
- [ ] T012 [P] Test and return no label for a task, and keep the `task`, `link` and `related_task` identifiers, in app/Mcp/Servers/RecordedCallTool.php, app/Helpers/IntegrationPayload.php and tests/Feature/Mcp/IntegrationCallRecordingTest.php
- [ ] T013 [P] Restore `ORDINARY_LIST_CAP` to 201,000 and add the `task` lookup in tests/Feature/Mcp/McpToolListSizeTest.php and app/Mcp/Tools/MirrorsAnApiCapability.php

**Checkpoint**: the schema exists and no log can hold a title.

## Phase 3: User Story 1, keep a task and finish it (P1) MVP

**Independent Test**: `php artisan test --filter='CreateTask|UpdateTask|CompleteTask|CancelTask|ReopenTask|DestroyTask|Api.Tasks.Task'` passes; a task is created, listed, completed and reopened through the API, then through an assistant, with the same answers.

- [ ] T014 [P] [US1] Test `CreateTask`: data-model.md `tasks.title`, `tasks.description` (at most `KnowledgeNote::MAX_BODY_LENGTH`) and `tasks.due_date`, a past day accepted, author assigned by default, nobody with an empty list, nothing written when one assignee is refused, in tests/Unit/Actions/CreateTaskTest.php
- [ ] T015 [US1] Create `CreateTask`, leaving links to T027, in app/Actions/CreateTask.php
- [ ] T016 [P] [US1] Test every cell of data-model.md Status against `tasks.status`, `tasks.completed_at`, `tasks.completed_by_user_id`, `tasks.cancelled_at` and `tasks.cancelled_by_user_id`, and that no life event is created, in tests/Unit/Actions/CompleteTaskTest.php, CancelTaskTest.php and ReopenTaskTest.php
- [ ] T017 [US1] Create `CompleteTask`, `CancelTask` and `ReopenTask`, each an update conditioned on the current status, in app/Actions/
- [ ] T018 [P] [US1] Test and create `UpdateTask` (title, description and due day only) and `DestroyTask` (permanent, linked records and related tasks kept) in app/Actions/ and tests/Unit/Actions/
- [ ] T019 [P] [US1] Test overdue on both sides of midnight in the reader's time zone, and the person hidden once without access, in tests/Unit/Models/TaskTest.php, and add both in app/Models/Task.php
- [ ] T020 [P] [US1] Test and create `TaskFilters` for the status, overdue, people, day, search and sort parameters of contracts/api.md, undated last and id as tie break, in app/Helpers/TaskFilters.php and tests/Unit/Helpers/TaskFiltersTest.php
- [ ] T021 [US1] Create `TaskResource` (contracts/api.md Task) in app/Http/Resources/TaskResource.php
- [ ] T022 [US1] Test and create `TaskController`, `TaskCompletionController`, `TaskCancellationController` and `TaskReopeningController`, with their routes, in app/Http/Controllers/Api/Tasks/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [ ] T023 [US1] Create and register the list, get, create, update, delete, complete, cancel and reopen tools of contracts/api.md in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T024 [P] [US1] Test and count the vault's pending tasks in `withCardValues()`, in app/Models/Vault.php, app/ViewModels/Vaults/VaultsViewModel.php (replacing the constant zero), app/Http/Resources/VaultResource.php and their tests

## Phase 4: User Story 2, attach a task to what it concerns (P1)

**Independent Test**: `php artisan test --filter='LinkTask|UnlinkTask|TaskLink|MergeContacts|UndoContactMerge|PurgeOrphanedTaskLinks'` passes; one task linked to a record of each kind is found from each.

- [ ] T025 [P] [US2] Test `LinkTaskToRecord` and `UnlinkTaskFromRecord`: each kind accepted, another vault, a trashed record, an unknown kind and a duplicate refused, groups refused when off, data-model.md `task_links.linkable_type` holding the morph class, in tests/Unit/Actions/LinkTaskToRecordTest.php and UnlinkTaskFromRecordTest.php
- [ ] T026 [US2] Create both actions in app/Actions/LinkTaskToRecord.php and app/Actions/UnlinkTaskFromRecord.php
- [ ] T027 [US2] Accept links at creation, all or nothing, in app/Actions/CreateTask.php and tests/Unit/Actions/CreateTaskTest.php
- [ ] T028 [US2] Show only links whose record is present and available, loading every kind without one query per task, in app/Models/Task.php, app/Http/Resources/TaskLinkResource.php and TaskResource.php; test a trashed then restored contact in tests/Unit/Models/TaskTest.php
- [ ] T029 [P] [US2] Add `link_type`, `link_id`, `contact` and `note` in app/Helpers/TaskFilters.php and tests/Unit/Helpers/TaskFiltersTest.php
- [ ] T030 [US2] Test and create `TaskLinkController` and `TaskLinkKindController`, with their routes, in app/Http/Controllers/Api/Tasks/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [ ] T031 [US2] Create and register `link-task` and `unlink-task` in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T032 [P] [US2] Test and move links with a merge, dropping duplicates, and put them back when undone, through two new ledger kinds, in app/Actions/MergeContacts.php, app/Actions/UndoContactMerge.php and their tests
- [ ] T033 [P] [US2] Test and create the daily `PurgeOrphanedTaskLinks` (a trashed record keeps its link; a possession deleted with its type and a note deleted with its folder lose theirs) in app/Jobs/PurgeOrphanedTaskLinks.php, routes/console.php and tests/Unit/Jobs/PurgeOrphanedTaskLinksTest.php

## Phase 5: User Story 5, say what comes first (P2)

**Independent Test**: `php artisan test --filter='TaskRelationship'` passes; a chain of three tasks completed in order reads blocked as the spec says at each step.

- [ ] T034 [P] [US5] Test `CreateTaskRelationship` and `DestroyTaskRelationship`: `blocked_by` stored as `blocks`, data-model.md `task_relationships.type` and the order of `task_relationships.task_id`, repetition harmless, itself and another vault refused, direct and indirect loops refused with nothing left behind, `relates_to` never a loop, in tests/Unit/Actions/CreateTaskRelationshipTest.php and DestroyTaskRelationshipTest.php
- [ ] T035 [US5] Create both actions, locking the vault, inserting, then walking (research R4), in app/Actions/CreateTaskRelationship.php and app/Actions/DestroyTaskRelationship.php
- [ ] T036 [US5] Test and read blocked from the direct prerequisites in the list query, add `blocked` and `related_to`, in app/Models/Task.php, app/Helpers/TaskFilters.php and their tests
- [ ] T037 [US5] Test and create `TaskRelationshipController` and `TaskRelationshipResource` (type seen from the task asked), with their routes, in app/Http/Controllers/Api/Tasks/, app/Http/Resources/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [ ] T038 [US5] Create and register the three relationship tools in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T039 [US5] Check research R4 with two real connections closing one loop 100 times on MySQL and PostgreSQL, from a throwaway script outside the repository; report the result in the pull request

## Phase 6: User Story 7, ready for shared vaults (P3)

**Independent Test**: `php artisan test --filter='AssignTask|UnassignTask|SetTaskAssignees|RemovePersonFromVaultTasks|TaskAssignee'` passes, two eligible people being simulated by a test double of `VaultPeople`.

- [ ] T040 [P] [US7] Test `AssignTask`, `UnassignTask` and `SetTaskAssignees`: any status, repetition harmless, data-model.md `task_assignments.assigned_by_user_id` kept, all refused when one is, in tests/Unit/Actions/
- [ ] T041 [US7] Create the three actions in app/Actions/
- [ ] T042 [US7] Test and create `TaskAssigneeController` with its four routes, in app/Http/Controllers/Api/Tasks/TaskAssigneeController.php, routes/api.php and tests/Feature/Controllers/Api/Tasks/TaskAssigneeControllerTest.php
- [ ] T043 [US7] Create and register `assign-task`, `unassign-task` and `set-task-assignees` in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T044 [US7] Test and create `RemovePersonFromVaultTasks`: closed tasks included, tasks, history and other vaults untouched, nobody reassigned, in app/Actions/RemovePersonFromVaultTasks.php and tests/Unit/Actions/RemovePersonFromVaultTasksTest.php
- [ ] T045 [P] [US7] Test that deleting a person keeps a surviving task and empties the history columns of data-model.md `tasks.created_by_user_id`, `task_links.created_by_user_id` and `task_relationships.created_by_user_id`, in tests/Unit/Models/TaskTest.php

## Phase 7: User Story 6, take tasks along (P2)

**Independent Test**: `php artisan test --filter='AccountTransferRoundTrip|WriteAccountExport|RollBackAccountImport'` passes with every status, kind of link and relationship.

- [ ] T046 [P] [US6] Extend the round trip with tasks, history, dates, assignees, links and relationships in tests/Unit/Actions/AccountTransferRoundTripTest.php
- [ ] T047 [US6] Write tasks in each vault, the exporting owner marked as such (research R11), in app/Actions/WriteAccountExport.php
- [ ] T048 [US6] Read tasks, then `task_link` and `task_relationship` as items of their own so each omission is reported, in app/Actions/ReadMonicaFile.php
- [ ] T049 [US6] Write the three kinds after every record they point at, give the owner's part to the importing owner, and add the reasons for a missing record, person or a loop, in app/Actions/WritesMonicaItems.php, app/Actions/WriteAccountImportItem.php and app/Enums/AccountImportReasonEnum.php
- [ ] T050 [US6] Test and remove imported tasks when an import is undone in app/Actions/RollBackAccountImport.php and tests/Unit/Actions/RollBackAccountImportTest.php

## Phase 8: Deliver the second pull request

- [ ] T051 [P] Document the endpoints, filters and refusals with the api-docs-writer skill in resources/docs/api/49-tasks.php and resources/docs/api-changelog/
- [ ] T052 [P] Write the guide page (what a task is, no screen yet, what an export leaves out) and the glossary entry with the writer skill in docs/portal/en/
- [ ] T053 [P] Write the What's new entry with the changelog skill in changelog/
- [ ] T054 [P] Assert the same number of queries for 1 and 50 tasks in tests/Feature/Controllers/Api/Tasks/TaskControllerTest.php, and time a filtered page of 10,000 tasks once (SC-002)
- [ ] T055 Translate every new string and page with the translations skill in lang/*.json and docs/portal/
- [ ] T056 Run the definition-of-done skill, then open the second pull request

## Phase 9: User Story 3, be reminded about a task (P2, third pull request starts)

**Independent Test**: `php artisan test --filter='Reminder|DeliverDueNotifications|Notification'` passes; a task completed between two reminders, then reopened, sends only what is still ahead.

- [ ] T057 [US3] Create data-model.md `reminder_recipients` and `reminders.notifies_assignees`, and add `TaskClosed` to both reason enums, reversible, in database/migrations/ and app/Enums/
- [ ] T058 [US3] Accept a task as the record of a reminder, and refuse one on a closed task, in app/Models/Reminder.php, app/Models/Task.php, app/Actions/CreateManualReminder.php and tests/Unit/Actions/CreateManualReminderTest.php
- [ ] T059 [P] [US3] Use the three log cases of a task's reminder (research R9) in app/Enums/UserActionEnum.php, app/Actions/CreateManualReminder.php, UpdateReminder.php, DestroyReminder.php, RestoreReminder.php and their tests
- [ ] T060 [US3] Test and silence on completion and cancellation, revive on reopening, and keep a restored reminder silent while its task is closed (research R8), in app/Actions/CompleteTask.php, CancelTask.php, ReopenTask.php, DeactivateReminders.php, ReactivateReminders.php, RestoreReminder.php and their tests
- [ ] T061 [US3] Test and notify each recipient, the author by default, people and current assignees once each, in app/Actions/NotifyReminderOccurrence.php and tests/Unit/Actions/NotifyReminderOccurrenceTest.php
- [ ] T062 [US3] Test and check again, when sending, that the task is pending and the recipient still has access and is still named or assigned, in app/Models/ReminderOccurrence.php, app/Actions/DeliverNotifications.php and their tests
- [ ] T063 [US3] Extract `EraseReminders` from `DestroyTrashItem` and `RollBackAccountImport` with no change in behaviour, then call it from `DestroyTask`, in app/Actions/ and their tests
- [ ] T064 [US3] Test and create `TaskReminderController` and `TaskReminderOccurrenceAnswerController`, with their routes, in app/Http/Controllers/Api/Tasks/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [ ] T065 [US3] Add `task`, `recipients`, `notifies_assignees` and `about=task` in app/Http/Resources/ReminderResource.php, ReminderOccurrenceResource.php, app/Http/Controllers/Api/VaultReminderController.php, VaultReminderOccurrenceController.php and their tests
- [ ] T066 [US3] Create and register the five reminder tools of a task in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T067 [US3] List every reader with `rg remindable app resources`, then test and name a task without a link in each (research R12), in app/ViewModels/Vaults/, resources/views/app/vaults/reminders/, app/Helpers/TrashItem.php and VaultTrash.php
- [ ] T068 [P] [US3] Test a task's reminder in the CalDAV list of deadlines, and no task elsewhere, in tests/Unit/Http/Dav/
- [ ] T069 [US3] Abandon the person's unsent notifications and remove them from recipients in app/Actions/RemovePersonFromVaultTasks.php and its test
- [ ] T070 [US3] Carry a task's reminders inside the task, recipients included, both ways, in app/Actions/WriteAccountExport.php, ReadMonicaFile.php, WritesMonicaItems.php and tests/Unit/Actions/AccountTransferRoundTripTest.php

## Phase 10: Deliver the third pull request

- [ ] T071 [P] Update the API pages (tasks, reminders), its changelog and the guide's reminder pages in resources/docs/ and docs/portal/en/5-reminders-and-notifications/
- [ ] T072 [P] Write the What's new entry in changelog/
- [ ] T073 Inspect the vault's reminder screens holding a task's reminder (upcoming, sent, history, detail, trash) with the take-screenshot skill, and attach them to the pull request
- [ ] T074 Translate in lang/*.json and docs/portal/, run the definition-of-done skill, then open the third pull request

## Phase 11: User Story 4, let a reminder create the task (P2, fourth pull request starts)

**Independent Test**: `php artisan test --filter='TaskGeneration|GenerateTask'` passes; three months of a monthly reminder with every channel off give exactly three tasks.

- [ ] T075 [US4] Create data-model.md `task_generations` and `reminder_task_assignees`, add `reminders.requires_action_from` and `tasks.is_sensitive`, with `TaskGeneration` and its factory, in database/migrations/, app/Models/ and database/factories/
- [ ] T076 [P] [US4] Test and create `SetReminderTaskGeneration`: off by default, refused on a task's reminder, past dates ignored once switched on, assignees checked, in app/Actions/SetReminderTaskGeneration.php and tests/Unit/Actions/SetReminderTaskGenerationTest.php
- [ ] T077 [P] [US4] Test `GenerateTaskFromReminder`: name, day, link, no creator, people without access left out, a second call the same day harmless, a deleted task not recreated, sensitivity marked, in tests/Unit/Actions/GenerateTaskFromReminderTest.php
- [ ] T078 [US4] Create `GenerateTaskFromReminder`, recording the day before the task in one transaction, in app/Actions/GenerateTaskFromReminder.php
- [ ] T079 [US4] Test and create `GenerateTasksFromReminders`: a date answered early or never notified still generates, a cancelled one or a deleted vault does not, a late run keeps the original day, one failure does not stop the others (research R5), in app/Jobs/GenerateTasksFromReminders.php, routes/console.php and tests/Unit/Jobs/GenerateTasksFromRemindersTest.php
- [ ] T080 [US4] Test and hide sensitive tasks from every list, address, count, relationship and filter without access, also once their reminder is deleted (research R6), in app/Models/Task.php, app/Models/Vault.php, app/Http/Controllers/Api/Tasks/ and tests/Feature/Mcp/McpSensitiveFieldsTest.php
- [ ] T081 [US4] Test and create `ReminderTaskGenerationController` and its route, and add `generated_from`, `requires_action`, `task_assignees` and the `reminder` filter, in app/Http/Controllers/Api/, app/Http/Resources/, app/Helpers/TaskFilters.php, routes/api.php and their tests
- [ ] T082 [US4] Create and register `set-reminder-task-generation` in app/Mcp/Tools/SetReminderTaskGeneration.php, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T083 [P] [US4] Test that saving a contact, group or entity reminder on the web keeps the setting in tests/Feature/Controllers/App/Vaults/
- [ ] T084 [US4] Remove the person from the assignees of future tasks in app/Actions/RemovePersonFromVaultTasks.php and its test
- [ ] T085 [US4] Carry the setting, its assignees, the days generated and each task's origin both ways, and prove that an import the same day adds no task, in app/Actions/WriteAccountExport.php, ReadMonicaFile.php, WritesMonicaItems.php and tests/Unit/Actions/AccountTransferRoundTripTest.php

## Phase 12: Deliver the fourth pull request

- [ ] T086 [P] Update the API pages, its changelog and the guide (a reminder that creates tasks, and that the date and the task are closed separately) in resources/docs/ and docs/portal/en/
- [ ] T087 [P] Write the What's new entry in changelog/
- [ ] T088 Run the generation 100 times in parallel on MySQL and PostgreSQL from a throwaway script (SC-003) and report the result in the pull request
- [ ] T089 Translate in lang/*.json and docs/portal/, run the definition-of-done skill, then open the fourth pull request

## Dependencies

- Phase 1 blocks every phase that adds a tool. Phase 2 blocks every story.
- US1 comes first. US2, US5 and US7 need only US1, and are independent of each other. US6 needs the three.
- US3 needs the second pull request merged. US4 needs US3, for the recipients and the reminder resources it extends.
- Tasks writing the same file run in number order, above all `TaskFilters`, `Task`, `MonicaServer`, `McpCatalogueTest` and `routes/api.php`.

## Parallel examples

- Phase 2: T007, T010, T011 and T012 together, then T013.
- US1: T014, T016, T018 and T020 together. US2: T025, T032 and T033 together.
- US2, US5 and US7 by three people, joining at T046.
- US4: T076 and T077 together.

## Implementation strategy

The MVP is Phases 1 to 3, a task kept and finished, but it does not ship alone: principle XII wants the export in the same pull request, so the first release is Phase 8. The third and fourth pull requests each add one story and can wait.
