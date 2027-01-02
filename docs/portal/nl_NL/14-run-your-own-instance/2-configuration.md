---
id: hosting.configuration
title: Configuratiereferentie
description: Zoek elke instelling op die een instantie uit de omgeving leest, met de standaardwaarde, wat de instelling doet en of de beheerruimte haar kan wijzigen.
slug: configuratiereferentie
section: je-eigen-instantie-draaien
last_updated: 2026-12-20
---

# Configuratiereferentie

Elke instelling die Monica uit de omgeving leest: wat ze doet, de standaardwaarde en of een beheerder haar kan wijzigen in de beheerruimte. De instellingen waarzonder een instantie niet start, staan vooraan.

*Voor serverbeheerders van een zelf gehoste instantie.*

## Hoe een instelling Monica bereikt

Monica leest haar instellingen uit omgevingsvariabelen. Op een server schrijf je ze in een bestand met de naam `.env` in de hoofdmap van de installatie, te beginnen met een kopie van `.env.example`. In een container geef je ze mee aan de container.

Monica compileert haar configuratie wanneer ze voor productie wordt ingericht. Nadat je op een server een waarde hebt gewijzigd, voer je `php artisan monica:setup --build` opnieuw uit en start je de wachtrijverwerkers opnieuw, want die lezen hun instellingen maar één keer, bij het starten.

### De beheerruimte gaat voor

Sommige instellingen kun je ook wijzigen in de beheerruimte, op het scherm **Instantie-instellingen**. De kolom **Beheerruimte** van elke tabel zegt welke. Voor die instellingen geldt:

- Een waarde die in de beheerruimte is opgeslagen, wint van de waarde in de omgeving.
- Als je de instelling in de beheerruimte terugzet, verdwijnt de opgeslagen waarde en geldt de waarde in de omgeving weer.
- Een wijziging bereikt de webapplicatie meteen en een wachtrijverwerker binnen een minuut.

@doc(admin.configuration) legt het scherm uit.

## Instellingen die elke instantie nodig heeft

| Instelling | Standaard | Wat het doet |
| --- | --- | --- |
| `APP_KEY` | Geen. **Vereist** | De versleutelingssleutel van de instantie. Zie hieronder. |
| `APP_URL` | `http://localhost`. **Vereist** | Het openbare adres van de instantie, bijvoorbeeld `https://monica.example.com`. Monica bouwt haar links hiermee op, en passkeys zijn gekoppeld aan de host. |
| `APP_ENV` | `production` | `production` voor een instantie die mensen gebruiken. Buiten `local` en `testing` schrijft Monica elke link met `https`, dus de instantie moet via HTTPS worden aangeboden. |
| `MONICA_SELF_HOSTED` | `false`. **Vereist** | Zet de waarde op `true`. Accounts hebben dan geen limiet op kluizen, contacten of opslag, er wordt niets te koop aangeboden en AI-assistenten hebben geen snelheidslimiet. De instelling staat in de beheerruimte en kan daar niet worden gewijzigd. |
| `DB_CONNECTION` | `sqlite` | Welke database de gegevens bevat: `sqlite`, `mysql`, `mariadb` of `pgsql`. Zie Database hieronder. |
| `APP_TRUSTED_PROXIES` | Geen | **Vereist achter een reverse proxy.** De adressen of bereiken van de proxy’s voor de instantie, gescheiden door komma’s, of `*` om elke proxy die verbinding maakt te geloven. Zonder deze instelling houdt Monica de proxy voor de bezoeker en negeert ze wat de proxy over het verzoek zegt. |

### De versleutelingssleutel

`APP_KEY` versleutelt wat Monica versleuteld in haar database bewaart, te beginnen met elke instelling die in de beheerruimte is opgeslagen, en ondertekent de links die ze per e-mail verstuurt.

