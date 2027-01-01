# Tasks, V1 (brief of 2027-01-01)

The brief as it was given, kept so the specification can refer to it by section. Where the two disagree, `spec.md` wins and says why.

## 1. Objective

Introduce tasks as a foundational building block in Monica for actions related to personal life, relationships and knowledge. Monica is not a full-featured project management application.

V1 is exclusively backend, REST API and MCP. **No UI, frontend routes, sidebar entries or dashboard widgets.**

## 2. Scope

- Task CRUD, completion, cancellation and reopening.
- Optional due dates and multiple assignees, including unassigned tasks.
- Generic links to any eligible vault-scoped business entity; standalone tasks are supported.
- Integration with reminders and notifications.
- Task relationships and advisory dependencies.
- Future shared-vault compatibility and member-removal cleanup.
- REST API, MCP, import and export.

Out of scope: shared vault implementation, UI, projects, lists, subtasks, priorities, labels, workflow engines, automatic dependency scheduling, attachments, comments, templates, native recurring tasks, individual completion statuses and time tracking.

## 3. Core principles

A task belongs to a vault, not a user. Creation, assignment and completion are distinct. Assignment never grants vault access or additional permissions. Completion is global. Completing a task does not automatically create a life event, activity or contact interaction. Business logic is independent of the interface. Tasks are a cross-domain building block: new business entities can support tasks without changing the task schema or core task services.

## 4. Data model

### Tasks

| Field | Type | Nullable |
|---|---|---|
| `id` | Primary key | No |
| `vault_id` | Foreign key | No |
| `title` | String | No |
| `description` | Text | Yes |
| `status` | String / enum | No |
| `due_date` | Date | Yes |
| `created_by_user_id` | Foreign key | Yes |
| `completed_by_user_id` | Foreign key | Yes |
| `completed_at` | Timestamp | Yes |
| `cancelled_by_user_id` | Foreign key | Yes |
| `cancelled_at` | Timestamp | Yes |
| `created_at` | Timestamp | No |
| `updated_at` | Timestamp | No |

Default status: `pending`. Descriptions support Markdown. Due dates are calendar dates; time-specific notifications are handled by reminders. Follow existing Monica identifier and timestamp conventions.

### Task assignments

Introduce `task_assignments` with `id`, `task_id`, `user_id`, nullable `assigned_by_user_id`, and `created_at`. Enforce uniqueness on `(task_id, user_id)`. System assignments may have no assigning user. Do not add `assigned_to_user_id` to tasks.

### Task links

Introduce `task_links` with `id`, `task_id`, `linkable_type`, `linkable_id`, nullable `created_by_user_id`, and `created_at`. Use stable public type aliases, an explicit morph map and reuse existing generic association infrastructure if suitable. Historical link attribution must survive vault membership removal and follow existing account deletion policies.

### Task relationships

Introduce `task_relationships` with `id`, `task_id`, `related_task_id`, `type`, nullable `created_by_user_id`, and `created_at`. Both task references are foreign keys. Supported stored types are `relates_to` and `blocks`. Expose `blocked_by` as the inverse of `blocks`, not as a separate stored record.

## 5. Lifecycle

Statuses: `pending`, `completed`, `cancelled`. Overdue is computed dynamically for pending tasks with a due date before today in the applicable timezone.

Supported transitions: pending to completed or cancelled; completed or cancelled to pending. Completion and cancellation record the authenticated actor and timestamp. Reopening clears completion and cancellation metadata. Repeated completion or cancellation is idempotent and preserves original attribution. Reject invalid transitions.

Completion is global: any authorized user can complete the task for all assignees. Separate tasks should be created when each person must independently perform an action.

## 6. Assignments

- Zero, one or multiple assignees are supported.
- Every assignee must have active access to the vault.
- Adding or removing an assignee does not affect other assignments.
- Assignment operations are idempotent and permitted regardless of task status, subject to authorization.
- Omitted `assignee_ids` on manual creation defaults to the authenticated user; an explicit empty array means unassigned.
- System-generated tasks remain unassigned unless configured otherwise.
- Validate all supplied assignees before writing; reject the entire operation if any is invalid.

In V1 only the existing eligible vault user can be assigned. Database, services, REST API and MCP contracts support multiple assignees from day one.

## 7. Vault access and collaboration

Centralize authorization and assignment eligibility behind the existing vault access mechanism. Check read, create, update, delete and assignment permissions. Do not assume a vault has exactly one user. Future membership-based permissions must replace the underlying implementation without changing task contracts. Do not implement vault membership tables in V1.

