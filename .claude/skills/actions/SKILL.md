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

## Action naming conventions

- Action names represent what a user wants to do, or what the system needs to do.
- The verb follows the appropriate RESTful method name when possible, like `CreateXX`, `UpdateXX` or `DestroyXX`.

## Also

- Add the case to `UserActionEnum` when it is a user action.
- Write a test for the action, following `.claude/rules/testing.md`: the business rules, the refusals, the account check and what it logs.
