---
id: hosting.configuration
title: වින්‍යාස යොමුව
description: නිදසුනක් එහි පරිසරයෙන් කියවන සෑම සැකසුමක්ම, එහි පෙරනිමිය, එය කරන දේ සහ පරිපාලන අවකාශයට එය වෙනස් කළ හැකිද යන්න සොයා බලන්න.
slug: winyasa-yomuwa
section: obema-awasthawak-dhawanaya-karanna
last_updated: 2026-12-20
---

# වින්‍යාස යොමුව

Monica එහි පරිසරයෙන් කියවන සෑම සැකසුමක්ම: එය කරන දේ, එහි පෙරනිමිය, සහ පරිපාලකයෙකුට එය පරිපාලන අවකාශයෙන් වෙනස් කළ හැකිද යන්න. නිදසුනකට ආරම්භ වීමට අත්‍යවශ්‍ය සැකසුම් පළමුව ඇත.

*ස්වයං සත්කාර නිදසුනක ක්‍රියාකරුවන් සඳහා.*

## සැකසුමක් Monica වෙත ළඟා වන ආකාරය

Monica එහි සැකසුම් පරිසර විචල්‍යවලින් කියවයි. සේවාදායකයක, ඔබ ඒවා ස්ථාපනයේ මූලයේ `.env` නමින් ගොනුවක ලියයි, `.env.example` හි පිටපතකින් පටන් ගනිමින්. බහාලුමක, ඔබ ඒවා බහාලුමට යවයි.

නිෂ්පාදනය සඳහා සකසන විට Monica එහි වින්‍යාසය සම්පාදනය කරයි. සේවාදායකයක අගයක් වෙනස් කළ පසු, `php artisan monica:setup --build` නැවත ධාවනය කරන්න, ඉන්පසු පෝලිම් සේවකයන් යළි ආරම්භ කරන්න, ඔවුන් ආරම්භ වන විට සැකසුම් එක් වරක් පමණක් කියවයි.

### පරිපාලන අවකාශය පළමුව

සමහර සැකසුම් පරිපාලන අවකාශයෙන්, **නිදසුනේ සැකසුම්** තිරයෙන් ද වෙනස් කළ හැක. සෑම වගුවකම **පරිපාලන අවකාශය** තීරුව කුමන ඒවාදැයි කියයි. ඒවා සඳහා:

- පරිපාලන අවකාශයෙන් සුරකින අගයක් පරිසරයේ අගයට වඩා බලපායි.
- පරිපාලන අවකාශයේ සැකසුම ආපසු හැරවීමෙන් සුරකින ලද අගය ඉවත් වන අතර, පරිසරයේ අගය නැවත බලපායි.
- වෙනසක් වෙබ් යෙදුමට වහාම ළඟා වන අතර, පෝලිම් සේවකයෙකුට විනාඩියක් ඇතුළත ළඟා වේ.

@doc(admin.configuration) මෙම තිරය පැහැදිලි කරයි.

## සෑම නිදසුනකටම අවශ්‍ය සැකසුම්

| සැකසුම | පෙරනිමිය | එය කරන දේ |
| --- | --- | --- |
| `APP_KEY` | කිසිවක් නැත. **අවශ්‍ය** | නිදසුනේ සංකේතන යතුර. පහත බලන්න. |
| `APP_URL` | `http://localhost`. **අවශ්‍ය** | නිදසුනේ ප්‍රසිද්ධ ලිපිනය, උදාහරණයක් ලෙස `https://monica.example.com`. Monica එහි සබැඳි එයින් සාදයි, මුරයතුරු එහි සත්කාරකයට බැඳී ඇත. |
| `APP_ENV` | `production` | මිනිසුන් භාවිත කරන නිදසුනක් සඳහා `production`. `local` සහ `testing` හැර, Monica සෑම සබැඳියක්ම `https` සමඟ ලියන බැවින්, නිදසුන HTTPS හරහා සේවය කළ යුතුය. |
| `MONICA_SELF_HOSTED` | `false`. **අවශ්‍ය** | එය `true` ලෙස සකසන්න. එවිට ගිණුම්වලට සුරක්ෂිතාගාර, සම්බන්ධතා හෝ ගබඩාව පිළිබඳ සීමාවක් නැත, විකිණීමට කිසිවක් පිරිනමන්නේ නැත, සහ AI සහායකයන්ට අනුපාත සීමාවක් නැත. එය පරිපාලන අවකාශයේ පෙන්වන අතර එහිදී වෙනස් කළ නොහැක. |
| `DB_CONNECTION` | `sqlite` | දත්ත රඳවා ගන්නා දත්ත ගබඩාව: `sqlite`, `mysql`, `mariadb` හෝ `pgsql`. පහත දත්ත ගබඩාව බලන්න. |
| `APP_TRUSTED_PROXIES` | කිසිවක් නැත | **ප්‍රතිලෝම ප්‍රොක්සියක් පිටුපස අවශ්‍යයි.** නිදසුනට ඉදිරියෙන් ඇති ප්‍රොක්සිවල ලිපින හෝ පරාස, කොමාවලින් වෙන් කර, නැතහොත් සම්බන්ධ වන ඕනෑම එකක් විශ්වාස කිරීමට `*`. එය නොමැතිව, Monica ප්‍රොක්සිය අමුත්තා ලෙස සලකන අතර, ඉල්ලීම ගැන ප්‍රොක්සිය පවසන දේ නොසලකා හරියි. |

