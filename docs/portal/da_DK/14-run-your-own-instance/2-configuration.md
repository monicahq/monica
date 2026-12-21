---
id: hosting.configuration
title: Konfigurationsreference
description: Slå op, hvilke indstillinger en instans læser fra sit miljø, med standardværdi, hvad de gør, og om administratorområdet kan ændre dem.
slug: konfigurationsreference
section: kor-din-egen-instans
last_updated: 2026-12-20
---

# Konfigurationsreference

Hver indstilling, Monica læser fra sit miljø: hvad den gør, dens standardværdi, og om en administrator kan ændre den fra administratorområdet. De indstillinger, en instans ikke kan starte uden, står først.

*Til driftsansvarlige for en selvhostet instans.*

## Hvordan en indstilling når frem til Monica

Monica læser sine indstillinger fra miljøvariabler. På en server skriver du dem i en fil, der hedder `.env`, i installationens rod, med en kopi af `.env.example` som udgangspunkt. I en container giver du dem videre til containeren.

Monica kompilerer sin konfiguration, når den sættes op til produktion. Når du har ændret en værdi på en server, skal du køre `php artisan monica:setup --build` igen og derefter genstarte kø-workerne, som kun læser deres indstillinger én gang, når de starter.

### Administratorområdet kommer først

Nogle indstillinger kan også ændres fra administratorområdet, på skærmen **Instansindstillinger**. Kolonnen **Administratorområdet** i hver tabel viser, hvilke. For dem gælder:

- En værdi, der er gemt fra administratorområdet, går forud for værdien i miljøet.
- Når du gendanner indstillingen i administratorområdet, fjernes den gemte værdi, og værdien i miljøet gælder igen.
- En ændring når webapplikationen med det samme og en kø-worker inden for et minut.

@doc(admin.configuration) forklarer skærmen.

## Indstillinger, en instans har brug for

| Indstilling | Standard | Hvad den gør |
| --- | --- | --- |
| `APP_KEY` | Ingen. **Påkrævet** | Instansens krypteringsnøgle. Se nedenfor. |
| `APP_URL` | `http://localhost`. **Påkrævet** | Instansens offentlige adresse, for eksempel `https://monica.example.com`. Monica bygger sine links ud fra den, og adgangsnøgler er bundet til dens vært. |
| `APP_ENV` | `production` | `production` til en instans, som folk bruger. Uden for `local` og `testing` skriver Monica alle links med `https`, så instansen skal serveres over HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Påkrævet** | Sæt den til `true`. Konti har så ingen grænse for bokse, kontakter eller lagerplads, intet bliver udbudt til salg, og AI-assistenter bliver ikke bremset. Den vises i administratorområdet og kan ikke ændres der. |
| `DB_CONNECTION` | `sqlite` | Hvilken database der rummer dataene: `sqlite`, `mysql`, `mariadb` eller `pgsql`. Se Database nedenfor. |
| `APP_TRUSTED_PROXIES` | Ingen | **Påkrævet bag en reverse proxy.** Adresserne eller områderne for de proxyer, der står foran instansen, adskilt af kommaer, eller `*` for at stole på den, der opretter forbindelse. Uden den tager Monica proxyen for den besøgende og ignorerer det, proxyen siger om forespørgslen. |

### Krypteringsnøglen

`APP_KEY` krypterer det, Monica gemmer krypteret i sin database, begyndende med alle indstillinger gemt fra administratorområdet, og signerer de links, den sender på e-mail.

