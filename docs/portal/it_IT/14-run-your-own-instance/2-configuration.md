---
id: hosting.configuration
title: Riferimento della configurazione
description: Consulta ogni impostazione che un’istanza legge dal suo ambiente, con il valore predefinito, a cosa serve e se lo spazio di amministrazione può modificarla.
slug: riferimento-della-configurazione
section: gestisci-la-tua-istanza
last_updated: 2026-12-20
---

# Riferimento della configurazione

Ogni impostazione che Monica legge dal suo ambiente: a cosa serve, il valore predefinito e se un amministratore può modificarla dallo spazio di amministrazione. Prima vengono le impostazioni senza le quali l’istanza non può avviarsi.

*Per chi gestisce un’istanza self hosted.*

## Come un’impostazione arriva a Monica

Monica legge le sue impostazioni da variabili d’ambiente. Su un server le scrivi in un file chiamato `.env` nella radice dell’installazione, partendo da una copia di `.env.example`. In un container le passi al container.

Monica compila la sua configurazione quando viene preparata per la produzione. Dopo aver cambiato un valore su un server, esegui di nuovo `php artisan monica:setup --build`, poi riavvia i queue worker, che leggono le loro impostazioni una sola volta all’avvio.

### Lo spazio di amministrazione ha la precedenza

Alcune impostazioni si possono cambiare anche dallo spazio di amministrazione, nella schermata **Impostazioni dell’istanza**. La colonna **Spazio di amministrazione** di ogni tabella dice quali. Per queste:

- Un valore salvato dallo spazio di amministrazione prevale sul valore dell’ambiente.
- Se ripristini l’impostazione nello spazio di amministrazione, il valore salvato viene rimosso e torna ad applicarsi quello dell’ambiente.
- Una modifica raggiunge subito l’applicazione web e, entro un minuto, un queue worker.

@doc(admin.configuration) spiega la schermata.

## Impostazioni necessarie a ogni istanza

| Impostazione | Predefinito | A cosa serve |
| --- | --- | --- |
| `APP_KEY` | Nessuno. **Obbligatorio** | La chiave di cifratura dell’istanza. Vedi sotto. |
| `APP_URL` | `http://localhost`. **Obbligatorio** | L’indirizzo pubblico dell’istanza, ad esempio `https://monica.example.com`. Monica costruisce i suoi link a partire da qui e le passkey sono legate al suo host. |
| `APP_ENV` | `production` | `production` per un’istanza usata da persone. Fuori da `local` e `testing`, Monica scrive ogni link con `https`, quindi l’istanza deve essere servita su HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Obbligatorio** | Impostala su `true`. Gli account non hanno allora alcun limite di casseforti, contatti o archiviazione, non viene messo in vendita nulla e gli assistenti IA non hanno limiti di frequenza. È mostrata nello spazio di amministrazione e non può essere modificata da lì. |
| `DB_CONNECTION` | `sqlite` | Quale database contiene i dati: `sqlite`, `mysql`, `mariadb` o `pgsql`. Vedi Database più sotto. |
| `APP_TRUSTED_PROXIES` | Nessuno | **Obbligatorio dietro un reverse proxy.** Gli indirizzi o gli intervalli dei proxy davanti all’istanza, separati da virgole, oppure `*` per credere a qualunque proxy si connetta. Senza questa impostazione, Monica scambia il proxy per il visitatore e ignora ciò che il proxy dice sulla richiesta. |

### La chiave di cifratura

`APP_KEY` cifra ciò che Monica conserva cifrato nel suo database, a cominciare da ogni impostazione salvata dallo spazio di amministrazione, e firma i link che invia per email.

