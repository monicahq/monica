---
id: hosting.configuration
title: Beállítások referenciája
description: Nézd meg a példány által a környezetből olvasott összes beállítást az alapértelmezett értékükkel, a hatásukkal, és azzal, hogy a rendszergazdai terület módosíthatja-e őket.
slug: beallitasok-referenciaja
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-20
---

# Beállítások referenciája

A Monica által a környezetéből olvasott összes beállítás: mit csinál, mi az alapértelmezett értéke, és módosíthatja-e egy rendszergazda a rendszergazdai területről. Az első helyen azok a beállítások állnak, amelyek nélkül a példány nem indul el.

*Önállóan üzemeltetett példány üzemeltetőinek.*

## Hogyan jut el egy beállítás a Monicához

A Monica a beállításait környezeti változókból olvassa. Szerveren egy `.env` nevű fájlba írod őket a telepítés gyökerében, az `.env.example` másolatából kiindulva. Konténerben a konténernek adod át őket.

A Monica összeállítja a konfigurációját, amikor élesre készül. Ha egy szerveren módosítasz egy értéket, futtasd újra a `php artisan monica:setup --build` parancsot, majd indítsd újra a sorfeldolgozókat, mert azok a beállításaikat csak induláskor olvassák be.

### A rendszergazdai terület az első

Néhány beállítást a rendszergazdai területről is módosíthatsz, a **Példány beállításai** képernyőn. Az egyes táblázatok **Rendszergazdai terület** oszlopa megmondja, melyeket. Ezekre ez érvényes:

- A rendszergazdai területről mentett érték erősebb a környezetben lévő értéknél.
- Ha a rendszergazdai területen visszaállítasz egy beállítást, a mentett érték törlődik, és újra a környezetben lévő érték érvényes.
- A módosítás azonnal eléri a webalkalmazást, a sorfeldolgozót pedig egy percen belül.

A @doc(admin.configuration) a képernyőt mutatja be.

## A példányhoz mindenképp szükséges beállítások

| Beállítás | Alapértelmezett | Mit csinál |
| --- | --- | --- |
| `APP_KEY` | Nincs. **Kötelező** | A példány titkosítókulcsa. Lásd alább. |
| `APP_URL` | `http://localhost`. **Kötelező** | A példány nyilvános címe, például `https://monica.example.com`. A Monica ebből építi a hivatkozásait, és az azonosítókulcsok ennek a gazdagépnek a nevéhez kötődnek. |
| `APP_ENV` | `production` | `production` az olyan példányhoz, amelyet emberek használnak. A `local` és a `testing` kivételével a Monica minden hivatkozást `https` címmel ír, ezért a példányt HTTPS-en keresztül kell kiszolgálni. |
| `MONICA_SELF_HOSTED` | `false`. **Kötelező** | Állítsd `true` értékre. Ekkor a fiókoknak nincs korlátjuk a széfek, a névjegyek és a tárhely terén, semmi nincs eladásra kínálva, és az MI-asszisztensekre nem vonatkozik sebességkorlát. A rendszergazdai területen látszik, de ott nem módosítható. |
| `DB_CONNECTION` | `sqlite` | Melyik adatbázisban vannak az adatok: `sqlite`, `mysql`, `mariadb` vagy `pgsql`. Lásd lent az Adatbázis részt. |
| `APP_TRUSTED_PROXIES` | Nincs | **Fordított proxy mögött kötelező.** A példány előtt álló proxyk címei vagy tartományai vesszővel elválasztva, vagy `*`, ha minden csatlakozónak hinni akarsz. Enélkül a Monica a proxyt tekinti a látogatónak, és figyelmen kívül hagyja, amit a proxy a kérésről mond. |

### A titkosítókulcs

Az `APP_KEY` titkosítja azt, amit a Monica titkosítva tárol az adatbázisában, elsősorban a rendszergazdai területről mentett összes beállítást, és ez írja alá az e-mailben küldött hivatkozásokat.

