---
id: hosting.configuration
title: Sozlamalar maʼlumotnomasi
description: Nusxa muhitdan oʻqiydigan har bir sozlamani, uning standart qiymatini, nima qilishini va administrator maydoni uni oʻzgartira olishini koʻring.
slug: sozlamalar-malumotnomasi
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-20
---

# Sozlamalar maʼlumotnomasi

Monica muhitdan oʻqiydigan har bir sozlama: nima qilishi, standart qiymati va administrator uni administrator maydonidan oʻzgartira olishi. Nusxa usiz ishga tushmaydigan sozlamalar birinchi keladi.

*Oʻzi joylashtirilgan nusxa operatorlari uchun.*

## Sozlama Monica’ga qanday yetib boradi

Monica sozlamalarini muhit oʻzgaruvchilaridan oʻqiydi. Serverda ularni oʻrnatish papkasining ildizidagi `.env` nomli faylga yozasiz, `.env.example` nusxasidan boshlab. Konteynerda ularni konteynerga berasiz.

Monica ishlab chiqarish uchun sozlanganda konfiguratsiyasini kompilyatsiya qiladi. Serverda qiymatni oʻzgartirgandan keyin `php artisan monica:setup --build` buyrugʻini yana ishga tushiring, soʻng navbat ishchilarini qayta ishga tushiring: ular sozlamalarini faqat ishga tushganda bir marta oʻqiydi.

### Avval administrator maydoni

Ayrim sozlamalarni administrator maydonidagi **Nusxa sozlamalari** ekranidan ham oʻzgartirish mumkin. Qaysilarini jadvallarning **Administrator maydoni** ustuni aytadi. Ular uchun:

- Administrator maydonidan saqlangan qiymat muhitdagi qiymatdan ustun turadi.
- Administrator maydonida sozlamani qaytarsangiz, saqlangan qiymat olib tashlanadi va muhitdagi qiymat yana amal qiladi.
- Oʻzgarish veb-ilovaga darhol, navbat ishchisiga esa bir daqiqa ichida yetib boradi.

@doc(admin.configuration) ekranni tushuntiradi.

## Har bir nusxaga kerak sozlamalar

| Sozlama | Standart qiymat | Nima qiladi |
| --- | --- | --- |
| `APP_KEY` | Yoʻq. **Majburiy** | Nusxaning shifrlash kaliti. Quyida qarang. |
| `APP_URL` | `http://localhost`. **Majburiy** | Nusxaning ommaviy manzili, masalan `https://monica.example.com`. Monica havolalarini undan tuzadi, kirish kalitlari esa uning hostiga bogʻlanadi. |
| `APP_ENV` | `production` | Odamlar foydalanadigan nusxa uchun `production`. `local` va `testing` dan boshqa holatda Monica har bir havolani `https` bilan yozadi, shuning uchun nusxa HTTPS orqali xizmat qilishi kerak. |
| `MONICA_SELF_HOSTED` | `false`. **Majburiy** | Uni `true` qilib belgilang. Shunda hisoblarda seyflar, kontaktlar yoki xotira boʻyicha chegara boʻlmaydi, hech narsa sotuvga taklif qilinmaydi va AI yordamchilarda soʻrovlar chegarasi boʻlmaydi. U administrator maydonida koʻrsatiladi va u yerda oʻzgartirib boʻlmaydi. |
| `DB_CONNECTION` | `sqlite` | Maʼlumotlar qaysi bazada saqlanadi: `sqlite`, `mysql`, `mariadb` yoki `pgsql`. Quyidagi Maʼlumotlar bazasi qismiga qarang. |
| `APP_TRUSTED_PROXIES` | Yoʻq | **Teskari proksi ortida majburiy.** Nusxa oldidagi proksilarning manzillari yoki oraliqlari, vergul bilan ajratilgan, yoki ulangan har qanday proksiga ishonish uchun `*`. Usiz Monica proksini tashrif buyuruvchi deb biladi va proksi soʻrov haqida aytganini eʼtiborsiz qoldiradi. |

### Shifrlash kaliti

