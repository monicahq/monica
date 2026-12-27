---
id: hosting.install
title: Installer Monica
description: Installez une instance de Monica avec Docker Compose à partir de l’image publiée, ou à partir des sources sur un serveur que vous gérez, puis créez le premier compte.
slug: installer-monica
section: heberger-votre-propre-instance
last_updated: 2026-12-27
---

# Installer Monica

Cette page vous mène d’un serveur vide à une instance sur laquelle vous pouvez vous connecter. Elle présente trois façons d’y arriver : avec Docker Compose, à partir de l’image que le projet publie, à partir des sources, sur un serveur que vous préparez vous-même, ou par un hébergeur.

*Pour les exploitants d’une instance auto-hébergée.*

## Choisir une façon d’installer

Toutes donnent la même Monica. Elles diffèrent par ce dont vous devez vous occuper.

- **Docker Compose.** L’image contient PHP, le serveur web et Monica elle-même. Vous écrivez deux fichiers et vous démarrez quatre conteneurs. Choisissez cette voie si Docker tourne déjà sur votre serveur, ou si vous préférez ne pas installer PHP vous-même.
- **À partir des sources.** Vous installez PHP, un serveur web et une base de données, puis vous récupérez le code et vous le compilez. Choisissez cette voie si vous gérez déjà des applications PHP sur le serveur et voulez Monica à côté.
- **Par un hébergeur.** Certains hébergeurs proposent un déploiement de Monica prêt à l’emploi. Vous n’écrivez pas les fichiers vous-même, mais c’est l’hébergeur, et non l’équipe de Monica, qui maintient cette installation. Les hébergeurs qui en proposent une :
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) gère la version Docker Compose avec sa base de données, son processus de file d’attente et son planificateur, et vous donne une adresse HTTPS privée.

## Avant de commencer

Quelle que soit la voie choisie, vous avez besoin de trois choses.

- **Une adresse servie en HTTPS.** Monica écrit tous ses liens avec `https`, et les clés d’accès ne fonctionnent que sur une adresse sécurisée. Cette page utilise `https://monica.example.com`. Utilisez votre propre adresse partout où vous la voyez.
- **Quelque chose qui répond en HTTPS pour cette adresse.** Avec Docker Compose, c’est un proxy inverse placé devant le conteneur. À partir des sources, c’est votre serveur web, avec un certificat.
- **Une clé de chiffrement.** Monica s’en sert pour chiffrer une partie de ce qu’elle stocke. Générez-en une maintenant et conservez-la :

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Gardez une copie de la clé en dehors du serveur. Si vous la perdez, ce que Monica a chiffré ne peut plus être lu, et aucune sauvegarde de la base de données ne le ramène. @doc(hosting.configuration) explique ce que la clé protège.
:::

## Installer avec Docker Compose

Il vous faut Docker avec le plugin Compose sur le serveur. Le projet publie son image sur le registre de conteneurs de GitHub, sous le nom `ghcr.io/monicahq/monica`. Cette page utilise l’étiquette `main-apache`, qui contient la version actuelle de Monica avec le serveur web Apache.

L’instance se compose de quatre conteneurs, tous décrits dans un seul fichier :

- `app` répond au navigateur. À son démarrage, il met aussi la base de données à jour.
- `queue` fait le travail en arrière-plan, comme l’envoi d’un e-mail.
- `cron` lance les tâches qui s’exécutent à heures fixes, comme les rappels.
- `database` est un serveur MySQL.

Les trois premiers utilisent la même image et doivent recevoir les mêmes réglages, la clé avant tout. Les fichiers ci-dessous s’en chargent.

::::steps
:::step title="Créer un dossier"
Créez sur le serveur un dossier pour l’instance, et travaillez depuis ce dossier.

```
mkdir monica
cd monica
```
:::

:::step title="Écrire les réglages"
Dans ce dossier, créez un fichier nommé `.env`. Mettez-y votre propre clé, votre adresse et le mot de passe de votre base de données. Choisissez un mot de passe long, fait de lettres et de chiffres.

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

:::step title="Écrire le fichier Compose"
À côté, créez un fichier nommé `compose.yaml`.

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

