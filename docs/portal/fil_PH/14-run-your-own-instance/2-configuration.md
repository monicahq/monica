---
id: hosting.configuration
title: Sanggunian sa configuration
description: Hanapin ang bawat setting na binabasa ng instance mula sa environment nito, kasama ang default, ang ginagawa nito, at kung mababago ito ng espasyo ng admin.
slug: sanggunian-sa-configuration
section: patakbuhin-ang-sarili-mong-instance
last_updated: 2026-12-20
---

# Sanggunian sa configuration

Lahat ng setting na binabasa ng Monica mula sa environment nito: ano ang ginagawa nito, ang default nito, at kung mababago ito ng administrator mula sa espasyo ng admin. Nauuna ang mga setting na kailangan para makapagsimula ang instance.

*Para sa mga operator ng self hosted na instance.*

## Paano umaabot sa Monica ang isang setting

Binabasa ng Monica ang mga setting nito mula sa mga environment variable. Sa isang server, isinusulat mo ang mga ito sa file na may pangalang `.env` sa ugat ng installation, simula sa kopya ng `.env.example`. Sa isang container, ibinibigay mo ang mga ito sa container.

Kino-compile ng Monica ang configuration nito kapag inihahanda ito para sa production. Pagkatapos mong magpalit ng halaga sa isang server, patakbuhin muli ang `php artisan monica:setup --build`, saka i-restart ang mga queue worker, na isang beses lang binabasa ang mga setting nila pagsisimula.

### Nauuna ang espasyo ng admin

May mga setting na mababago rin mula sa espasyo ng admin, sa screen na **Mga setting ng instance**. Sinasabi ng hanay na **Espasyo ng admin** sa bawat talahanayan kung alin ang mga iyon. Para sa mga iyon:

- Mas nananaig ang halagang naka-save mula sa espasyo ng admin kaysa sa halaga sa environment.
- Kapag ibinalik ang setting sa espasyo ng admin, nawawala ang naka-save na halaga, at muling umiiral ang halaga sa environment.
- Agad umaabot ang pagbabago sa web application, at sa loob ng isang minuto naman sa queue worker.

Ipinapaliwanag ng @doc(admin.configuration) ang screen.

## Mga setting na kailangan ng bawat instance

| Setting | Default | Ano ang ginagawa nito |
| --- | --- | --- |
| `APP_KEY` | Wala. **Kailangan** | Ang encryption key ng instance. Tingnan sa ibaba. |
| `APP_URL` | `http://localhost`. **Kailangan** | Ang pampublikong address ng instance, gaya ng `https://monica.example.com`. Dito binubuo ng Monica ang mga link nito, at nakatali sa host nito ang mga passkey. |
| `APP_ENV` | `production` | `production` para sa instance na ginagamit ng mga tao. Maliban sa `local` at `testing`, isinusulat ng Monica ang bawat link na may `https`, kaya kailangang nasa HTTPS ang instance. |
| `MONICA_SELF_HOSTED` | `false`. **Kailangan** | Itakda ito sa `true`. Wala nang limitasyon ang mga account sa mga kaban, contact o storage, walang inaalok na ibinebenta, at walang rate limit ang mga AI assistant. Ipinapakita ito sa espasyo ng admin at hindi mababago roon. |
| `DB_CONNECTION` | `sqlite` | Aling database ang may hawak ng data: `sqlite`, `mysql`, `mariadb` o `pgsql`. Tingnan ang Database sa ibaba. |
| `APP_TRUSTED_PROXIES` | Wala | **Kailangan sa likod ng reverse proxy.** Ang mga address o saklaw ng mga proxy sa harap ng instance, pinaghihiwalay ng kuwit, o `*` para paniwalaan ang alinmang kumokonekta. Kung wala ito, napagkakamalan ng Monica na ang proxy ang bisita at binabalewala nito ang sinasabi ng proxy tungkol sa request. |

### Ang encryption key