Genereer een sleutel met een van beide opdrachten en behoud het voorvoegsel `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Geef dezelfde sleutel aan elk proces van de instantie: de webapplicatie, de wachtrijverwerker en de planner.

:::warning
Bewaar een kopie van `APP_KEY` buiten de server. Als je de sleutel kwijtraakt, of vervangt zonder de oude te bewaren zoals hieronder beschreven, kunnen de instellingen die in de beheerruimte zijn opgeslagen en alles wat Monica verder versleutelde niet meer worden gelezen. Geen enkele back-up van de database brengt ze terug.
:::

Om de sleutel te wijzigen zet je de nieuwe in `APP_KEY` en de oude in `APP_PREVIOUS_KEYS`. Monica versleutelt dan met de nieuwe sleutel en kan nog steeds lezen wat de oude heeft versleuteld. `APP_PREVIOUS_KEYS` accepteert meerdere sleutels, gescheiden door komma’s.

Passkeys steunen op `PASSKEYS_USER_HANDLE_SECRET`, dat de waarde van `APP_KEY` overneemt tenzij je het zelf instelt. Zet `PASSKEYS_USER_HANDLE_SECRET` op de oude sleutel voordat je `APP_KEY` wijzigt, zodat de passkeys die mensen al hebben geregistreerd het geheim behouden waarmee ze zijn aangemaakt.

## De applicatie

| Instelling | Standaard | Wat het doet | Beheerruimte |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | De naam in paginatitels en e-mails. | Nee |
| `APP_DEBUG` | `false` | Toont de details van een fout op het scherm. Laat dit op `false` staan op een instantie die mensen gebruiken, want die details bevatten delen van je configuratie. | Nee |
| `APP_LOCALE` | `en` | De taal die wordt gebruikt als niets aangeeft welke taal de lezer wil. | Nee |
| `APP_FALLBACK_LOCALE` | `en` | De taal die wordt gebruikt voor een zin zonder vertaling. | Nee |
| `APP_TRUSTED_HOSTS` | Geen | Reguliere expressies, gescheiden door komma’s, die de hosts noemen waarop de instantie antwoordt naast de host van `APP_URL` en de subdomeinen daarvan. Zodra de instelling is ingevuld, wordt een verzoek voor elke andere host geweigerd. | Nee |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Zet de waarde op `true` als de instantie via Cloudflare wordt aangeboden. De adresbereiken van Cloudflare worden dan vertrouwd naast `APP_TRUSTED_PROXIES`. Voer `php artisan cloudflare:reload` uit nadat je een van beide hebt gewijzigd. | Nee |
| `APP_PREVIOUS_KEYS` | Geen | Eerdere waarden van `APP_KEY`, gescheiden door komma’s. | Nee |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Waar de status van `php artisan down` wordt bewaard. | Nee |
| `MONICA_INSTANCE` | De host van `APP_URL` | De naam die de instantie meldt op `/api/status`. | Nee |
| `MONICA_VERSION` | De geïnstalleerde release | De versie die de instantie meldt op `/api/status`. Stel deze niet in. | Nee |
| `MONICA_COMMIT` | De geïnstalleerde commit | De commit die `monica:setup` vergelijkt om te bepalen of de referentiegegevens opnieuw moeten worden ingeladen. Stel deze niet in. | Nee |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Waar de gebruiksvoorwaarden van jouw instantie staan. | Nee |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Waar het privacybeleid van jouw instantie staat. | Nee |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | De openbare site waarnaar de kop van deze handleiding verwijst. | Nee |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Of zoekmachines de pagina’s mogen opnemen die iedereen kan lezen: deze handleiding, de documentatie voor ontwikkelaars en de marktplaats. Elke andere pagina blijft erbuiten, wat deze instelling ook zegt. | Nee |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Geen | Hoeveel dagen de bezoeken aan een deellink worden bewaard. Leeg bewaart elk bezoek. | Nee |
| `MONICA_SUPPORT_ENABLED` | `false` | Of mensen de beheerders kunnen schrijven vanuit Monica zelf. | Nee |
| `MONICA_CHANGELOG_ENABLED` | `false` | Of de instantie Wat is er nieuw toont, met stemmen en reacties. | Ja |

## Database

| Instelling | Standaard | Wat het doet |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` of `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` voor SQLite, anders `laravel` | Het pad van het SQLite-bestand, of de naam van de database. |
| `DB_HOST` | `127.0.0.1` | De host van de databaseserver. |
| `DB_PORT` | `3306`, of `5432` voor PostgreSQL | De poort van de databaseserver. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, leeg | Het account waarmee Monica verbinding maakt. |
| `DB_URL` | Geen | De hele verbinding als één adres, in plaats van de bovenstaande instellingen. |
| `DB_SOCKET` | Geen | Een Unix-socket, voor MySQL en MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` en `utf8mb4_unicode_ci` voor MySQL en MariaDB, `utf8` voor PostgreSQL | De tekenset en de collatie van de verbinding. |
| `MYSQL_ATTR_SSL_CA` | Geen | Het bestand van de certificeringsinstantie, om MySQL of MariaDB via TLS te bereiken. |
| `DB_SSLMODE` | `prefer` | Hoe PostgreSQL TLS gebruikt. |
| `DB_FOREIGN_KEYS` | `true` | Of SQLite refererende sleutels afdwingt. Laat dit aan staan. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Hoe lang de query achter een slimme lijst mag draaien op MySQL, MariaDB of PostgreSQL voordat ze wordt afgebroken. SQLite kent zo’n limiet niet. |

Geen van deze instellingen kan in de beheerruimte worden gewijzigd.

## Sessies en cache

| Instelling | Standaard | Wat het doet |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Waar sessies worden bewaard: `database`, `file`, `redis` of `memcached`. |
| `SESSION_LIFETIME` | `120` | Hoeveel minuten een sessie zonder activiteit duurt. |
| `SESSION_ENCRYPT` | `false` | Of de inhoud van een sessie wordt versleuteld op de plek waar ze wordt bewaard. |
| `SESSION_DOMAIN` | Geen | Alleen nodig om de sessiecookie met subdomeinen te delen. |
| `SESSION_SECURE_COOKIE` | Geen | Zet de waarde op `true` om de sessiecookie alleen via HTTPS te versturen. |
| `SESSION_COOKIE` | De naam van de applicatie gevolgd door `-session` | De naam van de sessiecookie. |
| `CACHE_STORE` | `database` | Waar de cache wordt bewaard: `database`, `file`, `redis`, `memcached` of `dynamodb`. |
| `CACHE_PREFIX` | Opgebouwd uit `APP_NAME` | Alleen nodig als meerdere applicaties één cache delen. |
| `PENNANT_STORE` | `database` | Waar de status van functievlaggen wordt bewaard. Laat dit zoals het is. |
| `REDIS_CLIENT` | `phpredis` | De PHP-extensie waarmee Monica Redis bereikt. Laat dit zoals het is. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | De Redis-server, als de cache, de sessies of de wachtrij Redis gebruiken. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Geen | Het account waarmee Monica verbinding maakt met Redis. |
| `REDIS_URL` | Geen | De hele Redis-verbinding als één adres. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Geen | Hoe de Redis-cache zijn waarden opslaat: `php`, `igbinary`, `msgpack` of `json`, daarna `lzf`, `zstd` of `lz4`. De PHP Redis-extensie moet zijn gebouwd met wat je kiest. Voer `php artisan cache:clear` uit nadat je een van beide hebt gewijzigd. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | De Memcached-server, als de cache of de sessies die gebruiken. |

Geen van deze instellingen kan in de beheerruimte worden gewijzigd.

## Werk op de achtergrond

| Instelling | Standaard | Wat het doet |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Waar werk op de achtergrond wacht: `database`, `redis`, `sqs` of `sync`. Bij `sync` wacht niets: het werk wordt gedaan tijdens het verzoek dat erom vroeg, en je hebt geen wachtrijverwerker nodig. `.env.example` en het gepubliceerde containerimage zetten allebei `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | De naam van de wachtrij achter elk van de drie prioriteiten waarmee Monica haar werk verstuurt. Wijzig een naam terwijl de wachtrij leeg is en start daarna de verwerkers opnieuw. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Waar werk dat is mislukt wordt vastgelegd. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | De hoofddatabase, `jobs`, `default`, `90` | De wachtrij `database`: de verbinding, de tabel, de standaardwachtrij en hoeveel seconden verstrijken voordat werk dat niet is afgerond opnieuw wordt geprobeerd. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Hetzelfde voor de wachtrij `redis`. |