Generér en med en af de to kommandoer, og behold præfikset `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Giv den samme nøgle til hver proces i instansen: webapplikationen, kø-workeren og skemalæggeren.

:::warning
Opbevar en kopi af `APP_KEY` uden for serveren. Hvis du mister den eller udskifter den uden at beholde den gamle, som beskrevet nedenfor, kan de indstillinger, der er gemt fra administratorområdet, og alt andet, Monica har krypteret, ikke længere læses, og ingen sikkerhedskopi af databasen får dem tilbage.
:::

For at ændre nøglen skal du sætte den nye i `APP_KEY` og den gamle i `APP_PREVIOUS_KEYS`. Monica krypterer med den nye nøgle og kan stadig læse det, den gamle krypterede. `APP_PREVIOUS_KEYS` tager flere nøgler adskilt af kommaer.

Adgangsnøgler bygger på `PASSKEYS_USER_HANDLE_SECRET`, som får værdien af `APP_KEY`, medmindre du angiver den. Før du ændrer `APP_KEY`, skal du sætte `PASSKEYS_USER_HANDLE_SECRET` til den gamle nøgle, så de adgangsnøgler, folk allerede har registreret, beholder den hemmelighed, de blev oprettet med.

## Applikationen

| Indstilling | Standard | Hvad den gør | Administratorområdet |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Navnet, der vises i sidetitler og e-mails. | Nej |
| `APP_DEBUG` | `false` | Viser detaljerne i en fejl på skærmen. Lad den stå på `false` på en instans, som folk bruger, da de detaljer indeholder dele af din konfiguration. | Nej |
| `APP_LOCALE` | `en` | Det sprog, der bruges, når intet siger, hvilket sprog læseren ønsker. | Nej |
| `APP_FALLBACK_LOCALE` | `en` | Det sprog, der bruges til en sætning uden oversættelse. | Nej |
| `APP_TRUSTED_HOSTS` | Ingen | Regulære udtryk, adskilt af kommaer, der angiver de værter, instansen svarer på ud over værten i `APP_URL` og dens underdomæner. Når de er angivet, afvises en forespørgsel til enhver anden vært. | Nej |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Sæt den til `true`, når instansen serveres gennem Cloudflare. Dens adresseområder bliver så betroet ved siden af `APP_TRUSTED_PROXIES`. Kør `php artisan cloudflare:reload`, når du har ændret en af dem. | Nej |
| `APP_PREVIOUS_KEYS` | Ingen | Tidligere værdier af `APP_KEY`, adskilt af kommaer. | Nej |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Hvor tilstanden fra `php artisan down` opbevares. | Nej |
| `MONICA_INSTANCE` | Værten i `APP_URL` | Det navn, instansen opgiver på `/api/status`. | Nej |
| `MONICA_VERSION` | Den installerede udgave | Den version, instansen opgiver på `/api/status`. Lad den stå uden værdi. | Nej |
| `MONICA_COMMIT` | Den installerede commit | Den commit, `monica:setup` sammenligner med for at afgøre, om referencedata skal tilføjes igen. Lad den stå uden værdi. | Nej |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Hvor din instans’ brugsvilkår findes. | Nej |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Hvor din instans’ privatlivspolitik findes. | Nej |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Det offentlige websted, som overskriften i denne guide linker til. | Nej |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Om søgemaskiner må vise de sider, som alle kan læse: denne guide, udviklerdokumentationen og markedspladsen. Alle andre sider holdes udenfor, uanset hvad den siger. | Nej |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Ingen | Hvor mange dage besøgene på et delingslink gemmes. Tom gemmer hvert besøg. | Nej |
| `MONICA_SUPPORT_ENABLED` | `false` | Om folk må skrive til administratorerne inde fra Monica. | Nej |
| `MONICA_CHANGELOG_ENABLED` | `false` | Om instansen viser Nyheder med afstemninger og kommentarer. | Ja |

## Database

| Indstilling | Standard | Hvad den gør |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` eller `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` for SQLite, ellers `laravel` | Stien til SQLite-filen eller databasens navn. |
| `DB_HOST` | `127.0.0.1` | Databaseserverens vært. |
| `DB_PORT` | `3306`, eller `5432` for PostgreSQL | Databaseserverens port. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, tom | Den konto, Monica opretter forbindelse med. |
| `DB_URL` | Ingen | Hele forbindelsen som én adresse i stedet for indstillingerne ovenfor. |
| `DB_SOCKET` | Ingen | En Unix-socket, til MySQL og MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` og `utf8mb4_unicode_ci` for MySQL og MariaDB, `utf8` for PostgreSQL | Forbindelsens tegnsæt og sammenligningsregler. |
| `MYSQL_ATTR_SSL_CA` | Ingen | Filen med certifikatmyndigheden, til at nå MySQL eller MariaDB over TLS. |
| `DB_SSLMODE` | `prefer` | Hvordan PostgreSQL bruger TLS. |
| `DB_FOREIGN_KEYS` | `true` | Om SQLite gennemtvinger fremmednøgler. Lad den stå slået til. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Hvor længe forespørgslen bag en smartliste må køre på MySQL, MariaDB eller PostgreSQL, før den opgives. SQLite har ingen sådan grænse. |

Ingen af dem kan ændres fra administratorområdet.

## Sessioner og cache

| Indstilling | Standard | Hvad den gør |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Hvor sessioner opbevares: `database`, `file`, `redis` eller `memcached`. |
| `SESSION_LIFETIME` | `120` | Hvor mange minutter en session varer uden aktivitet. |
| `SESSION_ENCRYPT` | `false` | Om en sessions indhold krypteres, der hvor det opbevares. |
| `SESSION_DOMAIN` | Ingen | Kun nødvendig for at dele sessionscookien med underdomæner. |
| `SESSION_SECURE_COOKIE` | Ingen | Sæt den til `true` for kun at sende sessionscookien over HTTPS. |
| `SESSION_COOKIE` | Applikationens navn efterfulgt af `-session` | Sessionscookiens navn. |
| `CACHE_STORE` | `database` | Hvor cachen opbevares: `database`, `file`, `redis`, `memcached` eller `dynamodb`. |
| `CACHE_PREFIX` | Bygget ud fra `APP_NAME` | Kun nødvendig, når flere applikationer deler én cache. |
| `PENNANT_STORE` | `database` | Hvor flagenes tilstand opbevares. Lad den stå, som den er. |
| `REDIS_CLIENT` | `phpredis` | PHP-udvidelsen, Monica når Redis med. Lad den stå, som den er. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Redis-serveren, når cachen, sessionerne eller køen bruger Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Ingen | Den konto, Monica opretter forbindelse til Redis med. |
| `REDIS_URL` | Ingen | Hele Redis-forbindelsen som én adresse. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Ingen | Hvordan Redis-cachen gemmer sine værdier: `php`, `igbinary`, `msgpack` eller `json`, derefter `lzf`, `zstd` eller `lz4`. PHP Redis-udvidelsen skal være bygget med den, du vælger. Kør `php artisan cache:clear`, når du har ændret en af dem. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Memcached-serveren, når cachen eller sessionerne bruger den. |

Ingen af dem kan ændres fra administratorområdet.

## Arbejde i baggrunden

| Indstilling | Standard | Hvad den gør |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Hvor arbejde i baggrunden venter: `database`, `redis`, `sqs` eller `sync`. Med `sync` venter intet: arbejdet udføres under den forespørgsel, der bad om det, og ingen kø-worker er nødvendig. `.env.example` og det udgivne containerbillede sætter begge `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Navnet på den kø, der ligger bag hver af de tre prioriteter, Monica sender sit arbejde med. Ændr et navn, mens dets kø er tom, og genstart derefter workerne. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Hvor arbejde, der mislykkedes, registreres. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Hoveddatabasen, `jobs`, `default`, `90` | Køen `database`: dens forbindelse, dens tabel, dens standardkø og hvor mange sekunder der går, før arbejde, der ikke blev færdigt, prøves igen. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Det samme for køen `redis`. |

