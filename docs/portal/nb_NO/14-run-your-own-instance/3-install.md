---
id: hosting.install
title: Installer Monica
description: Installer en instans av Monica med Docker Compose fra det publiserte imaget, eller fra kildene på en server du administrerer, og opprett deretter den første kontoen.
slug: installer-monica
section: kjor-din-egen-instans
last_updated: 2026-12-27
---

# Installer Monica

Denne siden tar deg fra en tom server til en instans du kan logge inn på. Den viser tre måter å komme dit på: med Docker Compose, fra imaget prosjektet publiserer, fra kildene, på en server du setter opp selv, eller via en vertsleverandør.

*For deg som driver en selvhostet instans.*

## Velg en måte å installere på

Alle gir deg den samme Monica. De skiller seg i hva du selv må passe på.

- **Docker Compose.** Imaget inneholder PHP, webserveren og selve Monica. Du skriver to filer og starter fire containere. Velg den hvis Docker allerede kjører på serveren din, eller hvis du helst ikke vil installere PHP selv.
- **Fra kildene.** Du installerer PHP, en webserver og en database, henter deretter koden og bygger den. Velg den hvis du allerede kjører PHP-applikasjoner på serveren og vil ha Monica ved siden av dem.
- **Fra en vertsleverandør.** Noen leverandører tilbyr en ferdig utrulling av Monica. Du skriver ikke filene selv, men det er leverandøren, ikke Monica-teamet, som vedlikeholder oppsettet. Leverandører som tilbyr en:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) kjører Docker Compose-versjonen med database, køarbeider og planlegger, og gir deg en privat HTTPS-adresse.
  - [Pethost](https://pethost.dev/templates/monica/) kjører Monica med PostgreSQL, en køarbeider og en planlegger. Den oppretter administratorkontoen din før instansen starter og holder offentlig registrering stengt.

## Før du begynner

Uansett hvilken måte du velger, trenger du tre ting.

- **En adresse som serveres over HTTPS.** Monica skriver hver lenke med `https`, og passnøkler virker bare på en sikker adresse. Denne siden bruker `https://monica.example.com`. Bruk din egen adresse overalt hvor du ser den.
- **Noe som svarer over HTTPS for den adressen.** Med Docker Compose er det en omvendt proxy foran containeren. Fra kildene er det webserveren din, med et sertifikat.
- **En krypteringsnøkkel.** Monica krypterer en del av det den lagrer, med den. Generer en nå og ta vare på den:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Ta vare på en kopi av nøkkelen utenfor serveren. Hvis du mister den, kan det Monica har kryptert, ikke lenger leses, og ingen sikkerhetskopi av databasen får det tilbake. @doc(hosting.configuration) sier hva nøkkelen beskytter.
:::

## Installer med Docker Compose

Du trenger Docker med Compose-utvidelsen på serveren. Prosjektet publiserer imaget sitt i GitHub-containerregisteret, som `ghcr.io/monicahq/monica`. Denne siden bruker etiketten `main-apache`, som inneholder gjeldende versjon av Monica med webserveren Apache.

Instansen består av fire containere, alle beskrevet i én fil:

- `app` svarer nettleseren. Når den starter, oppdaterer den også databasen.
- `queue` gjør bakgrunnsarbeidet, for eksempel å sende en e-post.
- `cron` starter arbeidet som kjører til faste tider, for eksempel påminnelser.
- `database` er en MySQL-server.

De tre første kjører det samme imaget og må få de samme innstillingene, først og fremst nøkkelen. Filene under sørger for det.

::::steps
:::step title="Opprett en mappe"
Opprett en mappe for instansen på serveren, og arbeid derfra.

```
mkdir monica
cd monica
```
:::

:::step title="Skriv innstillingene"
Opprett en fil som heter `.env`, i den mappen. Legg inn din egen nøkkel, adresse og databasepassord. Velg et langt passord av bokstaver og sifre.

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
Opprett en fil som heter `compose.yaml`, ved siden av den.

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
Start containerne, og følg med mens den første forbereder databasen.

```
docker compose up -d
docker compose logs -f app
```

Den første starten tar ett til to minutter. Når loggen viser at Apache har startet, trykker du Ctrl+C for å forlate loggen. Containerne fortsetter å kjøre.
:::

:::step title="Sett HTTPS foran"
Containeren `app` lytter på port 8080 på serveren, bare for serveren selv. Pek den omvendte proxyen din mot den. Med Caddy, som skaffer sertifikatet selv, er hele konfigurasjonen:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Åpne `https://monica.example.com`. Du skal se innloggingsskjermen til Monica.

### Hva de to filene bestemmer

- **`MONICA_SELF_HOSTED=true`** fjerner grensene for hvelv, kontakter og lagring. Uten den gjelder grensene til gratisplanen på monicahq.com for hver konto.
- **`APP_TRUSTED_PROXIES=*`** får Monica til å stole på det den omvendte proxyen sier om hver forespørsel. Det er trygt her fordi porten bare er åpen for serveren selv, så bare proxyen din kan nå containeren. Hvis du åpner porten bredere, oppgir du adressen til proxyen din i stedet.
- **`QUEUE_CONNECTION=database`** gir bakgrunnsarbeidet til containeren `queue`. Imaget alene ville gjort det arbeidet mens folk venter foran skjermen.
- **Volumet `storage`** inneholder filene folk legger ved og nøklene Monica genererer for seg selv. Volumet `database` inneholder alt annet. Å fjerne et av dem ødelegger data.

:::warning
`docker compose down` beholder dataene dine. `docker compose down --volumes` sletter begge volumene, og med dem hver konto på instansen.
:::

Når du endrer en innstilling i `.env`, kjører du `docker compose up -d` på nytt. Compose oppretter containerne på nytt med de nye verdiene.

For å kjøre en kommando fra Monica, for eksempel den som utpeker en administrator, kjører du den i containeren `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Hvis Monica ikke kan skrive til lagringen sin

Monica kjører som brukeren `www-data` inne i containeren. Images publisert før 16. desember 2026 brukte en annen bruker, og filene i volumet `storage` tilhører fortsatt den. Etter en oppdatering fra et slikt image starter containeren `app` på nytt gang på gang, og loggen sier at Monica ikke kan skrive til lagringen sin.

Gi filene til den nye brukeren, og start deretter Monica igjen:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Dette endrer hvem som eier filene, ikke hva som står i dem. Gjør det samme etter at du har gjenopprettet en sikkerhetskopi av volumet som ble laget med et eldre image.

### Hold Monica lastet med FrankenPHP

Imaget `main-apache` starter Monica på nytt for hver forespørsel. Prosjektet publiserer også `main-octane-frankenphp`, som starter Monica én gang, holder den i minnet og svarer på hver forespørsel derfra. Velg det hvis du vil spare serveren for det gjentatte arbeidet. Bli med `main-apache` hvis du ikke har noen grunn til å bytte: begge kjører den samme Monica.

Dette imaget svarer bare browseren. Containerne `queue` og `cron` beholder imaget `main-apache`. Gi det nye imaget til `app` i `compose.yaml`, og nevn det forrige i de to andre:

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

Endre bare linjene med `image`, og la resten av filen stå som den er. Kjør deretter `docker compose up -d`. Dataene dine blir værende der de er, og du kan gå tilbake ved å sette de forrige linjene tilbake.

## Installer fra kildene

### Hva serveren trenger

| Programvare | Versjon | Hva den brukes til |
| --- | --- | --- |
| PHP | 8.4 eller nyere, med PHP-FPM | Kjører Monica |
| Composer | 2 | Installerer PHP-pakkene |
| Bun | Versjonen som er oppgitt under `packageManager` i `package.json` | Bygger stilene og skriptene, én gang |
| Git | En hvilken som helst nyere versjon | Henter koden |
| En webserver | nginx, Apache eller Caddy | Svarer over HTTPS og sender forespørsler videre til PHP |
| En database | SQLite, MySQL, MariaDB eller PostgreSQL | Inneholder alt folk registrerer |

PHP trenger også utvidelser, blant dem `bcmath`, `curl`, `intl`, `mbstring` og `sodium`. Du trenger ikke sjekke den listen for hånd: en kommando i trinnene under navngir de som mangler. Composer sjekker ikke tre andre, som det publiserte imaget har med, så installer dem også: `gd`, `zip`, og PDO-driveren til databasen din (`pdo_sqlite`, `pdo_mysql` eller `pdo_pgsql`). `php -m` viser hva PHP-installasjonen din har.

Trinnene installerer Monica i `/var/www/monica` og forutsetter at webserveren kjører som brukeren `www-data`. Tilpass begge til serveren din.

::::steps
:::step title="Hent koden"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Installer PHP-pakkene"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Den første kommandoen viser hva PHP-installasjonen din mangler. Installer utvidelsene som mangler, og kjør deretter den andre.
:::

:::step title="Skriv innstillingene"
Kopier eksempelfilen, og åpne deretter `.env` i et redigeringsprogram.

```
cp .env.example .env
```

Endre disse linjene:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

La `MONICA_SELF_HOSTED=true` stå slik eksempelfilen har den. Den fjerner grensene for hvelv, kontakter og lagring.

Eksempelfilen bruker SQLite, som ikke trenger noen databaseserver. For å bruke MySQL, MariaDB eller PostgreSQL setter du `DB_CONNECTION` og fyller ut linjene som begynner med `DB_` under den. @doc(hosting.configuration) lister hver innstilling.
:::

:::step title="Bygg stilene og skriptene"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Forbered databasen og applikasjonen"
Kjør de to halvdelene av oppsettskommandoen, i denne rekkefølgen.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Den første knytter lagringsmappen, oppretter nøklene som signerer tokenene til KI-assistenter, og kompilerer konfigurasjonen. Den andre oppretter tabellene og fyller ut referansedataene, for eksempel kategoriene i markedsplassen. Begge venter opptil ett minutt på en database som fortsatt starter, og oppretter SQLite-filen hvis det ikke finnes noen.
:::

:::step title="Gi filene til webserveren"
Webserveren må kunne skrive i to mapper, og i databasemappen hvis du bruker SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Fra nå av kjører du hver `php artisan`-kommando som den brukeren, med `sudo -u www-data` foran. En kommando som kjøres som en annen bruker, etterlater filer webserveren ikke kan skrive til.
:::
::::

:::note
Monica kompilerer konfigurasjonen sin. Hver gang du redigerer `.env`, kjører du `sudo -u www-data php artisan monica:setup --build --force` på nytt og starter deretter køarbeideren på nytt.
:::

### Pek webserveren mot Monica

Webserveren må servere mappen `public`, og ingen annen, og sende hver forespørsel som ikke er en fil, til `index.php`. For nginx med PHP-FPM ser et nettsted slik ut:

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

Stien til PHP-FPM-socketen avhenger av systemet ditt. nginx og PHP godtar bare små opplastinger som standard, så øk `client_max_body_size` i nginx, og `upload_max_filesize` og `post_max_size` i PHP, til størrelsen på filene folk vil legge ved. Legg deretter til et sertifikat, for eksempel med Certbot, slik at adressen svarer over HTTPS.

:::warning
Pek aldri webserveren mot selve `/var/www/monica`. Den mappen inneholder `.env`, med nøkkelen og passordene dine, og webserveren ville gitt den til alle som ber om den.
:::

### Hold bakgrunnsarbeidet i gang

To ting må kjøre ved siden av webserveren. Uten dem sendes ingen e-post og ingen påminnelse.

**Køarbeideren** er en prosess som aldri stopper. La systemet ditt holde den i live. Med systemd oppretter du `/etc/systemd/system/monica-queue.service`:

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

Start den deretter, nå og ved hver oppstart:

```
systemctl enable --now monica-queue
```

**Planleggeren** er en kommando som cron kjører hvert minutt. Åpne crontab for webserverbrukeren med `crontab -u www-data -e` og legg til denne linjen:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Åpne `https://monica.example.com`. Du skal se innloggingsskjermen til Monica.

## Etter installasjonen

Hvis vertsleverandøren din allerede har opprettet administratorkontoen din, logger du inn med e-postadressen og passordet du valgte under oppsettet. Hopp over de tre trinnene under.

Hvis ingen har en konto ennå, følger du disse trinnene for å opprette den første administratoren.

::::steps
:::step title="Opprett kontoen din"
Åpne instansen din i en nettleser og registrer deg. @doc(start.create-account) tar deg gjennom det.
:::

:::step title="Bekreft e-postadressen din"
Monica sender deg en lenke på e-post for å bekrefte adressen din. En ny instans sender ingen e-post: den skriver hver enkelt til loggen sin. Les lenken der, og åpne den i nettleseren du registrerte deg i.

Med Docker Compose:

```
docker compose logs queue app
```

Fra kildene er loggen filen `storage/logs/laravel.log`. Se etter linjen som begynner med `Confirm my email address:`. Køarbeideren skriver den, så den dukker bare opp når arbeideren kjører.
:::

:::step title="Utpek deg selv som administrator"
Følg @doc(admin.first-administrator). Med Docker Compose setter du `docker compose exec app` foran kommandoen den gir.
:::
::::

Disse standardverdiene gjelder når du installerer Monica selv. Vertsleverandøren din kan endre dem.

- **Alle som når den, kan registrere seg.** Registrering er åpen som standard. En administrator stenger den fra administratorområdet: se @doc(admin.configuration).
- **Den sender ingen e-post** før du setter `MAIL_MAILER` og innstillingene som hører til. Delen E-post i @doc(hosting.configuration) lister dem.
- **Noen funksjoner er slått av.** De som fortsatt er under bygging, ligger bak funksjonsflagg, og alle flagg unntatt ett er av på en ny instans. @doc(admin.flags) viser hvordan du slår dem på.

## Neste steg

- @doc(admin.first-administrator) for å åpne administratorområdet.
- @doc(hosting.configuration) for hver innstilling og standardverdien.
- @doc(admin.flags) for å slå på funksjonene som fortsatt er under bygging.

## Kontroller et utgivelsesarkiv

Hver utgivelse på GitHub inneholder ett arkiv og to inventarlister. `monica-v1.2.3.tar.bz2` er applikasjonen. `monica-v1.2.3.php.cdx.json` og `monica-v1.2.3.js.cdx.json` lister opp PHP-pakkene og JavaScript-pakkene som ble tatt med i applikasjonen, med versjoner og lisenser. Begge inventarlistene er i CycloneDX-formatet, som sikkerhetsverktøy kan lese.

Arkivet støttes av en signert erklæring fra GitHub. Den sier hvilket repository og hvilken arbeidsflyt som bygde filen, slik at du kan skille en ekte utgivelse fra en kopi som noen har endret. Hver inventarliste ligger i en signert erklæring om applikasjonsarkivet. Du kontrollerer den med [GitHub CLI](https://cli.github.com). Bytt ut `v1.2.3` med utgivelsen du lastet ned.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Hver kommando skriver ut at filen er verifisert, og feiler hvis den ikke er det. En feil betyr at filen ikke er den utgivelsen bygde, så ikke installer den.

For å kontrollere at en inventarliste er den utgivelsen bygde, sammenligner du den med erklæringene om applikasjonsarkivet. Kommandoen skriver ut `true` når filen samsvarer med én av dem. Gjenta den med `.js.cdx.json`-filen for JavaScript-inventarlisten.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Erklæringene finnes for utgivelser som er bygd i det offentlige repositoryet. En utgivelse som er bygd andre steder, for eksempel i din egen fork, har filene uten dem.
:::