Generane una con uno di questi due comandi e conserva il prefisso `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Dai la stessa chiave a ogni processo dell’istanza: l’applicazione web, il queue worker e lo scheduler.

:::warning
Conserva una copia di `APP_KEY` fuori dal server. Se la perdi, o la sostituisci senza tenere la vecchia come descritto qui sotto, le impostazioni salvate dallo spazio di amministrazione e tutto il resto che Monica ha cifrato non potranno più essere lette, e nessun backup del database le riporta indietro.
:::

Per cambiare la chiave, metti la nuova in `APP_KEY` e la vecchia in `APP_PREVIOUS_KEYS`. Monica cifra con la nuova chiave e può ancora leggere ciò che la vecchia aveva cifrato. `APP_PREVIOUS_KEYS` accetta più chiavi separate da virgole.

Le passkey si basano su `PASSKEYS_USER_HANDLE_SECRET`, che prende il valore di `APP_KEY` se non lo imposti tu. Prima di cambiare `APP_KEY`, imposta `PASSKEYS_USER_HANDLE_SECRET` sulla vecchia chiave, così le passkey già registrate dalle persone mantengono il segreto con cui sono state create.

## L’applicazione

| Impostazione | Predefinito | A cosa serve | Spazio di amministrazione |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Il nome mostrato nei titoli delle pagine e nelle email. | No |
| `APP_DEBUG` | `false` | Mostra a schermo il dettaglio di un errore. Tienila su `false` su un’istanza usata da persone, perché quel dettaglio include parti della tua configurazione. | No |
| `APP_LOCALE` | `en` | La lingua usata quando nulla indica quale lingua preferisce chi legge. | No |
| `APP_FALLBACK_LOCALE` | `en` | La lingua usata per una frase che non ha traduzione. | No |
| `APP_TRUSTED_HOSTS` | Nessuno | Espressioni regolari, separate da virgole, che indicano gli host su cui l’istanza risponde oltre all’host di `APP_URL` e ai suoi sottodomini. Una volta impostata, una richiesta per qualsiasi altro host viene rifiutata. | No |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Impostala su `true` quando l’istanza è servita tramite Cloudflare. I suoi intervalli di indirizzi vengono allora considerati attendibili insieme a `APP_TRUSTED_PROXIES`. Esegui `php artisan cloudflare:reload` dopo aver cambiato l’una o l’altra. | No |
| `APP_PREVIOUS_KEYS` | Nessuno | I valori precedenti di `APP_KEY`, separati da virgole. | No |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Dove viene conservato lo stato di `php artisan down`. | No |
| `MONICA_INSTANCE` | L’host di `APP_URL` | Il nome che l’istanza comunica a `/api/status`. | No |
| `MONICA_VERSION` | La versione installata | La versione che l’istanza comunica a `/api/status`. Non impostarla. | No |
| `MONICA_COMMIT` | Il commit installato | Il commit che `monica:setup` confronta per decidere se i dati di riferimento vanno caricati di nuovo. Non impostarlo. | No |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Dove si trovano le condizioni d’uso della tua istanza. | No |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Dove si trova l’informativa sulla privacy della tua istanza. | No |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Il sito pubblico a cui rimanda l’intestazione di questa guida. | No |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Se i motori di ricerca possono elencare le pagine che chiunque può leggere: questa guida, la documentazione per sviluppatori e il mercato. Ogni altra pagina resta esclusa qualunque cosa dica questa impostazione. | No |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Nessuno | Per quanti giorni vengono conservate le visite di un link di condivisione. Se è vuoto, ogni visita viene conservata. | No |
| `MONICA_SUPPORT_ENABLED` | `false` | Se le persone possono scrivere agli amministratori dall’interno di Monica. | No |
| `MONICA_CHANGELOG_ENABLED` | `false` | Se l’istanza mostra Novità, con i suoi voti e commenti. | Sì |

## Database

| Impostazione | Predefinito | A cosa serve |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` o `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` per SQLite, altrimenti `laravel` | Il percorso del file SQLite, o il nome del database. |
| `DB_HOST` | `127.0.0.1` | L’host del server del database. |
| `DB_PORT` | `3306`, oppure `5432` per PostgreSQL | La porta del server del database. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, vuota | L’account con cui Monica si connette. |
| `DB_URL` | Nessuno | L’intera connessione come un solo indirizzo, al posto delle impostazioni qui sopra. |
| `DB_SOCKET` | Nessuno | Un socket Unix, per MySQL e MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` e `utf8mb4_unicode_ci` per MySQL e MariaDB, `utf8` per PostgreSQL | Il set di caratteri e il collation della connessione. |
| `MYSQL_ATTR_SSL_CA` | Nessuno | Il file dell’autorità di certificazione, per raggiungere MySQL o MariaDB tramite TLS. |
| `DB_SSLMODE` | `prefer` | Come PostgreSQL usa TLS. |
| `DB_FOREIGN_KEYS` | `true` | Se SQLite applica le chiavi esterne. Lasciala attiva. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Per quanto tempo la query di una lista intelligente può girare su MySQL, MariaDB o PostgreSQL prima di essere abbandonata. SQLite non ha un limite di questo tipo. |

Nessuna di queste può essere modificata dallo spazio di amministrazione.

## Sessioni e cache

| Impostazione | Predefinito | A cosa serve |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Dove vengono conservate le sessioni: `database`, `file`, `redis` o `memcached`. |
| `SESSION_LIFETIME` | `120` | Per quanti minuti dura una sessione senza attività. |
| `SESSION_ENCRYPT` | `false` | Se il contenuto di una sessione è cifrato dove viene conservato. |
| `SESSION_DOMAIN` | Nessuno | Serve solo per condividere il cookie di sessione con i sottodomini. |
| `SESSION_SECURE_COOKIE` | Nessuno | Impostala su `true` per inviare il cookie di sessione solo su HTTPS. |
| `SESSION_COOKIE` | Il nome dell’applicazione seguito da `-session` | Il nome del cookie di sessione. |
| `CACHE_STORE` | `database` | Dove viene conservata la cache: `database`, `file`, `redis`, `memcached` o `dynamodb`. |
| `CACHE_PREFIX` | Costruito a partire da `APP_NAME` | Serve solo quando più applicazioni condividono una stessa cache. |
| `PENNANT_STORE` | `database` | Dove viene conservato lo stato dei flag. Lascialo com’è. |
| `REDIS_CLIENT` | `phpredis` | L’estensione PHP con cui Monica raggiunge Redis. Lasciala com’è. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Il server Redis, quando la cache, le sessioni o la coda usano Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Nessuno | L’account con cui Monica si connette a Redis. |
| `REDIS_URL` | Nessuno | L’intera connessione a Redis come un solo indirizzo. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Nessuno | Il modo in cui la cache Redis memorizza i propri valori: `php`, `igbinary`, `msgpack` o `json`, poi `lzf`, `zstd` o `lz4`. L’estensione PHP Redis deve essere compilata con quello che scegli. Esegui `php artisan cache:clear` dopo aver modificato l’uno o l’altro. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Il server Memcached, quando la cache o le sessioni lo usano. |

Nessuna di queste può essere modificata dallo spazio di amministrazione.

## Lavoro in background

| Impostazione | Predefinito | A cosa serve |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Dove attende il lavoro in background: `database`, `redis`, `sqs` o `sync`. Con `sync` nulla attende: il lavoro viene svolto durante la richiesta che l’ha chiesto e non serve alcun queue worker. `.env.example` e l’immagine di container pubblicata impostano entrambi `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Il nome della coda dietro ciascuna delle tre priorità con cui Monica invia il suo lavoro. Cambia un nome mentre la sua coda è vuota, poi riavvia i worker. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Dove viene registrato il lavoro fallito. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Il database principale, `jobs`, `default`, `90` | La coda `database`: la sua connessione, la sua tabella, la sua coda predefinita e quanti secondi passano prima che il lavoro non terminato venga ritentato. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Lo stesso per la coda `redis`. |