Hozz létre egyet az alábbi két parancs bármelyikével, és tartsd meg a `base64:` előtagot:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Add ugyanazt a kulcsot a példány minden folyamatának: a webalkalmazásnak, a sorfeldolgozónak és az ütemezőnek.

:::warning
Tarts egy másolatot az `APP_KEY` kulcsról a szerveren kívül. Ha elveszted, vagy lecseréled anélkül, hogy a régit az alább leírt módon megtartanád, a rendszergazdai területről mentett beállítások és minden más, amit a Monica titkosított, többé nem olvasható, és ezt semmilyen adatbázismentés sem hozza vissza.
:::

A kulcs cseréjéhez írd az újat az `APP_KEY` értékébe, a régit pedig az `APP_PREVIOUS_KEYS` értékébe. A Monica az új kulccsal titkosít, és továbbra is el tudja olvasni, amit a régi titkosított. Az `APP_PREVIOUS_KEYS` több, vesszővel elválasztott kulcsot is elfogad.

Az azonosítókulcsok a `PASSKEYS_USER_HANDLE_SECRET` értékére támaszkodnak, amely az `APP_KEY` értékét veszi fel, hacsak nem állítod be külön. Mielőtt módosítod az `APP_KEY` értékét, állítsd a `PASSKEYS_USER_HANDLE_SECRET` értékét a régi kulcsra, hogy az emberek által már regisztrált azonosítókulcsok megtartsák azt a titkot, amellyel létrejöttek.

## Az alkalmazás

| Beállítás | Alapértelmezett | Mit csinál | Rendszergazdai terület |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Az oldalcímekben és az e-mailekben megjelenő név. | Nem |
| `APP_DEBUG` | `false` | A hiba részleteit mutatja a képernyőn. Az emberek által használt példányon tartsd `false` értéken, mert ezek a részletek a konfigurációd egyes részeit is tartalmazzák. | Nem |
| `APP_LOCALE` | `en` | Az a nyelv, amelyet akkor használ, ha semmi sem mondja meg, melyiket szeretné az olvasó. | Nem |
| `APP_FALLBACK_LOCALE` | `en` | Az a nyelv, amelyet olyan mondathoz használ, amelynek nincs fordítása. | Nem |
| `APP_TRUSTED_HOSTS` | Nincs | Vesszővel elválasztott reguláris kifejezések, amelyek az `APP_URL` gazdagépén és annak aldomainjein kívül megnevezik azokat a gazdagépeket, amelyeken a példány válaszol. Beállítás után minden más gazdagépre érkező kérést elutasít. | Nem |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Állítsd `true` értékre, ha a példányt a Cloudflare-en keresztül szolgálod ki. Ekkor a Cloudflare címtartományai is megbízhatók az `APP_TRUSTED_PROXIES` mellett. Bármelyik módosítása után futtasd a `php artisan cloudflare:reload` parancsot. | Nem |
| `APP_PREVIOUS_KEYS` | Nincs | Az `APP_KEY` korábbi értékei, vesszővel elválasztva. | Nem |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Hol tárolja a `php artisan down` állapotát. | Nem |
| `MONICA_INSTANCE` | Az `APP_URL` gazdagépe | A név, amelyet a példány az `/api/status` címen jelent. | Nem |
| `MONICA_VERSION` | A telepített kiadás | A verzió, amelyet a példány az `/api/status` címen jelent. Hagyd beállítatlanul. | Nem |
| `MONICA_COMMIT` | A telepített commit | A commit, amelyet a `monica:setup` összehasonlít annak eldöntéséhez, hogy a referenciaadatokat újra fel kell-e tölteni. Hagyd beállítatlanul. | Nem |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Hol találhatók a példányod használati feltételei. | Nem |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Hol található a példányod adatvédelmi szabályzata. | Nem |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | A nyilvános oldal, amelyre az útmutató fejléce hivatkozik. | Nem |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Listázhatják-e a keresőmotorok azokat az oldalakat, amelyeket bárki elolvashat: ezt az útmutatót, a fejlesztői dokumentációt és a piacteret. Minden más oldal kimarad, bármit mond is ez. | Nem |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Nincs | Hány napig őrzi meg egy megosztási hivatkozás látogatásait. Üresen hagyva minden látogatást megőriz. | Nem |
| `MONICA_SUPPORT_ENABLED` | `false` | Írhatnak-e az emberek a rendszergazdáknak a Monicán belülről. | Nem |
| `MONICA_CHANGELOG_ENABLED` | `false` | Megjeleníti-e a példány az Újdonságokat a szavazataival és a hozzászólásaival. | Igen |