`APP_KEY` Monica maʼlumotlar bazasida shifrlab saqlaydigan narsalarni shifrlaydi, avvalo administrator maydonidan saqlangan har bir sozlamani, va elektron pochta bilan yuboradigan havolalarni imzolaydi.

Bittasini ikki buyruqdan biri bilan yarating va `base64:` old qoʻshimchasini saqlang:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Nusxaning har bir jarayoniga bir xil kalitni bering: veb-ilovaga, navbat ishchisiga va rejalashtiruvchiga.

:::warning
`APP_KEY` nusxasini serverdan tashqarida saqlang. Uni yoʻqotsangiz yoki eskisini quyida aytilganidek saqlamasdan almashtirsangiz, administrator maydonidan saqlangan sozlamalar va Monica shifrlagan boshqa hamma narsani oʻqib boʻlmaydi va hech qanday maʼlumotlar bazasi zaxirasi ularni qaytarmaydi.
:::

Kalitni oʻzgartirish uchun yangisini `APP_KEY` ga, eskisini `APP_PREVIOUS_KEYS` ga yozing. Monica yangi kalit bilan shifrlaydi va eski kalit shifrlaganini hamon oʻqiy oladi. `APP_PREVIOUS_KEYS` vergul bilan ajratilgan bir nechta kalitni qabul qiladi.

Kirish kalitlari `PASSKEYS_USER_HANDLE_SECRET` ga tayanadi, siz belgilamasangiz u `APP_KEY` qiymatini oladi. `APP_KEY` ni oʻzgartirishdan oldin `PASSKEYS_USER_HANDLE_SECRET` ni eski kalitga belgilang, shunda odamlar allaqachon roʻyxatdan oʻtkazgan kirish kalitlari yaratilgan maxfiy qiymatni saqlab qoladi.

## Ilova

