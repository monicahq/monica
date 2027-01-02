---
id: hosting.configuration
title: Konfigurationsreferenz
description: Schlagen Sie jede Einstellung nach, die eine Instanz aus ihrer Umgebung liest, mit Standardwert, Wirkung und der Angabe, ob der Verwaltungsbereich sie ändern kann.
slug: konfigurationsreferenz
section: eigene-instanz-betreiben
last_updated: 2026-12-20
---

# Konfigurationsreferenz

Jede Einstellung, die Monica aus seiner Umgebung liest: was sie bewirkt, ihr Standardwert und ob ein Administrator sie im Verwaltungsbereich ändern kann. Die Einstellungen, ohne die eine Instanz nicht starten kann, stehen zuerst.

*Für Betreiber einer selbst gehosteten Instanz.*

## Wie eine Einstellung zu Monica gelangt

Monica liest seine Einstellungen aus Umgebungsvariablen. Auf einem Server schreiben Sie sie in eine Datei namens `.env` im Stammverzeichnis der Installation, ausgehend von einer Kopie von `.env.example`. In einem Container geben Sie sie dem Container mit.

Monica kompiliert seine Konfiguration, wenn es für den Produktivbetrieb eingerichtet wird. Führen Sie nach einer Änderung auf einem Server erneut `php artisan monica:setup --build` aus und starten Sie dann die Queue-Worker neu, denn sie lesen ihre Einstellungen nur einmal beim Start.

### Der Verwaltungsbereich hat Vorrang

Einige Einstellungen lassen sich auch im Verwaltungsbereich ändern, auf dem Bildschirm **Instanzeinstellungen**. Die Spalte **Verwaltungsbereich** jeder Tabelle sagt, welche. Für diese gilt:

- Ein im Verwaltungsbereich gespeicherter Wert hat Vorrang vor dem Wert in der Umgebung.
- Wenn Sie die Einstellung im Verwaltungsbereich zurücksetzen, wird der gespeicherte Wert entfernt, und der Wert in der Umgebung gilt wieder.
- Eine Änderung erreicht die Webanwendung sofort und einen Queue-Worker innerhalb einer Minute.

@doc(admin.configuration) erklärt den Bildschirm.

## Einstellungen, die jede Instanz braucht

| Einstellung | Standard | Wirkung |
| --- | --- | --- |
| `APP_KEY` | Keine. **Erforderlich** | Der Verschlüsselungsschlüssel der Instanz. Siehe unten. |
| `APP_URL` | `http://localhost`. **Erforderlich** | Die öffentliche Adresse der Instanz, etwa `https://monica.example.com`. Monica bildet seine Links daraus, und Passkeys sind an ihren Host gebunden. |
| `APP_ENV` | `production` | `production` für eine Instanz, die Menschen nutzen. Außerhalb von `local` und `testing` schreibt Monica jeden Link mit `https`, die Instanz muss also über HTTPS ausgeliefert werden. |
| `MONICA_SELF_HOSTED` | `false`. **Erforderlich** | Setzen Sie sie auf `true`. Konten haben dann keine Grenze für Tresore, Kontakte oder Speicher, nichts wird zum Kauf angeboten, und KI-Assistenten unterliegen keiner Ratenbegrenzung. Sie wird im Verwaltungsbereich angezeigt und lässt sich dort nicht ändern. |
| `DB_CONNECTION` | `sqlite` | Welche Datenbank die Daten enthält: `sqlite`, `mysql`, `mariadb` oder `pgsql`. Siehe unten unter Datenbank. |
| `APP_TRUSTED_PROXIES` | Keine | **Hinter einem Reverse-Proxy erforderlich.** Die Adressen oder Bereiche der Proxys vor der Instanz, durch Kommas getrennt, oder `*`, um jedem zu glauben, der sich verbindet. Ohne sie hält Monica den Proxy für den Besucher und ignoriert, was der Proxy über die Anfrage sagt. |

### Der Verschlüsselungsschlüssel