Ingen af dem kan ændres fra administratorområdet.

## E-mail

| Indstilling | Standard | Hvad den gør | Administratorområdet |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Hvad der leverer e-mailen: `smtp`, `resend`, `sendmail` eller `ses`. `log` sender intet og skriver hver e-mail i loggen. | Ja |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP-serveren. | Ja |
| `MAIL_SCHEME` | Ingen | Skemaet for SMTP-forbindelsen, for eksempel `smtps`. | Ja |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Ingen | SMTP-serverens konto, fra din e-mailudbyder. | Ja |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, værdien af `APP_NAME` | Den adresse og det navn, e-mail sendes fra. | Ja |
| `RESEND_API_KEY` | Ingen | Nøglen til din Resend-konto, fra dens kontrolpanel, når `MAIL_MAILER` er `resend`. | Ja |
| `RESEND_WEBHOOK_SECRET` | Ingen | Signeringshemmeligheden for Resends webhook, fra dens kontrolpanel. Uden den ignoreres de leveringsrapporter, Resend sender. | Ja |
| `MAIL_URL` | Ingen | Hele SMTP-forbindelsen som én adresse. | Nej |
| `MAIL_EHLO_DOMAIN` | Værten i `APP_URL` | Det navn, Monica præsenterer sig med over for SMTP-serveren. | Nej |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Kommandoen til maileren `sendmail`. | Nej |
| `MAIL_LOG_CHANNEL` | Ingen | Den logkanal, maileren `log` skriver til. | Nej |

