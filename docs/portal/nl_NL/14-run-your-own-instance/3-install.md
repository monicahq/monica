---
id: hosting.install
title: Monica installeren
description: Installeer een instantie van Monica met Docker Compose vanuit de gepubliceerde image, of vanuit de broncode op een server die je zelf beheert, en maak daarna het eerste account aan.
slug: monica-installeren
section: je-eigen-instantie-draaien
last_updated: 2026-12-27
---

# Monica installeren

Deze pagina brengt je van een lege server naar een instantie waarop je je kunt aanmelden. Ze laat drie manieren zien om daar te komen: met Docker Compose, vanuit de image die het project publiceert, vanuit de broncode, op een server die je zelf inricht, of via een hostingaanbieder.

*Voor serverbeheerders van een zelf gehoste instantie.*

## Kies een manier om te installeren

Al deze manieren geven je dezelfde Monica. Ze verschillen in wat je zelf moet onderhouden.

- **Docker Compose.** De image bevat PHP, de webserver en Monica zelf. Je schrijft twee bestanden en start vier containers. Kies dit als Docker al op je server draait, of als je PHP liever niet zelf installeert.
- **Vanuit de broncode.** Je installeert PHP, een webserver en een database, haalt daarna de code op en bouwt die. Kies dit als je al PHP-applicaties op de server draait en Monica ernaast wilt zetten.
- **Via een hostingaanbieder.** Sommige aanbieders bieden een kant-en-klare uitrol van Monica. Je schrijft de bestanden niet zelf, maar de aanbieder, niet het Monica-team, onderhoudt die opzet. Aanbieders die er een hebben:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) draait de Docker Compose-versie met database, wachtrijverwerker en planner, en geeft je een privé HTTPS-adres.

## Voordat je begint

Welke manier je ook kiest, je hebt drie dingen nodig.

- **Een adres dat via HTTPS wordt aangeboden.** Monica schrijft elke link met `https`, en passkeys werken alleen op een beveiligd adres. Deze pagina gebruikt `https://monica.example.com`. Gebruik overal je eigen adres waar je dit ziet.
- **Iets wat HTTPS beantwoordt voor dat adres.** Bij Docker Compose is dat een reverse proxy vóór de container. Vanuit de broncode is het je webserver, met een certificaat.
- **Een versleutelingssleutel.** Monica versleutelt er een deel van wat het opslaat mee. Genereer er nu een en bewaar hem:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Bewaar een kopie van de sleutel buiten de server. Raak je hem kwijt, dan kan wat Monica heeft versleuteld niet meer worden gelezen, en brengt geen back-up van de database dat terug. @doc(hosting.configuration) legt uit wat de sleutel beschermt.
:::

## Installeren met Docker Compose

Je hebt Docker met de Compose-plugin nodig op de server. Het project publiceert zijn image in het GitHub-containerregister, als `ghcr.io/monicahq/monica`. Deze pagina gebruikt het label `main-apache`, dat de huidige versie van Monica met de Apache-webserver bevat.

De instantie bestaat uit vier containers, allemaal beschreven in één bestand:

- `app` beantwoordt de browser. Bij het starten brengt het ook de database bij.
- `queue` doet het werk op de achtergrond, zoals het versturen van een e-mail.
- `cron` start het werk dat op vaste tijden draait, zoals herinneringen.
- `database` is een MySQL-server.

De eerste drie draaien dezelfde image en moeten dezelfde instellingen krijgen, vooral de sleutel hierboven. De onderstaande bestanden zorgen daarvoor.

::::steps
:::step title="Maak een map aan"
Maak op de server een map voor de instantie en werk vanuit die map.

```
mkdir monica
cd monica
```
:::

:::step title="Schrijf de instellingen"
Maak in die map een bestand met de naam `.env`. Zet je eigen sleutel, adres en databasewachtwoord erin. Kies een lang wachtwoord van letters en cijfers.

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

:::step title="Schrijf het Compose-bestand"
Maak ernaast een bestand met de naam `compose.yaml`.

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

:::step title="Start de instantie"
Start de containers en kijk daarna hoe de eerste de database voorbereidt.

