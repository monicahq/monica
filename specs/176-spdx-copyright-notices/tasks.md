# Tasks: SPDX copyright notices

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md)

## Phase 1: Setup

- [X] T001 Confirm `uvx reuse --version` runs here (6.3.0 or later); if it is refused, stop and ask, since every later check depends on it
- [X] T002 Look up the key of pint.json that excludes a folder and the behaviour of `header_comment` on a file that already opens with a comment, in the Pint and PHP CS Fixer documentation (R3, R4)

## Phase 2: Foundational

- [X] T003 [P] Add the licence texts with `uvx reuse download AGPL-3.0-or-later MIT CC-BY-4.0` in LICENSES/
- [X] T004 Write REUSE.toml: the extension and folder tables of R8 first, then the `override` tables of R9, holders read from each `LICENSE` file and from .specify/integrations/*.manifest.json and boost.json
- [X] T005 Run `uvx reuse lint` and keep the list of files still missing information as the worklist of phase 3

## Phase 3: User Story 1, every file states its holder and licence (P1) MVP

- [X] T006 [US1] Add the `header_comment` rule (plain comment, after `declare(strict_types=1)`, the two lines of plan.md) and exclude `lang` in pint.json
- [X] T007 [US1] Run Pint on app/Models/Contact.php and one migration alone, check the result against plan.md, and check `reuse lint` reads it
- [X] T008 [US1] Run `vendor/bin/pint --format agent` over the tree; `git diff --numstat` shows no deleted line in any PHP file and a second run changes nothing
- [X] T009 [US1] Run PHPStan and the whole suite (`PAO_DISABLE=1 php artisan test --parallel`); commit, scope taken from the `pull-requests` skill
- [X] T010 [US1] Add the notice by hand to resources/views/components/badge.blade.php as the second comment (R5), check `reuse lint` reads it and the component test passes
- [X] T011 [US1] Insert the same block after line 1 of every resources/views/**/*.blade.php except resources/views/vendor, with a throwaway script kept in the scratchpad; run the feature tests; commit
- [X] T012 [P] [US1] Read how app/Helpers/ChangelogEntries.php reads an entry: the body after the front matter is the description, so a comment would become content; changelog/** is declared in REUSE.toml instead and no assertion is needed
- [X] T013 [P] [US1] Same reading of app/ViewModels/Docs/PortalMarkdown.php: it escapes HTML, so a comment would show on the page; docs/portal/** is declared in REUSE.toml instead
- [X] T014 [US1] For each Markdown folder (changelog/, docs/, spec/, .claude/, .github/, root): if its reader fails T012 or T013, add the folder to REUSE.toml; otherwise insert the `<!-- -->` block at the top or after the front matter with the throwaway script
- [X] T015 [US1] Run `php artisan monica:localize --check` and the suite; commit
- [X] T016 [US1] Run `uvx reuse annotate` with the holder, the years 2016-2026 and the licence on the remaining commentable files of T005 (YAML, shell, Python, JavaScript, CSS, Dockerfile, dotfiles); add any unrecognised type to REUSE.toml
- [X] T017 [US1] Run `bun run build` and `uvx reuse lint`: compliant, three licences only (quickstart.md, steps 1 and 5); commit

## Phase 4: User Story 2, a new file gets its notice (P2)

- [X] T018 [US2] Comments section: add the licence notice as a sixth exception, allow it in tests, show the Blade form in both examples and the Markdown form once, in .claude/rules/code-style.md
- [X] T019 [P] [US2] State that a licence notice is the one edit a shipped migration takes, in the best practices table of .claude/CLAUDE.md and in .claude/skills/migrations/SKILL.md
- [X] T020 [P] [US2] Show the Blade notice in .claude/skills/views/SKILL.md and .claude/skills/components/SKILL.md
- [X] T021 [P] [US2] No skill change: the changelog and writer skills write into folders declared in REUSE.toml (T012, T013), and feature-documentator edits docs/FEATURES.md, which carries its notice; the Markdown form is stated once in .claude/rules/code-style.md (T018)
- [X] T022 [US2] Prove it with quickstart.md step 3 (a `make:` class then Pint)

## Phase 5: User Story 3, a file without a notice is caught (P3)

- [X] T023 [P] [US3] Add a `reuse` job running `fsfe/reuse-action` to .github/workflows/static.yml
- [X] T024 [P] [US3] Add a step "Licence notices" running `uvx reuse lint`, after the Pint step, in .claude/skills/definition-of-done/SKILL.md
- [X] T025 [US3] Prove it with quickstart.md step 4 (a Blade probe without a notice fails the check)

## Phase 6: Polish

- [X] T026 Run the `definition-of-done` skill; no changelog entry, API, MCP tool or product documentation (R10)
- [ ] T027 Commit per phase, then open the pull request with the `pull-requests` skill, naming the three spec amendments and the mixed licence of lang/ and resources/views/vendor

## Dependencies

- Phase 2 before everything: `reuse lint` needs LICENSES/ and REUSE.toml.
- T007 before T008, T010 before T011, T012 and T013 before T014: each bulk run is tried on one file first.
- US2 and US3 need US1 finished, or the check fails on files not yet covered.
- T020, T021 and T024 write under .claude/skills, which the sandbox blocks: run them with the sandbox off.

## Parallel

T012 with T013. T019, T020 and T021. T023 with T024.

## Strategy

US1 alone is the MVP: the repository is compliant. US2 and US3 keep it so and ship in the same pull request, one commit per phase so that a rebase over 3,750 touched files stays readable.