## Adatbázis

| Beállítás | Alapértelmezett | Mit csinál |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` vagy `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` SQLite esetén, egyébként `laravel` | Az SQLite-fájl útvonala, vagy az adatbázis neve. |
| `DB_HOST` | `127.0.0.1` | Az adatbáziskiszolgáló gazdagépe. |
| `DB_PORT` | `3306`, PostgreSQL esetén `5432` | Az adatbáziskiszolgáló portja. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, üres | A fiók, amellyel a Monica csatlakozik. |
| `DB_URL` | Nincs | A teljes kapcsolat egyetlen címként, a fenti beállítások helyett. |
| `DB_SOCKET` | Nincs | Egy Unix-socket, MySQL-hez és MariaDB-hez. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` és `utf8mb4_unicode_ci` MySQL és MariaDB esetén, `utf8` PostgreSQL esetén | A kapcsolat karakterkészlete és összehasonlítási szabálya. |
| `MYSQL_ATTR_SSL_CA` | Nincs | A tanúsítványkiadó fájlja, a MySQL vagy MariaDB TLS-en keresztüli eléréséhez. |
| `DB_SSLMODE` | `prefer` | Hogyan használja a PostgreSQL a TLS-t. |
| `DB_FOREIGN_KEYS` | `true` | Érvényesíti-e az SQLite az idegen kulcsokat. Hagyd bekapcsolva. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Mennyi ideig futhat egy okos lista mögötti lekérdezés MySQL-en, MariaDB-n vagy PostgreSQL-en, mielőtt félbehagyja. Az SQLite-nak nincs ilyen korlátja. |

Ezek közül egyik sem módosítható a rendszergazdai területről.

## Munkamenetek és gyorsítótár

| Beállítás | Alapértelmezett | Mit csinál |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Hol tárolja a munkameneteket: `database`, `file`, `redis` vagy `memcached`. |
| `SESSION_LIFETIME` | `120` | Hány percig tart egy munkamenet tevékenység nélkül. |
| `SESSION_ENCRYPT` | `false` | Titkosítva van-e a munkamenet tartalma ott, ahol tárolják. |
| `SESSION_DOMAIN` | Nincs | Csak akkor kell, ha a munkamenet-sütit az aldomainekkel is meg akarod osztani. |
| `SESSION_SECURE_COOKIE` | Nincs | Állítsd `true` értékre, hogy a munkamenet-sütit csak HTTPS-en küldje. |
| `SESSION_COOKIE` | Az alkalmazás neve, utána `-session` | A munkamenet-süti neve. |
| `CACHE_STORE` | `database` | Hol tárolja a gyorsítótárat: `database`, `file`, `redis`, `memcached` vagy `dynamodb`. |
| `CACHE_PREFIX` | Az `APP_NAME` alapján képzett | Csak akkor kell, ha több alkalmazás oszt meg egy gyorsítótárat. |
| `PENNANT_STORE` | `database` | Hol tárolja a kapcsolók állapotát. Hagyd úgy, ahogy van. |
| `REDIS_CLIENT` | `phpredis` | A PHP-bővítmény, amellyel a Monica eléri a Redist. Hagyd úgy, ahogy van. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | A Redis-kiszolgáló, ha a gyorsítótár, a munkamenetek vagy a sor Redist használ. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Nincs | A fiók, amellyel a Monica a Redishez csatlakozik. |
| `REDIS_URL` | Nincs | A teljes Redis-kapcsolat egyetlen címként. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Nincs | Így tárolja a Redis-gyorsítótár az értékeit: `php`, `igbinary`, `msgpack` vagy `json`, majd `lzf`, `zstd` vagy `lz4`. A PHP Redis bővítményt a kiválasztott opcióval kell lefordítani. Bármelyik módosítása után futtasd a `php artisan cache:clear` parancsot. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | A Memcached-kiszolgáló, ha a gyorsítótár vagy a munkamenetek használják. |