Ine-encrypt ng `APP_KEY` ang mga itinatago ng Monica nang naka-encrypt sa database nito, simula sa bawat setting na naka-save mula sa espasyo ng admin, at pinipirmahan nito ang mga link na ipinapadala sa email.

Gumawa ng isa gamit ang alinman sa dalawang command, at panatilihin ang prefix na `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Ibigay ang parehong key sa bawat proseso ng instance: ang web application, ang queue worker at ang scheduler.

:::warning
Magtabi ng kopya ng `APP_KEY` sa labas ng server. Kung mawala mo ito, o palitan nang hindi itinatabi ang luma gaya ng inilalarawan sa ibaba, hindi na mababasa ang mga setting na naka-save mula sa espasyo ng admin at ang lahat ng iba pang in-encrypt ng Monica, at walang backup ng database na makapagbabalik ng mga ito.
:::

Para palitan ang key, ilagay ang bago sa `APP_KEY` at ang luma sa `APP_PREVIOUS_KEYS`. Ine-encrypt ng Monica gamit ang bagong key at nababasa pa rin nito ang in-encrypt ng luma. Maaaring maglaman ang `APP_PREVIOUS_KEYS` ng ilang key na pinaghihiwalay ng kuwit.

Umaasa ang mga passkey sa `PASSKEYS_USER_HANDLE_SECRET`, na kinukuha ang halaga ng `APP_KEY` maliban kung itinakda mo ito. Bago palitan ang `APP_KEY`, itakda ang `PASSKEYS_USER_HANDLE_SECRET` sa lumang key, para mapanatili ng mga passkey na nairehistro na ang sekretong ginamit sa paggawa ng mga ito.

## Ang application

| Setting | Default | Ano ang ginagawa nito | Espasyo ng admin |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Ang pangalang ipinapakita sa mga pamagat ng pahina at sa mga email. | Hindi |
| `APP_DEBUG` | `false` | Ipinapakita sa screen ang detalye ng isang error. Panatilihin itong `false` sa instance na ginagamit ng mga tao, dahil kasama sa detalyeng iyon ang mga bahagi ng configuration mo. | Hindi |
| `APP_LOCALE` | `en` | Ang wikang ginagamit kapag walang nagsasabi kung aling wika ang gusto ng mambabasa. | Hindi |
| `APP_FALLBACK_LOCALE` | `en` | Ang wikang ginagamit para sa pangungusap na walang salin. | Hindi |
| `APP_TRUSTED_HOSTS` | Wala | Mga regular expression, pinaghihiwalay ng kuwit, na nagpapangalan sa mga host na sinasagot ng instance bukod sa host ng `APP_URL` at mga subdomain nito. Kapag naitakda na, tinatanggihan ang request para sa anumang ibang host. | Hindi |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Itakda ito sa `true` kapag sa Cloudflare dumadaan ang instance. Pagkatapos, pinagkakatiwalaan ang mga saklaw ng address nito kasabay ng `APP_TRUSTED_PROXIES`. Patakbuhin ang `php artisan cloudflare:reload` pagkatapos baguhin ang alinman. | Hindi |
| `APP_PREVIOUS_KEYS` | Wala | Mga naunang halaga ng `APP_KEY`, pinaghihiwalay ng kuwit. | Hindi |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Kung saan itinatago ang estado ng `php artisan down`. | Hindi |
| `MONICA_INSTANCE` | Ang host ng `APP_URL` | Ang pangalang iniuulat ng instance sa `/api/status`. | Hindi |
| `MONICA_VERSION` | Ang naka-install na release | Ang bersyong iniuulat ng instance sa `/api/status`. Huwag itong itakda. | Hindi |
| `MONICA_COMMIT` | Ang naka-install na commit | Ang commit na ikinukumpara ng `monica:setup` para malaman kung kailangang i-seed muli ang reference data. Huwag itong itakda. | Hindi |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Kung saan matatagpuan ang mga tuntunin ng paggamit ng instance mo. | Hindi |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Kung saan matatagpuan ang patakaran sa privacy ng instance mo. | Hindi |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Ang pampublikong site na pinupuntahan ng link sa header ng gabay na ito. | Hindi |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Kung maaaring ilista ng mga search engine ang mga pahinang mababasa ng sinuman: ang gabay na ito, ang dokumentasyon para sa mga developer at ang marketplace. Hindi isinasama ang bawat iba pang pahina, anuman ang sabihin nito. | Hindi |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Wala | Ilang araw itinatago ang mga pagbisita sa sharing link. Kapag walang laman, itinatago ang bawat pagbisita. | Hindi |
| `MONICA_SUPPORT_ENABLED` | `false` | Kung maaaring sumulat ang mga tao sa mga administrador mula sa loob ng Monica. | Hindi |
| `MONICA_CHANGELOG_ENABLED` | `false` | Kung ipinapakita ng instance ang Ano ang Bago, kasama ang mga boto at komento nito. | Oo |

## Database

| Setting | Default | Ano ang ginagawa nito |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` o `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` para sa SQLite, `laravel` sa iba | Ang path ng SQLite file, o ang pangalan ng database. |
| `DB_HOST` | `127.0.0.1` | Ang host ng database server. |
| `DB_PORT` | `3306`, o `5432` para sa PostgreSQL | Ang port ng database server. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, walang laman | Ang account na ginagamit ng Monica sa pagkonekta. |
| `DB_URL` | Wala | Ang buong koneksyon bilang isang address, kapalit ng mga setting sa itaas. |
| `DB_SOCKET` | Wala | Isang Unix socket, para sa MySQL at MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` at `utf8mb4_unicode_ci` para sa MySQL at MariaDB, `utf8` para sa PostgreSQL | Ang character set at ang collation ng koneksyon. |
| `MYSQL_ATTR_SSL_CA` | Wala | Ang file ng certificate authority, para maabot ang MySQL o MariaDB sa pamamagitan ng TLS. |
| `DB_SSLMODE` | `prefer` | Paano gumagamit ng TLS ang PostgreSQL. |
| `DB_FOREIGN_KEYS` | `true` | Kung ipinapatupad ng SQLite ang mga foreign key. Panatilihin itong naka-on. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Gaano katagal maaaring tumakbo ang query sa likod ng isang smart list sa MySQL, MariaDB o PostgreSQL bago ito itigil. Walang ganitong limitasyon ang SQLite. |

Walang isa man dito ang mababago mula sa espasyo ng admin.

## Mga session at cache

| Setting | Default | Ano ang ginagawa nito |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Kung saan itinatago ang mga session: `database`, `file`, `redis` o `memcached`. |
| `SESSION_LIFETIME` | `120` | Ilang minuto tumatagal ang isang session nang walang aktibidad. |
| `SESSION_ENCRYPT` | `false` | Kung naka-encrypt ang laman ng isang session sa pinagtataguan nito. |
| `SESSION_DOMAIN` | Wala | Kailangan lang para ibahagi ang session cookie sa mga subdomain. |
| `SESSION_SECURE_COOKIE` | Wala | Itakda ito sa `true` para ipadala lang ang session cookie sa HTTPS. |
| `SESSION_COOKIE` | Ang pangalan ng application na sinusundan ng `-session` | Ang pangalan ng session cookie. |
| `CACHE_STORE` | `database` | Kung saan itinatago ang cache: `database`, `file`, `redis`, `memcached` o `dynamodb`. |
| `CACHE_PREFIX` | Binubuo mula sa `APP_NAME` | Kailangan lang kapag ilang application ang gumagamit ng iisang cache. |
| `PENNANT_STORE` | `database` | Kung saan itinatago ang estado ng mga flag. Iwanan ito kung ano ito. |
| `REDIS_CLIENT` | `phpredis` | Ang PHP extension na ginagamit ng Monica para maabot ang Redis. Iwanan ito kung ano ito. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Ang Redis server, kapag Redis ang gamit ng cache, mga session o queue. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Wala | Ang account na ginagamit ng Monica sa pagkonekta sa Redis. |
| `REDIS_URL` | Wala | Ang buong koneksyon sa Redis bilang isang address. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Wala | Kung paano iniimbak ng Redis cache ang mga value nito: `php`, `igbinary`, `msgpack` o `json`, pagkatapos ay `lzf`, `zstd` o `lz4`. Dapat naka-build ang PHP Redis extension gamit ang pipiliin mo. Patakbuhin ang `php artisan cache:clear` pagkatapos baguhin ang alinman sa dalawa. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Ang Memcached server, kapag ito ang gamit ng cache o mga session. |

Walang isa man dito ang mababago mula sa espasyo ng admin.

## Trabaho sa background

| Setting | Default | Ano ang ginagawa nito |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Kung saan naghihintay ang trabaho sa background: `database`, `redis`, `sqs` o `sync`. Sa `sync`, walang naghihintay: ginagawa ang trabaho habang pinoproseso ang request na humiling nito, at hindi kailangan ng queue worker. Parehong nagtatakda ng `sync` ang `.env.example` at ang nailabas na container image. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Ang pangalan ng queue sa likod ng bawat isa sa tatlong priyoridad na pinagpapadalhan ng Monica ng trabaho nito. Palitan ang pangalan habang walang laman ang queue nito, saka i-restart ang mga worker. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Kung saan itinatala ang trabahong pumalya. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Ang pangunahing database, `jobs`, `default`, `90` | Ang `database` queue: ang koneksyon nito, ang table nito, ang default nitong queue, at ilang segundo ang lilipas bago subukang muli ang trabahong hindi natapos. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Pareho, para sa `redis` queue. |

Walang isa man dito ang mababago mula sa espasyo ng admin.

## Email

| Setting | Default | Ano ang ginagawa nito | Espasyo ng admin |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Ang nagdadala ng email: `smtp`, `resend`, `sendmail` o `ses`. Walang ipinapadala ang `log` at isinusulat nito ang bawat email sa log. | Oo |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Ang SMTP server. | Oo |
| `MAIL_SCHEME` | Wala | Ang scheme ng SMTP connection, gaya ng `smtps`. | Oo |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Wala | Ang account ng SMTP server, mula sa provider mo ng mail. | Oo |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, ang halaga ng `APP_NAME` | Ang address at pangalang pinanggagalingan ng email. | Oo |
| `RESEND_API_KEY` | Wala | Ang key ng Resend account mo, mula sa dashboard nito, kapag `resend` ang `MAIL_MAILER`. | Oo |
| `RESEND_WEBHOOK_SECRET` | Wala | Ang signing secret ng Resend webhook, mula sa dashboard nito. Kung wala ito, binabalewala ang mga ulat ng paghahatid na ipinapadala ng Resend. | Oo |
| `MAIL_URL` | Wala | Ang buong SMTP connection bilang isang address. | Hindi |
| `MAIL_EHLO_DOMAIN` | Ang host ng `APP_URL` | Ang pangalang ginagamit ng Monica sa pagpapakilala sa SMTP server. | Hindi |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Ang command ng `sendmail` mailer. | Hindi |
| `MAIL_LOG_CHANNEL` | Wala | Ang log channel na sinusulatan ng `log` mailer. | Hindi |

Ginagamit ng `ses` mailer ang mga setting na `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` at `AWS_DEFAULT_REGION` na nakalista sa ilalim ng Mga file.

## Mga file

| Setting | Default | Ano ang ginagawa nito | Espasyo ng admin |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Kung saan itinatago ang mga na-upload na file: `local` para sa folder na `storage/app/private` ng installation, `s3` para sa isang bucket. | Hindi |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Wala | Ang mga kredensyal ng bucket, mula sa provider mo ng storage. | Hindi |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Wala | Ang bucket at ang rehiyon nito. | Hindi |
| `AWS_ENDPOINT` | Wala | Ang address ng storage service na compatible sa S3 at hindi sa Amazon. | Hindi |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Itakda ito sa `true` para sa mga serbisyong tulad ng MinIO. | Hindi |
| `AWS_URL` | Wala | Ang pampublikong address ng bucket, kapag iba ito sa endpoint. | Hindi |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Ang pinakamalaking isahang upload. Panatilihin itong mas mababa sa `upload_max_filesize` at `post_max_size` sa configuration ng PHP. | Oo |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Wala | Ang pinakamahabang gilid, sa pixel, na maaaring panatilihin ng larawang JPEG, PNG o WebP na idinagdag sa field na imahe. Ang mas malaki ay ipinaliliit at sine-save bilang WebP, nang walang EXIF data nito, at hindi itinatago ang orihinal. Kapag walang laman, pinananatili ang bawat larawan gaya ng na-upload. | Hindi |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Ilang araw itinatago ang file na walang tumutukoy bago ito alisin. Panatilihin itong 30 o higit pa, ang bilang ng araw na naghihintay sa basurahan ang binurang record. | Oo |

## Pag-sign in

| Setting | Default | Ano ang ginagawa nito | Espasyo ng admin |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Kung maaaring gumawa ng account ang isang tao. Hindi apektado ang mga taong mayroon na nito. | Oo |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Kung maaaring mag-iwan ng email address ang isang bisita para maghintay ng account habang sarado ang pagpaparehistro. Pinapasok sila ng administrador mula sa **Waiting list** ng espasyo ng admin. | Oo |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Kung maaaring mag-sign in ang isang tao gamit ang link na ipinadala sa email niya. | Oo |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Gaano katagal gumagana ang sign in link. | Oo |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Gaano katagal nananatiling naka-sign in ang nag-tick ng “tandaan ako”. | Oo |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Ilang segundo tumatagal ang kumpirmasyon ng pagkakakilanlan bago ito muling hingin ng sensitibong pagbabago. | Hindi |
| `TURNSTILE_ENABLED` | `false` | Kung pinapalayo ng Cloudflare Turnstile ang mga robot sa mga pampublikong form. | Hindi |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Wala | Ang mga key ng Turnstile widget mo, mula sa Cloudflare dashboard. | Hindi |
| `PASSKEYS_USER_HANDLE_SECRET` | Ang halaga ng `APP_KEY` | Isang sekretong inaasahan ng mga passkey. Tingnan ang encryption key sa itaas bago palitan ang `APP_KEY`. | Hindi |

### Pag-sign in gamit ang panlabas na provider

Iniaalok ang isang provider kapag napunan na ang lahat ng setting nito. Gawin ang client identifier at ang sekreto sa sariling console ng provider, at irehistro doon ang `/sso/{name}/callback` bilang return address, sa ilalim ng address ng instance mo. Lahat ng setting na ito ay mababago mula sa espasyo ng admin.

| Provider | `{name}` | Mga setting |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, at `ENTRA_TENANT` (default na `common`, na tumatanggap ng anumang Microsoft account) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, at `OKTA_AUTH_SERVER` para sa custom na authorization server |
| Anumang ibang OpenID Connect provider | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (ang pangalan sa button), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, o `APPLE_CLIENT_SECRET` bilang kapalit ng key |

Kailangan ng Apple ang package na `socialiteproviders/apple`, na wala sa nailabas na container image. Kung wala ito, hindi iniaalok ang Apple.

Nagbabasa rin ang bawat provider ng return address na bihira mong kailangang itakda, at hindi mababago ng espasyo ng admin: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Mga paalala at abiso

| Setting | Default | Ano ang ginagawa nito | Espasyo ng admin |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Gaano kalayo nang maaga inihahanda ang mga petsa ng mga paalala. | Oo |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Ilang beses sinusubukan ang abisong tinanggihan. | Oo |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Ilang pagpalya ang nagpapatay sa isang channel. | Oo |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Gaano katagal itinatago ang isang abiso. | Oo |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Gaano katagal gumagana ang code na nagpapatunay ng numero ng telepono. | Hindi |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Ilang subok ang pinapayagan ng isang code. | Hindi |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Ilang beses ipinapadala ang isang code. | Hindi |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Gaano katagal maghihintay ang isang tao bago muling humingi ng code. | Hindi |
| `TELEGRAM_BOT_TOKEN` | Wala | Ang token ng Telegram bot ng instance mo, mula sa BotFather. | Oo |
| `TELEGRAM_BOT_URL` | Wala | Ang pampublikong address ng bot, gaya ng `https://t.me/YourBot`. | Oo |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Wala | Ang sekretong nagpapatunay na tunay ngang mula sa Telegram ang isang tawag. Gumawa nito gamit ang `openssl rand -hex 32`. | Oo |
| `VONAGE_KEY`, `VONAGE_SECRET` | Wala | Ang mga kredensyal ng Vonage account mo, para sa mga text message. Ang nagpapatakbo ng instance ang magbabayad sa ipinapadala. | Oo |
| `VONAGE_SMS_FROM` | Wala | Ang nagpadala na nakikita ng tatanggap. Tumatanggi ang ilang bansa sa anumang hindi totoong numero. | Oo |

