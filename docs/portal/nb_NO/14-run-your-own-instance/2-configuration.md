---
id: hosting.configuration
title: Konfigurasjonsreferanse
description: Slå opp hver innstilling en instans leser fra miljøet, med standardverdi, hva den gjør og om administratorområdet kan endre den.
slug: konfigurasjonsreferanse
section: kjor-din-egen-instans
last_updated: 2026-12-20
---

# Konfigurasjonsreferanse

Hver innstilling Monica leser fra miljøet: hva den gjør, standardverdien, og om en administrator kan endre den fra administratorområdet. Innstillingene en instans ikke kan starte uten, kommer først.

*For deg som driver en selvhostet instans.*

## Hvordan en innstilling når Monica

Monica leser innstillingene sine fra miljøvariabler. På en server skriver du dem i en fil som heter `.env`, i roten av installasjonen, med en kopi av `.env.example` som utgangspunkt. I en container sender du dem til containeren.

Monica kompilerer konfigurasjonen når den settes opp for produksjon. Etter at du har endret en verdi på en server, kjører du `php artisan monica:setup --build` på nytt og starter deretter køarbeiderne på nytt, siden de bare leser innstillingene én gang, når de starter.

### Administratorområdet kommer først

Noen innstillinger kan også endres fra administratorområdet, på skjermbildet **Instansinnstillinger**. Kolonnen **Administratorområdet** i hver tabell sier hvilke. For dem gjelder dette:

- En verdi som er lagret fra administratorområdet, går foran verdien i miljøet.
- Når du tilbakestiller innstillingen i administratorområdet, fjernes den lagrede verdien, og verdien i miljøet gjelder igjen.
- En endring når webapplikasjonen med en gang, og en køarbeider innen ett minutt.

@doc(admin.configuration) forklarer skjermbildet.

## Innstillinger hver instans trenger

| Innstilling | Standard | Hva den gjør |
| --- | --- | --- |
| `APP_KEY` | Ingen. **Påkrevd** | Krypteringsnøkkelen til instansen. Se under. |
| `APP_URL` | `http://localhost`. **Påkrevd** | Den offentlige adressen til instansen, for eksempel `https://monica.example.com`. Monica bygger lenkene sine ut fra den, og passnøkler er knyttet til verten. |
| `APP_ENV` | `production` | `production` for en instans folk bruker. Utenom `local` og `testing` skriver Monica hver lenke med `https`, så instansen må serveres over HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Påkrevd** | Sett den til `true`. Kontoer har da ingen grense for hvelv, kontakter eller lagring, ingenting tilbys for salg, og KI-assistenter har ingen frekvensgrense. Den vises i administratorområdet og kan ikke endres der. |
| `DB_CONNECTION` | `sqlite` | Hvilken database som inneholder dataene: `sqlite`, `mysql`, `mariadb` eller `pgsql`. Se Database under. |
| `APP_TRUSTED_PROXIES` | Ingen | **Påkrevd bak en omvendt proxy.** Adressene eller områdene til proxyene foran instansen, atskilt med komma, eller `*` for å stole på den som kobler til. Uten den tar Monica proxyen for besøkende og ignorerer det proxyen sier om forespørselen. |

### Krypteringsnøkkelen

`APP_KEY` krypterer det Monica lagrer kryptert i databasen, med alle innstillinger lagret fra administratorområdet først, og signerer lenkene den sender på e-post.

