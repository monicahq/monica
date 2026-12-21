---
id: hosting.configuration
title: Opis konfiguracji
description: Sprawdź każde ustawienie, które instancja odczytuje ze środowiska, wraz z wartością domyślną, działaniem i informacją, czy można je zmienić w panelu administracyjnym.
slug: opis-konfiguracji
section: uruchom-wlasna-instancje
last_updated: 2026-12-20
---

# Opis konfiguracji

Każde ustawienie, które Monica odczytuje ze środowiska: co robi, jaką ma wartość domyślną i czy administrator może je zmienić w panelu administracyjnym. Na początku stoją ustawienia, bez których instancja nie uruchomi się.

*Dla osób prowadzących samodzielnie hostowaną instancję.*

## Jak ustawienie trafia do Monici

Monica odczytuje ustawienia ze zmiennych środowiskowych. Na serwerze zapisujesz je w pliku o nazwie `.env` w katalogu głównym instalacji, zaczynając od kopii pliku `.env.example`. W kontenerze przekazujesz je kontenerowi.

Monica kompiluje swoją konfigurację przy przygotowaniu do pracy produkcyjnej. Po zmianie wartości na serwerze uruchom ponownie `php artisan monica:setup --build`, a potem zrestartuj procesy robocze kolejki, które odczytują swoje ustawienia tylko raz, przy starcie.

### Najpierw panel administracyjny

Niektóre ustawienia można zmienić także w panelu administracyjnym, na ekranie **Ustawienia instancji**. Kolumna **Panel administracyjny** w każdej tabeli mówi, które. Dla nich obowiązuje to:

- Wartość zapisana w panelu administracyjnym ma pierwszeństwo przed wartością ze środowiska.
- Przywrócenie ustawienia w panelu administracyjnym usuwa zapisaną wartość i znów obowiązuje wartość ze środowiska.
- Zmiana dociera do aplikacji internetowej od razu, a do procesu roboczego kolejki w ciągu minuty.

@doc(admin.configuration) opisuje ten ekran.

## Ustawienia potrzebne każdej instancji

| Ustawienie | Domyślnie | Co robi |
| --- | --- | --- |
| `APP_KEY` | Brak. **Wymagane** | Klucz szyfrowania instancji. Zobacz niżej. |
| `APP_URL` | `http://localhost`. **Wymagane** | Publiczny adres instancji, na przykład `https://monica.example.com`. Monica buduje z niego swoje linki, a klucze dostępu są powiązane z jego hostem. |
| `APP_ENV` | `production` | `production` dla instancji, z której korzystają ludzie. Poza `local` i `testing` Monica zapisuje każdy link z `https`, więc instancja musi być udostępniana przez HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Wymagane** | Ustaw na `true`. Konta nie mają wtedy limitu sejfów, kontaktów ani miejsca, nic nie jest oferowane do sprzedaży, a asystenci AI nie mają limitu żądań. Wartość jest widoczna w panelu administracyjnym i nie można jej tam zmienić. |
| `DB_CONNECTION` | `sqlite` | Która baza danych przechowuje dane: `sqlite`, `mysql`, `mariadb` lub `pgsql`. Zobacz niżej część Baza danych. |
| `APP_TRUSTED_PROXIES` | Brak | **Wymagane za zwrotnym proxy.** Adresy lub zakresy proxy przed instancją, rozdzielone przecinkami, albo `*`, aby ufać każdemu, które się połączy. Bez tego Monica bierze proxy za odwiedzającego i ignoruje to, co proxy mówi o żądaniu. |

### Klucz szyfrowania

`APP_KEY` szyfruje to, co Monica przechowuje w bazie danych w postaci zaszyfrowanej, w tym każde ustawienie zapisane w panelu administracyjnym, i podpisuje linki, które wysyła e-mailem.