Ezek közül egyik sem módosítható a rendszergazdai területről.

## Háttérmunka

| Beállítás | Alapértelmezett | Mit csinál |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Hol vár a háttérmunka: `database`, `redis`, `sqs` vagy `sync`. A `sync` esetén semmi sem vár: a munkát azon kérés közben végzi el, amely kérte, és nincs szükség sorfeldolgozóra. Az `.env.example` és a közzétett konténerkép egyaránt `sync` értéket állít be. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Annak a sornak a neve, amely a Monica által a munkáinak adott három prioritás mindegyike mögött áll. Egy nevet akkor módosíts, amikor a sora üres, majd indítsd újra a feldolgozókat. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Hol rögzíti a sikertelen munkákat. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | A fő adatbázis, `jobs`, `default`, `90` | A `database` sor: a kapcsolata, a táblája, az alapértelmezett sora, és hány másodperc telik el, mielőtt egy be nem fejezett munkát újra megpróbál. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Ugyanez a `redis` sorra. |

Ezek közül egyik sem módosítható a rendszergazdai területről.

## E-mail

| Beállítás | Alapértelmezett | Mit csinál | Rendszergazdai terület |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Mi viszi az e-mailt: `smtp`, `resend`, `sendmail` vagy `ses`. A `log` nem küld semmit, hanem minden e-mailt a naplóba ír. | Igen |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Az SMTP-kiszolgáló. | Igen |
| `MAIL_SCHEME` | Nincs | Az SMTP-kapcsolat sémája, például `smtps`. | Igen |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Nincs | Az SMTP-kiszolgáló fiókja, az e-mail-szolgáltatódtól. | Igen |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, az `APP_NAME` értéke | A cím és a név, amellyel az e-mail érkezik. | Igen |
| `RESEND_API_KEY` | Nincs | A Resend-fiókod kulcsa, a vezérlőpultjáról, ha a `MAIL_MAILER` értéke `resend`. | Igen |
| `RESEND_WEBHOOK_SECRET` | Nincs | A Resend-webhook aláíró titka, a vezérlőpultjáról. Enélkül a Resend által küldött kézbesítési jelentéseket figyelmen kívül hagyja. | Igen |
| `MAIL_URL` | Nincs | A teljes SMTP-kapcsolat egyetlen címként. | Nem |
| `MAIL_EHLO_DOMAIN` | Az `APP_URL` gazdagépe | A név, amellyel a Monica bemutatkozik az SMTP-kiszolgálónak. | Nem |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | A `sendmail` levélküldő parancsa. | Nem |
| `MAIL_LOG_CHANNEL` | Nincs | A naplócsatorna, amelybe a `log` levélküldő ír. | Nem |

Az `ses` levélküldő a Fájlok alatt felsorolt `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` és `AWS_DEFAULT_REGION` beállításokat használja.

## Fájlok