| Sozlama | Standart qiymat | Nima qiladi | Administrator maydoni |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Sahifa sarlavhalari va elektron xatlarda koʻrsatiladigan nom. | Yoʻq |
| `APP_DEBUG` | `false` | Xatoning tafsilotini ekranda koʻrsatadi. Odamlar foydalanadigan nusxada uni `false` qoldiring, chunki bu tafsilot konfiguratsiyangizning bir qismini oʻz ichiga oladi. | Yoʻq |
| `APP_LOCALE` | `en` | Oʻquvchi qaysi tilni xohlashi aytilmaganda ishlatiladigan til. | Yoʻq |
| `APP_FALLBACK_LOCALE` | `en` | Tarjimasi boʻlmagan jumla uchun ishlatiladigan til. | Yoʻq |
| `APP_TRUSTED_HOSTS` | Yoʻq | `APP_URL` hosti va uning subdomenlaridan tashqari nusxa javob beradigan hostlarni nomlovchi, vergul bilan ajratilgan muntazam ifodalar. Belgilangach, boshqa har qanday host uchun soʻrov rad etiladi. | Yoʻq |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Nusxa Cloudflare orqali xizmat qilsa, uni `true` qiling. Shunda uning manzil oraliqlariga `APP_TRUSTED_PROXIES` bilan birga ishoniladi. Ikkalasidan birini oʻzgartirgandan keyin `php artisan cloudflare:reload` ni ishga tushiring. | Yoʻq |
| `APP_PREVIOUS_KEYS` | Yoʻq | `APP_KEY` ning avvalgi qiymatlari, vergul bilan ajratilgan. | Yoʻq |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down` holati qayerda saqlanadi. | Yoʻq |
| `MONICA_INSTANCE` | `APP_URL` hosti | Nusxa `/api/status` da bildiradigan nom. | Yoʻq |
| `MONICA_VERSION` | Oʻrnatilgan reliz | Nusxa `/api/status` da bildiradigan versiya. Uni belgilamang. | Yoʻq |
| `MONICA_COMMIT` | Oʻrnatilgan commit | `monica:setup` maʻlumotnoma maʻlumotlarini qayta yozish kerakligini hal qilish uchun solishtiradigan commit. Uni oʻrnatmasdan qoldiring. | Yoʻq |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Nusxangizning foydalanish shartlari qayerda turadi. | Yoʻq |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Nusxangizning maxfiylik siyosati qayerda turadi. | Yoʻq |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Ushbu qoʻllanma sarlavhasi havola qiladigan ommaviy sayt. | Yoʻq |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Qidiruv tizimlari har kim oʻqiy oladigan sahifalarni roʻyxatga olishi mumkinmi: bu qoʻllanma, dasturchi hujjatlari va bozor. Boshqa har bir sahifa bu sozlamadan qatʼi nazar chetda qoladi. | Yoʻq |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Yoʻq | Ulashish havolasiga tashriflar necha kun saqlanadi. Boʻsh qiymat har bir tashrifni saqlaydi. | Yoʻq |
| `MONICA_SUPPORT_ENABLED` | `false` | Odamlar Monica ichidan administratorlarga yoza oladimi. | Yoʻq |
| `MONICA_CHANGELOG_ENABLED` | `false` | Nusxa Yangiliklarni, ovozlari va izohlari bilan koʻrsatadimi. | Ha |

## Maʼlumotlar bazasi

| Sozlama | Standart qiymat | Nima qiladi |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` yoki `pgsql`. |
| `DB_DATABASE` | SQLite uchun `database/database.sqlite`, boshqalar uchun `laravel` | SQLite faylining yoʻli yoki maʼlumotlar bazasining nomi. |
| `DB_HOST` | `127.0.0.1` | Maʼlumotlar bazasi serverining hosti. |
| `DB_PORT` | `3306`, PostgreSQL uchun `5432` | Maʼlumotlar bazasi serverining porti. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, boʻsh | Monica ulanadigan hisob. |
| `DB_URL` | Yoʻq | Yuqoridagi sozlamalar oʻrniga butun ulanish bitta manzil sifatida. |
| `DB_SOCKET` | Yoʻq | MySQL va MariaDB uchun Unix soketi. |
| `DB_CHARSET`, `DB_COLLATION` | MySQL va MariaDB uchun `utf8mb4` va `utf8mb4_unicode_ci`, PostgreSQL uchun `utf8` | Ulanishning belgilar toʻplami va solishtirish qoidasi. |
| `MYSQL_ATTR_SSL_CA` | Yoʻq | MySQL yoki MariaDB ga TLS orqali yetib borish uchun sertifikat vakolatxonasi fayli. |
| `DB_SSLMODE` | `prefer` | PostgreSQL TLS dan qanday foydalanadi. |
| `DB_FOREIGN_KEYS` | `true` | SQLite tashqi kalitlarni majburiy qiladimi. Uni yoqilgan qoldiring. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Aqlli roʻyxat ortidagi soʻrov MySQL, MariaDB yoki PostgreSQL da qancha vaqt ishlashi mumkin, undan keyin u toʻxtatiladi. SQLite da bunday cheklov yoʻq. |

Bularning hech birini administrator maydonidan oʻzgartirib boʻlmaydi.

## Sessiyalar va kesh

| Sozlama | Standart qiymat | Nima qiladi |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Sessiyalar qayerda saqlanadi: `database`, `file`, `redis` yoki `memcached`. |
| `SESSION_LIFETIME` | `120` | Sessiya faolliksiz necha daqiqa davom etadi. |
| `SESSION_ENCRYPT` | `false` | Sessiya mazmuni saqlanadigan joyda shifrlanadimi. |
| `SESSION_DOMAIN` | Yoʻq | Sessiya cookie faylini subdomenlar bilan ulashish uchungina kerak. |
| `SESSION_SECURE_COOKIE` | Yoʻq | Sessiya cookie faylini faqat HTTPS orqali yuborish uchun uni `true` qiling. |
| `SESSION_COOKIE` | Ilova nomi va undan keyin `-session` | Sessiya cookie faylining nomi. |
| `CACHE_STORE` | `database` | Kesh qayerda saqlanadi: `database`, `file`, `redis`, `memcached` yoki `dynamodb`. |
| `CACHE_PREFIX` | `APP_NAME` dan tuziladi | Bir keshni bir nechta ilova ulashganda gina kerak. |
| `PENNANT_STORE` | `database` | Bayroqlar holati qayerda saqlanadi. Uni oʻz holicha qoldiring. |
| `REDIS_CLIENT` | `phpredis` | Monica Redisga yetib boradigan PHP kengaytmasi. Uni oʻz holicha qoldiring. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Kesh, sessiyalar yoki navbat Redisdan foydalanganda Redis serveri. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Yoʻq | Monica Redisga ulanadigan hisob. |
| `REDIS_URL` | Yoʻq | Butun Redis ulanishi bitta manzil sifatida. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Yoʻq | Redis keshi qiymatlarini qanday saqlashi: `php`, `igbinary`, `msgpack` yoki `json`, keyin `lzf`, `zstd` yoki `lz4`. PHP Redis kengaytmasi siz tanlagan variant bilan qurilgan boʻlishi kerak. Ikkalasidan birini oʻzgartirgach, `php artisan cache:clear` buyrugʻini ishga tushiring. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Kesh yoki sessiyalar Memcacheddan foydalanganda Memcached serveri. |

