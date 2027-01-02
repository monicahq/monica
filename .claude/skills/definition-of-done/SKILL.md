---
name: definition-of-done
description: The checklist a change passes before every commit and pull request (tests, translations, PHPStan, Pint, licences, changelog, API, MCP, account export, docs). Use also when asked whether a change is finished.
---

# Definition of done

Every item is done or skipped for a stated reason. Work in order; when a check fails, fix it and restart from that check.

## 1. What changed

```bash
git status --porcelain --untracked-files=all
git diff --stat main...HEAD
```

Leave out what you did not write in this task, and say which files.

## 2. Affected tests

Each changed class with something of its own to prove (`.claude/rules/testing.md`) has its test. Find the others with `grep -rl ClassName tests`.

```bash
php artisan test --compact <test files>
```

## 3. Whole suite

```bash
composer test:parallel
```

Never `php artisan test --parallel`: under an agent `laravel/pao` breaks the parallel runner and the suite falls back to 5 minutes serial. Skip only when the change touches no PHP, Blade, route or configuration.

## 4. Translations

```bash
php artisan monica:localize --check
```

Missing strings: follow the `translations` skill.

## 5. PHPStan

```bash
vendor/bin/phpstan analyse --no-progress
```

Nothing reported. Fix the code, never the baseline unless the user asks.

## 6. Pint and licences

```bash
composer licence:year
vendor/bin/pint --dirty --format agent
uvx reuse lint
```

`composer licence:year` gives every uncommitted file the year written in `pint.json`; stage the files it names again. If Pint changed a file, rerun step 2 for it. A file `reuse` names gets the notice from [code-style.md](../../rules/code-style.md), or its path in `REUSE.toml` when it cannot hold a comment. In the sandbox, point `UV_CACHE_DIR`, `UV_TOOL_DIR` and `UV_PYTHON_INSTALL_DIR` into `$TMPDIR`, and ignore read errors on the sandbox placeholder files at the root.

## 7. Changelog

Per the `changelog` skill. None for a change nobody using Monica notices; say so.

## 8. API endpoint

Constitution principle X: anything a person can do in the interface (create, change, delete, reorder, move, a new field) has its endpoint in `routes/api.php`, answering the same way, with its controller test. Build it with the `api-writer` skill. Skip when what a person can do did not change.

## 9. API documentation

When step 8 added or changed an endpoint or field: `/docs/api` describes it and `resources/docs/api-changelog` has its entry, per the `api-docs-writer` skill.

## 10. MCP tool

When step 8 added an endpoint: its tool under `app/Mcp/Tools`, per `.claude/rules/mcp.md`. When it changed one: the tool's schema and description still match.

## 11. Account export and import

Under [principle XII](../../../.specify/memory/constitution.md#xii-personal-data-is-portable), check every new kind of personal content or field, even in an area with a documented gap. Verify that `app/Actions/WriteAccountExport.php` writes it and `app/Actions/ReadMonicaFile.php` and `app/Actions/WritesMonicaItems.php` restore it. Prove the round trip in `tests/Unit/Actions/AccountTransferRoundTripTest.php`. Skip when the change affects no personal content or only a permanent exclusion. Unrelated changes need not close existing gaps.

## 12. Product docs and help bubble

A new or changed screen, form, setting or concept: the guide says so (`writer` skill) and the screen has its help bubble (`help-bubbles` skill).

## Report

One numbered line per item: **done** (what was run or written), **failed** (first error) or **skipped** (reason). Never report as done what you did not run.
