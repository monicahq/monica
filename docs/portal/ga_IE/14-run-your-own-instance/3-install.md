---
id: hosting.install
title: Suiteáil Monica
description: Suiteáil ásc de Monica le Docker Compose ón íomhá foilsithe, nó ó na foinsí ar fhreastalaí a bhainistíonn tú, agus ansin cruthaigh an chéad chuntas.
slug: suiteail-monica
section: rith-do-asc-fein
last_updated: 2026-12-27
---

# Suiteáil Monica

Tugann an leathanach seo thú ó fhreastalaí folamh go hásc a bhfuil tú in ann síniú isteach air. Léiríonn sé trí bhealach chuige sin: le Docker Compose, ón íomhá a fhoilsíonn an tionscadal, ó na foinsí, ar fhreastalaí a shocraíonn tú féin, nó trí sholáthraí óstála.

*D’oibreoirí ásc féin-óstáilte.*

## Roghnaigh bealach le suiteáil

Tugann siad uile an Monica céanna duit. Is é an difríocht ná an méid atá le cúram a dhéanamh de.

- **Docker Compose.** Iompraíonn an íomhá PHP, an freastalaí gréasáin agus Monica féin. Scríobhann tú dhá chomhad agus tosaíonn tú ceithre choimeádán. Roghnaigh é má ritheann Docker cheana ar d’fhreastalaí, nó más fearr leat gan PHP a shuiteáil tú féin.
- **Ó na foinsí.** Suiteálann tú PHP, freastalaí gréasáin agus bunachar sonraí, ansin faigheann tú an cód agus tógann tú é. Roghnaigh é má ritheann tú feidhmchláir PHP ar an bhfreastalaí cheana agus Monica a bheith in aice leo uait.
- **Ó sholáthraí óstála.** Tairgeann roinnt soláthraithe imlonnú réidh de Monica. Ní scríobhann tú na comhaid tú féin, ach is é an soláthraí, ní foireann Monica, a chothabhálann an socrú sin. Soláthraithe a thairgeann ceann:
  - Ritheann [Weeny Cloud](https://weeny.cloud/deploy/monica) leagan Docker Compose lena bhunachar sonraí, a oibrí scuaine agus a sceidealóir, agus tugann sé seoladh príobháideach HTTPS duit.
  - Ritheann [Pethost](https://pethost.dev/templates/monica/) Monica le PostgreSQL, oibrí scuaine agus sceidealóir. Cruthaíonn sé do chuntas riarthóra sula dtosaíonn an t-ásc agus coinníonn sé an clárú poiblí dúnta.

## Sula dtosaíonn tú

Cibé bealach a roghnaíonn tú, teastaíonn trí rud uait.

- **Seoladh a sheirbheáiltear thar HTTPS.** Scríobhann Monica gach ceann dá naisc le `https`, agus ní oibríonn paseochracha ach ar sheoladh slán. Úsáideann an leathanach seo `https://monica.example.com`. Úsáid do sheoladh féin i ngach áit a bhfeiceann tú é.
- **Rud éigin a fhreagraíonn HTTPS don seoladh sin.** Le Docker Compose is seachfhreastalaí droim ar ais é os comhair an choimeádáin. Ó na foinsí is é do fhreastalaí gréasáin é, le teastas.
- **Eochair chriptithe.** Criptíonn Monica cuid den méid a stórálann sí leis. Gin ceann anois agus coinnigh é:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Coinnigh cóip den eochair lasmuigh den fhreastalaí. Má chailleann tú í, ní féidir an méid a chriptigh Monica a léamh a thuilleadh, agus ní thugann aon chúltaca den bhunachar sonraí ar ais é. Deir @doc(hosting.configuration) cad a chosnaíonn an eochair.
:::

## Suiteáil le Docker Compose

Teastaíonn Docker agus breiseán Compose ar an bhfreastalaí. Foilsíonn an tionscadal a íomhá ar chlár coimeádán GitHub, mar `ghcr.io/monicahq/monica`. Úsáideann an leathanach seo an lipéad `main-apache`, a choinníonn leagan reatha Monica leis an bhfreastalaí gréasáin Apache.

Is ceithre choimeádán an t-ásc, iad uile curtha síos in aon chomhad amháin:

- Freagraíonn `app` don bhrabhsálaí. Nuair a thosaíonn sé, tugann sé an bunachar sonraí cothrom le dáta freisin.
- Déanann `queue` an obair sa chúlra, mar ríomhphost a sheoladh.
- Tosaíonn `cron` an obair a ritheann ag amanna socraithe, mar meabhrúcháin.
- Is freastalaí MySQL é `database`.

Ritheann an chéad triúr an íomhá chéanna agus caithfidh siad na socruithe céanna a fháil, an eochair thar aon rud eile. Tugann na comhaid thíos aire dó sin.

::::steps
:::step title="Cruthaigh fillteán"
Cruthaigh fillteán don ásc ar an bhfreastalaí, agus oibrigh as.

```
mkdir monica
cd monica
```
:::

:::step title="Scríobh na socruithe"
Sa fhillteán sin, cruthaigh comhad darb ainm `.env`. Cuir d’eochair, do sheoladh agus do phasfhocal bunachar sonraí féin ann. Roghnaigh pasfhocal fada déanta as litreacha agus digití.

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

:::step title="Scríobh comhad Compose"
In aice leis, cruthaigh comhad darb ainm `compose.yaml`.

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

:::step title="Tosaigh an t-ásc"
Tosaigh na coimeádáin, ansin féach ar an gcéad cheann ag ullmhú an bhunachair sonraí.

```
docker compose up -d
docker compose logs -f app
```

Tógann an chéad tosú nóiméad nó dhó. Nuair a thaispeánann an loga gur thosaigh Apache, brúigh Ctrl+C chun an loga a fhágáil. Leanann na coimeádáin ag rith.
:::

:::step title="Cuir HTTPS os a chomhair"
Éisteann an coimeádán `app` le port 8080 den fhreastalaí, don fhreastalaí amháin. Dírigh do sheachfhreastalaí droim ar ais air. Le Caddy, a fhaigheann an teastas é féin, is é seo an chumraíocht ar fad:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Oscail `https://monica.example.com`. Ba cheart duit scáileán síniú isteach Monica a fheiceáil.

### An méid a chinneann an dá chomhad

- **`MONICA_SELF_HOSTED=true`** baineann sé na teorainneacha ar thaisceadáin, ar theagmhálaithe agus ar stóras. Gan é, baineann teorainneacha an phlean saor in aisce ar monicahq.com le gach cuntas.
- **`APP_TRUSTED_PROXIES=*`** deir sé le Monica an méid a deir an seachfhreastalaí droim ar ais faoi gach iarratas a chreidiúint. Tá sé sábháilte anseo toisc go bhfuil an port oscailte don fhreastalaí amháin, mar sin ní féidir ach le do sheachfhreastalaí an coimeádán a shroicheadh. Má osclaíonn tú an port níos leithne, tabhair seoladh do sheachfhreastalaí ina ionad.
- **`QUEUE_CONNECTION=database`** tugann sé an obair sa chúlra don choimeádán `queue`. Dhéanfadh an íomhá léi féin an obair sin agus daoine ag fanacht ar a scáileán.
- **An t-imleabhar `storage`** coinníonn sé na comhaid a cheanglaíonn daoine agus na heochracha a ghineann Monica dó féin. Coinníonn an t-imleabhar `database` gach rud eile. Scriosann baint ceachtar acu sonraí.

:::warning
Coinníonn `docker compose down` do shonraí. Scriosann `docker compose down --volumes` an dá imleabhar, agus leo gach cuntas ar an ásc.
:::

Nuair a athraíonn tú socrú in `.env`, rith `docker compose up -d` arís. Athchruthaíonn Compose na coimeádáin leis na luachanna nua.

Chun ordú de chuid Monica a rith, mar an ceann a ainmníonn riarthóir, rith sa choimeádán `app` é:

```
docker compose exec app php artisan monica:list-flags
```

### Mura féidir le Monica scríobh ina stóras

Ritheann Monica mar an t-úsáideoir `www-data` laistigh den choimeádán. D’úsáid íomhánna a foilsíodh roimh an 16 Nollaig 2026 úsáideoir eile, agus is leis an úsáideoir sin fós na comhaid san imleabhar `storage`. Tar éis nuashonrú ó íomhá den sórt sin, atosaíonn an coimeádán `app` arís agus arís eile, agus deir a loga nach féidir le Monica scríobh ina stóras.

Tabhair na comhaid don úsáideoir nua, ansin tosaigh Monica arís:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Athraíonn sé seo úinéir na gcomhad, ní a bhfuil iontu. Déan an rud céanna tar éis duit cúltaca den imleabhar a rinneadh le híomhá níos sine a athchóiriú.

### Coinnigh Monica luchtaithe le FrankenPHP

Tosaíonn an íomhá `main-apache` Monica arís do gach iarratas. Foilsíonn an tionscadal `main-octane-frankenphp` freisin, a thosaíonn Monica uair amháin, a choinníonn i gcuimhne í agus a fhreagraíonn gach iarratas as sin. Roghnaigh é más mian leat an obair athfhillteach sin a spáráil don fhreastalaí. Fan le `main-apache` mura bhfuil aon chúis agat athrú: ritheann an dá cheann an Monica chéanna.

Ní fhreagraíonn an íomhá seo ach don bhrabhsálaí. Coinníonn na coimeádáin `queue` agus `cron` an íomhá `main-apache`. I `compose.yaml`, tabhair an íomhá nua d’`app`, agus ainmnigh an íomhá a bhí ann roimhe sa dá cheann eile:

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

Ná hathraigh ach na línte `image` agus fág an chuid eile den chomhad mar atá. Ansin rith `docker compose up -d`. Fanann do chuid sonraí san áit a bhfuil siad, agus is féidir leat filleadh trí na seanlínte a athbhunú.

## Suiteáil ó na foinsí

### An méid a theastaíonn ón bhfreastalaí

| Bogearraí | Leagan | Cad chuige a bhfuil sé |
| --- | --- | --- |
| PHP | 8.4 nó níos déanaí, le PHP-FPM | Ritheann sé Monica |
| Composer | 2 | Suiteálann sé na pacáistí PHP |
| Bun | An leagan a ainmnítear faoi `packageManager` in `package.json` | Tógann sé na stíleanna agus na scripteanna, uair amháin |
| Git | Aon leagan le déanaí | Faigheann sé an cód |
| Freastalaí gréasáin | nginx, Apache nó Caddy | Freagraíonn sé HTTPS agus tugann sé iarratais do PHP |
| Bunachar sonraí | SQLite, MySQL, MariaDB nó PostgreSQL | Coinníonn sé gach rud a thaifeadann daoine |

Teastaíonn eisínteachtaí ó PHP freisin, ina measc `bcmath`, `curl`, `intl`, `mbstring` agus `sodium`. Ní gá duit an liosta sin a sheiceáil de láimh: ainmníonn ordú sna céimeanna thíos na cinn atá ar iarraidh. Ní sheiceálann Composer trí cinn eile, atá san íomhá fhoilsithe, mar sin suiteáil iad freisin: `gd`, `zip`, agus tiománaí PDO do bhunachar sonraí (`pdo_sqlite`, `pdo_mysql` nó `pdo_pgsql`). Liostaíonn `php -m` an méid atá ag do PHP.

Suiteálann na céimeanna Monica in `/var/www/monica` agus glacann siad leis go ritheann an freastalaí gréasáin mar an t-úsáideoir `www-data`. Oiriúnaigh an dá rud do d’fhreastalaí.

::::steps
:::step title="Faigh an cód"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Suiteáil na pacáistí PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Liostaíonn an chéad ordú an méid atá ar iarraidh ar do PHP. Suiteáil na heisínteachtaí atá ar iarraidh, ansin rith an dara ceann.
:::

:::step title="Scríobh na socruithe"
Cóipeáil an comhad samplach, ansin oscail `.env` in eagarthóir.

```
cp .env.example .env
```

Athraigh na línte seo:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Fág `MONICA_SELF_HOSTED=true` mar atá sé sa chomhad samplach. Baineann sé na teorainneacha ar thaisceadáin, ar theagmhálaithe agus ar stóras.

Úsáideann an comhad samplach SQLite, nach dteastaíonn aon fhreastalaí bunachar sonraí uaidh. Chun MySQL, MariaDB nó PostgreSQL a úsáid, socraigh `DB_CONNECTION` agus líon isteach na línte `DB_` faoi. Liostaíonn @doc(hosting.configuration) gach socrú.
:::

:::step title="Tóg na stíleanna agus na scripteanna"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Ullmhaigh an bunachar sonraí agus an feidhmchlár"
Rith an dá leath den ordú socraithe, san ord seo.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Nascann an chéad cheann an fillteán stórais, cruthaíonn sé na heochracha a shíníonn comharthaí na gcúntóirí AI, agus tiomsaíonn sé an chumraíocht. Cruthaíonn an dara ceann na táblaí agus líonann sé na sonraí tagartha, mar shampla catagóirí an mhargaidh. Fanann an dá cheann suas le nóiméad ar bhunachar sonraí atá fós ag tosú, agus cruthaíonn siad an comhad SQLite mura bhfuil ceann ann.
:::

:::step title="Tabhair na comhaid don fhreastalaí gréasáin"
Caithfidh an freastalaí gréasáin a bheith in ann scríobh i dhá fhillteán, agus san fhillteán bunachar sonraí má úsáideann tú SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

As seo amach, rith gach ordú `php artisan` mar an t-úsáideoir sin, le `sudo -u www-data` os a chomhair. Fágann ordú a ritear mar úsáideoir eile comhaid nach féidir leis an bhfreastalaí gréasáin a scríobh.
:::
::::

:::note
Tiomsaíonn Monica a chumraíocht. Gach uair a chuireann tú `.env` in eagar, rith `sudo -u www-data php artisan monica:setup --build --force` arís, ansin atosaigh an t-oibrí scuaine.
:::

### Dírigh an freastalaí gréasáin ar Monica

Caithfidh an freastalaí gréasáin an fillteán `public` a sheirbheáil, agus gan aon fhillteán eile, agus gach iarratas nach comhad é a sheoladh chuig `index.php`. Do nginx le PHP-FPM, seo an chuma a bhíonn ar shuíomh:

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

Braitheann cosán shoicéad PHP-FPM ar do chóras. Ní ghlacann nginx ná PHP ach le huaslódálacha beaga de réir réamhshocraithe, mar sin ardaigh `client_max_body_size` in nginx, agus `upload_max_filesize` agus `post_max_size` in PHP, go dtí méid na gcomhad a cheanglóidh daoine. Ansin cuir teastas leis, mar shampla le Certbot, ionas go bhfreagraíonn an seoladh thar HTTPS.

:::warning
Ná dírigh an freastalaí gréasáin ar `/var/www/monica` féin riamh. Coinníonn an fillteán sin `.env`, le d’eochair agus do phasfhocail, agus thabharfadh an freastalaí gréasáin é d’aon duine a iarrann é.
:::

### Coinnigh an obair sa chúlra ag rith

Caithfidh dhá rud a bheith ag rith in aice leis an bhfreastalaí gréasáin. Gan iad, ní fhágann aon ríomhphost agus ní sheoltar aon mheabhrúchán.

**Is próiseas é an t-oibrí scuaine** nach stopann choíche. Lig do do chóras é a choinneáil beo. Le systemd, cruthaigh `/etc/systemd/system/monica-queue.service`:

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

Ansin tosaigh é, anois agus ag gach tosú an chórais:

```
systemctl enable --now monica-queue
```

**Is ordú é an sceidealóir** a ritheann cron gach nóiméad. Oscail crontab úsáideoir an fhreastalaí gréasáin le `crontab -u www-data -e` agus cuir an líne seo leis:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Oscail `https://monica.example.com`. Ba cheart duit scáileán síniú isteach Monica a fheiceáil.

## Tar éis na suiteála

Má chruthaigh do sholáthraí óstála do chuntas riarthóra cheana, sínigh isteach leis an seoladh ríomhphoist agus an pasfhocal a roghnaigh tú le linn an tsocraithe. Léim thar na trí chéim thíos.

Mura bhfuil cuntas ag aon duine go fóill, lean na céimeanna seo chun an chéad riarthóir a chruthú.

::::steps
:::step title="Cruthaigh do chuntas"
Oscail d’ásc i mbrabhsálaí agus cláraigh. Siúlann @doc(start.create-account) tríd thú.
:::

:::step title="Deimhnigh do sheoladh ríomhphoist"
Seolann Monica nasc chugat trí ríomhphost chun do sheoladh a dheimhniú. Ní sheolann ásc nua aon ríomhphost: scríobhann sé gach ceann ina loga. Léigh an nasc ansin, agus oscail é sa bhrabhsálaí inar chláraigh tú.

Le Docker Compose:

```
docker compose logs queue app
```

Ó na foinsí, is é an loga an comhad `storage/logs/laravel.log`. Féach ar an líne a thosaíonn le `Confirm my email address:`. Scríobhann an t-oibrí scuaine í, mar sin ní thaispeánfar í ach nuair a ritheann an t-oibrí.
:::

:::step title="Ainmnigh tú féin mar riarthóir"
Lean @doc(admin.first-administrator). Le Docker Compose, cuir `docker compose exec app` os comhair an ordaithe a thugann sé.
:::
::::

Baineann na réamhshocruithe seo nuair a shuiteálann tú Monica tú féin. D’fhéadfadh do sholáthraí óstála iad a athrú.

- **Féadfaidh aon duine a shroicheann é clárú.** Tá an clárú oscailte de réir réamhshocraithe. Dúnann riarthóir é ón spás riaracháin: féach @doc(admin.configuration).
- **Ní sheolann sé aon ríomhphost** go dtí go socraíonn tú `MAIL_MAILER` agus na socruithe a théann leis. Liostaíonn an chuid Ríomhphost de @doc(hosting.configuration) iad.
- **Tá roinnt cumas múchta.** Tá na cinn atá fós á dtógáil taobh thiar de bhratacha, agus tá gach bratach ach ceann amháin as ar ásc nua. Taispeánann @doc(admin.flags) conas iad a chur air.

## Na chéad chéimeanna eile

- @doc(admin.first-administrator) chun an spás riaracháin a oscailt.
- @doc(hosting.configuration) do gach socrú agus a réamhshocrú.
- @doc(admin.flags) chun na cumais atá fós á dtógáil a chur air.

## Seiceáil cartlann eisiúna

Tá cartlann amháin agus dhá fhardal i ngach eisiúint ar GitHub. Is é `monica-v1.2.3.tar.bz2` an feidhmchlár. Liostaíonn `monica-v1.2.3.php.cdx.json` agus `monica-v1.2.3.js.cdx.json` na pacáistí PHP agus na pacáistí JavaScript a chuaigh isteach san fheidhmchlár, lena leaganacha agus lena gceadúnais. Tá an dá fhardal i bhformáid CycloneDX, rud is féidir le huirlisí slándála a léamh.

Tacaíonn ráiteas sínithe ó GitHub leis an gcartlann. Insíonn sé cén stórlann agus cén sreabhadh oibre a thóg an comhad, ionas gur féidir leat eisiúint bharántúil a idirdhealú ó chóip a athraíodh. Tá gach fardal i ráiteas sínithe faoi chartlann an fheidhmchláir. Seiceálann tú é leis an [GitHub CLI](https://cli.github.com). Cuir an leagan a d’íoslódáil tú in ionad `v1.2.3`.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Cuireann gach ordú in iúl go bhfuil an comhad fíoraithe, agus teipeann air nuair nach bhfuil. Ciallaíonn teip nach é an comhad a thóg an eisiúint é, mar sin ná suiteáil é.

Chun a sheiceáil gurb é an fardal a thóg an eisiúint é, cuir i gcomparáid é leis na ráitis faoi chartlann an fheidhmchláir. Priontálann an t-ordú `true` nuair a thagann an comhad le ceann acu. Déan arís é leis an gcomhad `.js.cdx.json` don fhardal JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Tá na ráitis ann d’eisiúintí a tógadh sa stórlann poiblí. Iompraíonn eisiúint a tógadh áit eile, mar shampla i do fhorc féin, na comhaid gan iad.
:::
