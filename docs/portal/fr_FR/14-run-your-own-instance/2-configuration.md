---
id: hosting.configuration
title: Référence de configuration
description: Retrouvez chaque réglage qu’une instance lit dans son environnement, avec sa valeur par défaut, ce qu’il fait, et si l’espace d’administration peut le modifier.
slug: reference-de-configuration
section: heberger-votre-propre-instance
last_updated: 2026-12-20
---

# Référence de configuration

Tous les réglages que Monica lit dans son environnement : ce qu’ils font, leur valeur par défaut, et si un administrateur peut les modifier depuis l’espace d’administration. Les réglages sans lesquels une instance ne peut pas démarrer viennent en premier.

*Pour les exploitants d’une instance auto-hébergée.*

## Comment un réglage atteint Monica

Monica lit ses réglages dans des variables d’environnement. Sur un serveur, vous les écrivez dans un fichier nommé `.env` à la racine de l’installation, en partant d’une copie de `.env.example`. Dans un conteneur, vous les transmettez au conteneur.

Monica compile sa configuration quand elle est préparée pour la production. Après avoir modifié une valeur sur un serveur, lancez de nouveau `php artisan monica:setup --build`, puis redémarrez les processus de file d’attente, qui lisent leurs réglages une seule fois, à leur démarrage.

### L’espace d’administration d’abord

Certains réglages peuvent aussi être modifiés depuis l’espace d’administration, sur l’écran **Paramètres de l’instance**. La colonne **Espace d’administration** de chaque tableau indique lesquels. Pour ceux-là :

- Une valeur enregistrée depuis l’espace d’administration l’emporte sur la valeur de l’environnement.
- Rétablir le réglage dans l’espace d’administration supprime la valeur enregistrée, et la valeur de l’environnement s’applique de nouveau.
- Un changement atteint l’application web immédiatement, et un processus de file d’attente en moins d’une minute.

@doc(admin.configuration) explique l’écran.

## Réglages dont toute instance a besoin

| Réglage | Valeur par défaut | Ce qu’il fait |
| --- | --- | --- |
| `APP_KEY` | Aucune. **Obligatoire** | La clé de chiffrement de l’instance. Voir ci-dessous. |
| `APP_URL` | `http://localhost`. **Obligatoire** | L’adresse publique de l’instance, comme `https://monica.example.com`. Monica construit ses liens à partir d’elle, et les clés d’accès sont liées à son hôte. |
| `APP_ENV` | `production` | `production` pour une instance que des gens utilisent. En dehors de `local` et `testing`, Monica écrit tous ses liens avec `https` : l’instance doit donc être servie en HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Obligatoire** | Réglez-le sur `true`. Les comptes n’ont alors aucune limite de coffres, de contacts ni de stockage, rien n’est mis en vente, et les assistants IA n’ont aucune limite de débit. Il est affiché dans l’espace d’administration et ne peut pas y être modifié. |
| `DB_CONNECTION` | `sqlite` | Quelle base de données contient les données : `sqlite`, `mysql`, `mariadb` ou `pgsql`. Voir Base de données ci-dessous. |
| `APP_TRUSTED_PROXIES` | Aucune | **Obligatoire derrière un proxy inverse.** Les adresses ou les plages des proxys placés devant l’instance, séparées par des virgules, ou `*` pour croire n’importe lequel de ceux qui se connectent. Sans ce réglage, Monica prend le proxy pour le visiteur et ignore ce que le proxy dit de la requête. |

### La clé de chiffrement

`APP_KEY` chiffre ce que Monica stocke chiffré dans sa base de données, à commencer par chaque réglage enregistré depuis l’espace d’administration, et signe les liens qu’elle envoie par e-mail.

Générez-en une avec l’une ou l’autre commande, et gardez le préfixe `base64:` :

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Donnez la même clé à tous les processus de l’instance : l’application web, le processus de file d’attente et le planificateur.

:::warning
Gardez une copie de `APP_KEY` en dehors du serveur. Si vous la perdez, ou si vous la remplacez sans garder l’ancienne comme décrit ci-dessous, les réglages enregistrés depuis l’espace d’administration et tout ce que Monica a chiffré ne peuvent plus être lus, et aucune sauvegarde de la base de données ne les ramène.
:::

