---
id: hosting.configuration
title: Configuration reference
description: Look up every setting an instance reads from its environment, with its default, what it does, and whether the admin space can change it.
slug: configuration-reference
section: run-your-own-instance
last_updated: 2026-12-31
---

# Configuration reference

Every setting Monica reads from its environment: what it does, its default, and whether an administrator can change it from the admin space. The settings an instance cannot start without come first.

*For operators of a self hosted instance.*

## How a setting reaches Monica

Monica reads its settings from environment variables. On a server, you write them in a file named `.env` at the root of the installation, starting from a copy of `.env.example`. In a container, you pass them to the container.

Monica compiles its configuration when it is set up for production. After you change a value on a server, run `php artisan monica:setup --build` again, then restart the queue workers, which read their settings once when they start.

### The admin space comes first

Some settings can also be changed from the admin space, on the **Instance settings** screen. The **Admin space** column of each table says which ones. For those:

- A value saved from the admin space wins over the value in the environment.
- Reverting the setting in the admin space removes the saved value, and the value in the environment applies again.
- A change reaches the web application at once, and a queue worker within a minute.

@doc(admin.configuration) explains the screen.

## Settings every instance needs

| Setting | Default | What it does |
| --- | --- | --- |
| `APP_KEY` | None. **Required** | The encryption key of the instance. See below. |
| `APP_URL` | `http://localhost`. **Required** | The public address of the instance, such as `https://monica.example.com`. Monica builds its links from it, and passkeys are tied to its host. |
| `APP_ENV` | `production` | `production` for an instance people use. Outside `local` and `testing`, Monica writes every link with `https`, so the instance has to be served over HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Required** | Set it to `true`. Accounts then have no limit on vaults, contacts or storage, nothing is offered for sale, and AI assistants have no rate limit. It is shown in the admin space and cannot be changed there. |
| `DB_CONNECTION` | `sqlite` | Which database holds the data: `sqlite`, `mysql`, `mariadb` or `pgsql`. See Database below. |
| `APP_TRUSTED_PROXIES` | None | **Required behind a reverse proxy.** The addresses or ranges of the proxies in front of the instance, separated by commas, or `*` to believe whichever one connects. Without it, Monica takes the proxy for the visitor and ignores what the proxy says about the request. |

### The encryption key

`APP_KEY` encrypts what Monica stores encrypted in its database, starting with every setting saved from the admin space, and signs the links it emails.

Generate one with either command, and keep the `base64:` prefix:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Give the same key to every process of the instance: the web application, the queue worker and the scheduler.

:::warning
Keep a copy of `APP_KEY` outside the server. If you lose it, or replace it without keeping the old one as described below, the settings saved from the admin space and everything else Monica encrypted can no longer be read, and no backup of the database brings them back.
:::

To change the key, put the new one in `APP_KEY` and the old one in `APP_PREVIOUS_KEYS`. Monica encrypts with the new key and can still read what the old one encrypted. `APP_PREVIOUS_KEYS` takes several keys separated by commas.

Passkeys rely on `PASSKEYS_USER_HANDLE_SECRET`, which takes the value of `APP_KEY` unless you set it. Before you change `APP_KEY`, set `PASSKEYS_USER_HANDLE_SECRET` to the old key, so that the passkeys people already registered keep the secret they were created with.

## The application

| Setting | Default | What it does | Admin space |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | The name shown in page titles and emails. | No |
| `APP_DEBUG` | `false` | Shows the detail of an error on screen. Keep it `false` on an instance people use, since that detail includes parts of your configuration. | No |
| `APP_LOCALE` | `en` | The language used when nothing says which one the reader wants. | No |
| `APP_FALLBACK_LOCALE` | `en` | The language used for a sentence that has no translation. | No |
| `APP_TRUSTED_HOSTS` | None | Regular expressions, separated by commas, naming the hosts the instance answers on besides the host of `APP_URL` and its subdomains. Once set, a request for any other host is refused. | No |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Set it to `true` when the instance is served through Cloudflare. Its address ranges are then trusted next to `APP_TRUSTED_PROXIES`. Run `php artisan cloudflare:reload` after changing either. | No |
| `APP_PREVIOUS_KEYS` | None | Earlier values of `APP_KEY`, separated by commas. | No |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Where the state of `php artisan down` is kept. | No |
| `MONICA_INSTANCE` | The host of `APP_URL` | The name the instance reports at `/api/status`. | No |
| `MONICA_VERSION` | The release installed | The version the instance reports at `/api/status`. Leave it unset. | No |
| `MONICA_COMMIT` | The commit installed | The commit `monica:setup` compares to decide whether the reference data needs seeding again. Leave it unset. | No |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Where the terms of use of your instance live. | No |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Where the privacy policy of your instance lives. | No |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | The public site the header of this guide links to. | No |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Whether search engines may list the pages anybody can read: this guide, the developer documentation and the marketplace. Every other page is left out whatever this says. | No |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | None | How many days the visits of a sharing link are kept. Empty keeps every visit. | No |
| `MONICA_SUPPORT_ENABLED` | `false` | Whether people may write to the administrators from inside Monica. | No |
| `MONICA_CHANGELOG_ENABLED` | `false` | Whether the instance shows What’s new, with its votes and comments. | Yes |
| `TESTIMONIALS_ENABLED` | `false` | Whether people may share a testimonial for the administrators to review and publish on the website. | Yes |