Geen van deze instellingen kan in de beheerruimte worden gewijzigd.

## E-mail

| Instelling | Standaard | Wat het doet | Beheerruimte |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Wat de e-mail verstuurt: `smtp`, `resend`, `sendmail` of `ses`. `log` verstuurt niets en schrijft elke e-mail naar het logboek. | Ja |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | De SMTP-server. | Ja |
| `MAIL_SCHEME` | Geen | Het schema van de SMTP-verbinding, zoals `smtps`. | Ja |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Geen | Het account op de SMTP-server, afkomstig van je e-mailaanbieder. | Ja |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, de waarde van `APP_NAME` | Het adres en de naam waarmee e-mail wordt verstuurd. | Ja |
| `RESEND_API_KEY` | Geen | De sleutel van je Resend-account, uit het dashboard daarvan, als `MAIL_MAILER` op `resend` staat. | Ja |
| `RESEND_WEBHOOK_SECRET` | Geen | Het ondertekeningsgeheim van de Resend-webhook, uit het dashboard daarvan. Zonder dit geheim worden de afleverrapporten die Resend verstuurt genegeerd. | Ja |
| `MAIL_URL` | Geen | De hele SMTP-verbinding als één adres. | Nee |
| `MAIL_EHLO_DOMAIN` | De host van `APP_URL` | De naam waarmee Monica zich voorstelt aan de SMTP-server. | Nee |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | De opdracht van de mailer `sendmail`. | Nee |
| `MAIL_LOG_CHANNEL` | Geen | Het logkanaal waarnaar de mailer `log` schrijft. | Nee |