`APP_KEY` verschlüsselt, was Monica verschlüsselt in seiner Datenbank ablegt, angefangen bei jeder im Verwaltungsbereich gespeicherten Einstellung, und signiert die Links, die es per E-Mail versendet.

Erzeugen Sie einen mit einem der beiden Befehle und behalten Sie das Präfix `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Geben Sie jedem Prozess der Instanz denselben Schlüssel: der Webanwendung, dem Queue-Worker und dem Scheduler.

:::warning
Bewahren Sie eine Kopie von `APP_KEY` außerhalb des Servers auf. Wenn Sie ihn verlieren oder ersetzen, ohne den alten wie unten beschrieben aufzuheben, lassen sich die im Verwaltungsbereich gespeicherten Einstellungen und alles andere, was Monica verschlüsselt hat, nicht mehr lesen, und kein Backup der Datenbank bringt sie zurück.
:::

Um den Schlüssel zu ändern, tragen Sie den neuen in `APP_KEY` und den alten in `APP_PREVIOUS_KEYS` ein. Monica verschlüsselt dann mit dem neuen Schlüssel und kann weiterhin lesen, was der alte verschlüsselt hat. `APP_PREVIOUS_KEYS` nimmt mehrere Schlüssel, durch Kommas getrennt.

Passkeys stützen sich auf `PASSKEYS_USER_HANDLE_SECRET`, das den Wert von `APP_KEY` annimmt, solange Sie es nicht setzen. Setzen Sie `PASSKEYS_USER_HANDLE_SECRET` auf den alten Schlüssel, bevor Sie `APP_KEY` ändern, damit die bereits registrierten Passkeys das Geheimnis behalten, mit dem sie erstellt wurden.

## Die Anwendung

| Einstellung | Standard | Wirkung | Verwaltungsbereich |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Der Name, der in Seitentiteln und E-Mails erscheint. | Nein |
| `APP_DEBUG` | `false` | Zeigt die Einzelheiten eines Fehlers auf dem Bildschirm. Lassen Sie sie auf `false`, wenn Menschen die Instanz nutzen, denn diese Einzelheiten enthalten Teile Ihrer Konfiguration. | Nein |
| `APP_LOCALE` | `en` | Die Sprache, die gilt, wenn nichts sagt, welche die lesende Person will. | Nein |
| `APP_FALLBACK_LOCALE` | `en` | Die Sprache für einen Satz, der keine Übersetzung hat. | Nein |
| `APP_TRUSTED_HOSTS` | Keine | Reguläre Ausdrücke, durch Kommas getrennt, die die Hosts nennen, auf denen die Instanz neben dem Host von `APP_URL` und dessen Subdomains antwortet. Sobald sie gesetzt ist, wird eine Anfrage an jeden anderen Host abgelehnt. | Nein |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Setzen Sie sie auf `true`, wenn die Instanz über Cloudflare ausgeliefert wird. Dessen Adressbereiche gelten dann neben `APP_TRUSTED_PROXIES` als vertrauenswürdig. Führen Sie nach einer Änderung von beidem `php artisan cloudflare:reload` aus. | Nein |
| `APP_PREVIOUS_KEYS` | Keine | Frühere Werte von `APP_KEY`, durch Kommas getrennt. | Nein |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Wo der Zustand von `php artisan down` abgelegt wird. | Nein |
| `MONICA_INSTANCE` | Der Host von `APP_URL` | Der Name, den die Instanz unter `/api/status` meldet. | Nein |
| `MONICA_VERSION` | Die installierte Version | Die Version, die die Instanz unter `/api/status` meldet. Lassen Sie sie leer. | Nein |
| `MONICA_COMMIT` | Der installierte Commit | Der Commit, den `monica:setup` vergleicht, um zu entscheiden, ob die Referenzdaten erneut eingespielt werden müssen. Lassen Sie ihn leer. | Nein |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Wo die Nutzungsbedingungen Ihrer Instanz stehen. | Nein |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Wo die Datenschutzerklärung Ihrer Instanz steht. | Nein |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Die öffentliche Website, auf die die Kopfzeile dieses Leitfadens verweist. | Nein |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Ob Suchmaschinen die Seiten auflisten dürfen, die jeder lesen kann: diesen Leitfaden, die Entwicklerdokumentation und den Marktplatz. Jede andere Seite bleibt unabhängig davon ausgeschlossen. | Nein |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Keine | Wie viele Tage die Aufrufe eines Freigabelinks aufbewahrt werden. Leer bewahrt jeden Aufruf auf. | Nein |
| `MONICA_SUPPORT_ENABLED` | `false` | Ob Menschen aus Monica heraus an die Administratoren schreiben dürfen. | Nein |
| `MONICA_CHANGELOG_ENABLED` | `false` | Ob die Instanz Neuigkeiten mit Stimmen und Kommentaren anzeigt. | Ja |

## Datenbank

| Einstellung | Standard | Wirkung |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` oder `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` für SQLite, sonst `laravel` | Der Pfad der SQLite-Datei oder der Name der Datenbank. |
| `DB_HOST` | `127.0.0.1` | Der Host des Datenbankservers. |
| `DB_PORT` | `3306`, oder `5432` für PostgreSQL | Der Port des Datenbankservers. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, leer | Das Konto, mit dem Monica sich verbindet. |
| `DB_URL` | Keine | Die gesamte Verbindung als eine Adresse, anstelle der obigen Einstellungen. |
| `DB_SOCKET` | Keine | Ein Unix-Socket, für MySQL und MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` und `utf8mb4_unicode_ci` für MySQL und MariaDB, `utf8` für PostgreSQL | Der Zeichensatz und die Sortierung der Verbindung. |
| `MYSQL_ATTR_SSL_CA` | Keine | Die Datei der Zertifizierungsstelle, um MySQL oder MariaDB über TLS zu erreichen. |
| `DB_SSLMODE` | `prefer` | Wie PostgreSQL TLS verwendet. |
| `DB_FOREIGN_KEYS` | `true` | Ob SQLite Fremdschlüssel erzwingt. Lassen Sie sie eingeschaltet. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Wie lange die Abfrage hinter einer intelligenten Liste bei MySQL, MariaDB oder PostgreSQL laufen darf, bevor sie abgebrochen wird. SQLite kennt keine solche Grenze. |

Keine davon lässt sich im Verwaltungsbereich ändern.

## Sitzungen und Cache

| Einstellung | Standard | Wirkung |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Wo Sitzungen abgelegt werden: `database`, `file`, `redis` oder `memcached`. |
| `SESSION_LIFETIME` | `120` | Wie viele Minuten eine Sitzung ohne Aktivität dauert. |
| `SESSION_ENCRYPT` | `false` | Ob der Inhalt einer Sitzung dort, wo er abgelegt wird, verschlüsselt ist. |
| `SESSION_DOMAIN` | Keine | Nur nötig, um das Sitzungscookie mit Subdomains zu teilen. |
| `SESSION_SECURE_COOKIE` | Keine | Setzen Sie sie auf `true`, um das Sitzungscookie nur über HTTPS zu senden. |
| `SESSION_COOKIE` | Der Name der Anwendung, gefolgt von `-session` | Der Name des Sitzungscookies. |
| `CACHE_STORE` | `database` | Wo der Cache abgelegt wird: `database`, `file`, `redis`, `memcached` oder `dynamodb`. |
| `CACHE_PREFIX` | Aus `APP_NAME` gebildet | Nur nötig, wenn mehrere Anwendungen einen Cache teilen. |
| `PENNANT_STORE` | `database` | Wo der Zustand der Funktionsschalter abgelegt wird. Lassen Sie ihn, wie er ist. |
| `REDIS_CLIENT` | `phpredis` | Die PHP-Erweiterung, über die Monica Redis erreicht. Lassen Sie sie, wie sie ist. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Der Redis-Server, wenn der Cache, die Sitzungen oder die Queue Redis verwenden. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Keine | Das Konto, mit dem Monica sich mit Redis verbindet. |
| `REDIS_URL` | Keine | Die gesamte Redis-Verbindung als eine Adresse. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Keine | Wie der Redis-Cache seine Werte speichert: `php`, `igbinary`, `msgpack` oder `json`, danach `lzf`, `zstd` oder `lz4`. Die PHP-Redis-Erweiterung muss mit der gewählten Option gebaut sein. Führen Sie nach einer Änderung von einer der beiden `php artisan cache:clear` aus. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Der Memcached-Server, wenn der Cache oder die Sitzungen ihn verwenden. |

Keine davon lässt sich im Verwaltungsbereich ändern.

## Arbeit im Hintergrund

| Einstellung | Standard | Wirkung |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Wo Hintergrundarbeit wartet: `database`, `redis`, `sqs` oder `sync`. Bei `sync` wartet nichts: Die Arbeit wird während der Anfrage erledigt, die sie ausgelöst hat, und es ist kein Queue-Worker nötig. `.env.example` und das veröffentlichte Container-Image setzen beide `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Der Name der Queue hinter jeder der drei Prioritäten, mit denen Monica seine Arbeit absetzt. Ändern Sie einen Namen, solange seine Queue leer ist, und starten Sie dann die Worker neu. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Wo fehlgeschlagene Arbeit festgehalten wird. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Die Hauptdatenbank, `jobs`, `default`, `90` | Die Queue `database`: ihre Verbindung, ihre Tabelle, ihre Standard-Queue und wie viele Sekunden vergehen, bevor nicht beendete Arbeit erneut versucht wird. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Dasselbe für die Queue `redis`. |