Pour changer la clé, mettez la nouvelle dans `APP_KEY` et l’ancienne dans `APP_PREVIOUS_KEYS`. Monica chiffre avec la nouvelle clé et peut encore lire ce que l’ancienne a chiffré. `APP_PREVIOUS_KEYS` accepte plusieurs clés séparées par des virgules.

Les clés d’accès s’appuient sur `PASSKEYS_USER_HANDLE_SECRET`, qui prend la valeur de `APP_KEY` si vous ne le définissez pas. Avant de changer `APP_KEY`, réglez `PASSKEYS_USER_HANDLE_SECRET` sur l’ancienne clé, pour que les clés d’accès déjà enregistrées conservent le secret avec lequel elles ont été créées.

## L’application

| Réglage | Valeur par défaut | Ce qu’il fait | Espace d’administration |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Le nom affiché dans les titres de page et les e-mails. | Non |
| `APP_DEBUG` | `false` | Affiche le détail d’une erreur à l’écran. Gardez-le sur `false` sur une instance que des gens utilisent, car ce détail comprend des parties de votre configuration. | Non |
| `APP_LOCALE` | `en` | La langue utilisée quand rien n’indique celle que la personne veut. | Non |
| `APP_FALLBACK_LOCALE` | `en` | La langue utilisée pour une phrase qui n’a pas de traduction. | Non |
| `APP_TRUSTED_HOSTS` | Aucune | Des expressions régulières, séparées par des virgules, qui nomment les hôtes sur lesquels l’instance répond en plus de l’hôte de `APP_URL` et de ses sous-domaines. Une fois défini, une requête vers tout autre hôte est refusée. | Non |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Réglez-le sur `true` quand l’instance est servie par Cloudflare. Ses plages d’adresses sont alors approuvées en plus de `APP_TRUSTED_PROXIES`. Lancez `php artisan cloudflare:reload` après avoir modifié l’un ou l’autre. | Non |
| `APP_PREVIOUS_KEYS` | Aucune | Les valeurs précédentes de `APP_KEY`, séparées par des virgules. | Non |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | L’endroit où est conservé l’état de `php artisan down`. | Non |
| `MONICA_INSTANCE` | L’hôte de `APP_URL` | Le nom que l’instance indique à `/api/status`. | Non |
| `MONICA_VERSION` | La version installée | La version que l’instance indique à `/api/status`. Laissez-le non défini. | Non |
| `MONICA_COMMIT` | Le commit installé | Le commit que `monica:setup` compare pour décider si les données de référence doivent être chargées de nouveau. Laissez-le non défini. | Non |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | L’adresse des conditions d’utilisation de votre instance. | Non |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | L’adresse de la politique de confidentialité de votre instance. | Non |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Le site public vers lequel pointe l’en-tête de ce guide. | Non |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Si les moteurs de recherche peuvent référencer les pages que tout le monde peut lire : ce guide, la documentation pour les développeurs et la place de marché. Toutes les autres pages sont exclues, quelle que soit la valeur. | Non |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Aucun | Combien de jours les visites d’un lien de partage sont conservées. Vide, toutes les visites sont conservées. | Non |
| `MONICA_SUPPORT_ENABLED` | `false` | Si les gens peuvent écrire aux administrateurs depuis Monica. | Non |
| `MONICA_CHANGELOG_ENABLED` | `false` | Si l’instance affiche Nouveautés, avec ses votes et ses commentaires. | Oui |

## Base de données

