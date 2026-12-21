---
id: hosting.configuration
title: Referència de configuració
description: Consulta cada paràmetre que una instància llegeix de l’entorn, amb el valor per defecte, què fa i si l’espai d’administració el pot canviar.
slug: referencia-de-configuracio
section: executa-la-teva-propia-instancia
last_updated: 2026-12-20
---

# Referència de configuració

Tots els paràmetres que Monica llegeix de l’entorn: què fan, el valor per defecte i si un administrador els pot canviar des de l’espai d’administració. Primer hi ha els paràmetres sense els quals una instància no pot arrencar.

*Per a qui gestiona una instància pròpia.*

## Com arriba un paràmetre a Monica

Monica llegeix els paràmetres de variables d’entorn. En un servidor, els escrius en un fitxer anomenat `.env` a l’arrel de la instal·lació, partint d’una còpia de `.env.example`. En un contenidor, els passes al contenidor.

Monica compila la configuració quan es prepara per a producció. Després de canviar un valor en un servidor, torna a executar `php artisan monica:setup --build` i reinicia els treballadors de cua, que llegeixen els paràmetres una sola vegada, quan arrenquen.

### Primer, l’espai d’administració

Alguns paràmetres també es poden canviar des de l’espai d’administració, a la pantalla **Configuració de la instància**. La columna **Espai d’administració** de cada taula diu quins. Per a aquests:

- Un valor desat des de l’espai d’administració preval sobre el de l’entorn.
- Restaurar el paràmetre a l’espai d’administració elimina el valor desat, i torna a aplicar-se el valor de l’entorn.
- Un canvi arriba a l’aplicació web a l’instant, i a un treballador de cua en menys d’un minut.

@doc(admin.configuration) explica la pantalla.

## Paràmetres que tota instància necessita

| Paràmetre | Per defecte | Què fa |
| --- | --- | --- |
| `APP_KEY` | Cap. **Obligatori** | La clau de xifratge de la instància. Mira més avall. |
| `APP_URL` | `http://localhost`. **Obligatori** | L’adreça pública de la instància, com `https://monica.example.com`. Monica hi construeix els enllaços, i les claus d’accés queden lligades al seu amfitrió. |
| `APP_ENV` | `production` | `production` per a una instància que fa servir gent. Fora de `local` i `testing`, Monica escriu tots els enllaços amb `https`, així que la instància s’ha de servir per HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Obligatori** | Posa-hi `true`. Els comptes deixen de tenir cap límit de caixes fortes, de contactes i d’emmagatzematge, no s’ofereix res a la venda, i els assistents d’IA no tenen cap límit de freqüència. Es mostra a l’espai d’administració i no s’hi pot canviar. |
| `DB_CONNECTION` | `sqlite` | Quina base de dades conté les dades: `sqlite`, `mysql`, `mariadb` o `pgsql`. Mira Base de dades més avall. |
| `APP_TRUSTED_PROXIES` | Cap | **Obligatori darrere d’un servidor intermediari invers.** Les adreces o els intervals dels intermediaris situats davant de la instància, separats per comes, o `*` per creure qualsevol que es connecti. Sense això, Monica pren l’intermediari per la persona visitant i ignora el que l’intermediari diu de la sol·licitud. |

### La clau de xifratge

`APP_KEY` xifra el que Monica desa xifrat a la base de dades, començant per cada paràmetre desat des de l’espai d’administració, i signa els enllaços que envia per correu.

