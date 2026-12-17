---
name: sentry-issues
description: Investigate and fix an issue Sentry reported, up to the pull request. Use when the user names a Sentry issue, gives its ID or a sentry.io link, or asks to fix an error Sentry detected.
---

# Sentry issues

One issue, by ID or URL, to the pull request that fixes it. Scope: that issue only, simplest correct fix.

## 1. Investigate

- `get_sentry_resource` with the URL or ID, then before touching code: `get_event_stacktrace`, `get_issue_breadcrumbs`, `get_issue_tag_values` (users, environments, releases), the latest events.
- Find the root cause. Catching the exception or null-checking a value that should never be null is not a fix.
- Not a real bug (a bot probing a URL, a validation failure reported as an error, an old release already fixed in `main`): explain to the user and stop, no branch.
- Production data from the issue (email, name, request body, IP) never goes into a test, commit, pull request or Sentry note.

## 2. Fix

- Branch from an up to date `main`.
- Write the regression test first and see it fail for the reason Sentry reported, then fix and see it pass.
- No refactoring or unrelated change. Check account and vault isolation still holds.
- Run the `definition-of-done` skill and read your diff.

## 3. Pull request

Per the `pull-requests` skill, against `main`. The description gives the root cause, what the fix changes, the tests and checks run, and `Fixes [SENTRY-ISSUE-ID](SENTRY_ISSUE_URL)`.

Then you may add a Sentry note with `add_issue_note`, naming only the pull request: `Fixed by https://github.com/monicahq/monica/pull/555`.

## Never

- Merge the pull request.
- Resolve the Sentry issue (`update_issue`) before `gh pr view <number> --json state,mergedAt` says it was merged.
- Mark it ignored unless the user asks.
- Fix a second problem in the same pull request: report it under **Found**.