Bularning hech birini administrator maydonidan oʻzgartirib boʻlmaydi.

## Fondagi ish

| Sozlama | Standart qiymat | Nima qiladi |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Fondagi ish qayerda kutadi: `database`, `redis`, `sqs` yoki `sync`. `sync` bilan hech narsa kutmaydi: ish uni soʻragan soʻrov davomida bajariladi va navbat ishchisi kerak boʻlmaydi. `.env.example` va nashr etilgan konteyner tasviri ikkalasi ham `sync` ni belgilaydi. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica oʻz ishini yuboradigan uch ustuvorlikning har biri ortidagi navbat nomi. Nomni navbat boʻsh vaqtida oʻzgartiring, soʻng ishchilarni qayta ishga tushiring. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Muvaffaqiyatsiz ish qayerda qayd etiladi. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Asosiy maʼlumotlar bazasi, `jobs`, `default`, `90` | `database` navbati: uning ulanishi, jadvali, standart navbati va tugallanmagan ish qayta urinilgunga qadar necha soniya oʻtishi. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` navbati uchun xuddi shular. |

Bularning hech birini administrator maydonidan oʻzgartirib boʻlmaydi.

## Elektron pochta

| Sozlama | Standart qiymat | Nima qiladi | Administrator maydoni |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Elektron xatni nima tashiydi: `smtp`, `resend`, `sendmail` yoki `ses`. `log` hech narsa yubormaydi va har bir xatni jurnalga yozadi. | Ha |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP serveri. | Ha |
| `MAIL_SCHEME` | Yoʻq | SMTP ulanishining sxemasi, masalan `smtps`. | Ha |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Yoʻq | SMTP serverining hisobi, pochta provayderingizdan. | Ha |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME` qiymati | Elektron xat yuboriladigan manzil va nom. | Ha |
| `RESEND_API_KEY` | Yoʻq | `MAIL_MAILER` `resend` boʻlganda Resend hisobingiz kaliti, uning boshqaruv panelidan. | Ha |
| `RESEND_WEBHOOK_SECRET` | Yoʻq | Resend vebhukining imzo maxfiy qiymati, uning boshqaruv panelidan. Usiz Resend yuboradigan yetkazish hisobotlari eʼtiborsiz qoldiriladi. | Ha |
| `MAIL_URL` | Yoʻq | Butun SMTP ulanishi bitta manzil sifatida. | Yoʻq |
| `MAIL_EHLO_DOMAIN` | `APP_URL` hosti | Monica SMTP serveriga oʻzini tanishtiradigan nom. | Yoʻq |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` pochta yetkazuvchisining buyrugʻi. | Yoʻq |
| `MAIL_LOG_CHANNEL` | Yoʻq | `log` pochta yetkazuvchisi yozadigan jurnal kanali. | Yoʻq |

`ses` pochta yetkazuvchisi Fayllar ostida keltirilgan `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` va `AWS_DEFAULT_REGION` sozlamalaridan foydalanadi.

## Fayllar

| Sozlama | Standart qiymat | Nima qiladi | Administrator maydoni |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Yuklangan fayllar qayerda saqlanadi: oʻrnatishning `storage/app/private` papkasi uchun `local`, bakket uchun `s3`. | Yoʻq |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Yoʻq | Bakketning kirish maʼlumotlari, saqlash provayderingizdan. | Yoʻq |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Yoʻq | Bakket va uning mintaqasi. | Yoʻq |
| `AWS_ENDPOINT` | Yoʻq | S3 bilan mos keladigan va Amazonniki boʻlmagan saqlash xizmatining manzili. | Yoʻq |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO kabi xizmatlar uchun uni `true` qiling. | Yoʻq |
| `AWS_URL` | Yoʻq | Bakketning ommaviy manzili, u endpointdan farq qilganda. | Yoʻq |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Eng katta bitta yuklash. Uni PHP konfiguratsiyasidagi `upload_max_filesize` va `post_max_size` dan kichik tuting. | Ha |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Yoʻq | Rasm maydoniga qoʻshilgan JPEG, PNG yoki WebP suratning piksellarda saqlanishi mumkin boʻlgan eng uzun tomoni. Kattasi kichraytiriladi va EXIF maʻlumotlarisiz WebP sifatida saqlanadi, asl nusxa saqlanmaydi. Boʻsh qiymat har bir suratni yuklanganidek qoldiradi. | Yoʻq |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hech narsa bogʻlanmagan fayl olib tashlanishidan oldin necha kun saqlanadi. Uni 30 yoki undan koʻp tuting: oʻchirilgan yozuv chiqindi qutisida shuncha kun turadi. | Ha |

## Tizimga kirish

| Sozlama | Standart qiymat | Nima qiladi | Administrator maydoni |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Kimdir hisob yaratishi mumkinmi. Allaqachon hisobi borlarga bu taʼsir qilmaydi. | Ha |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Roʻyxatdan oʻtish yopiq boʻlganda tashrif buyuruvchi hisob kutish uchun elektron pochta manzilini qoldira oladimi. Administrator uni administrator maydonining **Kutish roʻyxati** boʻlimidan qabul qiladi. | Ha |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Kimdir unga elektron pochta bilan yuborilgan havola orqali kirishi mumkinmi. | Ha |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Kirish havolasi qancha vaqt ishlaydi. | Ha |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | «Meni eslab qol» belgisini qoʻygan kishi qancha vaqt tizimda qoladi. | Ha |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Shaxsni tasdiqlash necha soniya amal qiladi, shundan keyin muhim oʻzgarish uni yana soʻraydi. | Yoʻq |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile ommaviy shakllardan robotlarni uzoqda tutadimi. | Yoʻq |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Yoʻq | Turnstile vidjetingizning kalitlari, Cloudflare boshqaruv panelidan. | Yoʻq |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` qiymati | Kirish kalitlari tayanadigan maxfiy qiymat. `APP_KEY` ni oʻzgartirishdan oldin yuqoridagi shifrlash kalitiga qarang. | Yoʻq |