De mailer `ses` gebruikt de instellingen `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` en `AWS_DEFAULT_REGION` die onder Bestanden staan.

## Bestanden

| Instelling | Standaard | Wat het doet | Beheerruimte |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Waar geüploade bestanden worden bewaard: `local` voor de map `storage/app/private` van de installatie, `s3` voor een bucket. | Nee |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Geen | De toegangsgegevens van de bucket, afkomstig van je opslagaanbieder. | Nee |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Geen | De bucket en de regio daarvan. | Nee |
| `AWS_ENDPOINT` | Geen | Het adres van een opslagdienst die compatibel is met S3 en niet van Amazon is. | Nee |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Zet de waarde op `true` voor diensten zoals MinIO. | Nee |
| `AWS_URL` | Geen | Het openbare adres van de bucket, als dat afwijkt van het endpoint. | Nee |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | De grootste afzonderlijke upload. Houd de waarde onder `upload_max_filesize` en `post_max_size` in de PHP-configuratie. | Ja |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Geen | De langste zijde, in pixels, die een JPEG-, PNG- of WebP-foto die aan een afbeeldingsveld is toegevoegd mag houden. Een grotere foto wordt verkleind en opgeslagen als WebP, zonder EXIF-gegevens, en het origineel wordt niet bewaard. Leeg bewaart elke foto zoals geüpload. | Nee |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hoeveel dagen een bestand waarnaar niets verwijst wordt bewaard voordat het wordt verwijderd. Houd de waarde op 30 of hoger, het aantal dagen dat een verwijderd record in de prullenbak wacht. | Ja |

## Aanmelden

| Instelling | Standaard | Wat het doet | Beheerruimte |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Of iemand een account mag aanmaken. Mensen die er al een hebben, merken hier niets van. | Ja |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Of een bezoeker een e-mailadres mag achterlaten om op een account te wachten terwijl de registratie gesloten is. Een beheerder laat hem toe vanuit de **Wachtlijst** van de beheerruimte. | Ja |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Of iemand zich mag aanmelden met een link die per e-mail is verstuurd. | Ja |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Hoe lang een aanmeldlink werkt. | Ja |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Hoe lang iemand die “Onthoud mij” aanvinkt aangemeld blijft. | Ja |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Hoeveel seconden een bevestiging van identiteit geldt voordat een gevoelige wijziging er opnieuw om vraagt. | Nee |
| `TURNSTILE_ENABLED` | `false` | Of Cloudflare Turnstile robots weghoudt bij de openbare formulieren. | Nee |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Geen | De sleutels van je Turnstile-widget, uit het Cloudflare-dashboard. | Nee |
| `PASSKEYS_USER_HANDLE_SECRET` | De waarde van `APP_KEY` | Een geheim waarop passkeys steunen. Lees de versleutelingssleutel hierboven voordat je `APP_KEY` wijzigt. | Nee |

### Aanmelden via een externe aanbieder