| Réglage | Valeur par défaut | Ce qu’il fait |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` ou `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` pour SQLite, `laravel` sinon | Le chemin du fichier SQLite, ou le nom de la base de données. |
| `DB_HOST` | `127.0.0.1` | L’hôte du serveur de base de données. |
| `DB_PORT` | `3306`, ou `5432` pour PostgreSQL | Le port du serveur de base de données. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, vide | Le compte avec lequel Monica se connecte. |
| `DB_URL` | Aucune | Toute la connexion sous forme d’une seule adresse, à la place des réglages ci-dessus. |
| `DB_SOCKET` | Aucune | Un socket Unix, pour MySQL et MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` et `utf8mb4_unicode_ci` pour MySQL et MariaDB, `utf8` pour PostgreSQL | Le jeu de caractères et le classement de la connexion. |
| `MYSQL_ATTR_SSL_CA` | Aucune | Le fichier de l’autorité de certification, pour joindre MySQL ou MariaDB en TLS. |
| `DB_SSLMODE` | `prefer` | La façon dont PostgreSQL utilise TLS. |
| `DB_FOREIGN_KEYS` | `true` | Si SQLite fait respecter les clés étrangères. Laissez-le activé. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Combien de temps la requête d’une liste intelligente peut tourner sur MySQL, MariaDB ou PostgreSQL avant d’être abandonnée. SQLite n’a pas de limite de ce genre. |

Aucun de ces réglages ne peut être modifié depuis l’espace d’administration.

## Sessions et cache

| Réglage | Valeur par défaut | Ce qu’il fait |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | L’endroit où les sessions sont conservées : `database`, `file`, `redis` ou `memcached`. |
| `SESSION_LIFETIME` | `120` | Pendant combien de minutes une session dure sans activité. |
| `SESSION_ENCRYPT` | `false` | Si le contenu d’une session est chiffré là où il est conservé. |
| `SESSION_DOMAIN` | Aucune | Nécessaire seulement pour partager le cookie de session avec des sous-domaines. |
| `SESSION_SECURE_COOKIE` | Aucune | Réglez-le sur `true` pour n’envoyer le cookie de session qu’en HTTPS. |
| `SESSION_COOKIE` | Le nom de l’application suivi de `-session` | Le nom du cookie de session. |
| `CACHE_STORE` | `database` | L’endroit où le cache est conservé : `database`, `file`, `redis`, `memcached` ou `dynamodb`. |
| `CACHE_PREFIX` | Construit à partir de `APP_NAME` | Nécessaire seulement quand plusieurs applications partagent un même cache. |
| `PENNANT_STORE` | `database` | L’endroit où l’état des indicateurs est conservé. Laissez-le tel quel. |
| `REDIS_CLIENT` | `phpredis` | L’extension PHP avec laquelle Monica joint Redis. Laissez-la telle quelle. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Le serveur Redis, quand le cache, les sessions ou la file d’attente utilisent Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Aucune | Le compte avec lequel Monica se connecte à Redis. |
| `REDIS_URL` | Aucune | Toute la connexion Redis sous forme d’une seule adresse. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Aucune | La façon dont le cache Redis stocke ses valeurs : `php`, `igbinary`, `msgpack` ou `json`, puis `lzf`, `zstd` ou `lz4`. L’extension PHP Redis doit être compilée avec celle que vous choisissez. Lancez `php artisan cache:clear` après avoir changé l’une ou l’autre. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Le serveur Memcached, quand le cache ou les sessions l’utilisent. |

Aucun de ces réglages ne peut être modifié depuis l’espace d’administration.

## Travail en arrière-plan