Wygeneruj go jednym z dwóch poleceń i zachowaj prefiks `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Użyj tego samego klucza we wszystkich procesach instancji: w aplikacji internetowej, w procesie roboczym kolejki i w harmonogramie.

:::warning
Zachowaj kopię `APP_KEY` poza serwerem. Jeśli go utracisz albo zastąpisz bez zachowania starego klucza w sposób opisany niżej, ustawienia zapisane w panelu administracyjnym i wszystko inne, co Monica zaszyfrowała, nie będzie już możliwe do odczytania, a żadna kopia zapasowa bazy danych tego nie przywróci.
:::

Aby zmienić klucz, wpisz nowy w `APP_KEY`, a stary w `APP_PREVIOUS_KEYS`. Monica szyfruje nowym kluczem i nadal odczytuje to, co zaszyfrował stary. `APP_PREVIOUS_KEYS` przyjmuje kilka kluczy rozdzielonych przecinkami.

Klucze dostępu opierają się na `PASSKEYS_USER_HANDLE_SECRET`, który przyjmuje wartość `APP_KEY`, o ile go nie ustawisz. Zanim zmienisz `APP_KEY`, ustaw `PASSKEYS_USER_HANDLE_SECRET` na stary klucz, aby klucze dostępu zarejestrowane wcześniej zachowały sekret, z którym je utworzono.

## Aplikacja

| Ustawienie | Domyślnie | Co robi | Panel administracyjny |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Nazwa widoczna w tytułach stron i w e-mailach. | Nie |
| `APP_DEBUG` | `false` | Pokazuje szczegóły błędu na ekranie. Zostaw `false` w instancji, z której korzystają ludzie, bo te szczegóły zawierają fragmenty konfiguracji. | Nie |
| `APP_LOCALE` | `en` | Język używany, gdy nic nie mówi, którego chce odbiorca. | Nie |
| `APP_FALLBACK_LOCALE` | `en` | Język używany dla zdania, które nie ma tłumaczenia. | Nie |
| `APP_TRUSTED_HOSTS` | Brak | Wyrażenia regularne rozdzielone przecinkami, wskazujące hosty, na których instancja odpowiada poza hostem z `APP_URL` i jego subdomenami. Po ustawieniu żądanie do dowolnego innego hosta jest odrzucane. | Nie |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Ustaw na `true`, gdy instancja jest udostępniana przez Cloudflare. Jego zakresy adresów są wtedy zaufane obok `APP_TRUSTED_PROXIES`. Po zmianie jednego z nich uruchom `php artisan cloudflare:reload`. | Nie |
| `APP_PREVIOUS_KEYS` | Brak | Wcześniejsze wartości `APP_KEY`, rozdzielone przecinkami. | Nie |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Gdzie przechowywany jest stan `php artisan down`. | Nie |
| `MONICA_INSTANCE` | Host z `APP_URL` | Nazwa, którą instancja zgłasza pod `/api/status`. | Nie |
| `MONICA_VERSION` | Zainstalowane wydanie | Wersja, którą instancja zgłasza pod `/api/status`. Zostaw nieustawione. | Nie |
| `MONICA_COMMIT` | Zainstalowany commit | Commit, z którym `monica:setup` porównuje, by zdecydować, czy dane referencyjne trzeba uzupełnić ponownie. Zostaw nieustawione. | Nie |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Gdzie znajduje się regulamin twojej instancji. | Nie |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Gdzie znajduje się polityka prywatności twojej instancji. | Nie |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Publiczna strona, do której prowadzi nagłówek tego przewodnika. | Nie |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Czy wyszukiwarki mogą wymieniać strony, które każdy może czytać: ten przewodnik, dokumentację dla programistów i rynek. Każda inna strona jest pomijana bez względu na tę wartość. | Nie |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Brak | Przez ile dni przechowywane są otwarcia linku do udostępniania. Puste zachowuje wszystkie otwarcia. | Nie |
| `MONICA_SUPPORT_ENABLED` | `false` | Czy ludzie mogą pisać do administratorów z poziomu Monici. | Nie |
| `MONICA_CHANGELOG_ENABLED` | `false` | Czy instancja pokazuje „Co nowego”, wraz z głosami i komentarzami. | Tak |

## Baza danych

| Ustawienie | Domyślnie | Co robi |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` lub `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` dla SQLite, w innym razie `laravel` | Ścieżka pliku SQLite albo nazwa bazy danych. |
| `DB_HOST` | `127.0.0.1` | Host serwera bazy danych. |
| `DB_PORT` | `3306`, albo `5432` dla PostgreSQL | Port serwera bazy danych. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, puste | Konto, z którym Monica się łączy. |
| `DB_URL` | Brak | Całe połączenie jako jeden adres, zamiast powyższych ustawień. |
| `DB_SOCKET` | Brak | Gniazdo Unix, dla MySQL i MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` i `utf8mb4_unicode_ci` dla MySQL i MariaDB, `utf8` dla PostgreSQL | Zestaw znaków i reguły porównywania połączenia. |
| `MYSQL_ATTR_SSL_CA` | Brak | Plik urzędu certyfikacji, aby połączyć się z MySQL lub MariaDB przez TLS. |
| `DB_SSLMODE` | `prefer` | Jak PostgreSQL używa TLS. |
| `DB_FOREIGN_KEYS` | `true` | Czy SQLite wymusza klucze obce. Zostaw włączone. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Jak długo zapytanie stojące za inteligentną listą może działać na MySQL, MariaDB lub PostgreSQL, zanim zostanie przerwane. SQLite nie ma takiego limitu. |

Żadnego z nich nie można zmienić w panelu administracyjnym.

## Sesje i pamięć podręczna

| Ustawienie | Domyślnie | Co robi |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Gdzie przechowywane są sesje: `database`, `file`, `redis` lub `memcached`. |
| `SESSION_LIFETIME` | `120` | Ile minut trwa sesja bez aktywności. |
| `SESSION_ENCRYPT` | `false` | Czy zawartość sesji jest szyfrowana tam, gdzie jest przechowywana. |
| `SESSION_DOMAIN` | Brak | Potrzebne tylko do udostępnienia ciasteczka sesji subdomenom. |
| `SESSION_SECURE_COOKIE` | Brak | Ustaw na `true`, aby wysyłać ciasteczko sesji wyłącznie przez HTTPS. |
| `SESSION_COOKIE` | Nazwa aplikacji, po której następuje `-session` | Nazwa ciasteczka sesji. |
| `CACHE_STORE` | `database` | Gdzie przechowywana jest pamięć podręczna: `database`, `file`, `redis`, `memcached` lub `dynamodb`. |
| `CACHE_PREFIX` | Zbudowany z `APP_NAME` | Potrzebne tylko wtedy, gdy kilka aplikacji dzieli jedną pamięć podręczną. |
| `PENNANT_STORE` | `database` | Gdzie przechowywany jest stan flag. Zostaw bez zmian. |
| `REDIS_CLIENT` | `phpredis` | Rozszerzenie PHP, przez które Monica łączy się z Redis. Zostaw bez zmian. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Serwer Redis, gdy pamięć podręczna, sesje lub kolejka używają Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Brak | Konto, z którym Monica łączy się z Redis. |
| `REDIS_URL` | Brak | Całe połączenie z Redis jako jeden adres. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Brak | Sposób, w jaki pamięć podręczna Redis przechowuje swoje wartości: `php`, `igbinary`, `msgpack` lub `json`, a potem `lzf`, `zstd` lub `lz4`. Rozszerzenie PHP Redis musi być zbudowane z wybraną opcją. Po zmianie jednej z nich uruchom `php artisan cache:clear`. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Serwer Memcached, gdy używa go pamięć podręczna lub sesje. |

Żadnego z nich nie można zmienić w panelu administracyjnym.

## Praca w tle

| Ustawienie | Domyślnie | Co robi |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Gdzie czeka praca w tle: `database`, `redis`, `sqs` lub `sync`. Przy `sync` nic nie czeka: praca jest wykonywana podczas żądania, które o nią poprosiło, i proces roboczy kolejki nie jest potrzebny. Zarówno `.env.example`, jak i opublikowany obraz kontenera ustawiają `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Nazwa kolejki stojącej za każdym z trzech priorytetów, z jakimi Monica wysyła swoją pracę. Zmień nazwę, gdy jej kolejka jest pusta, a potem zrestartuj procesy robocze. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Gdzie zapisywana jest praca, która się nie powiodła. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Główna baza danych, `jobs`, `default`, `90` | Kolejka `database`: jej połączenie, tabela, domyślna kolejka i liczba sekund, po których praca, która się nie zakończyła, jest ponawiana. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | To samo dla kolejki `redis`. |