### සංකේතන යතුර

`APP_KEY` මගින් Monica එහි දත්ත ගබඩාවේ සංකේතනය කර ගබඩා කරන දේ, පරිපාලන අවකාශයෙන් සුරකින සෑම සැකසුමකින්ම පටන් ගෙන සංකේතනය කරන අතර, එය විද්‍යුත් තැපෑලෙන් යවන සබැඳිවලට අත්සන් කරයි.

ඕනෑම විධානයකින් එකක් ජනනය කර, `base64:` උපසර්ගය තබා ගන්න:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

නිදසුනේ සෑම ක්‍රියාවලියකටම එම යතුරම දෙන්න: වෙබ් යෙදුම, පෝලිම් සේවකයා සහ කාලසටහන්කරු.

:::warning
`APP_KEY` හි පිටපතක් සේවාදායකයෙන් පිටත තබා ගන්න. ඔබ එය නැති කරගත්තොත්, හෝ පහත විස්තර කර ඇති පරිදි පරණ එක තබා නොගෙන එය ප්‍රතිස්ථාපනය කළොත්, පරිපාලන අවකාශයෙන් සුරකින ලද සැකසුම් සහ Monica සංකේතනය කළ අනෙක් සියල්ල තවදුරටත් කියවිය නොහැකි වන අතර, කිසිදු දත්ත ගබඩා උපස්ථයකට ඒවා ආපසු ගෙන ඒමට නොහැක.
:::

යතුර වෙනස් කිරීමට, අලුත් එක `APP_KEY` හි ද පරණ එක `APP_PREVIOUS_KEYS` හි ද දමන්න. Monica අලුත් යතුරින් සංකේතනය කරන අතර, පරණ එකින් සංකේතනය කළ දේ තවමත් කියවිය හැක. `APP_PREVIOUS_KEYS` කොමාවලින් වෙන් කළ යතුරු කිහිපයක් පිළිගනී.

මුරයතුරු `PASSKEYS_USER_HANDLE_SECRET` මත රඳා පවතී, ඔබ එය සකසන තුරු එය `APP_KEY` හි අගය ගනී. `APP_KEY` වෙනස් කිරීමට පෙර, `PASSKEYS_USER_HANDLE_SECRET` පරණ යතුරට සකසන්න, එවිට මිනිසුන් දැනටමත් ලියාපදිංචි කළ මුරයතුරු ඒවා සාදන ලද රහසම තබා ගනී.

## යෙදුම

