---
name: actions
description: Actions are what the user does within an application. Use when working with writing, editing or deleting an action.
---

<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Actions

## Rules

- You MUST read the other actions in the project for reference, and follow the same structure and conventions.
- You MUST put all business logic in an action, and nowhere else.
- You MUST log what the user did whenever an action does something on behalf of a user.
- You MUST use Eloquent in an action, unless it is genuinely not possible.
- You MUST wrap critical pieces of code in a transaction, and the action MUST throw an exception when it fails.

## Structure

- You MUST write one action per class, with a single public `execute()` method that returns the affected model, or `void` when there is none.
- You MUST pass inputs through the constructor using promoted `readonly` properties (`User`, then the `Vault`/model, then the data).
- `execute()` MUST only orchestrate small private steps in order: `sanitize()`, `validate()`, the work (`create()`/`update()`/`destroy()`), then `log()`.
- You MUST sanitize strings with `TextSanitizer`.
- You MUST throw `ModelNotFoundException` from `validate()` when a record the action was handed
  belongs to another account. An account carries no role, so nothing else is a permission check in an
  Action; the administrator capacity is guarded by the `administrator` middleware, not here. A broken
  domain rule (a draft version, a template that describes something else) is an
  `InvalidArgumentException` or a dedicated exception, not a `ModelNotFoundException`.
- You MUST dispatch `LogUserAction`, along with any other loggers. The job puts itself on the `low` queue, so do not chain `onQueue()` to it.

## Action naming conventions

- Action names MUST represent what a user wants to do, or what the system needs to do.
- The verb SHOULD follow the appropriate RESTful method name when possible, like `CreateXX`, `UpdateXX` or `DestroyXX`.

## Also

- Add the case to `UserActionEnum` when it is a user action.
- Write a test for the action, following `.claude/rules/testing.md`: the business rules, the refusals, the account check and what it logs.
