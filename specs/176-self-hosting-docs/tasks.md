# Tasks: Self Hosting Documentation

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [contracts/pages.md](contracts/pages.md)

**Tests**: no new test. `tests/Unit/ViewModels/Docs` already walks every page, and is run after each phase.

**Every page task**: write the page with the `writer` skill from its brief in section 14 of docs/portal/ROADMAP.md as corrected by research.md, follow "Every page" in contracts/pages.md, then walk it with the means its row names. A page that cannot be walked is held, not published (plan.md, Order of work). Paths below are under `docs/portal/en/14-run-your-own-instance/`, written `14/`.

## Phase 1: Setup

- [ ] T001 Cut branch `2026-12-04-self-hosting-docs` from an up to date `main`
- [x] T002 Read the `writer` skill, and two existing pages of each type (navigation, how-to, reference, explanation) under docs/portal/en, for the voice and the directives

## Phase 2: Foundational

- [x] T003 Write `hosting.introduction` as the section index (`slug` and `section` both `run-your-own-instance`), with the parts of an instance, the licence and the reading order, in 14/1-introduction.md
- [x] T004 Run `php artisan test --compact tests/Unit/ViewModels/Docs`, and open the section in the portal of a local instance to confirm it is in the navigation and the search (FR-001, R1)

## Phase 3: User Story 1, run an instance from the published image (P1) MVP

**Independent test**: spec US1. Needs a container runtime on a clean machine.

- [x] T005 [US1] Read the tag names of `ghcr.io/monicahq/monica` from the registry and note the default variant and when to choose another, for 14/3-install.md
- [ ] T006 [US1] Walk the Docker Compose part of `hosting.install` (written 2026-12-05, never started) with its own compose example (R5, R6, MySQL, web, worker and scheduler all given `APP_KEY`, `APP_URL` and `MONICA_SELF_HOSTED=true`), what to keep between restarts, and the `/up` check, in 14/3-install.md
- [ ] T007 [P] [US1] Write the container half of `hosting.background-work`: what the worker and the scheduler do, what depends on each, the symptoms when one is missing, in 14/5-queue-and-scheduler.md
- [x] T008 [P] [US1] Write `admin.first-administrator` with `monica:make-administrator`, granting and removing administrators, and the rule on the last one, in 14/11-first-administrator.md
- [ ] T009 [US1] Walk T006 to T008 on a clean machine from top to bottom, including removing and recreating the containers, and time it against SC-001

## Phase 4: User Story 2, look up a setting (P1)

**Independent test**: spec US2.

- [x] T010 [US2] List every `env()` name read under config/ with its default, and mark which ones `InstanceSettingEnum` lets the admin space override, into the scratchpad
- [x] T011 [US2] Write `hosting.configuration` from T010: required settings first, then grouped by purpose, precedence and the return to the environment value, how each secret is generated, the encryption key warning, hosted only settings named as such (R9), in 14/6-configuration.md
- [x] T012 [US2] Compare the names in 14/6-configuration.md with T010 in both directions and resolve every difference (SC-002)

## Phase 5: User Story 3, administer a running instance (P2)

**Independent test**: spec US3, on a local instance with an administrator.

- [x] T013 [P] [US3] Write `admin.overview`: what the space is for, what an administrator never does, the administrator log, and a link to every admin page, in 14/12-admin-space.md
- [x] T014 [P] [US3] Write `admin.configuration`: changing a setting, reverting it, removing an orphan, the Telegram panel, in 14/13-admin-configuration.md
- [x] T015 [P] [US3] Write `admin.accounts`: storage limit, lifetime access, deactivation and reactivation, deletion with its warning before the step (research finding 8), in 14/14-manage-accounts.md
- [x] T016 [P] [US3] Write `admin.moderation` in 14/15-moderation.md
- [x] T017 [P] [US3] Write `admin.flags` with the Flags screen, `monica:switch-flag` and `monica:list-flags`, in 14/19-flags.md
- [x] T018 [P] [US3] Write `admin.other-areas`: support requests, assistant feedback, comments on What's new, the preview list and the billing status, hosted only ones named as such, in 14/21-other-admin-areas.md
- [ ] T019 [US3] Compare the pages of T008 and T013 to T018 with routes/administrator.php and confirm no task of the admin space is left out (SC-006)

## Phase 6: User Story 4, install on a server without containers (P2)