| සැකසුම | පෙරනිමිය | එය කරන දේ | පරිපාලන අවකාශය |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | පිටු මාතෘකා සහ විද්‍යුත් තැපැල්වල පෙන්වන නම. | නැත |
| `APP_DEBUG` | `false` | දෝෂයක විස්තරය තිරයේ පෙන්වයි. එම විස්තරයට ඔබේ වින්‍යාසයේ කොටස් ඇතුළත් බැවින්, මිනිසුන් භාවිත කරන නිදසුනක එය `false` ලෙස තබන්න. | නැත |
| `APP_LOCALE` | `en` | පාඨකයාට අවශ්‍ය භාෂාව කිසිවක් නොකියන විට භාවිත කරන භාෂාව. | නැත |
| `APP_FALLBACK_LOCALE` | `en` | පරිවර්තනයක් නැති වාක්‍යයක් සඳහා භාවිත කරන භාෂාව. | නැත |
| `APP_TRUSTED_HOSTS` | කිසිවක් නැත | `APP_URL` හි සත්කාරකයට සහ එහි උප වසම්වලට අමතරව නිදසුන පිළිතුරු දෙන සත්කාරක නම් කරන රෙගුලර් ප්‍රකාශන, කොමාවලින් වෙන් කර. සකසූ පසු, වෙනත් ඕනෑම සත්කාරකයක් සඳහා ඉල්ලීමක් ප්‍රතික්ෂේප වේ. | නැත |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | නිදසුන Cloudflare හරහා සේවය කරන විට එය `true` ලෙස සකසන්න. එවිට එහි ලිපින පරාස `APP_TRUSTED_PROXIES` ට අමතරව විශ්වාස කෙරේ. දෙකෙන් එකක් වෙනස් කළ පසු `php artisan cloudflare:reload` ධාවනය කරන්න. | නැත |
| `APP_PREVIOUS_KEYS` | කිසිවක් නැත | `APP_KEY` හි පෙර අගයන්, කොමාවලින් වෙන් කර. | නැත |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down` හි තත්ත්වය තබා ඇති තැන. | නැත |
| `MONICA_INSTANCE` | `APP_URL` හි සත්කාරකය | නිදසුන `/api/status` හිදී වාර්තා කරන නම. | නැත |
| `MONICA_VERSION` | ස්ථාපනය කළ නිකුතුව | නිදසුන `/api/status` හිදී වාර්තා කරන අනුවාදය. එය සකසා නොතබන්න. | නැත |
| `MONICA_COMMIT` | ස්ථාපනය කළ කොමිටය | යොමු දත්ත නැවත බීජ කළ යුතුද යන්න තීරණය කිරීමට `monica:setup` සසඳන කොමිටය. එය සකසා නොතබන්න. | නැත |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | ඔබේ නිදසුනේ භාවිත කොන්දේසි ඇති තැන. | නැත |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | ඔබේ නිදසුනේ රහස්‍යතා ප්‍රතිපත්තිය ඇති තැන. | නැත |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | මෙම මාර්ගෝපදේශයේ ශීර්ෂය සබැඳෙන ප්‍රසිද්ධ අඩවිය. | නැත |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | ඕනෑම කෙනෙකුට කියවිය හැකි පිටු, එනම් මෙම මාර්ගෝපදේශය, සංවර්ධක ලේඛන සහ වෙළඳපොළ, සෙවුම් යන්ත්‍රවලට ලැයිස්තුගත කළ හැකිද යන්න. මෙය කුමක් කීවත් අනෙක් සෑම පිටුවක්ම ඉවත් කෙරේ. | නැත |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | කිසිවක් නැත | බෙදාගැනීමේ සබැඳියක චාරිකා දින කීයක් තබා ගනීද. හිස්ව තැබුවහොත් සෑම චාරිකාවක්ම තබා ගනී. | නැත |
| `MONICA_SUPPORT_ENABLED` | `false` | මිනිසුන්ට Monica ඇතුළතින් පරිපාලකයන්ට ලිවිය හැකිද යන්න. | නැත |
| `MONICA_CHANGELOG_ENABLED` | `false` | නිදසුන එහි ඡන්ද සහ අදහස් සමඟ අලුත් දේවල් පෙන්වන්නේද යන්න. | ඔව් |

## දත්ත ගබඩාව

| සැකසුම | පෙරනිමිය | එය කරන දේ |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` හෝ `pgsql`. |
| `DB_DATABASE` | SQLite සඳහා `database/database.sqlite`, අනෙක් ඒවාට `laravel` | SQLite ගොනුවේ මාර්ගය, හෝ දත්ත ගබඩාවේ නම. |
| `DB_HOST` | `127.0.0.1` | දත්ත ගබඩා සේවාදායකයේ සත්කාරකය. |
| `DB_PORT` | `3306`, හෝ PostgreSQL සඳහා `5432` | දත්ත ගබඩා සේවාදායකයේ තොටුපොළ. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, හිස් | Monica සම්බන්ධ වන ගිණුම. |
| `DB_URL` | කිසිවක් නැත | ඉහත සැකසුම් වෙනුවට, සම්පූර්ණ සම්බන්ධතාව එක් ලිපිනයක් ලෙස. |
| `DB_SOCKET` | කිසිවක් නැත | MySQL සහ MariaDB සඳහා Unix සොකට් එකක්. |
| `DB_CHARSET`, `DB_COLLATION` | MySQL සහ MariaDB සඳහා `utf8mb4` සහ `utf8mb4_unicode_ci`, PostgreSQL සඳහා `utf8` | සම්බන්ධතාවේ අක්ෂර කට්ටලය සහ සංසන්දන ක්‍රමය. |
| `MYSQL_ATTR_SSL_CA` | කිසිවක් නැත | TLS හරහා MySQL හෝ MariaDB වෙත ළඟා වීමට සහතික අධිකාරි ගොනුව. |
| `DB_SSLMODE` | `prefer` | PostgreSQL TLS භාවිත කරන ආකාරය. |
| `DB_FOREIGN_KEYS` | `true` | SQLite විදේශීය යතුරු බලාත්මක කරයිද යන්න. එය සක්‍රියව තබන්න. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | MySQL, MariaDB හෝ PostgreSQL හි ස්මාර්ට් ලැයිස්තුවක් පිටුපස ඇති විමසුම අත්හැරීමට පෙර කොපමණ වේලාවක් ක්‍රියාත්මක විය හැකිද. SQLite හි එවැනි සීමාවක් නැත. |

මේවායින් කිසිවක් පරිපාලන අවකාශයෙන් වෙනස් කළ නොහැක.

## සැසි සහ හැඹිලිය