| Beállítás | Alapértelmezett | Mit csinál | Rendszergazdai terület |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Hol tárolja a feltöltött fájlokat: `local` a telepítés `storage/app/private` mappája, `s3` egy bucket. | Nem |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Nincs | A bucket hitelesítő adatai, a tárhelyszolgáltatódtól. | Nem |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Nincs | A bucket és a régiója. | Nem |
| `AWS_ENDPOINT` | Nincs | Egy S3-kompatibilis, de nem az Amazon által üzemeltetett tárhelyszolgáltatás címe. | Nem |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Állítsd `true` értékre az olyan szolgáltatásokhoz, mint a MinIO. | Nem |
| `AWS_URL` | Nincs | A bucket nyilvános címe, ha eltér a végponttól. | Nem |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | A legnagyobb egyedi feltöltés. Tartsd a PHP-konfiguráció `upload_max_filesize` és `post_max_size` értéke alatt. | Igen |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Nincs | A leghosszabb oldal pixelben, amelyet egy képmezőhöz hozzáadott JPEG-, PNG- vagy WebP-fénykép megtarthat. A nagyobbat kicsinyíti, WebP-ként menti, az EXIF-adatai nélkül, az eredetit pedig nem őrzi meg. Üresen hagyva minden fényképet úgy tart meg, ahogy feltöltötték. | Nem |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hány napig őrzi meg azt a fájlt, amelyre semmi sem mutat, mielőtt eltávolítja. Állítsd legalább 30 napra: ennyi ideig vár egy törölt rekord a kukában. | Igen |

## Bejelentkezés

| Beállítás | Alapértelmezett | Mit csinál | Rendszergazdai terület |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Létrehozhat-e valaki fiókot. Akinek már van fiókja, azt ez nem érinti. | Igen |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Hagyhat-e egy látogató e-mail-címet, hogy fiókra várjon, amíg a regisztráció zárva van. A rendszergazda a rendszergazdai terület **Várólista** részén engedi be őket. | Igen |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Bejelentkezhet-e valaki az e-mailben kapott hivatkozással. | Igen |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Meddig működik egy bejelentkezési hivatkozás. | Igen |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Meddig marad bejelentkezve az, aki bejelöli az „Emlékezz rám” lehetőséget. | Igen |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Hány másodpercig érvényes a személyazonosság megerősítése, mielőtt egy bizalmas módosítás újra kéri. | Nem |
| `TURNSTILE_ENABLED` | `false` | Távol tartja-e a Cloudflare Turnstile a robotokat a nyilvános űrlapoktól. | Nem |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Nincs | A Turnstile-widgeted kulcsai, a Cloudflare vezérlőpultjáról. | Nem |
| `PASSKEYS_USER_HANDLE_SECRET` | Az `APP_KEY` értéke | Egy titok, amelyre az azonosítókulcsok támaszkodnak. Az `APP_KEY` módosítása előtt olvasd el fent a titkosítókulcsról szólót. | Nem |

### Bejelentkezés külső szolgáltatón keresztül

Egy szolgáltatót akkor kínál fel, ha minden beállítása ki van töltve. Hozd létre az ügyfélazonosítót és a titkot a szolgáltató saját konzolján, és ott add meg visszatérési címként a `/sso/{name}/callback` címet, a példányod címe alatt. Ezek a beállítások mind módosíthatók a rendszergazdai területről.

| Szolgáltató | `{name}` | Beállítások |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, és az `ENTRA_TENANT` (alapértelmezett: `common`, amely bármely Microsoft-fiókot elfogad) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, és az `OKTA_AUTH_SERVER` egyéni hitelesítési kiszolgálóhoz |
| Bármely más OpenID Connect-szolgáltató | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (a gombon látható név), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, vagy a kulcs helyett az `APPLE_CLIENT_SECRET` |

Az Apple a `socialiteproviders/apple` csomagot igényli, amelyet a közzétett konténerkép nem tartalmaz. Enélkül az Apple nem jelenik meg.

Minden szolgáltató olvas egy visszatérési címet is, amelyet ritkán kell beállítanod, és amelyet a rendszergazdai terület nem módosíthat: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Emlékeztetők és értesítések