Genera’n una amb qualsevol de les dues ordres, i conserva el prefix `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Dona la mateixa clau a tots els processos de la instància: l’aplicació web, el treballador de cua i el planificador.

:::warning
Guarda una còpia d’`APP_KEY` fora del servidor. Si la perds, o la substitueixes sense conservar l’antiga tal com es descriu més avall, els paràmetres desats des de l’espai d’administració i tot el que Monica ha xifrat ja no es poden llegir, i cap còpia de seguretat de la base de dades no ho recupera.
:::

Per canviar la clau, posa la nova a `APP_KEY` i l’antiga a `APP_PREVIOUS_KEYS`. Monica xifra amb la clau nova i encara pot llegir el que va xifrar l’antiga. `APP_PREVIOUS_KEYS` accepta diverses claus separades per comes.

Les claus d’accés es basen en `PASSKEYS_USER_HANDLE_SECRET`, que pren el valor d’`APP_KEY` si no l’estableixes. Abans de canviar `APP_KEY`, posa a `PASSKEYS_USER_HANDLE_SECRET` la clau antiga, perquè les claus d’accés que la gent ja ha registrat conservin el secret amb què es van crear.

## L’aplicació

| Paràmetre | Per defecte | Què fa | Espai d’administració |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | El nom que es mostra als títols de pàgina i als correus. | No |
| `APP_DEBUG` | `false` | Mostra en pantalla el detall d’un error. Mantén-lo a `false` en una instància que fa servir gent, perquè aquest detall inclou parts de la configuració. | No |
| `APP_LOCALE` | `en` | L’idioma que es fa servir quan res no diu quin vol la persona. | No |
| `APP_FALLBACK_LOCALE` | `en` | L’idioma que es fa servir per a una frase que no té traducció. | No |
| `APP_TRUSTED_HOSTS` | Cap | Expressions regulars, separades per comes, que anomenen els amfitrions en què respon la instància a més de l’amfitrió d’`APP_URL` i els seus subdominis. Un cop establert, es rebutja qualsevol sol·licitud adreçada a un altre amfitrió. | No |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Posa-hi `true` quan la instància es serveix a través de Cloudflare. Els seus intervals d’adreces passen a ser de confiança, a més d’`APP_TRUSTED_PROXIES`. Executa `php artisan cloudflare:reload` després de canviar-ne qualsevol. | No |
| `APP_PREVIOUS_KEYS` | Cap | Valors anteriors d’`APP_KEY`, separats per comes. | No |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | On es guarda l’estat de `php artisan down`. | No |
| `MONICA_INSTANCE` | L’amfitrió d’`APP_URL` | El nom amb què la instància s’identifica a `/api/status`. | No |
| `MONICA_VERSION` | La versió instal·lada | La versió que la instància indica a `/api/status`. Deixa-ho sense establir. | No |
| `MONICA_COMMIT` | El commit instal·lat | El commit que `monica:setup` compara per decidir si cal tornar a carregar les dades de referència. Deixa-ho sense establir. | No |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | On són les condicions d’ús de la teva instància. | No |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | On és la política de privadesa de la teva instància. | No |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | El lloc públic al qual enllaça la capçalera d’aquesta guia. | No |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Si els cercadors poden llistar les pàgines que qualsevol persona pot llegir: aquesta guia, la documentació per a desenvolupadors i el mercat. Totes les altres pàgines queden fora, digui el que digui això. | No |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Cap | Quants dies es conserven les visites d’un enllaç de compartició. Buit conserva totes les visites. | No |
| `MONICA_SUPPORT_ENABLED` | `false` | Si la gent pot escriure als administradors des de dins de Monica. | No |
| `MONICA_CHANGELOG_ENABLED` | `false` | Si la instància mostra Novetats, amb els vots i els comentaris. | Sí |

## Base de dades

| Paràmetre | Per defecte | Què fa |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` o `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` per a SQLite, `laravel` en els altres casos | El camí del fitxer SQLite, o el nom de la base de dades. |
| `DB_HOST` | `127.0.0.1` | L’amfitrió del servidor de bases de dades. |
| `DB_PORT` | `3306`, o `5432` per a PostgreSQL | El port del servidor de bases de dades. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, buit | El compte amb què es connecta Monica. |
| `DB_URL` | Cap | Tota la connexió com una sola adreça, en lloc dels paràmetres anteriors. |
| `DB_SOCKET` | Cap | Un sòcol Unix, per a MySQL i MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` i `utf8mb4_unicode_ci` per a MySQL i MariaDB, `utf8` per a PostgreSQL | El joc de caràcters i la collació de la connexió. |
| `MYSQL_ATTR_SSL_CA` | Cap | El fitxer de l’autoritat de certificació, per arribar a MySQL o MariaDB per TLS. |
| `DB_SSLMODE` | `prefer` | Com fa servir PostgreSQL el TLS. |
| `DB_FOREIGN_KEYS` | `true` | Si SQLite fa respectar les claus foranes. Deixa-ho activat. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Quant de temps pot executar-se la consulta que hi ha darrere d’una llista intel·ligent a MySQL, MariaDB o PostgreSQL abans d’abandonar-la. SQLite no té aquest límit. |

Cap d’aquests es pot canviar des de l’espai d’administració.

## Sessions i memòria cau

| Paràmetre | Per defecte | Què fa |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | On es guarden les sessions: `database`, `file`, `redis` o `memcached`. |
| `SESSION_LIFETIME` | `120` | Quants minuts dura una sessió sense activitat. |
| `SESSION_ENCRYPT` | `false` | Si el contingut d’una sessió es xifra allà on es guarda. |
| `SESSION_DOMAIN` | Cap | Només cal per compartir la galeta de sessió amb subdominis. |
| `SESSION_SECURE_COOKIE` | Cap | Posa-hi `true` per enviar la galeta de sessió només per HTTPS. |
| `SESSION_COOKIE` | El nom de l’aplicació seguit de `-session` | El nom de la galeta de sessió. |
| `CACHE_STORE` | `database` | On es guarda la memòria cau: `database`, `file`, `redis`, `memcached` o `dynamodb`. |
| `CACHE_PREFIX` | Construït a partir d’`APP_NAME` | Només cal quan diverses aplicacions comparteixen una mateixa memòria cau. |
| `PENNANT_STORE` | `database` | On es guarda l’estat dels indicadors. Deixa-ho tal com és. |
| `REDIS_CLIENT` | `phpredis` | L’extensió de PHP amb què Monica arriba a Redis. Deixa-ho tal com és. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | El servidor Redis, quan la memòria cau, les sessions o la cua fan servir Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Cap | El compte amb què Monica es connecta a Redis. |
| `REDIS_URL` | Cap | Tota la connexió a Redis com una sola adreça. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Cap | Com la memòria cau de Redis desa els seus valors: `php`, `igbinary`, `msgpack` o `json`, i després `lzf`, `zstd` o `lz4`. L’extensió PHP Redis s’ha de compilar amb la que triïs. Executa `php artisan cache:clear` després de canviar-ne qualsevol dels dos. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | El servidor Memcached, quan la memòria cau o les sessions el fan servir. |

Cap d’aquests es pot canviar des de l’espai d’administració.

## Feina en segon pla

| Paràmetre | Per defecte | Què fa |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | On espera la feina en segon pla: `database`, `redis`, `sqs` o `sync`. Amb `sync`, res no espera: la feina es fa durant la sol·licitud que l’ha demanada, i no cal cap treballador de cua. `.env.example` i la imatge de contenidor publicada estableixen tots dos `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | El nom de la cua darrere de cadascuna de les tres prioritats amb què Monica envia la feina. Canvia un nom mentre la seva cua és buida, i reinicia els treballadors. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | On es registra la feina que ha fallat. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | La base de dades principal, `jobs`, `default`, `90` | La cua `database`: la connexió, la taula, la cua per defecte, i quants segons passen abans que es torni a intentar la feina que no ha acabat. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | El mateix per a la cua `redis`. |