### Tashqi provayder orqali kirish

Provayderning barcha sozlamalari toʻldirilgach, u taklif qilinadi. Mijoz identifikatori va maxfiy qiymatni provayderning oʻz konsolida yarating va u yerda qaytish manzili sifatida nusxangiz manzili ostidagi `/sso/{name}/callback` ni roʻyxatdan oʻtkazing. Bu sozlamalarning hammasini administrator maydonidan oʻzgartirish mumkin.

| Provayder | `{name}` | Sozlamalar |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` va `ENTRA_TENANT` (standart `common`, u har qanday Microsoft hisobini qabul qiladi) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` va maxsus avtorizatsiya serveri uchun `OKTA_AUTH_SERVER` |
| Har qanday boshqa OpenID Connect provayderi | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (tugmadagi nom), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` yoki kalit oʻrniga `APPLE_CLIENT_SECRET` |

Apple `socialiteproviders/apple` paketini talab qiladi, nashr etilgan konteyner tasvirida u yoʻq. Usiz Apple taklif qilinmaydi.

Har bir provayder yana qaytish manzilini oʻqiydi, uni kamdan-kam belgilashga toʻgʻri keladi va administrator maydoni uni oʻzgartira olmaydi: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Eslatmalar va bildirishnomalar

| Sozlama | Standart qiymat | Nima qiladi | Administrator maydoni |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Eslatma sanalari qancha oldindan tayyorlanadi. | Ha |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Rad etilgan bildirishnoma necha marta qayta uriniladi. | Ha |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Necha xato kanalni oʻchiradi. | Ha |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Bildirishnoma qancha vaqt saqlanadi. | Ha |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Telefon raqamini tasdiqlaydigan kod qancha vaqt ishlaydi. | Yoʻq |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Kod necha urinishga ruxsat beradi. | Yoʻq |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Kod necha marta yuboriladi. | Yoʻq |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Kodni yana soʻrashdan oldin kishi qancha kutadi. | Yoʻq |
| `TELEGRAM_BOT_TOKEN` | Yoʻq | Nusxangiz Telegram botining tokeni, BotFatherdan. | Ha |
| `TELEGRAM_BOT_URL` | Yoʻq | Botning ommaviy manzili, masalan `https://t.me/YourBot`. | Ha |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Yoʻq | Chaqiruv haqiqatan Telegram’dan kelganini isbotlovchi maxfiy qiymat. Uni `openssl rand -hex 32` bilan yarating. | Ha |
| `VONAGE_KEY`, `VONAGE_SECRET` | Yoʻq | Matnli xabarlar uchun Vonage hisobingizning kirish maʼlumotlari. Yuborilgani uchun nusxani ishga tushirgan kishi toʻlaydi. | Ha |
| `VONAGE_SMS_FROM` | Yoʻq | Qabul qiluvchi koʻradigan joʻnatuvchi. Ayrim mamlakatlar haqiqiy raqam boʻlmagan hamma narsani rad etadi. | Ha |