| Réglage | Valeur par défaut | Ce qu’il fait |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | L’endroit où le travail en arrière-plan attend : `database`, `redis`, `sqs` ou `sync`. Avec `sync`, rien n’attend : le travail est fait pendant la requête qui l’a demandé, et aucun processus de file d’attente n’est nécessaire. `.env.example` et l’image de conteneur publiée règlent tous deux `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Le nom de la file derrière chacune des trois priorités auxquelles Monica envoie son travail. Changez un nom pendant que sa file est vide, puis redémarrez les processus. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | L’endroit où est enregistré le travail qui a échoué. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | La base de données principale, `jobs`, `default`, `90` | La file `database` : sa connexion, sa table, sa file par défaut, et le nombre de secondes qui s’écoulent avant qu’un travail non terminé soit retenté. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | La même chose pour la file `redis`. |

Aucun de ces réglages ne peut être modifié depuis l’espace d’administration.

## E-mail

| Réglage | Valeur par défaut | Ce qu’il fait | Espace d’administration |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Ce qui achemine l’e-mail : `smtp`, `resend`, `sendmail` ou `ses`. `log` n’envoie rien et écrit chaque e-mail dans le journal. | Oui |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Le serveur SMTP. | Oui |
| `MAIL_SCHEME` | Aucune | Le schéma de la connexion SMTP, comme `smtps`. | Oui |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Aucune | Le compte du serveur SMTP, fourni par votre fournisseur de messagerie. | Oui |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, la valeur de `APP_NAME` | L’adresse et le nom depuis lesquels l’e-mail est envoyé. | Oui |
| `RESEND_API_KEY` | Aucune | La clé de votre compte Resend, depuis son tableau de bord, quand `MAIL_MAILER` vaut `resend`. | Oui |
| `RESEND_WEBHOOK_SECRET` | Aucune | Le secret de signature du webhook de Resend, depuis son tableau de bord. Sans lui, les rapports de remise envoyés par Resend sont ignorés. | Oui |
| `MAIL_URL` | Aucune | Toute la connexion SMTP sous forme d’une seule adresse. | Non |
| `MAIL_EHLO_DOMAIN` | L’hôte de `APP_URL` | Le nom sous lequel Monica se présente au serveur SMTP. | Non |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | La commande de l’expéditeur `sendmail`. | Non |
| `MAIL_LOG_CHANNEL` | Aucune | Le canal de journal dans lequel écrit l’expéditeur `log`. | Non |

L’expéditeur `ses` utilise les réglages `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` et `AWS_DEFAULT_REGION` listés sous Fichiers.

## Fichiers

| Réglage | Valeur par défaut | Ce qu’il fait | Espace d’administration |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | L’endroit où les fichiers envoyés sont conservés : `local` pour le dossier `storage/app/private` de l’installation, `s3` pour un bucket. | Non |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Aucune | Les identifiants du bucket, fournis par votre fournisseur de stockage. | Non |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Aucune | Le bucket et sa région. | Non |
| `AWS_ENDPOINT` | Aucune | L’adresse d’un service de stockage compatible S3 qui n’est pas celui d’Amazon. | Non |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Réglez-le sur `true` pour des services comme MinIO. | Non |
| `AWS_URL` | Aucune | L’adresse publique du bucket, quand elle diffère du point d’accès. | Non |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Le plus gros envoi unique. Gardez-le en dessous de `upload_max_filesize` et de `post_max_size` dans la configuration de PHP. | Oui |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Aucun | Le côté le plus long, en pixels, que peut garder une photo JPEG, PNG ou WebP ajoutée à un champ image. Une photo plus grande est réduite et enregistrée en WebP, sans ses données EXIF, et l’original n’est pas conservé. Vide, chaque photo est gardée telle qu’envoyée. | Non |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Pendant combien de jours un fichier vers lequel rien ne pointe est conservé avant d’être supprimé. Gardez 30 ou plus, le nombre de jours qu’une fiche supprimée attend dans la corbeille. | Oui |

## Connexion

| Réglage | Valeur par défaut | Ce qu’il fait | Espace d’administration |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Si quelqu’un peut créer un compte. Les personnes qui en ont déjà un ne sont pas concernées. | Oui |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Si un visiteur peut laisser une adresse e-mail pour attendre un compte pendant que les inscriptions sont fermées. Un administrateur l’admet depuis la **Liste d’attente** de l’espace d’administration. | Oui |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Si quelqu’un peut se connecter avec un lien qui lui est envoyé par e-mail. | Oui |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Combien de temps un lien de connexion fonctionne. | Oui |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Combien de temps reste connectée une personne qui coche « Se souvenir de moi ». | Oui |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Pendant combien de secondes une confirmation d’identité dure avant qu’une modification sensible la redemande. | Non |
| `TURNSTILE_ENABLED` | `false` | Si Cloudflare Turnstile tient les robots à distance des formulaires publics. | Non |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Aucune | Les clés de votre widget Turnstile, depuis le tableau de bord de Cloudflare. | Non |
| `PASSKEYS_USER_HANDLE_SECRET` | La valeur de `APP_KEY` | Un secret sur lequel s’appuient les clés d’accès. Voir la clé de chiffrement ci-dessus avant de changer `APP_KEY`. | Non |

### Connexion via un fournisseur externe

Un fournisseur est proposé dès que tous ses réglages sont remplis. Créez l’identifiant client et le secret dans la console du fournisseur lui-même, et enregistrez-y `/sso/{name}/callback` comme adresse de retour, sous l’adresse de votre instance. Tous ces réglages peuvent être modifiés depuis l’espace d’administration.

| Fournisseur | `{name}` | Réglages |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, et `ENTRA_TENANT` (`common` par défaut, qui accepte n’importe quel compte Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, et `OKTA_AUTH_SERVER` pour un serveur d’autorisation personnalisé |
| N’importe quel autre fournisseur OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (le nom sur le bouton), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, ou `APPLE_CLIENT_SECRET` à la place de la clé |

Apple a besoin du paquet `socialiteproviders/apple`, que l’image de conteneur publiée ne contient pas. Sans lui, Apple n’est pas proposé.

Chaque fournisseur lit aussi une adresse de retour que vous avez rarement besoin de régler, et que l’espace d’administration ne peut pas modifier : `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Rappels et notifications