| සැකසුම | පෙරනිමිය | එය කරන දේ |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | සැසි තබා ඇති තැන: `database`, `file`, `redis` හෝ `memcached`. |
| `SESSION_LIFETIME` | `120` | ක්‍රියාකාරකමක් නොමැතිව සැසියක් පවතින විනාඩි ගණන. |
| `SESSION_ENCRYPT` | `false` | සැසියක අන්තර්ගතය එය තබා ඇති තැන සංකේතනය කර ඇත්ද යන්න. |
| `SESSION_DOMAIN` | කිසිවක් නැත | සැසි කුකිය උප වසම් සමඟ බෙදා ගැනීමට පමණක් අවශ්‍යයි. |
| `SESSION_SECURE_COOKIE` | කිසිවක් නැත | සැසි කුකිය HTTPS හරහා පමණක් යැවීමට එය `true` ලෙස සකසන්න. |
| `SESSION_COOKIE` | යෙදුමේ නම සහ ඉන්පසු `-session` | සැසි කුකියේ නම. |
| `CACHE_STORE` | `database` | හැඹිලිය තබා ඇති තැන: `database`, `file`, `redis`, `memcached` හෝ `dynamodb`. |
| `CACHE_PREFIX` | `APP_NAME` වලින් සාදන ලද | යෙදුම් කිහිපයක් එක් හැඹිලියක් බෙදා ගන්නා විට පමණක් අවශ්‍යයි. |
| `PENNANT_STORE` | `database` | ධජවල තත්ත්වය තබා ඇති තැන. එය තිබෙන ලෙසම තබන්න. |
| `REDIS_CLIENT` | `phpredis` | Monica Redis වෙත ළඟා වන PHP දිගුව. එය තිබෙන ලෙසම තබන්න. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | හැඹිලිය, සැසි හෝ පෝලිම Redis භාවිත කරන විට Redis සේවාදායකය. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | කිසිවක් නැත | Monica Redis වෙත සම්බන්ධ වන ගිණුම. |
| `REDIS_URL` | කිසිවක් නැත | සම්පූර්ණ Redis සම්බන්ධතාව එක් ලිපිනයක් ලෙස. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | කිසිවක් නැත | Redis හැඹිලිය එහි අගයන් ගබඩා කරන ආකාරය: `php`, `igbinary`, `msgpack` හෝ `json`, ඉන්පසු `lzf`, `zstd` හෝ `lz4`. PHP Redis දිගුව ඔබ තෝරන එකෙන් සාදා තිබිය යුතුය. එකක් වෙනස් කළ පසු `php artisan cache:clear` ධාවනය කරන්න. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | හැඹිලිය හෝ සැසි එය භාවිත කරන විට Memcached සේවාදායකය. |

මේවායින් කිසිවක් පරිපාලන අවකාශයෙන් වෙනස් කළ නොහැක.

## පසුබිම් වැඩ