Generer en med en av disse to kommandoene, og behold prefikset `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Gi samme nøkkel til hver prosess i instansen: webapplikasjonen, køarbeideren og planleggeren.

:::warning
Ta vare på en kopi av `APP_KEY` utenfor serveren. Hvis du mister den, eller bytter den uten å beholde den gamle slik det er beskrevet under, kan innstillingene som er lagret fra administratorområdet og alt annet Monica har kryptert, ikke lenger leses, og ingen sikkerhetskopi av databasen får dem tilbake.
:::

For å bytte nøkkel setter du den nye i `APP_KEY` og den gamle i `APP_PREVIOUS_KEYS`. Monica krypterer med den nye nøkkelen og kan fortsatt lese det den gamle krypterte. `APP_PREVIOUS_KEYS` tar flere nøkler atskilt med komma.

Passnøkler bygger på `PASSKEYS_USER_HANDLE_SECRET`, som får verdien av `APP_KEY` hvis du ikke setter den. Før du endrer `APP_KEY`, setter du `PASSKEYS_USER_HANDLE_SECRET` til den gamle nøkkelen, slik at passnøklene folk allerede har registrert, beholder hemmeligheten de ble laget med.

## Applikasjonen

| Innstilling | Standard | Hva den gjør | Administratorområdet |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Navnet som vises i sidetitler og e-poster. | Nei |
| `APP_DEBUG` | `false` | Viser detaljene i en feil på skjermen. La den stå på `false` på en instans folk bruker, siden detaljene inneholder deler av konfigurasjonen din. | Nei |
| `APP_LOCALE` | `en` | Språket som brukes når ingenting sier hvilket språk leseren vil ha. | Nei |
| `APP_FALLBACK_LOCALE` | `en` | Språket som brukes for en setning uten oversettelse. | Nei |
| `APP_TRUSTED_HOSTS` | Ingen | Regulære uttrykk, atskilt med komma, som navngir vertene instansen svarer på ved siden av verten i `APP_URL` og underdomenene. Når den er satt, avvises en forespørsel til en annen vert. | Nei |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Sett den til `true` når instansen serveres via Cloudflare. Adresseområdene deres blir da godtatt ved siden av `APP_TRUSTED_PROXIES`. Kjør `php artisan cloudflare:reload` etter at du har endret en av dem. | Nei |
| `APP_PREVIOUS_KEYS` | Ingen | Tidligere verdier av `APP_KEY`, atskilt med komma. | Nei |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Hvor tilstanden fra `php artisan down` lagres. | Nei |
| `MONICA_INSTANCE` | Verten i `APP_URL` | Navnet instansen melder fra `/api/status`. | Nei |
| `MONICA_VERSION` | Versjonen som er installert | Versjonen instansen melder fra `/api/status`. Ikke sett den. | Nei |
| `MONICA_COMMIT` | Commiten som er installert | Commiten `monica:setup` sammenligner med for å avgjøre om referansedataene må legges inn på nytt. Ikke sett den. | Nei |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Hvor bruksvilkårene for instansen din ligger. | Nei |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Hvor personvernerklæringen for instansen din ligger. | Nei |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Det offentlige nettstedet toppfeltet i denne veiledningen lenker til. | Nei |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Om søkemotorer kan liste sidene alle kan lese: denne veiledningen, utviklerdokumentasjonen og markedsplassen. Alle andre sider holdes utenfor uansett hva den sier. | Nei |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Ingen | Hvor mange dager besøkene på en delingslenke oppbevares. Tom beholder hvert besøk. | Nei |
| `MONICA_SUPPORT_ENABLED` | `false` | Om folk kan skrive til administratorene fra Monica. | Nei |
| `MONICA_CHANGELOG_ENABLED` | `false` | Om instansen viser Nyheter, med stemmer og kommentarer. | Ja |

## Database

| Innstilling | Standard | Hva den gjør |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` eller `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` for SQLite, ellers `laravel` | Stien til SQLite-filen, eller navnet på databasen. |
| `DB_HOST` | `127.0.0.1` | Verten til databaseserveren. |
| `DB_PORT` | `3306`, eller `5432` for PostgreSQL | Porten til databaseserveren. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, tom | Kontoen Monica kobler til med. |
| `DB_URL` | Ingen | Hele tilkoblingen som én adresse, i stedet for innstillingene over. |
| `DB_SOCKET` | Ingen | En Unix-socket, for MySQL og MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` og `utf8mb4_unicode_ci` for MySQL og MariaDB, `utf8` for PostgreSQL | Tegnsettet og sorteringen for tilkoblingen. |
| `MYSQL_ATTR_SSL_CA` | Ingen | Filen til sertifiseringsinstansen, for å nå MySQL eller MariaDB over TLS. |
| `DB_SSLMODE` | `prefer` | Hvordan PostgreSQL bruker TLS. |
| `DB_FOREIGN_KEYS` | `true` | Om SQLite håndhever fremmednøkler. La den stå på. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Hvor lenge spørringen bak en smartliste kan kjøre på MySQL, MariaDB eller PostgreSQL før den gis opp. SQLite har ingen slik grense. |

Ingen av disse kan endres fra administratorområdet.

## Økter og hurtigbuffer

| Innstilling | Standard | Hva den gjør |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Hvor øktene lagres: `database`, `file`, `redis` eller `memcached`. |
| `SESSION_LIFETIME` | `120` | Hvor mange minutter en økt varer uten aktivitet. |
| `SESSION_ENCRYPT` | `false` | Om innholdet i en økt krypteres der det lagres. |
| `SESSION_DOMAIN` | Ingen | Trengs bare for å dele øktinformasjonskapselen med underdomener. |
| `SESSION_SECURE_COOKIE` | Ingen | Sett den til `true` for å sende øktinformasjonskapselen bare over HTTPS. |
| `SESSION_COOKIE` | Navnet på applikasjonen etterfulgt av `-session` | Navnet på øktinformasjonskapselen. |
| `CACHE_STORE` | `database` | Hvor hurtigbufferen lagres: `database`, `file`, `redis`, `memcached` eller `dynamodb`. |
| `CACHE_PREFIX` | Bygget fra `APP_NAME` | Trengs bare når flere applikasjoner deler én hurtigbuffer. |
| `PENNANT_STORE` | `database` | Hvor tilstanden til funksjonsflaggene lagres. La den stå som den er. |
| `REDIS_CLIENT` | `phpredis` | PHP-utvidelsen Monica når Redis med. La den stå som den er. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Redis-serveren, når hurtigbufferen, øktene eller køen bruker Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Ingen | Kontoen Monica kobler til Redis med. |
| `REDIS_URL` | Ingen | Hele Redis-tilkoblingen som én adresse. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Ingen | Hvordan Redis-hurtigbufferen lagrer verdiene sine: `php`, `igbinary`, `msgpack` eller `json`, deretter `lzf`, `zstd` eller `lz4`. PHP Redis-utvidelsen må være bygget med den du velger. Kjør `php artisan cache:clear` etter at du har endret en av dem. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Memcached-serveren, når hurtigbufferen eller øktene bruker den. |

Ingen av disse kan endres fra administratorområdet.

## Bakgrunnsarbeid

| Innstilling | Standard | Hva den gjør |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Hvor bakgrunnsarbeid venter: `database`, `redis`, `sqs` eller `sync`. Med `sync` venter ingenting: arbeidet gjøres under forespørselen som ba om det, og ingen køarbeider trengs. `.env.example` og det publiserte containerimaget setter begge `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Navnet på køen bak hver av de tre prioritetene Monica sender arbeidet sitt med. Endre et navn mens køen er tom, og start deretter arbeiderne på nytt. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Hvor arbeid som mislyktes, registreres. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Hoveddatabasen, `jobs`, `default`, `90` | Køen `database`: tilkoblingen, tabellen, standardkøen, og hvor mange sekunder som går før arbeid som ikke ble ferdig, prøves på nytt. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Det samme for køen `redis`. |