Maileren `ses` bruger indstillingerne `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` og `AWS_DEFAULT_REGION`, som står under Filer.

## Filer

| Indstilling | Standard | Hvad den gør | Administratorområdet |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Hvor uploadede filer opbevares: `local` for mappen `storage/app/private` i installationen, `s3` for en bucket. | Nej |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Ingen | Bucketens legitimationsoplysninger, fra din lagerudbyder. | Nej |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Ingen | Bucketen og dens region. | Nej |
| `AWS_ENDPOINT` | Ingen | Adressen på en lagertjeneste, der er kompatibel med S3 og ikke er Amazons. | Nej |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Sæt den til `true` for tjenester som MinIO. | Nej |
| `AWS_URL` | Ingen | Bucketens offentlige adresse, når den adskiller sig fra endpointet. | Nej |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Den største enkelte upload. Hold den under `upload_max_filesize` og `post_max_size` i PHP-konfigurationen. | Ja |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Ingen | Den længste side, i pixel, som et JPEG-, PNG- eller WebP-foto, der føjes til et billedfelt, må beholde. Et større foto skaleres ned og gemmes som WebP, uden sine EXIF-data, og originalen gemmes ikke. Tom gemmer hvert foto, som det blev uploadet. | Nej |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hvor mange dage en fil, som intet peger på, beholdes, før den fjernes. Hold den på 30 eller mere, det antal dage en slettet post venter i papirkurven. | Ja |

## Login

| Indstilling | Standard | Hvad den gør | Administratorområdet |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Om nogen må oprette en konto. Folk, der allerede har en, påvirkes ikke. | Ja |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Om en besøgende må efterlade en e-mailadresse for at vente på en konto, mens registreringen er lukket. En administrator optager dem fra **Venteliste** i administratorområdet. | Ja |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Om nogen må logge ind med et link, der sendes til dem på e-mail. | Ja |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Hvor længe et login-link virker. | Ja |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Hvor længe en person, der sætter flueben ved »husk mig«, forbliver logget ind. | Ja |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Hvor mange sekunder en bekræftelse af identitet varer, før en følsom ændring beder om den igen. | Nej |
| `TURNSTILE_ENABLED` | `false` | Om Cloudflare Turnstile holder robotter væk fra de offentlige formularer. | Nej |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Ingen | Nøglerne til din Turnstile-widget, fra Cloudflares kontrolpanel. | Nej |
| `PASSKEYS_USER_HANDLE_SECRET` | Værdien af `APP_KEY` | En hemmelighed, adgangsnøgler bygger på. Se krypteringsnøglen ovenfor, før du ændrer `APP_KEY`. | Nej |

### Login gennem en ekstern udbyder