Een aanbieder wordt aangeboden zodra al haar instellingen zijn ingevuld. Maak de client-id en het geheim aan in de eigen console van de aanbieder en registreer daar `/sso/{name}/callback` als terugkeeradres, onder het adres van je instantie. Al deze instellingen kunnen in de beheerruimte worden gewijzigd.

| Aanbieder | `{name}` | Instellingen |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` en `ENTRA_TENANT` (standaard `common`, wat elk Microsoft-account accepteert) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` en `OKTA_AUTH_SERVER` voor een eigen autorisatieserver |
| Elke andere OpenID Connect-aanbieder | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (de naam op de knop), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, of `APPLE_CLIENT_SECRET` in plaats van de sleutel |

Apple heeft het pakket `socialiteproviders/apple` nodig, dat het gepubliceerde containerimage niet bevat. Zonder dat pakket wordt Apple niet aangeboden.

Elke aanbieder leest ook een terugkeeradres dat je zelden hoeft in te stellen en dat de beheerruimte niet kan wijzigen: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Herinneringen en meldingen

| Instelling | Standaard | Wat het doet | Beheerruimte |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Hoever vooruit de data van herinneringen worden voorbereid. | Ja |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Hoe vaak een melding die is geweigerd opnieuw wordt geprobeerd. | Ja |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Hoeveel mislukte pogingen een kanaal uitschakelen. | Ja |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Hoe lang een melding wordt bewaard. | Ja |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Hoe lang de code werkt die een telefoonnummer bewijst. | Nee |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Hoeveel pogingen een code toestaat. | Nee |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Hoe vaak een code wordt verstuurd. | Nee |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Hoe lang iemand wacht voordat de code opnieuw kan worden aangevraagd. | Nee |
| `TELEGRAM_BOT_TOKEN` | Geen | Het token van de Telegram-bot van je instantie, afkomstig van BotFather. | Ja |
| `TELEGRAM_BOT_URL` | Geen | Het openbare adres van de bot, zoals `https://t.me/YourBot`. | Ja |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Geen | Het geheim dat bewijst dat een aanroep echt van Telegram kwam. Genereer het met `openssl rand -hex 32`. | Ja |
| `VONAGE_KEY`, `VONAGE_SECRET` | Geen | De toegangsgegevens van je Vonage-account, voor sms-berichten. Wie de instantie draait, betaalt voor wat er wordt verstuurd. | Ja |
| `VONAGE_SMS_FROM` | Geen | De afzender die een ontvanger ziet. Sommige landen weigeren alles wat geen echt nummer is. | Ja |

Telegram heeft het pakket `laravel-notification-channels/telegram` nodig en sms-berichten hebben `laravel/vonage-notification-channel` nodig. Het gepubliceerde containerimage bevat geen van beide. Zonder het bijbehorende pakket staat een kanaal wel in de lijst, maar meldt het dat het niet beschikbaar is.

## API, assistenten en telefoons

| Instelling | Standaard | Wat het doet | Beheerruimte |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Hoeveel items één pagina van een API-lijst bevat als de aanroeper niets vraagt. | Ja |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | De grootste pagina die een aanroeper mag vragen. | Ja |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Dezelfde twee getallen voor de lijst met samenvattingen van contacten. | Nee |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Hoeveel dagen de activiteit van integraties wordt bewaard: elk verzoek van API-sleutels, verbonden apps en AI-assistenten. De oudere `MONICA_MCP_CALL_RETENTION_IN_DAYS` wordt nog gelezen als deze niet is ingesteld. | Nee |
| `LARAVELSABRE_ENABLED` | `true` | Of telefoons en andere apps mogen synchroniseren via CardDAV en CalDAV. | Nee |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Geen | De oudste versie van elke mobiele app die de instantie accepteert, zoals `1.2.0`. Leeg accepteert elke versie. | Nee |

De sleutels die de tokens van verbonden assistenten ondertekenen, zijn twee bestanden: `storage/oauth-private.key` en `storage/oauth-public.key`. `php artisan monica:setup` maakt ze aan als ze ontbreken. Om ze in plaats daarvan via de omgeving aan te leveren, stel je `PASSPORT_PRIVATE_KEY` en `PASSPORT_PUBLIC_KEY` in.

## Zoeken

