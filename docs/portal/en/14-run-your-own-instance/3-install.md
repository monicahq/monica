---
id: hosting.install
title: Install Monica
description: Install an instance of Monica with Docker Compose from the published image, or from the sources on a server you manage, then create the first account.
slug: install
section: run-your-own-instance
last_updated: 2026-12-27
---

# Install Monica

This page takes you from an empty server to an instance you can sign in to. It shows three ways to get there: with Docker Compose, from the image the project publishes, from the sources, on a server you set up yourself, or through a hosting provider.

*For operators of a self hosted instance.*

## Choose a way to install

All of these give you the same Monica. They differ in what you have to look after.

- **Docker Compose.** The image carries PHP, the web server and Monica itself. You write two files and start four containers. Choose it if Docker already runs on your server, or if you would rather not install PHP yourself.
- **From the sources.** You install PHP, a web server and a database, then fetch the code and build it. Choose it if you already run PHP applications on the server and want Monica next to them.
- **From a hosting provider.** Some providers offer a ready made deployment of Monica. You do not write the files yourself, but the provider, not the Monica team, maintains that setup. Providers that offer one:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) runs the Docker Compose version with its database, queue worker and scheduler, and gives you a private HTTPS address.
  - [Pethost](https://pethost.dev/templates/monica/) runs Monica with PostgreSQL, a queue worker and a scheduler. It creates your administrator account before the instance starts and keeps public registration closed.

## Before you start

Whichever way you choose, you need three things.

- **An address served over HTTPS.** Monica writes every one of its links with `https`, and passkeys only work on a secure address. This page uses `https://monica.example.com`. Use your own address everywhere you see it.
- **Something that answers HTTPS for that address.** With Docker Compose this is a reverse proxy in front of the container. From the sources it is your web server, with a certificate.
- **An encryption key.** Monica encrypts part of what it stores with it. Generate one now and keep it:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Keep a copy of the key outside the server. If you lose it, what Monica encrypted can no longer be read, and no backup of the database brings it back. @doc(hosting.configuration) says what the key protects.
:::

## Install with Docker Compose

You need Docker with the Compose plugin on the server. The project publishes its image on the GitHub container registry, as `ghcr.io/monicahq/monica`. This page uses the label `main-apache`, which holds the current version of Monica with the Apache web server.

The instance is made of four containers, all described in one file:

- `app` answers the browser. When it starts, it also brings the database up to date.
- `queue` does the background work, such as sending an email.
- `cron` starts the work that runs at set times, such as reminders.
- `database` is a MySQL server.

The first three run the same image and must receive the same settings, the key above all. The files below take care of that.

::::steps
:::step title="Create a folder"
Create a folder for the instance on the server, and work from it.

```
mkdir monica
cd monica
```
:::

:::step title="Write the settings"
In that folder, create a file named `.env`. Put your own key, address and database password in it. Choose a long password made of letters and digits.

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

:::step title="Write the Compose file"
Next to it, create a file named `compose.yaml`.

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

:::step title="Start the instance"
Start the containers, then watch the first one prepare the database.

```
docker compose up -d
docker compose logs -f app
```

The first start takes a minute or two. When the log shows that Apache has started, press Ctrl+C to leave the log. The containers keep running.
:::

:::step title="Put HTTPS in front of it"
The `app` container listens on port 8080 of the server, for the server alone. Point your reverse proxy at it. With Caddy, which obtains the certificate itself, the whole configuration is:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Open `https://monica.example.com`. You should see the sign in screen of Monica.

### What the two files decide

- **`MONICA_SELF_HOSTED=true`** removes the limits on vaults, contacts and storage. Without it, the limits of the free plan on monicahq.com apply to every account.
- **`APP_TRUSTED_PROXIES=*`** tells Monica to believe what the reverse proxy says about each request. This is safe here because the port is open to the server alone, so only your proxy can reach the container. If you open the port wider, give the address of your proxy instead.
- **`QUEUE_CONNECTION=database`** hands the background work to the `queue` container. The image alone would do that work while people wait on their screen.
- **The `storage` volume** holds the files people attach and the keys Monica generates for itself. The `database` volume holds everything else. Removing either one destroys data.

:::warning
`docker compose down` keeps your data. `docker compose down --volumes` deletes both volumes, and with them every account on the instance.
:::

When you change a setting in `.env`, run `docker compose up -d` again. Compose recreates the containers with the new values.

To run a command of Monica, such as the one that names an administrator, run it in the `app` container:

```
docker compose exec app php artisan monica:list-flags
```

### If Monica cannot write to its storage

Monica runs as the user `www-data` inside the container. Images published before 16 December 2026 used another user, and the files in the `storage` volume still belong to that one. After an update from such an image, the `app` container restarts again and again, and its log says that Monica cannot write to its storage.

Give the files to the new user, then start Monica again:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

This changes who owns the files, not what is in them. Do the same after you restore a backup of the volume made with an earlier image.

### Keep Monica loaded with FrankenPHP

The `main-apache` image starts Monica again for every request. The project also publishes `main-octane-frankenphp`, which starts Monica once, keeps it in memory and answers every request from there. Choose it if you want to spare the server that repeated work. Stay with `main-apache` if you have no reason to change: both run the same Monica.

This image answers the browser and nothing else. The `queue` and `cron` containers keep the `main-apache` image. In `compose.yaml`, give the new image to `app`, and name the former one in the two others:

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

Change only the `image` lines and leave the rest of the file as it is. Then run `docker compose up -d`. Your data stays where it is, and you can go back by restoring the former lines.

## Install from the sources

### What the server needs

| Software | Version | What it is for |
| --- | --- | --- |
| PHP | 8.4 or later, with PHP-FPM | Runs Monica |
| Composer | 2 | Installs the PHP packages |
| Bun | The version named under `packageManager` in `package.json` | Builds the styles and scripts, once |
| Git | Any recent version | Fetches the code |
| A web server | nginx, Apache or Caddy | Answers HTTPS and hands requests to PHP |
| A database | SQLite, MySQL, MariaDB or PostgreSQL | Holds everything people record |

PHP also needs extensions, among them `bcmath`, `curl`, `intl`, `mbstring` and `sodium`. You do not have to check that list by hand: a command in the steps below names the ones that are missing. Composer does not check three others, which the published image carries, so install them too: `gd`, `zip`, and the PDO driver of your database (`pdo_sqlite`, `pdo_mysql` or `pdo_pgsql`). `php -m` lists what your PHP has.

The steps install Monica in `/var/www/monica` and assume the web server runs as the user `www-data`. Adapt both to your server.

::::steps
:::step title="Fetch the code"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Install the PHP packages"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

The first command lists what your PHP lacks. Install the missing extensions, then run the second.
:::

:::step title="Write the settings"
Copy the example file, then open `.env` in an editor.

```
cp .env.example .env
```

Change these lines:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Leave `MONICA_SELF_HOSTED=true` as the example file has it. It removes the limits on vaults, contacts and storage.

The example file uses SQLite, which needs no database server. To use MySQL, MariaDB or PostgreSQL, set `DB_CONNECTION` and fill in the `DB_` lines under it. @doc(hosting.configuration) lists every setting.
:::

:::step title="Build the styles and scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Prepare the database and the application"
Run the two halves of the setup command, in this order.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

The first links the storage folder, creates the keys that sign the tokens of AI assistants, and compiles the configuration. The second creates the tables and fills the reference data, such as the categories of the marketplace. Both wait up to a minute for a database that is still starting, and create the SQLite file when there is none.
:::

:::step title="Give the files to the web server"
The web server must be able to write in two folders, and in the database folder if you use SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

From now on, run every `php artisan` command as that user, with `sudo -u www-data` in front of it. A command run as another user leaves files the web server cannot write.
:::
::::

:::note
Monica compiles its configuration. Each time you edit `.env`, run `sudo -u www-data php artisan monica:setup --build --force` again, then restart the queue worker.
:::

### Point the web server at Monica

The web server must serve the `public` folder, and no other, and send every request that is not a file to `index.php`. For nginx with PHP-FPM, a site looks like this:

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

The path of the PHP-FPM socket depends on your system. nginx and PHP accept only small uploads by default, so raise `client_max_body_size` in nginx, and `upload_max_filesize` and `post_max_size` in PHP, to the size of the files people will attach. Then add a certificate, for example with Certbot, so that the address answers over HTTPS.

:::warning
Never point the web server at `/var/www/monica` itself. That folder holds `.env`, with your key and your passwords, and the web server would hand it to anybody who asks.
:::

### Keep the background work running

Two things must run next to the web server. Without them, no email leaves and no reminder is sent.

**The queue worker** is a process that never stops. Let your system keep it alive. With systemd, create `/etc/systemd/system/monica-queue.service`:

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

Then start it, now and at every boot:

```
systemctl enable --now monica-queue
```

**The scheduler** is a command that cron runs every minute. Open the crontab of the web server user with `crontab -u www-data -e` and add this line:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Open `https://monica.example.com`. You should see the sign in screen of Monica.

## After the installation

If your hosting provider has already created your administrator account, sign in with the email address and password you chose during setup. Skip the three steps below.

If nobody has an account yet, follow these steps to create the first administrator.

::::steps
:::step title="Create your account"
Open your instance in a browser and sign up. @doc(start.create-account) walks you through it.
:::

:::step title="Confirm your email address"
Monica emails you a link to confirm your address. A new instance sends no email: it writes each one to its log. Read the link there, and open it in the browser you signed up in.

With Docker Compose:

```
docker compose logs queue app
```

From the sources, the log is the file `storage/logs/laravel.log`. Look for the line that starts with `Confirm my email address:`. The queue worker writes it, so it appears only once the worker runs.
:::

:::step title="Name yourself administrator"
Follow @doc(admin.first-administrator). With Docker Compose, put `docker compose exec app` in front of the command it gives.
:::
::::

These defaults apply when you install Monica yourself. Your hosting provider may change them.

- **Anybody who reaches it can sign up.** Registration is open by default. An administrator closes it from the admin space: see @doc(admin.configuration).
- **It sends no email** until you set `MAIL_MAILER` and the settings that go with it. The Email part of @doc(hosting.configuration) lists them.
- **Some capabilities are switched off.** Those that are still being built sit behind flags, and every flag but one is off on a new instance. @doc(admin.flags) shows how to switch them on.

## Next steps

- @doc(admin.first-administrator) to open the admin space.
- @doc(hosting.configuration) for every setting and its default.
- @doc(admin.flags) to switch on the capabilities that are still being built.

## Check a release archive

Every release on GitHub carries one archive and two inventories. `monica-v1.2.3.tar.bz2` is the application. `monica-v1.2.3.php.cdx.json` and `monica-v1.2.3.js.cdx.json` list the PHP packages and the JavaScript packages that went into the application, with their versions and licences. Both inventories are in the CycloneDX format, which security tools can read.

The archive is backed by a signed statement from GitHub. It says which repository and which workflow built the file, so you can tell a genuine release from a copy somebody altered. Each inventory is carried inside a signed statement about the application archive. You check it with the [GitHub CLI](https://cli.github.com). Replace `v1.2.3` with the release you downloaded.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Each command prints that the file is verified, and fails when it is not. A failure means the file is not the one the release built, so do not install it.

To check that an inventory is the one the release built, compare it with the statements about the application archive. The command prints `true` when the file matches one of them. Repeat it with the `.js.cdx.json` file for the JavaScript inventory.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
The statements exist for releases built in the public repository. A release built elsewhere, such as in your own fork, carries the files without them.
:::