Telegram `laravel-notification-channels/telegram` paketini, matnli xabarlar esa `laravel/vonage-notification-channel` ni talab qiladi. Nashr etilgan konteyner tasviri ikkalasini ham oʻz ichiga olmaydi. Paketi boʻlmasa, kanal roʻyxatda koʻrinadi va mavjud emasligini aytadi.

## API, yordamchilar va telefonlar

| Sozlama | Standart qiymat | Nima qiladi | Administrator maydoni |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Chaqiruvchi hech narsa soʻramaganda API roʻyxatining bir sahifasida nechta element boʻladi. | Ha |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Chaqiruvchi soʻrashi mumkin boʻlgan eng katta sahifa. | Ha |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Kontakt xulosalari roʻyxati uchun xuddi shu ikki raqam. | Yoʻq |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Integratsiya faoliyati necha kun saqlanadi: API kalitlari, ulangan ilovalar va AI yordamchilar qilgan har bir soʻrov. Bu belgilanmaganda eskiroq `MONICA_MCP_CALL_RETENTION_IN_DAYS` hamon oʻqiladi. | Yoʻq |
| `LARAVELSABRE_ENABLED` | `true` | Telefonlar va boshqa ilovalar CardDAV va CalDAV orqali sinxronlana oladimi. | Yoʻq |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Yoʻq | Nusxa qabul qiladigan har bir mobil ilovaning eng eski versiyasi, masalan `1.2.0`. Boʻsh qoldirilsa, har bir versiya qabul qilinadi. | Yoʻq |

Ulangan yordamchilar tokenlarini imzolaydigan kalitlar ikki fayl: `storage/oauth-private.key` va `storage/oauth-public.key`. `php artisan monica:setup` ular yetishmasa, ularni yaratadi. Ularni oʻrniga muhit orqali berish uchun `PASSPORT_PRIVATE_KEY` va `PASSPORT_PUBLIC_KEY` ni belgilang.

## Qidirish

