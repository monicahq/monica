# Implementation Plan: Self Hosting Documentation

**Branch**: `2026-12-04-self-hosting-docs` | **Date**: 2026-12-04 | **Spec**: [spec.md](spec.md)

## Summary

Write section 14 of the documentation portal, "Run your own instance", as 20 Markdown pages, and bring
the roadmap, the troubleshooting pages, the readme and the developer setup guide in step. The portal
finds the new folder by itself, so no application code changes. The decisions and what the repository
shows are in [research.md](research.md), the pages in [contracts/pages.md](contracts/pages.md).

## Technical Context

| | |
| --- | --- |
| Language | Markdown with the portal's directives (`@doc`, notes, warnings, steps), written with the `writer` skill |
| Storage | Files under `docs/portal/en`. No migration |
| Testing | `tests/Unit/ViewModels/Docs/PortalCatalogueTest.php` already walks every page. No new test |
| Scope | 20 new pages, 3 troubleshooting pages, `ROADMAP.md`, `README.md`, `docs/DEVELOPER_SETUP.md` |
| Unknowns | None. The maintainer's answers are in research.md |

## Constitution Check

| Principle | Status |
| --- | --- |
| II. Simplicity | Pass. No portal change, no new frontmatter key (R4), no example file to maintain (R5) |
| III. Tested | Pass. The existing portal tests cover frontmatter, ids, links and the section index. Content is verified by running it (FR-010), which a test cannot do |
| V. Localized | Pass. The portal is English only, and no interface string is added |
| VI, VIII | Not concerned. No behaviour changes |
| IX. Accessible | Pass. Pages render through the existing portal components |
| X. Through the API | Not concerned. No capability is added |
| XI. Short record | Pass. spec.md was 256 lines and is rewritten under its cap. No `data-model.md` (no data) and no `quickstart.md` (the verification table is in research.md) |
| Product invariant: same product on both deployments | Pass. Every page states it, and the hosted only admin areas are named as such |
| Layout of the repository | Pass. The new folder sits under `docs/portal/en`, which exists |
| Prose without dashes | Applies to every page. Checked by a search before the pull request |

Re-checked after design: no change.

## Source changes

| File | Change |
| --- | --- |
| `docs/portal/en/14-run-your-own-instance/*.md` | The 20 pages of [contracts/pages.md](contracts/pages.md) |
| `docs/portal/en/12-troubleshooting/` pages `troubleshoot.no-email`, `troubleshoot.reminder-not-received`, `troubleshoot.limit-reached` | One sentence each for the case where the instance is the cause, linking to the page that fixes it (FR-026) |
| `docs/portal/en/1-introduction.md` | List the new section if the root page lists sections by hand. To check first |
| `docs/portal/ROADMAP.md` | Lines 186, 232 (D18), 240 (D26), 1380 to 1383, 1453, 1517, 1552, 1606, 1614: mark delivered pages, correct the stale statements, add the defect candidates of research.md findings 1, 3, 5 and 8 (FR-028) |
| `README.md` | A "Run your own instance" paragraph linking to the section. The Docker Hub badge at line 21 stays, since that image will carry this product (FR-030) |
| `docs/DEVELOPER_SETUP.md` | One sentence under the title: not the way to run a production instance, with the link |

## Order of work

| Step | Pages | Why in this order |
| --- | --- | --- |
| 1 | `hosting.introduction`, `hosting.configuration` | They need no outside environment, and every other page links to the reference |
| 2 | `admin.*` except `admin.first-administrator` | Read from the admin screens of a local instance |
| 3 | `hosting.install-docker`, `hosting.background-work`, `admin.first-administrator` | Story 1. Needs a container runtime |
| 4 | `hosting.requirements`, `hosting.install-server` | Story 4. Needs a clean server |
| 5 | `hosting.backups`, `hosting.upgrade`, `hosting.monitoring` | They start from the instance of step 3 |
| 6 | `hosting.email`, `hosting.storage`, `hosting.sign-in-options`, `hosting.search`, `hosting.notification-channels` | Each needs an outside account |
| 7 | Troubleshooting links, roadmap, readme, developer setup | They link to pages that now exist |

A page whose verification cannot be done is not published with untested commands. It is held, and the
roadmap says what it waits for.

## Verification

- `php artisan test --compact tests/Unit/ViewModels/Docs` after each step.
- The section opens in the portal of a local instance, in the navigation and the search (FR-001).
- SC-002: the comparison of R9, run once the reference is written.
- Each page is walked with the means its row names in contracts/pages.md, and its `last_updated` is the day of the walk.

## Structure Decision

Existing layout. One new folder under `docs/portal/en`, no code, no route, no migration, no test file.