:::step title="Démarrer l’instance"
Démarrez les conteneurs, puis regardez le premier préparer la base de données.

```
docker compose up -d
docker compose logs -f app
```

Le premier démarrage prend une minute ou deux. Quand le journal indique qu’Apache a démarré, appuyez sur Ctrl+C pour quitter le journal. Les conteneurs continuent de tourner.
:::

:::step title="Placer HTTPS devant"
Le conteneur `app` écoute sur le port 8080 du serveur, pour le serveur seul. Pointez votre proxy inverse vers lui. Avec Caddy, qui obtient lui-même le certificat, toute la configuration tient en ceci :

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

Ouvrez `https://monica.example.com`. Vous devriez voir l’écran de connexion de Monica.

### Ce que décident les deux fichiers

- **`MONICA_SELF_HOSTED=true`** supprime les limites de coffres, de contacts et de stockage. Sans cela, les limites de la formule gratuite de monicahq.com s’appliquent à chaque compte.
- **`APP_TRUSTED_PROXIES=*`** indique à Monica de croire ce que le proxy inverse dit de chaque requête. C’est sans danger ici, car le port n’est ouvert qu’au serveur, donc seul votre proxy peut atteindre le conteneur. Si vous ouvrez le port plus largement, indiquez plutôt l’adresse de votre proxy.
- **`QUEUE_CONNECTION=database`** confie le travail en arrière-plan au conteneur `queue`. Avec l’image seule, ce travail serait fait pendant que les gens attendent devant leur écran.
- **Le volume `storage`** contient les fichiers que les gens joignent et les clés que Monica génère pour elle-même. Le volume `database` contient tout le reste. Supprimer l’un ou l’autre détruit des données.

:::warning
`docker compose down` conserve vos données. `docker compose down --volumes` supprime les deux volumes, et avec eux tous les comptes de l’instance.
:::

Quand vous modifiez un réglage dans `.env`, lancez de nouveau `docker compose up -d`. Compose recrée les conteneurs avec les nouvelles valeurs.

Pour lancer une commande de Monica, comme celle qui nomme un administrateur, exécutez-la dans le conteneur `app` :

```
docker compose exec app php artisan monica:list-flags
```

### Si Monica ne peut pas écrire dans son stockage

Monica tourne sous l’utilisateur `www-data` dans le conteneur. Les images publiées avant le 16 décembre 2026 utilisaient un autre utilisateur, et les fichiers du volume `storage` lui appartiennent encore. Après une mise à jour depuis une de ces images, le conteneur `app` redémarre sans cesse, et son journal indique que Monica ne peut pas écrire dans son stockage.

Attribuez les fichiers au nouvel utilisateur, puis redémarrez Monica :

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Cela change le propriétaire des fichiers, pas leur contenu. Faites de même après avoir restauré une sauvegarde du volume faite avec une image plus ancienne.

### Garder Monica chargée avec FrankenPHP

L’image `main-apache` démarre Monica à nouveau pour chaque requête. Le projet publie aussi `main-octane-frankenphp`, qui démarre Monica une seule fois, la garde en mémoire et répond à chaque requête depuis celle-ci. Choisissez-la si vous voulez épargner au serveur ce travail répété. Restez sur `main-apache` si vous n’avez aucune raison de changer : les deux font tourner la même Monica.

Cette image répond au navigateur et à rien d’autre. Les conteneurs `queue` et `cron` gardent l’image `main-apache`. Dans `compose.yaml`, donnez la nouvelle image à `app` et nommez l’ancienne dans les deux autres :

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

Ne changez que les lignes `image` et laissez le reste du fichier tel quel. Puis lancez `docker compose up -d`. Vos données restent où elles sont, et vous pouvez revenir en arrière en rétablissant les anciennes lignes.

## Installer à partir des sources

### Ce dont le serveur a besoin