Keine davon lässt sich im Verwaltungsbereich ändern.

## E-Mail

| Einstellung | Standard | Wirkung | Verwaltungsbereich |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Was die E-Mail befördert: `smtp`, `resend`, `sendmail` oder `ses`. `log` sendet nichts und schreibt jede E-Mail ins Protokoll. | Ja |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Der SMTP-Server. | Ja |
| `MAIL_SCHEME` | Keine | Das Schema der SMTP-Verbindung, etwa `smtps`. | Ja |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Keine | Das Konto des SMTP-Servers, von Ihrem E-Mail-Anbieter. | Ja |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, der Wert von `APP_NAME` | Die Adresse und der Name, von denen E-Mails gesendet werden. | Ja |
| `RESEND_API_KEY` | Keine | Der Schlüssel Ihres Resend-Kontos, aus dessen Dashboard, wenn `MAIL_MAILER` `resend` ist. | Ja |
| `RESEND_WEBHOOK_SECRET` | Keine | Das Signaturgeheimnis des Resend-Webhooks, aus dessen Dashboard. Ohne es werden die Zustellberichte, die Resend sendet, ignoriert. | Ja |
| `MAIL_URL` | Keine | Die gesamte SMTP-Verbindung als eine Adresse. | Nein |
| `MAIL_EHLO_DOMAIN` | Der Host von `APP_URL` | Der Name, mit dem Monica sich dem SMTP-Server vorstellt. | Nein |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Der Befehl des Mailers `sendmail`. | Nein |
| `MAIL_LOG_CHANNEL` | Keine | Der Log-Kanal, in den der Mailer `log` schreibt. | Nein |