En udbyder tilbydes, når alle dens indstillinger er udfyldt. Opret klient-id og hemmelighed i udbyderens egen konsol, og registrer `/sso/{name}/callback` dér som returadresse, under adressen på din instans. Alle disse indstillinger kan ændres fra administratorområdet.

| Udbyder | `{name}` | Indstillinger |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` og `ENTRA_TENANT` (standard `common`, som accepterer enhver Microsoft-konto) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` og `OKTA_AUTH_SERVER` til en brugerdefineret autorisationsserver |
| Enhver anden OpenID Connect-udbyder | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (navnet på knappen), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` eller `APPLE_CLIENT_SECRET` i stedet for nøglen |

Apple kræver pakken `socialiteproviders/apple`, som det udgivne containerbillede ikke indeholder. Uden den tilbydes Apple ikke.

Hver udbyder læser også en returadresse, som du sjældent behøver at angive, og som administratorområdet ikke kan ændre: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Påmindelser og notifikationer

| Indstilling | Standard | Hvad den gør | Administratorområdet |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Hvor langt frem datoerne for påmindelser forberedes. | Ja |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Hvor mange gange en notifikation, der blev afvist, forsøges. | Ja |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Hvor mange fejl der slår en kanal fra. | Ja |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Hvor længe en notifikation gemmes. | Ja |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Hvor længe koden, der beviser et telefonnummer, virker. | Nej |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Hvor mange forsøg en kode tillader. | Nej |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Hvor mange gange en kode sendes. | Nej |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Hvor længe man venter, før man kan bede om koden igen. | Nej |
| `TELEGRAM_BOT_TOKEN` | Ingen | Tokenet til din instans’ Telegram-bot, fra BotFather. | Ja |
| `TELEGRAM_BOT_URL` | Ingen | Botens offentlige adresse, for eksempel `https://t.me/YourBot`. | Ja |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Ingen | Hemmeligheden, der beviser, at et kald virkelig kom fra Telegram. Generér den med `openssl rand -hex 32`. | Ja |
| `VONAGE_KEY`, `VONAGE_SECRET` | Ingen | Legitimationsoplysningerne til din Vonage-konto, til sms’er. Den, der driver instansen, betaler for det, der sendes. | Ja |
| `VONAGE_SMS_FROM` | Ingen | Afsenderen, en modtager ser. Nogle lande afviser alt, der ikke er et rigtigt nummer. | Ja |

Telegram kræver pakken `laravel-notification-channels/telegram`, og sms’er kræver `laravel/vonage-notification-channel`. Det udgivne containerbillede indeholder ingen af dem. Uden sin pakke står en kanal på listen og siger, at den ikke er tilgængelig.

## API, assistenter og telefoner

| Indstilling | Standard | Hvad den gør | Administratorområdet |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Hvor mange elementer én side i en API-liste rummer, når kalderen ikke beder om noget bestemt. | Ja |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Den største side, en kalder må bede om. | Ja |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | De samme to tal for listen over kontaktoversigter. | Nej |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Hvor mange dage integrationsaktiviteten gemmes: hver forespørgsel, API-nøgler, forbundne apps og AI-assistenter har foretaget. Den ældre `MONICA_MCP_CALL_RETENTION_IN_DAYS` læses stadig, når denne ikke er angivet. | Nej |
| `LARAVELSABRE_ENABLED` | `true` | Om telefoner og andre apps må synkronisere over CardDAV og CalDAV. | Nej |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Ingen | Den ældste version af hver mobilapp, instansen accepterer, for eksempel `1.2.0`. Tom accepterer alle versioner. | Nej |

De nøgler, der signerer de forbundne assistenters tokens, er to filer, `storage/oauth-private.key` og `storage/oauth-public.key`. `php artisan monica:setup` opretter dem, når de mangler. For i stedet at levere dem gennem miljøet skal du sætte `PASSPORT_PRIVATE_KEY` og `PASSPORT_PUBLIC_KEY`.

## Søgning