| සැකසුම | පෙරනිමිය | එය කරන දේ |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | පසුබිම් වැඩ බලා සිටින තැන: `database`, `redis`, `sqs` හෝ `sync`. `sync` සමඟ කිසිවක් බලා නොසිටී: වැඩය එය ඉල්ලූ ඉල්ලීම අතරතුර සිදු කෙරෙන අතර, පෝලිම් සේවකයෙකු අවශ්‍ය නොවේ. `.env.example` සහ ප්‍රකාශිත බහාලුම් රූපය දෙකම `sync` සකසයි. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica එහි වැඩ යවන ප්‍රමුඛතා තුනෙන් එක් එකක් පිටුපස ඇති පෝලිමේ නම. පෝලිම හිස්ව ඇති විට නමක් වෙනස් කර, ඉන්පසු සේවකයන් යළි ආරම්භ කරන්න. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | අසාර්ථක වූ වැඩ සටහන් කරන තැන. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | ප්‍රධාන දත්ත ගබඩාව, `jobs`, `default`, `90` | `database` පෝලිම: එහි සම්බන්ධතාව, එහි වගුව, එහි පෙරනිමි පෝලිම, සහ අවසන් නොවූ වැඩයක් නැවත උත්සාහ කිරීමට පෙර ගතවන තත්පර ගණන. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` පෝලිම සඳහා එයම. |

මේවායින් කිසිවක් පරිපාලන අවකාශයෙන් වෙනස් කළ නොහැක.

## විද්‍යුත් තැපෑල

| සැකසුම | පෙරනිමිය | එය කරන දේ | පරිපාලන අවකාශය |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | විද්‍යුත් තැපෑල රැගෙන යන දේ: `smtp`, `resend`, `sendmail` හෝ `ses`. `log` කිසිවක් නොයවන අතර සෑම විද්‍යුත් තැපෑලක්ම ලොගයට ලියයි. | ඔව් |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP සේවාදායකය. | ඔව් |
| `MAIL_SCHEME` | කිසිවක් නැත | SMTP සම්බන්ධතාවේ යෝජනා ක්‍රමය, උදාහරණයක් ලෙස `smtps`. | ඔව් |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | කිසිවක් නැත | ඔබේ තැපැල් සපයන්නාගෙන් ලැබෙන SMTP සේවාදායකයේ ගිණුම. | ඔව් |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME` හි අගය | විද්‍යුත් තැපෑල යවන ලිපිනය සහ නම. | ඔව් |
| `RESEND_API_KEY` | කිසිවක් නැත | `MAIL_MAILER` `resend` වන විට, ඔබේ Resend ගිණුමේ යතුර, එහි උපකරණ පුවරුවෙන්. | ඔව් |
| `RESEND_WEBHOOK_SECRET` | කිසිවක් නැත | Resend වෙබ්හුක් එකේ අත්සන් කිරීමේ රහස, එහි උපකරණ පුවරුවෙන්. එය නොමැතිව, Resend යවන බෙදාහැරීම් වාර්තා නොසලකා හරිනු ලැබේ. | ඔව් |
| `MAIL_URL` | කිසිවක් නැත | සම්පූර්ණ SMTP සම්බන්ධතාව එක් ලිපිනයක් ලෙස. | නැත |
| `MAIL_EHLO_DOMAIN` | `APP_URL` හි සත්කාරකය | Monica SMTP සේවාදායකයට තමා හඳුන්වා දෙන නම. | නැත |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` තැපැල් යවන්නාගේ විධානය. | නැත |
| `MAIL_LOG_CHANNEL` | කිසිවක් නැත | `log` තැපැල් යවන්නා ලියන ලොග නාලිකාව. | නැත |

`ses` තැපැල් යවන්නා ගොනු යටතේ ලැයිස්තුගත කර ඇති `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` සහ `AWS_DEFAULT_REGION` සැකසුම් භාවිත කරයි.

## ගොනු

| සැකසුම | පෙරනිමිය | එය කරන දේ | පරිපාලන අවකාශය |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | උඩුගත කළ ගොනු තබා ඇති තැන: ස්ථාපනයේ `storage/app/private` ෆෝල්ඩරය සඳහා `local`, බාල්දියක් සඳහා `s3`. | නැත |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | කිසිවක් නැත | ඔබේ ගබඩා සපයන්නාගෙන් ලැබෙන බාල්දියේ අක්තපත්‍ර. | නැත |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | කිසිවක් නැත | බාල්දිය සහ එහි කලාපය. | නැත |
| `AWS_ENDPOINT` | කිසිවක් නැත | S3 ට ගැළපෙන, Amazon නොවන ගබඩා සේවාවක ලිපිනය. | නැත |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO වැනි සේවා සඳහා එය `true` ලෙස සකසන්න. | නැත |
| `AWS_URL` | කිසිවක් නැත | අන්ත ලක්ෂ්‍යයෙන් වෙනස් වන විට, බාල්දියේ ප්‍රසිද්ධ ලිපිනය. | නැත |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | තනි උඩුගත කිරීමක විශාලතම ප්‍රමාණය. එය PHP වින්‍යාසයේ `upload_max_filesize` සහ `post_max_size` ට වඩා අඩුවෙන් තබන්න. | ඔව් |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | කිසිවක් නැත | රූප ක්ෂේත්‍රයකට එක් කරන JPEG, PNG හෝ WebP ඡායාරූපයක දිගම පැත්ත, පික්සල වලින්. ඊට විශාල එකක් කුඩා කර, එහි EXIF දත්ත නොමැතිව WebP ලෙස සුරැකේ, සහ මුල් පිටපත තබා නොගනී. හිස්ව තැබුවහොත් සෑම ඡායාරූපයක්ම උඩුගත කළ ආකාරයටම තබා ගනී. | නැත |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | කිසිවක් පෙන්වා නොදෙන ගොනුවක් ඉවත් කිරීමට පෙර තබා ගන්නා දින ගණන. එය 30 හෝ ඊට වැඩියෙන් තබන්න, මකා දැමූ වාර්තාවක් කුණු කූඩයේ රැඳී සිටින දින ගණන. | ඔව් |

## පිවිසීම

| සැකසුම | පෙරනිමිය | එය කරන දේ | පරිපාලන අවකාශය |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | යමෙකුට ගිණුමක් සෑදිය හැකිද යන්න. දැනටමත් ගිණුමක් ඇති අයට බලපෑමක් නැත. | ඔව් |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | ලියාපදිංචිය වසා ඇති විට, ගිණුමක් සඳහා රැඳී සිටීමට අමුත්තෙකුට විද්‍යුත් තැපැල් ලිපිනයක් තැබිය හැකිද. පරිපාලකයෙකු ඔවුන්ට පරිපාලන අවකාශයේ **පොරොත්තු ලැයිස්තුව** තුළින් ඉඩ දෙයි. | ඔව් |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | යමෙකුට විද්‍යුත් තැපෑලෙන් එවන සබැඳියකින් පිවිසිය හැකිද යන්න. | ඔව් |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | පිවිසුම් සබැඳියක් ක්‍රියා කරන කාලය. | ඔව් |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | “මා මතක තබා ගන්න” සලකුණු කරන කෙනෙක් පිවිසී සිටින කාලය. | ඔව් |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | සංවේදී වෙනසක් නැවත එය ඉල්ලීමට පෙර අනන්‍යතා තහවුරු කිරීමක් පවතින තත්පර ගණන. | නැත |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile මගින් ප්‍රසිද්ධ ආකෘති පත්‍රවලින් රොබෝවරුන් ඈත් කරයිද යන්න. | නැත |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | කිසිවක් නැත | Cloudflare උපකරණ පුවරුවෙන් ලැබෙන ඔබේ Turnstile විජට් එකේ යතුරු. | නැත |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` හි අගය | මුරයතුරු රඳා පවතින රහසක්. `APP_KEY` වෙනස් කිරීමට පෙර ඉහත සංකේතන යතුර බලන්න. | නැත |