Żadnego z nich nie można zmienić w panelu administracyjnym.

## E-mail

| Ustawienie | Domyślnie | Co robi | Panel administracyjny |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Czym wysyłany jest e-mail: `smtp`, `resend`, `sendmail` lub `ses`. `log` niczego nie wysyła i zapisuje każdy e-mail w dzienniku. | Tak |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Serwer SMTP. | Tak |
| `MAIL_SCHEME` | Brak | Schemat połączenia SMTP, na przykład `smtps`. | Tak |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Brak | Konto serwera SMTP, od twojego dostawcy poczty. | Tak |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, wartość `APP_NAME` | Adres i nazwa, z których wysyłany jest e-mail. | Tak |
| `RESEND_API_KEY` | Brak | Klucz twojego konta Resend, z jego panelu, gdy `MAIL_MAILER` ma wartość `resend`. | Tak |
| `RESEND_WEBHOOK_SECRET` | Brak | Sekret podpisujący webhook Resend, z jego panelu. Bez niego raporty o dostarczeniu, które wysyła Resend, są ignorowane. | Tak |
| `MAIL_URL` | Brak | Całe połączenie SMTP jako jeden adres. | Nie |
| `MAIL_EHLO_DOMAIN` | Host z `APP_URL` | Nazwa, którą Monica przedstawia się serwerowi SMTP. | Nie |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Polecenie programu pocztowego `sendmail`. | Nie |
| `MAIL_LOG_CHANNEL` | Brak | Kanał dziennika, do którego zapisuje program pocztowy `log`. | Nie |