## Database

| Setting | Default | What it does |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` or `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` for SQLite, `laravel` otherwise | The path of the SQLite file, or the name of the database. |
| `DB_HOST` | `127.0.0.1` | The host of the database server. |
| `DB_PORT` | `3306`, or `5432` for PostgreSQL | The port of the database server. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, empty | The account Monica connects with. |
| `DB_URL` | None | The whole connection as one address, in place of the settings above. |
| `DB_SOCKET` | None | A Unix socket, for MySQL and MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` and `utf8mb4_unicode_ci` for MySQL and MariaDB, `utf8` for PostgreSQL | The character set and the collation of the connection. |
| `MYSQL_ATTR_SSL_CA` | None | The certificate authority file, to reach MySQL or MariaDB over TLS. |
| `DB_SSLMODE` | `prefer` | How PostgreSQL uses TLS. |
| `DB_FOREIGN_KEYS` | `true` | Whether SQLite enforces foreign keys. Leave it on. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | How long the query behind a smart list may run on MySQL, MariaDB or PostgreSQL before it is abandoned. SQLite has no such limit. |

None of these can be changed from the admin space.

## Sessions and cache

| Setting | Default | What it does |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Where sessions are kept: `database`, `file`, `redis` or `memcached`. |
| `SESSION_LIFETIME` | `120` | How many minutes a session lasts without activity. |
| `SESSION_ENCRYPT` | `false` | Whether the content of a session is encrypted where it is kept. |
| `SESSION_DOMAIN` | None | Only needed to share the session cookie with subdomains. |
| `SESSION_SECURE_COOKIE` | None | Set it to `true` to send the session cookie over HTTPS only. |
| `SESSION_COOKIE` | The name of the application followed by `-session` | The name of the session cookie. |
| `CACHE_STORE` | `database` | Where the cache is kept: `database`, `file`, `redis`, `memcached` or `dynamodb`. |
| `CACHE_PREFIX` | Built from `APP_NAME` | Only needed when several applications share one cache. |
| `PENNANT_STORE` | `database` | Where the state of flags is kept. Leave it as it is. |
| `REDIS_CLIENT` | `phpredis` | The PHP extension Monica reaches Redis with. Leave it as it is. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | The Redis server, when the cache, the sessions or the queue use Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | None | The account Monica connects to Redis with. |
| `REDIS_URL` | None | The whole Redis connection as one address. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | None | How the Redis cache stores its values: `php`, `igbinary`, `msgpack` or `json`, then `lzf`, `zstd` or `lz4`. The PHP Redis extension must be built with the one you choose. Run `php artisan cache:clear` after changing either. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | The Memcached server, when the cache or the sessions use it. |

None of these can be changed from the admin space.

## Background work

