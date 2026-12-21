---
id: hosting.configuration
title: Konfigurationsreferens
description: Slå upp varje inställning som en instans läser från sin miljö, med standardvärde, vad den gör och om administratörsytan kan ändra den.
slug: konfigurationsreferens
section: kora-din-egen-instans
last_updated: 2026-12-20
---

# Konfigurationsreferens

Varje inställning som Monica läser från sin miljö: vad den gör, dess standardvärde och om en administratör kan ändra den i administratörsytan. De inställningar som en instans inte kan starta utan kommer först.

*För operatörer av en egen driftad instans.*

## Så når en inställning Monica

Monica läser sina inställningar från miljövariabler. På en server skriver du dem i en fil som heter `.env` i installationens rotmapp, med en kopia av `.env.example` som utgångspunkt. I en container skickar du dem till containern.

Monica kompilerar sin konfiguration när den förbereds för produktion. När du har ändrat ett värde på en server kör du `php artisan monica:setup --build` igen och startar sedan om kömottagarna, som läser sina inställningar bara en gång, när de startar.

### Administratörsytan går först

Vissa inställningar kan också ändras i administratörsytan, på skärmen **Instansinställningar**. Kolumnen **Administratörsytan** i varje tabell anger vilka. För dem gäller:

- Ett värde som sparas i administratörsytan går före värdet i miljön.
- När du återställer inställningen i administratörsytan tas det sparade värdet bort, och värdet i miljön gäller igen.
- En ändring når webbapplikationen direkt, och en kömottagare inom en minut.

@doc(admin.configuration) förklarar skärmen.

## Inställningar som varje instans behöver

| Inställning | Standard | Vad den gör |
| --- | --- | --- |
| `APP_KEY` | Ingen. **Obligatoriskt** | Instansens krypteringsnyckel. Se nedan. |
| `APP_URL` | `http://localhost`. **Obligatoriskt** | Instansens offentliga adress, till exempel `https://monica.example.com`. Monica bygger sina länkar utifrån den, och passnycklar är knutna till dess värd. |
| `APP_ENV` | `production` | `production` för en instans som människor använder. Utanför `local` och `testing` skriver Monica varje länk med `https`, så instansen måste serveras över HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Obligatoriskt** | Sätt den till `true`. Konton har då inga gränser för valv, kontakter eller lagring, ingenting erbjuds till försäljning och AI-assistenter har ingen hastighetsgräns. Den visas i administratörsytan och kan inte ändras där. |
| `DB_CONNECTION` | `sqlite` | Vilken databas som innehåller data: `sqlite`, `mysql`, `mariadb` eller `pgsql`. Se Databas nedan. |
| `APP_TRUSTED_PROXIES` | Ingen | **Obligatoriskt bakom en omvänd proxy.** Adresserna eller intervallen för proxyservrarna framför instansen, åtskilda med kommatecken, eller `*` för att lita på vilken som helst som ansluter. Utan den tar Monica proxyn för besökaren och ignorerar vad proxyn säger om förfrågan. |

### Krypteringsnyckeln

`APP_KEY` krypterar det som Monica lagrar krypterat i sin databas, till att börja med varje inställning som sparas i administratörsytan, och signerar de länkar som skickas ut via e-post.