Program pocztowy `ses` używa ustawień `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` i `AWS_DEFAULT_REGION`, wymienionych w części Pliki.

## Pliki

| Ustawienie | Domyślnie | Co robi | Panel administracyjny |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Gdzie przechowywane są wgrane pliki: `local` w katalogu `storage/app/private` instalacji, `s3` w koszyku. | Nie |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Brak | Dane uwierzytelniające koszyka, od twojego dostawcy przechowywania. | Nie |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Brak | Koszyk i jego region. | Nie |
| `AWS_ENDPOINT` | Brak | Adres usługi przechowywania zgodnej z S3, która nie należy do Amazona. | Nie |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Ustaw na `true` dla usług takich jak MinIO. | Nie |
| `AWS_URL` | Brak | Publiczny adres koszyka, gdy różni się od punktu końcowego. | Nie |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Największy pojedynczy plik do wgrania. Trzymaj się poniżej `upload_max_filesize` i `post_max_size` w konfiguracji PHP. | Tak |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Brak | Najdłuższy bok w pikselach, jaki może zachować zdjęcie JPEG, PNG lub WebP dodane do pola obrazu. Większe jest zmniejszane i zapisywane jako WebP, bez danych EXIF, a oryginał nie jest zachowywany. Puste zachowuje każde zdjęcie tak, jak je przesłano. | Nie |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Przez ile dni przechowywany jest plik, na który nic nie wskazuje, zanim zostanie usunięty. Utrzymuj 30 lub więcej, czyli liczbę dni, przez które usunięty rekord czeka w koszu. | Tak |

## Logowanie

| Ustawienie | Domyślnie | Co robi | Panel administracyjny |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Czy ktoś może założyć konto. Osoby, które już je mają, nie są dotknięte. | Tak |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Czy odwiedzający może zostawić adres e-mail, by czekać na konto, gdy rejestracja jest zamknięta. Administrator przyjmuje te osoby z **Listy oczekujących** w panelu administracyjnym. | Tak |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Czy ktoś może zalogować się linkiem wysłanym e-mailem. | Tak |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Jak długo działa link do logowania. | Tak |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Jak długo pozostaje zalogowana osoba, która zaznaczy „Pamiętaj mnie”. | Tak |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Przez ile sekund obowiązuje potwierdzenie tożsamości, zanim kolejna wrażliwa zmiana poprosi o nie ponownie. | Nie |
| `TURNSTILE_ENABLED` | `false` | Czy Cloudflare Turnstile trzyma roboty z dala od publicznych formularzy. | Nie |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Brak | Klucze twojego widżetu Turnstile, z panelu Cloudflare. | Nie |
| `PASSKEYS_USER_HANDLE_SECRET` | Wartość `APP_KEY` | Sekret, na którym opierają się klucze dostępu. Zanim zmienisz `APP_KEY`, przeczytaj wyżej o kluczu szyfrowania. | Nie |

### Logowanie przez zewnętrznego dostawcę