Kailangan ng Telegram ang package na `laravel-notification-channels/telegram` at kailangan ng mga text message ang `laravel/vonage-notification-channel`. Wala ang alinman sa nailabas na container image. Kung wala ang package nito, nakalista ang channel at sinasabi nitong hindi ito magagamit.

## API, mga assistant at mga telepono

| Setting | Default | Ano ang ginagawa nito | Espasyo ng admin |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Ilang item ang laman ng isang pahina ng API list kapag walang hiniling ang tumatawag. | Oo |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Ang pinakamalaking pahinang maaaring hilingin ng tumatawag. | Oo |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Ang parehong dalawang numero para sa listahan ng mga buod ng contact. | Hindi |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Ilang araw itinatago ang aktibidad ng integration: bawat request na ginawa ng mga API key, nakakonektang app at AI assistant. Binabasa pa rin ang mas lumang `MONICA_MCP_CALL_RETENTION_IN_DAYS` kapag hindi naitakda ang isang ito. | Hindi |
| `LARAVELSABRE_ENABLED` | `true` | Kung maaaring mag-synchronise ang mga telepono at iba pang app sa CardDAV at CalDAV. | Hindi |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Wala | Ang pinakalumang bersyon ng bawat mobile app na tinatanggap ng instance, gaya ng `1.2.0`. Tinatanggap ang bawat bersyon kapag walang laman. | Hindi |