| Setting | Default | What it does |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Where background work waits: `database`, `redis`, `sqs` or `sync`. With `sync`, nothing waits: the work is done during the request that asked for it, and no queue worker is needed. `.env.example` and the published container image both set `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | The name of the queue behind each of the three priorities Monica sends its work at. Change a name while its queue is empty, then restart the workers. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Where work that failed is recorded. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | The main database, `jobs`, `default`, `90` | The `database` queue: its connection, its table, its default queue, and how many seconds pass before work that did not finish is tried again. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | The same for the `redis` queue. |

None of these can be changed from the admin space.

## Email

| Setting | Default | What it does | Admin space |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | What carries the email: `smtp`, `resend`, `sendmail` or `ses`. `log` sends nothing and writes each email to the log. | Yes |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | The SMTP server. | Yes |
| `MAIL_SCHEME` | None | The scheme of the SMTP connection, such as `smtps`. | Yes |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | None | The account of the SMTP server, from your mail provider. | Yes |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, the value of `APP_NAME` | The address and the name email is sent from. | Yes |
| `RESEND_API_KEY` | None | The key of your Resend account, from its dashboard, when `MAIL_MAILER` is `resend`. | Yes |
| `RESEND_WEBHOOK_SECRET` | None | The signing secret of the Resend webhook, from its dashboard. Without it, the delivery reports Resend sends are ignored. | Yes |
| `MAIL_URL` | None | The whole SMTP connection as one address. | No |
| `MAIL_EHLO_DOMAIN` | The host of `APP_URL` | The name Monica introduces itself with to the SMTP server. | No |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | The command of the `sendmail` mailer. | No |
| `MAIL_LOG_CHANNEL` | None | The log channel the `log` mailer writes to. | No |

The `ses` mailer uses the `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` and `AWS_DEFAULT_REGION` settings listed under Files.

## Files

| Setting | Default | What it does | Admin space |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Where uploaded files are kept: `local` for the `storage/app/private` folder of the installation, `s3` for a bucket. | No |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | None | The credentials of the bucket, from your storage provider. | No |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | None | The bucket and its region. | No |
| `AWS_ENDPOINT` | None | The address of a storage service that is compatible with S3 and is not Amazon’s. | No |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Set it to `true` for services such as MinIO. | No |
| `AWS_URL` | None | The public address of the bucket, when it differs from the endpoint. | No |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | The largest single upload. Keep it under `upload_max_filesize` and `post_max_size` in the PHP configuration. | Yes |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | None | The longest side, in pixels, a JPEG, PNG or WebP photo added to an image field may keep. A larger one is scaled down and saved as WebP, without its EXIF data, and the original is not kept. Empty keeps every photo as uploaded. | No |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | How many days a file nothing points at is kept before it is removed. Keep it at 30 or more, the number of days a deleted record waits in the trash. | Yes |

## Signing in

| Setting | Default | What it does | Admin space |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Whether somebody may create an account. People who already have one are not affected. | Yes |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Whether a visitor may leave an email address to wait for an account while registration is closed. An administrator admits them from the **Waiting list** of the admin space. | Yes |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Whether somebody may sign in with a link emailed to them. | Yes |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | How long a sign in link works. | Yes |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | How long somebody who ticks “remember me” stays signed in. | Yes |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | How many seconds a confirmation of identity lasts before a sensitive change asks for it again. | No |
| `TURNSTILE_ENABLED` | `false` | Whether Cloudflare Turnstile keeps robots away from the public forms. | No |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | None | The keys of your Turnstile widget, from the Cloudflare dashboard. | No |
| `PASSKEYS_USER_HANDLE_SECRET` | The value of `APP_KEY` | A secret passkeys rely on. See the encryption key above before you change `APP_KEY`. | No |

### Signing in through an outside provider

A provider is offered once all of its settings are filled in. Create the client identifier and the secret in the provider’s own console, and register `/sso/{name}/callback` there as the return address, under the address of your instance. All of these settings can be changed from the admin space.

| Provider | `{name}` | Settings |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, and `ENTRA_TENANT` (default `common`, which accepts any Microsoft account) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, and `OKTA_AUTH_SERVER` for a custom authorization server |
| Any other OpenID Connect provider | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (the name on the button), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, or `APPLE_CLIENT_SECRET` in place of the key |

Apple needs the `socialiteproviders/apple` package, which the published container image does not carry. Without it, Apple is not offered.

Each provider also reads a return address you rarely need to set, and which the admin space cannot change: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Reminders and notifications

| Setting | Default | What it does | Admin space |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | How far ahead the dates of reminders are prepared. | Yes |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | How many times a notification that was refused is tried. | Yes |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | How many failures switch a channel off. | Yes |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | How long a notification is kept. | Yes |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | How long the code that proves a phone number works. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | How many tries a code allows. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | How many times a code is sent. | No |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | How long somebody waits before asking for the code again. | No |
| `TELEGRAM_BOT_TOKEN` | None | The token of the Telegram bot of your instance, from BotFather. | Yes |
| `TELEGRAM_BOT_URL` | None | The public address of the bot, such as `https://t.me/YourBot`. | Yes |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | None | The secret proving a call really came from Telegram. Generate it with `openssl rand -hex 32`. | Yes |
| `VONAGE_KEY`, `VONAGE_SECRET` | None | The credentials of your Vonage account, for text messages. Whoever runs the instance pays for what is sent. | Yes |
| `VONAGE_SMS_FROM` | None | The sender a recipient sees. Some countries refuse anything that is not a real number. | Yes |