| Sozlama | Standart qiymat | Nima qiladi |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Qidiruv tizimi: `database`, `meilisearch`, `typesense`, `algolia` yoki qidiruvni oʻchirish uchun `null`. `database` boshqa hech narsa talab qilmaydi va yozuv xatolariga bardosh bermaydi. |
| `SCOUT_PREFIX` | Yoʻq | Bir tizimni bir necha nusxa ulashganda indekslar nomlari uchun old qoʻshimcha. |
| `SCOUT_QUEUE` | `true` | Yozuvlar fonda indekslanadimi. |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` qiymati | Indekslash ishlatadigan navbat ulanishi. |
| `FULL_TEXT_INDEX` | `true` | `database` tizimi MySQL, MariaDB va PostgreSQL ning toʻliq matnli indekslaridan foydalanadimi. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, yoʻq | Meilisearch serveri va uning kaliti. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, oʻrinbosar qiymat | Typesense serveri va uning kaliti. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Yoʻq | Algolia ilovangizning identifikatorlari. |

Tizimni tanlagandan keyin `php artisan monica:rebuild-search-index` ni ishga tushiring. Meilisearch, Typesense va Algolia har biri mijoz paketini talab qiladi, nashr etilgan konteyner tasviri ularning birortasini ham oʻz ichiga olmaydi. Bu sozlamalarning hech birini administrator maydonidan oʻzgartirib boʻlmaydi.

## Jurnallar va xato hisobotlari

| Sozlama | Standart qiymat | Nima qiladi |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Jurnallar qayerga ketadi: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` yoki `null`. Nashr etilgan konteyner tasviri `stderr` ni belgilaydi. |
| `LOG_STACK` | `single` | `stack` kanali yozadigan kanallar, vergul bilan ajratilgan. |
| `LOG_LEVEL` | `debug` | Saqlanadigan eng kam jiddiy xabar. `warning` yoki `error` fayllarni kichik tutadi. |
| `LOG_DAILY_DAYS` | `14` | `daily` kanali necha kunni saqlaydi. |
| `SENTRY_LARAVEL_DSN` | Yoʻq | Sentry loyihangizning manzili. U belgilangach, xatolar shu yerga yuboriladi. Bu boʻsh boʻlganda `SENTRY_DSN` oʻqiladi. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Yoʻq | Xato hisoboti olib yuradigan muhit va reliz. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Yuboriladigan xatolar ulushi. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Yoʻq | Kuzatiladigan va profillanadigan soʻrovlar ulushi. Ular boʻsh turganda hech narsa kuzatilmaydi. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, yoʻq | Laravel Nightwatch nusxani kuzatadimi va Nightwatch hisobingizning tokeni. U yoqilgan paytda ilova yonida `php artisan nightwatch:agent` ni ishga tushiring. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch kuzatadigan soʻrovlar ulushi. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Shakl olib kelgan narsa kuzatuvda saqlanadimi. Uni oʻchiq qoldiring: Monica’ga yuborilgan shakl bu kishining manzillar daftaridir. |

Bularning hech birini administrator maydonidan oʻzgartirib boʻlmaydi.

## Faqat monicahq.com uchun sozlamalar

Bu sozlamalar monicahq.com nimani sotishini belgilaydi. Oʻzi joylashtirilgan nusxa chegaralarni eʼtiborsiz qoldiradi va hech narsa sotuvga taklif qilmaydi, shuning uchun ularni belgilamang.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Toʻrtta chegara va `CASHIER_CURRENCY` administrator maydonining **Nusxa sozlamalari** ekranida koʻrinadi.

## Faqat ishlab chiqish uchun sozlamalar

Bular Monica’ning oʻzi ustida ishlaydigan odamlar uchun mavjud. Odamlar foydalanadigan nusxada ularni belgilamang.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope nosozliklarni topish vositasi, standart holatda oʻchiq: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Tegmasdan qoldirsangiz boʻladigan sozlamalar

Monica bularni ham oʻqiydi. Har biri yuqorida nomlangan xizmatni sozlaydi yoki frameworkning bir qismini ulaydi va uning standart qiymati nusxaga mos keladi. Ular Monica oʻqiydigan har bir nom shu sahifada boʻlishi uchun keltirilgan. Repozitoriydagi `config/` ostidagi fayllar har birining nima qilishini aytadi.

- **Autentifikatsiya.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sessiyalar.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Kesh.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Boshqa pochta xizmatlari**, ular Monica oʻrnatmaydigan paketni talab qiladi. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Boshqa navbatlar.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, Monica uni qoʻllab-quvvatlamaydi. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, `main-octane-frankenphp` tasviri uchun. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP ilovalari.** `OPENAI_APPS_CHALLENGE_TOKEN`, OpenAI MCP serveri domenini tasdiqlash uchun beradigan token. Ilova eʼlon qilmasangiz, uni boʻsh qoldiring.
- **Jurnallar.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Qidirish.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Matnli xabarlar.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