Dostawca jest oferowany, gdy wypełnione są wszystkie jego ustawienia. Utwórz identyfikator klienta i sekret w konsoli samego dostawcy i zarejestruj tam `/sso/{name}/callback` jako adres powrotu, pod adresem twojej instancji. Wszystkie te ustawienia można zmienić w panelu administracyjnym.

| Dostawca | `{name}` | Ustawienia |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` oraz `ENTRA_TENANT` (domyślnie `common`, co przyjmuje dowolne konto Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` oraz `OKTA_AUTH_SERVER` dla własnego serwera autoryzacji |
| Każdy inny dostawca OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (nazwa na przycisku), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` albo `APPLE_CLIENT_SECRET` zamiast klucza |

Apple wymaga pakietu `socialiteproviders/apple`, którego opublikowany obraz kontenera nie zawiera. Bez niego Apple nie jest oferowany.

Każdy dostawca odczytuje też adres powrotu, który rzadko trzeba ustawiać i którego panel administracyjny nie może zmienić: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Przypomnienia i powiadomienia

| Ustawienie | Domyślnie | Co robi | Panel administracyjny |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Jak daleko naprzód przygotowywane są daty przypomnień. | Tak |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Ile razy ponawiane jest powiadomienie, które zostało odrzucone. | Tak |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Ile niepowodzeń wyłącza kanał. | Tak |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Jak długo przechowywane jest powiadomienie. | Tak |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Jak długo działa kod potwierdzający numer telefonu. | Nie |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Ile prób pozwala kod. | Nie |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Ile razy kod jest wysyłany. | Nie |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Jak długo trzeba czekać, zanim można poprosić o kod ponownie. | Nie |
| `TELEGRAM_BOT_TOKEN` | Brak | Token bota Telegram twojej instancji, od BotFather. | Tak |
| `TELEGRAM_BOT_URL` | Brak | Publiczny adres bota, na przykład `https://t.me/YourBot`. | Tak |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Brak | Sekret dowodzący, że wywołanie naprawdę przyszło z Telegrama. Wygeneruj go poleceniem `openssl rand -hex 32`. | Tak |
| `VONAGE_KEY`, `VONAGE_SECRET` | Brak | Dane uwierzytelniające twojego konta Vonage, dla wiadomości tekstowych. Ten, kto prowadzi instancję, płaci za to, co zostanie wysłane. | Tak |
| `VONAGE_SMS_FROM` | Brak | Nadawca widoczny dla odbiorcy. Niektóre kraje odrzucają wszystko, co nie jest prawdziwym numerem. | Tak |

Telegram wymaga pakietu `laravel-notification-channels/telegram`, a wiadomości tekstowe wymagają `laravel/vonage-notification-channel`. Opublikowany obraz kontenera nie zawiera żadnego z nich. Bez swojego pakietu kanał jest wymieniony i mówi, że jest niedostępny.

## API, asystenci i telefony

| Ustawienie | Domyślnie | Co robi | Panel administracyjny |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Ile elementów mieści jedna strona listy API, gdy wywołujący o nic nie prosi. | Tak |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Największa strona, o którą może poprosić wywołujący. | Tak |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Te same dwie liczby dla listy podsumowań kontaktów. | Nie |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Przez ile dni przechowywana jest aktywność integracji: każde żądanie wykonane przez klucze API, połączone aplikacje i asystentów AI. Starsze `MONICA_MCP_CALL_RETENTION_IN_DAYS` jest nadal odczytywane, gdy to nie jest ustawione. | Nie |
| `LARAVELSABRE_ENABLED` | `true` | Czy telefony i inne aplikacje mogą synchronizować się przez CardDAV i CalDAV. | Nie |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Brak | Najstarsza wersja każdej aplikacji mobilnej, jaką akceptuje instancja, na przykład `1.2.0`. Puste akceptuje każdą wersję. | Nie |

Klucze, które podpisują tokeny połączonych asystentów, to dwa pliki, `storage/oauth-private.key` i `storage/oauth-public.key`. `php artisan monica:setup` tworzy je, gdy ich brakuje. Aby podać je przez środowisko, ustaw `PASSPORT_PRIVATE_KEY` i `PASSPORT_PUBLIC_KEY`.

## Wyszukiwanie

