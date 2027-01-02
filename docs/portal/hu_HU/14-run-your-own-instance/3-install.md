---
id: hosting.install
title: A Monica telepítése
description: Telepíts egy Monica-példányt Docker Compose-zal a közzétett képből, vagy a forráskódból egy általad kezelt szerveren, majd hozd létre az első fiókot.
slug: a-monica-telepitese
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-27
---

# A Monica telepítése

Ez az oldal egy üres szervertől egy olyan példányig vezet, amelybe be tudsz jelentkezni. Háromféle utat mutat: Docker Compose-zal, a projekt által közzétett képből, a forráskódból egy általad beállított szerveren, vagy egy tárhelyszolgáltatón keresztül.

*Önállóan üzemeltetett példány üzemeltetőinek.*

## Válassz telepítési módot

Mindegyik ugyanazt a Monicát adja. Abban különböznek, hogy mivel kell törődnöd.

- **Docker Compose.** A kép tartalmazza a PHP-t, a webkiszolgálót és magát a Monicát. Két fájlt írsz, és négy konténert indítasz. Akkor válaszd, ha a szervereden már fut a Docker, vagy ha inkább nem telepítenél PHP-t.
- **A forráskódból.** Telepíted a PHP-t, egy webkiszolgálót és egy adatbázist, majd letöltöd a kódot és összeállítod. Akkor válaszd, ha a szervereden már futtatsz PHP-alkalmazásokat, és a Monicát melléjük szeretnéd tenni.
- **Tárhelyszolgáltatótól.** Egyes szolgáltatók kész Monica-telepítést kínálnak. A fájlokat nem neked kell megírnod, de ezt a beállítást a szolgáltató tartja karban, nem a Monica csapata. Szolgáltatók, amelyek kínálnak ilyet:
  - A [Weeny Cloud](https://weeny.cloud/deploy/monica) a Docker Compose-változatot futtatja az adatbázisával, a sorfeldolgozójával és az ütemezőjével együtt, és privát HTTPS-címet ad.
  - A [Pethost](https://pethost.dev/templates/monica/) PostgreSQL-lel, sorfeldolgozóval és ütemezővel futtatja a Monicát. A példány indulása előtt létrehozza a rendszergazdai fiókodat, és zárva tartja a nyilvános regisztrációt.

## Mielőtt belekezdesz

Bármelyik utat választod, három dologra van szükséged.

- **HTTPS-en kiszolgált címre.** A Monica minden hivatkozását `https` címmel írja, az azonosítókulcsok pedig csak biztonságos címen működnek. Ez az oldal a `https://monica.example.com` címet használja. Mindenhol, ahol ezt látod, a saját címedet használd.
- **Valamire, ami HTTPS-en válaszol arra a címre.** Docker Compose esetén ez egy fordított proxy a konténer előtt. A forráskódból telepítve a webkiszolgálód, tanúsítvánnyal.
- **Egy titkosítókulcsra.** A Monica ezzel titkosítja a tárolt adatai egy részét. Hozz létre egyet most, és őrizd meg:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Tarts egy másolatot a kulcsról a szerveren kívül. Ha elveszted, amit a Monica titkosított, többé nem olvasható, és ezt semmilyen adatbázismentés sem hozza vissza. A @doc(hosting.configuration) megmondja, mit véd a kulcs.
:::

## Telepítés Docker Compose-zal

A szerveren Dockerre van szükséged a Compose bővítménnyel. A projekt a képét a GitHub konténerregiszterben teszi közzé `ghcr.io/monicahq/monica` néven. Ez az oldal a `main-apache` címkét használja, amely a Monica aktuális verzióját tartalmazza az Apache webkiszolgálóval.

A példány négy konténerből áll, amelyek mind egy fájlban vannak leírva:

- Az `app` válaszol a böngészőnek. Induláskor az adatbázist is naprakésszé teszi.
- A `queue` végzi a háttérmunkát, például az e-mail küldését.
- A `cron` indítja a megadott időpontokban futó munkát, például az emlékeztetőket.
- A `database` egy MySQL-kiszolgáló.

Az első három ugyanazt a képet futtatja, és ugyanazokat a beállításokat kell kapnia, mindenekelőtt a fenti kulcsot. Az alábbi fájlok ezt megoldják.

::::steps
:::step title="Hozz létre egy mappát"
Hozz létre egy mappát a példánynak a szerveren, és abban dolgozz.

```
mkdir monica
cd monica
```
:::

:::step title="Írd meg a beállításokat"
Ebben a mappában hozz létre egy `.env` nevű fájlt. Írd bele a saját kulcsodat, címedet és adatbázis-jelszavadat. Válassz hosszú, betűkből és számokból álló jelszót.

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

:::step title="Írd meg a Compose-fájlt"
Mellé hozz létre egy `compose.yaml` nevű fájlt.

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

:::step title="Indítsd el a példányt"
Indítsd el a konténereket, majd figyeld, ahogy az első előkészíti az adatbázist.

```
docker compose up -d
docker compose logs -f app
```

Az első indulás egy-két percig tart. Amikor a napló azt mutatja, hogy az Apache elindult, a Ctrl+C megnyomásával lépj ki a naplóból. A konténerek tovább futnak.
:::

:::step title="Tedd elé a HTTPS-t"
Az `app` konténer a szerver 8080-as portján figyel, csak a szerver számára. Irányítsd rá a fordított proxydat. A Caddyvel, amely maga szerzi be a tanúsítványt, a teljes konfiguráció ennyi:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Nyisd meg a `https://monica.example.com` címet. A Monica bejelentkezési képernyőjét kell látnod.

### Mit határoz meg a két fájl

- A **`MONICA_SELF_HOSTED=true`** megszünteti a széfekre, a névjegyekre és a tárhelyre vonatkozó korlátokat. Enélkül a monicahq.com ingyenes csomagjának korlátai érvényesek minden fiókra.
- Az **`APP_TRUSTED_PROXIES=*`** azt mondja a Monicának, hogy higgyen annak, amit a fordított proxy az egyes kérésekről mond. Ez itt biztonságos, mert a port csak a szerver számára nyitott, így csak a te proxyd éri el a konténert. Ha a portot szélesebbre nyitod, add meg inkább a proxyd címét.
- A **`QUEUE_CONNECTION=database`** a háttérmunkát a `queue` konténerre bízza. A kép önmagában ezt a munkát úgy végezné el, hogy az emberek a képernyőjükön várnak rá.
- A **`storage` kötet** tárolja az emberek által csatolt fájlokat és a Monica által magának létrehozott kulcsokat. A `database` kötet tárol minden mást. Bármelyik eltávolítása adatot semmisít meg.

:::warning
A `docker compose down` megőrzi az adataidat. A `docker compose down --volumes` mindkét kötetet törli, és velük együtt a példány minden fiókját.
:::

Ha módosítasz egy beállítást az `.env` fájlban, futtasd újra a `docker compose up -d` parancsot. A Compose az új értékekkel újra létrehozza a konténereket.

Egy Monica-parancs futtatásához, például amelyik rendszergazdát nevez ki, az `app` konténerben futtasd:

```
docker compose exec app php artisan monica:list-flags
```

### Ha a Monica nem tud írni a tárhelyére

A Monica a konténeren belül `www-data` felhasználóként fut. A 2026. december 16. előtt közzétett képek másik felhasználót használtak, és a `storage` kötet fájljai még mindig azé. Ha ilyen képről frissítesz, az `app` konténer újra meg újra újraindul, és a naplója azt írja, hogy a Monica nem tud írni a tárhelyére.

Add át a fájlokat az új felhasználónak, majd indítsd el újra a Monicát:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Ez a fájlok tulajdonosát változtatja meg, nem a tartalmukat. Tedd ugyanezt, miután visszaállítottad a kötet egy régebbi képpel készült biztonsági mentését.

### Tartsd betöltve a Monicát a FrankenPHP-vel

A `main-apache` kép minden kéréshez újraindítja a Monicát. A projekt a `main-octane-frankenphp` képet is közzéteszi, amely egyszer indítja el a Monicát, a memóriában tartja, és onnan válaszol minden kérésre. Akkor válaszd, ha meg akarod spórolni a szervernek ezt az ismétlődő munkát. Maradj a `main-apache` mellett, ha nincs okod a váltásra: mindkettő ugyanazt a Monicát futtatja.

Ez a kép csak a böngészőnek válaszol, másnak nem. A `queue` és a `cron` konténer megtartja a `main-apache` képet. A `compose.yaml` fájlban az új képet az `app` kapja, a másik kettőben pedig nevezd meg a korábbit:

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

Csak az `image` sorokat módosítsd, a fájl többi részét hagyd úgy, ahogy van. Ezután futtasd a `docker compose up -d` parancsot. Az adataid ott maradnak, ahol vannak, és visszatérhetsz a korábbi állapothoz, ha visszaállítod a régi sorokat.

## Telepítés a forráskódból

### Mire van szüksége a szervernek

| Szoftver | Verzió | Mire való |
| --- | --- | --- |
| PHP | 8.4 vagy újabb, PHP-FPM-mel | A Monicát futtatja |
| Composer | 2 | Telepíti a PHP-csomagokat |
| Bun | A `package.json` fájlban a `packageManager` alatt megnevezett verzió | Egyszer felépíti a stílusokat és a szkripteket |
| Git | Bármely friss verzió | Letölti a kódot |
| Webkiszolgáló | nginx, Apache vagy Caddy | HTTPS-en válaszol, és átadja a kéréseket a PHP-nak |
| Adatbázis | SQLite, MySQL, MariaDB vagy PostgreSQL | Ebben van minden, amit az emberek rögzítenek |

A PHP-nak bővítményekre is szüksége van, többek között a `bcmath`, `curl`, `intl`, `mbstring` és `sodium` bővítményekre. Ezt a listát nem kell kézzel ellenőrizned: az alábbi lépések egyik parancsa megnevezi a hiányzókat. A Composer háromat nem ellenőriz, amelyeket a közzétett kép tartalmaz, ezért telepítsd őket is: `gd`, `zip`, és az adatbázisod PDO-illesztője (`pdo_sqlite`, `pdo_mysql` vagy `pdo_pgsql`). A `php -m` kilistázza, mi van a PHP-dben.

A lépések a Monicát a `/var/www/monica` mappába telepítik, és feltételezik, hogy a webkiszolgáló a `www-data` felhasználóként fut. Mindkettőt igazítsd a saját szerveredhez.

::::steps
:::step title="Töltsd le a kódot"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Telepítsd a PHP-csomagokat"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Az első parancs kilistázza, mi hiányzik a PHP-dből. Telepítsd a hiányzó bővítményeket, majd futtasd a másodikat.
:::

:::step title="Írd meg a beállításokat"
Másold le a példafájlt, majd nyisd meg az `.env` fájlt egy szerkesztőben.

```
cp .env.example .env
```

Módosítsd ezeket a sorokat:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

A `MONICA_SELF_HOSTED=true` sort hagyd úgy, ahogy a példafájlban van. Ez megszünteti a széfekre, a névjegyekre és a tárhelyre vonatkozó korlátokat.

A példafájl SQLite-ot használ, amelyhez nem kell adatbáziskiszolgáló. MySQL, MariaDB vagy PostgreSQL használatához állítsd be a `DB_CONNECTION` értékét, és töltsd ki alatta a `DB_` sorokat. A @doc(hosting.configuration) minden beállítást felsorol.
:::

:::step title="Építsd fel a stílusokat és a szkripteket"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Készítsd elő az adatbázist és az alkalmazást"
Futtasd a beállítási parancs két felét ebben a sorrendben.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Az első összekapcsolja a tárhelymappát, létrehozza az MI-asszisztensek tokenjeit aláíró kulcsokat, és összeállítja a konfigurációt. A második létrehozza a táblákat, és feltölti a referenciaadatokat, például a piactér kategóriáit. Mindkettő legfeljebb egy percet vár egy még induló adatbázisra, és létrehozza az SQLite-fájlt, ha nincs ilyen.
:::

:::step title="Add át a fájlokat a webkiszolgálónak"
A webkiszolgálónak két mappába kell tudnia írni, SQLite használata esetén pedig az adatbázis mappájába is.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Mostantól minden `php artisan` parancsot ez a felhasználó futtassa, a parancs elé írt `sudo -u www-data` használatával. Egy másik felhasználóként futtatott parancs olyan fájlokat hagy hátra, amelyekbe a webkiszolgáló nem tud írni.
:::
::::

:::note
A Monica összeállítja a konfigurációját. Minden alkalommal, amikor szerkeszted az `.env` fájlt, futtasd újra a `sudo -u www-data php artisan monica:setup --build --force` parancsot, majd indítsd újra a sorfeldolgozót.
:::

### Irányítsd a webkiszolgálót a Monicára

A webkiszolgálónak a `public` mappát kell kiszolgálnia, és semmi mást, és minden olyan kérést, amely nem fájl, az `index.php` felé kell továbbítania. nginx és PHP-FPM esetén egy webhely így néz ki:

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

A PHP-FPM socketjének útvonala a rendszeredtől függ. Az nginx és a PHP alapértelmezés szerint csak kis feltöltéseket fogad el, ezért emeld meg az nginx `client_max_body_size` értékét, valamint a PHP `upload_max_filesize` és `post_max_size` értékét azoknak a fájloknak a méretére, amelyeket az emberek csatolni fognak. Aztán adj hozzá tanúsítványt, például a Certbottal, hogy a cím HTTPS-en válaszoljon.

:::warning
Soha ne irányítsd a webkiszolgálót magára a `/var/www/monica` mappára. Abban van az `.env` a kulcsoddal és a jelszavaiddal, és a webkiszolgáló bárkinek odaadná, aki kéri.
:::

### Tartsd futva a háttérmunkát

Két dolognak kell futnia a webkiszolgáló mellett. Nélkülük egyetlen e-mail sem megy ki, és egyetlen emlékeztető sem érkezik.

**A sorfeldolgozó** egy folyamat, amely soha nem áll le. Hagyd, hogy a rendszered életben tartsa. A systemd-vel hozd létre a `/etc/systemd/system/monica-queue.service` fájlt:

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

Aztán indítsd el, most és minden rendszerindításkor:

```
systemctl enable --now monica-queue
```

**Az ütemező** egy parancs, amelyet a cron percenként futtat. Nyisd meg a webkiszolgáló felhasználójának crontabját a `crontab -u www-data -e` paranccsal, és add hozzá ezt a sort:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Nyisd meg a `https://monica.example.com` címet. A Monica bejelentkezési képernyőjét kell látnod.

## A telepítés után

Ha a tárhelyszolgáltatód már létrehozta a rendszergazdai fiókodat, jelentkezz be azzal az e-mail-címmel és jelszóval, amelyet a beállításkor választottál. Az alábbi három lépést hagyd ki.

Ha még senkinek nincs fiókja, kövesd ezeket a lépéseket az első rendszergazda létrehozásához.

::::steps
:::step title="Hozd létre a fiókodat"
Nyisd meg a példányodat egy böngészőben, és regisztrálj. A @doc(start.create-account) végigvezet rajta.
:::

:::step title="Erősítsd meg az e-mail-címedet"
A Monica küld egy hivatkozást, amellyel megerősítheted a címedet. Egy új példány nem küld e-mailt: mindegyiket a naplóba írja. Olvasd ki onnan a hivatkozást, és nyisd meg abban a böngészőben, amelyben regisztráltál.

Docker Compose esetén:

```
docker compose logs queue app
```

A forráskódból telepítve a napló a `storage/logs/laravel.log` fájl. Keresd a `Confirm my email address:` szöveggel kezdődő sort. Ezt a sorfeldolgozó írja, ezért csak akkor jelenik meg, ha a feldolgozó fut.
:::

:::step title="Nevezd ki magad rendszergazdának"
Kövesd a @doc(admin.first-administrator) oldalt. Docker Compose esetén az általa megadott parancs elé írd a `docker compose exec app` részt.
:::
::::

Ezek az alapértelmezések akkor érvényesek, ha te telepíted a Monicát. A tárhelyszolgáltatód módosíthat rajtuk.

- **Aki eléri, regisztrálhat.** A regisztráció alapértelmezés szerint nyitott. Egy rendszergazda a rendszergazdai területről zárhatja le: lásd a @doc(admin.configuration) oldalt.
- **Nem küld e-mailt**, amíg be nem állítod a `MAIL_MAILER` értékét és a hozzá tartozó beállításokat. A @doc(hosting.configuration) E-mail része felsorolja őket.
- **Néhány képesség ki van kapcsolva.** Azok, amelyek még fejlesztés alatt állnak, kapcsolók mögött vannak, és egy új példányon egy kivételével minden kapcsoló ki van kapcsolva. A @doc(admin.flags) megmutatja, hogyan kapcsolhatod be őket.

## Következő lépések

- @doc(admin.first-administrator) a rendszergazdai terület megnyitásához.
- @doc(hosting.configuration) minden beállításhoz és az alapértelmezett értékéhez.
- @doc(admin.flags) a még fejlesztés alatt álló képességek bekapcsolásához.

## Kiadási archívum ellenőrzése

A GitHubon minden kiadáshoz tartozik egy archívum és két leltár. A `monica-v1.2.3.tar.bz2` maga az alkalmazás. A `monica-v1.2.3.php.cdx.json` és a `monica-v1.2.3.js.cdx.json` felsorolja az alkalmazásba került PHP-csomagokat és JavaScript-csomagokat a verzióikkal és a licencükkel együtt. Mindkét leltár CycloneDX formátumú, amelyet a biztonsági eszközök olvasni tudnak.

Az archívum mögött a GitHub aláírt nyilatkozata áll. Ez megmondja, melyik tárhely és melyik munkafolyamat építette a fájlt, így meg tudod különböztetni a valódi kiadást a megváltoztatott másolattól. Mindegyik leltár az alkalmazásarchívumról szóló aláírt nyilatkozatban utazik. A [GitHub CLI](https://cli.github.com) segítségével ellenőrzöd. Cseréld ki a `v1.2.3` értéket a letöltött kiadásra.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Minden parancs kiírja, hogy a fájl ellenőrzött, és hibával leáll, ha nem az. A hiba azt jelenti, hogy a fájl nem az, amelyet a kiadás épített, ezért ne telepítsd.

Annak ellenőrzéséhez, hogy egy leltár a kiadás által épített leltár, vesd össze az alkalmazásarchívumról szóló nyilatkozatokkal. A parancs `true` értéket ír ki, ha a fájl megegyezik valamelyikkel. A JavaScript-leltárhoz ismételd meg a `.js.cdx.json` fájllal.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
A nyilatkozatok a nyilvános tárhelyen épített kiadásokhoz léteznek. Máshol, például a saját forkodban épített kiadás nyilatkozatok nélkül tartalmazza a fájlokat.
:::