| Réglage | Valeur par défaut | Ce qu’il fait | Espace d’administration |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Jusqu’à quelle distance dans le temps les dates des rappels sont préparées. | Oui |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Combien de fois une notification refusée est retentée. | Oui |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Combien d’échecs désactivent un canal. | Oui |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Combien de temps une notification est conservée. | Oui |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Combien de temps fonctionne le code qui prouve un numéro de téléphone. | Non |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Combien d’essais un code autorise. | Non |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Combien de fois un code est envoyé. | Non |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Combien de temps une personne attend avant de redemander le code. | Non |
| `TELEGRAM_BOT_TOKEN` | Aucune | Le jeton du robot Telegram de votre instance, fourni par BotFather. | Oui |
| `TELEGRAM_BOT_URL` | Aucune | L’adresse publique du robot, comme `https://t.me/YourBot`. | Oui |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Aucune | Le secret qui prouve qu’un appel vient bien de Telegram. Générez-le avec `openssl rand -hex 32`. | Oui |
| `VONAGE_KEY`, `VONAGE_SECRET` | Aucune | Les identifiants de votre compte Vonage, pour les SMS. La personne qui gère l’instance paie ce qui est envoyé. | Oui |
| `VONAGE_SMS_FROM` | Aucune | L’expéditeur que voit le destinataire. Certains pays refusent tout ce qui n’est pas un vrai numéro. | Oui |

Telegram a besoin du paquet `laravel-notification-channels/telegram` et les SMS ont besoin de `laravel/vonage-notification-channel`. L’image de conteneur publiée ne contient ni l’un ni l’autre. Sans son paquet, un canal est listé et indique qu’il est indisponible.

## API, assistants et téléphones

| Réglage | Valeur par défaut | Ce qu’il fait | Espace d’administration |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Combien d’éléments contient une page d’une liste de l’API quand l’appelant ne demande rien. | Oui |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | La plus grande page qu’un appelant peut demander. | Oui |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Les deux mêmes nombres pour la liste des résumés de contacts. | Non |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Pendant combien de jours l’activité d’intégration est conservée : chaque requête faite par des clés API, des applications connectées et des assistants IA. L’ancien `MONICA_MCP_CALL_RETENTION_IN_DAYS` est encore lu quand celui-ci n’est pas défini. | Non |
| `LARAVELSABRE_ENABLED` | `true` | Si les téléphones et d’autres applications peuvent se synchroniser par CardDAV et CalDAV. | Non |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Aucune | La plus ancienne version de chaque application mobile que l’instance accepte, comme `1.2.0`. Vide, elle accepte toutes les versions. | Non |

Les clés qui signent les jetons des assistants connectés sont deux fichiers, `storage/oauth-private.key` et `storage/oauth-public.key`. `php artisan monica:setup` les crée quand ils manquent. Pour les fournir plutôt par l’environnement, réglez `PASSPORT_PRIVATE_KEY` et `PASSPORT_PUBLIC_KEY`.

## Recherche