Nessuna di queste può essere modificata dallo spazio di amministrazione.

## Email

| Impostazione | Predefinito | A cosa serve | Spazio di amministrazione |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Ciò che trasporta l’email: `smtp`, `resend`, `sendmail` o `ses`. `log` non invia nulla e scrive ogni email nel registro. | Sì |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Il server SMTP. | Sì |
| `MAIL_SCHEME` | Nessuno | Lo schema della connessione SMTP, ad esempio `smtps`. | Sì |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Nessuno | L’account del server SMTP, fornito dal tuo provider di posta. | Sì |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, il valore di `APP_NAME` | L’indirizzo e il nome da cui viene inviata l’email. | Sì |
| `RESEND_API_KEY` | Nessuno | La chiave del tuo account Resend, dalla sua dashboard, quando `MAIL_MAILER` è `resend`. | Sì |
| `RESEND_WEBHOOK_SECRET` | Nessuno | Il segreto di firma del webhook di Resend, dalla sua dashboard. Senza di esso, i rapporti di consegna che Resend invia vengono ignorati. | Sì |
| `MAIL_URL` | Nessuno | L’intera connessione SMTP come un solo indirizzo. | No |
| `MAIL_EHLO_DOMAIN` | L’host di `APP_URL` | Il nome con cui Monica si presenta al server SMTP. | No |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Il comando del mailer `sendmail`. | No |
| `MAIL_LOG_CHANNEL` | Nessuno | Il canale di registro su cui scrive il mailer `log`. | No |