### පිටත සපයන්නෙකු හරහා පිවිසීම

සපයන්නෙකුගේ සියලු සැකසුම් පුරවා ඇති විට එය පිරිනමනු ලැබේ. සපයන්නාගේම කොන්සෝලයේ සේවාලාභී හඳුනාගැනීම සහ රහස සාදන්න, ඔබේ නිදසුනේ ලිපිනය යටතේ, ආපසු එන ලිපිනය ලෙස `/sso/{name}/callback` එහි ලියාපදිංචි කරන්න. මෙම සියලු සැකසුම් පරිපාලන අවකාශයෙන් වෙනස් කළ හැක.

| සපයන්නා | `{name}` | සැකසුම් |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, සහ `ENTRA_TENANT` (පෙරනිමිය `common`, එය ඕනෑම Microsoft ගිණුමක් පිළිගනී) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, සහ අභිරුචි අවසර සේවාදායකයක් සඳහා `OKTA_AUTH_SERVER` |
| වෙනත් ඕනෑම OpenID Connect සපයන්නෙක් | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (බොත්තමේ නම), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, හෝ යතුර වෙනුවට `APPLE_CLIENT_SECRET` |

Apple සඳහා `socialiteproviders/apple` ඇසුරුම අවශ්‍ය වේ, ප්‍රකාශිත බහාලුම් රූපයේ එය නැත. එය නොමැතිව Apple පිරිනමන්නේ නැත.

සෑම සපයන්නෙකුම ඔබට කලාතුරකින් සැකසීමට සිදුවන ආපසු එන ලිපිනයක් ද කියවයි, එය පරිපාලන අවකාශයෙන් වෙනස් කළ නොහැක: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## සිහිකැඳවීම් සහ දැනුම්දීම්

| සැකසුම | පෙරනිමිය | එය කරන දේ | පරිපාලන අවකාශය |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | සිහිකැඳවීම්වල දින කොපමණ ඉදිරියට සූදානම් කෙරේද. | ඔව් |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | ප්‍රතික්ෂේප වූ දැනුම්දීමක් කී වතාවක් උත්සාහ කෙරේද. | ඔව් |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | අසාර්ථක වීම් කීයකින් නාලිකාවක් ක්‍රියාවිරහිත කෙරේද. | ඔව් |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | දැනුම්දීමක් තබා ගන්නා කාලය. | ඔව් |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | දුරකථන අංකයක් සනාථ කරන කේතය ක්‍රියා කරන කාලය. | නැත |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | කේතයක් සඳහා අවසර දෙන උත්සාහ ගණන. | නැත |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | කේතයක් යවන වාර ගණන. | නැත |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | කේතය නැවත ඉල්ලීමට පෙර යමෙකු බලා සිටිය යුතු කාලය. | නැත |
| `TELEGRAM_BOT_TOKEN` | කිසිවක් නැත | ඔබේ නිදසුනේ Telegram බොට්ගේ ටෝකනය, BotFather වෙතින්. | ඔව් |
| `TELEGRAM_BOT_URL` | කිසිවක් නැත | බොට්ගේ ප්‍රසිද්ධ ලිපිනය, උදාහරණයක් ලෙස `https://t.me/YourBot`. | ඔව් |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | කිසිවක් නැත | ඇමතුමක් සැබවින්ම Telegram වෙතින් පැමිණි බව ඔප්පු කරන රහස. එය `openssl rand -hex 32` සමඟ ජනනය කරන්න. | ඔව් |
| `VONAGE_KEY`, `VONAGE_SECRET` | කිසිවක් නැත | කෙටි පණිවුඩ සඳහා ඔබේ Vonage ගිණුමේ අක්තපත්‍ර. යවන දේ සඳහා ගෙවන්නේ නිදසුන ධාවනය කරන්නායි. | ඔව් |
| `VONAGE_SMS_FROM` | කිසිවක් නැත | ලබන්නෙකු දකින යවන්නා. සමහර රටවල් සැබෑ අංකයක් නොවන ඕනෑම දෙයක් ප්‍රතික්ෂේප කරයි. | ඔව් |