Ingen av disse kan endres fra administratorområdet.

## E-post

| Innstilling | Standard | Hva den gjør | Administratorområdet |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Hva som frakter e-posten: `smtp`, `resend`, `sendmail` eller `ses`. `log` sender ingenting og skriver hver e-post til loggen. | Ja |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP-serveren. | Ja |
| `MAIL_SCHEME` | Ingen | Skjemaet for SMTP-tilkoblingen, for eksempel `smtps`. | Ja |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Ingen | Kontoen på SMTP-serveren, fra e-postleverandøren din. | Ja |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, verdien av `APP_NAME` | Adressen og navnet e-posten sendes fra. | Ja |
| `RESEND_API_KEY` | Ingen | Nøkkelen til Resend-kontoen din, fra kontrollpanelet deres, når `MAIL_MAILER` er `resend`. | Ja |
| `RESEND_WEBHOOK_SECRET` | Ingen | Signeringshemmeligheten til Resend-webhooken, fra kontrollpanelet deres. Uten den ignoreres leveringsrapportene Resend sender. | Ja |
| `MAIL_URL` | Ingen | Hele SMTP-tilkoblingen som én adresse. | Nei |
| `MAIL_EHLO_DOMAIN` | Verten i `APP_URL` | Navnet Monica presenterer seg med overfor SMTP-serveren. | Nei |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Kommandoen til e-postsenderen `sendmail`. | Nei |
| `MAIL_LOG_CHANNEL` | Ingen | Loggkanalen e-postsenderen `log` skriver til. | Nei |