Il mailer `ses` usa le impostazioni `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` e `AWS_DEFAULT_REGION` elencate sotto File.

## File

| Impostazione | Predefinito | A cosa serve | Spazio di amministrazione |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Dove vengono conservati i file caricati: `local` per la cartella `storage/app/private` dell’installazione, `s3` per un bucket. | No |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Nessuno | Le credenziali del bucket, fornite dal tuo provider di archiviazione. | No |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Nessuno | Il bucket e la sua regione. | No |
| `AWS_ENDPOINT` | Nessuno | L’indirizzo di un servizio di archiviazione compatibile con S3 che non sia quello di Amazon. | No |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Impostala su `true` per servizi come MinIO. | No |
| `AWS_URL` | Nessuno | L’indirizzo pubblico del bucket, quando differisce dall’endpoint. | No |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Il caricamento singolo più grande. Tienila sotto `upload_max_filesize` e `post_max_size` nella configurazione di PHP. | Sì |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Nessuno | Il lato più lungo, in pixel, che può mantenere una foto JPEG, PNG o WebP aggiunta a un campo immagine. Una più grande viene ridotta e salvata come WebP, senza i suoi dati EXIF, e l’originale non viene conservato. Se è vuoto, ogni foto resta come caricata. | No |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Per quanti giorni viene conservato un file a cui nulla rimanda prima di essere rimosso. Tienila a 30 o più, il numero di giorni che un elemento eliminato resta nel cestino. | Sì |

## Accesso

| Impostazione | Predefinito | A cosa serve | Spazio di amministrazione |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Se qualcuno può creare un account. Chi ne ha già uno non ne risente. | Sì |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Se un visitatore può lasciare un indirizzo email per attendere un account mentre la registrazione è chiusa. Un amministratore lo ammette dalla **Lista d’attesa** dello spazio di amministrazione. | Sì |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Se qualcuno può accedere con un link ricevuto per email. | Sì |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Per quanto tempo funziona un link di accesso. | Sì |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Per quanto tempo resta connesso chi spunta «Ricordami». | Sì |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Per quanti secondi dura una conferma d’identità prima che una modifica sensibile la chieda di nuovo. | No |
| `TURNSTILE_ENABLED` | `false` | Se Cloudflare Turnstile tiene lontani i robot dai moduli pubblici. | No |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Nessuno | Le chiavi del tuo widget Turnstile, dalla dashboard di Cloudflare. | No |
| `PASSKEYS_USER_HANDLE_SECRET` | Il valore di `APP_KEY` | Un segreto su cui si basano le passkey. Vedi la chiave di cifratura qui sopra prima di cambiare `APP_KEY`. | No |

### Accesso tramite un fornitore esterno

