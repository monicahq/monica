---
id: hosting.install
title: Instalar Monica
description: Instale una instancia de Monica con Docker Compose a partir de la imagen publicada, o desde las fuentes en un servidor que administre, y cree después la primera cuenta.
slug: instalar-monica
section: ejecutar-su-propia-instancia
last_updated: 2026-12-27
---

# Instalar Monica

Esta página le lleva de un servidor vacío a una instancia en la que puede iniciar sesión. Muestra tres maneras de llegar: con Docker Compose, a partir de la imagen que publica el proyecto; desde las fuentes, en un servidor que prepare usted mismo; o a través de un proveedor de alojamiento.

*Para quienes operan una instancia autoalojada.*

## Elegir una forma de instalar

Todas le dan la misma Monica. Se diferencian en lo que tiene que mantener.

- **Docker Compose.** La imagen incluye PHP, el servidor web y la propia Monica. Usted escribe dos archivos y arranca cuatro contenedores. Elíjala si Docker ya funciona en su servidor, o si prefiere no instalar PHP usted mismo.
- **Desde las fuentes.** Usted instala PHP, un servidor web y una base de datos, y luego obtiene el código y lo compila. Elíjala si ya ejecuta aplicaciones PHP en el servidor y quiere Monica junto a ellas.
- **Con un proveedor de alojamiento.** Algunos proveedores ofrecen un despliegue de Monica ya preparado. Usted no escribe los archivos, pero ese montaje lo mantiene el proveedor, no el equipo de Monica. Proveedores que ofrecen uno:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) ejecuta la versión con Docker Compose, con su base de datos, su proceso de cola y su programador de tareas, y le da una dirección HTTPS privada.
  - [Pethost](https://pethost.dev/templates/monica/) ejecuta Monica con PostgreSQL, un proceso de cola y un programador de tareas. Crea su cuenta de administrador antes de que arranque la instancia y mantiene cerrado el registro público.

## Antes de empezar

Elija la forma que elija, necesita tres cosas.

- **Una dirección servida por HTTPS.** Monica escribe todos sus enlaces con `https`, y las claves de acceso solo funcionan en una dirección segura. Esta página usa `https://monica.example.com`. Use su propia dirección allí donde la vea.
- **Algo que responda por HTTPS en esa dirección.** Con Docker Compose es un proxy inverso delante del contenedor. Desde las fuentes es su servidor web, con un certificado.
- **Una clave de cifrado.** Monica cifra con ella una parte de lo que almacena. Genere una ahora y guárdela:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Guarde una copia de la clave fuera del servidor. Si la pierde, lo que Monica cifró deja de poder leerse, y ninguna copia de seguridad de la base de datos lo recupera. @doc(hosting.configuration) explica qué protege la clave.
:::

## Instalar con Docker Compose

Necesita Docker con el complemento Compose en el servidor. El proyecto publica su imagen en el registro de contenedores de GitHub, como `ghcr.io/monicahq/monica`. Esta página usa la etiqueta `main-apache`, que contiene la versión actual de Monica con el servidor web Apache.

La instancia se compone de cuatro contenedores, todos descritos en un solo archivo:

- `app` responde al navegador. Al arrancar, también pone al día la base de datos.
- `queue` hace el trabajo en segundo plano, como enviar un correo.
- `cron` lanza el trabajo que se ejecuta a horas fijas, como los recordatorios.
- `database` es un servidor MySQL.

Los tres primeros ejecutan la misma imagen y deben recibir los mismos ajustes, sobre todo la clave anterior. Los archivos siguientes se encargan de ello.

::::steps
:::step title="Cree una carpeta"
Cree en el servidor una carpeta para la instancia y trabaje desde ella.

```
mkdir monica
cd monica
```
:::

:::step title="Escriba los ajustes"
En esa carpeta, cree un archivo llamado `.env`. Ponga en él su propia clave, su dirección y su contraseña de base de datos. Elija una contraseña larga formada por letras y dígitos.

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

:::step title="Escriba el archivo de Compose"
Junto a él, cree un archivo llamado `compose.yaml`.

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

:::step title="Arranque la instancia"
Arranque los contenedores y observe cómo el primero prepara la base de datos.

```
docker compose up -d
docker compose logs -f app
```

El primer arranque tarda uno o dos minutos. Cuando el registro muestre que Apache ha arrancado, pulse Ctrl+C para salir del registro. Los contenedores siguen funcionando.
:::

:::step title="Ponga HTTPS delante"
El contenedor `app` escucha en el puerto 8080 del servidor, solo para el propio servidor. Dirija su proxy inverso hacia él. Con Caddy, que obtiene el certificado por sí mismo, toda la configuración es:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Abra `https://monica.example.com`. Debería ver la pantalla de inicio de sesión de Monica.

### Qué deciden los dos archivos

- **`MONICA_SELF_HOSTED=true`** elimina los límites de bóvedas, contactos y almacenamiento. Sin él, los límites del plan gratuito de monicahq.com se aplican a todas las cuentas.
- **`APP_TRUSTED_PROXIES=*`** indica a Monica que se fíe de lo que el proxy inverso dice de cada solicitud. Aquí es seguro porque el puerto está abierto solo para el servidor, de modo que únicamente su proxy puede llegar al contenedor. Si abre el puerto más allá, indique en su lugar la dirección de su proxy.
- **`QUEUE_CONNECTION=database`** entrega el trabajo en segundo plano al contenedor `queue`. Con la imagen sola, ese trabajo se haría mientras la gente espera en su pantalla.
- **El volumen `storage`** guarda los archivos que adjunta la gente y las claves que Monica genera para sí misma. El volumen `database` guarda todo lo demás. Eliminar cualquiera de los dos destruye datos.

:::warning
`docker compose down` conserva sus datos. `docker compose down --volumes` elimina los dos volúmenes y, con ellos, todas las cuentas de la instancia.
:::

Cuando cambie un ajuste en `.env`, vuelva a ejecutar `docker compose up -d`. Compose recrea los contenedores con los nuevos valores.

Para ejecutar un comando de Monica, como el que nombra a un administrador, ejecútelo en el contenedor `app`:

```
docker compose exec app php artisan monica:list-flags
```

### Si Monica no puede escribir en su almacenamiento

Monica se ejecuta con el usuario `www-data` dentro del contenedor. Las imágenes publicadas antes del 16 de diciembre de 2026 usaban otro usuario, y los archivos del volumen `storage` todavía pertenecen a aquel. Después de actualizar desde una de esas imágenes, el contenedor `app` se reinicia una y otra vez, y su registro dice que Monica no puede escribir en su almacenamiento.

Asigne los archivos al nuevo usuario y vuelva a iniciar Monica:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Esto cambia el propietario de los archivos, no su contenido. Haga lo mismo después de restaurar una copia de seguridad del volumen hecha con una imagen anterior.

### Mantenga Monica en memoria con FrankenPHP

La imagen `main-apache` arranca Monica de nuevo en cada solicitud. El proyecto publica también `main-octane-frankenphp`, que arranca Monica una sola vez, lo mantiene en memoria y responde cada solicitud desde ahí. Elíjala si quiere ahorrar al servidor ese trabajo repetido. Quédese con `main-apache` si no tiene motivos para cambiar: ambas ejecutan el mismo Monica.

Esta imagen solo responde al navegador y a nada más. Los contenedores `queue` y `cron` conservan la imagen `main-apache`. En `compose.yaml`, dé la imagen nueva a `app` y nombre la anterior en los otros dos:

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

Cambie solo las líneas `image` y deje el resto del archivo como está. Después ejecute `docker compose up -d`. Sus datos siguen donde están, y puede volver atrás restaurando las líneas anteriores.

## Instalar desde las fuentes

### Qué necesita el servidor

| Software | Versión | Para qué sirve |
| --- | --- | --- |
| PHP | 8.4 o posterior, con PHP-FPM | Ejecuta Monica |
| Composer | 2 | Instala los paquetes de PHP |
| Bun | La versión indicada en `packageManager` de `package.json` | Compila los estilos y los scripts, una sola vez |
| Git | Cualquier versión reciente | Obtiene el código |
| Un servidor web | nginx, Apache o Caddy | Responde por HTTPS y pasa las solicitudes a PHP |
| Una base de datos | SQLite, MySQL, MariaDB o PostgreSQL | Guarda todo lo que registra la gente |

PHP necesita además extensiones, entre ellas `bcmath`, `curl`, `intl`, `mbstring` y `sodium`. No tiene que comprobar esa lista a mano: un comando de los pasos siguientes nombra las que faltan. Composer no comprueba otras tres, que la imagen publicada sí incluye, así que instálelas también: `gd`, `zip` y el controlador PDO de su base de datos (`pdo_sqlite`, `pdo_mysql` o `pdo_pgsql`). `php -m` enumera lo que tiene su PHP.

Los pasos instalan Monica en `/var/www/monica` y suponen que el servidor web se ejecuta con el usuario `www-data`. Adapte ambos datos a su servidor.

::::steps
:::step title="Obtenga el código"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Instale los paquetes de PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

El primer comando enumera lo que le falta a su PHP. Instale las extensiones que falten y ejecute después el segundo.
:::

:::step title="Escriba los ajustes"
Copie el archivo de ejemplo y abra después `.env` en un editor.

```
cp .env.example .env
```

Cambie estas líneas:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Deje `MONICA_SELF_HOSTED=true` tal como lo trae el archivo de ejemplo. Elimina los límites de bóvedas, contactos y almacenamiento.

El archivo de ejemplo usa SQLite, que no necesita un servidor de base de datos. Para usar MySQL, MariaDB o PostgreSQL, establezca `DB_CONNECTION` y rellene las líneas `DB_` que le siguen. @doc(hosting.configuration) enumera todos los ajustes.
:::

:::step title="Compile los estilos y los scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Prepare la base de datos y la aplicación"
Ejecute las dos mitades del comando de preparación, en este orden.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

La primera enlaza la carpeta de almacenamiento, crea las claves que firman los tokens de los asistentes de IA y compila la configuración. La segunda crea las tablas y rellena los datos de referencia, como las categorías del mercado. Ambas esperan hasta un minuto a una base de datos que aún está arrancando, y crean el archivo de SQLite si no existe.
:::

:::step title="Dé los archivos al servidor web"
El servidor web debe poder escribir en dos carpetas, y en la carpeta de la base de datos si usa SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

A partir de ahora, ejecute cada comando `php artisan` con ese usuario, con `sudo -u www-data` delante. Un comando ejecutado con otro usuario deja archivos en los que el servidor web no puede escribir.
:::
::::

:::note
Monica compila su configuración. Cada vez que edite `.env`, vuelva a ejecutar `sudo -u www-data php artisan monica:setup --build --force` y reinicie después el proceso de la cola.
:::

### Dirigir el servidor web a Monica

El servidor web debe servir la carpeta `public`, y ninguna otra, y enviar a `index.php` toda solicitud que no sea un archivo. Para nginx con PHP-FPM, un sitio se ve así:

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

La ruta del socket de PHP-FPM depende de su sistema. Por defecto, nginx y PHP aceptan solo subidas pequeñas, así que aumente `client_max_body_size` en nginx, y `upload_max_filesize` y `post_max_size` en PHP, hasta el tamaño de los archivos que adjuntará la gente. Añada después un certificado, por ejemplo con Certbot, para que la dirección responda por HTTPS.

:::warning
No dirija nunca el servidor web a `/var/www/monica` en sí. Esa carpeta contiene `.env`, con su clave y sus contraseñas, y el servidor web se lo entregaría a cualquiera que lo pida.
:::

### Mantener en marcha el trabajo en segundo plano

Dos cosas deben ejecutarse junto al servidor web. Sin ellas, no sale ningún correo y no se envía ningún recordatorio.

**El proceso de la cola** es un proceso que nunca se detiene. Deje que su sistema lo mantenga vivo. Con systemd, cree `/etc/systemd/system/monica-queue.service`:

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

Arránquelo después, ahora y en cada inicio del sistema:

```
systemctl enable --now monica-queue
```

**El programador de tareas** es un comando que cron ejecuta cada minuto. Abra el crontab del usuario del servidor web con `crontab -u www-data -e` y añada esta línea:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Abra `https://monica.example.com`. Debería ver la pantalla de inicio de sesión de Monica.

## Después de la instalación

Si su proveedor de alojamiento ya ha creado su cuenta de administrador, inicie sesión con la dirección de correo y la contraseña que eligió durante la configuración. Omita los tres pasos siguientes.

Si nadie tiene todavía una cuenta, siga estos pasos para crear al primer administrador.

::::steps
:::step title="Cree su cuenta"
Abra su instancia en un navegador y regístrese. @doc(start.create-account) le guía paso a paso.
:::

:::step title="Confirme su dirección de correo"
Monica le envía por correo un enlace para confirmar su dirección. Una instancia nueva no envía ningún correo: escribe cada uno en su registro. Lea allí el enlace y ábralo en el navegador con el que se registró.

Con Docker Compose:

```
docker compose logs queue app
```

Desde las fuentes, el registro es el archivo `storage/logs/laravel.log`. Busque la línea que empieza por `Confirm my email address:`. La escribe el proceso de la cola, así que solo aparece cuando ese proceso está en marcha.
:::

:::step title="Nómbrese administrador"
Siga @doc(admin.first-administrator). Con Docker Compose, ponga `docker compose exec app` delante del comando que da.
:::
::::

Estos valores por defecto se aplican cuando instala Monica usted mismo. Su proveedor de alojamiento puede cambiarlos.

- **Cualquiera que llegue hasta ella puede registrarse.** El registro está abierto por defecto. Un administrador lo cierra desde el espacio de administración: véase @doc(admin.configuration).
- **No envía ningún correo** hasta que establezca `MAIL_MAILER` y los ajustes que lo acompañan. La parte Correo electrónico de @doc(hosting.configuration) los enumera.
- **Algunas funcionalidades están desactivadas.** Las que aún se están construyendo están detrás de indicadores, y todos los indicadores menos uno están desactivados en una instancia nueva. @doc(admin.flags) muestra cómo activarlas.

## Pasos siguientes

- @doc(admin.first-administrator) para abrir el espacio de administración.
- @doc(hosting.configuration) para consultar cada ajuste y su valor por defecto.
- @doc(admin.flags) para activar las funcionalidades que aún se están construyendo.

## Comprobar un archivo comprimido de versión

Cada versión publicada en GitHub incluye un archivo comprimido y dos inventarios. `monica-v1.2.3.tar.bz2` es la aplicación. `monica-v1.2.3.php.cdx.json` y `monica-v1.2.3.js.cdx.json` enumeran los paquetes de PHP y los paquetes de JavaScript que se incluyeron en la aplicación, con sus versiones y sus licencias. Ambos inventarios están en formato CycloneDX, que las herramientas de seguridad pueden leer.

El archivo comprimido está respaldado por una declaración firmada por GitHub. Indica qué repositorio y qué workflow construyó el archivo, de modo que puede distinguir una versión genuina de una copia alterada. Cada inventario va dentro de una declaración firmada sobre el archivo comprimido de la aplicación. Lo comprueba con la [GitHub CLI](https://cli.github.com). Sustituya `v1.2.3` por la versión que descargó.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Cada comando indica que el archivo está verificado y falla cuando no lo está. Un fallo significa que el archivo no es el que construyó la versión, así que no lo instale.

Para comprobar que un inventario es el que construyó la versión, compárelo con las declaraciones sobre el archivo comprimido de la aplicación. El comando imprime `true` cuando el archivo coincide con una de ellas. Repítalo con el archivo `.js.cdx.json` para el inventario de JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Las declaraciones existen para las versiones construidas en el repositorio público. Una versión construida en otro lugar, por ejemplo en su propio fork, incluye los archivos sin ellas.
:::
