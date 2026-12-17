# Research: Serve Monica from a long lived application server

## R1. Package

- **Decision**: `laravel/octane` 2.x in `require` (the image needs it), installed with
  `php artisan octane:install --server=frankenphp`, which writes `config/octane.php`. The listener lists
  stay as Octane ships them; Monica appends its own entries to `RequestReceived`, after the config
  reset. Those listeners implement `ShouldBeDiscovered` and answer `false`, because Laravel otherwise
  discovers `app/Listeners` by itself and would run them twice.
- **Rationale**: the Composer dry run resolves with no conflict (latest 2.x is v2.28.0).

## R2. Image

- **Decision**: `resources/docker/octane-frankenphp/Dockerfile` on `dunglas/frankenphp` for PHP 8.5, with the
  same extensions, opcache settings, limits, `www-data` user, Bun build stage and `.env.docker` as the
  apache image. `CMD ["php", "artisan", "octane:frankenphp", "--host=0.0.0.0", "--port=80",
  "--caddyfile=/etc/frankenphp/Caddyfile"]`, with `setcap cap_net_bind_service` on the binary so the
  `www-data` user can bind port 80, as the FrankenPHP documentation describes for a non root user.
- **Confirmed at the first build (2026-12-15)**: the tag `php8.5-trixie` exists, and `apcu`,
  `memcached` and `redis` build on its thread safe PHP. The image adds `pcntl`, which
  `octane:frankenphp` needs to start, and the base image already grants the bind capability.

## R3. Entrypoint

- **Decision**: `entrypoint.sh` also runs its preparation (storage folders, sqlite file, key, database
  wait, `monica:setup`, seed) when the command contains `octane:frankenphp`.
- **Rationale**: the gate matches `apache*` and `php-fpm` only. No other image passes that command.

## R4. Visitor address and scheme (FR-008, proven by `quickstart.md` step 4)

- **Decision**: the image ships a Caddyfile copied from Octane's stub, adding
  `servers { trusted_proxies static private_ranges  trusted_proxies_strict  client_ip_headers X-Real-IP X-Forwarded-For }`
  and `env REMOTE_ADDR {client_ip}`. Without the strict reading, the leftmost forwarded address wins,
  and a visitor chooses that one.
  Scheme and host keep coming from Laravel's `trustProxies` in `bootstrap/app.php`, unchanged.
- **Rationale**: the apache image resolves the visitor from `X-Real-IP` sent by a private range with
  `mod_remoteip`, before PHP. Nothing in Laravel reads `X-Real-IP`, so the server has to.
- **Trailing slash**: Caddy does not read `public/.htaccess`, so the Caddyfile repeats its 301 from
  `/path/` to `/path`, except for `/dav` and existing folders.

## R5. Limits (FR-005, FR-006, FR-007)

| Limit | apache image | octane-frankenphp image |
| --- | --- | --- |
| `memory_limit`, `upload_max_filesize`, `post_max_size` | `PHP_MEMORY_LIMIT`, `PHP_UPLOAD_LIMIT` | same variables, same ini |
| Request body | `LimitRequestBody` 1 GiB | none in Caddy; `post_max_size` binds both |
| Time per request | PHP default 30 s | `octane.max_execution_time` 0, no limit |
| Requests per process | none | Octane default `max_requests` (500) |

Worker count stays Octane's `auto`: FrankenPHP starts two per processor (12 on 6, read 2026-12-15).
Thread safe PHP counts elapsed time where the apache image counts processor time: with Octane's 30
seconds, a request waiting 40 seconds and an upload taking 44 seconds both failed. The limit is
removed by decision (2026-12-15), so a request that never ends holds its worker.

## R6. State that outlives a request

Audited: statics in `app/`, every registration in `app/Providers`, values read at boot, middleware
that sets global state, Pennant, MCP, Sanctum, Passport, Socialite, Cashier, Sabre.

| State | Where | Under Octane | Decision |
| --- | --- | --- | --- |
| Instance settings | `AppServiceProvider::applyInstanceSettings()` | fixed at worker boot; admin changes never reach a running worker | `InstanceSettings::apply()` on `RequestReceived` (one cache read); it also takes over `auth.guards.web.remember`, derived today in the provider |
| Readable address preference of other accounts | `Account::$readableAddresses` | kept for the life of the process | `Account::forgetAddressPreferences()` on `RequestReceived` |
| DAV address book backend | `DavServiceProvider::addressBooks()` `once()` on the provider | grows per request | covered by Octane's `FlushOnce` on `OperationTerminated`; keep it |
| Locale | `SetLocale`, `SetApiLocale`, `LocaleResolution` | carried to routes without the middleware | reset by Octane's `prepareApplicationForNextRequest()`; keep it |
| Paginator resolver | `MirrorsAnApiCapability` | rebound by the MCP call | reset by Octane's paginator listener; keep it |
| Pennant answers | `FeatureManager` | memoised | flushed by Pennant on `RequestReceived` |
| CommonMark environment | `KnowledgeMarkdown::$environment` | holds `app.url` host only | no change |
| Locale keyed catalogues | `CountryCodes`, `CurrencyCodes`, `LocaleCollation`, others | fixed data | no change |

No static or singleton holds the signed in user, the request or a token.

## R7. Testing (FR-012, SC-002, SC-003)

Feature tests run requests through Octane's `FakeWorker` and `FakeClient`, one application instance,
two requests in turn: one per kind of state in FR-003 and R6 that varies, and one for a request that
fails halfway. SC-002 and SC-003 are measured once on the built image, started with one worker and a
raised `--max-requests`; the image's own command does not change.

## R8. CI and documentation (FR-013, FR-010)

- **CI**: `octane-frankenphp` joins the matrix of `.github/workflows/docker.yml`. The scheduler check skips
  it; `tests/docker/tests/octane-frankenphp.sh` starts it
  with the sqlite default, then checks the sign in page, Octane and the Caddyfile rules.
- **Docs**: a section in the installation page of the portal, in every locale; a changelog entry.