### Removing a member

Implement a reusable cleanup service for the future membership removal workflow:

- Remove all assignments for the removed user in the affected vault, including completed and cancelled tasks.
- Preserve tasks, statuses, due dates and other assignees.
- If no assignees remain, leave the task unassigned; do not automatically reassign it.
- Remove the user from future actionable reminder assignment configurations.
- Cancel pending notifications addressed to that user and revoke API/MCP access.
- Preserve historical creator, completer, canceller and assigning-user references on surviving records, subject to privacy policies.
- Do not affect other vaults.

Rejoining does not restore old assignments or replay notifications. Historical attribution never grants access.

### Account deletion

Remove assignments and future reminder assignments. Null or anonymize historical user references according to existing deletion policies. Preserve task content and lifecycle timestamps in surviving vaults. Never cascade user deletion to tasks through creator, assignee or completer relationships. Existing account and vault deletion rules still apply.

### Concurrency

Coordinate assignment validation, cleanup and future membership revocation transactionally. Recheck current authorization when delivering queued notifications.

## 8. Entity associations

### Generic entity linking

Tasks are a cross-domain building block. A task may be linked to zero, one or multiple business entities of any eligible type, and each entity may have multiple tasks. Mixed entity types on the same task are supported.

- Introduce or reuse a common `TaskLinkable` contract and a `HasTasks` Laravel trait (names are illustrative). The contract must provide entity identity, vault resolution, and integration with existing authorization and deletion mechanisms.
- Maintain an explicit registry of supported entity types using stable public aliases. Never accept arbitrary Eloquent class names or resolve unregistered models from user input.
- In V1, inventory existing vault-scoped business entities and register all suitable entities, not just contacts and knowledge notes. Examples include organizations, possessions, life events, gifts, documents, animals and communications where those models already exist. Do not implement missing business features as part of this work.
- New business entities must be able to opt in through the contract and registry without modifying the task schema, core services, or API/MCP tool contracts.
- Resolve vault ownership through the entity contract, including entities whose vault is determined indirectly through a parent. Reject cross-vault links, unsupported types, missing entities and duplicates.
- Check permissions on both the task and linked entity for creation, retrieval and removal. Do not expose identifiers or metadata of inaccessible linked entities. Assignment or linking never grants access to an entity.
- Deleting a linked entity removes its links, not its tasks. Integrate cleanup with existing deletion paths, including bulk deletion where applicable. Deleting a task never deletes linked entities. Preserve links when a vault member is removed, subject to current authorization.
- Provide generic lookup of tasks associated with an entity through its type and identifier. Avoid entity-specific task tables, services, endpoints or MCP tools.
- Task-to-task relationships use `task_relationships`, not `task_links`, because they have distinct dependency semantics.


### Relationships between tasks

Tasks can be linked to other tasks in the same vault without introducing projects or subtasks.

| Relationship | Meaning |
|---|---|
| `relates_to` | Symmetric informational relationship. |
| `blocks` | The source task is a prerequisite of the target task. |
| `blocked_by` | Inverse view of `blocks`. |

- A task can have multiple related tasks, prerequisites and dependent tasks.
- Reject self-links, cross-vault links and unsupported relationship types.
- Store symmetric `relates_to` relationships using a canonical ordering of task IDs; return the relationship from either task.
- Normalize `blocked_by` requests into `blocks` by reversing source and target.
- Enforce uniqueness on the normalized source, target and type. Repeated creation of an identical relationship is idempotent.
- Reject direct and indirect dependency cycles in the directed `blocks` graph. Informational relationships are excluded from cycle detection.
- Serialize dependency graph mutations within a vault (or use an equivalent concurrency-safe mechanism) so concurrent requests cannot introduce cycles.
- Compute `is_blocked` dynamically: a pending task is blocked if at least one direct prerequisite is pending. Completed or cancelled prerequisites do not block; reopening a prerequisite can block its pending dependents again. Completed and cancelled tasks are not themselves reported as blocked.
- Dependencies are advisory. Users and agents may complete a blocked task. Do not automatically change statuses, due dates, assignments or reminders when a dependency changes.
- Deleting a task removes incoming and outgoing relationships without deleting related tasks. Removing a relationship does not affect either task's lifecycle.
- Removing a vault member preserves task relationships and historical creator attribution; permanent account deletion nulls or anonymizes that attribution according to existing privacy policies.
- Enforce authorization on both tasks for relationship operations.

## 9. Reminder integration

