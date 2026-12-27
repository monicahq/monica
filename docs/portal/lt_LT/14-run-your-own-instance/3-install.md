---
id: hosting.install
title: Įdiekite Monica
description: Įdiekite Monica egzempliorių su Docker Compose iš paskelbto vaizdo arba iš šaltinio kodo jūsų valdomame serveryje, tada sukurkite pirmąją paskyrą.
slug: idiekite-monica
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-27
---

# Įdiekite Monica

Šis puslapis veda nuo tuščio serverio iki egzemplioriaus, į kurį galima prisijungti. Jis rodo tris būdus: su Docker Compose iš projekto paskelbto vaizdo, iš šaltinio kodo jūsų pačių paruoštame serveryje arba per talpinimo tiekėją.

*Savarankiškai talpinamo egzemplioriaus operatoriams.*

## Pasirinkite diegimo būdą

Visi jie duoda tą pačią Monica. Skiriasi tai, ką turite prižiūrėti.

- **Docker Compose.** Vaizde yra PHP, žiniatinklio serveris ir pati Monica. Rašote du failus ir paleidžiate keturis konteinerius. Rinkitės jį, jei Docker jūsų serveryje jau veikia arba nenorite pats diegti PHP.
- **Iš šaltinio kodo.** Įdiegiate PHP, žiniatinklio serverį ir duomenų bazę, tada parsisiunčiate kodą ir jį sukompiliuojate. Rinkitės jį, jei serveryje jau veikia PHP programos ir norite Monica laikyti šalia jų.
- **Per talpinimo tiekėją.** Kai kurie tiekėjai siūlo paruoštą Monica diegimą. Failų patys nerašote, bet tą sąranką prižiūri tiekėjas, o ne Monica komanda. Tiekėjai, siūlantys tokį diegimą:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) paleidžia Docker Compose versiją su jos duomenų baze, eilės vykdytoju ir planuokliu ir suteikia privatų HTTPS adresą.
  - [Pethost](https://pethost.dev/templates/monica/) paleidžia Monica su PostgreSQL, eilės vykdytoju ir planuokliu. Jis sukuria jūsų administratoriaus paskyrą prieš pasileidžiant egzemplioriui ir laiko viešą registraciją uždarytą.

## Prieš pradedant

Kad ir kurį būdą rinktumėtės, reikia trijų dalykų.

- **HTTPS pasiekiamo adreso.** Monica visas savo nuorodas rašo su `https`, o prieigos raktai veikia tik saugiu adresu. Šis puslapis naudoja `https://monica.example.com`. Visur, kur jį matote, naudokite savo adresą.
- **Kažko, kas to adreso HTTPS užklausas priima.** Su Docker Compose tai atvirkštinis tarpinis serveris prieš konteinerį. Iš šaltinio kodo tai jūsų žiniatinklio serveris su liudijimu.
- **Šifravimo rakto.** Monica juo užšifruoja dalį to, ką saugo. Sugeneruokite jį dabar ir pasilikite:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Laikykite rakto kopiją ne serveryje. Jei jį prarasite, to, ką Monica užšifravo, nebebus galima perskaityti, ir jokia duomenų bazės atsarginė kopija jo negrąžins. @doc(hosting.configuration) paaiškina, ką raktas saugo.
:::

## Diegimas su Docker Compose

Serveryje reikia Docker su Compose papildiniu. Projektas savo vaizdą skelbia GitHub konteinerių registre kaip `ghcr.io/monicahq/monica`. Šis puslapis naudoja žymą `main-apache`, kurioje yra dabartinė Monica versija su Apache žiniatinklio serveriu.

Egzempliorių sudaro keturi konteineriai, visi aprašyti viename faile:

- `app` atsako naršyklei. Pasileisdamas jis taip pat atnaujina duomenų bazę.
- `queue` atlieka darbą fone, pavyzdžiui, siunčia laišką.
- `cron` paleidžia darbus, vykstančius nustatytu laiku, pavyzdžiui, priminimus.
- `database` yra MySQL serveris.

Pirmi trys paleidžia tą patį vaizdą ir turi gauti tuos pačius nustatymus, ypač tą patį raktą, minėtą aukščiau. Toliau pateikti failai tuo pasirūpina.

::::steps
:::step title="Sukurkite aplanką"
Serveryje sukurkite egzemplioriaus aplanką ir dirbkite jame.

```
mkdir monica
cd monica
```
:::

:::step title="Parašykite nustatymus"
Tame aplanke sukurkite failą `.env`. Įrašykite į jį savo raktą, adresą ir duomenų bazės slaptažodį. Pasirinkite ilgą slaptažodį iš raidžių ir skaitmenų.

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

:::step title="Parašykite Compose failą"
Šalia jo sukurkite failą `compose.yaml`.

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

:::step title="Paleiskite egzempliorių"
Paleiskite konteinerius, tada stebėkite, kaip pirmasis paruošia duomenų bazę.

```
docker compose up -d
docker compose logs -f app
```

Pirmas paleidimas trunka minutę ar dvi. Kai žurnale matysite, kad Apache pasileido, paspauskite Ctrl+C, kad išeitumėte iš žurnalo. Konteineriai toliau veikia.
:::

:::step title="Prieš jį pastatykite HTTPS"
Konteineris `app` klausosi serverio prievado 8080, tik pačiam serveriui. Nukreipkite į jį savo atvirkštinį tarpinį serverį. Su Caddy, kuris liudijimą gauna pats, visa konfigūracija yra tokia:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Atidarykite `https://monica.example.com`. Turėtumėte pamatyti Monica prisijungimo ekraną.

### Ką nulemia šie du failai

- **`MONICA_SELF_HOSTED=true`** panaikina seifų, kontaktų ir saugyklos apribojimus. Be jo kiekvienai paskyrai galioja nemokamo plano apribojimai monicahq.com.
- **`APP_TRUSTED_PROXIES=*`** liepia Monica tikėti tuo, ką atvirkštinis tarpinis serveris sako apie kiekvieną užklausą. Čia tai saugu, nes prievadas atviras tik pačiam serveriui, todėl konteinerį pasiekti gali tik jūsų tarpinis serveris. Jei prievadą atversite plačiau, nurodykite savo tarpinio serverio adresą.
- **`QUEUE_CONNECTION=database`** atiduoda darbą fone konteineriui `queue`. Vien vaizdas tą darbą atliktų žmonėms laukiant ekrane.
- **Tomas `storage`** laiko žmonių pridėtus failus ir raktus, kuriuos Monica sugeneruoja sau. Tomas `database` laiko viską kita. Pašalinus bet kurį iš jų, duomenys sunaikinami.

:::warning
`docker compose down` palieka jūsų duomenis. `docker compose down --volumes` ištrina abu tomus ir kartu kiekvieną egzemplioriaus paskyrą.
:::

Pakeitę nustatymą `.env`, dar kartą paleiskite `docker compose up -d`. Compose iš naujo sukuria konteinerius su naujomis reikšmėmis.

Norėdami paleisti Monica komandą, pavyzdžiui, tą, kuri paskiria administratorių, paleiskite ją konteineryje `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Jei Monica negali rašyti į savo saugyklą

Konteineryje Monica veikia kaip naudotojas `www-data`. Iki 2026 m. gruodžio 16 d. paskelbti vaizdai naudojo kitą naudotoją, ir tomo `storage` failai vis dar priklauso jam. Atnaujinus iš tokio vaizdo, konteineris `app` vis paleidžiamas iš naujo, o jo žurnale rašoma, kad Monica negali rašyti į savo saugyklą.

Priskirkite failus naujajam naudotojui, tada vėl paleiskite Monica:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Tai pakeičia failų savininką, o ne jų turinį. Tą patį padarykite ir atkūrę tomo atsarginę kopiją, sukurtą su ankstesniu vaizdu.

### Palaikykite Monica įkeltą su FrankenPHP

Vaizdas `main-apache` Monica paleidžia iš naujo kiekvienai užklausai. Projektas taip pat skelbia `main-octane-frankenphp`, kuris Monica paleidžia vieną kartą, laiko atmintyje ir iš ten atsako į kiekvieną užklausą. Rinkitės jį, jei norite sutaupyti serveriui to pasikartojančio darbo. Jei neturite priežasties keisti, likite prie `main-apache`: abu vykdo tą pačią Monica.

Šis vaizdas atsako tik naršyklei. Konteineriai `queue` ir `cron` lieka su vaizdu `main-apache`. Faile `compose.yaml` naują vaizdą skirkite `app`, o kituose dviejuose nurodykite ankstesnįjį:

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

Pakeiskite tik eilutes `image`, o likusią failo dalį palikite kaip yra. Tada paleiskite `docker compose up -d`. Jūsų duomenys lieka savo vietoje, o grįžti galite atkūrę ankstesnes eilutes.

## Diegimas iš šaltinio kodo

### Ko reikia serveriui

| Programinė įranga | Versija | Kam skirta |
| --- | --- | --- |
| PHP | 8.4 ar naujesnė, su PHP-FPM | Paleidžia Monica |
| Composer | 2 | Įdiegia PHP paketus |
| Bun | Versija, nurodyta `package.json` skiltyje `packageManager` | Vieną kartą sukompiliuoja stilius ir scenarijus |
| Git | Bet kuri neseniai išleista versija | Parsisiunčia kodą |
| Žiniatinklio serveris | nginx, Apache arba Caddy | Atsako per HTTPS ir perduoda užklausas PHP |
| Duomenų bazė | SQLite, MySQL, MariaDB arba PostgreSQL | Laiko viską, ką žmonės įrašo |

PHP taip pat reikia plėtinių, tarp jų `bcmath`, `curl`, `intl`, `mbstring` ir `sodium`. Šio sąrašo tikrinti rankomis nereikia: toliau pateiktų žingsnių komanda nurodo trūkstamus. Composer netikrina dar trijų, kuriuos turi paskelbtas vaizdas, todėl įdiekite ir juos: `gd`, `zip` ir jūsų duomenų bazės PDO tvarkyklę (`pdo_sqlite`, `pdo_mysql` arba `pdo_pgsql`). `php -m` parodo, ką turi jūsų PHP.

Žingsniai Monica įdiegia į `/var/www/monica` ir daro prielaidą, kad žiniatinklio serveris veikia kaip naudotojas `www-data`. Abu pritaikykite savo serveriui.

::::steps
:::step title="Parsisiųskite kodą"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Įdiekite PHP paketus"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Pirmoji komanda išvardija, ko jūsų PHP trūksta. Įdiekite trūkstamus plėtinius, tada paleiskite antrąją.
:::

:::step title="Parašykite nustatymus"
Nukopijuokite pavyzdinį failą, tada atidarykite `.env` redaktoriuje.

```
cp .env.example .env
```

Pakeiskite šias eilutes:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Palikite `MONICA_SELF_HOSTED=true` tokį, koks yra pavyzdiniame faile. Jis panaikina seifų, kontaktų ir saugyklos apribojimus.

Pavyzdiniame faile naudojamas SQLite, kuriam duomenų bazės serverio nereikia. Jei norite naudoti MySQL, MariaDB ar PostgreSQL, nustatykite `DB_CONNECTION` ir užpildykite po juo esančias `DB_` eilutes. @doc(hosting.configuration) išvardija kiekvieną nustatymą.
:::

:::step title="Sukompiliuokite stilius ir scenarijus"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Paruoškite duomenų bazę ir programą"
Paleiskite dvi sąrankos komandos dalis šia tvarka.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Pirmoji susieja saugyklos aplanką, sukuria raktus, pasirašančius DI asistentų atpažinimo ženklus, ir sukompiliuoja konfigūraciją. Antroji sukuria lenteles ir užpildo informacinius duomenis, pavyzdžiui, prekyvietės kategorijas. Abi iki minutės laukia duomenų bazės, kuri dar paleidžiama, ir sukuria SQLite failą, jei jo nėra.
:::

:::step title="Atiduokite failus žiniatinklio serveriui"
Žiniatinklio serveris turi galėti rašyti dviejuose aplankuose ir duomenų bazės aplanke, jei naudojate SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Nuo šiol kiekvieną komandą `php artisan` paleiskite kaip tą naudotoją, prieš ją įrašydami `sudo -u www-data`. Kitu naudotoju paleista komanda palieka failus, kuriuose žiniatinklio serveris rašyti negali.
:::
::::

:::note
Monica kompiliuoja savo konfigūraciją. Kiekvieną kartą pakeitę `.env`, dar kartą paleiskite `sudo -u www-data php artisan monica:setup --build --force`, tada perkraukite eilės vykdytoją.
:::

### Nukreipkite žiniatinklio serverį į Monica

Žiniatinklio serveris turi pateikti aplanką `public` ir jokio kito, o kiekvieną užklausą, kuri nėra failas, perduoti `index.php`. Su nginx ir PHP-FPM svetainė atrodo taip:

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

PHP-FPM lizdo kelias priklauso nuo jūsų sistemos. nginx ir PHP pagal numatytąsias reikšmes priima tik mažus įkėlimus, todėl padidinkite `client_max_body_size` nginx, o `upload_max_filesize` ir `post_max_size` PHP iki failų, kuriuos žmonės pridės, dydžio. Tada pridėkite liudijimą, pavyzdžiui, su Certbot, kad adresas atsakytų per HTTPS.

:::warning
Niekada nenukreipkite žiniatinklio serverio į patį `/var/www/monica`. Tame aplanke yra `.env` su jūsų raktu ir slaptažodžiais, ir žiniatinklio serveris atiduotų jį kiekvienam, kas paprašys.
:::

### Palaikykite darbą fone

Šalia žiniatinklio serverio turi veikti du dalykai. Be jų neišeina nė vienas laiškas ir nesiunčiamas joks priminimas.

**Eilės vykdytojas** yra procesas, kuris niekada nesustoja. Leiskite savo sistemai jį išlaikyti gyvą. Su systemd sukurkite `/etc/systemd/system/monica-queue.service`:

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

Tada paleiskite jį dabar ir kiekvieną kartą įjungus sistemą:

```
systemctl enable --now monica-queue
```

**Planuoklis** yra komanda, kurią cron paleidžia kas minutę. Atidarykite žiniatinklio serverio naudotojo crontab su `crontab -u www-data -e` ir pridėkite šią eilutę:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Atidarykite `https://monica.example.com`. Turėtumėte pamatyti Monica prisijungimo ekraną.

## Po diegimo

Jei jūsų talpinimo tiekėjas jau sukūrė jūsų administratoriaus paskyrą, prisijunkite su el. pašto adresu ir slaptažodžiu, kuriuos pasirinkote sąrankos metu. Praleiskite tris toliau pateiktus žingsnius.

Jei kol kas niekas neturi paskyros, pirmajam administratoriui sukurti atlikite šiuos žingsnius.

::::steps
:::step title="Susikurkite paskyrą"
Atidarykite savo egzempliorių naršyklėje ir užsiregistruokite. @doc(start.create-account) tai paaiškina žingsnis po žingsnio.
:::

:::step title="Patvirtinkite el. pašto adresą"
Monica atsiunčia nuorodą adresui patvirtinti. Naujas egzempliorius laiškų nesiunčia: kiekvieną įrašo į savo žurnalą. Perskaitykite nuorodą ten ir atidarykite ją naršyklėje, kurioje registravotės.

Su Docker Compose:

```
docker compose logs queue app
```

Iš šaltinio kodo žurnalas yra failas `storage/logs/laravel.log`. Ieškokite eilutės, prasidedančios `Confirm my email address:`. Ją įrašo eilės vykdytojas, todėl ji atsiranda tik tada, kai vykdytojas veikia.
:::

:::step title="Paskirkite save administratoriumi"
Vadovaukitės @doc(admin.first-administrator). Su Docker Compose prieš ten pateiktą komandą įrašykite `docker compose exec app`.
:::
::::

Šios numatytosios reikšmės taikomos, kai Monica įdiegiate patys. Jūsų talpinimo tiekėjas gali jas pakeisti.

- **Užsiregistruoti gali kiekvienas, kas pasiekia egzempliorių.** Registracija pagal numatytąją reikšmę atvira. Administratorius ją uždaro administravimo erdvėje: žr. @doc(admin.configuration).
- **Laiškų nesiunčia**, kol nenustatote `MAIL_MAILER` ir su juo susijusių nustatymų. Dalis „El. paštas“ puslapyje @doc(hosting.configuration) juos išvardija.
- **Kai kurios galimybės išjungtos.** Tos, kurios dar kuriamos, yra už vėliavėlių, o naujame egzemplioriuje visos vėliavėlės, išskyrus vieną, išjungtos. @doc(admin.flags) parodo, kaip jas įjungti.

## Kiti žingsniai

- @doc(admin.first-administrator), kad atidarytumėte administravimo erdvę.
- @doc(hosting.configuration), kad pamatytumėte kiekvieną nustatymą ir jo numatytąją reikšmę.
- @doc(admin.flags), kad įjungtumėte galimybes, kurios dar kuriamos.

## Patikrinkite leidimo archyvą

Kiekviename GitHub leidime yra vienas archyvas ir du komponentų sąrašai. `monica-v1.2.3.tar.bz2` yra programa. `monica-v1.2.3.php.cdx.json` ir `monica-v1.2.3.js.cdx.json` išvardija į programą įtrauktus PHP paketus ir JavaScript paketus su jų versijomis ir licencijomis. Abu sąrašai yra CycloneDX formato, kurį gali skaityti saugumo įrankiai.

Archyvą pagrindžia pasirašytas GitHub teiginys. Jame nurodyta, kuri saugykla ir kuri darbo eiga sukūrė failą, todėl galite atskirti tikrą leidimą nuo kažkieno pakeistos kopijos. Kiekvienas komponentų sąrašas pateikiamas pasirašytame teiginyje apie programos archyvą. Jį patikrinate naudodami [GitHub CLI](https://cli.github.com). Pakeiskite `v1.2.3` atsisiųstu leidimu.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Kiekviena komanda išveda, kad failas patikrintas, o jei ne, nepavyksta. Nesėkmė reiškia, kad failas nėra tas, kurį sukūrė leidimas, todėl jo neįdiekite.

Norėdami patikrinti, ar komponentų sąrašas yra tas, kurį sukūrė leidimas, palyginkite jį su teiginiais apie programos archyvą. Komanda išveda `true`, kai failas atitinka vieną iš jų. Pakartokite ją su `.js.cdx.json` failu, jei tikrinate JavaScript sąrašą.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Teiginiai egzistuoja leidimams, sukurtiems viešoje saugykloje. Kitur, pavyzdžiui, jūsų pačių šakoje (fork), sukurtas leidimas turi failus be jų.
:::