Skapa en med något av kommandona och behåll prefixet `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Ge samma nyckel till varje process i instansen: webbapplikationen, kömottagaren och schemaläggaren.

:::warning
Spara en kopia av `APP_KEY` utanför servern. Om du förlorar den, eller byter ut den utan att behålla den gamla enligt beskrivningen nedan, kan de inställningar som sparats i administratörsytan och allt annat som Monica krypterade inte längre läsas, och ingen säkerhetskopia av databasen får tillbaka dem.
:::

För att byta nyckel lägger du den nya i `APP_KEY` och den gamla i `APP_PREVIOUS_KEYS`. Monica krypterar med den nya nyckeln och kan fortfarande läsa det som den gamla krypterade. `APP_PREVIOUS_KEYS` tar flera nycklar åtskilda med kommatecken.

Passnycklar bygger på `PASSKEYS_USER_HANDLE_SECRET`, som får värdet av `APP_KEY` om du inte anger något. Innan du byter `APP_KEY` sätter du `PASSKEYS_USER_HANDLE_SECRET` till den gamla nyckeln, så att de passnycklar som människor redan har registrerat behåller den hemlighet de skapades med.

## Applikationen

| Inställning | Standard | Vad den gör | Administratörsytan |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Namnet som visas i sidtitlar och e-postmeddelanden. | Nej |
| `APP_DEBUG` | `false` | Visar detaljerna i ett fel på skärmen. Låt den vara `false` på en instans som människor använder, eftersom detaljerna innehåller delar av din konfiguration. | Nej |
| `APP_LOCALE` | `en` | Språket som används när inget anger vilket språk läsaren vill ha. | Nej |
| `APP_FALLBACK_LOCALE` | `en` | Språket som används för en mening som saknar översättning. | Nej |
| `APP_TRUSTED_HOSTS` | Ingen | Reguljära uttryck, åtskilda med kommatecken, som anger vilka värdar instansen svarar på utöver värden i `APP_URL` och dess underdomäner. När den är satt avvisas en förfrågan till vilken annan värd som helst. | Nej |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Sätt den till `true` när instansen serveras via Cloudflare. Dess adressintervall litas då på vid sidan av `APP_TRUSTED_PROXIES`. Kör `php artisan cloudflare:reload` när du har ändrat någon av dem. | Nej |
| `APP_PREVIOUS_KEYS` | Ingen | Tidigare värden för `APP_KEY`, åtskilda med kommatecken. | Nej |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Var tillståndet från `php artisan down` lagras. | Nej |
| `MONICA_INSTANCE` | Värden i `APP_URL` | Namnet som instansen rapporterar på `/api/status`. | Nej |
| `MONICA_VERSION` | Den installerade utgåvan | Versionen som instansen rapporterar på `/api/status`. Låt den vara osatt. | Nej |
| `MONICA_COMMIT` | Den installerade commiten | Den commit som `monica:setup` jämför med för att avgöra om referensdatan behöver läggas in igen. Lämna den osatt. | Nej |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Var användarvillkoren för din instans finns. | Nej |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Var integritetspolicyn för din instans finns. | Nej |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Den offentliga webbplats som sidhuvudet i den här guiden länkar till. | Nej |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Om sökmotorer får lista de sidor som vem som helst kan läsa: den här guiden, utvecklardokumentationen och marknadsplatsen. Alla andra sidor lämnas utanför oavsett vad den säger. | Nej |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Ingen | Hur många dagar besöken på en delningslänk sparas. Tom sparar varje besök. | Nej |
| `MONICA_SUPPORT_ENABLED` | `false` | Om människor får skriva till administratörerna inifrån Monica. | Nej |
| `MONICA_CHANGELOG_ENABLED` | `false` | Om instansen visar Nyheter, med röster och kommentarer. | Ja |

## Databas

| Inställning | Standard | Vad den gör |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` eller `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` för SQLite, annars `laravel` | Sökvägen till SQLite-filen, eller databasens namn. |
| `DB_HOST` | `127.0.0.1` | Databasserverns värd. |
| `DB_PORT` | `3306`, eller `5432` för PostgreSQL | Databasserverns port. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, tomt | Kontot som Monica ansluter med. |
| `DB_URL` | Ingen | Hela anslutningen som en enda adress, i stället för inställningarna ovan. |
| `DB_SOCKET` | Ingen | En Unix-socket, för MySQL och MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` och `utf8mb4_unicode_ci` för MySQL och MariaDB, `utf8` för PostgreSQL | Anslutningens teckenuppsättning och sorteringsordning. |
| `MYSQL_ATTR_SSL_CA` | Ingen | Filen med certifikatutfärdaren, för att nå MySQL eller MariaDB över TLS. |
| `DB_SSLMODE` | `prefer` | Hur PostgreSQL använder TLS. |
| `DB_FOREIGN_KEYS` | `true` | Om SQLite tillämpar främmande nycklar. Låt den vara på. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Hur länge frågan bakom en smart lista får köra på MySQL, MariaDB eller PostgreSQL innan den överges. SQLite har ingen sådan gräns. |

Ingen av dessa kan ändras i administratörsytan.

## Sessioner och cache

| Inställning | Standard | Vad den gör |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Var sessioner lagras: `database`, `file`, `redis` eller `memcached`. |
| `SESSION_LIFETIME` | `120` | Hur många minuter en session varar utan aktivitet. |
| `SESSION_ENCRYPT` | `false` | Om innehållet i en session krypteras där det lagras. |
| `SESSION_DOMAIN` | Ingen | Behövs bara för att dela sessionskakan med underdomäner. |
| `SESSION_SECURE_COOKIE` | Ingen | Sätt den till `true` för att skicka sessionskakan bara över HTTPS. |
| `SESSION_COOKIE` | Applikationens namn följt av `-session` | Sessionskakans namn. |
| `CACHE_STORE` | `database` | Var cachen lagras: `database`, `file`, `redis`, `memcached` eller `dynamodb`. |
| `CACHE_PREFIX` | Byggs av `APP_NAME` | Behövs bara när flera applikationer delar en cache. |
| `PENNANT_STORE` | `database` | Var flaggornas tillstånd lagras. Låt den vara som den är. |
| `REDIS_CLIENT` | `phpredis` | PHP-tillägget som Monica når Redis med. Låt den vara som den är. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Redis-servern, när cachen, sessionerna eller kön använder Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Ingen | Kontot som Monica ansluter till Redis med. |
| `REDIS_URL` | Ingen | Hela Redis-anslutningen som en enda adress. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Ingen | Hur Redis-cachen lagrar sina värden: `php`, `igbinary`, `msgpack` eller `json`, sedan `lzf`, `zstd` eller `lz4`. PHP Redis-tillägget måste vara byggt med det du väljer. Kör `php artisan cache:clear` efter att du har ändrat någon av dem. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Memcached-servern, när cachen eller sessionerna använder den. |

Ingen av dessa kan ändras i administratörsytan.

## Arbete i bakgrunden

| Inställning | Standard | Vad den gör |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Var arbete i bakgrunden väntar: `database`, `redis`, `sqs` eller `sync`. Med `sync` väntar ingenting: arbetet utförs under förfrågan som bad om det, och ingen kömottagare behövs. `.env.example` och den publicerade containeravbilden sätter båda `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Namnet på kön bakom var och en av de tre prioriteter som Monica ger sitt arbete. Byt ett namn medan dess kö är tom och starta sedan om kömottagarna. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Var arbete som misslyckades registreras. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Huvuddatabasen, `jobs`, `default`, `90` | Kön `database`: dess anslutning, dess tabell, dess standardkö och hur många sekunder som går innan arbete som inte blev klart försöks igen. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Samma sak för kön `redis`. |

