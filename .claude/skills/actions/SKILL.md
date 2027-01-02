---
name: actions
description: Actions are what the user does within an application. Use when working with writing, editing or deleting an action.
---

# Actions

## Rules

- Read the other actions in the project for reference, and follow the same structure and conventions.
- Put all business logic in an action, and nowhere else.
- Log what the user did whenever an action does something on behalf of a user.
- Use Eloquent in an action, unless it is genuinely not possible.
- Wrap critical pieces of code in a transaction, and throw an exception when it fails.

## Structure

- Write one action per class, with a single public `execute()` method that returns the affected model, or `void` when there is none.
- Pass inputs through the constructor using promoted `readonly` properties (`User`, then the `Vault`/model, then the data).
- `execute()` only orchestrates small private steps in order: `sanitize()`, `validate()`, the work (`create()`/`update()`/`destroy()`), then `log()`.
- Sanitize strings with `TextSanitizer`.
- Throw `ModelNotFoundException` from `validate()` when a record the action was handed belongs to
  another account. An account carries no role, and the administrator capacity is guarded by the
  `administrator` middleware, not here. A rule a screen also needs is asked through its policy, with
  `$this->user->authorize()`, as `.claude/rules/policies.md` says. Any other broken domain rule (a
  draft version, a template that describes something else) is an `InvalidArgumentException` or a
  dedicated exception, not a `ModelNotFoundException`.
- Dispatch `LogUserAction`, along with any other loggers. The job puts itself on the `low` queue, so do not chain `onQueue()` to it.

## Two requests at once

A double click, a retried job and two tabs all run the same action twice. The model the action was handed was read before the transaction, so it proves nothing.

- An action that deletes, restores, undoes or toggles reads its row again under a lock, inside the transaction, and refuses when the row is gone or no longer in the expected state. `ModelNotFoundException` for a row already deleted, the action's own exception for a state already changed (`UndoContactMerge`):

```php
DB::transaction(function (): void {
    $isStillThere = LifeEvent::query()
        ->whereKey($this->lifeEvent->id)
        ->lockForUpdate()
        ->value('id') !== null;

    if (! $isStillThere) {
        throw new ModelNotFoundException('This life event is already deleted.');
    }

    $this->lifeEvent->delete();
});
```

- An action that reads a value, computes and writes it back (a counter, a list kept in one column, a body edited in place) reads it under the same lock, then works on the locked copy, never on `$this->model` (`DetachFile`, `UpdateDashboardSection`, `ToggleKnowledgeNoteTask`).
- "Create unless it exists" is `firstOrCreate()` followed by a check of `wasRecentlyCreated`, never `exists()` then `create()` (`CreateContactRhythm`).
- Several rows locked in one query are ordered by `id`, so two requests never lock them in opposite orders (`MergeContacts`).
- An action that calls another action, or writes to two tables, opens the transaction itself. The inner action's own transaction does not cover the outer write (`ArchiveContact`, `UpdateContactAvatar`).

## Counters

`usage_count`, `record_count`, `contact_count`, `participant_count` and `reference_count` are stored, not computed.

- A decrement never goes below zero, and the guard is in the query: `->whereKey($id)->where('usage_count', '>=', $total)->decrement('usage_count', $total)`.
- Every path that removes or hides counted rows gives the count back, and every path that brings them back takes it again: deleting for good, merging and its undo, emptying the trash, rolling back an import, deleting the parent. When adding such a path, search the other actions for the counter's name and do what they do (`ReleasesValueListItems`, `RecountsLifeEvents`).

## Deleting many rows

`delete()` and `forceDelete()` on a query fire no model event, and the database cascades nothing across a morph. Before removing records in bulk, remove by hand what points at them through a morph or a column without a foreign key: reminders and their occurrences, notifications, share links, snapshots, life event participations, OAuth refresh tokens. `RollBackAccountImport` and `DestroyDeletedVault` show the full list.

## Action naming conventions

- Action names represent what a user wants to do, or what the system needs to do.
- The verb follows the appropriate RESTful method name when possible, like `CreateXX`, `UpdateXX` or `DestroyXX`.

## Also

- Add the case to `UserActionEnum` when it is a user action.
- Write a test for the action, following `.claude/rules/testing.md`: the business rules, the refusals, the account check and what it logs.
