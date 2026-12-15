# Research: SPDX copyright notices

6,847 tracked files on 2026-12-04: 3,748 PHP, 198 PHP under `lang/`, 460 Blade, 2,011 Markdown (1,518
under `specs/`), about 70 other files that take a comment and about 360 that take none.

## R1. The standard

**Decision**: REUSE 3.3, `LICENSES/` and a root `REUSE.toml`; REUSE ignores `LICENSE.md`.
**Rejected**: `.license` companion files (one per image), DEP5 (deprecated).

## R2. The check

**Decision**: `reuse lint`, from the REUSE tool 6.3.0. It runs as a job of
`.github/workflows/static.yml` through `fsfe/reuse-action`, and locally as `uvx reuse lint` in a new
step of the definition of done. **Rejected**: a `monica:` command, which would implement a published
standard a second time.

## R3. PHP

**Decision**: the `header_comment` rule in `pint.json`, a plain comment placed after
`declare(strict_types=1)`. Pint writes the notice into every PHP file, into every new one on
`pint --dirty`, and `pint --test` in CI already fails a file without it. This covers the `make:`
generators (FR-009) with no change to any stub. **Rejected**: `reuse annotate` on PHP, which adds
once and enforces nothing at creation.

## R4. Translations from Laravel Lang

**Decision**: `lang/*/*.php` comes from Laravel Lang (MIT) and Monica corrected three locales. The
folder is excluded from Pint so that no notice is written into it, and declared in `REUSE.toml`.
Confirm the exclusion key of `pint.json` in the Pint documentation before writing it.

## R5. Blade

**Decision**: line 1 stays the description. The notice is the second comment, a multiline
`{{-- --}}` block with one tag per line, and the `@var` block follows it. One tag per line because a
tag's value runs to the end of the line, and `--}}` on that line would become part of it. Inserted
once by a throwaway script; afterwards the views and components skills say it and `reuse lint`
catches a template without it. Pint does not read Blade.

## R6. Markdown

**Decision** (the user's): an HTML comment block, after the front matter where there is one, in every
Markdown file outside `specs/`, which is declared centrally. So is `tests/Fixtures/**` except its PHP,
which Pint formats like the rest. `ChangelogEntries`, `PortalCatalogue` and `PortalDocsViewModel`
read Markdown: each gets one assertion that the notice reaches neither the page nor a translation
key. A folder whose reader takes the comment as content is declared centrally instead.

## R7. Other files that take a comment

**Decision**: `reuse annotate` with the style it detects (YAML, shell, Python, JavaScript, CSS,
Dockerfile, dotfiles). A type it does not recognise goes to `REUSE.toml`.

## R8. Files that take no comment

**Decision**: `REUSE.toml` tables by extension and by folder: `**/*.json`, `**/*.jsonl`, `**/*.lock`,
images, `**/*.vcf`, `**/*.webmanifest`, `**/.gitignore`, `specs/**`, `tests/Fixtures/**`. After review
the user moved `.claude/**`, `.github/**`, `.specify/**`, `spec/**` and the root files (`*`) here too.
**Rejected**: a `**` table, which as the fallback of every file would let the check never fail.

## R9. Files Monica did not write

| Path | Licence | Declared |
| --- | --- | --- |
| `.specify/extensions/*` | MIT, each with its own `LICENSE` | `override`, holder read from that file |
| Every path in `.specify/integrations/*.manifest.json` (scripts, templates, 40 `speckit-*` skills) | MIT, Spec Kit | `override`, not edited: Spec Kit rewrites them |
| The 12 skills listed in `boost.json` | MIT, Laravel | `override`, not edited: Boost rewrites them |
| `lang/*/*.php`, `resources/views/vendor/**` | MIT upstream, changed by Monica | Both holders, `MIT AND AGPL-3.0-or-later` |
| `CODE_OF_CONDUCT.md` | Contributor Covenant 1.4, CC-BY-4.0 | `override`, with `LICENSES/CC-BY-4.0.txt` |

Only the last matching table applies to a file, so these tables come after the globs of R8. The
Laravel Boost block inside `CLAUDE.md` stays under the file's own notice.

## R10. Rules and skills

**Decision**: the rule lives once, in `.claude/rules/code-style.md`: the notice is a sixth allowed
comment, tests included, and the Blade example shows its place. `CLAUDE.md` and the migrations skill
record the one exception for shipped migrations (the user's decision). The views and components
skills show the Blade notice; the changelog, writer and feature-documentator skills show the Markdown
one; the definition of done gains the `reuse lint` step. Pint (PHP) and `REUSE.toml` (JSON, specs)
serve the rest. Nothing reaches a user: no changelog entry, API, MCP tool or product documentation.
