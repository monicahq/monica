---
id: hosting.install
title: Monica ස්ථාපනය කරන්න
description: ප්‍රකාශිත රූපයෙන් Docker Compose සමඟ, නැතහොත් ඔබ කළමනාකරණය කරන සේවාදායකයක මූලාශ්‍රවලින් Monica නිදසුනක් ස්ථාපනය කර, පළමු ගිණුම සාදන්න.
slug: monica-sthapanaya-karanna
section: obema-awasthawak-dhawanaya-karanna
last_updated: 2026-12-27
---

# Monica ස්ථාපනය කරන්න

මෙම පිටුව හිස් සේවාදායකයකින් ඔබට පිවිසිය හැකි නිදසුනක් දක්වා ඔබව ගෙන යයි. එය එහි ළඟා වීමට ක්‍රම තුනක් පෙන්වයි: Docker Compose සමඟ, ව්‍යාපෘතිය ප්‍රකාශයට පත් කරන රූපයෙන්, මූලාශ්‍රවලින්, ඔබම සකස් කරන සේවාදායකයක, හෝ සත්කාරක සපයන්නෙකු හරහා.

*ස්වයං සත්කාර නිදසුනක ක්‍රියාකරුවන් සඳහා.*

## ස්ථාපන ක්‍රමයක් තෝරන්න

මේ සියල්ලෙන් ඔබට ලැබෙන්නේ එකම Monica ය. ඒවා වෙනස් වන්නේ ඔබ බලා ගත යුතු දේවල්වලින්.