```
docker compose up -d
docker compose logs -f app
```

De eerste start duurt een minuut of twee. Zodra het logboek laat zien dat Apache is gestart, druk je op Ctrl+C om het logboek te verlaten. De containers blijven draaien.
:::

:::step title="Zet HTTPS ervoor"
De container `app` luistert op poort 8080 van de server, alleen voor de server zelf. Richt je reverse proxy erop. Met Caddy, die het certificaat zelf ophaalt, is dit de hele configuratie:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Open `https://monica.example.com`. Je zou het aanmeldscherm van Monica moeten zien.

### Wat de twee bestanden bepalen

- **`MONICA_SELF_HOSTED=true`** haalt de limieten op kluizen, contacten en opslag weg. Zonder die instelling gelden voor elk account de limieten van het gratis pakket op monicahq.com.
- **`APP_TRUSTED_PROXIES=*`** laat Monica geloven wat de reverse proxy over elk verzoek zegt. Dat is hier veilig omdat de poort alleen voor de server zelf openstaat, zodat alleen jouw proxy de container kan bereiken. Open je de poort verder, geef dan in plaats daarvan het adres van je proxy op.
- **`QUEUE_CONNECTION=database`** geeft het werk op de achtergrond aan de container `queue`. Alleen de image zou dat werk doen terwijl mensen op hun scherm wachten.
- **Het volume `storage`** bevat de bestanden die mensen toevoegen en de sleutels die Monica voor zichzelf genereert. Het volume `database` bevat al het andere. Als je een van beide verwijdert, vernietig je gegevens.

:::warning
`docker compose down` laat je gegevens intact. `docker compose down --volumes` verwijdert beide volumes, en daarmee elk account op de instantie.
:::

Wijzig je een instelling in `.env`, voer dan opnieuw `docker compose up -d` uit. Compose maakt de containers opnieuw aan met de nieuwe waarden.