Der Mailer `ses` verwendet die Einstellungen `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` und `AWS_DEFAULT_REGION`, die unter Dateien aufgeführt sind.

## Dateien

| Einstellung | Standard | Wirkung | Verwaltungsbereich |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Wo hochgeladene Dateien abgelegt werden: `local` für den Ordner `storage/app/private` der Installation, `s3` für einen Bucket. | Nein |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Keine | Die Zugangsdaten des Buckets, von Ihrem Speicheranbieter. | Nein |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Keine | Der Bucket und seine Region. | Nein |
| `AWS_ENDPOINT` | Keine | Die Adresse eines Speicherdienstes, der mit S3 kompatibel und nicht der von Amazon ist. | Nein |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Setzen Sie sie auf `true` für Dienste wie MinIO. | Nein |
| `AWS_URL` | Keine | Die öffentliche Adresse des Buckets, wenn sie vom Endpunkt abweicht. | Nein |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Der größte einzelne Upload. Halten Sie ihn unter `upload_max_filesize` und `post_max_size` in der PHP-Konfiguration. | Ja |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Keine | Die längste Seite in Pixeln, die ein JPEG-, PNG- oder WebP-Foto, das einem Bildfeld hinzugefügt wird, behalten darf. Ein größeres Foto wird verkleinert und als WebP gespeichert, ohne seine EXIF-Daten, und das Original wird nicht aufbewahrt. Leer behält jedes Foto, wie es hochgeladen wurde. | Nein |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Wie viele Tage eine Datei, auf die nichts verweist, aufbewahrt wird, bevor sie entfernt wird. Halten Sie sie bei 30 oder höher, der Anzahl der Tage, die ein gelöschter Eintrag im Papierkorb wartet. | Ja |