Ang mga key na pumipirma sa mga token ng mga nakakonektang assistant ay dalawang file, `storage/oauth-private.key` at `storage/oauth-public.key`. Ginagawa ng `php artisan monica:setup` ang mga ito kapag wala. Para ibigay ang mga ito sa pamamagitan ng environment, itakda ang `PASSPORT_PRIVATE_KEY` at `PASSPORT_PUBLIC_KEY`.

## Paghahanap

| Setting | Default | Ano ang ginagawa nito |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Ang search engine: `database`, `meilisearch`, `typesense`, `algolia`, o `null` para patayin ang paghahanap. Walang ibang kailangan ang `database` at hindi nito natatanggap ang mga pagkakamali sa pagta-type. |
| `SCOUT_PREFIX` | Wala | Isang prefix para sa mga pangalan ng index, kapag ilang instance ang gumagamit ng iisang engine. |
| `SCOUT_QUEUE` | `true` | Kung ini-index sa background ang mga record. |
| `SCOUT_QUEUE_CONNECTION` | Ang halaga ng `QUEUE_CONNECTION` | Ang queue connection na ginagamit ng pag-index. |
| `FULL_TEXT_INDEX` | `true` | Kung ginagamit ng `database` engine ang mga full text index ng MySQL, MariaDB at PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, wala | Ang Meilisearch server at ang key nito. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, isang placeholder | Ang Typesense server at ang key nito. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Wala | Ang mga identifier ng Algolia application mo. |

