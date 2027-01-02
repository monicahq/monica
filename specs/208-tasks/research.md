# Research: Tasks

Read on `main` at 45652af47. Schema in [data-model.md](./data-model.md), addresses in [contracts/api.md](./contracts/api.md).

## R1. Which records can be linked, and how a new kind joins

**Decision**: `TaskLinkKindEnum`, built like `TrashItemKindEnum`: each case gives a public alias, its model and whether the account has it. Adding a kind is adding a case. The row stores the model's morph class, as every morph here does, so eager loading works unchanged.
**Rejected**: a `TaskLinkable` contract with a `HasTasks` trait (§8), two places to declare one fact, since all seven models already carry `account_id`, `vault_id`, `uuid` and a name; a global morph map, which would rewrite the classes stored in some fifteen tables.

## R2. Who may be assigned

**Decision**: one helper, `VaultPeople`, answers who has access to a vault: today the one person of its account. Assignment, recipients, generation, delivery and the import all ask it. Membership later changes this class only.
**Rejected**: comparing `account_id` in each action, which assumes one person in a dozen places.

## R3. Removing links whose record is gone

**Decision**: a link is read through its record, so one in the trash or deleted is never shown, and a restored one returns with nothing to do. A daily job, beside `PurgeOrphanedFiles`, deletes the rows whose record no longer exists, trash included.
**Rationale**: possessions and notes also disappear through database cascades (their type, their folder), which fire no model event. Row ids are never reused, so a row waiting for the job can reach nothing.
**Rejected**: a cleanup call in every deletion path, at least eight today, and one more for each later kind.

## R4. Loops under concurrency

**Decision**: lock the vault row, insert the edge, then walk the `blocks` edges breadth first and roll back on a loop. MySQL, MariaDB and PostgreSQL wait on the lock. SQLite ignores it, but inserting first takes its single write lock before anything is read.
**Rejected**: walking before inserting (two SQLite requests could both read a loop free graph); a recursive query written per database.

## R5. Generating a task from a reminder

**Decision**: a job of its own, `GenerateTasksFromReminders`, every five minutes on `high`, takes the dates that fell due, are not cancelled and have no `task_generations` row, for reminders whose `requires_action_from` is not later than the date. It skips deleted vaults.
**Rationale**: the notification sweep drops a date once it is answered or notified, and FR-019 wants neither to matter. A moment rather than a boolean means switching it on never generates past dates.
**Rejected**: generating inside `NotifyReminderOccurrence` (tied to notifications); generating with the 90 day window (tasks months early).

## R6. Sensitive dates

**Decision**: the task is marked `is_sensitive` when generated from a reminder that `withoutSensitiveValues()` hides. Every query of tasks made for a reader applies one scope: hidden when marked, or when its reminder is hidden today. The mark keeps the task hidden after its reminder is deleted.

## R7. Setting a reminder to require an action

**Decision**: one address for every reminder, `reminders/{reminder}/task-generation`, rather than two more fields on each way of writing one.
**Rationale**: a reminder is written from six places (contact, group, contact date fields, entity date fields, a death, an import), and entity reminders have no address of their own. Since none of them knows the setting, a save on the web cannot lose it (FR-026). The cost is a second request to create a reminder that requires an action.

## R8. Silencing the reminders of a task

**Decision**: completing and cancelling call `DeactivateReminders` with the reason `TaskClosed`, reopening calls `ReactivateReminders`. They already cancel dates, abandon unsent notifications and bring back future dates only. `ReminderOccurrence::isStillWarranted()` also checks that the task is pending, and delivery rechecks the recipient. `RestoreReminder` keeps a restored reminder silent while its task is closed. A reminder cannot be added to a closed task.
**Also**: deleting a task erases its reminders and their notifications. `DestroyTrashItem` and `RollBackAccountImport` already hold two copies of that query, so the third caller extracts it into `EraseReminders`.

## R9. Titles kept out of the logs

**Decision**: new `UserActionEnum` cases name no task, and a reminder about a task has its own three cases (added, changed, deleted), since the existing ones print the record's name. `RecordedCallTool::label()` returns null for a task, because it would otherwise copy the title into the integration history.

## R10. Room in the assistant tool list

Measured: 199,960 bytes for an ordinary account, cap 201,000. The 22 tools, drafted in full, weigh about 14 KB. The full list goes from 214 KB to about 228 KB, under its cap of 230.
**Decision**: shorten before adding. Writing "From list-vaults." for "The id from list-vaults." everywhere, and moving the wording of `page` and `per_page` to the server instructions, frees 6.2 KB without losing a rule. About 7 KB more comes from rewriting the longest descriptions, about a tenth of the prose left. The new tools are written the same way.
**Rejected**: raising the cap (the directory counts 250 KB with the listing text, [spec 200](../200-mcp-tool-list-size/spec.md)); moving the wording of `vault` too, which frees 5 KB but breaks its FR-007. That is the fallback if the rewriting falls short, and a decision for the maintainer.

## R11. Export and import

**Decision**: tasks are a section of each vault. A task carries its reminders, as a group does, and `generated_from`; a reminder carries the days it generated, so a deleted task does not come back. Relationships are written after every task. The exporting owner is marked as such in the file and becomes the importing owner (FR-028). Links to possessions and Knowledge are written, and reported on import until those records travel. Undoing an import removes its tasks.
The format version does not change: the reader takes the sections it knows.

## R12. Existing readers of reminders

`ReminderRow`, `ReminderViewModel`, `VaultDeadlines` and the sent and history lists expect a contact, an entity or a group, and some fall back to a contact address. Each gains a task branch with no address. CalDAV only reads the record's name, which `Task` provides from its title.