Cap d’aquests es pot canviar des de l’espai d’administració.

## Correu

| Paràmetre | Per defecte | Què fa | Espai d’administració |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Què transporta el correu: `smtp`, `resend`, `sendmail` o `ses`. `log` no envia res i escriu cada correu al registre. | Sí |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | El servidor SMTP. | Sí |
| `MAIL_SCHEME` | Cap | L’esquema de la connexió SMTP, com `smtps`. | Sí |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Cap | El compte del servidor SMTP, que dona el teu proveïdor de correu. | Sí |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, el valor d’`APP_NAME` | L’adreça i el nom des dels quals s’envia el correu. | Sí |
| `RESEND_API_KEY` | Cap | La clau del teu compte de Resend, del seu tauler, quan `MAIL_MAILER` és `resend`. | Sí |
| `RESEND_WEBHOOK_SECRET` | Cap | El secret de signatura del webhook de Resend, del seu tauler. Sense això, s’ignoren els informes de lliurament que envia Resend. | Sí |
| `MAIL_URL` | Cap | Tota la connexió SMTP com una sola adreça. | No |
| `MAIL_EHLO_DOMAIN` | L’amfitrió d’`APP_URL` | El nom amb què Monica es presenta al servidor SMTP. | No |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | L’ordre del transport `sendmail`. | No |
| `MAIL_LOG_CHANNEL` | Cap | El canal de registre en què escriu el transport `log`. | No |