Ingen av dessa kan ändras i administratörsytan.

## E-post

| Inställning | Standard | Vad den gör | Administratörsytan |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Vad som levererar e-postmeddelandet: `smtp`, `resend`, `sendmail` eller `ses`. `log` skickar ingenting och skriver varje e-postmeddelande till loggen. | Ja |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP-servern. | Ja |
| `MAIL_SCHEME` | Ingen | Schemat för SMTP-anslutningen, till exempel `smtps`. | Ja |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Ingen | SMTP-serverns konto, från din e-postleverantör. | Ja |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, värdet av `APP_NAME` | Adressen och namnet som e-postmeddelanden skickas från. | Ja |
| `RESEND_API_KEY` | Ingen | Nyckeln till ditt Resend-konto, från dess instrumentpanel, när `MAIL_MAILER` är `resend`. | Ja |
| `RESEND_WEBHOOK_SECRET` | Ingen | Signeringshemligheten för Resends webhook, från dess instrumentpanel. Utan den ignoreras de leveransrapporter som Resend skickar. | Ja |
| `MAIL_URL` | Ingen | Hela SMTP-anslutningen som en enda adress. | Nej |
| `MAIL_EHLO_DOMAIN` | Värden i `APP_URL` | Namnet som Monica presenterar sig med för SMTP-servern. | Nej |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Kommandot för sändaren `sendmail`. | Nej |
| `MAIL_LOG_CHANNEL` | Ingen | Loggkanalen som sändaren `log` skriver till. | Nej |

Sändaren `ses` använder inställningarna `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` och `AWS_DEFAULT_REGION` som listas under Filer.

## Filer

| Inställning | Standard | Vad den gör | Administratörsytan |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Var uppladdade filer lagras: `local` för mappen `storage/app/private` i installationen, `s3` för en bucket. | Nej |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Ingen | Bucketens inloggningsuppgifter, från din lagringsleverantör. | Nej |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Ingen | Bucketen och dess region. | Nej |
| `AWS_ENDPOINT` | Ingen | Adressen till en lagringstjänst som är kompatibel med S3 och inte är Amazons. | Nej |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Sätt den till `true` för tjänster som MinIO. | Nej |
| `AWS_URL` | Ingen | Bucketens offentliga adress, när den skiljer sig från slutpunkten. | Nej |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Den största enskilda uppladdningen. Håll den under `upload_max_filesize` och `post_max_size` i PHP-konfigurationen. | Ja |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Ingen | Den längsta sidan, i pixlar, som ett JPEG-, PNG- eller WebP-foto som läggs till i ett bildfält får behålla. Ett större foto skalas ned och sparas som WebP, utan sina EXIF-data, och originalet sparas inte. Tom sparar varje foto som det laddades upp. | Nej |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hur många dagar en fil som inget pekar på sparas innan den tas bort. Håll den på 30 eller mer, det antal dagar en raderad post väntar i papperskorgen. | Ja |

