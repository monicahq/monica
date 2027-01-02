---
id: hosting.install
title: Installér Monica
description: Installér en instans af Monica med Docker Compose fra det udgivne billede eller fra kildekoden på en server, du selv administrerer, og opret derefter den første konto.
slug: installer-monica
section: kor-din-egen-instans
last_updated: 2026-12-27
---

# Installér Monica

Denne side fører dig fra en tom server til en instans, du kan logge ind på. Den viser tre veje: med Docker Compose, fra det billede, projektet udgiver, fra kildekoden, på en server, du selv sætter op, eller gennem en hostingudbyder.

*Til driftsansvarlige for en selvhostet instans.*

## Vælg en måde at installere på

Alle giver dig den samme Monica. De adskiller sig i det, du selv skal passe.

- **Docker Compose.** Billedet indeholder PHP, webserveren og selve Monica. Du skriver to filer og starter fire containere. Vælg den, hvis Docker allerede kører på din server, eller hvis du helst ikke vil installere PHP selv.
- **Fra kildekoden.** Du installerer PHP, en webserver og en database, henter derefter koden og bygger den. Vælg den, hvis du allerede kører PHP-applikationer på serveren og vil have Monica ved siden af dem.
- **Fra en hostingudbyder.** Nogle udbydere tilbyder en færdig udrulning af Monica. Du skriver ikke selv filerne, men det er udbyderen, ikke Monica-teamet, der vedligeholder den opsætning. Udbydere, der tilbyder en:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) kører Docker Compose-versionen med sin database, kø-worker og skemalægger og giver dig en privat HTTPS-adresse.
  - [Pethost](https://pethost.dev/templates/monica/) kører Monica med PostgreSQL, en kø-worker og en skemalægger. Den opretter din administratorkonto, før instansen starter, og holder offentlig registrering lukket.

## Før du begynder

Uanset hvilken vej du vælger, har du brug for tre ting.

- **En adresse, der serveres over HTTPS.** Monica skriver alle sine links med `https`, og adgangsnøgler virker kun på en sikker adresse. Denne side bruger `https://monica.example.com`. Brug din egen adresse overalt, hvor du ser den.
- **Noget, der svarer på HTTPS for den adresse.** Med Docker Compose er det en reverse proxy foran containeren. Fra kildekoden er det din webserver med et certifikat.
- **En krypteringsnøgle.** Monica krypterer en del af det, den gemmer, med den. Generér en nu, og gem den:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Opbevar en kopi af nøglen uden for serveren. Hvis du mister den, kan det, Monica har krypteret, ikke længere læses, og ingen sikkerhedskopi af databasen får det tilbage. @doc(hosting.configuration) siger, hvad nøglen beskytter.
:::

## Installér med Docker Compose

Du har brug for Docker med Compose-pluginet på serveren. Projektet udgiver sit billede i GitHubs containerregister som `ghcr.io/monicahq/monica`. Denne side bruger mærket `main-apache`, som rummer den aktuelle version af Monica med webserveren Apache.

Instansen består af fire containere, alle beskrevet i én fil:

- `app` svarer browseren. Når den starter, bringer den også databasen ajour.
- `queue` udfører arbejdet i baggrunden, for eksempel at sende en e-mail.
- `cron` starter det arbejde, der kører på bestemte tidspunkter, for eksempel påmindelser.
- `database` er en MySQL-server.

De første tre kører det samme billede og skal have de samme indstillinger, først og fremmest nøglen. Filerne nedenfor sørger for det.

::::steps
:::step title="Opret en mappe"
Opret en mappe til instansen på serveren, og arbejd herfra.

```
mkdir monica
cd monica
```
:::

:::step title="Skriv indstillingerne"
Opret en fil, der hedder `.env`, i den mappe. Skriv din egen nøgle, adresse og databaseadgangskode i den. Vælg en lang adgangskode af bogstaver og cifre.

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

:::step title="Skriv Compose-filen"
Opret en fil, der hedder `compose.yaml`, ved siden af den.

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

:::step title="Start instansen"
Start containerne, og se derefter den første gøre databasen klar.

```
docker compose up -d
docker compose logs -f app
```

Den første start tager et minut eller to. Når loggen viser, at Apache er startet, kan du trykke Ctrl+C for at forlade loggen. Containerne bliver ved med at køre.
:::

:::step title="Sæt HTTPS foran"
Containeren `app` lytter på port 8080 på serveren, kun for serveren selv. Peg din reverse proxy på den. Med Caddy, som selv henter certifikatet, er hele konfigurationen:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Åbn `https://monica.example.com`. Du skulle gerne se Monicas loginskærm.

### Hvad de to filer afgør

- **`MONICA_SELF_HOSTED=true`** fjerner grænserne for bokse, kontakter og lagerplads. Uden den gælder den gratis plans grænser på monicahq.com for hver konto.
- **`APP_TRUSTED_PROXIES=*`** fortæller Monica, at den skal stole på det, reverse proxyen siger om hver forespørgsel. Det er sikkert her, fordi porten kun er åben for serveren selv, så kun din proxy kan nå containeren. Hvis du åbner porten bredere, skal du angive din proxys adresse i stedet.
- **`QUEUE_CONNECTION=database`** overlader arbejdet i baggrunden til containeren `queue`. Billedet alene ville udføre det arbejde, mens folk venter foran deres skærm.
- **Volumenet `storage`** rummer de filer, folk vedhæfter, og de nøgler, Monica genererer til sig selv. Volumenet `database` rummer alt andet. At fjerne et af dem ødelægger data.

:::warning
`docker compose down` bevarer dine data. `docker compose down --volumes` sletter begge volumener og med dem hver konto på instansen.
:::

Når du ændrer en indstilling i `.env`, skal du køre `docker compose up -d` igen. Compose genskaber containerne med de nye værdier.

For at køre en kommando fra Monica, for eksempel den, der udpeger en administrator, skal du køre den i containeren `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Hvis Monica ikke kan skrive til sit lager

Monica kører som brugeren `www-data` inde i containeren. Billeder udgivet før 16. december 2026 brugte en anden bruger, og filerne i volumenet `storage` tilhører stadig den. Efter en opdatering fra sådan et billede genstarter containeren `app` igen og igen, og dens log siger, at Monica ikke kan skrive til sit lager.

Giv filerne til den nye bruger, og start derefter Monica igen:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Det ændrer, hvem der ejer filerne, ikke hvad der står i dem. Gør det samme, når du har gendannet en sikkerhedskopi af volumenet, der er lavet med et ældre billede.

### Hold Monica indlæst med FrankenPHP

Billedet `main-apache` starter Monica forfra ved hver forespørgsel. Projektet udgiver også `main-octane-frankenphp`, som starter Monica én gang, holder den i hukommelsen og besvarer hver forespørgsel derfra. Vælg det, hvis du vil skåne serveren for det gentagne arbejde. Bliv ved `main-apache`, hvis du ikke har nogen grund til at skifte: begge kører den samme Monica.

Dette billede besvarer kun browseren og intet andet. Containerne `queue` og `cron` beholder billedet `main-apache`. Giv i `compose.yaml` det nye billede til `app`, og nævn det tidligere i de to andre:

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

Ændr kun linjerne med `image`, og lad resten af filen stå, som den er. Kør derefter `docker compose up -d`. Dine data bliver, hvor de er, og du kan gå tilbage ved at genskabe de tidligere linjer.

## Installér fra kildekoden

### Hvad serveren har brug for

| Software | Version | Hvad den bruges til |
| --- | --- | --- |
| PHP | 8.4 eller nyere, med PHP-FPM | Kører Monica |
| Composer | 2 | Installerer PHP-pakkerne |
| Bun | Den version, der står under `packageManager` i `package.json` | Bygger stilarterne og scripts, én gang |
| Git | Enhver nyere version | Henter koden |
| En webserver | nginx, Apache eller Caddy | Svarer på HTTPS og giver forespørgsler videre til PHP |
| En database | SQLite, MySQL, MariaDB eller PostgreSQL | Rummer alt, folk registrerer |

PHP har også brug for udvidelser, blandt dem `bcmath`, `curl`, `intl`, `mbstring` og `sodium`. Du behøver ikke gennemgå den liste i hånden: en kommando i trinnene nedenfor nævner dem, der mangler. Composer kontrollerer ikke tre andre, som det udgivne billede indeholder, så installér dem også: `gd`, `zip` og PDO-driveren til din database (`pdo_sqlite`, `pdo_mysql` eller `pdo_pgsql`). `php -m` viser, hvad din PHP har.

Trinnene installerer Monica i `/var/www/monica` og forudsætter, at webserveren kører som brugeren `www-data`. Tilpas begge dele til din server.

::::steps
:::step title="Hent koden"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Installér PHP-pakkerne"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Den første kommando viser, hvad din PHP mangler. Installér de manglende udvidelser, og kør derefter den anden.
:::

:::step title="Skriv indstillingerne"
Kopiér eksempelfilen, og åbn derefter `.env` i en editor.

```
cp .env.example .env
```

Ændr disse linjer:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Lad `MONICA_SELF_HOSTED=true` stå, som eksempelfilen har den. Den fjerner grænserne for bokse, kontakter og lagerplads.

Eksempelfilen bruger SQLite, som ikke kræver en databaseserver. For at bruge MySQL, MariaDB eller PostgreSQL skal du sætte `DB_CONNECTION` og udfylde linjerne med `DB_` under den. @doc(hosting.configuration) viser alle indstillinger.
:::

:::step title="Byg stilarterne og scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Gør databasen og applikationen klar"
Kør de to halvdele af opsætningskommandoen i denne rækkefølge.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Den første linker lagermappen, opretter de nøgler, der signerer AI-assistenters tokens, og kompilerer konfigurationen. Den anden opretter tabellerne og udfylder referencedataene, for eksempel kategorierne på markedspladsen. Begge venter op til et minut på en database, der stadig starter, og opretter SQLite-filen, hvis der ikke er nogen.
:::

:::step title="Giv filerne til webserveren"
Webserveren skal kunne skrive i to mapper og i databasemappen, hvis du bruger SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Fra nu af skal du køre hver `php artisan`-kommando som den bruger, med `sudo -u www-data` foran. En kommando, der køres som en anden bruger, efterlader filer, webserveren ikke kan skrive i.
:::
::::

:::note
Monica kompilerer sin konfiguration. Hver gang du redigerer `.env`, skal du køre `sudo -u www-data php artisan monica:setup --build --force` igen og derefter genstarte kø-workeren.
:::

### Peg webserveren på Monica

Webserveren skal servere mappen `public` og ingen anden og sende alle forespørgsler, der ikke er en fil, til `index.php`. For nginx med PHP-FPM ser et websted sådan ud:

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

PHP-FPM-socketens sti afhænger af dit system. nginx og PHP accepterer som standard kun små uploads, så hæv `client_max_body_size` i nginx og `upload_max_filesize` og `post_max_size` i PHP til størrelsen på de filer, folk vil vedhæfte. Tilføj derefter et certifikat, for eksempel med Certbot, så adressen svarer over HTTPS.

:::warning
Peg aldrig webserveren på selve `/var/www/monica`. Den mappe rummer `.env` med din nøgle og dine adgangskoder, og webserveren ville give den til enhver, der beder om den.
:::

### Hold arbejdet i baggrunden i gang

To ting skal køre ved siden af webserveren. Uden dem forlader ingen e-mail serveren, og ingen påmindelse bliver sendt.

**Kø-workeren** er en proces, der aldrig stopper. Lad dit system holde den i live. Med systemd skal du oprette `/etc/systemd/system/monica-queue.service`:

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

Start den derefter, nu og ved hver opstart:

```
systemctl enable --now monica-queue
```

**Skemalæggeren** er en kommando, som cron kører hvert minut. Åbn crontab for webserverens bruger med `crontab -u www-data -e`, og tilføj denne linje:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Åbn `https://monica.example.com`. Du skulle gerne se Monicas loginskærm.

## Efter installationen

Hvis din hostingudbyder allerede har oprettet din administratorkonto, skal du logge ind med den e-mailadresse og adgangskode, du valgte under opsætningen. Spring de tre trin nedenfor over.

Hvis ingen har en konto endnu, skal du følge disse trin for at oprette den første administrator.

::::steps
:::step title="Opret din konto"
Åbn din instans i en browser, og tilmeld dig. @doc(start.create-account) fører dig igennem det.
:::

:::step title="Bekræft din e-mailadresse"
Monica sender dig et link på e-mail for at bekræfte din adresse. En ny instans sender ingen e-mail: den skriver hver e-mail i sin log. Læs linket dér, og åbn det i den browser, du tilmeldte dig i.

Med Docker Compose:

```
docker compose logs queue app
```

Fra kildekoden er loggen filen `storage/logs/laravel.log`. Led efter den linje, der begynder med `Confirm my email address:`. Kø-workeren skriver den, så den vises først, når workeren kører.
:::

:::step title="Udpeg dig selv som administrator"
Følg @doc(admin.first-administrator). Med Docker Compose skal du sætte `docker compose exec app` foran den kommando, den giver.
:::
::::

Disse standardværdier gælder, når du installerer Monica selv. Din hostingudbyder kan ændre dem.

- **Enhver, der kan nå den, kan tilmelde sig.** Registrering er åben som standard. En administrator lukker den fra administratorområdet: se @doc(admin.configuration).
- **Den sender ingen e-mail**, før du angiver `MAIL_MAILER` og de indstillinger, der hører til. Afsnittet E-mail i @doc(hosting.configuration) opregner dem.
- **Nogle funktioner er slået fra.** Dem, der stadig er under udvikling, ligger bag flag, og hvert flag undtagen ét er slået fra på en ny instans. @doc(admin.flags) viser, hvordan du slår dem til.

## Næste skridt

- @doc(admin.first-administrator) for at åbne administratorområdet.
- @doc(hosting.configuration) for hver indstilling og dens standardværdi.
- @doc(admin.flags) for at slå de funktioner til, der stadig er under udvikling.

## Kontrollér et versionsarkiv

Hver version på GitHub indeholder ét arkiv og to fortegnelser. `monica-v1.2.3.tar.bz2` er applikationen. `monica-v1.2.3.php.cdx.json` og `monica-v1.2.3.js.cdx.json` opregner de PHP-pakker og JavaScript-pakker, der indgår i applikationen, med deres versioner og licenser. Begge fortegnelser har formatet CycloneDX, som sikkerhedsværktøjer kan læse.

Arkivet er dækket af en underskrevet erklæring fra GitHub. Den angiver, hvilket repository og hvilken workflow der har bygget filen, så du kan skelne en ægte version fra en kopi, som nogen har ændret. Hver fortegnelse ligger i en underskrevet erklæring om applikationens arkiv. Du kontrollerer den med [GitHub CLI](https://cli.github.com). Erstat `v1.2.3` med den version, du har hentet.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Hver kommando skriver, at filen er bekræftet, og fejler, hvis den ikke er det. En fejl betyder, at filen ikke er den, som versionen har bygget, så installér den ikke.

For at kontrollere, at en fortegnelse er den, som versionen har bygget, skal du sammenligne den med erklæringerne om applikationens arkiv. Kommandoen skriver `true`, når filen svarer til en af dem. Gentag den med filen `.js.cdx.json` for JavaScript-fortegnelsen.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Erklæringerne findes for versioner, der er bygget i det offentlige repository. En version, der er bygget andre steder, for eksempel i din egen fork, indeholder filerne uden dem.
:::