El transport `ses` fa servir els paràmetres `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` i `AWS_DEFAULT_REGION` que es llisten a Fitxers.

## Fitxers

| Paràmetre | Per defecte | Què fa | Espai d’administració |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | On es guarden els fitxers pujats: `local` per a la carpeta `storage/app/private` de la instal·lació, `s3` per a un dipòsit. | No |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Cap | Les credencials del dipòsit, que dona el teu proveïdor d’emmagatzematge. | No |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Cap | El dipòsit i la seva regió. | No |
| `AWS_ENDPOINT` | Cap | L’adreça d’un servei d’emmagatzematge compatible amb S3 que no és el d’Amazon. | No |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Posa-hi `true` per a serveis com MinIO. | No |
| `AWS_URL` | Cap | L’adreça pública del dipòsit, quan difereix del punt d’accés. | No |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | La pujada única més gran. Mantén-lo per sota d’`upload_max_filesize` i `post_max_size` a la configuració de PHP. | Sí |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Cap | El costat més llarg, en píxels, que pot conservar una foto JPEG, PNG o WebP afegida a un camp d’imatge. Una foto més gran es redueix i es desa com a WebP, sense les dades EXIF, i l’original no es conserva. Buit conserva totes les fotos tal com s’han pujat. | No |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Quants dies es conserva un fitxer al qual no apunta res abans d’eliminar-lo. Mantén-lo a 30 o més, el nombre de dies que un registre esborrat espera a la paperera. | Sí |

## Accés

| Paràmetre | Per defecte | Què fa | Espai d’administració |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Si algú pot crear un compte. Les persones que ja en tenen un no es veuen afectades. | Sí |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Si un visitant pot deixar una adreça de correu per esperar un compte mentre el registre és tancat. Un administrador l’admet des de la **Llista d’espera** de l’espai d’administració. | Sí |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Si algú pot iniciar la sessió amb un enllaç que rep per correu. | Sí |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Quant de temps funciona un enllaç d’inici de sessió. | Sí |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Quant de temps continua amb la sessió iniciada qui marca «Recorda’m». | Sí |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Quants segons dura una confirmació d’identitat abans que un canvi delicat la torni a demanar. | No |
| `TURNSTILE_ENABLED` | `false` | Si Cloudflare Turnstile manté els robots lluny dels formularis públics. | No |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Cap | Les claus del teu giny de Turnstile, del tauler de Cloudflare. | No |
| `PASSKEYS_USER_HANDLE_SECRET` | El valor d’`APP_KEY` | Un secret en què es basen les claus d’accés. Mira la clau de xifratge més amunt abans de canviar `APP_KEY`. | No |

### Accés amb un proveïdor extern

