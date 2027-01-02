---
id: hosting.install
title: Monica installieren
description: Installieren Sie eine Monica-Instanz mit Docker Compose aus dem veröffentlichten Image oder aus dem Quellcode auf einem Server, den Sie selbst verwalten, und erstellen Sie dann das erste Konto.
slug: monica-installieren
section: eigene-instanz-betreiben
last_updated: 2026-12-27
---

# Monica installieren

Diese Seite führt Sie von einem leeren Server zu einer Instanz, bei der Sie sich anmelden können. Sie zeigt drei Wege dorthin: mit Docker Compose aus dem Image, das das Projekt veröffentlicht, aus dem Quellcode auf einem Server, den Sie selbst einrichten, oder über einen Hosting-Anbieter.

*Für Betreiber einer selbst gehosteten Instanz.*

## Einen Installationsweg wählen

Alle führen zum selben Monica. Sie unterscheiden sich darin, worum Sie sich kümmern müssen.

- **Docker Compose.** Das Image enthält PHP, den Webserver und Monica selbst. Sie schreiben zwei Dateien und starten vier Container. Wählen Sie es, wenn auf Ihrem Server bereits Docker läuft oder wenn Sie PHP lieber nicht selbst installieren möchten.
- **Aus dem Quellcode.** Sie installieren PHP, einen Webserver und eine Datenbank, holen dann den Code und bauen ihn. Wählen Sie es, wenn Sie auf dem Server bereits PHP-Anwendungen betreiben und Monica daneben haben möchten.
- **Über einen Hosting-Anbieter.** Manche Anbieter bieten eine fertige Bereitstellung von Monica an. Sie schreiben die Dateien nicht selbst, aber der Anbieter, nicht das Monica-Team, pflegt diese Einrichtung. Anbieter, die eine anbieten:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) betreibt die Docker-Compose-Variante mit Datenbank, Queue-Worker und Scheduler und gibt Ihnen eine private HTTPS-Adresse.
  - [Pethost](https://pethost.dev/templates/monica/) betreibt Monica mit PostgreSQL, einem Queue-Worker und einem Scheduler. Es erstellt Ihr Administratorkonto, bevor die Instanz startet, und hält die öffentliche Registrierung geschlossen.

## Bevor Sie beginnen

Welchen Weg Sie auch wählen, Sie brauchen drei Dinge.

- **Eine Adresse, die über HTTPS ausgeliefert wird.** Monica schreibt jeden seiner Links mit `https`, und Passkeys funktionieren nur auf einer sicheren Adresse. Diese Seite verwendet `https://monica.example.com`. Setzen Sie überall dort, wo Sie sie sehen, Ihre eigene Adresse ein.
- **Etwas, das für diese Adresse HTTPS beantwortet.** Mit Docker Compose ist das ein Reverse-Proxy vor dem Container. Aus dem Quellcode ist es Ihr Webserver mit einem Zertifikat.
- **Ein Verschlüsselungsschlüssel.** Monica verschlüsselt damit einen Teil dessen, was es speichert. Erzeugen Sie jetzt einen und bewahren Sie ihn auf:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Bewahren Sie eine Kopie des Schlüssels außerhalb des Servers auf. Wenn Sie ihn verlieren, lässt sich nicht mehr lesen, was Monica verschlüsselt hat, und kein Backup der Datenbank bringt es zurück. @doc(hosting.configuration) sagt, was der Schlüssel schützt.
:::

## Mit Docker Compose installieren

Sie brauchen Docker mit dem Compose-Plugin auf dem Server. Das Projekt veröffentlicht sein Image in der GitHub Container Registry als `ghcr.io/monicahq/monica`. Diese Seite verwendet das Label `main-apache`, das die aktuelle Version von Monica mit dem Apache-Webserver enthält.

Die Instanz besteht aus vier Containern, alle in einer Datei beschrieben:

- `app` antwortet dem Browser. Beim Start bringt er auch die Datenbank auf den neuesten Stand.
- `queue` erledigt die Hintergrundarbeit, etwa das Senden einer E-Mail.
- `cron` startet die Arbeit, die zu festgelegten Zeiten läuft, etwa Erinnerungen.
- `database` ist ein MySQL-Server.

Die ersten drei führen dasselbe Image aus und müssen dieselben Einstellungen erhalten, vor allem den Schlüssel von oben. Die folgenden Dateien sorgen dafür.

::::steps
:::step title="Einen Ordner erstellen"
Erstellen Sie auf dem Server einen Ordner für die Instanz und arbeiten Sie von dort aus.

```
mkdir monica
cd monica
```
:::

:::step title="Die Einstellungen schreiben"
Erstellen Sie in diesem Ordner eine Datei namens `.env`. Tragen Sie Ihren eigenen Schlüssel, Ihre Adresse und Ihr Datenbankpasswort ein. Wählen Sie ein langes Passwort aus Buchstaben und Ziffern.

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

:::step title="Die Compose-Datei schreiben"
Erstellen Sie daneben eine Datei namens `compose.yaml`.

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

:::step title="Die Instanz starten"
Starten Sie die Container und sehen Sie dann zu, wie der erste die Datenbank vorbereitet.

```
docker compose up -d
docker compose logs -f app
```

Der erste Start dauert ein bis zwei Minuten. Wenn das Log zeigt, dass Apache gestartet ist, drücken Sie Strg+C, um das Log zu verlassen. Die Container laufen weiter.
:::

:::step title="HTTPS davorsetzen"
Der Container `app` lauscht auf Port 8080 des Servers, nur für den Server selbst. Richten Sie Ihren Reverse-Proxy darauf aus. Mit Caddy, der das Zertifikat selbst besorgt, lautet die gesamte Konfiguration:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Öffnen Sie `https://monica.example.com`. Sie sollten den Anmeldebildschirm von Monica sehen.

### Was die beiden Dateien festlegen

- **`MONICA_SELF_HOSTED=true`** hebt die Grenzen für Tresore, Kontakte und Speicher auf. Ohne sie gelten für jedes Konto die Grenzen des kostenlosen Tarifs auf monicahq.com.
- **`APP_TRUSTED_PROXIES=*`** sagt Monica, dass es glauben soll, was der Reverse-Proxy über jede Anfrage sagt. Das ist hier sicher, weil der Port nur für den Server selbst offen ist und deshalb nur Ihr Proxy den Container erreichen kann. Wenn Sie den Port weiter öffnen, geben Sie stattdessen die Adresse Ihres Proxys an.
- **`QUEUE_CONNECTION=database`** übergibt die Hintergrundarbeit an den Container `queue`. Das Image allein würde diese Arbeit erledigen, während Menschen auf ihrem Bildschirm warten.
- **Das Volume `storage`** enthält die Dateien, die Menschen anhängen, und die Schlüssel, die Monica für sich selbst erzeugt. Das Volume `database` enthält alles andere. Wer eines von beiden entfernt, zerstört Daten.

:::warning
`docker compose down` behält Ihre Daten. `docker compose down --volumes` löscht beide Volumes und mit ihnen jedes Konto der Instanz.
:::

Wenn Sie eine Einstellung in `.env` ändern, führen Sie erneut `docker compose up -d` aus. Compose erstellt die Container mit den neuen Werten neu.

Um einen Befehl von Monica auszuführen, etwa den, der einen Administrator bestimmt, führen Sie ihn im Container `app` aus:

```
docker compose exec app php artisan monica:list-flags
```

### Wenn Monica nicht in seinen Speicher schreiben kann

Monica läuft im Container als Benutzer `www-data`. Images, die vor dem 16. Dezember 2026 veröffentlicht wurden, verwendeten einen anderen Benutzer, und die Dateien im Volume `storage` gehören noch diesem. Nach einer Aktualisierung von einem solchen Image startet der Container `app` immer wieder neu, und sein Log meldet, dass Monica nicht in seinen Speicher schreiben kann.

Übertragen Sie die Dateien dem neuen Benutzer und starten Sie Monica dann erneut:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Das ändert, wem die Dateien gehören, nicht ihren Inhalt. Gehen Sie genauso vor, nachdem Sie eine Sicherung des Volumes wiederhergestellt haben, die mit einem älteren Image erstellt wurde.

### Monica mit FrankenPHP geladen halten

Das Image `main-apache` startet Monica bei jeder Anfrage neu. Das Projekt veröffentlicht außerdem `main-octane-frankenphp`, das Monica einmal startet, im Speicher hält und jede Anfrage von dort beantwortet. Wählen Sie es, wenn Sie dem Server diese wiederholte Arbeit ersparen möchten. Bleiben Sie bei `main-apache`, wenn Sie keinen Grund zum Wechseln haben: Beide führen dasselbe Monica aus.

Dieses Image beantwortet nur den Browser und sonst nichts. Die Container `queue` und `cron` behalten das Image `main-apache`. Geben Sie in `compose.yaml` das neue Image an `app`, und nennen Sie in den beiden anderen das bisherige:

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

Ändern Sie nur die `image`-Zeilen und lassen Sie den Rest der Datei, wie er ist. Führen Sie dann `docker compose up -d` aus. Ihre Daten bleiben, wo sie sind, und Sie können zurückwechseln, indem Sie die bisherigen Zeilen wiederherstellen.

## Aus dem Quellcode installieren

### Was der Server braucht

| Software | Version | Wofür |
| --- | --- | --- |
| PHP | 8.4 oder neuer, mit PHP-FPM | Führt Monica aus |
| Composer | 2 | Installiert die PHP-Pakete |
| Bun | Die Version, die unter `packageManager` in `package.json` steht | Baut einmalig die Styles und Skripte |
| Git | Jede aktuelle Version | Holt den Code |
| Ein Webserver | nginx, Apache oder Caddy | Beantwortet HTTPS und reicht Anfragen an PHP weiter |
| Eine Datenbank | SQLite, MySQL, MariaDB oder PostgreSQL | Enthält alles, was Menschen festhalten |

PHP braucht außerdem Erweiterungen, darunter `bcmath`, `curl`, `intl`, `mbstring` und `sodium`. Sie müssen diese Liste nicht von Hand prüfen: Ein Befehl in den folgenden Schritten nennt die fehlenden. Drei weitere prüft Composer nicht, die das veröffentlichte Image enthält, installieren Sie also auch diese: `gd`, `zip` und den PDO-Treiber Ihrer Datenbank (`pdo_sqlite`, `pdo_mysql` oder `pdo_pgsql`). `php -m` listet auf, was Ihr PHP hat.

Die Schritte installieren Monica in `/var/www/monica` und nehmen an, dass der Webserver als Benutzer `www-data` läuft. Passen Sie beides an Ihren Server an.

::::steps
:::step title="Den Code holen"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Die PHP-Pakete installieren"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Der erste Befehl listet auf, was Ihrem PHP fehlt. Installieren Sie die fehlenden Erweiterungen und führen Sie dann den zweiten aus.
:::

:::step title="Die Einstellungen schreiben"
Kopieren Sie die Beispieldatei und öffnen Sie dann `.env` in einem Editor.

```
cp .env.example .env
```

Ändern Sie diese Zeilen:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Lassen Sie `MONICA_SELF_HOSTED=true` so, wie die Beispieldatei es hat. Es hebt die Grenzen für Tresore, Kontakte und Speicher auf.

Die Beispieldatei verwendet SQLite, das keinen Datenbankserver braucht. Um MySQL, MariaDB oder PostgreSQL zu verwenden, setzen Sie `DB_CONNECTION` und füllen die darunterstehenden `DB_`-Zeilen aus. @doc(hosting.configuration) listet jede Einstellung auf.
:::

:::step title="Die Styles und Skripte bauen"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Die Datenbank und die Anwendung vorbereiten"
Führen Sie die beiden Hälften des Setup-Befehls in dieser Reihenfolge aus.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Der erste verknüpft den Speicherordner, erzeugt die Schlüssel, die die Token der KI-Assistenten signieren, und kompiliert die Konfiguration. Der zweite erstellt die Tabellen und füllt die Referenzdaten, etwa die Kategorien des Marktplatzes. Beide warten bis zu einer Minute auf eine Datenbank, die noch startet, und erstellen die SQLite-Datei, wenn es keine gibt.
:::

:::step title="Dem Webserver die Dateien übergeben"
Der Webserver muss in zwei Ordnern schreiben können, und im Ordner der Datenbank, wenn Sie SQLite verwenden.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Führen Sie von nun an jeden Befehl `php artisan` als dieser Benutzer aus, mit `sudo -u www-data` davor. Ein Befehl, der als anderer Benutzer läuft, hinterlässt Dateien, in die der Webserver nicht schreiben kann.
:::
::::

:::note
Monica kompiliert seine Konfiguration. Führen Sie jedes Mal, wenn Sie `.env` bearbeiten, erneut `sudo -u www-data php artisan monica:setup --build --force` aus und starten Sie dann den Queue-Worker neu.
:::

### Den Webserver auf Monica ausrichten

Der Webserver muss den Ordner `public` ausliefern, und keinen anderen, und jede Anfrage, die keine Datei ist, an `index.php` senden. Für nginx mit PHP-FPM sieht eine Site so aus:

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

Der Pfad des PHP-FPM-Sockets hängt von Ihrem System ab. nginx und PHP akzeptieren standardmäßig nur kleine Uploads. Erhöhen Sie deshalb `client_max_body_size` in nginx sowie `upload_max_filesize` und `post_max_size` in PHP auf die Größe der Dateien, die Menschen anhängen werden. Fügen Sie dann ein Zertifikat hinzu, zum Beispiel mit Certbot, damit die Adresse über HTTPS antwortet.

:::warning
Richten Sie den Webserver niemals auf `/var/www/monica` selbst. Dieser Ordner enthält `.env` mit Ihrem Schlüssel und Ihren Passwörtern, und der Webserver würde sie jedem aushändigen, der danach fragt.
:::

### Die Hintergrundarbeit am Laufen halten

Zwei Dinge müssen neben dem Webserver laufen. Ohne sie verlässt keine E-Mail den Server, und keine Erinnerung wird gesendet.

**Der Queue-Worker** ist ein Prozess, der nie anhält. Lassen Sie Ihr System ihn am Leben halten. Mit systemd erstellen Sie `/etc/systemd/system/monica-queue.service`:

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

Starten Sie ihn dann, jetzt und bei jedem Systemstart:

```
systemctl enable --now monica-queue
```

**Der Scheduler** ist ein Befehl, den cron jede Minute ausführt. Öffnen Sie die Crontab des Webserver-Benutzers mit `crontab -u www-data -e` und fügen Sie diese Zeile hinzu:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Öffnen Sie `https://monica.example.com`. Sie sollten den Anmeldebildschirm von Monica sehen.

## Nach der Installation

Wenn Ihr Hosting-Anbieter Ihr Administratorkonto bereits erstellt hat, melden Sie sich mit der E-Mail-Adresse und dem Passwort an, die Sie bei der Einrichtung gewählt haben. Überspringen Sie die drei folgenden Schritte.

Wenn noch niemand ein Konto hat, erstellen Sie mit diesen Schritten den ersten Administrator.

::::steps
:::step title="Ihr Konto erstellen"
Öffnen Sie Ihre Instanz in einem Browser und registrieren Sie sich. @doc(start.create-account) führt Sie dadurch.
:::

:::step title="Ihre E-Mail-Adresse bestätigen"
Monica sendet Ihnen einen Link, um Ihre Adresse zu bestätigen. Eine neue Instanz sendet keine E-Mails: Sie schreibt jede in ihr Log. Lesen Sie den Link dort und öffnen Sie ihn in dem Browser, in dem Sie sich registriert haben.

Mit Docker Compose:

```
docker compose logs queue app
```

Aus dem Quellcode ist das Log die Datei `storage/logs/laravel.log`. Suchen Sie die Zeile, die mit `Confirm my email address:` beginnt. Der Queue-Worker schreibt sie, sie erscheint also erst, sobald der Worker läuft.
:::

:::step title="Sich zum Administrator machen"
Folgen Sie @doc(admin.first-administrator). Mit Docker Compose setzen Sie `docker compose exec app` vor den Befehl, den die Seite nennt.
:::
::::

Diese Standardwerte gelten, wenn Sie Monica selbst installieren. Ihr Hosting-Anbieter kann sie ändern.

- **Jeder, der die Instanz erreicht, kann sich registrieren.** Die Registrierung ist standardmäßig offen. Ein Administrator schließt sie im Verwaltungsbereich: siehe @doc(admin.configuration).
- **Sie sendet keine E-Mails**, bis Sie `MAIL_MAILER` und die dazugehörigen Einstellungen setzen. Der Teil E-Mail von @doc(hosting.configuration) listet sie auf.
- **Manche Funktionen sind ausgeschaltet.** Was noch entsteht, steht hinter Funktionsschaltern, und jeder Funktionsschalter bis auf einen ist auf einer neuen Instanz aus. @doc(admin.flags) zeigt, wie Sie sie einschalten.

## Nächste Schritte

- @doc(admin.first-administrator), um den Verwaltungsbereich zu öffnen.
- @doc(hosting.configuration) für jede Einstellung und ihren Standardwert.
- @doc(admin.flags), um die Funktionen einzuschalten, die noch entstehen.

## Archiv einer Version prüfen

Jede Version auf GitHub enthält ein Archiv und zwei Inventare. `monica-v1.2.3.tar.bz2` ist die Anwendung. `monica-v1.2.3.php.cdx.json` und `monica-v1.2.3.js.cdx.json` listen die PHP-Pakete und die JavaScript-Pakete auf, die in die Anwendung eingegangen sind, mit ihren Versionen und Lizenzen. Beide Inventare liegen im Format CycloneDX vor, das Sicherheitswerkzeuge lesen können.

Das Archiv ist durch eine signierte Erklärung von GitHub abgesichert. Sie nennt, welches Repository und welcher Workflow die Datei gebaut haben, sodass Sie eine echte Version von einer veränderten Kopie unterscheiden können. Jedes Inventar steckt in einer signierten Erklärung zum Archiv der Anwendung. Sie prüfen es mit der [GitHub CLI](https://cli.github.com). Ersetzen Sie `v1.2.3` durch die Version, die Sie heruntergeladen haben.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Jeder Befehl gibt aus, dass die Datei verifiziert ist, und schlägt fehl, wenn sie es nicht ist. Ein Fehlschlag bedeutet, dass die Datei nicht die ist, die die Version gebaut hat. Installieren Sie sie dann nicht.

Um zu prüfen, dass ein Inventar das ist, das die Version gebaut hat, vergleichen Sie es mit den Erklärungen zum Archiv der Anwendung. Der Befehl gibt `true` aus, wenn die Datei zu einer von ihnen passt. Wiederholen Sie ihn mit der Datei `.js.cdx.json` für das JavaScript-Inventar.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Die Erklärungen gibt es für Versionen, die im öffentlichen Repository gebaut wurden. Eine Version, die anderswo gebaut wurde, etwa in Ihrem eigenen Fork, enthält die Dateien ohne sie.
:::