## Inloggning

| Inställning | Standard | Vad den gör | Administratörsytan |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Om någon får skapa ett konto. De som redan har ett påverkas inte. | Ja |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Om en besökare får lämna en e-postadress för att vänta på ett konto medan registreringen är stängd. En administratör släpper in dem från **Väntelista** i administratörsytan. | Ja |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Om någon får logga in med en länk som skickas till personen via e-post. | Ja |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Hur länge en inloggningslänk fungerar. | Ja |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Hur länge någon som bockar i ”Kom ihåg mig” förblir inloggad. | Ja |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Hur många sekunder en bekräftelse av identitet varar innan en känslig ändring ber om den igen. | Nej |
| `TURNSTILE_ENABLED` | `false` | Om Cloudflare Turnstile håller robotar borta från de offentliga formulären. | Nej |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Ingen | Nycklarna till din Turnstile-widget, från Cloudflares instrumentpanel. | Nej |
| `PASSKEYS_USER_HANDLE_SECRET` | Värdet av `APP_KEY` | En hemlighet som passnycklar bygger på. Se krypteringsnyckeln ovan innan du ändrar `APP_KEY`. | Nej |

### Logga in via en extern leverantör

En leverantör erbjuds när alla dess inställningar är ifyllda. Skapa klientidentifieraren och hemligheten i leverantörens egen konsol och registrera `/sso/{name}/callback` där som returadress, under din instans adress. Alla dessa inställningar kan ändras i administratörsytan.

| Leverantör | `{name}` | Inställningar |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` och `ENTRA_TENANT` (standard `common`, som godtar vilket Microsoft-konto som helst) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` och `OKTA_AUTH_SERVER` för en egen auktoriseringsserver |
| Vilken annan OpenID Connect-leverantör som helst | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (namnet på knappen), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, eller `APPLE_CLIENT_SECRET` i stället för nyckeln |

Apple kräver paketet `socialiteproviders/apple`, som den publicerade containeravbilden inte innehåller. Utan det erbjuds inte Apple.

Varje leverantör läser också en returadress som du sällan behöver ange och som administratörsytan inte kan ändra: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Påminnelser och aviseringar

| Inställning | Standard | Vad den gör | Administratörsytan |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Hur långt i förväg datumen för påminnelser förbereds. | Ja |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Hur många gånger en avisering som avvisades försöks igen. | Ja |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Hur många misslyckanden som stänger av en kanal. | Ja |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Hur länge en avisering sparas. | Ja |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Hur länge koden som bekräftar ett telefonnummer fungerar. | Nej |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Hur många försök en kod tillåter. | Nej |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Hur många gånger en kod skickas. | Nej |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Hur länge någon väntar innan koden kan begäras igen. | Nej |
| `TELEGRAM_BOT_TOKEN` | Ingen | Token för Telegram-boten för din instans, från BotFather. | Ja |
| `TELEGRAM_BOT_URL` | Ingen | Botens offentliga adress, till exempel `https://t.me/YourBot`. | Ja |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Ingen | Hemligheten som bevisar att ett anrop verkligen kom från Telegram. Skapa den med `openssl rand -hex 32`. | Ja |
| `VONAGE_KEY`, `VONAGE_SECRET` | Ingen | Inloggningsuppgifterna till ditt Vonage-konto, för sms. Den som driver instansen betalar för det som skickas. | Ja |
| `VONAGE_SMS_FROM` | Ingen | Avsändaren som en mottagare ser. Vissa länder avvisar allt som inte är ett riktigt nummer. | Ja |

Telegram kräver paketet `laravel-notification-channels/telegram` och sms kräver `laravel/vonage-notification-channel`. Den publicerade containeravbilden innehåller ingetdera. Utan sitt paket listas en kanal och anger att den inte är tillgänglig.

## API, assistenter och telefoner

| Inställning | Standard | Vad den gör | Administratörsytan |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Hur många objekt en sida i en API-lista innehåller när anroparen inte ber om något särskilt. | Ja |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Den största sidan som en anropare får be om. | Ja |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Samma två tal för listan med kontaktsammanfattningar. | Nej |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Hur många dagar integrationsaktiviteten sparas: varje förfrågan som API-nycklar, anslutna appar och AI-assistenter gjorde. Den äldre `MONICA_MCP_CALL_RETENTION_IN_DAYS` läses fortfarande när den här inte är satt. | Nej |
| `LARAVELSABRE_ENABLED` | `true` | Om telefoner och andra appar får synkronisera över CardDAV och CalDAV. | Nej |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Ingen | Den äldsta versionen av varje mobilapp som instansen godtar, till exempel `1.2.0`. Tomt godtar varje version. | Nej |