| Indstilling | Standard | Hvad den gør |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Søgemaskinen: `database`, `meilisearch`, `typesense`, `algolia` eller `null` for at slå søgning fra. `database` kræver intet andet og tåler ikke tastefejl. |
| `SCOUT_PREFIX` | Ingen | Et præfiks til indeksernes navne, når flere instanser deler én søgemaskine. |
| `SCOUT_QUEUE` | `true` | Om poster indekseres i baggrunden. |
| `SCOUT_QUEUE_CONNECTION` | Værdien af `QUEUE_CONNECTION` | Den kø-forbindelse, indekseringen bruger. |
| `FULL_TEXT_INDEX` | `true` | Om søgemaskinen `database` bruger fuldtekstindeksene i MySQL, MariaDB og PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, ingen | Meilisearch-serveren og dens nøgle. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, en pladsholder | Typesense-serveren og dens nøgle. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Ingen | Identifikatorerne for din Algolia-applikation. |

Når du har valgt en søgemaskine, skal du køre `php artisan monica:rebuild-search-index`. Meilisearch, Typesense og Algolia kræver hver en klientpakke, og det udgivne containerbillede indeholder ingen af dem. Ingen af disse indstillinger kan ændres fra administratorområdet.

## Logge og fejlrapporter

| Indstilling | Standard | Hvad den gør |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Hvor logge går hen: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` eller `null`. Det udgivne containerbillede sætter `stderr`. |
| `LOG_STACK` | `single` | De kanaler, kanalen `stack` skriver til, adskilt af kommaer. |
| `LOG_LEVEL` | `debug` | Den mindst alvorlige besked, der gemmes. `warning` eller `error` holder filerne små. |
| `LOG_DAILY_DAYS` | `14` | Hvor mange dage kanalen `daily` gemmer. |
| `SENTRY_LARAVEL_DSN` | Ingen | Adressen på dit Sentry-projekt. Fejl sendes dertil, så snart den er angivet. `SENTRY_DSN` læses, når denne er tom. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Ingen | Det miljø og den udgave, en fejlrapport bærer. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Den andel af fejl, der sendes. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Ingen | Den andel af forespørgsler, der spores og profileres. Intet spores, så længe de er tomme. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, ingen | Om Laravel Nightwatch overvåger instansen, og tokenet til din Nightwatch-konto. Mens den er slået til, skal du køre `php artisan nightwatch:agent` ved siden af applikationen. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Den andel af forespørgsler, Nightwatch sporer. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Om det, en formular indeholdt, gemmes i et spor. Lad den stå slået fra: en formular indsendt til Monica er nogens adressebog. |

Ingen af dem kan ændres fra administratorområdet.

## Indstillinger kun for monicahq.com

Disse indstillinger former det, monicahq.com sælger. En selvhostet instans ignorerer grænserne og udbyder intet til salg, så lad dem stå uden værdi.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

De fire grænser og `CASHIER_CURRENCY` vises på skærmen **Instansindstillinger** i administratorområdet.

## Indstillinger kun til udvikling

Disse findes til folk, der arbejder på selve Monica. Lad dem stå uden værdi på en instans, som folk bruger.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope er et fejlfindingsværktøj, som er slået fra som standard: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Indstillinger, du kan lade være

Monica læser også disse. Hver af dem finjusterer en tjeneste, der er nævnt ovenfor, eller kobler en del af frameworket til, og dens standardværdi passer til en instans. De er opført, så hvert navn, Monica læser, står på denne side. Filerne under `config/` i repositoriet siger, hvad hver enkelt gør.

- **Autentificering.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessioner.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Andre e-mailtjenester**, som kræver en pakke, Monica ikke installerer. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Andre køer.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, som Monica ikke understøtter. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, til billedet `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-apps.** `OPENAI_APPS_CHALLENGE_TOKEN`, det token, OpenAI giver for at bekræfte domænet for MCP-serveren. Lad det stå tomt, medmindre du udgiver en app.
- **Logge.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Søgning.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Sms’er.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
