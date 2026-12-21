---
id: hosting.configuration
title: Yfirlit yfir stillingar
description: Flettu upp hverri stillingu sem uppsetning les úr umhverfi sínu, sjálfgefnu gildi hennar, hvað hún gerir og hvort stjórnendasvæðið getur breytt henni.
slug: yfirlit-yfir-stillingar
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-20
---

# Yfirlit yfir stillingar

Allar stillingar sem Monica les úr umhverfi sínu: hvað þær gera, sjálfgefið gildi þeirra og hvort stjórnandi getur breytt þeim af stjórnendasvæðinu. Stillingarnar sem uppsetning getur ekki farið í gang án koma fyrst.

*Fyrir rekstraraðila uppsetningar sem er rekin á eigin netþjóni.*

## Hvernig stilling kemst til Monicu

Monica les stillingar sínar úr umhverfisbreytum. Á netþjóni skrifar þú þær í skrá sem heitir `.env` í rót uppsetningarinnar, út frá afriti af `.env.example`. Í gámi gefur þú gáminum þær.

Monica þýðir stillingar sínar saman þegar hún er undirbúin fyrir framleiðslu. Eftir að þú breytir gildi á netþjóni skaltu keyra `php artisan monica:setup --build` aftur og endurræsa síðan biðraðarvinnsluna, sem les stillingar sínar einu sinni þegar hún ræsist.

### Stjórnendasvæðið kemur fyrst

Sumum stillingum er einnig hægt að breyta af stjórnendasvæðinu, á skjánum **Stillingar þjónustunnar**. Dálkurinn **Stjórnendasvæði** í hverri töflu segir hverjar. Fyrir þær gildir:

- Gildi sem er vistað af stjórnendasvæðinu gildir fram yfir gildið í umhverfinu.
- Ef stillingin er sett til baka á stjórnendasvæðinu er vistaða gildið fjarlægt og gildið í umhverfinu gildir aftur.
- Breyting kemst til vefforritsins strax og til biðraðarvinnslu innan einnar mínútu.

@doc(admin.configuration) útskýrir skjáinn.

## Stillingar sem hver uppsetning þarf

| Stilling | Sjálfgefið | Hvað hún gerir |
| --- | --- | --- |
| `APP_KEY` | Engin. **Skylda** | Dulkóðunarlykill uppsetningarinnar. Sjá hér að neðan. |
| `APP_URL` | `http://localhost`. **Skylda** | Opinbert vistfang uppsetningarinnar, til dæmis `https://monica.example.com`. Monica býr tengla sína til út frá því og aðgangslyklar eru bundnir við hýsil þess. |
| `APP_ENV` | `production` | `production` fyrir uppsetningu sem fólk notar. Utan `local` og `testing` skrifar Monica alla tengla með `https`, svo það þarf að bera uppsetninguna fram yfir HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Skylda** | Stilltu hana á `true`. Aðgangar hafa þá engin takmörk á hvelfingar, tengiliði eða geymslupláss, ekkert er boðið til sölu og gervigreindaraðstoðarmenn hafa engin hraðatakmörk. Hún er sýnd á stjórnendasvæðinu og ekki er hægt að breyta henni þar. |
| `DB_CONNECTION` | `sqlite` | Hvaða gagnagrunnur geymir gögnin: `sqlite`, `mysql`, `mariadb` eða `pgsql`. Sjá Gagnagrunnur hér að neðan. |
| `APP_TRUSTED_PROXIES` | Engin | **Skylda á bak við öfugan milliþjón.** Vistföng eða vistfangabil milliþjónanna fyrir framan uppsetninguna, aðskilin með kommum, eða `*` til að trúa hverjum þeim sem tengist. Án hennar tekur Monica milliþjóninn fyrir gestinn og hunsar það sem milliþjónninn segir um beiðnina. |

### Dulkóðunarlykillinn

`APP_KEY` dulkóðar það sem Monica geymir dulkóðað í gagnagrunni sínum, fyrst allar stillingar sem eru vistaðar af stjórnendasvæðinu, og undirritar tenglana sem hún sendir í tölvupósti.

Búðu til lykil með annarri hvorri skipuninni og haltu `base64:` forskeytinu:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Gefðu hverju ferli uppsetningarinnar sama lykilinn: vefforritinu, biðraðarvinnslunni og tímasetjaranum.