- **Docker Compose.** රූපයේ PHP, වෙබ් සේවාදායකය සහ Monica ම ඇත. ඔබ ගොනු දෙකක් ලියා බහාලුම් හතරක් ආරම්භ කරයි. ඔබේ සේවාදායකයේ Docker දැනටමත් ධාවනය වන්නේ නම්, හෝ ඔබම PHP ස්ථාපනය නොකිරීමට කැමති නම් මෙය තෝරන්න.
- **මූලාශ්‍රවලින්.** ඔබ PHP, වෙබ් සේවාදායකයක් සහ දත්ත ගබඩාවක් ස්ථාපනය කර, ඉන්පසු කේතය ගෙන ඒවා ගොඩනඟයි. ඔබ සේවාදායකයේ දැනටමත් PHP යෙදුම් ධාවනය කරන්නේ නම් සහ Monica ඒවා අසල අවශ්‍ය නම් මෙය තෝරන්න.
- **සත්කාරක සපයන්නෙකුගෙන්.** සමහර සපයන්නන් Monica හි සූදානම් කළ යෙදවීමක් පිරිනමයි. ඔබ ගොනු ඔබම ලියන්නේ නැත, නමුත් එම සැකසුම නඩත්තු කරන්නේ Monica කණ්ඩායම නොව සපයන්නායි. එකක් පිරිනමන සපයන්නන්:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) එහි දත්ත ගබඩාව, පෝලිම් සේවකයා සහ කාලසටහන්කරු සමඟ Docker Compose අනුවාදය ධාවනය කර, ඔබට පෞද්ගලික HTTPS ලිපිනයක් දෙයි.
  - [Pethost](https://pethost.dev/templates/monica/) PostgreSQL, පෝලිම් සේවකයෙකු සහ කාලසටහන්කරුවෙකු සමඟ Monica ධාවනය කරයි. එය නිදසුන ආරම්භ වීමට පෙර ඔබේ පරිපාලක ගිණුම සාදන අතර, ප්‍රසිද්ධ ලියාපදිංචිය වසා තබයි.

## ඔබ ආරම්භ කිරීමට පෙර

ඔබ තෝරන ක්‍රමය කුමක් වුවත්, ඔබට දේවල් තුනක් අවශ්‍යයි.

- **HTTPS හරහා සේවය කරන ලිපිනයක්.** Monica එහි සෑම සබැඳියක්ම `https` සමඟ ලියන අතර, මුරයතුරු ක්‍රියා කරන්නේ ආරක්ෂිත ලිපිනයක පමණි. මෙම පිටුව `https://monica.example.com` භාවිත කරයි. එය දකින සෑම තැනකම ඔබේම ලිපිනය භාවිත කරන්න.
- **එම ලිපිනය සඳහා HTTPS වලට පිළිතුරු දෙන දෙයක්.** Docker Compose සමඟ මෙය බහාලුමට ඉදිරියෙන් ඇති ප්‍රතිලෝම ප්‍රොක්සියකි. මූලාශ්‍රවලින් එය ඔබේ වෙබ් සේවාදායකයයි, සහතිකයක් සමඟ.
- **සංකේතන යතුරක්.** Monica ගබඩා කරන දෙයින් කොටසක් එමගින් සංකේතනය කරයි. දැන් එකක් ජනනය කර තබා ගන්න:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
යතුරේ පිටපතක් සේවාදායකයෙන් පිටත තබා ගන්න. ඔබ එය නැති කරගත්තොත්, Monica සංකේතනය කළ දේ තවදුරටත් කියවිය නොහැකි වන අතර, කිසිදු දත්ත ගබඩා උපස්ථයකට එය ආපසු ගෙන ඒමට නොහැක. යතුර ආරක්ෂා කරන්නේ කුමක්දැයි @doc(hosting.configuration) කියයි.
:::

## Docker Compose සමඟ ස්ථාපනය කරන්න

ඔබට සේවාදායකයේ Compose ප්ලගිනය සහිත Docker අවශ්‍යයි. ව්‍යාපෘතිය එහි රූපය GitHub බහාලුම් ලේඛනාගාරයේ `ghcr.io/monicahq/monica` ලෙස ප්‍රකාශයට පත් කරයි. මෙම පිටුව `main-apache` ලේබලය භාවිත කරයි, එහි Apache වෙබ් සේවාදායකය සමඟ Monica හි වත්මන් අනුවාදය ඇත.

නිදසුන ගොනුවක විස්තර කර ඇති බහාලුම් හතරකින් සමන්විත වේ:

- `app` බ්‍රවුසරයට පිළිතුරු දෙයි. එය ආරම්භ වන විට, දත්ත ගබඩාව ද යාවත්කාලීන කරයි.
- `queue` විද්‍යුත් තැපෑලක් යැවීම වැනි පසුබිම් වැඩ කරයි.
- `cron` සිහිකැඳවීම් වැනි නියමිත වේලාවන්හි ධාවනය වන වැඩ ආරම්භ කරයි.
- `database` යනු MySQL සේවාදායකයකි.

පළමු තුන එකම රූපය ධාවනය කරන අතර, විශේෂයෙන් ඉහත යතුර, එකම සැකසුම් ලැබිය යුතුය. පහත ගොනු ඒ ගැන සැලකිලිමත් වේ.

::::steps
:::step title="ෆෝල්ඩරයක් සාදන්න"
සේවාදායකයේ නිදසුන සඳහා ෆෝල්ඩරයක් සාදා, එයින් වැඩ කරන්න.

```
mkdir monica
cd monica
```
:::

:::step title="සැකසුම් ලියන්න"
එම ෆෝල්ඩරයේ, `.env` නමින් ගොනුවක් සාදන්න. ඔබේම යතුර, ලිපිනය සහ දත්ත ගබඩා මුරපදය එහි දමන්න. අකුරු සහ ඉලක්කම්වලින් සෑදූ දිගු මුරපදයක් තෝරන්න.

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

:::step title="Compose ගොනුව ලියන්න"
එය අසල, `compose.yaml` නමින් ගොනුවක් සාදන්න.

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

:::step title="නිදසුන ආරම්භ කරන්න"
බහාලුම් ආරම්භ කර, ඉන්පසු පළමුවැන්න දත්ත ගබඩාව සූදානම් කරන ආකාරය බලන්න.

```
docker compose up -d
docker compose logs -f app
```

පළමු ආරම්භය විනාඩි එකක් දෙකක් ගතවේ. ලොගයේ Apache ආරම්භ වී ඇති බව පෙනෙන විට, ලොගයෙන් පිටවීමට Ctrl+C ඔබන්න. බහාලුම් දිගටම ධාවනය වේ.
:::

:::step title="ඉදිරියෙන් HTTPS තබන්න"
`app` බහාලුම සේවාදායකයේ 8080 තොටුපොළෙහි, සේවාදායකයට පමණක් සවන් දෙයි. ඔබේ ප්‍රතිලෝම ප්‍රොක්සිය එයට යොමු කරන්න. සහතිකය තනිවම ලබා ගන්නා Caddy සමඟ, සම්පූර්ණ වින්‍යාසය මෙයයි:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

`https://monica.example.com` විවෘත කරන්න. ඔබට Monica හි පිවිසුම් තිරය පෙනිය යුතුය.

### ගොනු දෙකෙන් තීරණය වන දේ

- **`MONICA_SELF_HOSTED=true`** සුරක්ෂිතාගාර, සම්බන්ධතා සහ ගබඩාව පිළිබඳ සීමා ඉවත් කරයි. එය නොමැතිව, monicahq.com හි නොමිලේ සැලැස්මේ සීමා සෑම ගිණුමකටම බලපායි.
- **`APP_TRUSTED_PROXIES=*`** සෑම ඉල්ලීමක් ගැනම ප්‍රතිලෝම ප්‍රොක්සිය පවසන දේ විශ්වාස කිරීමට Monica ට කියයි. තොටුපොළ විවෘත වන්නේ සේවාදායකයට පමණි, එබැවින් බහාලුමට ළඟා විය හැක්කේ ඔබේ ප්‍රොක්සියට පමණි, එබැවින් මෙහි මෙය ආරක්ෂිතයි. ඔබ තොටුපොළ වඩාත් පුළුල් ලෙස විවෘත කරන්නේ නම්, ඒ වෙනුවට ඔබේ ප්‍රොක්සියේ ලිපිනය දෙන්න.
- **`QUEUE_CONNECTION=database`** පසුබිම් වැඩ `queue` බහාලුමට භාර දෙයි. රූපය පමණක් නම් ඒ වැඩ කරන්නේ මිනිසුන් තිරයේ බලා සිටින අතරතුරයි.
- **`storage` පරිමාව** මිනිසුන් අමුණන ගොනු සහ Monica තමන් වෙනුවෙන්ම ජනනය කරන යතුරු තබා ගනී. `database` පරිමාව අනෙක් සියල්ල තබා ගනී. එක්කෙනෙක් ඉවත් කිරීමෙන් දත්ත විනාශ වේ.

:::warning
`docker compose down` ඔබේ දත්ත තබා ගනී. `docker compose down --volumes` පරිමා දෙකම මකා දමන අතර, ඒ සමඟ නිදසුනේ සෑම ගිණුමක්ම ද මැකේ.
:::

`.env` හි සැකසුමක් වෙනස් කරන විට, `docker compose up -d` නැවත ධාවනය කරන්න. Compose අලුත් අගයන් සමඟ බහාලුම් නැවත සාදයි.

පරිපාලකයෙකු නම් කරන විධානය වැනි Monica හි විධානයක් ධාවනය කිරීමට, එය `app` බහාලුමේ ධාවනය කරන්න:

```
docker compose exec app php artisan monica:list-flags
```

### Monica හට එහි ගබඩාවට ලිවිය නොහැකි නම්

Monica බහාලුම තුළ `www-data` පරිශීලකයා ලෙස ධාවනය වේ. 2026 දෙසැම්බර් 16 ට පෙර ප්‍රකාශිත රූප වෙනත් පරිශීලකයෙකු භාවිත කළ අතර, `storage` පරිමාවේ ගොනු තවමත් අයිති එම පරිශීලකයාටය. එවැනි රූපයකින් යාවත්කාලීන කළ පසු, `app` බහාලුම නැවත නැවතත් ආරම්භ වන අතර, Monica හට එහි ගබඩාවට ලිවිය නොහැකි බව එහි ලොගය පවසයි.

ගොනු නව පරිශීලකයාට පවරා, ඉන්පසු Monica නැවත ආරම්භ කරන්න:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

මෙය වෙනස් කරන්නේ ගොනුවල හිමිකරු මිස ඒවායේ අන්තර්ගතය නොවේ. පැරණි රූපයක් සමඟ සෑදූ පරිමාවේ උපස්ථයක් ප්‍රතිසාධනය කළ පසුත් එයම කරන්න.

### FrankenPHP සමඟ Monica පූරණය කර තබා ගන්න

`main-apache` රූපය සෑම ඉල්ලීමක් සඳහාම Monica නැවත ආරම්භ කරයි. ව්‍යාපෘතිය `main-octane-frankenphp` ද ප්‍රකාශයට පත් කරයි, එය Monica එක් වරක් ආරම්භ කර, මතකයේ තබා ගෙන, සෑම ඉල්ලීමකටම එතැනින් පිළිතුරු දෙයි. එම නැවත නැවත සිදුවන වැඩෙන් සේවාදායකය බේරා ගැනීමට කැමති නම් එය තෝරන්න. වෙනස් කිරීමට හේතුවක් නැත්නම් `main-apache` සමඟම සිටින්න: දෙකෙන්ම ධාවනය වන්නේ එකම Monica ය.

මෙම රූපය පිළිතුරු දෙන්නේ බ්‍රවුසරයට පමණි, වෙන කිසිවකට නොවේ. `queue` සහ `cron` බහාලුම් `main-apache` රූපයම තබා ගනී. `compose.yaml` හි `app` ට නව රූපය දී, අනෙක් දෙකෙහි කලින් රූපය නම් කරන්න:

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

`image` පේළි පමණක් වෙනස් කර, ගොනුවේ ඉතිරි කොටස එලෙසම තබන්න. ඉන්පසු `docker compose up -d` ධාවනය කරන්න. ඔබේ දත්ත තිබූ තැනම පවතී, කලින් පේළි යළි තැබීමෙන් ඔබට ආපසු යා හැක.

## මූලාශ්‍රවලින් ස්ථාපනය කරන්න

### සේවාදායකයට අවශ්‍ය දේ

| මෘදුකාංගය | අනුවාදය | එය කුමක් සඳහාද |
| --- | --- | --- |
| PHP | 8.4 හෝ පසුව, PHP-FPM සමඟ | Monica ධාවනය කරයි |
| Composer | 2 | PHP ඇසුරුම් ස්ථාපනය කරයි |
| Bun | `package.json` හි `packageManager` යටතේ නම් කර ඇති අනුවාදය | ශෛලි සහ ස්ක්‍රිප්ට් එක් වරක් ගොඩනඟයි |
| Git | මෑත ඕනෑම අනුවාදයක් | කේතය ලබා ගනී |
| වෙබ් සේවාදායකයක් | nginx, Apache හෝ Caddy | HTTPS වලට පිළිතුරු දී ඉල්ලීම් PHP වෙත භාර දෙයි |
| දත්ත ගබඩාවක් | SQLite, MySQL, MariaDB හෝ PostgreSQL | මිනිසුන් සටහන් කරන සියල්ල තබා ගනී |

PHP ට දිගු ද අවශ්‍ය වේ, ඒවා අතර `bcmath`, `curl`, `intl`, `mbstring` සහ `sodium` ඇත. ඔබට එම ලැයිස්තුව අතින් පරීක්ෂා කිරීමට අවශ්‍ය නැත: පහත පියවරවල ඇති විධානයක් නැතිවී ඇති ඒවා නම් කරයි. Composer වෙනත් තුනක් පරීක්ෂා නොකරයි, ප්‍රකාශිත රූපයේ ඒවා ඇත, එබැවින් ඒවා ද ස්ථාපනය කරන්න: `gd`, `zip`, සහ ඔබේ දත්ත ගබඩාවේ PDO ධාවකය (`pdo_sqlite`, `pdo_mysql` හෝ `pdo_pgsql`). `php -m` ඔබේ PHP සතු දේ ලැයිස්තුගත කරයි.

පියවර Monica `/var/www/monica` හි ස්ථාපනය කරන අතර වෙබ් සේවාදායකය `www-data` පරිශීලකයා ලෙස ධාවනය වන බව උපකල්පනය කරයි. දෙකම ඔබේ සේවාදායකයට ගැළපෙන සේ වෙනස් කරන්න.

::::steps
:::step title="කේතය ලබා ගන්න"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="PHP ඇසුරුම් ස්ථාපනය කරන්න"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

පළමු විධානය ඔබේ PHP හි නොමැති දේ ලැයිස්තුගත කරයි. නැතිවී ඇති දිගු ස්ථාපනය කර, ඉන්පසු දෙවැන්න ධාවනය කරන්න.
:::

:::step title="සැකසුම් ලියන්න"
උදාහරණ ගොනුව පිටපත් කර, ඉන්පසු `.env` සංස්කාරකයක විවෘත කරන්න.

```
cp .env.example .env
```

මෙම පේළි වෙනස් කරන්න:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

`MONICA_SELF_HOSTED=true` උදාහරණ ගොනුවේ ඇති ආකාරයටම තබන්න. එය සුරක්ෂිතාගාර, සම්බන්ධතා සහ ගබඩාව පිළිබඳ සීමා ඉවත් කරයි.

උදාහරණ ගොනුව SQLite භාවිත කරයි, එයට දත්ත ගබඩා සේවාදායකයක් අවශ්‍ය නැත. MySQL, MariaDB හෝ PostgreSQL භාවිත කිරීමට, `DB_CONNECTION` සකසා එයට පහළ ඇති `DB_` පේළි පුරවන්න. සෑම සැකසුමක්ම @doc(hosting.configuration) ලැයිස්තුගත කරයි.
:::

:::step title="ශෛලි සහ ස්ක්‍රිප්ට් ගොඩනඟන්න"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="දත්ත ගබඩාව සහ යෙදුම සූදානම් කරන්න"
සැකසුම් විධානයේ භාග දෙක, මෙම පිළිවෙලින් ධාවනය කරන්න.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

පළමුවැන්න ගබඩා ෆෝල්ඩරය සබැඳ, AI සහායකයන්ගේ ටෝකන අත්සන් කරන යතුරු සාදා, වින්‍යාසය සම්පාදනය කරයි. දෙවැන්න වගු සාදා, වෙළඳපොළේ ප්‍රවර්ග වැනි යොමු දත්ත පුරවයි. දත්ත ගබඩාව තවම ආරම්භ වෙමින් තිබේ නම් ඒ දෙකම මිනිත්තුවක් දක්වා බලා සිටින අතර, SQLite ගොනුව නැති විට ඒ දෙකම එය සාදයි.
:::

:::step title="ගොනු වෙබ් සේවාදායකයට දෙන්න"
වෙබ් සේවාදායකයට ෆෝල්ඩර දෙකක ලිවීමට හැකි විය යුතුය, ඔබ SQLite භාවිත කරන්නේ නම් දත්ත ගබඩා ෆෝල්ඩරයේ ද.

```
chown -R www-data:www-data storage bootstrap/cache database
```

මෙතැන් සිට, සෑම `php artisan` විධානයක්ම එම පරිශීලකයා ලෙස ධාවනය කරන්න, එහි ඉදිරියෙන් `sudo -u www-data` සමඟ. වෙනත් පරිශීලකයෙකු ලෙස ධාවනය කරන විධානයක් වෙබ් සේවාදායකයට ලිවිය නොහැකි ගොනු ඉතිරි කරයි.
:::
::::

:::note
Monica එහි වින්‍යාසය සම්පාදනය කරයි. ඔබ `.env` සංස්කරණය කරන සෑම වාරයකම, `sudo -u www-data php artisan monica:setup --build --force` නැවත ධාවනය කර, ඉන්පසු පෝලිම් සේවකයා යළි ආරම්භ කරන්න.
:::

### වෙබ් සේවාදායකය Monica වෙත යොමු කරන්න

වෙබ් සේවාදායකය `public` ෆෝල්ඩරය, සහ වෙනත් කිසිවක් නොව, සේවය කළ යුතු අතර, ගොනුවක් නොවන සෑම ඉල්ලීමක්ම `index.php` වෙත යැවිය යුතුය. PHP-FPM සමඟ nginx සඳහා, අඩවියක් මෙසේ පෙනේ:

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

PHP-FPM සොකට් එකේ මාර්ගය ඔබේ පද්ධතිය අනුව වෙනස් වේ. nginx සහ PHP පෙරනිමියෙන් පිළිගන්නේ කුඩා උඩුගත කිරීම් පමණි, එබැවින් nginx හි `client_max_body_size`, සහ PHP හි `upload_max_filesize` සහ `post_max_size`, මිනිසුන් අමුණන ගොනුවල ප්‍රමාණයට ඔසවන්න. ඉන්පසු, ලිපිනය HTTPS හරහා පිළිතුරු දීමට, උදාහරණයක් ලෙස Certbot සමඟ, සහතිකයක් එක් කරන්න.

:::warning
වෙබ් සේවාදායකය කිසිවිටෙක `/var/www/monica` වෙත යොමු නොකරන්න. එම ෆෝල්ඩරයේ ඔබේ යතුර සහ මුරපද සහිත `.env` ඇති අතර, වෙබ් සේවාදායකය එය ඉල්ලන ඕනෑම කෙනෙකුට දෙනු ඇත.
:::

### පසුබිම් වැඩ ධාවනය කරමින් තබන්න

වෙබ් සේවාදායකය අසල දේවල් දෙකක් ධාවනය විය යුතුය. ඒවා නොමැතිව, කිසිදු විද්‍යුත් තැපෑලක් නොයන අතර කිසිදු සිහිකැඳවීමක් නොයැවේ.

**පෝලිම් සේවකයා** කිසිවිටෙක නොනවතින ක්‍රියාවලියකි. ඔබේ පද්ධතියට එය පණපිටින් තබා ගැනීමට ඉඩ දෙන්න. systemd සමඟ, `/etc/systemd/system/monica-queue.service` සාදන්න:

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

ඉන්පසු එය දැන් සහ සෑම ආරම්භයකම පණ ගන්වන්න:

```
systemctl enable --now monica-queue
```

**කාලසටහන්කරු** යනු cron විසින් සෑම විනාඩියකටම ධාවනය කරන විධානයකි. `crontab -u www-data -e` සමඟ වෙබ් සේවාදායක පරිශීලකයාගේ crontab විවෘත කර මෙම පේළිය එක් කරන්න:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

`https://monica.example.com` විවෘත කරන්න. ඔබට Monica හි පිවිසුම් තිරය පෙනිය යුතුය.

## ස්ථාපනයෙන් පසු

ඔබේ සත්කාරක සපයන්නා දැනටමත් ඔබේ පරිපාලක ගිණුම සාදා ඇත්නම්, සැකසුමේදී ඔබ තෝරාගත් විද්‍යුත් තැපැල් ලිපිනය සහ මුරපදය සමඟ පිවිසෙන්න. පහත පියවර තුන මඟ හරින්න.

තවමත් කිසිවෙකුට ගිණුමක් නැත්නම්, පළමු පරිපාලක සෑදීමට මෙම පියවර අනුගමනය කරන්න.

::::steps
:::step title="ඔබේ ගිණුම සාදන්න"
බ්‍රවුසරයක ඔබේ නිදසුන විවෘත කර ලියාපදිංචි වන්න. @doc(start.create-account) එය ඔබට පෙන්වයි.
:::

:::step title="ඔබේ විද්‍යුත් තැපැල් ලිපිනය තහවුරු කරන්න"
ඔබේ ලිපිනය තහවුරු කිරීමට Monica ඔබට සබැඳියක් විද්‍යුත් තැපෑලෙන් එවයි. අලුත් නිදසුනක් කිසිදු විද්‍යුත් තැපෑලක් නොයවයි: එය සෑම එකක්ම එහි ලොගයට ලියයි. සබැඳිය එහි කියවා, ඔබ ලියාපදිංචි වූ බ්‍රවුසරයේම විවෘත කරන්න.

Docker Compose සමඟ:

```
docker compose logs queue app
```

මූලාශ්‍රවලින්, ලොගය `storage/logs/laravel.log` ගොනුවයි. `Confirm my email address:` ලෙස ආරම්භ වන පේළිය සොයන්න. පෝලිම් සේවකයා එය ලියන බැවින්, එය පෙනෙන්නේ සේවකයා ධාවනය වූ පසුවයි.
:::

:::step title="ඔබම පරිපාලකයා ලෙස නම් කරන්න"
@doc(admin.first-administrator) අනුගමනය කරන්න. Docker Compose සමඟ, එය දෙන විධානයට ඉදිරියෙන් `docker compose exec app` දමන්න.
:::
::::

ඔබම Monica ස්ථාපනය කරන විට මෙම පෙරනිමි බලපායි. ඔබේ සත්කාරක සපයන්නා ඒවා වෙනස් කළ හැක.

- **එයට ළඟා වන ඕනෑම කෙනෙකුට ලියාපදිංචි විය හැක.** ලියාපදිංචිය පෙරනිමියෙන් විවෘතයි. පරිපාලකයෙකු එය පරිපාලන අවකාශයෙන් වසයි: @doc(admin.configuration) බලන්න.
- **ඔබ `MAIL_MAILER` සහ ඒ සමඟ යන සැකසුම් සකසන තුරු එය විද්‍යුත් තැපෑල නොයවයි.** @doc(hosting.configuration) හි විද්‍යුත් තැපෑල කොටස ඒවා ලැයිස්තුගත කරයි.
- **සමහර හැකියාවන් ක්‍රියාවිරහිතයි.** තවමත් ගොඩනඟමින් පවතින ඒවා ධජ පිටුපස ඇති අතර, අලුත් නිදසුනක එකක් හැර සෑම ධජයක්ම ක්‍රියාවිරහිතයි. ඒවා ක්‍රියාත්මක කරන ආකාරය @doc(admin.flags) පෙන්වයි.

## ඊළඟ පියවර

- පරිපාලන අවකාශය විවෘත කිරීමට @doc(admin.first-administrator).
- සෑම සැකසුමක් සහ එහි පෙරනිමිය සඳහා @doc(hosting.configuration).
- තවමත් ගොඩනඟමින් පවතින හැකියාවන් ක්‍රියාත්මක කිරීමට @doc(admin.flags).

## නිකුතුවක සංරක්ෂිත ගොනුව පරීක්ෂා කරන්න

GitHub හි සෑම නිකුතුවකම එක් සංරක්ෂිත ගොනුවක් සහ ද්‍රව්‍ය ලැයිස්තු දෙකක් ඇත. `monica-v1.2.3.tar.bz2` යනු යෙදුමයි. `monica-v1.2.3.php.cdx.json` සහ `monica-v1.2.3.js.cdx.json` මඟින් යෙදුමට ඇතුළත් වූ PHP පැකේජ සහ JavaScript පැකේජ ඒවායේ අනුවාද සහ බලපත්‍ර සමඟ ලැයිස්තුගත කරයි. ද්‍රව්‍ය ලැයිස්තු දෙකම ආරක්ෂණ මෙවලම්වලට කියවිය හැකි CycloneDX ආකෘතියෙන් ඇත.

සංරක්ෂිත ගොනුවට GitHub විසින් අත්සන් කළ ප්‍රකාශයක සහාය ඇත. එය ගොනුව ගොඩනඟා ඇත්තේ කුමන ගබඩාවෙන් සහ කුමන workflow එකෙන්ද යන්න කියයි, එබැවින් සැබෑ නිකුතුවක් වෙනස් කළ පිටපතකින් වෙන්කර හඳුනාගත හැකිය. සෑම ද්‍රව්‍ය ලැයිස්තුවක්ම යෙදුමේ සංරක්ෂිත ගොනුව පිළිබඳ අත්සන් කළ ප්‍රකාශයක් තුළ ඇත. ඔබ එය [GitHub CLI](https://cli.github.com) සමඟ පරීක්ෂා කරයි. `v1.2.3` වෙනුවට ඔබ බාගත් නිකුතුව යොදන්න.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

සෑම විධානයක්ම ගොනුව සත්‍යාපිත බව මුද්‍රණය කරයි, නොවේ නම් අසාර්ථක වෙයි. අසාර්ථක වීමක් යනු ගොනුව නිකුතුව ගොඩනැඟූවක් නොවන බවයි, එබැවින් එය ස්ථාපනය නොකරන්න.

ද්‍රව්‍ය ලැයිස්තුවක් නිකුතුව ගොඩනැඟූවක්දැයි පරීක්ෂා කිරීමට, එය යෙදුමේ සංරක්ෂිත ගොනුව පිළිබඳ ප්‍රකාශ සමඟ සසඳන්න. ගොනුව ඉන් එකකට ගැළපෙන විට විධානය `true` මුද්‍රණය කරයි. JavaScript ද්‍රව්‍ය ලැයිස්තුව සඳහා `.js.cdx.json` ගොනුව සමඟ එය නැවත කරන්න.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
ප්‍රකාශ පවතින්නේ පොදු ගබඩාවේ ගොඩනඟන ලද නිකුතු සඳහාය. වෙනත් තැනක, උදාහරණයක් ලෙස ඔබේම fork එකක, ගොඩනඟන ලද නිකුතුවක ගොනු ප්‍රකාශ නොමැතිව ඇත.
:::