| Logiciel | Version | À quoi il sert |
| --- | --- | --- |
| PHP | 8.4 ou plus récent, avec PHP-FPM | Exécute Monica |
| Composer | 2 | Installe les paquets PHP |
| Bun | La version indiquée sous `packageManager` dans `package.json` | Compile les styles et les scripts, une seule fois |
| Git | N’importe quelle version récente | Récupère le code |
| Un serveur web | nginx, Apache ou Caddy | Répond en HTTPS et transmet les requêtes à PHP |
| Une base de données | SQLite, MySQL, MariaDB ou PostgreSQL | Contient tout ce que les gens enregistrent |

PHP a aussi besoin d’extensions, dont `bcmath`, `curl`, `intl`, `mbstring` et `sodium`. Vous n’avez pas à vérifier cette liste à la main : une commande des étapes ci-dessous nomme celles qui manquent. Composer ne vérifie pas trois autres extensions, que l’image publiée contient, installez-les donc aussi : `gd`, `zip`, et le pilote PDO de votre base de données (`pdo_sqlite`, `pdo_mysql` ou `pdo_pgsql`). `php -m` liste ce que votre PHP possède.

Les étapes installent Monica dans `/var/www/monica` et supposent que le serveur web tourne sous l’utilisateur `www-data`. Adaptez les deux à votre serveur.

::::steps
:::step title="Récupérer le code"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="Installer les paquets PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

La première commande liste ce qui manque à votre PHP. Installez les extensions manquantes, puis lancez la seconde.
:::

:::step title="Écrire les réglages"
Copiez le fichier d’exemple, puis ouvrez `.env` dans un éditeur.

```
cp .env.example .env
```

Modifiez ces lignes :

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

Laissez `MONICA_SELF_HOSTED=true` tel que le fichier d’exemple le donne. Cela supprime les limites de coffres, de contacts et de stockage.

Le fichier d’exemple utilise SQLite, qui n’a besoin d’aucun serveur de base de données. Pour utiliser MySQL, MariaDB ou PostgreSQL, réglez `DB_CONNECTION` et remplissez les lignes `DB_` qui suivent. @doc(hosting.configuration) liste tous les réglages.
:::

:::step title="Compiler les styles et les scripts"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Préparer la base de données et l’application"
Lancez les deux moitiés de la commande d’installation, dans cet ordre.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

La première relie le dossier de stockage, crée les clés qui signent les jetons des assistants IA, et compile la configuration. La seconde crée les tables et remplit les données de référence, comme les catégories de la place de marché. Toutes deux attendent jusqu’à une minute une base de données encore en cours de démarrage, et créent le fichier SQLite quand il n’existe pas.
:::

:::step title="Donner les fichiers au serveur web"
Le serveur web doit pouvoir écrire dans deux dossiers, ainsi que dans le dossier de la base de données si vous utilisez SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Désormais, lancez chaque commande `php artisan` sous cet utilisateur, avec `sudo -u www-data` devant. Une commande lancée sous un autre utilisateur laisse des fichiers que le serveur web ne peut pas écrire.
:::
::::

:::note
Monica compile sa configuration. Chaque fois que vous modifiez `.env`, lancez de nouveau `sudo -u www-data php artisan monica:setup --build --force`, puis redémarrez le processus de file d’attente.
:::

### Pointer le serveur web vers Monica

Le serveur web doit servir le dossier `public`, et aucun autre, et envoyer à `index.php` toute requête qui ne vise pas un fichier. Pour nginx avec PHP-FPM, un site ressemble à ceci :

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

Le chemin du socket PHP-FPM dépend de votre système. nginx et PHP n’acceptent par défaut que de petits envois : augmentez donc `client_max_body_size` dans nginx, et `upload_max_filesize` et `post_max_size` dans PHP, à la taille des fichiers que les gens joindront. Ajoutez ensuite un certificat, par exemple avec Certbot, pour que l’adresse réponde en HTTPS.

:::warning
Ne pointez jamais le serveur web vers `/var/www/monica` lui-même. Ce dossier contient `.env`, avec votre clé et vos mots de passe, et le serveur web le remettrait à quiconque le demande.
:::

### Garder le travail en arrière-plan en marche

Deux choses doivent tourner à côté du serveur web. Sans elles, aucun e-mail ne part et aucun rappel n’est envoyé.