Un provider viene proposto quando tutte le sue impostazioni sono compilate. Crea l’identificativo del client e il segreto nella console del provider e registra lì `/sso/{name}/callback` come indirizzo di ritorno, sotto l’indirizzo della tua istanza. Tutte queste impostazioni si possono modificare dallo spazio di amministrazione.

| Provider | `{name}` | Impostazioni |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` e `ENTRA_TENANT` (predefinito `common`, che accetta qualsiasi account Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` e `OKTA_AUTH_SERVER` per un server di autorizzazione personalizzato |
| Qualsiasi altro provider OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (il nome sul pulsante), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, oppure `APPLE_CLIENT_SECRET` al posto della chiave |

Apple richiede il pacchetto `socialiteproviders/apple`, che l’immagine di container pubblicata non include. Senza di esso, Apple non viene proposto.

Ogni provider legge anche un indirizzo di ritorno che raramente serve impostare e che lo spazio di amministrazione non può modificare: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Promemoria e notifiche

| Impostazione | Predefinito | A cosa serve | Spazio di amministrazione |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Quanto in anticipo vengono preparate le date dei promemoria. | Sì |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Quante volte viene ritentata una notifica rifiutata. | Sì |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Quanti fallimenti disattivano un canale. | Sì |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Per quanto tempo viene conservata una notifica. | Sì |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Per quanto tempo funziona il codice che dimostra un numero di telefono. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Quanti tentativi consente un codice. | No |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Quante volte viene inviato un codice. | No |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Quanto si deve attendere prima di chiedere di nuovo il codice. | No |
| `TELEGRAM_BOT_TOKEN` | Nessuno | Il token del bot Telegram della tua istanza, fornito da BotFather. | Sì |
| `TELEGRAM_BOT_URL` | Nessuno | L’indirizzo pubblico del bot, ad esempio `https://t.me/YourBot`. | Sì |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Nessuno | Il segreto che dimostra che una chiamata proviene davvero da Telegram. Generalo con `openssl rand -hex 32`. | Sì |
| `VONAGE_KEY`, `VONAGE_SECRET` | Nessuno | Le credenziali del tuo account Vonage, per i messaggi di testo. Chi gestisce l’istanza paga ciò che viene inviato. | Sì |
| `VONAGE_SMS_FROM` | Nessuno | Il mittente che vede un destinatario. Alcuni paesi rifiutano tutto ciò che non è un numero reale. | Sì |

Telegram richiede il pacchetto `laravel-notification-channels/telegram` e i messaggi di testo richiedono `laravel/vonage-notification-channel`. L’immagine di container pubblicata non include né l’uno né l’altro. Senza il suo pacchetto, un canale compare nell’elenco e indica di non essere disponibile.

## API, assistenti e telefoni

| Impostazione | Predefinito | A cosa serve | Spazio di amministrazione |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Quanti elementi contiene una pagina di un elenco dell’API quando chi chiama non chiede nulla. | Sì |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | La pagina più grande che si può chiedere. | Sì |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Gli stessi due numeri per l’elenco dei riepiloghi dei contatti. | No |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Per quanti giorni viene conservata l’attività delle integrazioni: ogni richiesta fatta da chiavi API, app collegate e assistenti IA. Il vecchio `MONICA_MCP_CALL_RETENTION_IN_DAYS` viene ancora letto quando questa non è impostata. | No |
| `LARAVELSABRE_ENABLED` | `true` | Se telefoni e altre app possono sincronizzarsi tramite CardDAV e CalDAV. | No |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Nessuno | La versione più vecchia di ciascuna app mobile che l’istanza accetta, ad esempio `1.2.0`. Se vuota, accetta ogni versione. | No |

Le chiavi che firmano i token degli assistenti collegati sono due file, `storage/oauth-private.key` e `storage/oauth-public.key`. `php artisan monica:setup` li crea quando mancano. Per fornirli invece tramite l’ambiente, imposta `PASSPORT_PRIVATE_KEY` e `PASSPORT_PUBLIC_KEY`.

## Ricerca