Om een opdracht van Monica uit te voeren, zoals die waarmee je een beheerder aanwijst, voer je hem uit in de container `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Als Monica niet naar zijn opslag kan schrijven

Monica draait in de container als de gebruiker `www-data`. Images die vóór 16 december 2026 zijn gepubliceerd, gebruikten een andere gebruiker, en de bestanden in het volume `storage` zijn nog steeds van die gebruiker. Na een update vanaf zo’n image start de container `app` steeds opnieuw, en het logboek meldt dat Monica niet naar zijn opslag kan schrijven.

Geef de bestanden aan de nieuwe gebruiker en start Monica daarna opnieuw:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Dit verandert van wie de bestanden zijn, niet wat erin staat. Doe hetzelfde nadat je een back-up van het volume hebt teruggezet die met een oudere image is gemaakt.

### Houd Monica geladen met FrankenPHP

De image `main-apache` start Monica voor elk verzoek opnieuw. Het project publiceert ook `main-octane-frankenphp`, dat Monica één keer start, in het geheugen houdt en elk verzoek daaruit beantwoordt. Kies die image als je de server dat herhaalde werk wilt besparen. Blijf bij `main-apache` als je geen reden hebt om te wisselen: beide draaien dezelfde Monica.

Deze image beantwoordt alleen de browser. De containers `queue` en `cron` houden de image `main-apache`. Geef in `compose.yaml` de nieuwe image aan `app` en noem de vorige in de twee andere:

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

Wijzig alleen de regels met `image` en laat de rest van het bestand zoals het is. Voer daarna `docker compose up -d` uit. Je gegevens blijven waar ze zijn en je kunt teruggaan door de vorige regels te herstellen.

## Installeren vanuit de broncode

### Wat de server nodig heeft

| Software | Versie | Waarvoor het dient |
| --- | --- | --- |
| PHP | 8.4 of later, met PHP-FPM | Draait Monica |
| Composer | 2 | Installeert de PHP-pakketten |
| Bun | De versie die onder `packageManager` in `package.json` staat | Bouwt de stijlen en scripts, één keer |
| Git | Een recente versie | Haalt de code op |
| Een webserver | nginx, Apache of Caddy | Beantwoordt HTTPS en geeft verzoeken door aan PHP |
| Een database | SQLite, MySQL, MariaDB of PostgreSQL | Bevat alles wat mensen vastleggen |

PHP heeft ook extensies nodig, waaronder `bcmath`, `curl`, `intl`, `mbstring` en `sodium`. Je hoeft die lijst niet met de hand na te lopen: een opdracht in de onderstaande stappen noemt de extensies die ontbreken. Composer controleert drie andere niet, die de gepubliceerde image wel meebrengt, dus installeer die ook: `gd`, `zip` en het PDO-stuurprogramma van je database (`pdo_sqlite`, `pdo_mysql` of `pdo_pgsql`). `php -m` toont wat je PHP heeft.

De stappen installeren Monica in `/var/www/monica` en gaan ervan uit dat de webserver draait als de gebruiker `www-data`. Pas beide aan je server aan.

::::steps
:::step title="Haal de code op"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Installeer de PHP-pakketten"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

De eerste opdracht toont wat je PHP mist. Installeer de ontbrekende extensies en voer daarna de tweede uit.
:::

:::step title="Schrijf de instellingen"
Kopieer het voorbeeldbestand en open daarna `.env` in een editor.

```
cp .env.example .env
```

Wijzig deze regels:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Laat `MONICA_SELF_HOSTED=true` staan zoals het voorbeeldbestand het heeft. Het haalt de limieten op kluizen, contacten en opslag weg.

Het voorbeeldbestand gebruikt SQLite, dat geen databaseserver nodig heeft. Wil je MySQL, MariaDB of PostgreSQL gebruiken, stel dan `DB_CONNECTION` in en vul de regels met `DB_` eronder in. @doc(hosting.configuration) noemt elke instelling.
:::

:::step title="Bouw de stijlen en scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Bereid de database en de applicatie voor"
Voer de twee helften van de installatieopdracht uit, in deze volgorde.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

De eerste koppelt de opslagmap, maakt de sleutels aan die de tokens van AI-assistenten ondertekenen en compileert de configuratie. De tweede maakt de tabellen aan en vult de referentiegegevens, zoals de categorieën van de marktplaats. Beide wachten tot een minuut op een database die nog opstart en maken het SQLite-bestand aan als dat er niet is.
:::

:::step title="Geef de bestanden aan de webserver"
De webserver moet in twee mappen kunnen schrijven, en in de databasemap als je SQLite gebruikt.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Voer vanaf nu elke opdracht `php artisan` uit als die gebruiker, met `sudo -u www-data` ervoor. Een opdracht die als een andere gebruiker is uitgevoerd, laat bestanden achter waarin de webserver niet kan schrijven.
:::
::::

:::note
Monica compileert haar configuratie. Voer elke keer dat je `.env` bewerkt opnieuw `sudo -u www-data php artisan monica:setup --build --force` uit, en start daarna de wachtrijverwerker opnieuw.
:::

### De webserver op Monica richten

De webserver moet de map `public` aanbieden, en geen andere, en elk verzoek dat geen bestand is doorsturen naar `index.php`. Voor nginx met PHP-FPM ziet een site er zo uit:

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

Het pad van de PHP-FPM-socket hangt van je systeem af. nginx en PHP accepteren standaard alleen kleine uploads, dus verhoog `client_max_body_size` in nginx, en `upload_max_filesize` en `post_max_size` in PHP, tot de grootte van de bestanden die mensen gaan toevoegen. Voeg daarna een certificaat toe, bijvoorbeeld met Certbot, zodat het adres via HTTPS antwoordt.

:::warning
Richt de webserver nooit op `/var/www/monica` zelf. Die map bevat `.env`, met je sleutel en je wachtwoorden, en de webserver zou het aan iedereen geven die erom vraagt.
:::

### Het werk op de achtergrond laten draaien

Twee dingen moeten naast de webserver draaien. Zonder die twee verlaat geen e-mail de server en wordt geen herinnering verstuurd.

**De wachtrijverwerker** is een proces dat nooit stopt. Laat je systeem hem in leven houden. Maak met systemd `/etc/systemd/system/monica-queue.service` aan:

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

Start hem daarna, nu en bij elke opstart:

```
systemctl enable --now monica-queue
```

**De planner** is een opdracht die cron elke minuut uitvoert. Open de crontab van de gebruiker van de webserver met `crontab -u www-data -e` en voeg deze regel toe:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Open `https://monica.example.com`. Je zou het aanmeldscherm van Monica moeten zien.

