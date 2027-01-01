# Feature Specification: Tasks

**Feature Branch**: `2027-01-01-tasks` | **Created**: 2027-01-01 | **Status**: Draft

**Input**: the brief of 2027-01-01, kept whole in `brief.md` and cited by section (§). Its table shapes, service names, endpoints, filters and indexes (§4, §10 to §12, §14) are input for the plan. Where the two disagree, this file wins; [Departures from the brief](#departures-from-the-brief) lists where.

**Context**: Monica has no task today. A Monica 4 task is imported as a note, a Knowledge note can hold tick boxes, and the vault card shows an Open tasks count that is always zero. V1 has no screen: tasks are reached through the API and the assistants people connect.

## Strategic alignment

- **Problem**: what somebody means to do about a person or a thing lives in another application, away from the record it concerns.
- **Primary audience**: [individuals](../../docs/STRATEGY.md#individuals), then [couples, families and households](../../docs/STRATEGY.md#couples-families-and-households) once vaults can be shared.
- **Strategic pillar**: [life documentation](../../docs/STRATEGY.md#2-life-documentation) and [independent memory for AI](../../docs/STRATEGY.md#3-independent-memory-for-ai).
- **User benefit**: one place answers what is left to do, for whom and about what, then remembers what was done.
- **Privacy and ownership**: a task belongs to its vault. Whoever can reach the vault can read, change, export and delete it. Assignment grants nothing. A person who leaves takes no task away.
- **Boundaries**: [where tasks stop](../../docs/STRATEGY.md#where-tasks-stop), which version 1.1 of the strategy adds in the same pull request.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Keep a task and finish it (Priority: P1)

Pam asks her assistant to note that the home insurance must be renewed by 15 February. Later she asks what is due, and says it is done.

**Why this priority**: every other story needs it. **Independent Test**: create, list, complete and reopen a task through the API, then through an assistant, and compare the answers.

1. **Given** only a title, **When** Pam creates a task, **Then** it is pending, assigned to her, with no due day.
2. **Given** a pending task due yesterday in her time zone, **When** she lists overdue tasks, **Then** it is there; once completed, it is not.
3. **Given** a completed task, **When** it is completed again, **Then** nothing changes, and the first person and moment are kept.
4. **Given** a completed task, **When** it is cancelled, **Then** it is refused; **When** it is reopened, **Then** it is pending and no longer says who completed it.

### User Story 2 - Attach a task to what it concerns (Priority: P1)

Jim links "Return the teapot" to Pam's contact and to the teapot among his possessions. Asking about either one finds the task.

**Why this priority**: it is what separates Monica from a to do application. **Independent Test**: link one task to one record of each kind in FR-010 and find it from each.

1. **Given** a contact and a possession of the vault, **When** both are given at creation, **Then** the task is created with both links, or not at all when one is refused.
2. **Given** a record of another vault or account, **When** Jim links it, **Then** the answer is the same as for a record that does not exist.
3. **Given** a linked contact in the trash, **Then** the task no longer shows it; **When** the contact is restored, **Then** the link is back.

### User Story 3 - Be reminded about a task (Priority: P2)

Angela adds two reminders to one task, a week before and the day before. She finishes early and hears nothing more.

**Why this priority**: a due day nobody mentions is easily missed. **Independent Test**: complete a task between its two reminders, reopen it after the second, and count the notifications.

1. **Given** a completed or cancelled task, **When** its reminder falls due, **Then** nothing is sent, even if the notification was already waiting.
2. **Given** a reopened task, **Then** later reminders are sent and the missed ones are not.
3. **Given** a reminder about a task, **When** it is asked to generate tasks, **Then** it is refused.

### User Story 4 - Let a reminder create the task (Priority: P2)

Dwight's monthly reminder to check on Mose needs an action, so each month a new task appears, linked to Mose.

**Why this priority**: it covers what comes back without adding recurring tasks. **Independent Test**: run three months of a monthly reminder with every notification channel off; exactly three tasks exist.

1. **Given** last month's task still pending, **When** this month's date falls due, **Then** a second task is created.
2. **Given** a generated task was deleted, **When** generation runs again, **Then** it does not come back.
3. **Given** the reminder is changed, disabled or deleted, **Then** the tasks it already generated do not change.

### User Story 5 - Say what comes first (Priority: P2)

Oscar records that "Get three quotes" comes before "Choose a roofer". His assistant lists what he can start now.

**Why this priority**: it gives an assistant the order of things. **Independent Test**: build a chain of three tasks, complete them in order, and read which are blocked at each step.

1. **Given** A blocks B, **When** A is completed or cancelled, **Then** B is no longer blocked; **When** A is reopened, **Then** B is blocked again if still pending.
2. **Given** A blocks B and B blocks C, **When** C is set to block A, **Then** it is refused, saying it would form a loop.
3. **Given** a blocked task, **When** Oscar completes it, **Then** it is completed.

### User Story 6 - Take tasks along (Priority: P2)

Kevin exports his vault and imports it on his own server, and finds his tasks as they were.

**Why this priority**: principle XII makes it a condition of delivery. **Independent Test**: round trip a vault holding every state, link, relationship and reminder described here.

1. **Given** an export taken after today's task was generated, **When** it is imported the same day, **Then** no second task appears.
2. **Given** a link whose record the file does not hold, **Then** the task is imported and the report names the missing link.

### User Story 7 - Ready for shared vaults (Priority: P3)

Once a later specification lets Phyllis and Bob share a vault, both can be assigned to one task, and removing Bob leaves the task to Phyllis.

**Why this priority**: nobody can use it until vaults are shared, but changing the contract later would break every client. **Independent Test**: with two eligible people simulated in a test, assign both, remove one, and compare the vault before and after.

1. **Given** two assignees, **When** either completes the task, **Then** it is complete for both.
2. **Given** the only assignee is removed from the vault, **Then** the task stays, unassigned, and its history still says who did what.

### Edge Cases

- One refused assignee or link in a list: nothing is written.
- Two contacts merged: the links follow the contact kept, without duplicates, and undoing the merge puts them back.
- A contact archived or marked deceased: its tasks do not change.
- A vault in the trash: it generates no task and sends nothing; its tasks return with it.
- Two requests that would each close half of a loop, at the same moment: one is refused.
- An outage over a due date: the task is generated when processing resumes, with the original day as its due day.
- A reminder rescheduled on a day it already generated a task: no second task for that day.
- A reminder due while nobody eligible is assigned: the task is generated unassigned.
- A reminder reading a sensitive date: see FR-022.

## Requirements *(mandatory)*

### Functional Requirements

**Tasks**

- **FR-001**: A task MUST belong to one vault and carry a title of 1 to 255 characters, and optionally a Markdown description, no longer than a Knowledge note, and a due day, which may be past.
- **FR-002**: A task MUST be pending, completed or cancelled. It starts pending, moves to completed or cancelled, and returns to pending only by being reopened. Repeating a completion or a cancellation MUST change nothing; any other move MUST be refused.
- **FR-003**: Completing and cancelling MUST record the person and the moment, and reopening MUST clear them. Nobody may write these, or the creator, directly.
- **FR-004**: Completion MUST hold for every assignee and MUST NOT create a life event or a contact interaction.
- **FR-005**: Whether a pending task is overdue MUST be worked out when it is read, in the reader's time zone.
- **FR-006**: Deleting a task MUST be permanent and remove its assignments, links, relationships and reminders, never a linked record or another task.
- **FR-007**: Every write MUST succeed or fail whole and appear in the account activity. Neither the activity nor a technical log may hold a task's title or description.

**Assignment**

- **FR-008**: A task MUST accept any number of assignees, each with current access to the vault, which today means its owner only. Leaving assignees out at creation MUST assign the author; an empty list MUST assign nobody. Assignees MUST be added, removed or replaced whatever the status, and repeating a request MUST change nothing.
- **FR-009**: One operation MUST remove a person from a vault's tasks: it drops their assignments and reminder assignments there and abandons their unsent notifications. It MUST keep the tasks, their history and every other vault, and MUST reassign nothing. Returning MUST restore nothing. Deleting a person MUST erase their identity from the history of surviving tasks.

**Links**

- **FR-010**: A task MUST link to any number of contacts, entities, groups, life events, possessions, Knowledge notes and Knowledge lists of its vault, mixed freely. What belongs to one of these, such as a loan, is reached through it. Locations belong to the account and are excluded.
- **FR-011**: A later kind of record MUST become linkable without changing how tasks are stored, requested or exposed. The API and assistants MUST be able to ask which kinds are supported.
- **FR-012**: Creating, reading and removing a link MUST check access to both sides. A duplicate, an unknown kind or a record out of reach MUST be refused, and a hidden record MUST NOT be revealed.
- **FR-013**: A linked record in the trash MUST disappear from the task and return when restored. Its permanent deletion, alone or in bulk, MUST remove the link and keep the task.

**Relationships**

- **FR-014**: Two different tasks of one vault MUST be relatable as related, the same from both sides, or as one blocking the other, readable from both sides. Repeating a relationship MUST change nothing.
- **FR-015**: A direct or indirect loop of blocking tasks MUST be refused, even under simultaneous requests.
- **FR-016**: A pending task MUST read as blocked while a task directly blocking it is pending, and at no other time. Blocking MUST NOT prevent a completion or change a status, a day, an assignment or a reminder.

**Reminders**

- **FR-017**: A task MUST accept several reminders, with the schedules reminders already offer. Each names its recipients: people, the task's current assignees, or both; its author by default. Only recipients with access at the moment of sending may receive it.
- **FR-018**: Completing or cancelling a task MUST silence its reminders, those already waiting to be sent included. Reopening MUST bring back future ones only.
- **FR-019**: A reminder about a contact, an entity or a group MUST be able to require an action, off by default and off for every existing reminder. Each date that falls due MUST then generate one task, whether or not a notification is sent. A cancelled date generates none.
- **FR-020**: A generated task MUST take the reminder's name, its date as due day, a link to the record it is about, and its assignees who still have access, nobody by default. It MUST say which reminder and date it comes from.
- **FR-021**: A reminder MUST generate at most one task per day, whatever is retried, run twice, rescheduled, deleted or imported. Changing, disabling or deleting it MUST affect future dates only.
- **FR-022**: A task generated from a reminder that reads a sensitive field MUST stay hidden from any access that cannot read sensitive fields, as the reminder is.
- **FR-023**: Completing a generated task MUST NOT answer the reminder (remembered or forgotten), and answering the reminder MUST NOT complete the task.

**Reach**

- **FR-024**: The API MUST offer everything above, with the filters and sorts of §11 in any combination, applied only to what the reader can reach. By default tasks come by due day, undated last, in a stable order.
- **FR-025**: Assistants MUST have the operations of §12, answering exactly as the API does. The tool list MUST stay within the caps of [spec 200](../200-mcp-tool-list-size/spec.md).
- **FR-026**: No screen, page address or navigation entry may be added. The existing Open tasks count MUST show the vault's pending tasks. Existing reminder screens and notifications MUST name the task without linking to a page that does not exist, and saving a reminder on the web MUST keep the settings it does not show.
- **FR-027**: Private links, CardDAV and the CalDAV calendar of birthdays MUST NOT expose tasks. A task's reminders MUST join the CalDAV list of deadlines like any other.
- **FR-028**: The export MUST carry tasks, assignments, links, relationships, reminders, what was generated, history and timestamps. The import MUST restore them, give the exporting owner's part to the importing owner, leave other people unassigned, and report everything it leaves out. It MUST NOT create a person or grant access.
- **FR-029**: The API reference, the assistant documentation, the user guide and the What's new page MUST describe tasks and say they have no screen yet.

### Key Entities

- **Task**: one action somebody intends to do, in one vault, with its status and history.
- **Task assignment**: one person expected to do it, and who assigned them, if anybody did.
- **Task link**: one record the task concerns, and who linked it.
- **Task relationship**: two tasks, related or one blocking the other, and who related them.
- **Generation record**: the proof that a reminder already produced its task for a day; it outlives the task.

### Departures from the brief

| Brief | Here | Why |
| --- | --- | --- |
| Deleting a linked entity removes its links (§8) | Only its permanent deletion does (FR-013) | A restored contact must come back whole (principle VIII). |
| One task per occurrence (§9) | One per reminder and day (FR-021) | Exports carry no occurrences, and a reminder never falls twice in a day. |
| Number identifiers, `PATCH`, action addresses (§11) | The identifiers, verbs and addresses the API already uses | §11 asks to follow existing conventions. |
| No UI (§1) | The Open tasks count becomes true (FR-026) | It would otherwise say zero while tasks exist. |
| Ignore unresolved assignees (§15) | The exporting owner becomes the importing owner (FR-028) | An account holds one person, and a round trip must lose nothing. |

## Success Criteria *(mandatory)*

- **SC-001**: One request, or one sentence to an assistant, creates a task with its due day and two links.
- **SC-002**: In a vault of 10,000 tasks, any filtered first page arrives in under one second.
- **SC-003**: Generation replayed and run in parallel 100 times yields exactly one task per reminder and day.
- **SC-004**: 100 pairs of simultaneous requests that would together form a loop leave none.
- **SC-005**: An export imported into an empty vault restores every task and everything attached to it, except links to kinds of record the transfer omits, all of them named in the report.
- **SC-006**: Every operation attempted from another account or vault answers as if the task did not exist.

## Assumptions

- Shared vaults, membership, recurring tasks, subtasks, priorities, labels, comments, attachments and task screens are out of scope. §17 is not approved here: each later version needs its own specification, tested against the strategy.
- Removing access when a person leaves belongs to the future membership specification, which calls FR-009.
- Exports omit possessions and Knowledge today, so links to them are lost on import until principle XII's gap closes.
- Tasks are free of plan limits. The Monica 4 import keeps turning tasks into notes, and vault search does not cover tasks.
- No feature flag hides tasks. Linking a group requires groups to be on for the account.
