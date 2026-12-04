---
name: sentry-issues
description: How to investigate and fix an issue that Sentry reported, from reading it to the pull request that fixes it. Use when the user names a Sentry issue, gives a Sentry issue ID or pastes a sentry.io link, or asks to fix an error that Sentry detected.
---

<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Sentry issues

Sentry reports the errors that happen in production. The Sentry MCP server reads and updates its
issues. This skill takes one issue, identified by its ID or its URL, to a pull request that fixes it.

Keep the scope to the reported issue. Prefer the simplest fix that is correct and that somebody else
can maintain.

## 1. Investigate the issue

- Open it with `get_sentry_resource`, passing the URL or the issue ID the user gave.
- Read everything it carries before you change any code: the stack trace (`get_event_stacktrace`),
  the breadcrumbs (`get_issue_breadcrumbs`), how many users it affects and in which environments and
  releases (`get_issue_tag_values`), and the context of the latest events.
- Find the root cause in the codebase. A fix that silences the symptom (catching the exception,
  adding a null check where the value should never be null) is not a fix.
- Confirm that it is a real bug, not a false positive or expected behaviour: a bot probing a URL, a
  validation failure reported as an error, an error from an old release already fixed in `main`.
- If it is not a real bug, explain why to the user and stop. Do not open a branch.
- Production data in the issue (an email, a name, a request body, an IP address) stays in the
  conversation. Never copy it into a test, a commit, a pull request or a Sentry note. Use data from
  The Office instead, as `.claude/rules/testing.md` says.

## 2. Prepare the branch

- Bring the local `main` up to date with `origin/main`.
- Create a new branch from `main`, named as `CLAUDE.md` says: `YYYY-MM-DD-{name}`.

## 3. Implement the fix

- Implement the simplest change that removes the root cause.
- No refactoring, no new abstraction, no change unrelated to the issue.
- Follow the project rules in `CLAUDE.md`, `.claude/rules/` and the skill of the layer you change
  (actions, controllers, view models, and so on).
- Check that the fix opens no security hole and breaks nothing else, especially the account and
  vault isolation.

## 4. Test

- Write a regression test that reproduces the original failure first. Run it, and see it fail for
  the reason Sentry reported. Then write the fix and see it pass.
- Put the test in the layer that owns the rule, as `.claude/rules/testing.md` says.
- Run the `definition-of-done` skill: the affected tests, PHPStan, Pint, and whatever else it asks.
- Read your own diff before you commit.

## 5. Open the pull request

- Commit and push following the `pull-requests` skill, then open the pull request against `main`.
- The description states:
  - the root cause, in a few sentences;
  - what the fix changes;
  - the tests added and the checks that were run;
  - the Sentry issue, in exactly this form: `Fixes [SENTRY-ISSUE-ID](SENTRY_ISSUE_URL)`.

Once the pull request is open, you may add a note to the Sentry issue with `add_issue_note` that
names the pull request and nothing else: `Fixed by https://github.com/monicahq/monica/pull/555`.
Never mention Claude Code in it.

## What not to do

- Never merge the pull request yourself.
- Never mark the Sentry issue as resolved before the pull request is merged. Check with
  `gh pr view <number> --json state,mergedAt` first, and resolve it with `update_issue` only when
  the answer says it was merged.
- Never mark an issue ignored unless the user asks.
- Never widen the change beyond the reported issue. A second problem found on the way is reported
  to the user under **Found**, not fixed in the same pull request.
