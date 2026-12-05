# Pages of the section

Folder `docs/portal/en/14-run-your-own-instance/`, `section: run-your-own-instance`. The brief of each
page is under its id in section 14 of `docs/portal/ROADMAP.md`, corrected by [research.md](../research.md).
"Verified with" names a row of the verification table there: T portal tests and local reading, C a
container runtime, S a clean server, A outside accounts.

| File | Id | Type | Reader | Requirements | Verified with |
| --- | --- | --- | --- | --- | --- |
| `1-introduction.md` | `hosting.introduction` | Navigation | Operator | FR-001, FR-002 | T |
| `2-configuration.md` | `hosting.configuration` | Reference | Operator | FR-011 to FR-016 | T |
| `3-install.md` | `hosting.install` | How-to | Operator | FR-005, FR-007, FR-009 | C, S |
| `4-requirements.md` | `hosting.requirements` | Reference | Operator | FR-006 | T, S |
| `5-queue-and-scheduler.md` | `hosting.background-work` | How-to | Operator | FR-008 | C, S |
| `6-email.md` | `hosting.email` | How-to | Operator | FR-024 | A |
| `7-storage.md` | `hosting.storage` | How-to | Operator | FR-024 | A |
| `8-sign-in-options.md` | `hosting.sign-in-options` | How-to | Operator | FR-024, FR-025 | A |
| `9-notification-channels.md` | `hosting.notification-channels` | How-to | Operator | FR-024, FR-025 | A |
| `10-first-administrator.md` | `admin.first-administrator` | How-to | Operator | FR-009, FR-019 | T |
| `11-admin-space.md` | `admin.overview` | Explanation | Administrator | FR-017, FR-018 | T |
| `12-admin-configuration.md` | `admin.configuration` | How-to | Administrator | FR-014, FR-018 | T |
| `13-manage-accounts.md` | `admin.accounts` | How-to | Administrator | FR-018, FR-020 | T |
| `14-moderation.md` | `admin.moderation` | How-to | Administrator | FR-018 | T |
| `15-backups.md` | `hosting.backups` | How-to | Operator | FR-021 | C |
| `16-upgrade.md` | `hosting.upgrade` | How-to | Operator | FR-022 | C, S |
| `17-monitoring.md` | `hosting.monitoring` | How-to | Operator | FR-023 | C |
| `18-flags.md` | `admin.flags` | How-to | Administrator | FR-018, FR-019 | T |
| `19-search.md` | `hosting.search` | How-to | Operator | FR-018, FR-019, FR-024, FR-025 | T, A |
| `20-other-admin-areas.md` | `admin.other-areas` | Reference | Administrator | FR-018 | T |

The numbers above are the final reading order. The writer skill wants the files of a section numbered
without a gap, so while pages are held the written ones are numbered 1 to N in this order, and renumbered
when a held page lands. Ids and slugs do not move. Asked by the maintainer on 2026-12-05: one page,
`hosting.install` (3), replaces `hosting.install-docker` and `hosting.install-server` and follows the
reference. Its source install was run in a throwaway copy (SQLite, production, `/up` answers), without
a web server, a worker unit or cron. Its Compose file was parsed by `docker compose config` and never
started. Written on 2026-12-04 from source: `hosting.introduction` (1), `hosting.configuration` (2).
Walked on 2026-12-05 on a local instance: `admin.first-administrator` (4), `admin.overview` (5),
`admin.configuration` (6), `admin.accounts` (7), `admin.moderation` (8), `admin.flags` (9),
`admin.other-areas` (10). Read on screen but not performed: Stripe, Telegram, secrets, the warnings on
a second Save, an index rebuild, notes and status moves.

## Not in the roadmap, added by R10

- `admin.flags`: the Flags screen and `monica:switch-flag`, `monica:list-flags`.
- `hosting.search`: choosing a search engine, the admin screen and `monica:rebuild-search-index`.
- `admin.other-areas`: support, assistant feedback, What's new comments, the preview list and billing.
- Granting and removing administrators goes in `admin.first-administrator`. The administrator log goes
  in `admin.overview`.

## Left out

`contributing.overview` (roadmap `19-contribute.md`): the spec puts a contributor guide out of scope.

## Every page

- Frontmatter with the five required keys and `last_updated`, and a first heading equal to `title`.
- The first paragraph is the lead. The second is the applicability sentence of R4.
- Links to other pages as `@doc(id)`, never by path.
- No dash used as punctuation, no real secret, and every number an instance can change stated as a default.