Nycklarna som signerar token för anslutna assistenter är två filer, `storage/oauth-private.key` och `storage/oauth-public.key`. `php artisan monica:setup` skapar dem när de saknas. För att i stället tillhandahålla dem via miljön sätter du `PASSPORT_PRIVATE_KEY` och `PASSPORT_PUBLIC_KEY`.

## Sökning

| Inställning | Standard | Vad den gör |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Sökmotorn: `database`, `meilisearch`, `typesense`, `algolia`, eller `null` för att stänga av sökningen. `database` behöver ingenting annat och tolererar inte skrivfel. |
| `SCOUT_PREFIX` | Ingen | Ett prefix för indexens namn, när flera instanser delar en motor. |
| `SCOUT_QUEUE` | `true` | Om poster indexeras i bakgrunden. |
| `SCOUT_QUEUE_CONNECTION` | Värdet av `QUEUE_CONNECTION` | Köanslutningen som indexeringen använder. |
| `FULL_TEXT_INDEX` | `true` | Om motorn `database` använder fulltextindexen i MySQL, MariaDB och PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, ingen | Meilisearch-servern och dess nyckel. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, en platshållare | Typesense-servern och dess nyckel. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Ingen | Identifierarna för din Algolia-applikation. |

När du har valt en motor kör du `php artisan monica:rebuild-search-index`. Meilisearch, Typesense och Algolia kräver var sitt klientpaket, och den publicerade containeravbilden innehåller inget av dem. Ingen av de här inställningarna kan ändras i administratörsytan.

## Loggar och felrapporter

| Inställning | Standard | Vad den gör |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Dit loggar går: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` eller `null`. Den publicerade containeravbilden sätter `stderr`. |
| `LOG_STACK` | `single` | Kanalerna som kanalen `stack` skriver till, åtskilda med kommatecken. |
| `LOG_LEVEL` | `debug` | Det minst allvarliga meddelandet som sparas. `warning` eller `error` håller filerna små. |
| `LOG_DAILY_DAYS` | `14` | Hur många dagar kanalen `daily` sparar. |
| `SENTRY_LARAVEL_DSN` | Ingen | Adressen till ditt Sentry-projekt. Fel skickas dit när den är satt. `SENTRY_DSN` läses när den här är tom. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Ingen | Miljön och utgåvan som en felrapport bär med sig. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Andelen fel som skickas. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Ingen | Andelen förfrågningar som spåras och profileras. Ingenting spåras medan de är tomma. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, ingen | Om Laravel Nightwatch bevakar instansen, och token för ditt Nightwatch-konto. Medan den är på kör du `php artisan nightwatch:agent` vid sidan av applikationen. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Andelen förfrågningar som Nightwatch spårar. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Om det som ett formulär innehöll sparas i ett spår. Låt den vara av: ett formulär som skickas till Monica är någons adressbok. |

Ingen av dessa kan ändras i administratörsytan.

## Inställningar enbart för monicahq.com

De här inställningarna formar det som monicahq.com säljer. En egen driftad instans ignorerar gränserna och erbjuder ingenting till försäljning, så låt dem vara osatta.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

De fyra gränserna och `CASHIER_CURRENCY` visas på skärmen **Instansinställningar** i administratörsytan.

## Inställningar enbart för utveckling

De finns för dem som arbetar med Monica själv. Låt dem vara osatta på en instans som människor använder.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope är ett felsökningsverktyg som är av som standard: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Inställningar du kan låta vara

Monica läser också dessa. Var och en justerar en tjänst som nämns ovan, eller kopplar ihop en del av ramverket, och dess standardvärde passar en instans. De listas så att varje namn som Monica läser finns på den här sidan. Filerna under `config/` i kodförvaret säger vad var och en gör.

- **Autentisering.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessioner.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Andra e-posttjänster**, som kräver ett paket som Monica inte installerar. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Andra köer.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, som Monica inte stöder. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, för avbilden `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-appar.** `OPENAI_APPS_CHALLENGE_TOKEN`, den token OpenAI ger för att verifiera domänen för MCP-servern. Lämna den tom om du inte publicerar en app.
- **Loggar.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Sökning.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Sms.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