| Beállítás | Alapértelmezett | Mit csinál | Rendszergazdai terület |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Milyen messzire előre készíti elő az emlékeztetők dátumait. | Igen |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Hányszor próbálkozik egy elutasított értesítéssel. | Igen |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Hány hiba kapcsol ki egy csatornát. | Igen |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Meddig őriz meg egy értesítést. | Igen |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Meddig érvényes a telefonszámot igazoló kód. | Nem |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Hány próbát enged egy kód. | Nem |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Hányszor küldi el a kódot. | Nem |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Meddig kell várni, mielőtt újra lehet kérni a kódot. | Nem |
| `TELEGRAM_BOT_TOKEN` | Nincs | A példányod Telegram-botjának tokenje, a BotFathertől. | Igen |
| `TELEGRAM_BOT_URL` | Nincs | A bot nyilvános címe, például `https://t.me/YourBot`. | Igen |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Nincs | A titok, amely igazolja, hogy egy hívás valóban a Telegramtól jött. Hozd létre az `openssl rand -hex 32` paranccsal. | Igen |
| `VONAGE_KEY`, `VONAGE_SECRET` | Nincs | A Vonage-fiókod hitelesítő adatai, a szöveges üzenetekhez. Az elküldött üzenetek árát az fizeti, aki a példányt üzemelteti. | Igen |
| `VONAGE_SMS_FROM` | Nincs | A feladó, amelyet a címzett lát. Egyes országok mindent elutasítanak, ami nem valódi telefonszám. | Igen |

A Telegramhoz a `laravel-notification-channels/telegram` csomag kell, a szöveges üzenetekhez pedig a `laravel/vonage-notification-channel`. A közzétett konténerkép egyiket sem tartalmazza. A csomagja nélkül a csatorna szerepel a listán, és jelzi, hogy nem érhető el.

## API, asszisztensek és telefonok

| Beállítás | Alapértelmezett | Mit csinál | Rendszergazdai terület |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Hány elemet tartalmaz az API-lista egy oldala, ha a hívó semmit nem kér. | Igen |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | A legnagyobb oldal, amelyet a hívó kérhet. | Igen |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Ugyanez a két szám a névjegyösszefoglalók listájára. | Nem |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Hány napig őrzi meg az integrációs tevékenységet: az API-kulcsok, a csatlakoztatott alkalmazások és az MI-asszisztensek minden kérését. A régebbi `MONICA_MCP_CALL_RETENTION_IN_DAYS` értéket akkor olvassa be, ha ez nincs beállítva. | Nem |
| `LARAVELSABRE_ENABLED` | `true` | Szinkronizálhatnak-e a telefonok és más alkalmazások CardDAV és CalDAV segítségével. | Nem |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Nincs | Az egyes mobilalkalmazások legrégebbi verziója, amelyet a példány elfogad, például `1.2.0`. Üresen minden verziót elfogad. | Nem |

A csatlakoztatott asszisztensek tokenjeit aláíró kulcsok két fájlban vannak: `storage/oauth-private.key` és `storage/oauth-public.key`. A `php artisan monica:setup` létrehozza őket, ha hiányoznak. Ha inkább a környezeten keresztül adnád meg őket, állítsd be a `PASSPORT_PRIVATE_KEY` és a `PASSPORT_PUBLIC_KEY` értékét.

## Keresés

| Beállítás | Alapértelmezett | Mit csinál |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | A keresőmotor: `database`, `meilisearch`, `typesense`, `algolia`, vagy `null` a keresés kikapcsolásához. A `database` nem kér semmi mást, és nem tűri a gépelési hibákat. |
| `SCOUT_PREFIX` | Nincs | Az indexek nevének előtagja, ha több példány oszt meg egy motort. |
| `SCOUT_QUEUE` | `true` | A rekordokat a háttérben indexeli-e. |
| `SCOUT_QUEUE_CONNECTION` | A `QUEUE_CONNECTION` értéke | A sorkapcsolat, amelyet az indexelés használ. |
| `FULL_TEXT_INDEX` | `true` | Használja-e a `database` motor a MySQL, a MariaDB és a PostgreSQL teljes szöveges indexeit. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, nincs | A Meilisearch-kiszolgáló és a kulcsa. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, egy helyőrző | A Typesense-kiszolgáló és a kulcsa. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Nincs | Az Algolia-alkalmazásod azonosítói. |

