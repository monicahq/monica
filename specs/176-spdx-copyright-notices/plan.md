# Implementation Plan: SPDX copyright notices

**Branch**: `claude/spdx-copyright-notices-72d1c4` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Make the repository pass `reuse lint`: a notice in every file that takes a comment, one `REUSE.toml`
for the rest, and the licence texts in `LICENSES/`. PHP is written and enforced by Pint, everything
else by `reuse lint` in CI and in the definition of done. The decisions are in
[research.md](research.md), the commands that prove it in [quickstart.md](quickstart.md).

## Technical Context

| | |
| --- | --- |
| Language | PHP 8.5, Blade, Markdown, YAML, shell, JavaScript, CSS |
| Tools | Laravel Pint (installed), REUSE tool 6.3.0 (run with `uvx`, and `fsfe/reuse-action` in CI). No Composer or Bun dependency added |
| Storage | None |
| Testing | `reuse lint`, `pint --test`, the existing PHPUnit suite, three render assertions (R6) |
| Scope | About 3,750 PHP files, 448 Blade templates, 490 Markdown files, 70 other files edited; about 2,100 declared centrally |

## The notice

```text
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
```

| File type | Form | Place |
| --- | --- | --- |
| PHP | `/* */` block, written by Pint | After `declare(strict_types=1);` |
| Blade | Multiline `{{-- --}}` block | Second comment, between the description line and the `@var` block |
| Markdown outside `specs/` | `<!-- -->` block | First lines, or right after the front matter |
| YAML, shell, Python, Dockerfile, dotfiles | `#` lines | Top, after a shebang |
| JavaScript, CSS | Comment block | Top |
| Everything else | `REUSE.toml` | R8, R9 |

## Constitution Check

| Principle | Status |
| --- | --- |
| II. Simplicity | Pass. No code of our own: one Pint rule, one standard tool, one declaration file |
| III. Tested | Pass. The check is the test of this feature; three assertions prove no rendered page shows the notice |
| IV. Laravel conventions | Pass. Pint stays the only PHP formatter |
| VI. Nothing changes under anybody's feet | Pass. Comments only; shipped migrations keep their file names and bodies |
| IX, X | Not concerned. No screen, no capability |
| XI. Short record | Pass. No `data-model.md` and no `contracts/`: no data, no interface |
| Governance | `code-style.md` is amended (sixth comment exception), `CLAUDE.md` and the migrations skill gain the notice exception for shipped migrations. Both were decided by the user |

Re-checked after design: no change.

## Source changes

| File | Change |
| --- | --- |
| `LICENSES/AGPL-3.0-or-later.txt`, `MIT.txt`, `CC-BY-4.0.txt` | New, the licence texts (R1, R9) |
| `REUSE.toml` | New, the tables of R8 and R9 |
| `pint.json` | `header_comment` rule; `lang` excluded (R3, R4) |
| Every PHP file outside `lang/` | Notice, by running Pint once |
| `resources/views/**/*.blade.php` except `vendor/` | Notice as the second comment (R5) |
| Markdown outside `specs/`, `tests/Fixtures/` and the paths of R9 | Notice (R6) |
| Scripts, styles and configuration that take a comment | Notice, by `reuse annotate` (R7) |
| `.github/workflows/static.yml` | New `reuse` job |
| `.claude/rules/code-style.md` | Comments: sixth exception, tests included; the Blade and Markdown forms of the notice |
| `CLAUDE.md` (best practices table), `.claude/skills/migrations/SKILL.md` | A licence notice is the one edit a shipped migration takes |
| `.claude/skills/views/SKILL.md`, `.claude/skills/components/SKILL.md` | Show the Blade notice |
| `.claude/skills/changelog`, `writer`, `feature-documentator` (`SKILL.md`) | Show the Markdown notice |
| `.claude/skills/definition-of-done/SKILL.md` | New step: `uvx reuse lint` |
| Tests of `ChangelogEntries`, `PortalCatalogue`, `PortalDocsViewModel` | One assertion each: the notice is in no page and no translation key (R6) |

## Order of work

1. `LICENSES/`, `REUSE.toml` with the central and third party tables, then `reuse lint` to list what is left.
2. `pint.json`, then Pint over the whole tree. `git diff --numstat` shows no deleted line in any PHP file, a second Pint run changes nothing, and the suite and PHPStan pass.
3. Blade, by a throwaway script that is not committed. Run the feature tests.
4. Markdown, same script, front matter aware, one folder at a time: the assertion of its reader first, then the bulk run.
5. `reuse annotate` on the remaining commentable files. `reuse lint` passes.
6. Rules, skills, definition of done, CI job.

## Risks

- A comment between `declare` and `namespace` in 3,750 files touches every open branch. One commit per step keeps a rebase readable.
- A fixture or a test that reads a file by line number. Step 2 to 4 each end with the suite.
- The exclusion key of `pint.json` and the Blade comment being read by `reuse lint` are both checked on one file before the bulk run.