:::warning
Geymdu afrit af `APP_KEY` utan netþjónsins. Ef lykillinn tapast, eða honum er skipt út án þess að gamli lykillinn sé geymdur eins og lýst er hér að neðan, er ekki lengur hægt að lesa stillingarnar sem voru vistaðar af stjórnendasvæðinu né annað sem Monica dulkóðaði, og ekkert afrit af gagnagrunninum færir þær aftur.
:::

Til að skipta um lykil skaltu setja nýja lykilinn í `APP_KEY` og þann gamla í `APP_PREVIOUS_KEYS`. Monica dulkóðar með nýja lyklinum og getur enn lesið það sem sá gamli dulkóðaði. `APP_PREVIOUS_KEYS` tekur við nokkrum lyklum aðskildum með kommum.

Aðgangslyklar byggja á `PASSKEYS_USER_HANDLE_SECRET`, sem tekur gildi `APP_KEY` nema þú stillir hana. Áður en þú breytir `APP_KEY` skaltu stilla `PASSKEYS_USER_HANDLE_SECRET` á gamla lykilinn, svo að aðgangslyklarnir sem fólk hefur þegar skráð haldi leyndarmálinu sem þeir voru búnir til með.

## Forritið

| Stilling | Sjálfgefið | Hvað hún gerir | Stjórnendasvæði |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Nafnið sem er sýnt í titlum síðna og í tölvupósti. | Nei |
| `APP_DEBUG` | `false` | Sýnir nánari upplýsingar um villu á skjánum. Hafðu hana `false` á uppsetningu sem fólk notar, því þær upplýsingar innihalda hluta af stillingum þínum. | Nei |
| `APP_LOCALE` | `en` | Tungumálið sem er notað þegar ekkert segir hvaða tungumál lesandinn vill. | Nei |
| `APP_FALLBACK_LOCALE` | `en` | Tungumálið sem er notað fyrir setningu sem hefur enga þýðingu. | Nei |
| `APP_TRUSTED_HOSTS` | Engin | Reglulegar segðir, aðskildar með kommum, sem nefna hýslana sem uppsetningin svarar á auk hýsils `APP_URL` og undirléna hans. Þegar hún er stillt er beiðni um annan hýsil hafnað. | Nei |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Stilltu hana á `true` þegar uppsetningunni er þjónað í gegnum Cloudflare. Vistfangabilum þess er þá treyst auk `APP_TRUSTED_PROXIES`. Keyrðu `php artisan cloudflare:reload` eftir að þú breytir annarri hvorri. | Nei |
| `APP_PREVIOUS_KEYS` | Engin | Fyrri gildi `APP_KEY`, aðskilin með kommum. | Nei |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Hvar staða `php artisan down` er geymd. | Nei |
| `MONICA_INSTANCE` | Hýsill `APP_URL` | Nafnið sem uppsetningin gefur upp á `/api/status`. | Nei |
| `MONICA_VERSION` | Útgáfan sem er uppsett | Útgáfan sem uppsetningin gefur upp á `/api/status`. Láttu hana vera óstillta. | Nei |
| `MONICA_COMMIT` | Commitið sem er uppsett | Commitið sem `monica:setup` ber saman til að ákveða hvort fylla þurfi viðmiðunargögnin út aftur. Láttu það vera óstillt. | Nei |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Hvar notkunarskilmálar uppsetningarinnar þinnar eru. | Nei |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Hvar persónuverndarstefna uppsetningarinnar þinnar er. | Nei |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Opinberi vefurinn sem haus þessarar handbókar vísar á. | Nei |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Hvort leitarvélar mega skrá síðurnar sem hver sem er getur lesið: þessa handbók, þróunarskjölin og markaðstorgið. Allar aðrar síður eru undanskildar, hvað sem þessi stilling segir. | Nei |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Engin | Hversu marga daga heimsóknir á deilitengil eru geymdar. Tómt gildi geymir allar heimsóknir. | Nei |
| `MONICA_SUPPORT_ENABLED` | `false` | Hvort fólk má skrifa til stjórnenda innan úr Monicu. | Nei |
| `MONICA_CHANGELOG_ENABLED` | `false` | Hvort uppsetningin sýnir Nýjungar, með atkvæðum og athugasemdum. | Já |

## Gagnagrunnur