## Anmeldung

| Einstellung | Standard | Wirkung | Verwaltungsbereich |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Ob jemand ein Konto erstellen darf. Menschen, die bereits eines haben, sind nicht betroffen. | Ja |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Ob ein Besucher eine E-Mail-Adresse hinterlassen darf, um auf ein Konto zu warten, während die Registrierung geschlossen ist. Ein Administrator lässt ihn über die **Warteliste** des Verwaltungsbereichs zu. | Ja |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Ob sich jemand mit einem per E-Mail zugesandten Link anmelden darf. | Ja |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Wie lange ein Anmeldelink funktioniert. | Ja |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Wie lange jemand angemeldet bleibt, der „Angemeldet bleiben“ ankreuzt. | Ja |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Wie viele Sekunden eine Identitätsbestätigung gilt, bevor eine sensible Änderung sie erneut verlangt. | Nein |
| `TURNSTILE_ENABLED` | `false` | Ob Cloudflare Turnstile Roboter von den öffentlichen Formularen fernhält. | Nein |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Keine | Die Schlüssel Ihres Turnstile-Widgets, aus dem Cloudflare-Dashboard. | Nein |
| `PASSKEYS_USER_HANDLE_SECRET` | Der Wert von `APP_KEY` | Ein Geheimnis, auf das sich Passkeys stützen. Lesen Sie oben den Abschnitt zum Verschlüsselungsschlüssel, bevor Sie `APP_KEY` ändern. | Nein |

### Anmeldung über einen externen Anbieter

Ein Anbieter wird angeboten, sobald alle seine Einstellungen ausgefüllt sind. Erstellen Sie die Client-Kennung und das Geheimnis in der eigenen Konsole des Anbieters und tragen Sie dort `/sso/{name}/callback` als Rückkehradresse ein, unterhalb der Adresse Ihrer Instanz. Alle diese Einstellungen lassen sich im Verwaltungsbereich ändern.

