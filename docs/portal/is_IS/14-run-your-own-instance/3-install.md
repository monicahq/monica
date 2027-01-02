---
id: hosting.install
title: Settu Monicu upp
description: Settu upp Monicu með Docker Compose úr útgefinni mynd, eða úr frumkóða á netþjóni sem þú sérð um, og stofnaðu síðan fyrsta aðganginn.
slug: settu-monicu-upp
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-27
---

# Settu Monicu upp

Þessi síða leiðir þig frá tómum netþjóni að uppsetningu sem þú getur skráð þig inn á. Hún sýnir þrjár leiðir: með Docker Compose, úr myndinni sem verkefnið gefur út, úr frumkóða, á netþjóni sem þú setur upp á eigin vegum, eða í gegnum hýsingaraðila.

*Fyrir rekstraraðila uppsetningar sem er rekin á eigin netþjóni.*

## Veldu leið til að setja upp

Allar gefa þér sömu Monicu. Þær eru ólíkar í því sem þú þarft að sjá um.

- **Docker Compose.** Myndin ber PHP, vefþjóninn og Monicu sjálfa. Þú skrifar tvær skrár og ræsir fjóra gáma. Veldu hana ef Docker keyrir þegar á netþjóninum þínum, eða ef þú vilt helst ekki setja PHP upp.
- **Úr frumkóða.** Þú setur upp PHP, vefþjón og gagnagrunn, sækir svo kóðann og smíðar hann. Veldu hana ef þú keyrir þegar PHP-forrit á netþjóninum og vilt hafa Monicu við hlið þeirra.
- **Hjá hýsingaraðila.** Sumir aðilar bjóða tilbúna uppsetningu á Monicu. Þú skrifar ekki skrárnar, en aðilinn, ekki Monica-teymið, heldur þeirri uppsetningu við. Aðilar sem bjóða hana:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) keyrir Docker Compose útgáfuna með gagnagrunni, biðraðarvinnslu og tímasetjara, og gefur þér einkavistfang yfir HTTPS.
  - [Pethost](https://pethost.dev/templates/monica/) keyrir Monicu með PostgreSQL, biðraðarvinnslu og tímasetjara. Hann býr til stjórnandaaðganginn þinn áður en uppsetningin ræsist og heldur opinberri skráningu lokaðri.

## Áður en þú byrjar

Hvaða leið sem þú velur þarftu þrjú atriði.

- **Vistfang sem er þjónað yfir HTTPS.** Monica skrifar alla tengla sína með `https` og aðgangslyklar virka aðeins á öruggu vistfangi. Þessi síða notar `https://monica.example.com`. Notaðu þitt eigið vistfang alls staðar þar sem þú sérð það.
- **Eitthvað sem svarar HTTPS fyrir það vistfang.** Með Docker Compose er það öfugur milliþjónn fyrir framan gáminn. Úr frumkóða er það vefþjónninn þinn, með vottorði.
- **Dulkóðunarlykill.** Monica dulkóðar hluta þess sem hún geymir með honum. Búðu til einn núna og geymdu hann:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Geymdu afrit af lyklinum utan netþjónsins. Ef hann tapast er ekki lengur hægt að lesa það sem Monica dulkóðaði og ekkert afrit af gagnagrunninum færir það aftur. @doc(hosting.configuration) segir hvað lykillinn ver.
:::

## Settu upp með Docker Compose

Þú þarft Docker með Compose-viðbótinni á netþjóninum. Verkefnið gefur út mynd sína í GitHub gámaskránni, sem `ghcr.io/monicahq/monica`. Þessi síða notar merkið `main-apache`, sem geymir núverandi útgáfu Monicu með Apache vefþjóninum.

Uppsetningin er gerð úr fjórum gámum, allir lýstir í einni skrá:

- `app` svarar vafranum. Þegar hann ræsist uppfærir hann einnig gagnagrunninn.
- `queue` sér um bakgrunnsvinnuna, svo sem að senda tölvupóst.
- `cron` ræsir vinnuna sem keyrir á föstum tímum, svo sem áminningar.
- `database` er MySQL-þjónn.

Fyrstu þrír keyra sömu myndina og verða að fá sömu stillingar, einkum lykilinn hér að ofan. Skrárnar hér að neðan sjá um það.

::::steps
:::step title="Búðu til möppu"
Búðu til möppu fyrir uppsetninguna á netþjóninum og vinndu úr henni.

```
mkdir monica
cd monica
```
:::

:::step title="Skrifaðu stillingarnar"
Búðu til skrá sem heitir `.env` í þeirri möppu. Settu þinn eigin lykil, vistfang og gagnagrunnslykilorð í hana. Veldu langt lykilorð úr bókstöfum og tölustöfum.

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

:::step title="Skrifaðu Compose-skrána"
Við hlið hennar skaltu búa til skrá sem heitir `compose.yaml`.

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

:::step title="Ræstu uppsetninguna"
Ræstu gámana og fylgstu síðan með þeim fyrsta undirbúa gagnagrunninn.

```
docker compose up -d
docker compose logs -f app
```

Fyrsta ræsing tekur eina til tvær mínútur. Þegar annállinn sýnir að Apache hefur ræst skaltu ýta á Ctrl+C til að yfirgefa hann. Gámarnir halda áfram að keyra.
:::

:::step title="Settu HTTPS fyrir framan hana"
`app` gámurinn hlustar á gátt 8080 á netþjóninum, fyrir netþjóninn einan. Beindu öfuga milliþjóninum þínum á hann. Með Caddy, sem sækir vottorðið sjálfur, eru allar stillingarnar:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Opnaðu `https://monica.example.com`. Þú ættir að sjá innskráningarskjá Monicu.

### Hvað skrárnar tvær ákveða

- **`MONICA_SELF_HOSTED=true`** fjarlægir takmörkin á hvelfingar, tengiliði og geymslupláss. Án hennar gilda takmörk fríu leiðarinnar á monicahq.com um hvern aðgang.
- **`APP_TRUSTED_PROXIES=*`** segir Monicu að trúa því sem öfugi milliþjónninn segir um hverja beiðni. Þetta er öruggt hér því gáttin er opin netþjóninum einum, svo aðeins milliþjónninn þinn nær til gámsins. Ef þú opnar gáttina víðar skaltu gefa vistfang milliþjónsins þíns í staðinn.
- **`QUEUE_CONNECTION=database`** felur `queue` gámnum bakgrunnsvinnuna. Myndin ein og sér myndi vinna þá vinnu á meðan fólk bíður á skjánum sínum.
- **`storage` bindið** geymir skrárnar sem fólk hengir við og lyklana sem Monica býr til fyrir sig. `database` bindið geymir allt annað. Ef annað hvort er fjarlægt eyðast gögn.

:::warning
`docker compose down` heldur gögnunum þínum. `docker compose down --volumes` eyðir báðum bindunum, og þar með hverjum aðgangi á uppsetningunni.
:::

Þegar þú breytir stillingu í `.env` skaltu keyra `docker compose up -d` aftur. Compose býr gámana til upp á nýtt með nýju gildunum.

Til að keyra skipun Monicu, svo sem þá sem útnefnir stjórnanda, keyrðu hana í `app` gámnum:

```
docker compose exec app php artisan monica:list-flags
```

### Ef Monica getur ekki skrifað í geymsluna sína

Monica keyrir sem notandinn `www-data` inni í gámnum. Myndir sem voru gefnar út fyrir 16. desember 2026 notuðu annan notanda og skrárnar í `storage` bindinu tilheyra honum enn. Eftir uppfærslu frá slíkri mynd endurræsist `app` gámurinn aftur og aftur og annáll hans segir að Monica geti ekki skrifað í geymsluna sína.

Færðu skrárnar yfir á nýja notandann og ræstu síðan Monica aftur:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Þetta breytir því hver á skrárnar, ekki innihaldi þeirra. Gerðu það sama eftir að þú endurheimtir öryggisafrit af bindinu sem var gert með eldri mynd.

### Haltu Monica hlaðinni með FrankenPHP

Myndin `main-apache` ræsir Monica upp á nýtt fyrir hverja beiðni. Verkefnið gefur einnig út `main-octane-frankenphp`, sem ræsir Monica einu sinni, geymir hana í minni og svarar hverri beiðni þaðan. Veldu hana ef þú vilt spara þjóninum þessa endurteknu vinnu. Haltu þig við `main-apache` ef þú hefur enga ástæðu til að breyta: báðar keyra sömu Monica.

Þessi mynd svarar vafranum og engu öðru. Gámarnir `queue` og `cron` halda myndinni `main-apache`. Gefðu `app` nýju myndina í `compose.yaml` og nefndu þá fyrri í hinum tveimur:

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

Breyttu aðeins `image` línunum og láttu restina af skránni vera eins og hún er. Keyrðu síðan `docker compose up -d`. Gögnin þín haldast þar sem þau eru og þú getur snúið til baka með því að setja fyrri línurnar aftur inn.

## Settu upp úr frumkóða

### Hvað netþjónninn þarf

| Hugbúnaður | Útgáfa | Til hvers hann er |
| --- | --- | --- |
| PHP | 8.4 eða nýrra, með PHP-FPM | Keyrir Monicu |
| Composer | 2 | Setur upp PHP-pakkana |
| Bun | Útgáfan sem er nefnd undir `packageManager` í `package.json` | Smíðar stílana og skriftin, einu sinni |
| Git | Hvaða nýleg útgáfa sem er | Sækir kóðann |
| Vefþjónn | nginx, Apache eða Caddy | Svarar HTTPS og réttir PHP beiðnir |
| Gagnagrunnur | SQLite, MySQL, MariaDB eða PostgreSQL | Geymir allt sem fólk skráir |

PHP þarf líka viðbætur, meðal annars `bcmath`, `curl`, `intl`, `mbstring` og `sodium`. Þú þarft ekki að fara yfir þann lista í höndunum: skipun í skrefunum hér að neðan nefnir þær sem vantar. Composer athugar ekki þrjár aðrar, sem útgefna myndin ber, svo settu þær líka upp: `gd`, `zip` og PDO-rekilinn fyrir gagnagrunninn þinn (`pdo_sqlite`, `pdo_mysql` eða `pdo_pgsql`). `php -m` telur upp það sem PHP-ið þitt hefur.

Skrefin setja Monicu upp í `/var/www/monica` og gera ráð fyrir að vefþjónninn keyri sem notandinn `www-data`. Aðlagaðu hvort tveggja að netþjóninum þínum.

::::steps
:::step title="Sæktu kóðann"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Settu PHP-pakkana upp"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Fyrri skipunin telur upp það sem PHP-ið þitt vantar. Settu upp viðbæturnar sem vantar og keyrðu síðan þá seinni.
:::

:::step title="Skrifaðu stillingarnar"
Afritaðu fordæmisskrána og opnaðu síðan `.env` í ritli.

```
cp .env.example .env
```

Breyttu þessum línum:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Láttu `MONICA_SELF_HOSTED=true` vera eins og fordæmisskráin hefur hana. Hún fjarlægir takmörkin á hvelfingar, tengiliði og geymslupláss.

Fordæmisskráin notar SQLite, sem þarf engan gagnagrunnsþjón. Til að nota MySQL, MariaDB eða PostgreSQL skaltu stilla `DB_CONNECTION` og fylla út `DB_` línurnar fyrir neðan hana. @doc(hosting.configuration) telur upp allar stillingar.
:::

:::step title="Smíðaðu stílana og skriftin"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Undirbúðu gagnagrunninn og forritið"
Keyrðu báða helminga uppsetningarskipunarinnar, í þessari röð.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Sú fyrri tengir geymslumöppuna, býr til lyklana sem undirrita tákn gervigreindaraðstoðarmanna og þýðir stillingarnar saman. Sú seinni býr til töflurnar og fyllir út viðmiðunargögnin, til dæmis flokka markaðstorgsins. Báðar bíða í allt að eina mínútu eftir gagnagrunni sem er enn að ræsast og búa til SQLite-skrána ef hún er ekki til.
:::

:::step title="Gefðu vefþjóninum skrárnar"
Vefþjónninn verður að geta skrifað í tvær möppur, og í gagnagrunnsmöppuna ef þú notar SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Héðan í frá skaltu keyra hverja `php artisan` skipun sem sá notandi, með `sudo -u www-data` fyrir framan hana. Skipun sem er keyrð sem annar notandi skilur eftir skrár sem vefþjónninn getur ekki skrifað.
:::
::::

:::note
Monica þýðir stillingar sínar saman. Í hvert sinn sem þú breytir `.env` skaltu keyra `sudo -u www-data php artisan monica:setup --build --force` aftur og endurræsa síðan biðraðarvinnsluna.
:::

### Beindu vefþjóninum á Monicu

Vefþjónninn verður að þjóna `public` möppunni, og engri annarri, og senda hverja beiðni sem er ekki skrá á `index.php`. Fyrir nginx með PHP-FPM lítur síða svona út:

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

Slóð PHP-FPM tengisins fer eftir kerfinu þínu. nginx og PHP taka aðeins við litlum innsendingum sjálfgefið, svo hækkaðu `client_max_body_size` í nginx, og `upload_max_filesize` og `post_max_size` í PHP, upp í stærð skránna sem fólk mun hengja við. Bættu síðan við vottorði, til dæmis með Certbot, svo að vistfangið svari yfir HTTPS.

:::warning
Beindu vefþjóninum aldrei á `/var/www/monica` sjálfa. Sú mappa geymir `.env`, með lyklinum þínum og lykilorðum, og vefþjónninn myndi afhenda hana hverjum sem biður um hana.
:::

### Haltu bakgrunnsvinnunni gangandi

Tvennt þarf að keyra við hlið vefþjónsins. Án þess fer enginn tölvupóstur út og engin áminning er send.

**Biðraðarvinnslan** er ferli sem stöðvast aldrei. Láttu kerfið þitt halda því lifandi. Með systemd skaltu búa til `/etc/systemd/system/monica-queue.service`:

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

Ræstu það síðan, núna og við hverja ræsingu:

```
systemctl enable --now monica-queue
```

**Tímasetjarinn** er skipun sem cron keyrir á hverri mínútu. Opnaðu crontab vefþjónsnotandans með `crontab -u www-data -e` og bættu þessari línu við:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Opnaðu `https://monica.example.com`. Þú ættir að sjá innskráningarskjá Monicu.

## Eftir uppsetninguna

Ef hýsingaraðilinn þinn hefur þegar búið til stjórnandaaðganginn þinn skaltu skrá þig inn með netfanginu og lykilorðinu sem þú valdir við uppsetninguna. Slepptu skrefunum þremur hér að neðan.

Ef enginn hefur aðgang enn skaltu fylgja þessum skrefum til að búa til fyrsta stjórnandann.

::::steps
:::step title="Búðu til aðganginn þinn"
Opnaðu uppsetninguna þína í vafra og stofnaðu aðgang. @doc(start.create-account) leiðir þig í gegnum það.
:::

:::step title="Staðfestu netfangið þitt"
Monica sendir þér tengil í tölvupósti til að staðfesta netfangið þitt. Ný uppsetning sendir engan tölvupóst: hún skrifar hvern í annálinn sinn. Lestu tengilinn þar og opnaðu hann í vafranum sem þú stofnaðir aðganginn í.

Með Docker Compose:

```
docker compose logs queue app
```

Úr frumkóða er annállinn skráin `storage/logs/laravel.log`. Leitaðu að línunni sem byrjar á `Confirm my email address:`. Biðraðarvinnslan skrifar hana, svo hún birtist ekki fyrr en vinnslan keyrir.
:::

:::step title="Útnefndu þig stjórnanda"
Fylgdu @doc(admin.first-administrator). Með Docker Compose skaltu setja `docker compose exec app` fyrir framan skipunina sem hún gefur.
:::
::::

Þessi sjálfgefnu gildi gilda þegar þú setur Monicu upp á eigin vegum. Hýsingaraðilinn þinn getur breytt þeim.

- **Hver sem nær til hennar getur stofnað aðgang.** Skráning er opin sjálfgefið. Stjórnandi lokar henni af stjórnendasvæðinu: sjá @doc(admin.configuration).
- **Hún sendir engan tölvupóst** fyrr en þú stillir `MAIL_MAILER` og stillingarnar sem fylgja. Hlutinn Tölvupóstur í @doc(hosting.configuration) telur þær upp.
- **Slökkt er á sumum eiginleikum.** Þeir sem eru enn í smíðum eru á bak við rofa og slökkt er á hverjum rofa nema einum á nýrri uppsetningu. @doc(admin.flags) sýnir hvernig á að kveikja á þeim.

## Næstu skref

- @doc(admin.first-administrator) til að opna stjórnendasvæðið.
- @doc(hosting.configuration) fyrir allar stillingar og sjálfgefin gildi þeirra.
- @doc(admin.flags) til að kveikja á eiginleikum sem eru enn í smíðum.

## Athugaðu safnskrá útgáfu

Sérhver útgáfa á GitHub fylgir ein safnskrá og tvær efnisskrár. `monica-v1.2.3.tar.bz2` er forritið. `monica-v1.2.3.php.cdx.json` og `monica-v1.2.3.js.cdx.json` telja upp PHP-pakkana og JavaScript-pakkana sem fóru í forritið, ásamt útgáfum þeirra og leyfum. Báðar efnisskrárnar eru á CycloneDX-sniði, sem öryggisverkfæri geta lesið.

Safnskráin er studd undirritaðri yfirlýsingu frá GitHub. Hún segir hvaða hugbúnaðarsafn og hvaða vinnuflæði smíðaði skrána, svo þú getur greint ósvikna útgáfu frá afriti sem einhver breytti. Hver efnisskrá er borin í undirritaðri yfirlýsingu um safnskrá forritsins. Þú athugar hana með [GitHub CLI](https://cli.github.com). Skiptu `v1.2.3` út fyrir útgáfuna sem þú sóttir.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Hver skipun prentar að skráin sé staðfest og mistekst ef svo er ekki. Mistök þýða að skráin er ekki sú sem útgáfan smíðaði, svo ekki setja hana upp.

Til að athuga að efnisskrá sé sú sem útgáfan smíðaði skaltu bera hana saman við yfirlýsingarnar um safnskrá forritsins. Skipunin prentar `true` þegar skráin passar við eina þeirra. Endurtaktu hana með `.js.cdx.json` skránni fyrir JavaScript-efnisskrána.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Yfirlýsingarnar eru til fyrir útgáfur sem eru smíðaðar í opinbera hugbúnaðarsafninu. Útgáfa sem er smíðuð annars staðar, til dæmis í þinni eigin afritun (fork), fylgir skrárnar án þeirra.
:::