| Impostazione | Predefinito | A cosa serve |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Il motore di ricerca: `database`, `meilisearch`, `typesense`, `algolia`, oppure `null` per disattivare la ricerca. `database` non richiede altro e non tollera gli errori di battitura. |
| `SCOUT_PREFIX` | Nessuno | Un prefisso per i nomi degli indici, quando più istanze condividono uno stesso motore. |
| `SCOUT_QUEUE` | `true` | Se i record vengono indicizzati in background. |
| `SCOUT_QUEUE_CONNECTION` | Il valore di `QUEUE_CONNECTION` | La connessione di coda che l’indicizzazione usa. |
| `FULL_TEXT_INDEX` | `true` | Se il motore `database` usa gli indici full text di MySQL, MariaDB e PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, nessuna | Il server Meilisearch e la sua chiave. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, un segnaposto | Il server Typesense e la sua chiave. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Nessuno | Gli identificativi della tua applicazione Algolia. |

Dopo aver scelto un motore, esegui `php artisan monica:rebuild-search-index`. Meilisearch, Typesense e Algolia richiedono ciascuno un pacchetto client e l’immagine di container pubblicata non ne include nessuno. Nessuna di queste impostazioni può essere modificata dallo spazio di amministrazione.

## Registri e segnalazioni di errore

| Impostazione | Predefinito | A cosa serve |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Dove vanno i registri: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` o `null`. L’immagine di container pubblicata imposta `stderr`. |
| `LOG_STACK` | `single` | I canali su cui scrive il canale `stack`, separati da virgole. |
| `LOG_LEVEL` | `debug` | Il messaggio meno grave che viene conservato. `warning` o `error` mantengono i file piccoli. |
| `LOG_DAILY_DAYS` | `14` | Quanti giorni conserva il canale `daily`. |
| `SENTRY_LARAVEL_DSN` | Nessuno | L’indirizzo del tuo progetto Sentry. Una volta impostato, gli errori vengono inviati lì. `SENTRY_DSN` viene letto quando questa è vuota. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Nessuno | L’ambiente e la release che una segnalazione di errore riporta. |
| `SENTRY_SAMPLE_RATE` | `1.0` | La quota di errori che viene inviata. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Nessuno | La quota di richieste che viene tracciata e profilata. Nulla viene tracciato finché sono vuote. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, nessuno | Se Laravel Nightwatch monitora l’istanza, e il token del tuo account Nightwatch. Finché è attivo, esegui `php artisan nightwatch:agent` accanto all’applicazione. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | La quota di richieste che Nightwatch traccia. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Se ciò che un modulo conteneva viene conservato in una traccia. Lasciala disattivata: un modulo inviato a Monica è la rubrica di qualcuno. |

Nessuna di queste può essere modificata dallo spazio di amministrazione.

## Impostazioni solo per monicahq.com

Queste impostazioni definiscono ciò che vende monicahq.com. Un’istanza self hosted ignora i limiti e non mette in vendita nulla, quindi non impostarle.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

I quattro limiti e `CASHIER_CURRENCY` compaiono nella schermata **Impostazioni dell’istanza** dello spazio di amministrazione.

## Impostazioni solo per lo sviluppo

Esistono per chi lavora su Monica stessa. Non impostarle su un’istanza usata da persone.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope è uno strumento di debug, disattivato per impostazione predefinita: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Impostazioni che puoi lasciare stare

Monica legge anche queste. Ognuna regola un servizio citato sopra, o collega una parte del framework, e il suo valore predefinito va bene per un’istanza. Sono elencate perché ogni nome che Monica legge compaia in questa pagina. I file sotto `config/` nel repository dicono a cosa serve ciascuna.

- **Autenticazione.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessioni.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Altri servizi di posta**, che richiedono un pacchetto che Monica non installa. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Altre code.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, che Monica non supporta. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, per l’immagine `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **App MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, il token che OpenAI fornisce per verificare il dominio del server MCP. Lascialo vuoto a meno che tu non pubblichi un’app.
- **Registri.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Ricerca.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Messaggi di testo.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