| Anbieter | `{name}` | Einstellungen |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` und `ENTRA_TENANT` (Standard `common`, das jedes Microsoft-Konto akzeptiert) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` und `OKTA_AUTH_SERVER` für einen eigenen Autorisierungsserver |
| Jeder andere OpenID-Connect-Anbieter | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (der Name auf der Schaltfläche), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` oder `APPLE_CLIENT_SECRET` anstelle des Schlüssels |

Apple braucht das Paket `socialiteproviders/apple`, das das veröffentlichte Container-Image nicht enthält. Ohne es wird Apple nicht angeboten.

Jeder Anbieter liest außerdem eine Rückkehradresse, die Sie selten setzen müssen und die der Verwaltungsbereich nicht ändern kann: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Erinnerungen und Benachrichtigungen

| Einstellung | Standard | Wirkung | Verwaltungsbereich |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Wie weit im Voraus die Termine von Erinnerungen vorbereitet werden. | Ja |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Wie oft eine abgelehnte Benachrichtigung erneut versucht wird. | Ja |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Wie viele Fehlschläge einen Kanal abschalten. | Ja |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Wie lange eine Benachrichtigung aufbewahrt wird. | Ja |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Wie lange der Code funktioniert, der eine Telefonnummer bestätigt. | Nein |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Wie viele Versuche ein Code erlaubt. | Nein |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Wie oft ein Code gesendet wird. | Nein |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Wie lange jemand warten muss, bevor er den Code erneut anfordern kann. | Nein |
| `TELEGRAM_BOT_TOKEN` | Keine | Das Token des Telegram-Bots Ihrer Instanz, von BotFather. | Ja |
| `TELEGRAM_BOT_URL` | Keine | Die öffentliche Adresse des Bots, etwa `https://t.me/YourBot`. | Ja |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Keine | Das Geheimnis, das beweist, dass ein Aufruf wirklich von Telegram kam. Erzeugen Sie es mit `openssl rand -hex 32`. | Ja |
| `VONAGE_KEY`, `VONAGE_SECRET` | Keine | Die Zugangsdaten Ihres Vonage-Kontos, für Textnachrichten. Wer die Instanz betreibt, bezahlt, was gesendet wird. | Ja |
| `VONAGE_SMS_FROM` | Keine | Der Absender, den ein Empfänger sieht. Manche Länder lehnen alles ab, was keine echte Nummer ist. | Ja |

Telegram braucht das Paket `laravel-notification-channels/telegram`, und Textnachrichten brauchen `laravel/vonage-notification-channel`. Das veröffentlichte Container-Image enthält keines von beiden. Ohne sein Paket wird ein Kanal aufgeführt und meldet, dass er nicht verfügbar ist.

## API, Assistenten und Telefone

| Einstellung | Standard | Wirkung | Verwaltungsbereich |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Wie viele Einträge eine Seite einer API-Liste enthält, wenn der Aufrufer nichts anfordert. | Ja |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Die größte Seite, die ein Aufrufer anfordern darf. | Ja |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Dieselben beiden Zahlen für die Liste der Kontaktzusammenfassungen. | Nein |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Wie viele Tage die Integrationsaktivität aufbewahrt wird: jede Anfrage, die API-Schlüssel, verbundene Apps und KI-Assistenten gestellt haben. Das ältere `MONICA_MCP_CALL_RETENTION_IN_DAYS` wird weiterhin gelesen, wenn diese nicht gesetzt ist. | Nein |
| `LARAVELSABRE_ENABLED` | `true` | Ob Telefone und andere Apps sich über CardDAV und CalDAV synchronisieren dürfen. | Nein |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Keine | Die älteste Version jeder mobilen App, die die Instanz akzeptiert, etwa `1.2.0`. Leer akzeptiert jede Version. | Nein |

Die Schlüssel, die die Token verbundener Assistenten signieren, sind zwei Dateien, `storage/oauth-private.key` und `storage/oauth-public.key`. `php artisan monica:setup` erstellt sie, wenn sie fehlen. Um sie stattdessen über die Umgebung bereitzustellen, setzen Sie `PASSPORT_PRIVATE_KEY` und `PASSPORT_PUBLIC_KEY`.

## Suche

| Einstellung | Standard | Wirkung |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Die Suchmaschine: `database`, `meilisearch`, `typesense`, `algolia` oder `null`, um die Suche abzuschalten. `database` braucht nichts weiter und verzeiht keine Tippfehler. |
| `SCOUT_PREFIX` | Keine | Ein Präfix für die Namen der Indizes, wenn mehrere Instanzen eine Engine teilen. |
| `SCOUT_QUEUE` | `true` | Ob Einträge im Hintergrund indiziert werden. |
| `SCOUT_QUEUE_CONNECTION` | Der Wert von `QUEUE_CONNECTION` | Die Queue-Verbindung, die die Indizierung verwendet. |
| `FULL_TEXT_INDEX` | `true` | Ob die Engine `database` die Volltextindizes von MySQL, MariaDB und PostgreSQL verwendet. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, keiner | Der Meilisearch-Server und sein Schlüssel. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, ein Platzhalter | Der Typesense-Server und sein Schlüssel. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Keine | Die Kennungen Ihrer Algolia-Anwendung. |