A task represents an action; a reminder defines when something should be remembered; a notification delivers information. Not every reminder requires action and not every task requires a reminder.

### Actionable reminders

Add `requires_action` (boolean, default false) to existing reminders. Each due occurrence of an actionable reminder generates a normal task inheriting title, description if available, occurrence date as due date, vault, eligible associated business entities if applicable, and configured assignees.

Support zero or multiple reminder assignees. Validate eligibility at generation time, exclude users who lost access, and generate the task even if no eligible assignees remain. Changes to reminder assignments affect future tasks only, except member removal also cleans existing assignments.

### Occurrences and generation

- Generate a distinct task for every due occurrence, independently of notification delivery.
- Persist source reminder occurrence identity and enforce database-level uniqueness.
- Make generation safe against concurrent jobs and retries.
- Completion or cancellation never disables future reminder occurrences.
- Previous incomplete tasks do not block new occurrences.
- Editing or disabling a reminder affects future occurrences only.
- Deleting a reminder preserves previously generated tasks.
- Deleting a generated task must not regenerate it; retain a persistent generation record.
- Do not introduce a separate reminder completion status.

### Reminders attached to tasks

A task can have multiple reminders that notify about the existing task. Such reminders cannot be actionable, preventing recursive task generation. Completing or cancelling a task suppresses future task-specific notifications. Reopening restores eligible future notifications without replaying past ones. Deliver only to configured recipients with current vault access. Removing an assignee removes assignment-based notification eligibility. Assignment and notification preferences remain distinct.

## 10. Application services

Proposed services: `CreateTask`, `UpdateTask`, `DestroyTask`, `CompleteTask`, `CancelTask`, `ReopenTask`, `AssignTask`, `UnassignTask`, `SetTaskAssignees`, `LinkTaskToEntity`, `UnlinkTaskFromEntity`, `GenerateTaskFromReminder`, `RemoveUserTaskAssignmentsFromVault`, `CreateTaskRelationship`, `DeleteTaskRelationship`, `ListTaskRelationships`.

Reuse services across REST API, MCP and jobs. Enforce authorization, validation, lifecycle, assignment and association integrity, attribution and notification eligibility. Multi-record operations must be atomic.

## 11. REST API

All endpoints are scoped to `/vaults/{vault}` and must follow existing conventions.

| Method | Relative endpoint |
|---|---|
| GET, POST | `/tasks` |
| GET, PATCH, DELETE | `/tasks/{task}` |
| POST | `/tasks/{task}/complete` |
| POST | `/tasks/{task}/cancel` |
| POST | `/tasks/{task}/reopen` |
| GET, POST, PUT | `/tasks/{task}/assignees` |
| DELETE | `/tasks/{task}/assignees/{user}` |
| GET, POST | `/tasks/{task}/links` |
| DELETE | `/tasks/{task}/links/{link}` |
| GET, POST | `/tasks/{task}/relationships` |
| DELETE | `/tasks/{task}/relationships/{relationship}` |

Relationship creation accepts `related_task_id` and `type` (`relates_to`, `blocks`, or `blocked_by`). Return the relationship ID and its direction relative to the requested task. Listing returns incoming and outgoing relationships, including related task ID, title and status. Deletion must verify that the relationship belongs to the requested task and vault.

POST assignees adds; PUT atomically replaces; DELETE removes one. Extend existing reminder endpoints for actionable reminders, assignees and task associations, including CRUD of task reminders.

### Create request

```json
{"title":"Renew home insurance","description":"Compare renewal offers.","due_date":"2027-02-15","assignee_ids":[1],"links":[{"type":"note","id":42}]}
```

Only title is required. Initial status is pending. Assignees are always represented as an array. Each link accepts a registered entity `type` and `id`; the same contract applies to every eligible entity. Provide a vault-scoped way to discover supported type aliases using existing API conventions.

### Resource

Return all task fields, `assignee_ids`, `links`, computed `is_overdue`, computed `is_blocked`, relationship summaries (including direction and related task ID), and source reminder/occurrence information when available. Unassigned tasks return an empty array.

### Filters

Support combinable filters: `status`, `linkable_type`, `linkable_id`, `contact_id`, `note_id`, `assignee_id`, `assigned_to_me`, `unassigned`, `created_by_user_id`, `completed_by_user_id`, `due_before`, `due_after`, `due_date`, `completed_before`, `completed_after`, `overdue`, `has_due_date`, `reminder_id`, `is_blocked`, `related_task_id` (any relationship), `search` (title and description).

