---

description: "Task list for tasks"
---

# Tasks: Tasks

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md)

**Tests**: required by principle III, in the layer that owns each rule (`.claude/rules/testing.md`). Each test is written before the code it proves. In every action test, another account's record is not found and the log is asserted without a title (research R9).

**Pull request**: everything ships in one, #8652, on the branch `2027-01-01-tasks`. Each phase ends with its tests green and its own commits. A route gets its API page in the phase that adds it, since `ApiDocsViewModelTest` fails without one.

## Phase 1: Setup, room in the tool list

- [X] T001 Lower `ORDINARY_LIST_CAP` to 187,000 and see it fail, in tests/Feature/Mcp/McpToolListSizeTest.php
- [X] T002 Write "From list-x." for "The id from list-x." in every parameter (research R10) in app/Mcp/Tools/*.php
- [X] T003 Say once how `page` and `per_page` work in app/Mcp/Servers/MonicaServer.php, and drop their descriptions in app/Mcp/Tools/*.php
- [X] T004 Shorten the longest tool and parameter descriptions until T001 passes, keeping every name, type, accepted value, refusal and side effect, in app/Mcp/Tools/*.php; if it cannot pass, stop and ask the maintainer
- [X] T005 Compare the tool list before and after: only `description` values differ, and each rule removed from one is still stated somewhere, in app/Mcp/Tools/*.php

**Checkpoint**: the ordinary list is at most 187,000 bytes. T001 stays at that cap until T012 raises it back.

## Phase 2: Foundational

- [X] T006 [P] Create `TaskStatusEnum`, `TaskRelationshipTypeEnum` and `TaskLinkKindEnum` (data-model.md Enums, research R1), with a test of the kinds an account has when groups are off, in app/Enums/ and tests/Unit/Enums/TaskLinkKindEnumTest.php
- [X] T007 Create the tables of data-model.md `tasks` (every column but `tasks.is_sensitive`), `task_assignments`, `task_links` and `task_relationships`, one migration each, with the migrations skill in database/migrations/
- [X] T008 Create `Task`, `TaskAssignment`, `TaskLink`, `TaskRelationship` and their factories with the models skill; `Task` gives its title as `name` (research R12), in app/Models/ and database/factories/
- [X] T009 [P] Test and create `VaultPeople`: the people with access to a vault, and whether one has it (research R2), in app/Helpers/VaultPeople.php and tests/Unit/Helpers/VaultPeopleTest.php
- [X] T010 [P] Add the task cases of research R9, naming no task, in app/Enums/UserActionEnum.php
- [X] T011 [P] Test and return no label for a task, and keep the `task`, `link` and `related_task` identifiers, in app/Mcp/Servers/RecordedCallTool.php, app/Helpers/IntegrationPayload.php and tests/Feature/Mcp/IntegrationCallRecordingTest.php
- [X] T012 [P] Restore `ORDINARY_LIST_CAP` to 201,000 and add the `task` lookup in tests/Feature/Mcp/McpToolListSizeTest.php and app/Mcp/Tools/MirrorsAnApiCapability.php

**Checkpoint**: the schema exists and no log can hold a title.

## Phase 3: User Story 1, keep a task and finish it (P1) MVP

**Independent Test**: `php artisan test --filter='CreateTask|UpdateTask|CompleteTask|CancelTask|ReopenTask|DestroyTask|Api.Tasks.Task'` passes; a task is created, listed, completed and reopened through the API, then through an assistant, with the same answers.

- [X] T013 [P] [US1] Test `CreateTask`: data-model.md `tasks.title`, `tasks.description` (at most `KnowledgeNote::MAX_BODY_LENGTH`) and `tasks.due_date`, a past day accepted, author assigned by default, nobody with an empty list, nothing written when one assignee is refused, in tests/Unit/Actions/CreateTaskTest.php
- [X] T014 [US1] Create `CreateTask`, leaving links to T026, in app/Actions/CreateTask.php
- [X] T015 [P] [US1] Test every cell of data-model.md Status against `tasks.status`, `tasks.completed_at`, `tasks.completed_by_user_id`, `tasks.cancelled_at` and `tasks.cancelled_by_user_id`, and that no life event is created, in tests/Unit/Actions/CompleteTaskTest.php, CancelTaskTest.php and ReopenTaskTest.php
- [X] T016 [US1] Create `CompleteTask`, `CancelTask` and `ReopenTask`, each an update conditioned on the current status, in app/Actions/
- [X] T017 [P] [US1] Test and create `UpdateTask` (title, description and due day only) and `DestroyTask` (permanent, linked records and related tasks kept) in app/Actions/ and tests/Unit/Actions/
- [X] T018 [P] [US1] Test overdue on both sides of midnight in the reader's time zone, and the person hidden once without access, in tests/Unit/Models/TaskTest.php, and add both in app/Models/Task.php
- [X] T019 [P] [US1] Test and create `TaskFilters` for the status, overdue, people, day, search and sort parameters of contracts/api.md, undated last and id as tie break, in app/Helpers/TaskFilters.php and tests/Unit/Helpers/TaskFiltersTest.php
- [X] T020 [US1] Create `TaskResource` (contracts/api.md Task) in app/Http/Resources/TaskResource.php
- [X] T021 [US1] Test and create `TaskController`, `TaskCompletionController`, `TaskCancellationController` and `TaskReopeningController`, with their routes, in app/Http/Controllers/Api/Tasks/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [X] T022 [US1] Create and register the list, get, create, update, delete, complete, cancel and reopen tools of contracts/api.md in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [X] T023 [P] [US1] Test and count the vault's pending tasks in `withCardValues()`, in app/Models/Vault.php, app/ViewModels/Vaults/VaultsViewModel.php (replacing the constant zero), app/Http/Resources/VaultResource.php and their tests

## Phase 4: User Story 2, attach a task to what it concerns (P1)

**Independent Test**: `php artisan test --filter='LinkTask|UnlinkTask|TaskLink|MergeContacts|UndoContactMerge|PurgeOrphanedTaskLinks'` passes; one task linked to a record of each kind is found from each.

- [X] T024 [P] [US2] Test `LinkTaskToRecord` and `UnlinkTaskFromRecord`: each kind accepted, another vault, a trashed record, an unknown kind and a duplicate refused, groups refused when off, data-model.md `task_links.linkable_type` holding the morph class, in tests/Unit/Actions/LinkTaskToRecordTest.php and UnlinkTaskFromRecordTest.php
- [X] T025 [US2] Create both actions in app/Actions/LinkTaskToRecord.php and app/Actions/UnlinkTaskFromRecord.php
- [X] T026 [US2] Accept links at creation, all or nothing, in app/Actions/CreateTask.php and tests/Unit/Actions/CreateTaskTest.php
- [X] T027 [US2] Show only links whose record is present and available, loading every kind without one query per task, in app/Models/Task.php, app/Http/Resources/TaskLinkResource.php and TaskResource.php; test a trashed then restored contact in tests/Unit/Models/TaskTest.php
- [X] T028 [P] [US2] Add `link_type`, `link_id`, `contact` and `note` in app/Helpers/TaskFilters.php and tests/Unit/Helpers/TaskFiltersTest.php
- [X] T029 [US2] Test and create `TaskLinkController` and `TaskLinkKindController`, with their routes, in app/Http/Controllers/Api/Tasks/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [X] T030 [US2] Create and register `link-task` and `unlink-task` in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [X] T031 [P] [US2] Test and move links with a merge, dropping duplicates, and put them back when undone, through two new ledger kinds, in app/Actions/MergeContacts.php, app/Actions/UndoContactMerge.php and their tests
- [X] T032 [P] [US2] Test and create the daily `PurgeOrphanedTaskLinks` (a trashed record keeps its link; a possession deleted with its type and a note deleted with its folder lose theirs) in app/Jobs/PurgeOrphanedTaskLinks.php, routes/console.php and tests/Unit/Jobs/PurgeOrphanedTaskLinksTest.php

## Phase 5: User Story 5, say what comes first (P2)

**Independent Test**: `php artisan test --filter='TaskRelationship'` passes; a chain of three tasks completed in order reads blocked as the spec says at each step.

- [X] T033 [P] [US5] Test `CreateTaskRelationship` and `DestroyTaskRelationship`: `blocked_by` stored as `blocks`, data-model.md `task_relationships.type` and the order of `task_relationships.task_id`, repetition harmless, itself and another vault refused, direct and indirect loops refused with nothing left behind, `relates_to` never a loop, in tests/Unit/Actions/CreateTaskRelationshipTest.php and DestroyTaskRelationshipTest.php
- [X] T034 [US5] Create both actions, locking the vault, inserting, then walking (research R4), in app/Actions/CreateTaskRelationship.php and app/Actions/DestroyTaskRelationship.php
- [X] T035 [US5] Test and read blocked from the direct prerequisites in the list query, add `blocked` and `related_to`, in app/Models/Task.php, app/Helpers/TaskFilters.php and their tests
- [X] T036 [US5] Test and create `TaskRelationshipController` and `TaskRelationshipResource` (type seen from the task asked), with their routes, in app/Http/Controllers/Api/Tasks/, app/Http/Resources/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [X] T037 [US5] Create and register the three relationship tools in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T038 [US5] Check research R4 with two real connections closing one loop 100 times on MySQL and PostgreSQL, from a throwaway script outside the repository; report the result in the pull request

## Phase 6: User Story 7, ready for shared vaults (P3)

**Independent Test**: `php artisan test --filter='AssignTask|UnassignTask|SetTaskAssignees|RemovePersonFromVaultTasks|TaskAssignee'` passes, two eligible people being simulated by a test double of `VaultPeople`.

- [X] T039 [P] [US7] Test `AssignTask`, `UnassignTask` and `SetTaskAssignees`: any status, repetition harmless, data-model.md `task_assignments.assigned_by_user_id` kept, all refused when one is, in tests/Unit/Actions/
- [X] T040 [US7] Create the three actions in app/Actions/
- [X] T041 [US7] Test and create `TaskAssigneeController` with its four routes, in app/Http/Controllers/Api/Tasks/TaskAssigneeController.php, routes/api.php and tests/Feature/Controllers/Api/Tasks/TaskAssigneeControllerTest.php
- [X] T042 [US7] Create and register `assign-task`, `unassign-task` and `set-task-assignees` in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [X] T043 [US7] Test and create `RemovePersonFromVaultTasks`: closed tasks included, tasks, history and other vaults untouched, nobody reassigned, in app/Actions/RemovePersonFromVaultTasks.php and tests/Unit/Actions/RemovePersonFromVaultTasksTest.php
- [X] T044 [P] [US7] Test that deleting a person keeps a surviving task and empties the history columns of data-model.md `tasks.created_by_user_id`, `task_links.created_by_user_id` and `task_relationships.created_by_user_id`, in tests/Unit/Models/TaskTest.php

## Phase 7: User Story 6, take tasks along (P2)

**Independent Test**: `php artisan test --filter='AccountTransferRoundTrip|WriteAccountExport|RollBackAccountImport'` passes with every status, kind of link and relationship.

- [X] T045 [P] [US6] Extend the round trip with tasks, history, dates, assignees, links and relationships in tests/Unit/Actions/AccountTransferRoundTripTest.php
- [X] T046 [US6] Write tasks in each vault, the exporting owner marked as such (research R11), in app/Actions/WriteAccountExport.php
- [X] T047 [US6] Read tasks, then `task_link` and `task_relationship` as items of their own so each omission is reported, in app/Actions/ReadMonicaFile.php
- [X] T048 [US6] Write the three kinds after every record they point at, give the owner's part to the importing owner, and add the reasons for a missing record, person or a loop, in app/Actions/WritesMonicaItems.php, app/Actions/WriteAccountImportItem.php and app/Enums/AccountImportReasonEnum.php
- [X] T049 [US6] Test and remove imported tasks when an import is undone in app/Actions/RollBackAccountImport.php and tests/Unit/Actions/RollBackAccountImportTest.php

## Phase 8: User Story 3, be reminded about a task (P2)

**Independent Test**: `php artisan test --filter='Reminder|DeliverDueNotifications|Notification'` passes; a task completed between two reminders, then reopened, sends only what is still ahead.

- [ ] T050 [US3] Create data-model.md `reminder_recipients` and `reminders.notifies_assignees`, and add `TaskClosed` to both reason enums, reversible, in database/migrations/ and app/Enums/
- [ ] T051 [US3] Accept a task as the record of a reminder, and refuse one on a closed task, in app/Models/Reminder.php, app/Models/Task.php, app/Actions/CreateManualReminder.php and tests/Unit/Actions/CreateManualReminderTest.php
- [ ] T052 [P] [US3] Use the three log cases of a task's reminder (research R9) in app/Enums/UserActionEnum.php, app/Actions/CreateManualReminder.php, UpdateReminder.php, DestroyReminder.php, RestoreReminder.php and their tests
- [ ] T053 [US3] Test and silence on completion and cancellation, revive on reopening, and keep a restored reminder silent while its task is closed (research R8), in app/Actions/CompleteTask.php, CancelTask.php, ReopenTask.php, DeactivateReminders.php, ReactivateReminders.php, RestoreReminder.php and their tests
- [ ] T054 [US3] Test and notify each recipient, the author by default, people and current assignees once each, in app/Actions/NotifyReminderOccurrence.php and tests/Unit/Actions/NotifyReminderOccurrenceTest.php
- [ ] T055 [US3] Test and check again, when sending, that the task is pending and the recipient still has access and is still named or assigned, in app/Models/ReminderOccurrence.php, app/Actions/DeliverNotifications.php and their tests
- [ ] T056 [US3] Extract `EraseReminders` from `DestroyTrashItem` and `RollBackAccountImport` with no change in behaviour, then call it from `DestroyTask`, in app/Actions/ and their tests
- [ ] T057 [US3] Test and create `TaskReminderController` and `TaskReminderOccurrenceAnswerController`, with their routes, in app/Http/Controllers/Api/Tasks/, routes/api.php and tests/Feature/Controllers/Api/Tasks/
- [ ] T058 [US3] Add `task`, `recipients`, `notifies_assignees` and `about=task` in app/Http/Resources/ReminderResource.php, ReminderOccurrenceResource.php, app/Http/Controllers/Api/VaultReminderController.php, VaultReminderOccurrenceController.php and their tests
- [ ] T059 [US3] Create and register the five reminder tools of a task in app/Mcp/Tools/, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T060 [US3] List every reader with `rg remindable app resources`, then test and name a task without a link in each (research R12), in app/ViewModels/Vaults/, resources/views/app/vaults/reminders/, app/Helpers/TrashItem.php and VaultTrash.php
- [ ] T061 [P] [US3] Test a task's reminder in the CalDAV list of deadlines, and no task elsewhere, in tests/Unit/Http/Dav/
- [ ] T062 [US3] Abandon the person's unsent notifications and remove them from recipients in app/Actions/RemovePersonFromVaultTasks.php and its test
- [ ] T063 [US3] Carry a task's reminders inside the task, recipients included, both ways, in app/Actions/WriteAccountExport.php, ReadMonicaFile.php, WritesMonicaItems.php and tests/Unit/Actions/AccountTransferRoundTripTest.php

## Phase 9: User Story 4, let a reminder create the task (P2)

**Independent Test**: `php artisan test --filter='TaskGeneration|GenerateTask'` passes; three months of a monthly reminder with every channel off give exactly three tasks.

- [ ] T064 [US4] Create data-model.md `task_generations` and `reminder_task_assignees`, add `reminders.requires_action_from` and `tasks.is_sensitive`, with `TaskGeneration` and its factory, in database/migrations/, app/Models/ and database/factories/
- [ ] T065 [P] [US4] Test and create `SetReminderTaskGeneration`: off by default, refused on a task's reminder, past dates ignored once switched on, assignees checked, in app/Actions/SetReminderTaskGeneration.php and tests/Unit/Actions/SetReminderTaskGenerationTest.php
- [ ] T066 [P] [US4] Test `GenerateTaskFromReminder`: name, day, link, no creator, people without access left out, a second call the same day harmless, a deleted task not recreated, sensitivity marked, in tests/Unit/Actions/GenerateTaskFromReminderTest.php
- [ ] T067 [US4] Create `GenerateTaskFromReminder`, recording the day before the task in one transaction, in app/Actions/GenerateTaskFromReminder.php
- [ ] T068 [US4] Test and create `GenerateTasksFromReminders`: a date answered early or never notified still generates, a cancelled one or a deleted vault does not, a late run keeps the original day, one failure does not stop the others (research R5), in app/Jobs/GenerateTasksFromReminders.php, routes/console.php and tests/Unit/Jobs/GenerateTasksFromRemindersTest.php
- [ ] T069 [US4] Test and hide sensitive tasks from every list, address, count, relationship and filter without access, also once their reminder is deleted (research R6), in app/Models/Task.php, app/Models/Vault.php, app/Http/Controllers/Api/Tasks/ and tests/Feature/Mcp/McpSensitiveFieldsTest.php
- [ ] T070 [US4] Test and create `ReminderTaskGenerationController` and its route, and add `generated_from`, `requires_action`, `task_assignees` and the `reminder` filter, in app/Http/Controllers/Api/, app/Http/Resources/, app/Helpers/TaskFilters.php, routes/api.php and their tests
- [ ] T071 [US4] Create and register `set-reminder-task-generation` in app/Mcp/Tools/SetReminderTaskGeneration.php, app/Mcp/Servers/MonicaServer.php and tests/Feature/Mcp/McpCatalogueTest.php
- [ ] T072 [P] [US4] Test that saving a contact, group or entity reminder on the web keeps the setting in tests/Feature/Controllers/App/Vaults/
- [ ] T073 [US4] Remove the person from the assignees of future tasks in app/Actions/RemovePersonFromVaultTasks.php and its test
- [ ] T074 [US4] Carry the setting, its assignees, the days generated and each task's origin both ways, and prove that an import the same day adds no task, in app/Actions/WriteAccountExport.php, ReadMonicaFile.php, WritesMonicaItems.php and tests/Unit/Actions/AccountTransferRoundTripTest.php

## Phase 10: Polish

- [ ] T075 [P] Complete the API pages (filters, refusals, the changed reminder fields) and write the API changelog with the api-docs-writer skill in resources/docs/api/49-tasks.php, resources/docs/api/20-reminders.php and resources/docs/api-changelog/
- [ ] T076 [P] Write the guide page (what a task is, no screen yet, what an export leaves out), the glossary entry, and in the reminder pages that the date and the task it creates are closed separately, with the writer skill, in docs/portal/en/
- [ ] T077 [P] Write the What's new entry with the changelog skill in changelog/
- [ ] T078 [P] Assert the same number of queries for 1 and 50 tasks in tests/Feature/Controllers/Api/Tasks/TaskControllerTest.php, and time a filtered page of 10,000 tasks once (SC-002)
- [ ] T079 Run the generation 100 times in parallel on MySQL and PostgreSQL from a throwaway script (SC-003) and report the result in the pull request
- [ ] T080 Inspect the vault's reminder screens holding a task's reminder (upcoming, sent, history, detail, trash) with the take-screenshot skill, and attach them to the pull request
- [ ] T081 Translate every new string and page with the translations skill in lang/*.json and docs/portal/
- [ ] T082 Run the definition-of-done skill over the branch, then rewrite the title and description of the pull request for the whole feature

## Dependencies

- Phase 1 blocks every phase that adds a tool. Phase 2 blocks every story.
- US1 comes first. US2, US5 and US7 need only US1, and are independent of each other. US6 needs the three.
- US3 needs US1 and US6. US4 needs US3, for the recipients and the reminder resources it extends.
- Phase 10 runs last.
- Tasks writing the same file run in number order, above all `TaskFilters`, `Task`, `MonicaServer`, `McpCatalogueTest` and `routes/api.php`.

## Parallel examples

- Phase 2: T006, T009, T010 and T011 together, then T012.
- US1: T013, T015, T017 and T019 together. US2: T024, T031 and T032 together.
- US2, US5 and US7 by three people, joining at T045.
- US4: T065 and T066 together.

## Implementation strategy

The order is the phases' own: a task kept and finished first (Phases 1 to 3), then what it points at, its order, its people and its export, then reminders. The branch stays green after each phase, and the pull request leaves draft after Phase 10.