Un proveïdor s’ofereix quan tots els seus paràmetres estan omplerts. Crea l’identificador de client i el secret a la consola del mateix proveïdor, i hi registra `/sso/{name}/callback` com a adreça de retorn, sota l’adreça de la teva instància. Tots aquests paràmetres es poden canviar des de l’espai d’administració.

| Proveïdor | `{name}` | Paràmetres |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, i `ENTRA_TENANT` (per defecte `common`, que accepta qualsevol compte de Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, i `OKTA_AUTH_SERVER` per a un servidor d’autorització personalitzat |
| Qualsevol altre proveïdor OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (el nom que hi ha al botó), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, o `APPLE_CLIENT_SECRET` en lloc de la clau |

Apple necessita el paquet `socialiteproviders/apple`, que la imatge de contenidor publicada no inclou. Sense ell, Apple no s’ofereix.

Cada proveïdor també llegeix una adreça de retorn que poques vegades cal establir, i que l’espai d’administració no pot canviar: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Recordatoris i notificacions

| Paràmetre | Per defecte | Què fa | Espai d’administració |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Amb quanta antelació es preparen les dates dels recordatoris. | Sí |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Quantes vegades es torna a provar una notificació que s’ha rebutjat. | Sí |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Quantes errades desactiven un canal. | Sí |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Quant de temps es conserva una notificació. | Sí |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Quant de temps funciona el codi que comprova un número de telèfon. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Quants intents permet un codi. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Quantes vegades s’envia un codi. | No |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Quant espera una persona abans de tornar a demanar el codi. | No |
| `TELEGRAM_BOT_TOKEN` | Cap | El testimoni del bot de Telegram de la teva instància, de BotFather. | Sí |
| `TELEGRAM_BOT_URL` | Cap | L’adreça pública del bot, com `https://t.me/YourBot`. | Sí |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Cap | El secret que prova que una crida ve realment de Telegram. Genera’l amb `openssl rand -hex 32`. | Sí |
| `VONAGE_KEY`, `VONAGE_SECRET` | Cap | Les credencials del teu compte de Vonage, per als missatges de text. Qui gestiona la instància paga el que s’envia. | Sí |
| `VONAGE_SMS_FROM` | Cap | El remitent que veu qui els rep. Alguns països rebutgen tot el que no és un número real. | Sí |

Telegram necessita el paquet `laravel-notification-channels/telegram` i els missatges de text necessiten `laravel/vonage-notification-channel`. La imatge de contenidor publicada no inclou cap dels dos. Sense el seu paquet, un canal apareix a la llista i diu que no està disponible.

## API, assistents i telèfons

| Paràmetre | Per defecte | Què fa | Espai d’administració |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Quants elements té una pàgina d’una llista de l’API quan qui crida no demana res. | Sí |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | La pàgina més gran que qui crida pot demanar. | Sí |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Els mateixos dos números per a la llista de resums de contactes. | No |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Quants dies es conserva l’activitat d’integració: cada sol·licitud que han fet les claus API, les aplicacions connectades i els assistents d’IA. L’antic `MONICA_MCP_CALL_RETENTION_IN_DAYS` encara es llegeix quan aquest no està establert. | No |
| `LARAVELSABRE_ENABLED` | `true` | Si els telèfons i altres aplicacions es poden sincronitzar per CardDAV i CalDAV. | No |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Cap | La versió més antiga de cada aplicació mòbil que la instància accepta, com `1.2.0`. Buit accepta totes les versions. | No |

Les claus que signen els testimonis dels assistents connectats són dos fitxers, `storage/oauth-private.key` i `storage/oauth-public.key`. `php artisan monica:setup` els crea quan falten. Per donar-los a través de l’entorn, estableix `PASSPORT_PRIVATE_KEY` i `PASSPORT_PUBLIC_KEY`.

## Cerca

| Paràmetre | Per defecte | Què fa |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | El motor de cerca: `database`, `meilisearch`, `typesense`, `algolia`, o `null` per desactivar la cerca. `database` no necessita res més i no tolera els errors d’escriptura. |
| `SCOUT_PREFIX` | Cap | Un prefix per als noms dels índexs, quan diverses instàncies comparteixen un mateix motor. |
| `SCOUT_QUEUE` | `true` | Si els registres s’indexen en segon pla. |
| `SCOUT_QUEUE_CONNECTION` | El valor de `QUEUE_CONNECTION` | La connexió de cua que fa servir la indexació. |
| `FULL_TEXT_INDEX` | `true` | Si el motor `database` fa servir els índexs de text complet de MySQL, MariaDB i PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, cap | El servidor Meilisearch i la seva clau. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, un marcador de posició | El servidor Typesense i la seva clau. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Cap | Els identificadors de la teva aplicació d’Algolia. |

Després de triar un motor, executa `php artisan monica:rebuild-search-index`. Meilisearch, Typesense i Algolia necessiten cadascun un paquet de client, i la imatge de contenidor publicada no inclou cap d’aquests. Cap d’aquests paràmetres es pot canviar des de l’espai d’administració.

## Registres i informes d’errors

| Paràmetre | Per defecte | Què fa |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | On van els registres: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` o `null`. La imatge de contenidor publicada estableix `stderr`. |
| `LOG_STACK` | `single` | Els canals en què escriu el canal `stack`, separats per comes. |
| `LOG_LEVEL` | `debug` | El missatge menys greu que es conserva. `warning` o `error` mantenen els fitxers petits. |
| `LOG_DAILY_DAYS` | `14` | Quants dies conserva el canal `daily`. |
| `SENTRY_LARAVEL_DSN` | Cap | L’adreça del teu projecte de Sentry. Els errors s’hi envien un cop establerta. `SENTRY_DSN` es llegeix quan aquesta és buida. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Cap | L’entorn i la versió que porta un informe d’error. |
| `SENTRY_SAMPLE_RATE` | `1.0` | La part dels errors que s’envia. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Cap | La part de les sol·licituds que es tracen i es perfilen. No es traça res mentre són buits. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, cap | Si Laravel Nightwatch vigila la instància, i el testimoni del teu compte de Nightwatch. Mentre està activat, executa `php artisan nightwatch:agent` al costat de l’aplicació. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | La part de les sol·licituds que Nightwatch traça. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Si el que portava un formulari es conserva en un traçat. Deixa-ho desactivat: un formulari enviat a Monica és la llibreta d’adreces d’algú. |

Cap d’aquests es pot canviar des de l’espai d’administració.

## Paràmetres només per a monicahq.com

Aquests paràmetres donen forma al que ven monicahq.com. Una instància pròpia ignora els límits i no ofereix res a la venda, així que deixa’ls sense establir.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Els quatre límits i `CASHIER_CURRENCY` apareixen a la pantalla **Configuració de la instància** de l’espai d’administració.

## Paràmetres només per al desenvolupament

Existeixen per a qui treballa en el mateix Monica. Deixa’ls sense establir en una instància que fa servir gent.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope és una eina de depuració, desactivada per defecte: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Paràmetres que pots deixar com són

Monica també els llegeix. Cadascun afina un servei esmentat més amunt, o connecta una part del framework, i el valor per defecte va bé per a una instància. Es llisten perquè cada nom que Monica llegeix sigui en aquesta pàgina. Els fitxers de `config/` del repositori diuen què fa cadascun.

- **Autenticació.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessions.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Memòria cau.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Altres serveis de correu**, que necessiten un paquet que Monica no instal·la. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Altres cues.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, que Monica no admet. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, per a la imatge `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Aplicacions MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, el token que dona OpenAI per verificar el domini del servidor MCP. Deixa-ho buit tret que publiquis una aplicació.
- **Registres.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Cerca.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Missatges de text.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