| Stilling | Sjálfgefið | Hvað hún gerir |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` eða `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` fyrir SQLite, annars `laravel` | Slóð SQLite-skrárinnar eða nafn gagnagrunnsins. |
| `DB_HOST` | `127.0.0.1` | Hýsill gagnagrunnsþjónsins. |
| `DB_PORT` | `3306`, eða `5432` fyrir PostgreSQL | Gátt gagnagrunnsþjónsins. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, tómt | Aðgangurinn sem Monica tengist með. |
| `DB_URL` | Engin | Öll tengingin sem eitt vistfang, í stað stillinganna hér að ofan. |
| `DB_SOCKET` | Engin | Unix-tengi, fyrir MySQL og MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` og `utf8mb4_unicode_ci` fyrir MySQL og MariaDB, `utf8` fyrir PostgreSQL | Stafasett og röðun tengingarinnar. |
| `MYSQL_ATTR_SSL_CA` | Engin | Skrá vottunaraðilans, til að ná til MySQL eða MariaDB yfir TLS. |
| `DB_SSLMODE` | `prefer` | Hvernig PostgreSQL notar TLS. |
| `DB_FOREIGN_KEYS` | `true` | Hvort SQLite framfylgir tengdum lyklum. Hafðu hana á. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Hversu lengi fyrirspurnin á bak við snjalllista má keyra á MySQL, MariaDB eða PostgreSQL áður en hætt er við hana. SQLite hefur engin slík takmörk. |

Engri þeirra er hægt að breyta af stjórnendasvæðinu.

## Setur og skyndiminni

| Stilling | Sjálfgefið | Hvað hún gerir |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Hvar setur eru geymdar: `database`, `file`, `redis` eða `memcached`. |
| `SESSION_LIFETIME` | `120` | Hversu margar mínútur seta varir án virkni. |
| `SESSION_ENCRYPT` | `false` | Hvort innihald setu er dulkóðað þar sem það er geymt. |
| `SESSION_DOMAIN` | Engin | Þarf aðeins til að deila setukökunni með undirlénum. |
| `SESSION_SECURE_COOKIE` | Engin | Stilltu hana á `true` til að senda setukökuna aðeins yfir HTTPS. |
| `SESSION_COOKIE` | Heiti forritsins fylgt af `-session` | Heiti setukökunnar. |
| `CACHE_STORE` | `database` | Hvar skyndiminnið er geymt: `database`, `file`, `redis`, `memcached` eða `dynamodb`. |
| `CACHE_PREFIX` | Búið til út frá `APP_NAME` | Þarf aðeins þegar nokkur forrit deila einu skyndiminni. |
| `PENNANT_STORE` | `database` | Hvar staða rofa er geymd. Láttu hana vera eins og hún er. |
| `REDIS_CLIENT` | `phpredis` | PHP-viðbótin sem Monica nær til Redis með. Láttu hana vera eins og hún er. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Redis-þjónninn, þegar skyndiminnið, loturnar eða biðröðin nota Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Engin | Aðgangurinn sem Monica tengist Redis með. |
| `REDIS_URL` | Engin | Öll Redis-tengingin sem eitt vistfang. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Engin | Hvernig Redis-skyndiminnið geymir gildi sín: `php`, `igbinary`, `msgpack` eða `json`, síðan `lzf`, `zstd` eða `lz4`. PHP Redis viðbótin verður að vera smíðuð með því sem þú velur. Keyrðu `php artisan cache:clear` eftir að hafa breytt öðru hvoru. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Memcached-þjónninn, þegar skyndiminnið eða loturnar nota hann. |

Engri þeirra er hægt að breyta af stjórnendasvæðinu.

## Bakgrunnsvinna

