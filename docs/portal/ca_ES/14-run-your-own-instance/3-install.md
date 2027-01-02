---
id: hosting.install
title: Instal·la Monica
description: Instal·la una instància de Monica amb Docker Compose a partir de la imatge publicada, o des de les fonts en un servidor que gestiones, i després crea el primer compte.
slug: installa-monica
section: executa-la-teva-propia-instancia
last_updated: 2026-12-27
---

# Instal·la Monica

Aquesta pàgina et porta d’un servidor buit a una instància on pots iniciar la sessió. Mostra tres maneres d’arribar-hi: amb Docker Compose, a partir de la imatge que publica el projecte; des de les fonts, en un servidor que prepares tu; o a través d’un proveïdor d’allotjament.

*Per a qui gestiona una instància pròpia.*

## Tria una manera d’instal·lar

Totes et donen el mateix Monica. Es diferencien en el que has de vigilar.

- **Docker Compose.** La imatge porta PHP, el servidor web i el mateix Monica. Escrius dos fitxers i inicies quatre contenidors. Tria-ho si Docker ja funciona al teu servidor, o si prefereixes no instal·lar PHP pel teu compte.
- **Des de les fonts.** Instal·les PHP, un servidor web i una base de dades, i després baixes el codi i el compiles. Tria-ho si ja executes aplicacions PHP al servidor i vols Monica al costat.
- **Des d’un proveïdor d’allotjament.** Alguns proveïdors ofereixen un desplegament de Monica ja preparat. No escrius tu els fitxers, però aquesta configuració la manté el proveïdor, no l’equip de Monica. Proveïdors que n’ofereixen un:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) executa la versió de Docker Compose amb la base de dades, el treballador de cua i el planificador, i et dona una adreça HTTPS privada.
  - [Pethost](https://pethost.dev/templates/monica/) executa Monica amb PostgreSQL, un treballador de cua i un planificador. Crea el teu compte d’administrador abans que la instància arrenqui i manté tancat el registre públic.

## Abans de començar

Triïs la manera que triïs, necessites tres coses.

- **Una adreça servida per HTTPS.** Monica escriu tots els seus enllaços amb `https`, i les claus d’accés només funcionen en una adreça segura. Aquesta pàgina fa servir `https://monica.example.com`. Fes servir la teva adreça allà on la vegis.
- **Alguna cosa que respongui HTTPS per a aquesta adreça.** Amb Docker Compose és un servidor intermediari invers davant del contenidor. Des de les fonts és el teu servidor web, amb un certificat.
- **Una clau de xifratge.** Monica hi xifra part del que desa. Genera’n una ara i guarda-la:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Guarda una còpia de la clau fora del servidor. Si la perds, el que Monica ha xifrat ja no es pot llegir, i cap còpia de seguretat de la base de dades no ho recupera. @doc(hosting.configuration) explica què protegeix la clau.
:::

## Instal·la amb Docker Compose

Necessites Docker amb el connector Compose al servidor. El projecte publica la seva imatge al registre de contenidors de GitHub, com `ghcr.io/monicahq/monica`. Aquesta pàgina fa servir l’etiqueta `main-apache`, que conté la versió actual de Monica amb el servidor web Apache.

La instància es compon de quatre contenidors, tots descrits en un sol fitxer:

- `app` respon al navegador. Quan arrenca, també posa al dia la base de dades.
- `queue` fa la feina en segon pla, com enviar un correu.
- `cron` inicia la feina que s’executa a hores determinades, com els recordatoris.
- `database` és un servidor MySQL.

Els tres primers executen la mateixa imatge i han de rebre els mateixos paràmetres, sobretot la clau anterior. Els fitxers següents se n’ocupen.

::::steps
:::step title="Crea una carpeta"
Crea al servidor una carpeta per a la instància i treballa-hi des d’aquí.

```
mkdir monica
cd monica
```
:::

:::step title="Escriu els paràmetres"
En aquesta carpeta, crea un fitxer anomenat `.env`. Hi poses la teva clau, la teva adreça i la contrasenya de la base de dades. Tria una contrasenya llarga feta de lletres i xifres.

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

:::step title="Escriu el fitxer Compose"
Al costat, crea un fitxer anomenat `compose.yaml`.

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

:::step title="Inicia la instància"
Inicia els contenidors i mira com el primer prepara la base de dades.

```
docker compose up -d
docker compose logs -f app
```

El primer inici triga un minut o dos. Quan el registre mostri que Apache ha arrencat, prem Ctrl+C per sortir del registre. Els contenidors continuen executant-se.
:::

:::step title="Posa HTTPS davant"
El contenidor `app` escolta al port 8080 del servidor, només per al mateix servidor. Apunta-hi el teu servidor intermediari invers. Amb Caddy, que obté el certificat ell mateix, tota la configuració és:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Obre `https://monica.example.com`. Hauries de veure la pantalla d’inici de sessió de Monica.

### Què decideixen els dos fitxers

- **`MONICA_SELF_HOSTED=true`** elimina els límits de caixes fortes, de contactes i d’emmagatzematge. Sense això, els límits del pla gratuït de monicahq.com s’apliquen a tots els comptes.
- **`APP_TRUSTED_PROXIES=*`** diu a Monica que cregui el que l’intermediari invers diu de cada sol·licitud. Aquí és segur perquè el port només és obert per al mateix servidor, així que només el teu intermediari pot arribar al contenidor. Si obres el port més enllà, dona l’adreça del teu intermediari.
- **`QUEUE_CONNECTION=database`** passa la feina en segon pla al contenidor `queue`. Només amb la imatge, aquesta feina es faria mentre la gent espera a la pantalla.
- **El volum `storage`** conté els fitxers que la gent adjunta i les claus que Monica genera per a ell mateix. El volum `database` conté tota la resta. Eliminar-ne qualsevol destrueix dades.

:::warning
`docker compose down` conserva les teves dades. `docker compose down --volumes` esborra tots dos volums, i amb ells tots els comptes de la instància.
:::

Quan canvies un paràmetre a `.env`, torna a executar `docker compose up -d`. Compose torna a crear els contenidors amb els valors nous.

Per executar una ordre de Monica, com la que anomena un administrador, executa-la al contenidor `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Si Monica no pot escriure al seu emmagatzematge

Monica s’executa com a usuari `www-data` dins del contenidor. Les imatges publicades abans del 16 de desembre de 2026 feien servir un altre usuari, i els fitxers del volum `storage` encara pertanyen a aquell. Després d’actualitzar des d’una d’aquestes imatges, el contenidor `app` es reinicia una vegada i una altra, i el seu registre diu que Monica no pot escriure al seu emmagatzematge.

Assigna els fitxers a l’usuari nou i torna a iniciar Monica:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Això canvia el propietari dels fitxers, no el contingut. Fes el mateix després de restaurar una còpia de seguretat del volum feta amb una imatge anterior.

### Mantén Monica en memòria amb FrankenPHP

La imatge `main-apache` inicia Monica de nou a cada petició. El projecte també publica `main-octane-frankenphp`, que inicia Monica una sola vegada, el manté en memòria i respon cada petició des d’allà. Tria-la si vols estalviar al servidor aquesta feina repetida. Queda’t amb `main-apache` si no tens cap motiu per canviar: totes dues executen el mateix Monica.

Aquesta imatge només respon el navegador. Els contenidors `queue` i `cron` conserven la imatge `main-apache`. A `compose.yaml`, dona la imatge nova a `app` i anomena l’anterior als altres dos:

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

Canvia només les línies `image` i deixa la resta del fitxer tal com és. Després executa `docker compose up -d`. Les teves dades es queden on són, i pots tornar enrere restaurant les línies anteriors.

## Instal·la des de les fonts

### Què necessita el servidor

| Programari | Versió | Per a què serveix |
| --- | --- | --- |
| PHP | 8.4 o posterior, amb PHP-FPM | Executa Monica |
| Composer | 2 | Instal·la els paquets de PHP |
| Bun | La versió que indica `packageManager` a `package.json` | Compila els estils i els scripts, una sola vegada |
| Git | Qualsevol versió recent | Baixa el codi |
| Un servidor web | nginx, Apache o Caddy | Respon HTTPS i passa les sol·licituds a PHP |
| Una base de dades | SQLite, MySQL, MariaDB o PostgreSQL | Conté tot el que la gent registra |

PHP també necessita extensions, entre les quals `bcmath`, `curl`, `intl`, `mbstring` i `sodium`. No cal que revisis aquesta llista a mà: una ordre dels passos següents anomena les que falten. Composer no en comprova tres més, que la imatge publicada inclou, així que instal·la-les també: `gd`, `zip`, i el controlador PDO de la teva base de dades (`pdo_sqlite`, `pdo_mysql` o `pdo_pgsql`). `php -m` llista el que té el teu PHP.

Els passos instal·len Monica a `/var/www/monica` i suposen que el servidor web s’executa com a usuari `www-data`. Adapta’ls tots dos al teu servidor.

::::steps
:::step title="Baixa el codi"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Instal·la els paquets de PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

La primera ordre llista el que li falta al teu PHP. Instal·la les extensions que falten i executa la segona.
:::

:::step title="Escriu els paràmetres"
Copia el fitxer d’exemple i obre `.env` en un editor.

```
cp .env.example .env
```

Canvia aquestes línies:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Deixa `MONICA_SELF_HOSTED=true` tal com el té el fitxer d’exemple. Elimina els límits de caixes fortes, de contactes i d’emmagatzematge.

El fitxer d’exemple fa servir SQLite, que no necessita cap servidor de bases de dades. Per fer servir MySQL, MariaDB o PostgreSQL, estableix `DB_CONNECTION` i omple les línies `DB_` de sota. @doc(hosting.configuration) llista tots els paràmetres.
:::

:::step title="Compila els estils i els scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Prepara la base de dades i l’aplicació"
Executa les dues meitats de l’ordre de configuració, en aquest ordre.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

La primera enllaça la carpeta d’emmagatzematge, crea les claus que signen els testimonis dels assistents d’IA i compila la configuració. La segona crea les taules i omple les dades de referència, com les categories del mercat. Totes dues esperen fins a un minut una base de dades que encara s’està iniciant, i creen el fitxer SQLite quan no n’hi ha.
:::

:::step title="Dona els fitxers al servidor web"
El servidor web ha de poder escriure en dues carpetes, i a la carpeta de la base de dades si fas servir SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

A partir d’ara, executa cada ordre `php artisan` com a aquest usuari, amb `sudo -u www-data` al davant. Una ordre executada com a un altre usuari deixa fitxers que el servidor web no pot escriure.
:::
::::

:::note
Monica compila la configuració. Cada vegada que edites `.env`, torna a executar `sudo -u www-data php artisan monica:setup --build --force` i reinicia el treballador de cua.
:::

### Apunta el servidor web a Monica

El servidor web ha de servir la carpeta `public`, i cap altra, i enviar a `index.php` cada sol·licitud que no sigui un fitxer. Per a nginx amb PHP-FPM, un lloc té aquest aspecte:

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

El camí del sòcol de PHP-FPM depèn del teu sistema. nginx i PHP només accepten pujades petites per defecte, així que puja `client_max_body_size` a nginx, i `upload_max_filesize` i `post_max_size` a PHP, fins a la mida dels fitxers que la gent adjuntarà. Després afegeix un certificat, per exemple amb Certbot, perquè l’adreça respongui per HTTPS.

:::warning
No apuntis mai el servidor web a `/var/www/monica` mateix. Aquesta carpeta conté `.env`, amb la teva clau i les teves contrasenyes, i el servidor web el lliuraria a qui el demanés.
:::

### Mantén la feina en segon pla en marxa

Dues coses han d’executar-se al costat del servidor web. Sense elles, no surt cap correu i no s’envia cap recordatori.

**El treballador de cua** és un procés que no s’atura mai. Deixa que el teu sistema el mantingui viu. Amb systemd, crea `/etc/systemd/system/monica-queue.service`:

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

Després inicia’l, ara i a cada arrencada:

```
systemctl enable --now monica-queue
```

**El planificador** és una ordre que cron executa cada minut. Obre el crontab de l’usuari del servidor web amb `crontab -u www-data -e` i afegeix aquesta línia:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Obre `https://monica.example.com`. Hauries de veure la pantalla d’inici de sessió de Monica.

## Després de la instal·lació

Si el teu proveïdor d’allotjament ja ha creat el teu compte d’administrador, inicia la sessió amb l’adreça de correu i la contrasenya que vas triar durant la configuració. Salta’t els tres passos següents.

Si encara ningú no té compte, segueix aquests passos per crear el primer administrador.

::::steps
:::step title="Crea el teu compte"
Obre la teva instància en un navegador i registra’t. @doc(start.create-account) t’hi guia.
:::

:::step title="Confirma la teva adreça de correu"
Monica t’envia per correu un enllaç per confirmar l’adreça. Una instància nova no envia cap correu: escriu cadascun al seu registre. Llegeix-hi l’enllaç i obre’l al navegador en què t’has registrat.

Amb Docker Compose:

```
docker compose logs queue app
```

Des de les fonts, el registre és el fitxer `storage/logs/laravel.log`. Busca la línia que comença per `Confirm my email address:`. L’escriu el treballador de cua, així que només apareix quan el treballador s’executa.
:::

:::step title="Nomena’t administrador"
Segueix @doc(admin.first-administrator). Amb Docker Compose, posa `docker compose exec app` davant de l’ordre que dona.
:::
::::

Aquests valors per defecte s’apliquen quan instal·les Monica pel teu compte. El teu proveïdor d’allotjament els pot canviar.

- **Qualsevol persona que hi arribi s’hi pot registrar.** El registre és obert per defecte. Un administrador el tanca des de l’espai d’administració: mira @doc(admin.configuration).
- **No envia cap correu** fins que estableixes `MAIL_MAILER` i els paràmetres que l’acompanyen. La part Correu de @doc(hosting.configuration) els llista.
- **Algunes funcionalitats estan desactivades.** Les que encara s’estan construint són darrere d’indicadors, i tots els indicadors menys un estan desactivats en una instància nova. @doc(admin.flags) mostra com activar-los.

## Passos següents

- @doc(admin.first-administrator) per obrir l’espai d’administració.
- @doc(hosting.configuration) per a tots els paràmetres i el seu valor per defecte.
- @doc(admin.flags) per activar les funcionalitats que encara s’estan construint.

## Comprova un arxiu de versió

Cada versió a GitHub porta un arxiu i dos inventaris. `monica-v1.2.3.tar.bz2` és l’aplicació. `monica-v1.2.3.php.cdx.json` i `monica-v1.2.3.js.cdx.json` llisten els paquets PHP i els paquets JavaScript que han entrat a l’aplicació, amb les seves versions i llicències. Tots dos inventaris tenen el format CycloneDX, que les eines de seguretat poden llegir.

L’arxiu està avalat per una declaració signada per GitHub. Diu quin repositori i quin workflow han construït el fitxer, de manera que pots distingir una versió genuïna d’una còpia alterada. Cada inventari va dins d’una declaració signada sobre l’arxiu de l’aplicació. Ho comproves amb la [GitHub CLI](https://cli.github.com). Substitueix `v1.2.3` per la versió que has baixat.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Cada ordre imprimeix que el fitxer està verificat, i falla si no ho està. Un error vol dir que el fitxer no és el que va construir la versió, així que no l’instal·lis.

Per comprovar que un inventari és el que va construir la versió, compara’l amb les declaracions sobre l’arxiu de l’aplicació. L’ordre imprimeix `true` quan el fitxer coincideix amb una d’elles. Repeteix-la amb el fitxer `.js.cdx.json` per a l’inventari de JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Les declaracions existeixen per a les versions construïdes al repositori públic. Una versió construïda en un altre lloc, com al teu propi fork, porta els fitxers sense elles.
:::