Führen Sie nach der Wahl einer Engine `php artisan monica:rebuild-search-index` aus. Meilisearch, Typesense und Algolia brauchen jeweils ein Client-Paket, und das veröffentlichte Container-Image enthält keines davon. Keine dieser Einstellungen lässt sich im Verwaltungsbereich ändern.

## Logs und Fehlerberichte

| Einstellung | Standard | Wirkung |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Wohin Logs gehen: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` oder `null`. Das veröffentlichte Container-Image setzt `stderr`. |
| `LOG_STACK` | `single` | Die Kanäle, in die der Kanal `stack` schreibt, durch Kommas getrennt. |
| `LOG_LEVEL` | `debug` | Die am wenigsten schwerwiegende Meldung, die aufbewahrt wird. `warning` oder `error` hält die Dateien klein. |
| `LOG_DAILY_DAYS` | `14` | Wie viele Tage der Kanal `daily` aufbewahrt. |
| `SENTRY_LARAVEL_DSN` | Keine | Die Adresse Ihres Sentry-Projekts. Fehler werden dorthin gesendet, sobald sie gesetzt ist. `SENTRY_DSN` wird gelesen, wenn diese leer ist. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Keine | Die Umgebung und die Version, die ein Fehlerbericht trägt. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Der Anteil der Fehler, die gesendet werden. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Keine | Der Anteil der Anfragen, die nachverfolgt und profiliert werden. Solange sie leer sind, wird nichts nachverfolgt. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, keiner | Ob Laravel Nightwatch die Instanz überwacht, und das Token Ihres Nightwatch-Kontos. Solange es eingeschaltet ist, führen Sie neben der Anwendung `php artisan nightwatch:agent` aus. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Der Anteil der Anfragen, die Nightwatch nachverfolgt. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Ob das, was ein Formular enthielt, in einer Ablaufspur aufbewahrt wird. Lassen Sie es ausgeschaltet: Ein an Monica gesendetes Formular ist das Adressbuch eines Menschen. |

Keine davon lässt sich im Verwaltungsbereich ändern.

## Einstellungen nur für monicahq.com

Diese Einstellungen prägen, was monicahq.com verkauft. Eine selbst gehostete Instanz ignoriert die Limits und bietet nichts zum Kauf an, lassen Sie sie also ungesetzt.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Die vier Limits und `CASHIER_CURRENCY` erscheinen auf dem Bildschirm **Instanzeinstellungen** des Verwaltungsbereichs.

## Einstellungen nur für die Entwicklung

Diese gibt es für Menschen, die an Monica selbst arbeiten. Lassen Sie sie auf einer Instanz, die Menschen nutzen, ungesetzt.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope ist ein Debugging-Werkzeug, standardmäßig aus: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Einstellungen, die Sie in Ruhe lassen können

Monica liest auch diese. Jede stimmt einen oben genannten Dienst ab oder verdrahtet einen Teil des Frameworks, und ihr Standardwert passt zu einer Instanz. Sie sind aufgeführt, damit jeder Name, den Monica liest, auf dieser Seite steht. Die Dateien unter `config/` im Repository sagen, was jede bewirkt.

- **Authentifizierung.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sitzungen.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Andere E-Mail-Dienste**, die ein Paket brauchen, das Monica nicht installiert. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Andere Queues.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, das Monica nicht unterstützt. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, für das Image `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-Apps.** `OPENAI_APPS_CHALLENGE_TOKEN`, das Token, das OpenAI zur Überprüfung der Domain des MCP-Servers ausgibt. Lassen Sie es leer, es sei denn, Sie veröffentlichen eine App.
- **Logs.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Suche.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Textnachrichten.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