| Instelling | Standaard | Wat het doet |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | De zoekmachine: `database`, `meilisearch`, `typesense`, `algolia`, of `null` om zoeken uit te schakelen. `database` heeft niets anders nodig en verdraagt geen typefouten. |
| `SCOUT_PREFIX` | Geen | Een voorvoegsel voor de namen van de indexen, als meerdere instanties één zoekmachine delen. |
| `SCOUT_QUEUE` | `true` | Of records op de achtergrond worden geïndexeerd. |
| `SCOUT_QUEUE_CONNECTION` | De waarde van `QUEUE_CONNECTION` | De wachtrijverbinding die het indexeren gebruikt. |
| `FULL_TEXT_INDEX` | `true` | Of de engine `database` de volledige-tekstindexen van MySQL, MariaDB en PostgreSQL gebruikt. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, geen | De Meilisearch-server en de sleutel daarvan. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, een tijdelijke waarde | De Typesense-server en de sleutel daarvan. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Geen | De identificatiegegevens van je Algolia-applicatie. |

Voer na het kiezen van een zoekmachine `php artisan monica:rebuild-search-index` uit. Meilisearch, Typesense en Algolia hebben elk een clientpakket nodig, en het gepubliceerde containerimage bevat geen van drieën. Geen van deze instellingen kan in de beheerruimte worden gewijzigd.

## Logboeken en foutrapporten

| Instelling | Standaard | Wat het doet |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Waar logboeken heen gaan: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` of `null`. Het gepubliceerde containerimage zet `stderr`. |
| `LOG_STACK` | `single` | De kanalen waarnaar het kanaal `stack` schrijft, gescheiden door komma’s. |
| `LOG_LEVEL` | `debug` | Het minst ernstige bericht dat wordt bewaard. Met `warning` of `error` blijven de bestanden klein. |
| `LOG_DAILY_DAYS` | `14` | Hoeveel dagen het kanaal `daily` bewaart. |
| `SENTRY_LARAVEL_DSN` | Geen | Het adres van je Sentry-project. Fouten worden daarheen verstuurd zodra het is ingesteld. `SENTRY_DSN` wordt gelezen als deze leeg is. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Geen | De omgeving en de release die een foutrapport meegeeft. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Het aandeel fouten dat wordt verstuurd. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Geen | Het aandeel verzoeken dat wordt getraceerd en geprofileerd. Zolang ze leeg zijn, wordt niets getraceerd. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, geen | Of Laravel Nightwatch de instantie in de gaten houdt, en het token van je Nightwatch-account. Zolang het aan staat, voer je `php artisan nightwatch:agent` uit naast de applicatie. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Het aandeel verzoeken dat Nightwatch traceert. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Of wat een formulier bevatte in een trace wordt bewaard. Laat dit uit: een formulier dat naar Monica wordt verstuurd, is het adresboek van iemand. |

Geen van deze instellingen kan in de beheerruimte worden gewijzigd.

## Instellingen alleen voor monicahq.com

Deze instellingen bepalen wat monicahq.com verkoopt. Een zelf gehoste instantie negeert de limieten en biedt niets te koop aan, dus stel ze niet in.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

De vier limieten en `CASHIER_CURRENCY` staan op het scherm **Instantie-instellingen** van de beheerruimte.

## Instellingen alleen voor ontwikkeling

Deze bestaan voor mensen die aan Monica zelf werken. Stel ze niet in op een instantie die mensen gebruiken.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope is een hulpmiddel voor foutopsporing en staat standaard uit: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Instellingen die je met rust kunt laten

Monica leest ook deze. Elke instelling stemt een hierboven genoemde dienst af of koppelt een onderdeel van het framework, en haar standaardwaarde past bij een instantie. Ze staan hier zodat elke naam die Monica leest op deze pagina staat. De bestanden onder `config/` in de repository zeggen wat elke instelling doet.

- **Authenticatie.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessies.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Andere e-maildiensten**, die een pakket nodig hebben dat Monica niet installeert. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Andere wachtrijen.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, dat Monica niet ondersteunt. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, voor de image `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-apps.** `OPENAI_APPS_CHALLENGE_TOKEN`, het token dat OpenAI geeft om het domein van de MCP-server te verifiëren. Laat het leeg tenzij je een app publiceert.
- **Logboeken.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Zoeken.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Sms-berichten.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