Generic entity filtering uses `linkable_type` and `linkable_id` together to identify a specific entity; type alone may filter by entity category. Contact and note filters are convenience aliases, not separate linking mechanisms. Apply authorization to all filters.

Sort by `created_at`, `updated_at`, `due_date`, `completed_at`, or `title`. Default due date ascending, undated last, ID as deterministic tie-breaker. Follow existing pagination conventions.

### Validation

Title is non-empty, maximum 255 characters. Due dates must be valid calendar dates; past dates are allowed. Validate vault access and entity links. Reject duplicates and invalid operations. Creator and lifecycle metadata cannot be directly edited; use lifecycle operations.

## 12. MCP

Expose `list_tasks`, `get_task`, `create_task`, `update_task`, `delete_task`, `complete_task`, `cancel_task`, `reopen_task`, `assign_task`, `unassign_task`, `set_task_assignees`, `link_task`, `unlink_task`, `list_task_relationships`, `create_task_relationship`, `delete_task_relationship` using existing naming, grouping and discovery conventions.

Extend existing reminder tools for actionable reminders, multiple assignees, task reminders and generated task retrieval. Reuse REST application services, structured resources, filters and pagination. Return identifiers after creation and meaningful validation errors. Generic linking tools accept a registered entity type and ID; listing supports generic entity filters. Expose supported entity aliases through existing MCP discovery conventions rather than adding one tool per entity type. Never bypass vault authorization, grant access through assignment or silently create missing users or linked entities.

Examples: retrieve today's pending and overdue assigned tasks; retrieve tasks for a contact; complete a matching task; retrieve tasks completed this week; create a monthly actionable reminder; attach a notification reminder to an existing task; list unassigned tasks. Resolve ambiguous matches before destructive or lifecycle operations. Agents can retrieve pending unblocked tasks, inspect prerequisites, and create advisory dependency chains. Relationship tools must reuse the REST services and return meaningful cycle and authorization errors.

## 13. Security

Enforce vault authorization at service level for every operation, including background jobs. Prevent cross-vault task and entity access. Follow existing authentication mechanisms. Treat descriptions as untrusted content; do not log task titles or descriptions. Historical user references must not expose unauthorized profile information. Vault deletion removes tasks and related records.

## 14. Performance and integrity

Indexes:

- Tasks: `(vault_id, status)`, `(vault_id, status, due_date)`, `(vault_id, completed_at)`.
- Assignments: unique `(task_id, user_id)`, index `(user_id, task_id)`.
- Links: unique `(task_id, linkable_type, linkable_id)`, index `(linkable_type, linkable_id)`.
- Relationships: unique `(task_id, related_task_id, type)`, index `(related_task_id, type, task_id)`.

Prevent N+1 queries. Compute overdue dynamically without scheduled status updates. Reuse existing reminder processing. Enforce uniqueness in the database. Cascade task deletion to assignments, links and incoming/outgoing relationships, never user deletion to tasks through historical references.

## 15. Data portability

Include tasks in vault and applicable account exports: content, statuses, due dates, creation/completion/cancellation metadata, assignments, entity links, task relationships and their attribution, reminder associations, generation records and timestamps.

On import, resolve eligible assignees and remap entity links using registered type aliases and entity identifier mappings. Skip unsupported, inaccessible or unresolved entity links with an import warning while preserving tasks. Never create user accounts or grant access automatically. Ignore unresolved assignments while preserving tasks. Preserve historical timestamps and prevent imported generation records from causing duplicate tasks. Import task relationships after tasks have been created and identifiers remapped. Skip unresolved endpoints with an import warning; reject invalid, cross-vault or cyclic dependencies and report them. Follow existing import/export conventions.

## 16. Migration

Introduce task tables and reminder properties/relationships. Existing reminders remain non-actionable; do not generate tasks retroactively. Preserve current vault access behavior. Do not introduce membership tables or task-specific frontend assets or routes.

## 17. Future versions

V2: task UI, vault tasks page, integration across eligible business entities, lifecycle and assignment controls, reminder configuration, task relationship and dependency controls, global My Tasks, unassigned tasks and dashboard integration. Expose multiple eligible assignees when shared vaults become available.

V3 and beyond: templates, native recurring tasks, smart list conditions, automation rules, external integrations and agent-driven workflows.

## Implementation note

This specification has not been audited against the current Monica codebase. Align proposed names, endpoints and services with existing conventions, particularly reminder occurrence persistence, authorization, associations and exports. The exact inventory of eligible existing business entities must be established during implementation; illustrative entity names do not assert that these models already exist.
