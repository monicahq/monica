# Quickstart: validate the long lived server

Run from the repository root, on a machine with Docker.

## 1. Tests

```bash
php artisan test --compact tests/Feature/Octane
```

Expected: every isolation test passes (FR-012). Then the whole suite passes unchanged (SC-001).

## 2. Build and start the image

```bash
docker build --file resources/docker/octane-frankenphp/Dockerfile --tag monica:octane-frankenphp .
```

```bash
docker run --detach --name monica-octane --publish 8080:80 monica:octane-frankenphp
```

Expected: the log shows the database step of `entrypoint.sh`, then FrankenPHP listening on port 80.

## 3. Health check

```bash
curl --silent --output /dev/null --write-out '%{http_code}\n' http://localhost:8080/up
```

Expected: `200` (User Story 2, scenario 5). The same check runs in CI (FR-013).

## 4. Visitor address, scheme and trailing slash

Start the container again with `--env APP_TRUSTED_PROXIES=*`, then:

```bash
curl --silent --header 'X-Real-IP: 203.0.113.7' --header 'X-Forwarded-Proto: https' http://localhost:8080/login
```

Expected: links start with `https`; after signing in with the same headers, the account log records
`203.0.113.7` (FR-008); `/login/` answers a 301 to `/login` (research R4).

## 5. Waiting, isolation and memory (FR-006, SC-002, SC-003)

In a throwaway build, add a route that sleeps 40 seconds. Expected: it answers on both images.

Start the image with its own command plus `--workers=1 --max-requests=20000`. Send 10,000 requests
alternating between a French account with a flag on and an English one with it off, in different time
zones. Read `docker stats --no-stream` after 100 and after 5,000 requests.

Expected: every response carries its own account's language, dates and flag answer; memory after
5,000 requests is at most 25% above the reading after 100.

## 6. Every surface (SC-004)

Follow the new section of `docs/portal/en/14-run-your-own-instance/3-install.md` on a clean machine,
then walk every surface FR-004 lists, each sign in method and webhook included, plus an upload of the
largest accepted size and an account export. Expected: each behaves as under the apache image.

## Results, 2026-12-15

| Check | Result |
| --- | --- |
| SC-002 | 10,000 requests on one worker, 0 wrong language, time zone, flag answer or vault name |
| SC-003 | 191.5 MiB after 100 requests, 201.2 MiB after 5,000 (5% more), 205.6 MiB after 10,000 |
| SC-004 | The documented Compose file starts, with `app` on this image and `queue` and `cron` on apache |
| FR-006 | On the image, a 40 second wait and a 44 second upload both finish. With a 30 second limit both failed |
| FR-008 | A session opened with `X-Real-IP: 203.0.113.7` records that address |

Surfaces exercised on that instance: password sign in, pages, API, MCP, CardDAV, a 480 MB upload
(refused by validation, not by the server), an account export and its download, and a flag switched
between two requests. Date and number formats were compared in the tests only, not in the 10,000
requests. Not exercised: passkeys, magic links, sign in through a provider, two factor codes, and the
Stripe and Telegram webhooks with a real payload.
