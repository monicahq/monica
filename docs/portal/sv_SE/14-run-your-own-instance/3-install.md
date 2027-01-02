---
id: hosting.install
title: Installera Monica
description: Installera en instans av Monica med Docker Compose från den publicerade avbilden, eller från källkoden på en server som du hanterar, och skapa sedan det första kontot.
slug: installera-monica
section: kora-din-egen-instans
last_updated: 2026-12-27
---

# Installera Monica

Den här sidan tar dig från en tom server till en instans som du kan logga in på. Den visar tre sätt att nå dit: med Docker Compose, från den avbild som projektet publicerar, från källkoden, på en server som du ställer in själv, eller via en värdtjänst.

*För operatörer av en egen driftad instans.*

## Välj ett sätt att installera

Alla ger dig samma Monica. De skiljer sig i vad du själv måste sköta.

- **Docker Compose.** Avbilden innehåller PHP, webbservern och Monica själv. Du skriver två filer och startar fyra containrar. Välj det om Docker redan körs på din server, eller om du hellre slipper installera PHP själv.
- **Från källkoden.** Du installerar PHP, en webbserver och en databas, hämtar sedan koden och bygger den. Välj det om du redan kör PHP-applikationer på servern och vill ha Monica bredvid dem.
- **Från en värdtjänst.** Vissa leverantörer erbjuder en färdig driftsättning av Monica. Du skriver inte filerna själv, men det är leverantören, inte Monica-teamet, som underhåller den uppsättningen. Leverantörer som erbjuder en:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) kör Docker Compose-versionen med sin databas, kömottagare och schemaläggare, och ger dig en privat HTTPS-adress.
  - [Pethost](https://pethost.dev/templates/monica/) kör Monica med PostgreSQL, en kömottagare och en schemaläggare. Den skapar ditt administratörskonto innan instansen startar och håller den offentliga registreringen stängd.

## Innan du börjar

Vilket sätt du än väljer behöver du tre saker.

- **En adress som serveras över HTTPS.** Monica skriver varje länk med `https`, och passnycklar fungerar bara på en säker adress. Den här sidan använder `https://monica.example.com`. Använd din egen adress överallt där du ser den.
- **Något som svarar på HTTPS för den adressen.** Med Docker Compose är det en omvänd proxy framför containern. Från källkoden är det din webbserver, med ett certifikat.
- **En krypteringsnyckel.** Monica krypterar en del av det som den lagrar med den. Skapa en nu och spara den:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Spara en kopia av nyckeln utanför servern. Om du förlorar den kan det som Monica krypterade inte längre läsas, och ingen säkerhetskopia av databasen får tillbaka det. @doc(hosting.configuration) säger vad nyckeln skyddar.
:::

## Installera med Docker Compose

Du behöver Docker med Compose-tillägget på servern. Projektet publicerar sin avbild i GitHubs containerregister, som `ghcr.io/monicahq/monica`. Den här sidan använder etiketten `main-apache`, som innehåller den aktuella versionen av Monica med webbservern Apache.

Instansen består av fyra containrar, alla beskrivna i en enda fil:

- `app` svarar webbläsaren. När den startar uppdaterar den också databasen.
- `queue` utför arbetet i bakgrunden, till exempel att skicka ett e-postmeddelande.
- `cron` startar det arbete som körs vid bestämda tider, till exempel påminnelser.
- `database` är en MySQL-server.

De tre första kör samma avbild och måste få samma inställningar, framför allt nyckeln ovan. Filerna nedan ser till det.

::::steps
:::step title="Skapa en mapp"
Skapa en mapp för instansen på servern och arbeta från den.

```
mkdir monica
cd monica
```
:::

:::step title="Skriv inställningarna"
Skapa en fil som heter `.env` i den mappen. Lägg in din egen nyckel, adress och ditt eget databaslösenord. Välj ett långt lösenord av bokstäver och siffror.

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
Skapa en fil som heter `compose.yaml` bredvid den.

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

:::step title="Starta instansen"
Starta containrarna och se sedan hur den första förbereder databasen.

```
docker compose up -d
docker compose logs -f app
```

Den första starten tar en eller två minuter. När loggen visar att Apache har startat trycker du på Ctrl+C för att lämna loggen. Containrarna fortsätter att köra.
:::

:::step title="Sätt HTTPS framför den"
Containern `app` lyssnar på port 8080 på servern, enbart för servern själv. Peka din omvända proxy på den. Med Caddy, som skaffar certifikatet själv, är hela konfigurationen:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Öppna `https://monica.example.com`. Du bör se Monicas inloggningsskärm.

### Vad de två filerna bestämmer

- **`MONICA_SELF_HOSTED=true`** tar bort gränserna för valv, kontakter och lagring. Utan den gäller gränserna för gratisplanen på monicahq.com för varje konto.
- **`APP_TRUSTED_PROXIES=*`** får Monica att lita på det som den omvända proxyn säger om varje förfrågan. Det är säkert här eftersom porten bara är öppen för servern själv, så bara din proxy kan nå containern. Om du öppnar porten bredare anger du i stället din proxys adress.
- **`QUEUE_CONNECTION=database`** lämnar arbetet i bakgrunden till containern `queue`. Avbilden ensam skulle utföra det arbetet medan människor väntar vid sin skärm.
- **Volymen `storage`** innehåller de filer som människor bifogar och de nycklar som Monica skapar åt sig själv. Volymen `database` innehåller allt annat. Att ta bort någon av dem förstör data.

:::warning
`docker compose down` behåller dina data. `docker compose down --volumes` raderar båda volymerna, och med dem varje konto på instansen.
:::

När du ändrar en inställning i `.env` kör du `docker compose up -d` igen. Compose skapar om containrarna med de nya värdena.

För att köra ett kommando i Monica, till exempel det som utser en administratör, kör du det i containern `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Om Monica inte kan skriva till sin lagring

Monica körs som användaren `www-data` inuti containern. Avbilder som publicerades före den 16 december 2026 använde en annan användare, och filerna i volymen `storage` tillhör fortfarande den. Efter en uppdatering från en sådan avbild startar containern `app` om gång på gång, och dess logg säger att Monica inte kan skriva till sin lagring.

Ge filerna till den nya användaren och starta sedan Monica igen:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Detta ändrar vem som äger filerna, inte vad som står i dem. Gör samma sak när du har återställt en säkerhetskopia av volymen som gjordes med en äldre avbild.

### Håll Monica laddad med FrankenPHP

Avbilden `main-apache` startar Monica på nytt för varje förfrågan. Projektet publicerar också `main-octane-frankenphp`, som startar Monica en gång, håller den i minnet och svarar på varje förfrågan därifrån. Välj den om du vill skona servern från det upprepade arbetet. Stanna kvar på `main-apache` om du inte har någon anledning att byta: båda kör samma Monica.

Den här avbilden svarar webbläsaren och inget annat. Containrarna `queue` och `cron` behåller avbilden `main-apache`. I `compose.yaml` ger du den nya avbilden till `app` och anger den tidigare i de två andra:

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

Ändra bara raderna med `image` och lämna resten av filen som den är. Kör sedan `docker compose up -d`. Dina data ligger kvar där de är, och du kan gå tillbaka genom att återställa de tidigare raderna.

## Installera från källkoden

### Vad servern behöver

| Programvara | Version | Vad den används till |
| --- | --- | --- |
| PHP | 8.4 eller senare, med PHP-FPM | Kör Monica |
| Composer | 2 | Installerar PHP-paketen |
| Bun | Versionen som anges under `packageManager` i `package.json` | Bygger stilarna och skripten, en gång |
| Git | Vilken aktuell version som helst | Hämtar koden |
| En webbserver | nginx, Apache eller Caddy | Svarar över HTTPS och lämnar förfrågningar vidare till PHP |
| En databas | SQLite, MySQL, MariaDB eller PostgreSQL | Innehåller allt som människor registrerar |

PHP behöver också tillägg, bland dem `bcmath`, `curl`, `intl`, `mbstring` och `sodium`. Du behöver inte kontrollera den listan för hand: ett kommando i stegen nedan namnger de som saknas. Composer kontrollerar inte tre andra, som den publicerade avbilden innehåller, så installera dem också: `gd`, `zip` och PDO-drivrutinen för din databas (`pdo_sqlite`, `pdo_mysql` eller `pdo_pgsql`). `php -m` listar vad din PHP har.

Stegen installerar Monica i `/var/www/monica` och förutsätter att webbservern körs som användaren `www-data`. Anpassa båda efter din server.

::::steps
:::step title="Hämta koden"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Installera PHP-paketen"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Det första kommandot listar vad din PHP saknar. Installera de tillägg som saknas och kör sedan det andra.
:::

:::step title="Skriv inställningarna"
Kopiera exempelfilen och öppna sedan `.env` i en textredigerare.

```
cp .env.example .env
```

Ändra de här raderna:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Låt `MONICA_SELF_HOSTED=true` vara som exempelfilen har den. Den tar bort gränserna för valv, kontakter och lagring.

Exempelfilen använder SQLite, som inte behöver någon databasserver. För att använda MySQL, MariaDB eller PostgreSQL sätter du `DB_CONNECTION` och fyller i raderna `DB_` under den. @doc(hosting.configuration) listar varje inställning.
:::

:::step title="Bygg stilarna och skripten"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Förbered databasen och applikationen"
Kör de två halvorna av setup-kommandot, i den här ordningen.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Den första länkar lagringsmappen, skapar de nycklar som signerar AI-assistenternas token och kompilerar konfigurationen. Den andra skapar tabellerna och fyller i referensdatan, till exempel kategorierna på marknadsplatsen. Båda väntar upp till en minut på en databas som fortfarande startar och skapar SQLite-filen när det inte finns någon.
:::

:::step title="Ge filerna till webbservern"
Webbservern måste kunna skriva i två mappar, och i databasmappen om du använder SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Från och med nu kör du varje `php artisan`-kommando som den användaren, med `sudo -u www-data` framför. Ett kommando som körs som en annan användare lämnar filer som webbservern inte kan skriva.
:::
::::

:::note
Monica kompilerar sin konfiguration. Varje gång du redigerar `.env` kör du `sudo -u www-data php artisan monica:setup --build --force` igen och startar sedan om kömottagaren.
:::

### Peka webbservern på Monica

Webbservern måste servera mappen `public`, och ingen annan, och skicka varje förfrågan som inte är en fil till `index.php`. För nginx med PHP-FPM ser en webbplats ut så här:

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

Sökvägen till PHP-FPM-socketen beror på ditt system. nginx och PHP accepterar som standard bara små uppladdningar, så höj `client_max_body_size` i nginx, och `upload_max_filesize` och `post_max_size` i PHP, till storleken på de filer som människor kommer att bifoga. Lägg sedan till ett certifikat, till exempel med Certbot, så att adressen svarar över HTTPS.

:::warning
Peka aldrig webbservern på själva `/var/www/monica`. Den mappen innehåller `.env`, med din nyckel och dina lösenord, och webbservern skulle lämna ut den till vem som helst som ber om den.
:::

### Håll arbetet i bakgrunden igång

Två saker måste köras bredvid webbservern. Utan dem lämnar ingen e-post servern och ingen påminnelse skickas.

**Kömottagaren** är en process som aldrig stannar. Låt ditt system hålla den vid liv. Med systemd skapar du `/etc/systemd/system/monica-queue.service`:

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

Starta den sedan, nu och vid varje uppstart:

```
systemctl enable --now monica-queue
```

**Schemaläggaren** är ett kommando som cron kör varje minut. Öppna crontab för webbserverns användare med `crontab -u www-data -e` och lägg till den här raden:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Öppna `https://monica.example.com`. Du bör se Monicas inloggningsskärm.

## Efter installationen

Om din värdtjänst redan har skapat ditt administratörskonto loggar du in med den e-postadress och det lösenord som du valde under installationen. Hoppa över de tre stegen nedan.

Om ingen har ett konto än följer du de här stegen för att skapa den första administratören.

::::steps
:::step title="Skapa ditt konto"
Öppna din instans i en webbläsare och registrera dig. @doc(start.create-account) leder dig igenom det.
:::

:::step title="Bekräfta din e-postadress"
Monica skickar dig en länk för att bekräfta din adress via e-post. En ny instans skickar ingen e-post: den skriver varje e-postmeddelande till sin logg. Läs länken där och öppna den i den webbläsare som du registrerade dig i.

Med Docker Compose:

```
docker compose logs queue app
```

Från källkoden är loggen filen `storage/logs/laravel.log`. Leta efter raden som börjar med `Confirm my email address:`. Kömottagaren skriver den, så den visas först när kömottagaren körs.
:::

:::step title="Utse dig själv till administratör"
Följ @doc(admin.first-administrator). Med Docker Compose sätter du `docker compose exec app` framför kommandot som den ger.
:::
::::

De här standardinställningarna gäller när du installerar Monica själv. Din värdtjänst kan ändra dem.

- **Den som når den kan registrera sig.** Registreringen är öppen som standard. En administratör stänger den från administratörsytan: se @doc(admin.configuration).
- **Den skickar ingen e-post** förrän du anger `MAIL_MAILER` och de inställningar som hör till. Delen E-post i @doc(hosting.configuration) listar dem.
- **Vissa funktioner är avstängda.** De som fortfarande byggs ligger bakom flaggor, och varje flagga utom en är av på en ny instans. @doc(admin.flags) visar hur du slår på dem.

## Nästa steg

- @doc(admin.first-administrator) för att öppna administratörsytan.
- @doc(hosting.configuration) för varje inställning och dess standardvärde.
- @doc(admin.flags) för att slå på de funktioner som fortfarande byggs.

## Kontrollera ett utgåvearkiv

Varje utgåva på GitHub innehåller ett arkiv och två förteckningar. `monica-v1.2.3.tar.bz2` är applikationen. `monica-v1.2.3.php.cdx.json` och `monica-v1.2.3.js.cdx.json` listar de PHP-paket och JavaScript-paket som ingår i applikationen, med deras versioner och licenser. Båda förteckningarna har formatet CycloneDX, som säkerhetsverktyg kan läsa.

Arkivet stöds av ett signerat intyg från GitHub. Det anger vilket repository och vilket workflow som byggde filen, så att du kan skilja en äkta utgåva från en kopia som någon har ändrat. Varje förteckning finns i ett signerat intyg om applikationsarkivet. Du kontrollerar den med [GitHub CLI](https://cli.github.com). Ersätt `v1.2.3` med den utgåva som du har hämtat.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Varje kommando skriver ut att filen är verifierad och misslyckas när den inte är det. Ett misslyckande betyder att filen inte är den som utgåvan byggde, så installera den inte.

För att kontrollera att en förteckning är den som utgåvan byggde jämför du den med intygen om applikationsarkivet. Kommandot skriver ut `true` när filen matchar något av dem. Upprepa det med filen `.js.cdx.json` för JavaScript-förteckningen.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Intygen finns för utgåvor som byggts i det publika repositoryt. En utgåva som byggts någon annanstans, till exempel i din egen fork, innehåller filerna utan dem.
:::
