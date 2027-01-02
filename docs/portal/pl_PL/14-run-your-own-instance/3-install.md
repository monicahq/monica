---
id: hosting.install
title: Zainstaluj Monicę
description: Zainstaluj instancję Monici przez Docker Compose z opublikowanego obrazu albo ze źródeł na serwerze, którym zarządzasz, a potem utwórz pierwsze konto.
slug: zainstaluj-monice
section: uruchom-wlasna-instancje
last_updated: 2026-12-27
---

# Zainstaluj Monicę

Ta strona prowadzi od pustego serwera do instancji, do której możesz się zalogować. Pokazuje trzy drogi: przez Docker Compose, z obrazu publikowanego przez projekt, ze źródeł, na serwerze, który przygotowujesz samodzielnie, albo przez dostawcę hostingu.

*Dla osób prowadzących samodzielnie hostowaną instancję.*

## Wybierz sposób instalacji

Wszystkie dają tę samą Monicę. Różnią się tym, o co musisz dbać.

- **Docker Compose.** Obraz zawiera PHP, serwer WWW i samą Monicę. Piszesz dwa pliki i uruchamiasz cztery kontenery. Wybierz go, jeśli Docker już działa na twoim serwerze albo wolisz nie instalować PHP samodzielnie.
- **Ze źródeł.** Instalujesz PHP, serwer WWW i bazę danych, potem pobierasz kod i go budujesz. Wybierz to, jeśli na serwerze już działają aplikacje PHP i chcesz mieć Monicę obok nich.
- **U dostawcy hostingu.** Niektórzy dostawcy oferują gotowe wdrożenie Monici. Nie piszesz plików samodzielnie, ale tę konfigurację utrzymuje dostawca, nie zespół Monici. Dostawcy, którzy ją oferują:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) uruchamia wersję Docker Compose wraz z bazą danych, procesem roboczym kolejki i harmonogramem oraz daje prywatny adres HTTPS.
  - [Pethost](https://pethost.dev/templates/monica/) uruchamia Monicę z PostgreSQL, procesem roboczym kolejki i harmonogramem. Tworzy twoje konto administratora, zanim instancja wystartuje, i utrzymuje publiczną rejestrację zamkniętą.

## Zanim zaczniesz

Niezależnie od wybranej drogi potrzebujesz trzech rzeczy.

- **Adresu udostępnianego przez HTTPS.** Monica zapisuje każdy ze swoich linków z `https`, a klucze dostępu działają tylko pod bezpiecznym adresem. Ta strona używa `https://monica.example.com`. Wszędzie, gdzie go widzisz, użyj własnego adresu.
- **Czegoś, co odpowiada przez HTTPS pod tym adresem.** W Docker Compose jest to zwrotne proxy przed kontenerem. Przy instalacji ze źródeł jest to twój serwer WWW z certyfikatem.
- **Klucza szyfrowania.** Monica szyfruje nim część tego, co przechowuje. Wygeneruj go teraz i zachowaj:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Zachowaj kopię klucza poza serwerem. Jeśli go utracisz, to, co Monica zaszyfrowała, nie będzie już możliwe do odczytania, a żadna kopia zapasowa bazy danych tego nie przywróci. @doc(hosting.configuration) mówi, co ten klucz chroni.
:::

## Instalacja przez Docker Compose

Potrzebujesz Dockera z wtyczką Compose na serwerze. Projekt publikuje swój obraz w rejestrze kontenerów GitHub, jako `ghcr.io/monicahq/monica`. Ta strona używa etykiety `main-apache`, która zawiera bieżącą wersję Monici z serwerem WWW Apache.

Instancja składa się z czterech kontenerów, wszystkie opisane w jednym pliku:

- `app` odpowiada przeglądarce. Przy starcie aktualizuje też bazę danych.
- `queue` wykonuje pracę w tle, na przykład wysyłanie e-maili.
- `cron` uruchamia pracę wykonywaną o ustalonych porach, na przykład przypomnienia.
- `database` to serwer MySQL.

Pierwsze trzy uruchamiają ten sam obraz i muszą dostać te same ustawienia, przede wszystkim ten sam klucz. Pliki poniżej o to dbają.

::::steps
:::step title="Utwórz folder"
Utwórz na serwerze folder dla instancji i pracuj w nim.

```
mkdir monica
cd monica
```
:::

:::step title="Zapisz ustawienia"
W tym folderze utwórz plik o nazwie `.env`. Wpisz do niego własny klucz, adres i hasło do bazy danych. Wybierz długie hasło złożone z liter i cyfr.

```
APP_KEY=base64:put-your-own-key-here
APP_URL=https://monica.example.com
APP_TRUSTED_PROXIES=*
MONICA_SELF_HOSTED=true

DB_CONNECTION=mysql
DB_HOST=database
DB_DATABASE=monica
DB_USERNAME=monica
DB_PASSWORD=choose-a-long-password

QUEUE_CONNECTION=database
```
:::

:::step title="Zapisz plik Compose"
Obok niego utwórz plik o nazwie `compose.yaml`.

```yaml
name: monica

services:
  app: &monica
    image: ghcr.io/monicahq/monica:main-apache
    restart: unless-stopped
    init: true
    env_file: .env
    volumes:
      - storage:/var/www/html/storage
    ports:
      - '127.0.0.1:8080:80'
    depends_on:
      database:
        condition: service_healthy
    healthcheck:
      test: ['CMD', 'php', '-r', "exit((int) ! @file_get_contents('http://127.0.0.1/up'));"]
      interval: 10s
      timeout: 5s
      retries: 6
      start_period: 120s

  queue:
    <<: *monica
    command: ['queue.sh']
    ports: []
    healthcheck:
      disable: true
    depends_on:
      app:
        condition: service_healthy
      database:
        condition: service_healthy

  cron:
    <<: *monica
    command: ['cron.sh']
    ports: []
    healthcheck:
      disable: true
    depends_on:
      app:
        condition: service_healthy
      database:
        condition: service_healthy

  database:
    image: mysql:8.4
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: monica
      MYSQL_USER: monica
      MYSQL_PASSWORD: ${DB_PASSWORD}
      MYSQL_RANDOM_ROOT_PASSWORD: 'yes'
    volumes:
      - database:/var/lib/mysql
    healthcheck:
      test: ['CMD-SHELL', 'mysqladmin ping -h 127.0.0.1 -u monica -p"$$MYSQL_PASSWORD"']
      interval: 5s
      timeout: 5s
      retries: 20

volumes:
  storage:
  database:
```
:::

:::step title="Uruchom instancję"
Uruchom kontenery, a potem obserwuj, jak pierwszy z nich przygotowuje bazę danych.

```
docker compose up -d
docker compose logs -f app
```

Pierwszy start trwa minutę lub dwie. Gdy dziennik pokaże, że Apache wystartował, naciśnij Ctrl+C, aby opuścić dziennik. Kontenery nadal działają.
:::

:::step title="Postaw HTTPS przed instancją"
Kontener `app` nasłuchuje na porcie 8080 serwera, tylko dla samego serwera. Skieruj na niego swoje zwrotne proxy. W Caddy, który sam uzyskuje certyfikat, cała konfiguracja wygląda tak:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Otwórz `https://monica.example.com`. Powinien pojawić się ekran logowania Monici.

### Co rozstrzygają te dwa pliki

- **`MONICA_SELF_HOSTED=true`** usuwa limity sejfów, kontaktów i miejsca. Bez tego do każdego konta stosują się limity darmowego planu na monicahq.com.
- **`APP_TRUSTED_PROXIES=*`** każe Monice ufać temu, co zwrotne proxy mówi o każdym żądaniu. Jest to tu bezpieczne, bo port jest otwarty tylko dla samego serwera, więc do kontenera dotrze wyłącznie twoje proxy. Jeśli otworzysz port szerzej, podaj zamiast tego adres swojego proxy.
- **`QUEUE_CONNECTION=database`** przekazuje pracę w tle kontenerowi `queue`. Sam obraz wykonywałby tę pracę, gdy ludzie czekają na ekranie.
- **Wolumen `storage`** przechowuje pliki, które ludzie dołączają, i klucze, które Monica generuje dla siebie. Wolumen `database` przechowuje wszystko inne. Usunięcie któregokolwiek niszczy dane.

:::warning
`docker compose down` zachowuje twoje dane. `docker compose down --volumes` usuwa oba wolumeny, a wraz z nimi każde konto w instancji.
:::

Gdy zmieniasz ustawienie w `.env`, uruchom ponownie `docker compose up -d`. Compose odtworzy kontenery z nowymi wartościami.

Aby uruchomić polecenie Monici, na przykład to, które wyznacza administratora, uruchom je w kontenerze `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Jeśli Monica nie może zapisywać w swoim magazynie

Monica działa w kontenerze jako użytkownik `www-data`. Obrazy opublikowane przed 16 grudnia 2026 używały innego użytkownika, a pliki w wolumenie `storage` nadal należą do niego. Po aktualizacji z takiego obrazu kontener `app` ciągle uruchamia się ponownie, a jego dziennik informuje, że Monica nie może zapisywać w swoim magazynie.

Przekaż pliki nowemu użytkownikowi, a potem uruchom Monicę ponownie:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

To zmienia właściciela plików, a nie ich zawartość. Zrób to samo po przywróceniu kopii zapasowej wolumenu utworzonej ze starszym obrazem.

### Utrzymaj Monicę załadowaną dzięki FrankenPHP

Obraz `main-apache` uruchamia Monicę od nowa przy każdym żądaniu. Projekt publikuje też `main-octane-frankenphp`, który uruchamia Monicę raz, trzyma ją w pamięci i stamtąd odpowiada na każde żądanie. Wybierz go, jeśli chcesz oszczędzić serwerowi tej powtarzanej pracy. Zostań przy `main-apache`, jeśli nie masz powodu do zmiany: oba uruchamiają tę samą Monicę.

Ten obraz odpowiada tylko przeglądarce. Kontenery `queue` i `cron` zachowują obraz `main-apache`. W `compose.yaml` przypisz nowy obraz do `app`, a w pozostałych dwóch wskaż poprzedni:

```yaml
services:
  app: &monica
    image: ghcr.io/monicahq/monica:main-octane-frankenphp

  queue:
    <<: *monica
    image: ghcr.io/monicahq/monica:main-apache

  cron:
    <<: *monica
    image: ghcr.io/monicahq/monica:main-apache
```

Zmień tylko wiersze `image`, a resztę pliku zostaw bez zmian. Następnie uruchom `docker compose up -d`. Twoje dane zostają tam, gdzie są, a wrócić możesz, przywracając poprzednie wiersze.

## Instalacja ze źródeł

### Czego potrzebuje serwer

| Oprogramowanie | Wersja | Do czego służy |
| --- | --- | --- |
| PHP | 8.4 lub nowsze, z PHP-FPM | Uruchamia Monicę |
| Composer | 2 | Instaluje pakiety PHP |
| Bun | Wersja podana w `packageManager` w `package.json` | Buduje style i skrypty, jednorazowo |
| Git | Dowolna niedawna wersja | Pobiera kod |
| Serwer WWW | nginx, Apache lub Caddy | Odpowiada przez HTTPS i przekazuje żądania do PHP |
| Baza danych | SQLite, MySQL, MariaDB lub PostgreSQL | Przechowuje wszystko, co ludzie zapisują |

PHP potrzebuje też rozszerzeń, wśród nich `bcmath`, `curl`, `intl`, `mbstring` i `sodium`. Nie musisz sprawdzać tej listy ręcznie: polecenie w krokach poniżej wymienia te, których brakuje. Composer nie sprawdza trzech innych, które zawiera opublikowany obraz, więc zainstaluj je również: `gd`, `zip` oraz sterownik PDO Twojej bazy danych (`pdo_sqlite`, `pdo_mysql` lub `pdo_pgsql`). `php -m` wymienia to, co ma twoje PHP.

Kroki instalują Monicę w `/var/www/monica` i zakładają, że serwer WWW działa jako użytkownik `www-data`. Dostosuj oba do swojego serwera.

::::steps
:::step title="Pobierz kod"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Zainstaluj pakiety PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Pierwsze polecenie wymienia to, czego brakuje twojemu PHP. Zainstaluj brakujące rozszerzenia, a potem uruchom drugie.
:::

:::step title="Zapisz ustawienia"
Skopiuj plik przykładowy, a potem otwórz `.env` w edytorze.

```
cp .env.example .env
```

Zmień te wiersze:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Zostaw `MONICA_SELF_HOSTED=true` tak, jak ma to plik przykładowy. Usuwa limity sejfów, kontaktów i miejsca.

Plik przykładowy używa SQLite, który nie potrzebuje serwera bazy danych. Aby użyć MySQL, MariaDB lub PostgreSQL, ustaw `DB_CONNECTION` i wypełnij wiersze `DB_` pod nim. @doc(hosting.configuration) wymienia każde ustawienie.
:::

:::step title="Zbuduj style i skrypty"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Przygotuj bazę danych i aplikację"
Uruchom dwie połowy polecenia przygotowania, w tej kolejności.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Pierwsze łączy folder przechowywania, tworzy klucze podpisujące tokeny asystentów AI i kompiluje konfigurację. Drugie tworzy tabele i uzupełnia dane referencyjne, takie jak kategorie rynku. Oba czekają do minuty na bazę danych, która jeszcze się uruchamia, i tworzą plik SQLite, gdy go nie ma.
:::

:::step title="Przekaż pliki serwerowi WWW"
Serwer WWW musi móc zapisywać w dwóch folderach, a także w folderze bazy danych, jeśli używasz SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Od teraz uruchamiaj każde polecenie `php artisan` jako ten użytkownik, z `sudo -u www-data` na początku. Polecenie uruchomione jako inny użytkownik zostawia pliki, w które serwer WWW nie może zapisywać.
:::
::::

:::note
Monica kompiluje swoją konfigurację. Za każdym razem, gdy edytujesz `.env`, uruchom ponownie `sudo -u www-data php artisan monica:setup --build --force`, a potem zrestartuj proces roboczy kolejki.
:::

### Skieruj serwer WWW na Monicę

Serwer WWW musi udostępniać folder `public` i żaden inny oraz przekazywać każde żądanie, które nie dotyczy pliku, do `index.php`. Dla nginx z PHP-FPM konfiguracja witryny wygląda tak:

```nginx
server {
    listen 80;
    server_name monica.example.com;
    root /var/www/monica/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Ścieżka gniazda PHP-FPM zależy od twojego systemu. nginx i PHP domyślnie przyjmują tylko małe wgrywane pliki, więc zwiększ `client_max_body_size` w nginx oraz `upload_max_filesize` i `post_max_size` w PHP do rozmiaru plików, które ludzie będą dołączać. Potem dodaj certyfikat, na przykład przez Certbot, aby adres odpowiadał przez HTTPS.

:::warning
Nigdy nie kieruj serwera WWW na samo `/var/www/monica`. Ten folder zawiera `.env` z twoim kluczem i hasłami, a serwer WWW wydałby go każdemu, kto o niego poprosi.
:::

### Utrzymuj pracę w tle

Dwie rzeczy muszą działać obok serwera WWW. Bez nich żaden e-mail nie wyjdzie i żadne przypomnienie nie zostanie wysłane.

**Proces roboczy kolejki** to proces, który nigdy się nie zatrzymuje. Niech twój system go podtrzymuje. W systemd utwórz `/etc/systemd/system/monica-queue.service`:

```ini
[Unit]
Description=Monica queue worker
After=network.target

[Service]
User=www-data
WorkingDirectory=/var/www/monica
ExecStart=/usr/bin/php artisan queue:work --sleep=10 --timeout=0 --tries=3 --queue=high,default,low
Restart=always

[Install]
WantedBy=multi-user.target
```

Potem uruchom go, teraz i przy każdym starcie systemu:

```
systemctl enable --now monica-queue
```

**Harmonogram** to polecenie, które cron uruchamia co minutę. Otwórz crontab użytkownika serwera WWW poleceniem `crontab -u www-data -e` i dodaj ten wiersz:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Otwórz `https://monica.example.com`. Powinien pojawić się ekran logowania Monici.

## Po instalacji

Jeśli twój dostawca hostingu utworzył już twoje konto administratora, zaloguj się adresem e-mail i hasłem wybranymi podczas konfiguracji. Pomiń trzy kroki poniżej.

Jeśli nikt jeszcze nie ma konta, wykonaj te kroki, aby utworzyć pierwszego administratora.

::::steps
:::step title="Utwórz swoje konto"
Otwórz swoją instancję w przeglądarce i zarejestruj się. @doc(start.create-account) przeprowadza cię przez to.
:::

:::step title="Potwierdź swój adres e-mail"
Monica wysyła ci e-mailem link potwierdzający adres. Nowa instancja nie wysyła e-maili: zapisuje każdy z nich w dzienniku. Odczytaj tam link i otwórz go w przeglądarce, w której się rejestrowano.

W Docker Compose:

```
docker compose logs queue app
```

Przy instalacji ze źródeł dziennikiem jest plik `storage/logs/laravel.log`. Szukaj wiersza, który zaczyna się od `Confirm my email address:`. Zapisuje go proces roboczy kolejki, więc pojawia się dopiero, gdy proces działa.
:::

:::step title="Wyznacz siebie administratorem"
Postępuj według @doc(admin.first-administrator). W Docker Compose poprzedź polecenie, które tam podano, przez `docker compose exec app`.
:::
::::

Te wartości domyślne obowiązują, gdy instalujesz Monicę samodzielnie. Twój dostawca hostingu może je zmienić.

- **Każdy, kto do niej dotrze, może się zarejestrować.** Rejestracja jest domyślnie otwarta. Administrator zamyka ją w panelu administracyjnym: zobacz @doc(admin.configuration).
- **Nie wysyła e-maili**, dopóki nie ustawisz `MAIL_MAILER` i ustawień, które do niego należą. Część E-mail w @doc(hosting.configuration) je wymienia.
- **Niektóre funkcje są wyłączone.** Te, które są jeszcze rozwijane, stoją za flagami, a każda flaga poza jedną jest w nowej instancji wyłączona. @doc(admin.flags) pokazuje, jak je włączyć.

## Dalsze kroki

- @doc(admin.first-administrator), aby otworzyć panel administracyjny.
- @doc(hosting.configuration), aby poznać każde ustawienie i jego wartość domyślną.
- @doc(admin.flags), aby włączyć funkcje, które są jeszcze rozwijane.

## Sprawdź archiwum wydania

Każde wydanie na GitHubie zawiera jedno archiwum i dwa spisy. `monica-v1.2.3.tar.bz2` to aplikacja. `monica-v1.2.3.php.cdx.json` i `monica-v1.2.3.js.cdx.json` wymieniają pakiety PHP i pakiety JavaScript, które weszły w skład aplikacji, razem z ich wersjami i licencjami. Oba spisy mają format CycloneDX, który potrafią czytać narzędzia bezpieczeństwa.

Archiwum potwierdza podpisane oświadczenie GitHuba. Mówi ono, które repozytorium i który workflow zbudowały plik, więc odróżnisz prawdziwe wydanie od kopii, którą ktoś zmienił. Każdy spis jest zawarty w podpisanym oświadczeniu o archiwum aplikacji. Sprawdzasz go za pomocą [GitHub CLI](https://cli.github.com). Zastąp `v1.2.3` pobranym wydaniem.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Każde polecenie wypisuje, że plik jest zweryfikowany, i kończy się błędem, gdy nie jest. Błąd oznacza, że plik nie jest tym, który zbudowało wydanie, więc go nie instaluj.

Aby sprawdzić, czy spis pochodzi z tego wydania, porównaj go z oświadczeniami o archiwum aplikacji. Polecenie wypisuje `true`, gdy plik pasuje do jednego z nich. Powtórz je z plikiem `.js.cdx.json`, aby sprawdzić spis JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Oświadczenia istnieją dla wydań zbudowanych w publicznym repozytorium. Wydanie zbudowane gdzie indziej, na przykład w twoim własnym forku, zawiera pliki bez nich.
:::