E-postsenderen `ses` bruker innstillingene `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` og `AWS_DEFAULT_REGION`, som er oppført under Filer.

## Filer

| Innstilling | Standard | Hva den gjør | Administratorområdet |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Hvor opplastede filer lagres: `local` for mappen `storage/app/private` i installasjonen, `s3` for en bøtte. | Nei |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Ingen | Legitimasjonen til bøtten, fra lagringsleverandøren din. | Nei |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Ingen | Bøtten og regionen den ligger i. | Nei |
| `AWS_ENDPOINT` | Ingen | Adressen til en lagringstjeneste som er kompatibel med S3 og ikke er Amazons. | Nei |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Sett den til `true` for tjenester som MinIO. | Nei |
| `AWS_URL` | Ingen | Den offentlige adressen til bøtten, når den avviker fra endepunktet. | Nei |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Den største enkeltopplastingen. Hold den under `upload_max_filesize` og `post_max_size` i PHP-konfigurasjonen. | Ja |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Ingen | Den lengste siden, i piksler, et JPEG-, PNG- eller WebP-bilde lagt til i et bildefelt kan beholde. Et større bilde skaleres ned og lagres som WebP, uten EXIF-dataene sine, og originalen beholdes ikke. Tom beholder hvert bilde slik det ble lastet opp. | Nei |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hvor mange dager en fil som ingenting peker på, beholdes før den fjernes. Hold den på 30 eller mer, antall dager en slettet post blir liggende i papirkurven. | Ja |

## Innlogging

| Innstilling | Standard | Hva den gjør | Administratorområdet |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Om noen kan opprette en konto. Folk som allerede har en, påvirkes ikke. | Ja |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Om en besøkende kan legge igjen en e-postadresse for å vente på en konto mens registreringen er stengt. En administrator slipper dem inn fra **Venteliste** i administratorområdet. | Ja |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Om noen kan logge inn med en lenke sendt på e-post. | Ja |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Hvor lenge en innloggingslenke virker. | Ja |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Hvor lenge noen som krysser av for «Husk meg», forblir innlogget. | Ja |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Hvor mange sekunder en bekreftelse av identitet varer før en følsom endring ber om den på nytt. | Nei |
| `TURNSTILE_ENABLED` | `false` | Om Cloudflare Turnstile holder roboter unna de offentlige skjemaene. | Nei |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Ingen | Nøklene til Turnstile-widgeten din, fra Cloudflares kontrollpanel. | Nei |
| `PASSKEYS_USER_HANDLE_SECRET` | Verdien av `APP_KEY` | En hemmelighet passnøkler bygger på. Se krypteringsnøkkelen over før du endrer `APP_KEY`. | Nei |

### Innlogging via en ekstern leverandør