A motor kiválasztása után futtasd a `php artisan monica:rebuild-search-index` parancsot. A Meilisearchnek, a Typesense-nek és az Algoliának külön klienscsomag kell, és a közzétett konténerkép egyiket sem tartalmazza. Ezek közül a beállítások közül egyik sem módosítható a rendszergazdai területről.

## Naplók és hibajelentések

| Beállítás | Alapértelmezett | Mit csinál |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Hová kerülnek a naplók: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` vagy `null`. A közzétett konténerkép `stderr` értéket állít be. |
| `LOG_STACK` | `single` | A csatornák, amelyekbe a `stack` csatorna ír, vesszővel elválasztva. |
| `LOG_LEVEL` | `debug` | A legkevésbé súlyos üzenet, amelyet megőriz. A `warning` vagy az `error` kicsin tartja a fájlokat. |
| `LOG_DAILY_DAYS` | `14` | Hány napot őriz meg a `daily` csatorna. |
| `SENTRY_LARAVEL_DSN` | Nincs | A Sentry-projekted címe. A beállítása után a hibákat oda küldi. Ha ez üres, a `SENTRY_DSN` értéket olvassa. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Nincs | A környezet és a kiadás, amelyet egy hibajelentés hordoz. |
| `SENTRY_SAMPLE_RATE` | `1.0` | A hibák elküldött hányada. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Nincs | A kérések nyomon követett és profilozott hányada. Amíg üresek, semmit nem követ nyomon. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, nincs | Figyeli-e a példányt a Laravel Nightwatch, és a Nightwatch-fiókod tokenje. Amíg be van kapcsolva, futtasd az alkalmazás mellett a `php artisan nightwatch:agent` parancsot. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | A kérések hányada, amelyet a Nightwatch nyomon követ. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Megőrzi-e egy nyomkövetés azt, amit egy űrlap tartalmazott. Hagyd kikapcsolva: egy Monicának beküldött űrlap valakinek a címjegyzéke. |

Ezek közül egyik sem módosítható a rendszergazdai területről.

## Csak a monicahq.com beállításai

Ezek a beállítások azt alakítják, amit a monicahq.com árul. Az önállóan üzemeltetett példány figyelmen kívül hagyja a korlátokat, és semmit nem kínál eladásra, ezért hagyd őket beállítatlanul.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

A négy korlát és a `CASHIER_CURRENCY` megjelenik a rendszergazdai terület **Példány beállításai** képernyőjén.

## Csak fejlesztéshez használt beállítások

Ezek azoknak szólnak, akik magán a Monicán dolgoznak. Az emberek által használt példányon hagyd őket beállítatlanul.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

A Laravel Telescope egy hibakereső eszköz, alapértelmezés szerint kikapcsolva: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Beállítások, amelyeket békén hagyhatsz

A Monica ezeket is olvassa. Mindegyik a fent megnevezett szolgáltatások valamelyikét hangolja, vagy a keretrendszer egy részét köti be, és az alapértelmezett értékük megfelel egy példánynak. Azért vannak felsorolva, hogy a Monica által olvasott minden név szerepeljen ezen az oldalon. Hogy az egyes beállítások mit csinálnak, azt az adattár `config/` mappájának fájljai mondják meg.

- **Hitelesítés.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Munkamenetek.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Gyorsítótár.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Más levelezőszolgáltatások**, amelyekhez a Monica által nem telepített csomag kell. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Más sorok.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, amelyet a Monica nem támogat. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, a `main-octane-frankenphp` képhez. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-alkalmazások.** `OPENAI_APPS_CHALLENGE_TOKEN`, az a token, amelyet az OpenAI ad az MCP-kiszolgáló domainjének igazolásához. Hagyd üresen, hacsak nem teszel közzé alkalmazást.
- **Naplók.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Keresés.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Szöveges üzenetek.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
