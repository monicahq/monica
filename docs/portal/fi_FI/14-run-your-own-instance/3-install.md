---
id: hosting.install
title: Asenna Monica
description: Asenna Monican instanssi Docker Composella julkaistusta kuvasta tai lähdekoodista palvelimella, jota hallitset, ja luo sitten ensimmäinen tili.
slug: asenna-monica
section: yllapida-omaa-instanssia
last_updated: 2026-12-27
---

# Asenna Monica

Tämä sivu vie sinut tyhjästä palvelimesta instanssiin, johon voit kirjautua. Se näyttää kolme tapaa: Docker Composella projektin julkaisemasta kuvasta, lähdekoodista palvelimella, jonka perustat itse, tai hosting-palvelun kautta.

*Itse isännöidyn instanssin pitäjille.*

## Valitse asennustapa

Kaikki antavat saman Monican. Ne eroavat siinä, mistä sinun on huolehdittava.

- **Docker Compose.** Kuva sisältää PHP:n, verkkopalvelimen ja Monican itsensä. Kirjoitat kaksi tiedostoa ja käynnistät neljä konttia. Valitse se, jos Docker pyörii jo palvelimellasi tai jos et halua asentaa PHP:tä itse.
- **Lähdekoodista.** Asennat PHP:n, verkkopalvelimen ja tietokannan, noudat koodin ja rakennat sen. Valitse se, jos ajat jo PHP-sovelluksia palvelimella ja haluat Monican niiden viereen.
- **Hosting-palvelusta.** Jotkin palveluntarjoajat tarjoavat valmiin Monica-käyttöönoton. Et kirjoita tiedostoja itse, mutta tuon käyttöönoton ylläpitää palveluntarjoaja, ei Monica-tiimi. Palveluntarjoajat, jotka tarjoavat sellaisen:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) ajaa Docker Compose -version tietokantoineen, jonotyöntekijöineen ja ajastimineen ja antaa sinulle yksityisen HTTPS-osoitteen.
  - [Pethost](https://pethost.dev/templates/monica/) ajaa Monicaa PostgreSQL:n, jonotyöntekijän ja ajastimen kanssa. Se luo ylläpitäjätilisi ennen instanssin käynnistymistä ja pitää julkisen rekisteröitymisen suljettuna.

## Ennen kuin aloitat

Valitsitpa minkä tavan tahansa, tarvitset kolme asiaa.

- **HTTPS:llä tarjottu osoite.** Monica kirjoittaa jokaisen linkkinsä `https`-muodossa, ja avainkoodit toimivat vain suojatussa osoitteessa. Tällä sivulla käytetään osoitetta `https://monica.example.com`. Käytä omaa osoitettasi kaikkialla, missä näet sen.
- **Jokin, mikä vastaa HTTPS:llä kyseisessä osoitteessa.** Docker Composella se on käänteinen välityspalvelin kontin edessä. Lähdekoodista se on verkkopalvelimesi varmenteineen.
- **Salausavain.** Monica salaa sillä osan siitä, minkä se tallentaa. Luo avain nyt ja säilytä se:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Säilytä avaimesta kopio palvelimen ulkopuolella. Jos kadotat sen, Monican salaamaa ei voi enää lukea, eikä mikään tietokannan varmuuskopio tuo sitä takaisin. @doc(hosting.configuration) kertoo, mitä avain suojaa.
:::

## Asenna Docker Composella

Tarvitset palvelimelle Dockerin ja Compose-liitännäisen. Projekti julkaisee kuvansa GitHubin konttirekisterissä nimellä `ghcr.io/monicahq/monica`. Tällä sivulla käytetään tunnistetta `main-apache`, joka sisältää Monican nykyisen version Apache-verkkopalvelimella.

Instanssi koostuu neljästä kontista, jotka kaikki on kuvattu yhdessä tiedostossa:

- `app` vastaa selaimelle. Käynnistyessään se päivittää myös tietokannan ajan tasalle.
- `queue` tekee taustatyön, kuten sähköpostin lähettämisen.
- `cron` käynnistää työn, joka ajetaan tiettyinä aikoina, kuten muistutukset.
- `database` on MySQL-palvelin.

Kolme ensimmäistä ajavat samaa kuvaa ja niiden on saatava samat asetukset, ennen kaikkea yllä oleva avain. Alla olevat tiedostot huolehtivat siitä.

::::steps
:::step title="Luo kansio"
Luo instanssille kansio palvelimelle ja työskentele siinä.

```
mkdir monica
cd monica
```
:::

:::step title="Kirjoita asetukset"
Luo kansioon tiedosto nimeltä `.env`. Kirjoita siihen oma avaimesi, osoitteesi ja tietokannan salasana. Valitse pitkä salasana, joka koostuu kirjaimista ja numeroista.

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

:::step title="Kirjoita Compose-tiedosto"
Sen viereen luo tiedosto nimeltä `compose.yaml`.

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

:::step title="Käynnistä instanssi"
Käynnistä kontit ja seuraa sitten, kun ensimmäinen valmistelee tietokannan.

```
docker compose up -d
docker compose logs -f app
```

Ensimmäinen käynnistys kestää minuutin tai kaksi. Kun loki näyttää, että Apache on käynnistynyt, poistu lokista painamalla Ctrl+C. Kontit jatkavat toimintaansa.
:::

:::step title="Aseta HTTPS sen eteen"
`app`-kontti kuuntelee palvelimen porttia 8080, vain palvelimelle itselleen. Osoita käänteinen välityspalvelimesi siihen. Caddyllä, joka hankkii varmenteen itse, koko asetus on:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Avaa `https://monica.example.com`. Sinun pitäisi nähdä Monican kirjautumisnäkymä.

### Mitä nämä kaksi tiedostoa ratkaisevat

- **`MONICA_SELF_HOSTED=true`** poistaa rajat holveilta, yhteystiedoilta ja tallennustilalta. Ilman sitä monicahq.comin ilmaisen paketin rajat pätevät jokaiseen tiliin.
- **`APP_TRUSTED_PROXIES=*`** käskee Monicaa uskomaan, mitä käänteinen välityspalvelin kertoo jokaisesta pyynnöstä. Se on tässä turvallista, koska portti on auki vain palvelimelle itselleen, joten vain välityspalvelimesi tavoittaa kontin. Jos avaat portin laajemmin, anna sen sijaan välityspalvelimesi osoite.
- **`QUEUE_CONNECTION=database`** antaa taustatyön `queue`-kontin hoidettavaksi. Pelkkä kuva tekisi tuon työn silloin, kun ihmiset odottavat ruudullaan.
- **`storage`-taltio** sisältää ihmisten liittämät tiedostot ja avaimet, jotka Monica luo itselleen. `database`-taltio sisältää kaiken muun. Kummankin poistaminen tuhoaa tietoja.

:::warning
`docker compose down` säilyttää tietosi. `docker compose down --volumes` poistaa molemmat taltiot ja niiden mukana instanssin jokaisen tilin.
:::

Kun muutat `.env`-tiedoston asetusta, aja `docker compose up -d` uudelleen. Compose luo kontit uudelleen uusilla arvoilla.

Jos haluat ajaa Monican komennon, kuten sen, joka nimeää ylläpitäjän, aja se `app`-kontissa:

```
docker compose exec app php artisan monica:list-flags
```

### Jos Monica ei voi kirjoittaa tallennustilaansa

Monica toimii kontissa käyttäjänä `www-data`. Ennen 16. joulukuuta 2026 julkaistut kuvat käyttivät toista käyttäjää, ja `storage`-taltion tiedostot kuuluvat yhä sille. Kun päivität tällaisesta kuvasta, `app`-kontti käynnistyy uudelleen yhä uudestaan, ja sen loki kertoo, ettei Monica voi kirjoittaa tallennustilaansa.

Anna tiedostot uudelle käyttäjälle ja käynnistä Monica sitten uudelleen:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Tämä muuttaa tiedostojen omistajan, ei niiden sisältöä. Tee samoin, kun olet palauttanut taltion varmuuskopion, joka on tehty vanhemmalla kuvalla.

### Pidä Monica ladattuna FrankenPHP:llä

Kuva `main-apache` käynnistää Monican uudelleen jokaista pyyntöä varten. Projekti julkaisee myös kuvan `main-octane-frankenphp`, joka käynnistää Monican kerran, pitää sen muistissa ja vastaa jokaiseen pyyntöön sieltä. Valitse se, jos haluat säästää palvelinta tältä toistuvalta työltä. Pysy kuvassa `main-apache`, jos sinulla ei ole syytä vaihtaa: molemmat ajavat samaa Monicaa.

Tämä kuva vastaa vain selaimelle eikä muulle. Kontit `queue` ja `cron` pysyvät kuvassa `main-apache`. Anna `compose.yaml`-tiedostossa uusi kuva kontille `app` ja nimeä aiempi kuva kahdelle muulle:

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

Muuta vain `image`-rivejä ja jätä muu tiedosto sellaiseksi kuin se on. Aja sitten `docker compose up -d`. Tietosi pysyvät paikallaan, ja voit palata takaisin palauttamalla aiemmat rivit.

## Asenna lähdekoodista

### Mitä palvelin tarvitsee

| Ohjelmisto | Versio | Mihin sitä tarvitaan |
| --- | --- | --- |
| PHP | 8.4 tai uudempi, PHP-FPM:llä | Ajaa Monican |
| Composer | 2 | Asentaa PHP-paketit |
| Bun | Versio, joka mainitaan `package.json`-tiedoston kohdassa `packageManager` | Rakentaa tyylit ja skriptit, kerran |
| Git | Mikä tahansa tuore versio | Noutaa koodin |
| Verkkopalvelin | nginx, Apache tai Caddy | Vastaa HTTPS:llä ja välittää pyynnöt PHP:lle |
| Tietokanta | SQLite, MySQL, MariaDB tai PostgreSQL | Sisältää kaiken, mitä ihmiset kirjaavat |

PHP tarvitsee myös laajennuksia, muun muassa `bcmath`, `curl`, `intl`, `mbstring` ja `sodium`. Sinun ei tarvitse tarkistaa listaa käsin: alla olevien vaiheiden komento nimeää puuttuvat. Composer ei tarkista kolmea muuta, jotka julkaistu kuva sisältää, joten asenna ne myös: `gd`, `zip` ja tietokantasi PDO-ajuri (`pdo_sqlite`, `pdo_mysql` tai `pdo_pgsql`). `php -m` listaa sen, mitä PHP:lläsi on.

Vaiheet asentavat Monican kansioon `/var/www/monica` ja olettavat, että verkkopalvelin ajaa käyttäjänä `www-data`. Mukauta molemmat palvelimeesi.

::::steps
:::step title="Nouda koodi"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Asenna PHP-paketit"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Ensimmäinen komento listaa, mitä PHP:ltäsi puuttuu. Asenna puuttuvat laajennukset ja aja sitten toinen.
:::

:::step title="Kirjoita asetukset"
Kopioi esimerkkitiedosto ja avaa sitten `.env` editorissa.

```
cp .env.example .env
```

Muuta nämä rivit:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Jätä `MONICA_SELF_HOSTED=true` sellaiseksi kuin esimerkkitiedostossa on. Se poistaa rajat holveilta, yhteystiedoilta ja tallennustilalta.

Esimerkkitiedosto käyttää SQLitea, joka ei tarvitse tietokantapalvelinta. Jos haluat käyttää MySQL:ää, MariaDB:tä tai PostgreSQL:ää, aseta `DB_CONNECTION` ja täytä sen alla olevat `DB_`-rivit. @doc(hosting.configuration) listaa jokaisen asetuksen.
:::

:::step title="Rakenna tyylit ja skriptit"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Valmistele tietokanta ja sovellus"
Aja asennuskomennon kaksi puoliskoa tässä järjestyksessä.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Ensimmäinen linkittää tallennuskansion, luo avaimet, jotka allekirjoittavat tekoälyavustajien tunnisteet, ja kääntää asetukset. Toinen luo taulut ja täyttää viitetiedot, kuten markkinapaikan kategoriat. Molemmat odottavat enintään minuutin tietokantaa, joka on vielä käynnistymässä, ja luovat SQLite-tiedoston, jos sitä ei ole.
:::

:::step title="Anna tiedostot verkkopalvelimelle"
Verkkopalvelimen on voitava kirjoittaa kahteen kansioon, ja tietokantakansioon, jos käytät SQLitea.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Tästä lähtien aja jokainen `php artisan` -komento tuona käyttäjänä, `sudo -u www-data` edessä. Toisena käyttäjänä ajettu komento jättää tiedostoja, joihin verkkopalvelin ei voi kirjoittaa.
:::
::::

:::note
Monica kääntää asetuksensa. Aina kun muokkaat `.env`-tiedostoa, aja `sudo -u www-data php artisan monica:setup --build --force` uudelleen ja käynnistä sitten jonotyöntekijä uudelleen.
:::

### Osoita verkkopalvelin Monicaan

Verkkopalvelimen on tarjottava `public`-kansio eikä mitään muuta ja ohjattava jokainen pyyntö, joka ei ole tiedosto, tiedostolle `index.php`. nginxillä ja PHP-FPM:llä sivusto näyttää tältä:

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

PHP-FPM-pistokkeen polku riippuu järjestelmästäsi. nginx ja PHP hyväksyvät oletuksena vain pieniä latauksia, joten nosta nginxissä `client_max_body_size` ja PHP:ssä `upload_max_filesize` ja `post_max_size` ihmisten liittämien tiedostojen kokoon. Lisää sitten varmenne, esimerkiksi Certbotilla, jotta osoite vastaa HTTPS:llä.

:::warning
Älä koskaan osoita verkkopalvelinta kansioon `/var/www/monica` itseensä. Se kansio sisältää `.env`-tiedoston, jossa on avaimesi ja salasanasi, ja verkkopalvelin antaisi sen kenelle tahansa, joka pyytää.
:::

### Pidä taustatyö käynnissä

Kaksi asiaa on ajettava verkkopalvelimen rinnalla. Ilman niitä mikään sähköposti ei lähde eikä mitään muistutusta lähetetä.

**Jonotyöntekijä** on prosessi, joka ei koskaan pysähdy. Anna järjestelmäsi pitää se hengissä. Luo systemdillä tiedosto `/etc/systemd/system/monica-queue.service`:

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

Käynnistä se sitten nyt ja jokaisessa käynnistyksessä:

```
systemctl enable --now monica-queue
```

**Ajastin** on komento, jonka cron ajaa joka minuutti. Avaa verkkopalvelimen käyttäjän crontab komennolla `crontab -u www-data -e` ja lisää tämä rivi:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Avaa `https://monica.example.com`. Sinun pitäisi nähdä Monican kirjautumisnäkymä.

## Asennuksen jälkeen

Jos hosting-palvelusi on jo luonut ylläpitäjätilisi, kirjaudu sisään sähköpostiosoitteella ja salasanalla, jotka valitsit asennuksen aikana. Ohita kolme alla olevaa vaihetta.

Jos kenelläkään ei ole vielä tiliä, luo ensimmäinen ylläpitäjä näillä vaiheilla.

::::steps
:::step title="Luo tilisi"
Avaa instanssisi selaimessa ja rekisteröidy. @doc(start.create-account) opastaa sinut sen läpi.
:::

:::step title="Vahvista sähköpostiosoitteesi"
Monica lähettää sinulle sähköpostilla linkin osoitteesi vahvistamiseksi. Uusi instanssi ei lähetä sähköpostia: se kirjoittaa jokaisen lokiinsa. Lue linkki sieltä ja avaa se selaimessa, jossa rekisteröidyit.

Docker Composella:

```
docker compose logs queue app
```

Lähdekoodista loki on tiedosto `storage/logs/laravel.log`. Etsi rivi, joka alkaa tekstillä `Confirm my email address:`. Jonotyöntekijä kirjoittaa sen, joten se ilmestyy vasta, kun työntekijä on käynnissä.
:::

:::step title="Nimeä itsesi ylläpitäjäksi"
Seuraa sivua @doc(admin.first-administrator). Docker Composella laita sen antaman komennon eteen `docker compose exec app`.
:::
::::

Nämä oletukset pätevät, kun asennat Monican itse. Hosting-palvelusi saattaa muuttaa niitä.

- **Kuka tahansa, joka tavoittaa sen, voi rekisteröityä.** Rekisteröityminen on oletuksena auki. Ylläpitäjä sulkee sen ylläpitoalueelta: katso @doc(admin.configuration).
- **Se ei lähetä sähköpostia**, ennen kuin asetat `MAIL_MAILER`-asetuksen ja siihen kuuluvat asetukset. @doc(hosting.configuration) -sivun Sähköposti-osa listaa ne.
- **Jotkin ominaisuudet on kytketty pois.** Ne, jotka ovat vielä työn alla, ovat ominaisuuslippujen takana, ja uudessa instanssissa jokainen lippu yhtä lukuun ottamatta on pois päältä. @doc(admin.flags) näyttää, miten ne kytketään päälle.

## Seuraavat vaiheet

- @doc(admin.first-administrator) ylläpitoalueen avaamiseksi.
- @doc(hosting.configuration) jokaiselle asetukselle ja sen oletukselle.
- @doc(admin.flags) kytkeäksesi päälle ominaisuudet, jotka ovat vielä työn alla.

## Tarkista julkaisuarkisto

Jokaiseen GitHubin julkaisuun kuuluu yksi arkisto ja kaksi luetteloa. `monica-v1.2.3.tar.bz2` on sovellus. `monica-v1.2.3.php.cdx.json` ja `monica-v1.2.3.js.cdx.json` luettelevat sovellukseen päätyneet PHP-paketit ja JavaScript-paketit versioineen ja lisensseineen. Molemmat luettelot ovat CycloneDX-muodossa, jota tietoturvatyökalut osaavat lukea.

Arkiston takana on GitHubin allekirjoittama lausuma. Se kertoo, mikä repositorio ja mikä työnkulku tuotti tiedoston, joten voit erottaa aidon julkaisun muutetusta kopiosta. Kumpikin luettelo kulkee allekirjoitetun lausuman mukana, joka koskee sovellusarkistoa. Tarkistat sen [GitHub CLI](https://cli.github.com) -työkalulla. Korvaa `v1.2.3` lataamallasi julkaisulla.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Jokainen komento ilmoittaa, että tiedosto on vahvistettu, ja epäonnistuu, jos ei ole. Epäonnistuminen tarkoittaa, ettei tiedosto ole se, jonka julkaisu tuotti, joten älä asenna sitä.

Voit tarkistaa, että luettelo on julkaisun tuottama, vertaamalla sitä sovellusarkistoa koskeviin lausumiin. Komento tulostaa `true`, kun tiedosto vastaa jotakin niistä. Toista komento `.js.cdx.json`-tiedostolla JavaScript-luetteloa varten.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Lausumat on tehty julkisessa repositoriossa tuotetuille julkaisuille. Muualla, esimerkiksi omassa forkissasi, tuotettu julkaisu sisältää tiedostot ilman niitä.
:::