**Le processus de file d’attente** ne s’arrête jamais. Laissez votre système le maintenir en vie. Avec systemd, créez `/etc/systemd/system/monica-queue.service` :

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

Démarrez-le ensuite, maintenant et à chaque démarrage de la machine :

```
systemctl enable --now monica-queue
```

**Le planificateur** est une commande que cron lance chaque minute. Ouvrez la crontab de l’utilisateur du serveur web avec `crontab -u www-data -e` et ajoutez cette ligne :

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

Ouvrez `https://monica.example.com`. Vous devriez voir l’écran de connexion de Monica.

## Après l’installation

L’instance tourne, et personne n’y a encore de compte.

::::steps
:::step title="Créer votre compte"
Ouvrez votre instance dans un navigateur et créez un compte. @doc(start.create-account) vous guide pas à pas.
:::

:::step title="Confirmer votre adresse e-mail"
Monica vous envoie par e-mail un lien pour confirmer votre adresse. Une nouvelle instance n’envoie aucun e-mail : elle écrit chacun dans son journal. Lisez le lien à cet endroit, et ouvrez-le dans le navigateur avec lequel vous avez créé votre compte.

Avec Docker Compose :

```
docker compose logs queue app
```

À partir des sources, le journal est le fichier `storage/logs/laravel.log`. Cherchez la ligne qui commence par `Confirm my email address:`. C’est le processus de file d’attente qui l’écrit : elle n’apparaît donc qu’une fois ce processus lancé.
:::

:::step title="Vous nommer administrateur"
Suivez @doc(admin.first-administrator). Avec Docker Compose, mettez `docker compose exec app` devant la commande qu’elle donne.
:::
::::

Trois choses méritent d’être connues sur une nouvelle instance :

- **Toute personne qui l’atteint peut créer un compte.** L’inscription est ouverte par défaut. Un administrateur la ferme depuis l’espace d’administration : voir @doc(admin.configuration).
- **Elle n’envoie aucun e-mail** tant que vous n’avez pas réglé `MAIL_MAILER` et les réglages qui l’accompagnent. La partie E-mail de @doc(hosting.configuration) les liste.
- **Certaines fonctionnalités sont désactivées.** Celles qui sont encore en construction se trouvent derrière des indicateurs, et tous les indicateurs sauf un sont désactivés sur une nouvelle instance. @doc(admin.flags) montre comment les activer.

## Pour aller plus loin

- @doc(admin.first-administrator) pour ouvrir l’espace d’administration.
- @doc(hosting.configuration) pour tous les réglages et leur valeur par défaut.
- @doc(admin.flags) pour activer les fonctionnalités encore en construction.

## Vérifier une archive de version

Chaque version publiée sur GitHub contient une archive et deux inventaires. `monica-v1.2.3.tar.bz2` est l’application. `monica-v1.2.3.php.cdx.json` et `monica-v1.2.3.js.cdx.json` listent les paquets PHP et les paquets JavaScript intégrés à l’application, avec leurs versions et leurs licences. Les deux inventaires sont au format CycloneDX, que les outils de sécurité savent lire.

L’archive est couverte par une déclaration signée par GitHub. Elle indique quel dépôt et quel workflow ont produit le fichier, ce qui permet de distinguer une version authentique d’une copie modifiée. Chaque inventaire est porté par une déclaration signée qui concerne l’archive de l’application. Vous la vérifiez avec la [CLI GitHub](https://cli.github.com). Remplacez `v1.2.3` par la version que vous avez téléchargée.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Chaque commande indique que le fichier est vérifié, et échoue dans le cas contraire. Un échec signifie que le fichier n’est pas celui que la version a produit : ne l’installez pas.

Pour vérifier qu’un inventaire est bien celui que la version a produit, comparez-le aux déclarations qui concernent l’archive de l’application. La commande affiche `true` lorsque le fichier correspond à l’une d’elles. Recommencez avec le fichier `.js.cdx.json` pour l’inventaire JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Les déclarations existent pour les versions produites dans le dépôt public. Une version produite ailleurs, par exemple dans votre propre fork, contient les fichiers sans elles.
:::