**Independent test**: spec US4. Needs a clean server.

- [ ] T020 [P] [US4] Write `hosting.requirements` from composer.json and .github/workflows/tests.yml, with the four supported databases (R7), in 14/2-requirements.md
- [ ] T021 [US4] Walk the source part of `hosting.install` (written 2026-12-05) on a clean server, up to HTTPS behind a reverse proxy, including the self hosted declaration, the key and the first administrator link, in 14/3-install.md
- [ ] T022 [US4] Add the server half to `hosting.background-work`: a supervisor configuration for the worker and a cron line for the scheduler, in 14/5-queue-and-scheduler.md
- [ ] T023 [US4] Walk T020 to T022 on a clean server, including a restart of the server

## Phase 7: User Story 5, back up and restore (P2)

**Independent test**: spec US5. Needs the instance of T009.

- [ ] T024 [US5] Write `hosting.backups`: the database, the uploaded files, the generated keys, the encryption key, and the restore steps in order, in 14/16-backups.md
- [ ] T025 [US5] Walk T024: back up an instance holding a contact, an uploaded file and a stored instance setting, restore it on a disposable instance, and find all three (SC-005)

## Phase 8: User Story 6, upgrade, watch and extend (P3)

**Independent test**: spec US6. Each page needs the outside account its row names.

- [ ] T026 [P] [US6] Write `hosting.upgrade` for both kinds of installation, backup first, saying that no two releases exist yet (R3), and walk it from `v6.0.0-preview.1` to a `main` image, in 14/17-upgrade.md
- [ ] T027 [P] [US6] Write `hosting.monitoring`: `/up`, `/api/status`, where logs go, error reporting, in 14/18-monitoring.md
- [ ] T028 [P] [US6] Write `hosting.email` and walk it against one mail provider, in 14/7-email.md
- [ ] T029 [P] [US6] Write `hosting.storage` and walk it against one S3 compatible bucket, in 14/8-storage.md
- [ ] T030 [P] [US6] Write `hosting.sign-in-options`: providers, passkeys, sign in links, the human check, closing registration, with Apple marked as not in the published image (R8), in 14/9-sign-in-options.md
- [ ] T031 [P] [US6] Read what `CheckSearchEngine` and `SearchRecords` do with the `database` driver, then write `hosting.search` with what the image offers without an engine, the admin screen and `monica:rebuild-search-index`, in 14/20-search.md
- [ ] T032 [P] [US6] Write `hosting.notification-channels`, opening with "not in the published image" (R8), in 14/10-notification-channels.md

## Phase 9: Polish

- [ ] T033 [P] Add one sentence and a link for the case where the instance is the cause, in docs/portal/en/12-troubleshooting/3-no-email.md, 4-reminder-not-received.md and 5-limit-reached.md (FR-026)
- [x] T034 [P] Check whether docs/portal/en/1-introduction.md lists sections by hand, and add this one if it does
- [ ] T035 Bring docs/portal/ROADMAP.md in step at the lines plan.md names: delivered and held pages, stale statements, and the defect candidates confirmed or dismissed while walking the pages (FR-028)
- [ ] T036 [P] Add a "Run your own instance" paragraph naming both registries in README.md, and one sentence under the title of docs/DEVELOPER_SETUP.md (FR-030)
- [ ] T037 Search the 21 pages for a dash used as punctuation, a real secret and a link written as a path, and set each `last_updated` to the day the page was walked
- [ ] T038 Read the `changelog` skill and write a What's new entry only if it asks for one (R11)
- [ ] T039 Run the definition-of-done skill, then the ten operator questions of SC-004 from the introduction

## Dependencies

- T003 and T004 block every story. T010 and T011 block nothing but are linked to from every page, so US2 goes before the pages that cite settings are finished.
- US1 before US5 and before T026, T027: they start from the instance of T009.
- T007 before T022: same file. US3 needs only a local instance and T008.
- Phase 9 comes last. T035 needs every walk done.

## Parallel examples

- US1: T007 with T008, while T006 is written.
- US3: T013 to T018 together, then T019.
- US6: T026 to T032 together, as each outside account becomes available.

## Strategy

MVP is Phase 2 plus US1 and US2: a reader starts an instance from the image and looks up its settings. US3 needs no outside environment and can be written first. The pull request carries the pages that were walked; a held page is listed in the roadmap with what it waits for.