Telegram needs the `laravel-notification-channels/telegram` package and text messages need `laravel/vonage-notification-channel`. The published container image carries neither. Without its package, a channel is listed and says it is unavailable.

## API, assistants and phones

| Setting | Default | What it does | Admin space |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | How many items one page of an API list holds when the caller asks for nothing. | Yes |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | The largest page a caller may ask for. | Yes |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | The same two numbers for the list of contact summaries. | No |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | How many days the integration activity is kept: every request API keys, connected apps and AI assistants made. The older `MONICA_MCP_CALL_RETENTION_IN_DAYS` is still read when this one is not set. | No |
| `LARAVELSABRE_ENABLED` | `true` | Whether phones and other apps may synchronise over CardDAV and CalDAV. | No |
| `MONICA_CARDDAV_REQUESTS_PER_MINUTE` | `60` | How many requests the phones and other apps of one person may send in a minute to synchronise. Raise it when a phone reports too many requests. `0` sets no limit. An empty, negative or invalid value counts as `60`. | No |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | None | The oldest version of each mobile app the instance accepts, such as `1.2.0`. Empty accepts every version. | No |

The keys that sign the tokens of connected assistants are two files, `storage/oauth-private.key` and `storage/oauth-public.key`. `php artisan monica:setup` creates them when they are missing. To supply them through the environment instead, set `PASSPORT_PRIVATE_KEY` and `PASSPORT_PUBLIC_KEY`.

## Search

| Setting | Default | What it does |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | The search engine: `database`, `meilisearch`, `typesense`, `algolia`, or `null` to switch search off. `database` needs nothing else and does not tolerate typing mistakes. |
| `SCOUT_PREFIX` | None | A prefix for the names of the indexes, when several instances share one engine. |
| `SCOUT_QUEUE` | `true` | Whether records are indexed in the background. |
| `SCOUT_QUEUE_CONNECTION` | The value of `QUEUE_CONNECTION` | The queue connection indexing uses. |
| `FULL_TEXT_INDEX` | `true` | Whether the `database` engine uses the full text indexes of MySQL, MariaDB and PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, none | The Meilisearch server and its key. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, a placeholder | The Typesense server and its key. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | None | The identifiers of your Algolia application. |

After choosing an engine, run `php artisan monica:rebuild-search-index`. Meilisearch, Typesense and Algolia each need a client package, and the published container image carries none of them. None of these settings can be changed from the admin space.

## Logs and error reports

| Setting | Default | What it does |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Where logs go: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` or `null`. The published container image sets `stderr`. |
| `LOG_STACK` | `single` | The channels the `stack` channel writes to, separated by commas. |
| `LOG_LEVEL` | `debug` | The least serious message that is kept. `warning` or `error` keeps the files small. |
| `LOG_DAILY_DAYS` | `14` | How many days the `daily` channel keeps. |
| `SENTRY_LARAVEL_DSN` | None | The address of your Sentry project. Errors are sent there once it is set. `SENTRY_DSN` is read when this one is empty. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | None | The environment and the release an error report carries. |
| `SENTRY_SAMPLE_RATE` | `1.0` | The share of errors that is sent. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | None | The share of requests that is traced and profiled. Nothing is traced while they are empty. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, none | Whether Laravel Nightwatch watches the instance, and the token of your Nightwatch account. While it is on, run `php artisan nightwatch:agent` next to the application. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | The share of requests Nightwatch traces. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Whether what a form carried is kept in a trace. Leave it off: a form submitted to Monica is somebody’s address book. |

None of these can be changed from the admin space.

## Settings for monicahq.com only

These settings shape what monicahq.com sells. A self hosted instance ignores the limits and offers nothing for sale, so leave them unset.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

The four limits and `CASHIER_CURRENCY` appear on the **Instance settings** screen of the admin space.

## Settings for development only

These exist for people who work on Monica itself. Leave them unset on an instance people use.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope is a debugging tool, off by default: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Settings you can leave alone

Monica reads these too. Each one tunes a service named above, or wires a part of the framework, and its default suits an instance. They are listed so that every name Monica reads is on this page. The files under `config/` in the repository say what each one does.

- **Authentication.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessions.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Other mail services**, which need a package Monica does not install. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Other queues.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, which Monica does not support. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, for the `main-octane-frankenphp` image. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP apps.** `OPENAI_APPS_CHALLENGE_TOKEN`, the token OpenAI gives to verify the domain of the MCP server. Leave it empty unless you publish an app.
- **Logs.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Search.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Text messages.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