| Réglage | Valeur par défaut | Ce qu’il fait |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Le moteur de recherche : `database`, `meilisearch`, `typesense`, `algolia`, ou `null` pour désactiver la recherche. `database` n’a besoin de rien d’autre et ne tolère pas les fautes de frappe. |
| `SCOUT_PREFIX` | Aucune | Un préfixe pour les noms des index, quand plusieurs instances partagent un même moteur. |
| `SCOUT_QUEUE` | `true` | Si les fiches sont indexées en arrière-plan. |
| `SCOUT_QUEUE_CONNECTION` | La valeur de `QUEUE_CONNECTION` | La connexion de file d’attente qu’utilise l’indexation. |
| `FULL_TEXT_INDEX` | `true` | Si le moteur `database` utilise les index de texte intégral de MySQL, MariaDB et PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, aucune | Le serveur Meilisearch et sa clé. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, une valeur factice | Le serveur Typesense et sa clé. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Aucune | Les identifiants de votre application Algolia. |

Après avoir choisi un moteur, lancez `php artisan monica:rebuild-search-index`. Meilisearch, Typesense et Algolia ont chacun besoin d’un paquet client, et l’image de conteneur publiée n’en contient aucun. Aucun de ces réglages ne peut être modifié depuis l’espace d’administration.

## Journaux et rapports d’erreurs

| Réglage | Valeur par défaut | Ce qu’il fait |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Où vont les journaux : `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` ou `null`. L’image de conteneur publiée règle `stderr`. |
| `LOG_STACK` | `single` | Les canaux dans lesquels écrit le canal `stack`, séparés par des virgules. |
| `LOG_LEVEL` | `debug` | Le message le moins grave qui est conservé. `warning` ou `error` garde les fichiers petits. |
| `LOG_DAILY_DAYS` | `14` | Combien de jours le canal `daily` conserve. |
| `SENTRY_LARAVEL_DSN` | Aucune | L’adresse de votre projet Sentry. Les erreurs y sont envoyées dès qu’elle est définie. `SENTRY_DSN` est lue quand celle-ci est vide. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Aucune | L’environnement et la version que porte un rapport d’erreur. |
| `SENTRY_SAMPLE_RATE` | `1.0` | La part des erreurs qui est envoyée. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Aucune | La part des requêtes qui est tracée et profilée. Rien n’est tracé tant qu’elles sont vides. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, aucune | Si Laravel Nightwatch surveille l’instance, et le jeton de votre compte Nightwatch. Tant qu’il est activé, lancez `php artisan nightwatch:agent` à côté de l’application. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | La part des requêtes que Nightwatch trace. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Si ce que contenait un formulaire est conservé dans une trace. Laissez-le désactivé : un formulaire envoyé à Monica, c’est le carnet d’adresses de quelqu’un. |

Aucun de ces réglages ne peut être modifié depuis l’espace d’administration.

## Réglages réservés à monicahq.com

Ces réglages façonnent ce que monicahq.com vend. Une instance auto-hébergée ignore les limites et ne met rien en vente : laissez-les donc non définis.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Les quatre limites et `CASHIER_CURRENCY` apparaissent sur l’écran **Paramètres de l’instance** de l’espace d’administration.

## Réglages réservés au développement

Ils existent pour les personnes qui travaillent sur Monica elle-même. Laissez-les non définis sur une instance que des gens utilisent.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope est un outil de débogage, désactivé par défaut : `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Réglages que vous pouvez laisser tels quels

Monica lit aussi ceux-ci. Chacun ajuste un service cité plus haut, ou raccorde une partie du framework, et sa valeur par défaut convient à une instance. Ils sont listés pour que chaque nom que Monica lit figure sur cette page. Les fichiers sous `config/` dans le dépôt disent ce que fait chacun.

- **Authentification.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessions.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Autres services de messagerie**, qui nécessitent un paquet que Monica n’installe pas. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Autres files d’attente.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, que Monica ne prend pas en charge. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, pour l’image `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Applications MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, le jeton que fournit OpenAI pour vérifier le domaine du serveur MCP. Laissez-le vide, sauf si vous publiez une application.
- **Journaux.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Recherche.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **SMS.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