Pagkatapos pumili ng engine, patakbuhin ang `php artisan monica:rebuild-search-index`. Kailangan ng client package ang Meilisearch, Typesense at Algolia, at wala ni isa sa mga ito sa nailabas na container image. Walang isa man sa mga setting na ito ang mababago mula sa espasyo ng admin.

## Mga log at ulat ng error

| Setting | Default | Ano ang ginagawa nito |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Kung saan pumupunta ang mga log: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` o `null`. Itinatakda ng nailabas na container image ang `stderr`. |
| `LOG_STACK` | `single` | Ang mga channel na sinusulatan ng `stack` channel, pinaghihiwalay ng kuwit. |
| `LOG_LEVEL` | `debug` | Ang pinakamababang kabigatan ng mensaheng itinatago. Pinananatiling maliit ng `warning` o `error` ang mga file. |
| `LOG_DAILY_DAYS` | `14` | Ilang araw ang itinatago ng `daily` channel. |
| `SENTRY_LARAVEL_DSN` | Wala | Ang address ng Sentry project mo. Ipinapadala roon ang mga error kapag naitakda na ito. Binabasa ang `SENTRY_DSN` kapag walang laman ang isang ito. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Wala | Ang environment at ang release na dala ng ulat ng error. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Ang bahagi ng mga error na ipinapadala. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Wala | Ang bahagi ng mga request na tina-trace at pino-profile. Walang tina-trace habang walang laman ang mga ito. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, wala | Kung binabantayan ng Laravel Nightwatch ang instance, at ang token ng Nightwatch account mo. Habang naka-on ito, patakbuhin ang `php artisan nightwatch:agent` sa tabi ng application. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Ang bahagi ng mga request na tina-trace ng Nightwatch. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Kung itinatago sa trace ang dala ng isang form. Iwanan itong naka-off: address book ng isang tao ang form na isinusumite sa Monica. |

Walang isa man dito ang mababago mula sa espasyo ng admin.

## Mga setting para lang sa monicahq.com

Hinuhubog ng mga setting na ito ang ibinebenta ng monicahq.com. Binabalewala ng self hosted na instance ang mga limitasyon at walang inaalok na ibinebenta, kaya iwanan ang mga ito na hindi nakatakda.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Lumalabas ang apat na limitasyon at ang `CASHIER_CURRENCY` sa screen na **Mga setting ng instance** ng espasyo ng admin.

## Mga setting para lang sa development

Umiiral ang mga ito para sa mga taong gumagawa sa Monica mismo. Iwanan ang mga ito na hindi nakatakda sa instance na ginagamit ng mga tao.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Ang Laravel Telescope ay isang tool sa pag-debug, naka-off bilang default: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Mga setting na puwede mong iwanan

Binabasa rin ito ng Monica. Bawat isa ay nagsasaayos ng serbisyong nabanggit sa itaas, o nag-uugnay ng bahagi ng framework, at angkop sa instance ang default nito. Nakalista ang mga ito para nasa pahinang ito ang bawat pangalang binabasa ng Monica. Sinasabi ng mga file sa ilalim ng `config/` sa repository kung ano ang ginagawa ng bawat isa.

- **Authentication.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Mga session.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Cache.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Iba pang serbisyo ng mail**, na nangangailangan ng package na hindi ini-install ng Monica. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Iba pang queue.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, na hindi sinusuportahan ng Monica. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, para sa image na `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Mga MCP app.** `OPENAI_APPS_CHALLENGE_TOKEN`, ang token na ibinibigay ng OpenAI para patunayan ang domain ng MCP server. Iwanan itong walang laman maliban kung maglalathala ka ng app.
- **Mga log.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Maghanap.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Mga text message.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