| Ustawienie | Domyślnie | Co robi |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Wyszukiwarka: `database`, `meilisearch`, `typesense`, `algolia` albo `null`, aby wyłączyć wyszukiwanie. `database` nie potrzebuje niczego więcej i nie toleruje literówek. |
| `SCOUT_PREFIX` | Brak | Przedrostek nazw indeksów, gdy kilka instancji dzieli jedną wyszukiwarkę. |
| `SCOUT_QUEUE` | `true` | Czy rekordy są indeksowane w tle. |
| `SCOUT_QUEUE_CONNECTION` | Wartość `QUEUE_CONNECTION` | Połączenie z kolejką, którego używa indeksowanie. |
| `FULL_TEXT_INDEX` | `true` | Czy silnik `database` używa indeksów pełnotekstowych MySQL, MariaDB i PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, brak | Serwer Meilisearch i jego klucz. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, wartość zastępcza | Serwer Typesense i jego klucz. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Brak | Identyfikatory twojej aplikacji Algolia. |

Po wybraniu silnika uruchom `php artisan monica:rebuild-search-index`. Meilisearch, Typesense i Algolia wymagają każdy pakietu klienta, a opublikowany obraz kontenera nie zawiera żadnego z nich. Żadnego z tych ustawień nie można zmienić w panelu administracyjnym.

## Dzienniki i raporty o błędach

| Ustawienie | Domyślnie | Co robi |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Dokąd trafiają dzienniki: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` lub `null`. Opublikowany obraz kontenera ustawia `stderr`. |
| `LOG_STACK` | `single` | Kanały, do których zapisuje kanał `stack`, rozdzielone przecinkami. |
| `LOG_LEVEL` | `debug` | Najmniej poważny komunikat, który jest zachowywany. `warning` lub `error` utrzymuje pliki małymi. |
| `LOG_DAILY_DAYS` | `14` | Ile dni przechowuje kanał `daily`. |
| `SENTRY_LARAVEL_DSN` | Brak | Adres twojego projektu Sentry. Po jego ustawieniu błędy są tam wysyłane. `SENTRY_DSN` jest odczytywany, gdy ten jest pusty. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Brak | Środowisko i wydanie, które niesie raport o błędzie. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Odsetek błędów, które są wysyłane. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Brak | Odsetek żądań, które są śledzone i profilowane. Dopóki są puste, nic nie jest śledzone. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, brak | Czy Laravel Nightwatch obserwuje instancję oraz token twojego konta Nightwatch. Gdy jest włączony, uruchom `php artisan nightwatch:agent` obok aplikacji. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Odsetek żądań, które śledzi Nightwatch. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Czy to, co niósł formularz, jest zachowywane w śladzie. Zostaw wyłączone: formularz wysłany do Monici to czyjaś książka adresowa. |

Żadnego z nich nie można zmienić w panelu administracyjnym.

## Ustawienia tylko dla monicahq.com

Te ustawienia kształtują to, co sprzedaje monicahq.com. Samodzielnie hostowana instancja ignoruje limity i niczego nie oferuje do sprzedaży, więc zostaw je nieustawione.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Cztery limity i `CASHIER_CURRENCY` pojawiają się na ekranie **Ustawienia instancji** w panelu administracyjnym.

## Ustawienia tylko dla rozwoju

Istnieją dla osób, które pracują nad samą Monicą. Zostaw je nieustawione w instancji, z której korzystają ludzie.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope to narzędzie do debugowania, domyślnie wyłączone: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Ustawienia, które możesz zostawić

Monica odczytuje także te. Każde stroi usługę wymienioną wyżej albo łączy część frameworka, a jego wartość domyślna pasuje do instancji. Są wymienione, aby każda nazwa, którą odczytuje Monica, znajdowała się na tej stronie. Pliki w `config/` w repozytorium mówią, co robi każde z nich.

- **Uwierzytelnienie.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sesje.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Pamięć podręczna.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Inne usługi poczty**, które wymagają pakietu, którego Monica nie instaluje. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Inne kolejki.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, którego Monica nie obsługuje. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, dla obrazu `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Aplikacje MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, token, który OpenAI daje do zweryfikowania domeny serwera MCP. Zostaw puste, chyba że publikujesz aplikację.
- **Dzienniki.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Wyszukiwanie.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Wiadomości tekstowe.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