| Stilling | Sjálfgefið | Hvað hún gerir |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Hvar bakgrunnsvinna bíður: `database`, `redis`, `sqs` eða `sync`. Með `sync` bíður ekkert: vinnan er unnin í beiðninni sem bað um hana og engin biðraðarvinnsla er nauðsynleg. `.env.example` og útgefna gámamyndin stilla báðar `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Heiti biðraðarinnar á bak við hvern af forgangsstigunum þremur sem Monica sendir vinnu sína á. Breyttu heiti á meðan biðröðin er tóm og endurræstu síðan vinnsluna. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Hvar vinna sem mistókst er skráð. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Aðalgagnagrunnurinn, `jobs`, `default`, `90` | `database` biðröðin: tenging hennar, tafla, sjálfgefin biðröð og hversu margar sekúndur líða áður en vinna sem lauk ekki er reynd aftur. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Hið sama fyrir `redis` biðröðina. |

Engri þeirra er hægt að breyta af stjórnendasvæðinu.

## Tölvupóstur

| Stilling | Sjálfgefið | Hvað hún gerir | Stjórnendasvæði |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Hvað ber tölvupóstinn: `smtp`, `resend`, `sendmail` eða `ses`. `log` sendir ekkert og skrifar hvern tölvupóst í annálinn. | Já |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP-þjónninn. | Já |
| `MAIL_SCHEME` | Engin | Samskiptareglan í SMTP-tengingunni, til dæmis `smtps`. | Já |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Engin | Aðgangurinn á SMTP-þjóninum, frá póstþjónustunni þinni. | Já |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, gildi `APP_NAME` | Vistfangið og nafnið sem tölvupóstur er sendur frá. | Já |
| `RESEND_API_KEY` | Engin | Lykillinn í Resend-aðgangnum þínum, úr stjórnborði hans, þegar `MAIL_MAILER` er `resend`. | Já |
| `RESEND_WEBHOOK_SECRET` | Engin | Undirskriftarleyndarmál Resend-vefkrókins, úr stjórnborði hans. Án þess er skýrslum um afhendingu frá Resend hunsað. | Já |
| `MAIL_URL` | Engin | Öll SMTP-tengingin sem eitt vistfang. | Nei |
| `MAIL_EHLO_DOMAIN` | Hýsill `APP_URL` | Nafnið sem Monica kynnir sig með fyrir SMTP-þjóninum. | Nei |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Skipun `sendmail` póstsendarans. | Nei |
| `MAIL_LOG_CHANNEL` | Engin | Annálsrásin sem `log` póstsendarinn skrifar í. | Nei |

`ses` póstsendarinn notar stillingarnar `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` og `AWS_DEFAULT_REGION` sem eru taldar upp undir Skrár.

## Skrár

| Stilling | Sjálfgefið | Hvað hún gerir | Stjórnendasvæði |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Hvar upphlaðnar skrár eru geymdar: `local` fyrir möppuna `storage/app/private` í uppsetningunni, `s3` fyrir skjóðu. | Nei |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Engin | Auðkenni skjóðunnar, frá geymsluþjónustunni þinni. | Nei |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Engin | Skjóðan og svæði hennar. | Nei |
| `AWS_ENDPOINT` | Engin | Vistfang geymsluþjónustu sem er samhæfð við S3 og er ekki frá Amazon. | Nei |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Stilltu hana á `true` fyrir þjónustur eins og MinIO. | Nei |
| `AWS_URL` | Engin | Opinbert vistfang skjóðunnar, þegar það er annað en endapunkturinn. | Nei |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Stærsta einstaka upphleðsla. Hafðu hana undir `upload_max_filesize` og `post_max_size` í PHP-stillingunum. | Já |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Engin | Lengsta hliðin, í dílum, sem JPEG-, PNG- eða WebP-mynd sem er bætt við myndareit má halda. Stærri mynd er minnkuð og vistuð sem WebP, án EXIF-gagna hennar, og upprunalega myndin er ekki geymd. Tómt gildi geymir allar myndir eins og þær voru hlaðnar upp. | Nei |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hversu marga daga skrá sem ekkert vísar á er geymd áður en hún er fjarlægð. Hafðu hana 30 eða meira, sem er fjöldi daga sem eydd færsla bíður í ruslinu. | Já |

## Innskráning

| Stilling | Sjálfgefið | Hvað hún gerir | Stjórnendasvæði |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Hvort einhver má stofna aðgang. Þeir sem hafa þegar aðgang verða ekki fyrir áhrifum. | Já |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Hvort gestur má skilja eftir netfang til að bíða eftir aðgangi meðan skráning er lokuð. Stjórnandi hleypir þeim inn af **Biðlista** í stjórnendasvæðinu. | Já |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Hvort einhver má skrá sig inn með tengli sem er sendur í tölvupósti. | Já |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Hversu lengi innskráningartengill virkar. | Já |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Hversu lengi sá sem merkir við „Muna mig“ helst innskráður. | Já |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Hversu margar sekúndur staðfesting á auðkenni varir áður en viðkvæm breyting biður um hana aftur. | Nei |
| `TURNSTILE_ENABLED` | `false` | Hvort Cloudflare Turnstile heldur vélmennum frá opinberu eyðublöðunum. | Nei |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Engin | Lyklar Turnstile-smáforritsins þíns, úr Cloudflare-stjórnborðinu. | Nei |
| `PASSKEYS_USER_HANDLE_SECRET` | Gildi `APP_KEY` | Leyndarmál sem aðgangslyklar byggja á. Sjá dulkóðunarlykilinn hér að ofan áður en þú breytir `APP_KEY`. | Nei |

### Innskráning gegnum utanaðkomandi þjónustu

Þjónusta er í boði þegar allar stillingar hennar eru fylltar út. Búðu til auðkenni viðskiptavinarins og leyndarmálið í eigin stjórnborði þjónustunnar og skráðu `/sso/{name}/callback` þar sem endurkomuvistfang, undir vistfangi uppsetningarinnar. Öllum þessum stillingum er hægt að breyta af stjórnendasvæðinu.

| Þjónusta | `{name}` | Stillingar |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, og `ENTRA_TENANT` (sjálfgefið `common`, sem tekur við hvaða Microsoft-aðgangi sem er) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, og `OKTA_AUTH_SERVER` fyrir sérsniðinn heimildarþjón |
| Hver önnur OpenID Connect þjónusta | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (nafnið á hnappnum), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, eða `APPLE_CLIENT_SECRET` í stað lykilsins |

Apple þarf pakkann `socialiteproviders/apple`, sem útgefna gámamyndin ber ekki. Án hans er Apple ekki í boði.

Hver þjónusta les einnig endurkomuvistfang sem þú þarft sjaldan að stilla og stjórnendasvæðið getur ekki breytt: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Áminningar og tilkynningar

| Stilling | Sjálfgefið | Hvað hún gerir | Stjórnendasvæði |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Hversu langt fram í tímann dagsetningar áminninga eru undirbúnar. | Já |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Hversu oft tilkynning sem var hafnað er reynd. | Já |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Hversu margar misheppnaðar tilraunir slökkva á rás. | Já |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Hversu lengi tilkynning er geymd. | Já |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Hversu lengi kóðinn sem staðfestir símanúmer virkar. | Nei |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Hversu margar tilraunir kóði leyfir. | Nei |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Hversu oft kóði er sendur. | Nei |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Hversu lengi er beðið áður en hægt er að biðja um kóðann aftur. | Nei |
| `TELEGRAM_BOT_TOKEN` | Engin | Lykill Telegram-vélmennis uppsetningarinnar þinnar, frá BotFather. | Já |
| `TELEGRAM_BOT_URL` | Engin | Opinbert vistfang vélmennisins, til dæmis `https://t.me/YourBot`. | Já |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Engin | Leyndarmálið sem sannar að kall kom í raun frá Telegram. Búðu það til með `openssl rand -hex 32`. | Já |
| `VONAGE_KEY`, `VONAGE_SECRET` | Engin | Auðkenni Vonage-aðgangsins þíns, fyrir smáskilaboð. Sá sem rekur uppsetninguna greiðir fyrir það sem er sent. | Já |
| `VONAGE_SMS_FROM` | Engin | Sendandinn sem viðtakandi sér. Sum lönd hafna öllu sem er ekki raunverulegt númer. | Já |