En leverandør tilbys når alle innstillingene for den er fylt ut. Opprett klientidentifikatoren og hemmeligheten i leverandørens egen konsoll, og registrer `/sso/{name}/callback` der som returadresse, under adressen til instansen din. Alle disse innstillingene kan endres fra administratorområdet.

| Leverandør | `{name}` | Innstillinger |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, og `ENTRA_TENANT` (standard `common`, som godtar en hvilken som helst Microsoft-konto) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, og `OKTA_AUTH_SERVER` for en egen autorisasjonsserver |
| En hvilken som helst annen OpenID Connect-leverandør | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (navnet på knappen), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, eller `APPLE_CLIENT_SECRET` i stedet for nøkkelen |

Apple trenger pakken `socialiteproviders/apple`, som det publiserte containerimaget ikke har med. Uten den tilbys ikke Apple.

Hver leverandør leser også en returadresse du sjelden trenger å sette, og som administratorområdet ikke kan endre: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Påminnelser og varsler

| Innstilling | Standard | Hva den gjør | Administratorområdet |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Hvor langt fram datoene for påminnelser forberedes. | Ja |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Hvor mange ganger et varsel som ble avvist, prøves. | Ja |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Hvor mange feil som slår av en kanal. | Ja |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Hvor lenge et varsel beholdes. | Ja |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Hvor lenge koden som bekrefter et telefonnummer, virker. | Nei |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Hvor mange forsøk en kode tillater. | Nei |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Hvor mange ganger en kode sendes. | Nei |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Hvor lenge noen må vente før de kan be om koden på nytt. | Nei |
| `TELEGRAM_BOT_TOKEN` | Ingen | Tokenet til Telegram-boten til instansen din, fra BotFather. | Ja |
| `TELEGRAM_BOT_URL` | Ingen | Den offentlige adressen til boten, for eksempel `https://t.me/YourBot`. | Ja |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Ingen | Hemmeligheten som beviser at et kall virkelig kom fra Telegram. Generer den med `openssl rand -hex 32`. | Ja |
| `VONAGE_KEY`, `VONAGE_SECRET` | Ingen | Legitimasjonen til Vonage-kontoen din, for tekstmeldinger. Den som driver instansen, betaler for det som sendes. | Ja |
| `VONAGE_SMS_FROM` | Ingen | Avsenderen en mottaker ser. Noen land avviser alt som ikke er et ekte nummer. | Ja |

Telegram trenger pakken `laravel-notification-channels/telegram`, og tekstmeldinger trenger `laravel/vonage-notification-channel`. Det publiserte containerimaget har ingen av dem med. Uten pakken sin blir en kanal oppført og sier at den er utilgjengelig.

## API, assistenter og telefoner

| Innstilling | Standard | Hva den gjør | Administratorområdet |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Hvor mange elementer én side i en API-liste inneholder når den som kaller, ikke ber om noe. | Ja |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Den største siden den som kaller, kan be om. | Ja |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | De samme to tallene for listen over kontaktsammendrag. | Nei |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Hvor mange dager integrasjonsaktiviteten beholdes: hver forespørsel API-nøkler, tilkoblede apper og KI-assistenter gjorde. Den eldre `MONICA_MCP_CALL_RETENTION_IN_DAYS` leses fortsatt når denne ikke er satt. | Nei |
| `LARAVELSABRE_ENABLED` | `true` | Om telefoner og andre apper kan synkronisere over CardDAV og CalDAV. | Nei |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Ingen | Den eldste versjonen av hver mobilapp instansen godtar, for eksempel `1.2.0`. Tom godtar alle versjoner. | Nei |

Nøklene som signerer tokenene til tilkoblede assistenter, er to filer, `storage/oauth-private.key` og `storage/oauth-public.key`. `php artisan monica:setup` oppretter dem når de mangler. For å oppgi dem via miljøet i stedet setter du `PASSPORT_PRIVATE_KEY` og `PASSPORT_PUBLIC_KEY`.