Telegram සඳහා `laravel-notification-channels/telegram` ඇසුරුම අවශ්‍ය වන අතර, කෙටි පණිවුඩ සඳහා `laravel/vonage-notification-channel` අවශ්‍ය වේ. ප්‍රකාශිත බහාලුම් රූපයේ මේ දෙකම නැත. එහි ඇසුරුම නොමැතිව, නාලිකාවක් ලැයිස්තුගත වී එය නොමැති බව කියයි.

## API, සහායකයන් සහ දුරකථන

| සැකසුම | පෙරනිමිය | එය කරන දේ | පරිපාලන අවකාශය |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | ඇමතුම්කරු කිසිවක් ඉල්ලන්නේ නැති විට API ලැයිස්තුවක එක් පිටුවක තබා ගන්නා අයිතම ගණන. | ඔව් |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | ඇමතුම්කරුට ඉල්ලිය හැකි විශාලතම පිටුව. | ඔව් |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | සම්බන්ධතා සාරාංශ ලැයිස්තුව සඳහා එම සංඛ්‍යා දෙකම. | නැත |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | ඒකාබද්ධ කිරීම් ක්‍රියාකාරකම් තබා ගන්නා දින ගණන: API යතුරු, සම්බන්ධ කළ යෙදුම් සහ AI සහායකයන් කළ සෑම ඉල්ලීමක්ම. මෙය සකසා නොමැති විට පැරණි `MONICA_MCP_CALL_RETENTION_IN_DAYS` තවමත් කියවයි. | නැත |
| `LARAVELSABRE_ENABLED` | `true` | දුරකථන සහ වෙනත් යෙදුම්වලට CardDAV සහ CalDAV හරහා සමමුහුර්ත විය හැකිද යන්න. | නැත |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | කිසිවක් නැත | නිදසුන පිළිගන්නා එක් එක් ජංගම යෙදුමේ පැරණිතම අනුවාදය, උදාහරණයක් ලෙස `1.2.0`. හිස් නම් සෑම අනුවාදයක්ම පිළිගනී. | නැත |

සම්බන්ධ කළ සහායකයන්ගේ ටෝකන අත්සන් කරන යතුරු ගොනු දෙකකි, `storage/oauth-private.key` සහ `storage/oauth-public.key`. ඒවා නැති විට `php artisan monica:setup` ඒවා සාදයි. ඒවා පරිසරය හරහා සැපයීමට, `PASSPORT_PRIVATE_KEY` සහ `PASSPORT_PUBLIC_KEY` සකසන්න.

## සෙවීම

