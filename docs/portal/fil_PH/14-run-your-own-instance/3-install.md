---
id: hosting.install
title: I-install ang Monica
description: Mag-install ng instance ng Monica gamit ang Docker Compose mula sa nailabas na image, o mula sa mga source sa server na ikaw ang namamahala, saka gawin ang unang account.
slug: i-install-ang-monica
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-27
---

# I-install ang Monica

Dadalhin ka ng pahinang ito mula sa walang laman na server hanggang sa instance na magagamit mo para mag-sign in. Nagpapakita ito ng tatlong paraan para makarating doon: gamit ang Docker Compose, mula sa image na inilalathala ng proyekto, mula sa mga source, sa server na ikaw mismo ang nag-set up, o sa pamamagitan ng hosting provider.

*Para sa mga operator ng self hosted na instance.*

## Pumili ng paraan ng pag-install

Iisang Monica ang ibinibigay ng lahat ng ito. Magkakaiba sila sa kung ano ang kailangan mong asikasuhin.

- **Docker Compose.** Dala ng image ang PHP, ang web server at ang Monica mismo. Dalawang file ang isusulat mo at apat na container ang sisimulan. Piliin ito kung tumatakbo na ang Docker sa server mo, o kung ayaw mong mag-install ng PHP nang mag-isa.
- **Mula sa mga source.** Ini-install mo ang PHP, isang web server at isang database, saka kinukuha ang code at binubuo ito. Piliin ito kung nagpapatakbo ka na ng mga PHP application sa server at gusto mong katabi ng mga iyon ang Monica.
- **Mula sa hosting provider.** May mga provider na nag-aalok ng nakahandang deployment ng Monica. Hindi mo isinusulat ang mga file, pero ang provider, hindi ang koponan ng Monica, ang nagpapanatili ng setup na iyon. Mga provider na nag-aalok nito:
  - Pinapatakbo ng [Weeny Cloud](https://weeny.cloud/deploy/monica) ang bersyon ng Docker Compose kasama ang database, queue worker at scheduler nito, at binibigyan ka ng pribadong HTTPS address.
  - Pinapatakbo ng [Pethost](https://pethost.dev/templates/monica/) ang Monica gamit ang PostgreSQL, isang queue worker at isang scheduler. Ginagawa nito ang administrator account mo bago magsimula ang instance at pinapanatiling sarado ang pampublikong pagpaparehistro.

## Bago ka magsimula

Anuman ang piliin mong paraan, tatlong bagay ang kailangan mo.

- **Isang address na nasa HTTPS.** Isinusulat ng Monica ang bawat link nito na may `https`, at gumagana lang ang mga passkey sa secure na address. Ginagamit ng pahinang ito ang `https://monica.example.com`. Gamitin ang sarili mong address saanman mo ito makita.
- **Isang bagay na sumasagot ng HTTPS para sa address na iyon.** Sa Docker Compose, ito ay reverse proxy sa harap ng container. Mula sa mga source, ito ay ang web server mo, na may certificate.
- **Isang encryption key.** Ine-encrypt ng Monica ang bahagi ng itinatago nito gamit ito. Gumawa ng isa ngayon at itago:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Magtabi ng kopya ng key sa labas ng server. Kung mawala mo ito, hindi na mababasa ang in-encrypt ng Monica, at walang backup ng database na makapagbabalik nito. Sinasabi ng @doc(hosting.configuration) kung ano ang pinoprotektahan ng key.
:::

## Mag-install gamit ang Docker Compose

Kailangan mo ng Docker na may Compose plugin sa server. Inilalathala ng proyekto ang image nito sa GitHub container registry, bilang `ghcr.io/monicahq/monica`. Ginagamit ng pahinang ito ang label na `main-apache`, na may hawak ng kasalukuyang bersyon ng Monica kasama ang Apache web server.

Binubuo ng apat na container ang instance, na lahat ay inilalarawan sa isang file:

- Sinasagot ng `app` ang browser. Sa pagsisimula nito, ina-update din nito ang database.
- Ginagawa ng `queue` ang trabaho sa background, gaya ng pagpapadala ng email.
- Sinisimulan ng `cron` ang trabahong tumatakbo sa takdang oras, gaya ng mga paalala.
- Ang `database` ay isang MySQL server.

Iisang image ang pinapatakbo ng unang tatlo at dapat pare-pareho ang natatanggap nilang mga setting, lalo na ang key sa itaas. Inaasikaso iyon ng mga file sa ibaba.

::::steps
:::step title="Gumawa ng folder"
Gumawa ng folder para sa instance sa server, at doon magtrabaho.

```
mkdir monica
cd monica
```
:::

:::step title="Isulat ang mga setting"
Sa folder na iyon, gumawa ng file na may pangalang `.env`. Ilagay doon ang sarili mong key, address at password ng database. Pumili ng mahabang password na gawa sa mga letra at digit.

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

:::step title="Isulat ang Compose file"
Sa tabi nito, gumawa ng file na may pangalang `compose.yaml`.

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

:::step title="Simulan ang instance"
Simulan ang mga container, saka panoorin ang una habang inihahanda nito ang database.

```
docker compose up -d
docker compose logs -f app
```

Isa o dalawang minuto ang unang pagsisimula. Kapag ipinakita ng log na nagsimula na ang Apache, pindutin ang Ctrl+C para lumabas sa log. Patuloy na tumatakbo ang mga container.
:::

:::step title="Maglagay ng HTTPS sa harap nito"
Nakikinig ang container na `app` sa port 8080 ng server, para lang sa server. Ituro ang reverse proxy mo rito. Sa Caddy, na kumukuha mismo ng certificate, ito na ang buong configuration:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Buksan ang `https://monica.example.com`. Dapat mong makita ang screen ng pag-sign in ng Monica.

### Ano ang ipinapasya ng dalawang file

- Inaalis ng **`MONICA_SELF_HOSTED=true`** ang mga limitasyon sa mga kaban, contact at storage. Kung wala ito, ang mga limitasyon ng libreng plano sa monicahq.com ang nalalapat sa bawat account.
- Sinasabi ng **`APP_TRUSTED_PROXIES=*`** sa Monica na paniwalaan ang sinasabi ng reverse proxy tungkol sa bawat request. Ligtas ito rito dahil bukas lang sa server ang port, kaya ang proxy mo lang ang makakaabot sa container. Kung mas malawak ang pagbubukas mo ng port, ibigay na lang ang address ng proxy mo.
- Ipinapasa ng **`QUEUE_CONNECTION=database`** ang trabaho sa background sa container na `queue`. Kung ang image lang, gagawin ang trabahong iyon habang naghihintay ang mga tao sa screen nila.
- Hawak ng **volume na `storage`** ang mga file na inilalagay ng mga tao at ang mga key na ginagawa ng Monica para sa sarili. Hawak ng volume na `database` ang lahat ng iba pa. Ang pag-alis ng alinman ay sumisira ng data.

:::warning
Pinapanatili ng `docker compose down` ang data mo. Binubura ng `docker compose down --volumes` ang parehong volume, at kasama nito ang bawat account sa instance.
:::

Kapag nagpalit ka ng setting sa `.env`, patakbuhin muli ang `docker compose up -d`. Muling ginagawa ng Compose ang mga container gamit ang mga bagong halaga.

Para magpatakbo ng command ng Monica, gaya ng nagtatalaga ng administrator, patakbuhin ito sa container na `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Kung hindi makasulat ang Monica sa storage nito

Tumatakbo ang Monica bilang user na `www-data` sa loob ng container. Ibang user ang ginamit ng mga image na inilathala bago ang Disyembre 16, 2026, at pag-aari pa rin ng user na iyon ang mga file sa volume na `storage`. Pagkatapos mag-update mula sa ganoong image, paulit-ulit na nagre-restart ang container na `app`, at sinasabi ng log nito na hindi makasulat ang Monica sa storage nito.

Ilipat ang mga file sa bagong user, saka simulan muli ang Monica:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Binabago nito kung sino ang may-ari ng mga file, hindi ang laman ng mga ito. Gawin din ito pagkatapos mong i-restore ang backup ng volume na ginawa gamit ang mas lumang image.

### Panatilihing naka-load ang Monica gamit ang FrankenPHP

Sinisimulan muli ng image na `main-apache` ang Monica sa bawat kahilingan. Inilalathala rin ng proyekto ang `main-octane-frankenphp`, na isang beses lang sinisimulan ang Monica, pinananatili ito sa memory at doon sinasagot ang bawat kahilingan. Piliin ito kung gusto mong iwasan ng server ang paulit-ulit na gawaing iyon. Manatili sa `main-apache` kung wala kang dahilan para magpalit: iisang Monica ang pinapatakbo ng dalawa.

Ang image na ito ay sumasagot lang sa browser at wala nang iba. Pinananatili ng mga container na `queue` at `cron` ang image na `main-apache`. Sa `compose.yaml`, ibigay ang bagong image sa `app`, at pangalanan ang dating image sa dalawa pa:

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

Ang mga linya lang ng `image` ang baguhin at iwanan ang iba pa sa file gaya ng dati. Pagkatapos, patakbuhin ang `docker compose up -d`. Nananatili kung nasaan ang data mo, at makakabalik ka sa pamamagitan ng pagbabalik ng dating mga linya.

## Mag-install mula sa mga source

### Ano ang kailangan ng server

| Software | Bersyon | Para saan ito |
| --- | --- | --- |
| PHP | 8.4 o mas bago, kasama ang PHP-FPM | Nagpapatakbo ng Monica |
| Composer | 2 | Nag-i-install ng mga PHP package |
| Bun | Ang bersyong nakapangalan sa `packageManager` sa `package.json` | Binubuo ang mga style at script, isang beses |
| Git | Anumang kamakailang bersyon | Kumukuha ng code |
| Isang web server | nginx, Apache o Caddy | Sumasagot ng HTTPS at nagpapasa ng mga request sa PHP |
| Isang database | SQLite, MySQL, MariaDB o PostgreSQL | Naglalaman ng lahat ng itinatala ng mga tao |

Kailangan din ng PHP ng mga extension, kabilang ang `bcmath`, `curl`, `intl`, `mbstring` at `sodium`. Hindi mo kailangang suriin nang mano-mano ang listahang iyon: pinapangalanan ng isang command sa mga hakbang sa ibaba ang mga nawawala. Hindi sinusuri ng Composer ang tatlo pa, na dala ng nailabas na image, kaya i-install din ang mga ito: `gd`, `zip`, at ang PDO driver ng database mo (`pdo_sqlite`, `pdo_mysql` o `pdo_pgsql`). Inililista ng `php -m` ang mayroon ang PHP mo.

Ini-install ng mga hakbang ang Monica sa `/var/www/monica` at ipinapalagay na tumatakbo ang web server bilang user na `www-data`. Iangkop ang dalawa sa server mo.

::::steps
:::step title="Kunin ang code"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="I-install ang mga PHP package"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Inililista ng unang command ang kulang sa PHP mo. I-install ang mga nawawalang extension, saka patakbuhin ang pangalawa.
:::

:::step title="Isulat ang mga setting"
Kopyahin ang halimbawang file, saka buksan ang `.env` sa isang editor.

```
cp .env.example .env
```

Baguhin ang mga linyang ito:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Iwanan ang `MONICA_SELF_HOSTED=true` kung ano ito sa halimbawang file. Inaalis nito ang mga limitasyon sa mga kaban, contact at storage.

SQLite ang gamit ng halimbawang file, na hindi nangangailangan ng database server. Para gumamit ng MySQL, MariaDB o PostgreSQL, itakda ang `DB_CONNECTION` at punan ang mga linyang `DB_` sa ilalim nito. Inililista ng @doc(hosting.configuration) ang bawat setting.
:::

:::step title="Buuin ang mga style at script"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Ihanda ang database at ang application"
Patakbuhin ang dalawang kalahati ng setup command, sa ayos na ito.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Iniuugnay ng una ang storage folder, ginagawa ang mga key na pumipirma sa mga token ng mga AI assistant, at kino-compile ang configuration. Ginagawa ng pangalawa ang mga table at pinupunan ang reference data, tulad ng mga kategorya ng marketplace. Naghihintay ang dalawa nang hanggang isang minuto para sa database na nagsisimula pa lang, at ginagawa nila ang SQLite file kapag wala pa.
:::

:::step title="Ibigay ang mga file sa web server"
Kailangang makasulat ang web server sa dalawang folder, at sa database folder kung SQLite ang gamit mo.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Mula ngayon, patakbuhin ang bawat command na `php artisan` bilang user na iyon, na may `sudo -u www-data` sa unahan. Ang command na pinatakbo bilang ibang user ay nag-iiwan ng mga file na hindi masusulatan ng web server.
:::
::::

:::note
Kino-compile ng Monica ang configuration nito. Sa tuwing mag-e-edit ka ng `.env`, patakbuhin muli ang `sudo -u www-data php artisan monica:setup --build --force`, saka i-restart ang queue worker.
:::

### Ituro ang web server sa Monica

Dapat ihain ng web server ang folder na `public`, at wala nang iba, at ipasa sa `index.php` ang bawat request na hindi file. Para sa nginx na may PHP-FPM, ganito ang itsura ng isang site:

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

Nakadepende sa sistema mo ang path ng PHP-FPM socket. Maliliit na upload lang ang tinatanggap ng nginx at PHP bilang default, kaya itaas ang `client_max_body_size` sa nginx, at ang `upload_max_filesize` at `post_max_size` sa PHP, hanggang sa laki ng mga file na ilalagay ng mga tao. Pagkatapos ay magdagdag ng certificate, halimbawa gamit ang Certbot, para sumagot ang address sa HTTPS.

:::warning
Huwag kailanman ituro ang web server sa `/var/www/monica` mismo. Naglalaman ang folder na iyon ng `.env`, kasama ang key at mga password mo, at ibibigay ito ng web server sa sinumang humingi.
:::

### Panatilihing tumatakbo ang trabaho sa background

Dalawang bagay ang dapat tumakbo sa tabi ng web server. Kung wala ang mga ito, walang lalabas na email at walang ipapadalang paalala.

**Ang queue worker** ay prosesong hindi tumitigil. Hayaang ang sistema mo ang magpanatiling buhay dito. Sa systemd, gawin ang `/etc/systemd/system/monica-queue.service`:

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

Pagkatapos ay simulan ito, ngayon at sa bawat boot:

```
systemctl enable --now monica-queue
```

**Ang scheduler** ay command na pinapatakbo ng cron kada minuto. Buksan ang crontab ng user ng web server gamit ang `crontab -u www-data -e` at idagdag ang linyang ito:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Buksan ang `https://monica.example.com`. Dapat mong makita ang screen ng pag-sign in ng Monica.

## Pagkatapos ng installation

Kung nagawa na ng hosting provider mo ang administrator account mo, mag-sign in gamit ang email address at password na pinili mo habang nagse-set up. Laktawan ang tatlong hakbang sa ibaba.

Kung wala pang account ang sinuman, sundin ang mga hakbang na ito para gawin ang unang administrator.

::::steps
:::step title="Gawin ang account mo"
Buksan ang instance mo sa browser at mag-sign up. Ginagabayan ka ng @doc(start.create-account) dito.
:::

:::step title="Kumpirmahin ang email address mo"
Nagpapadala sa iyo ang Monica ng link sa email para kumpirmahin ang address mo. Walang ipinapadalang email ang bagong instance: isinusulat nito ang bawat isa sa log. Basahin doon ang link, at buksan ito sa browser na ginamit mo sa pag-sign up.

Sa Docker Compose:

```
docker compose logs queue app
```

Mula sa mga source, ang log ay ang file na `storage/logs/laravel.log`. Hanapin ang linyang nagsisimula sa `Confirm my email address:`. Ang queue worker ang sumusulat nito, kaya lumalabas lang ito kapag tumatakbo na ang worker.
:::

:::step title="Italaga ang sarili bilang administrator"
Sundin ang @doc(admin.first-administrator). Sa Docker Compose, ilagay ang `docker compose exec app` sa unahan ng command na ibinibigay nito.
:::
::::

Nalalapat ang mga default na ito kapag ikaw mismo ang nag-i-install ng Monica. Maaaring baguhin ng hosting provider mo ang mga ito.

- **Sinumang makakaabot dito ay makakapag-sign up.** Bukas bilang default ang pagpaparehistro. Isinasara ito ng administrator mula sa espasyo ng admin: tingnan ang @doc(admin.configuration).
- **Walang ipinapadalang email** hangga’t hindi mo naitatakda ang `MAIL_MAILER` at ang mga kasamang setting nito. Inililista ang mga ito ng bahaging Email ng @doc(hosting.configuration).
- **May mga kakayahang naka-off.** Ang mga ginagawa pa ay nasa likod ng mga flag, at bawat flag maliban sa isa ay naka-off sa bagong instance. Ipinapakita ng @doc(admin.flags) kung paano i-on ang mga ito.

## Mga susunod na hakbang

- @doc(admin.first-administrator) para buksan ang espasyo ng admin.
- @doc(hosting.configuration) para sa bawat setting at default nito.
- @doc(admin.flags) para i-on ang mga kakayahang ginagawa pa.

## Suriin ang archive ng release

Bawat release sa GitHub ay may isang archive at dalawang imbentaryo. Ang `monica-v1.2.3.tar.bz2` ang application. Inililista ng `monica-v1.2.3.php.cdx.json` at `monica-v1.2.3.js.cdx.json` ang mga PHP package at JavaScript package na isinama sa application, kasama ang mga bersyon at lisensya ng mga ito. Parehong nasa format na CycloneDX ang dalawang imbentaryo, na nababasa ng mga security tool.

May lagdang pahayag mula sa GitHub na sumusuporta sa archive. Sinasabi nito kung aling repository at aling workflow ang bumuo sa file, kaya makikilala mo ang tunay na release mula sa kopyang binago ng iba. Ang bawat imbentaryo ay nakalakip sa isang lagdang pahayag tungkol sa archive ng application. Sinusuri mo ito gamit ang [GitHub CLI](https://cli.github.com). Palitan ang `v1.2.3` ng release na dinownload mo.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Iniuulat ng bawat command na na-verify ang file, at pumapalya ito kapag hindi. Ang pagpalya ay nangangahulugang hindi ang file ang binuo ng release, kaya huwag mo itong i-install.

Para suriin na ang isang imbentaryo ang binuo ng release, ihambing ito sa mga pahayag tungkol sa archive ng application. Ipinapakita ng command ang `true` kapag tumugma ang file sa isa sa mga ito. Ulitin ito gamit ang file na `.js.cdx.json` para sa imbentaryo ng JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Umiiral ang mga pahayag para sa mga release na binuo sa pampublikong repository. Ang release na binuo sa ibang lugar, gaya ng sa sarili mong fork, ay may kasamang mga file na walang ganitong pahayag.
:::
