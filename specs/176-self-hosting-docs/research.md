# Research: Self Hosting Documentation

Read in the repository on 2026-12-04. Nothing here was run: no container was started.

## Decisions

| # | Decision | Rationale | Rejected |
| --- | --- | --- | --- |
| R1 | The section is a new folder, `docs/portal/en/14-run-your-own-instance`, with no change to the portal | `PortalCatalogue::pages()` finds any `NN-folder`, and a page whose `slug` equals its `section` is the section index. `portal.blade.php` loops over `sections()` for the navigation and carries the search field. `PortalCatalogueTest` then checks frontmatter, unique ids, links and the index for free | A separate site or a `docs/` file outside the portal |
| R2 | The current product has one version label, `v6.0.0-preview.1` | It is the only tag `git tag --merged HEAD` returns. `v4.*` and `v5.0.0-beta.*` are not ancestors of `main` | Treating `v4.1.2` as the last stable release |
| R3 | The upgrade page is written from the procedure and walked from the preview label to a `main` image. It says no two releases exist yet | R2 | Holding the page back until a second release |
| R4 | The applicability wording is one sentence in italics as the second paragraph: "For operators of a self hosted instance." or "For administrators of an instance." | Roadmap F7 asks for a convention in the body. The first paragraph is the lead, which `portal.blade.php` prints in large type under the title, so the sentence comes right after it. The frontmatter reader accepts no new key without a code change | A new frontmatter key and a badge |
| R5 | The documentation gives its own compose example, inside the Docker page, with MySQL as its database (R7) | `compose.yaml` mounts a checkout and reads its `.env`. An example file in the repository would be a second thing to keep in step | Shipping `compose.production.yaml` |
| R6 | The example passes `APP_KEY`, `APP_URL` and `MONICA_SELF_HOSTED=true` to the web, worker and scheduler containers alike | Findings 1 and 2 | Letting the entrypoint generate the key |
| R7 | Databases stated as supported: SQLite, MySQL, PostgreSQL and MariaDB | `.github/workflows/tests.yml` runs the suite on `sqlite`, `mysql` and `pgsql`. MariaDB is the maintainer's decision of 2026-12-04, and CI does not test it | The roadmap's "CI runs MySQL only", which is stale |
| R8 | The pages for Telegram, text messages and Apple sign in open with "not in the published image" | Finding 4. FR-025 | Leaving them out |
| R9 | The reference is built from `config/*.php` and `.env.example`, and SC-002 is checked by a throwaway comparison of the `env()` names against the page, not by a test. A setting that only makes sense on the hosted service is listed, named as such and not explained. The baseline is every `env()` name under `config/` (398 on 2026-12-04) plus three names packages read that an operator sets: `RESEND_WEBHOOK_SECRET`, `PASSPORT_PRIVATE_KEY`, `PASSPORT_PUBLIC_KEY`. Deviation from FR-011: hosted only, development only and vendor tuning names are listed by name, without effect or default | A permanent test would fail on every internal variable an operator is not meant to set | A test in the suite |
| R10 | Admin pages follow `routes/administrator.php`, not the roadmap, which lacks flags, support, agent feedback, What's new comments, the preview list and billing | FR-018 says "at writing time" | Roadmap inventory as is |
| R11 | No What's new entry | The `changelog` skill covers changes people using Monica notice inside the product. To confirm with the skill at implementation | |

## Findings that the pages must state

1. **The key.** `resources/docker/entrypoint.sh` runs `key:generate` when `APP_KEY` is empty, only when the command is Apache or FPM, and writes into the container's own `.env`. A container that is recreated gets a new key, and the worker and scheduler get none. Candidate defect.
2. **Not self hosted by default.** `config/monica.php` reads `MONICA_SELF_HOSTED` with `false` as the default, and `resources/docker/.env.docker` does not set it. It also sets `QUEUE_CONNECTION=sync` and `DB_CONNECTION=sqlite`.
3. **Search.** `config/scout.php` defaults to the `database` driver. The clients for Meilisearch and Typesense are in `require-dev` and Algolia is only suggested, so the image carries no typo tolerant engine. What a person sees without one was not read. `hosting.search` settles it. Candidate defect.
4. **Optional packages.** `laravel-notification-channels/telegram`, `laravel/vonage-notification-channel` and `socialiteproviders/apple` are in `require-dev`, and the image runs `composer install --no-dev`. The roadmap says Microsoft needs an extra package (D26). It does not: Microsoft is `entra` in `config/oidc.php`, next to Keycloak, Auth0 and Okta, and the image offers all four. Apple is the only provider the image lacks.
5. **No health check in the image.** The Dockerfile declares no `HEALTHCHECK`. The development compose file polls `/up`. Candidate defect.
6. **Worker and scheduler are scripts of the image**: `queue.sh` (`high,default,low`) and `cron.sh` (crontab of user `monica`).
7. **D18 is partly fixed.** The health check now polls port 80 and the crontab belongs to `monica`. The other sub claims are checked when the Docker page is verified.
8. **The admin space deletes accounts** (`admin.accounts.destroy`). The roadmap says it cannot.
9. **Image tags.** `docker.yml` builds `apache`, `fpm` and `fpm-alpine`, pushes on `main` and on tags, with a flavour suffix and `latest` for apache on `main`. The exact tag names are read from the registry, not derived from the workflow.

## Answered by the maintainer on 2026-12-04

| Question | Answer |
| --- | --- |
| Is `ghcr.io/monicahq/monica` public | Yes. Its tag names are read from the registry when the Docker page is written |
| What Docker Hub `library/monica` is | It will carry this product too. The pages name both registries, ghcr.io first, and say which labels on Docker Hub are this product once it publishes them. The readme badge stays |

## Verification each page needs (FR-010)

| Means | Pages | Available in a development session |
| --- | --- | --- |
| Portal tests, config comparison, reading the admin screens locally | Every page; `hosting.configuration`; `admin.*` | Yes |
| A container runtime on a clean machine | Docker install, background work, backups, upgrade, monitoring | No |
| A clean server with a web server and a database | Server install, requirements | No |
| Outside accounts: SMTP provider, S3 bucket, OAuth application, Turnstile, a search engine, Telegram bot, Vonage | Email, storage, sign in options, search, notification channels | No |