| සැකසුම | පෙරනිමිය | එය කරන දේ |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | සෙවුම් යන්ත්‍රය: `database`, `meilisearch`, `typesense`, `algolia`, හෝ සෙවීම ක්‍රියාවිරහිත කිරීමට `null`. `database` සඳහා වෙන කිසිවක් අවශ්‍ය නොවන අතර එය යතුරු ලියන වැරදි ඉවසන්නේ නැත. |
| `SCOUT_PREFIX` | කිසිවක් නැත | නිදසුන් කිහිපයක් එක් යන්ත්‍රයක් බෙදා ගන්නා විට, දර්ශකවල නම් සඳහා උපසර්ගයක්. |
| `SCOUT_QUEUE` | `true` | වාර්තා පසුබිමේ දර්ශකගත කෙරේද යන්න. |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` හි අගය | දර්ශකගත කිරීම භාවිත කරන පෝලිම් සම්බන්ධතාව. |
| `FULL_TEXT_INDEX` | `true` | `database` යන්ත්‍රය MySQL, MariaDB සහ PostgreSQL හි සම්පූර්ණ පෙළ දර්ශක භාවිත කරයිද යන්න. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, කිසිවක් නැත | Meilisearch සේවාදායකය සහ එහි යතුර. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, ස්ථාන දරකයක් | Typesense සේවාදායකය සහ එහි යතුර. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | කිසිවක් නැත | ඔබේ Algolia යෙදුමේ හඳුනාගැනීම්. |

යන්ත්‍රයක් තෝරා ගැනීමෙන් පසු, `php artisan monica:rebuild-search-index` ධාවනය කරන්න. Meilisearch, Typesense සහ Algolia එක් එකකටම සේවාලාභී ඇසුරුමක් අවශ්‍ය වන අතර, ප්‍රකාශිත බහාලුම් රූපයේ ඒවායින් කිසිවක් නැත. මෙම සැකසුම්වලින් කිසිවක් පරිපාලන අවකාශයෙන් වෙනස් කළ නොහැක.

## ලොග සහ දෝෂ වාර්තා

| සැකසුම | පෙරනිමිය | එය කරන දේ |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | ලොග යන තැන: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` හෝ `null`. ප්‍රකාශිත බහාලුම් රූපය `stderr` සකසයි. |
| `LOG_STACK` | `single` | `stack` නාලිකාව ලියන නාලිකා, කොමාවලින් වෙන් කර. |
| `LOG_LEVEL` | `debug` | තබා ගන්නා අඩුම බරපතළ පණිවුඩය. `warning` හෝ `error` ගොනු කුඩාව තබයි. |
| `LOG_DAILY_DAYS` | `14` | `daily` නාලිකාව තබා ගන්නා දින ගණන. |
| `SENTRY_LARAVEL_DSN` | කිසිවක් නැත | ඔබේ Sentry ව්‍යාපෘතියේ ලිපිනය. එය සැකසූ පසු දෝෂ එහි යවයි. මෙය හිස් විට `SENTRY_DSN` කියවයි. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | කිසිවක් නැත | දෝෂ වාර්තාවක් රැගෙන යන පරිසරය සහ නිකුතුව. |
| `SENTRY_SAMPLE_RATE` | `1.0` | යවන දෝෂවල කොටස. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | කිසිවක් නැත | අනුගමනය කර පැතිකඩ කරන ඉල්ලීම්වල කොටස. ඒවා හිස්ව ඇති තාක් කිසිවක් අනුගමනය නොවේ. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, කිසිවක් නැත | Laravel Nightwatch නිදසුන නිරීක්ෂණය කරයිද යන්න, සහ ඔබේ Nightwatch ගිණුමේ ටෝකනය. එය සක්‍රිය අතරතුර, යෙදුම අසල `php artisan nightwatch:agent` ධාවනය කරන්න. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch අනුගමනය කරන ඉල්ලීම්වල කොටස. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | ආකෘති පත්‍රයක් රැගෙන ආ දේ අනුගමනයක තබා ගනීද යන්න. එය ක්‍රියාවිරහිතව තබන්න: Monica වෙත ඉදිරිපත් කරන ආකෘති පත්‍රයක් යමෙකුගේ ලිපින පොතයි. |

මේවායින් කිසිවක් පරිපාලන අවකාශයෙන් වෙනස් කළ නොහැක.

## monicahq.com සඳහා පමණක් වූ සැකසුම්

මෙම සැකසුම් monicahq.com විකුණන දේ හැඩගස්වයි. ස්වයං සත්කාර නිදසුනක් සීමා නොසලකා හරින අතර විකිණීමට කිසිවක් පිරිනමන්නේ නැත, එබැවින් ඒවා සකසා නොතබන්න.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

සීමා හතර සහ `CASHIER_CURRENCY` පරිපාලන අවකාශයේ **නිදසුනේ සැකසුම්** තිරයේ පෙනේ.

## සංවර්ධනය සඳහා පමණක් වූ සැකසුම්

මේවා Monica ම සංවර්ධනය කරන අය සඳහා ඇත. මිනිසුන් භාවිත කරන නිදසුනක ඒවා සකසා නොතබන්න.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope යනු පෙරනිමියෙන් ක්‍රියාවිරහිත දෝෂ නිරාකරණ මෙවලමකි: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## ඔබට අත්හැර දැමිය හැකි සැකසුම්

Monica මේවා ද කියවයි. සෑම එකක්ම ඉහත නම් කළ සේවාවක් සකසයි, නැතහොත් රාමුවේ කොටසක් සම්බන්ධ කරයි, සහ එහි පෙරනිමිය නිදසුනකට ගැළපේ. Monica කියවන සෑම නමක්ම මෙම පිටුවේ තිබීමට ඒවා ලැයිස්තුගත කර ඇත. ගබඩාවේ `config/` යටතේ ඇති ගොනු එක් එකක් කරන දේ කියයි.

- **සත්‍යාපනය.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **සැසි.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **හැඹිලිය.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **වෙනත් තැපැල් සේවා**, Monica ස්ථාපනය නොකරන ඇසුරුමක් අවශ්‍ය වේ. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **වෙනත් පෝලිම්.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, Monica සහාය නොදක්වයි. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, `main-octane-frankenphp` රූපය සඳහා. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP යෙදුම්.** `OPENAI_APPS_CHALLENGE_TOKEN`, MCP සේවාදායකයේ වසම තහවුරු කිරීමට OpenAI දෙන ටෝකනය. ඔබ යෙදුමක් ප්‍රකාශයට පත් නොකරන්නේ නම් එය හිස්ව තබන්න.
- **ලොග.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **සෙවීම.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **කෙටි පණිවුඩ.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