## Søk

| Innstilling | Standard | Hva den gjør |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Søkemotoren: `database`, `meilisearch`, `typesense`, `algolia`, eller `null` for å slå av søk. `database` trenger ingenting annet og tåler ikke skrivefeil. |
| `SCOUT_PREFIX` | Ingen | Et prefiks for navnene på indeksene, når flere instanser deler én motor. |
| `SCOUT_QUEUE` | `true` | Om poster indekseres i bakgrunnen. |
| `SCOUT_QUEUE_CONNECTION` | Verdien av `QUEUE_CONNECTION` | Køtilkoblingen indekseringen bruker. |
| `FULL_TEXT_INDEX` | `true` | Om motoren `database` bruker fulltekstindeksene i MySQL, MariaDB og PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, ingen | Meilisearch-serveren og nøkkelen til den. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, en plassholder | Typesense-serveren og nøkkelen til den. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Ingen | Identifikatorene til Algolia-applikasjonen din. |

Etter at du har valgt en motor, kjører du `php artisan monica:rebuild-search-index`. Meilisearch, Typesense og Algolia trenger hver sin klientpakke, og det publiserte containerimaget har ingen av dem med. Ingen av disse innstillingene kan endres fra administratorområdet.

## Logger og feilrapporter

| Innstilling | Standard | Hva den gjør |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Hvor loggene går: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` eller `null`. Det publiserte containerimaget setter `stderr`. |
| `LOG_STACK` | `single` | Kanalene kanalen `stack` skriver til, atskilt med komma. |
| `LOG_LEVEL` | `debug` | Den minst alvorlige meldingen som beholdes. `warning` eller `error` holder filene små. |
| `LOG_DAILY_DAYS` | `14` | Hvor mange dager kanalen `daily` beholder. |
| `SENTRY_LARAVEL_DSN` | Ingen | Adressen til Sentry-prosjektet ditt. Feil sendes dit når den er satt. `SENTRY_DSN` leses når denne er tom. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Ingen | Miljøet og utgivelsen en feilrapport inneholder. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Andelen feil som sendes. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Ingen | Andelen forespørsler som spores og profileres. Ingenting spores mens de er tomme. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, ingen | Om Laravel Nightwatch overvåker instansen, og tokenet til Nightwatch-kontoen din. Mens den er på, kjører du `php artisan nightwatch:agent` ved siden av applikasjonen. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Andelen forespørsler Nightwatch sporer. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Om det et skjema inneholdt, beholdes i et spor. La den stå av: et skjema sendt til Monica er noens adressebok. |

Ingen av disse kan endres fra administratorområdet.

## Innstillinger bare for monicahq.com

Disse innstillingene former det monicahq.com selger. En selvhostet instans ignorerer grensene og tilbyr ingenting for salg, så la dem stå usatt.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

De fire grensene og `CASHIER_CURRENCY` vises på skjermbildet **Instansinnstillinger** i administratorområdet.

## Innstillinger bare for utvikling

Disse finnes for folk som arbeider med Monica selv. La dem stå usatt på en instans folk bruker.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope er et feilsøkingsverktøy som er av som standard: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Innstillinger du kan la være

Monica leser disse også. Hver av dem justerer en tjeneste nevnt over, eller kobler sammen en del av rammeverket, og standardverdien passer for en instans. De er oppført slik at hvert navn Monica leser, står på denne siden. Filene under `config/` i depotet sier hva hver av dem gjør.

- **Autentisering.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Økter.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Hurtigbuffer.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Andre e-posttjenester**, som trenger en pakke Monica ikke installerer. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Andre køer.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, som Monica ikke støtter. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, for bildet `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-apper.** `OPENAI_APPS_CHALLENGE_TOKEN`, tokenet OpenAI gir for å bekrefte domenet til MCP-serveren. La det stå tomt med mindre du publiserer en app.
- **Logger.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Søk.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Tekstmeldinger.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