Telegram þarf pakkann `laravel-notification-channels/telegram` og smáskilaboð þurfa `laravel/vonage-notification-channel`. Útgefna gámamyndin ber hvorugan. Án pakkans sinnar er rás talin upp og segist ekki vera tiltæk.

## API, aðstoðarmenn og símar

| Stilling | Sjálfgefið | Hvað hún gerir | Stjórnendasvæði |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Hversu mörg atriði ein síða í API-lista geymir þegar kallandinn biður ekki um neitt. | Já |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Stærsta síða sem kallandi má biðja um. | Já |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Sömu tvær tölurnar fyrir listann yfir samantektir tengiliða. | Nei |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Hversu marga daga virkni samþættinga er geymd: hver beiðni sem API-lyklar, tengd forrit og gervigreindaraðstoðarmenn sendu. Eldri `MONICA_MCP_CALL_RETENTION_IN_DAYS` er enn lesin þegar þessi er ekki stillt. | Nei |
| `LARAVELSABRE_ENABLED` | `true` | Hvort símar og önnur forrit mega samstillast yfir CardDAV og CalDAV. | Nei |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Engin | Elsta útgáfa hvers símaforrits sem uppsetningin tekur við, til dæmis `1.2.0`. Tóm tekur við öllum útgáfum. | Nei |

Lyklarnir sem undirrita tákn tengdra aðstoðarmanna eru tvær skrár, `storage/oauth-private.key` og `storage/oauth-public.key`. `php artisan monica:setup` býr þær til þegar þær vantar. Til að leggja þær fram í gegnum umhverfið í staðinn skaltu stilla `PASSPORT_PRIVATE_KEY` og `PASSPORT_PUBLIC_KEY`.

## Leit