## Na de installatie

De instantie draait, en niemand heeft er nog een account.

::::steps
:::step title="Maak je account aan"
Open je instantie in een browser en registreer je. @doc(start.create-account) loopt je erdoorheen.
:::

:::step title="Bevestig je e-mailadres"
Monica mailt je een link om je adres te bevestigen. Een nieuwe instantie verstuurt geen e-mail: elke e-mail wordt naar het logboek geschreven. Lees de link daar en open hem in de browser waarin je je hebt geregistreerd.

Met Docker Compose:

```
docker compose logs queue app
```

Vanuit de broncode is het logboek het bestand `storage/logs/laravel.log`. Zoek de regel die begint met `Confirm my email address:`. De wachtrijverwerker schrijft die, dus hij verschijnt pas zodra de verwerker draait.
:::

:::step title="Wijs jezelf aan als beheerder"
Volg @doc(admin.first-administrator). Zet bij Docker Compose `docker compose exec app` voor de opdracht die daar staat.
:::
::::

Drie dingen zijn goed om te weten over een nieuwe instantie:

- **Iedereen die de instantie kan bereiken, kan zich registreren.** Registratie staat standaard open. Een beheerder sluit haar via de beheerruimte: zie @doc(admin.configuration).
- **Er wordt geen e-mail verstuurd** totdat je `MAIL_MAILER` en de bijbehorende instellingen instelt. Het onderdeel E-mail van @doc(hosting.configuration) noemt ze.
- **Sommige functies staan uit.** Functies die nog in ontwikkeling zijn, zitten achter functievlaggen, en op een nieuwe instantie staat elke vlag uit behalve één. @doc(admin.flags) laat zien hoe je ze inschakelt.

## Volgende stappen

- @doc(admin.first-administrator) om de beheerruimte te openen.
- @doc(hosting.configuration) voor elke instelling en haar standaardwaarde.
- @doc(admin.flags) om de functies in te schakelen die nog in ontwikkeling zijn.

## Een release-archief controleren

Elke release op GitHub bevat één archief en twee inventarissen. `monica-v1.2.3.tar.bz2` is de applicatie. `monica-v1.2.3.php.cdx.json` en `monica-v1.2.3.js.cdx.json` noemen de PHP-pakketten en de JavaScript-pakketten die in de applicatie zijn opgenomen, met hun versies en licenties. Beide inventarissen hebben het CycloneDX-formaat, dat beveiligingstools kunnen lezen.

Het archief wordt gedekt door een ondertekende verklaring van GitHub. Daarin staat welke repository en welke workflow het bestand hebben gebouwd, zodat je een echte release kunt onderscheiden van een gewijzigde kopie. Elke inventaris zit in een ondertekende verklaring over het applicatiearchief. Je controleert die met de [GitHub CLI](https://cli.github.com). Vervang `v1.2.3` door de release die je hebt gedownload.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Elke opdracht meldt dat het bestand geverifieerd is, en mislukt als dat niet zo is. Een mislukking betekent dat het bestand niet door de release is gebouwd, dus installeer het niet.

Om te controleren dat een inventaris degene is die de release heeft gebouwd, vergelijk je hem met de verklaringen over het applicatiearchief. De opdracht geeft `true` terug als het bestand met een ervan overeenkomt. Herhaal haar met het bestand `.js.cdx.json` voor de JavaScript-inventaris.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
De verklaringen bestaan voor releases die in de openbare repository zijn gebouwd. Een release die elders is gebouwd, bijvoorbeeld in je eigen fork, bevat de bestanden zonder die verklaringen.
:::