| Stilling | Sjálfgefið | Hvað hún gerir |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Leitarvélin: `database`, `meilisearch`, `typesense`, `algolia`, eða `null` til að slökkva á leit. `database` þarf ekkert annað og þolir ekki innsláttarvillur. |
| `SCOUT_PREFIX` | Engin | Forskeyti fyrir heiti vísanna, þegar nokkrar uppsetningar deila einni leitarvél. |
| `SCOUT_QUEUE` | `true` | Hvort færslur eru skráðar í vísi í bakgrunni. |
| `SCOUT_QUEUE_CONNECTION` | Gildi `QUEUE_CONNECTION` | Biðraðartengingin sem skráning í vísi notar. |
| `FULL_TEXT_INDEX` | `true` | Hvort `database` leitarvélin notar fulltextavísa MySQL, MariaDB og PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, enginn | Meilisearch-þjónninn og lykill hans. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, staðgengill | Typesense-þjónninn og lykill hans. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Engin | Auðkenni Algolia-forritsins þíns. |

Eftir að þú velur leitarvél skaltu keyra `php artisan monica:rebuild-search-index`. Meilisearch, Typesense og Algolia þurfa hvert sinn biðlarapakka og útgefna gámamyndin ber engan þeirra. Engri þessara stillinga er hægt að breyta af stjórnendasvæðinu.

## Annálar og villuskýrslur

| Stilling | Sjálfgefið | Hvað hún gerir |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Hvert annálar fara: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` eða `null`. Útgefna gámamyndin stillir `stderr`. |
| `LOG_STACK` | `single` | Rásirnar sem `stack` rásin skrifar í, aðskildar með kommum. |
| `LOG_LEVEL` | `debug` | Minnst alvarlega skilaboðin sem eru geymd. `warning` eða `error` heldur skránum litlum. |
| `LOG_DAILY_DAYS` | `14` | Hversu marga daga `daily` rásin geymir. |
| `SENTRY_LARAVEL_DSN` | Engin | Vistfang Sentry-verkefnisins þíns. Villur eru sendar þangað þegar hún er stillt. `SENTRY_DSN` er lesin þegar þessi er tóm. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Engin | Umhverfið og útgáfan sem villuskýrsla ber. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Hlutfall villna sem er sent. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Engin | Hlutfall beiðna sem er rakið og greint. Ekkert er rakið á meðan þær eru tómar. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, enginn | Hvort Laravel Nightwatch fylgist með uppsetningunni, og lykill Nightwatch-aðgangsins þíns. Á meðan kveikt er á því skaltu keyra `php artisan nightwatch:agent` við hlið forritsins. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Hlutfall beiðna sem Nightwatch rekur. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Hvort það sem eyðublað bar er geymt í rakningu. Hafðu það slökkt: eyðublað sem er sent til Monicu er heimilisfangaskrá einhvers. |

Engri þessara stillinga er hægt að breyta af stjórnendasvæðinu.

## Stillingar fyrir monicahq.com eingöngu

Þessar stillingar móta það sem monicahq.com selur. Uppsetning sem er rekin á eigin netþjóni hunsar takmörkin og býður ekkert til sölu, svo láttu þær vera óstilltar.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Fjögur takmörkin og `CASHIER_CURRENCY` birtast á skjánum **Stillingar þjónustunnar** á stjórnendasvæðinu.

## Stillingar fyrir þróun eingöngu

Þessar eru til fyrir fólk sem vinnur að Monicu sjálfri. Láttu þær vera óstilltar á uppsetningu sem fólk notar.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope er villuleitartól, sjálfgefið slökkt: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Stillingar sem þú getur látið vera

Monica les þessar líka. Hver þeirra stillir þjónustu sem er nefnd hér að ofan, eða tengir hluta af rammanum, og sjálfgefið gildi hennar hentar uppsetningu. Þær eru taldar upp svo að sérhvert heiti sem Monica les sé á þessari síðu. Skrárnar undir `config/` í hugbúnaðarsafninu segja hvað hver þeirra gerir.

- **Auðkenning.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Setur.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Skyndiminni.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Aðrar póstþjónustur**, sem þurfa pakka sem Monica setur ekki upp. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Aðrar biðraðir.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, sem Monica styður ekki. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, fyrir myndina `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-forrit.** `OPENAI_APPS_CHALLENGE_TOKEN`, táknið sem OpenAI gefur til að staðfesta lénið á MCP-þjóninum. Láttu það vera tómt nema þú birtir forrit.
- **Annálar.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Leit.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Smáskilaboð.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
