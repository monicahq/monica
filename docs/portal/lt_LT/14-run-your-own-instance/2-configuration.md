---
id: hosting.configuration
title: Konfigūracijos žinynas
description: Raskite kiekvieną nustatymą, kurį egzempliorius skaito iš aplinkos, jo numatytąją reikšmę, ką jis veikia ir ar jį gali keisti administravimo erdvė.
slug: konfiguracijos-zinynas
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-20
---

# Konfigūracijos žinynas

Kiekvienas nustatymas, kurį Monica skaito iš savo aplinkos: ką jis veikia, kokia jo numatytoji reikšmė ir ar administratorius gali jį keisti iš administravimo erdvės. Pirma pateikti nustatymai, be kurių egzempliorius negali pasileisti.

*Savarankiškai talpinamo egzemplioriaus operatoriams.*

## Kaip nustatymas pasiekia Monica

Monica skaito nustatymus iš aplinkos kintamųjų. Serveryje juos įrašote į failą `.env` diegimo šakniniame aplanke, pradėdami nuo `.env.example` kopijos. Konteineryje juos perduodate konteineriui.

Monica kompiliuoja savo konfigūraciją, kai ji paruošiama gamybai. Pakeitę reikšmę serveryje, dar kartą paleiskite `php artisan monica:setup --build`, tada perkraukite eilės vykdytojus, nes jie nustatymus perskaito vieną kartą, pasileisdami.

### Pirmiausia administravimo erdvė

Kai kuriuos nustatymus galima keisti ir iš administravimo erdvės, ekrane **Egzemplioriaus nustatymai**. Kuriuos, nurodo kiekvienos lentelės stulpelis **Administravimo erdvė**. Tokiems nustatymams galioja tai:

- Iš administravimo erdvės išsaugota reikšmė svarbesnė už reikšmę aplinkoje.
- Nustatymą grąžinus administravimo erdvėje, išsaugota reikšmė pašalinama ir vėl galioja reikšmė aplinkoje.
- Pakeitimas žiniatinklio programą pasiekia iš karto, o eilės vykdytoją per minutę.

@doc(admin.configuration) paaiškina šį ekraną.

## Nustatymai, kurių reikia kiekvienam egzemplioriui

| Nustatymas | Numatytoji reikšmė | Ką veikia |
| --- | --- | --- |
| `APP_KEY` | Nėra. **Būtina** | Egzemplioriaus šifravimo raktas. Žr. toliau. |
| `APP_URL` | `http://localhost`. **Būtina** | Viešasis egzemplioriaus adresas, pavyzdžiui, `https://monica.example.com`. Monica iš jo sudaro savo nuorodas, o prieigos raktai susieti su jo serveriu. |
| `APP_ENV` | `production` | `production` egzemplioriui, kuriuo naudojasi žmonės. Išskyrus `local` ir `testing`, Monica visas nuorodas rašo su `https`, todėl egzempliorius turi būti pasiekiamas per HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Būtina** | Nustatykite `true`. Tada paskyros neturi apribojimų seifams, kontaktams ar saugyklai, niekas nesiūloma pirkti, o DI asistentų užklausų skaičius neribojamas. Jis rodomas administravimo erdvėje ir ten jo keisti negalima. |
| `DB_CONNECTION` | `sqlite` | Kurioje duomenų bazėje laikomi duomenys: `sqlite`, `mysql`, `mariadb` arba `pgsql`. Žr. toliau skyrių „Duomenų bazė“. |
| `APP_TRUSTED_PROXIES` | Nėra | **Būtina už atvirkštinio tarpinio serverio.** Prieš egzempliorių esančių tarpinių serverių adresai ar intervalai, atskirti kableliais, arba `*`, kad būtų tikima bet kuriuo prisijungiančiu. Be jo Monica tarpinį serverį palaiko lankytoju ir nepaiso to, ką tarpinis serveris sako apie užklausą. |

### Šifravimo raktas

`APP_KEY` užšifruoja viską, ką Monica saugo užšifruotą savo duomenų bazėje, pradedant kiekvienu iš administravimo erdvės išsaugotu nustatymu, ir pasirašo el. paštu siunčiamas nuorodas.

Sugeneruokite jį viena iš dviejų komandų ir palikite priešdėlį `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Duokite tą patį raktą kiekvienam egzemplioriaus procesui: žiniatinklio programai, eilės vykdytojui ir planuokliui.

:::warning
Laikykite `APP_KEY` kopiją ne serveryje. Jei jį prarasite arba pakeisite, nepasilikę seno rakto, kaip aprašyta toliau, iš administravimo erdvės išsaugotų nustatymų ir viso kito, ką Monica užšifravo, nebebus galima perskaityti, ir jokia duomenų bazės atsarginė kopija jų negrąžins.
:::

Norėdami pakeisti raktą, naująjį įrašykite į `APP_KEY`, o senąjį į `APP_PREVIOUS_KEYS`. Monica šifruoja nauju raktu ir vis dar gali perskaityti tai, ką užšifravo senasis. `APP_PREVIOUS_KEYS` priima kelis raktus, atskirtus kableliais.

Prieigos raktai remiasi `PASSKEYS_USER_HANDLE_SECRET`, kurio reikšmė yra `APP_KEY`, jei jo nenurodysite. Prieš keisdami `APP_KEY`, nustatykite `PASSKEYS_USER_HANDLE_SECRET` į senąjį raktą, kad žmonių jau užregistruoti prieigos raktai išlaikytų paslaptį, su kuria buvo sukurti.

## Programa

| Nustatymas | Numatytoji reikšmė | Ką veikia | Administravimo erdvė |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Pavadinimas, rodomas puslapių antraštėse ir laiškuose. | Ne |
| `APP_DEBUG` | `false` | Rodo klaidos informaciją ekrane. Egzemplioriuje, kuriuo naudojasi žmonės, palikite `false`, nes toje informacijoje yra jūsų konfigūracijos dalių. | Ne |
| `APP_LOCALE` | `en` | Kalba, naudojama, kai niekas nenurodo, kokios kalbos nori skaitytojas. | Ne |
| `APP_FALLBACK_LOCALE` | `en` | Kalba, naudojama sakiniui, kuris neturi vertimo. | Ne |
| `APP_TRUSTED_HOSTS` | Nėra | Reguliariosios išraiškos, atskirtos kableliais, nurodančios serverius, kuriuose egzempliorius atsako, be `APP_URL` serverio ir jo subdomenų. Nustačius, užklausa bet kuriam kitam serveriui atmetama. | Ne |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Nustatykite `true`, kai egzempliorius pasiekiamas per Cloudflare. Tada jo adresų intervalais tikima kartu su `APP_TRUSTED_PROXIES`. Pakeitę bet kurį iš jų, paleiskite `php artisan cloudflare:reload`. | Ne |
| `APP_PREVIOUS_KEYS` | Nėra | Ankstesnės `APP_KEY` reikšmės, atskirtos kableliais. | Ne |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Kur laikoma `php artisan down` būsena. | Ne |
| `MONICA_INSTANCE` | `APP_URL` serveris | Pavadinimas, kurį egzempliorius nurodo adresu `/api/status`. | Ne |
| `MONICA_VERSION` | Įdiegtas leidimas | Versija, kurią egzempliorius nurodo adresu `/api/status`. Palikite nenustatytą. | Ne |
| `MONICA_COMMIT` | Įdiegtas commit | Commit, kurį `monica:setup` palygina, kad nuspręstų, ar pradinius duomenis reikia įrašyti iš naujo. Palikite nenustatytą. | Ne |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Kur yra jūsų egzemplioriaus naudojimo sąlygos. | Ne |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Kur yra jūsų egzemplioriaus privatumo politika. | Ne |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Viešoji svetainė, į kurią veda šio vadovo antraštė. | Ne |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Ar paieškos sistemos gali įtraukti į sąrašą puslapius, kuriuos gali skaityti bet kas: šį vadovą, programuotojų dokumentaciją ir prekyvietę. Kiti puslapiai neįtraukiami, kad ir kas čia nurodyta. | Ne |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Nėra | Kiek dienų saugomi bendrinimo nuorodos apsilankymai. Tuščia reikšmė saugo visus apsilankymus. | Ne |
| `MONICA_SUPPORT_ENABLED` | `false` | Ar žmonės gali rašyti administratoriams iš Monica vidaus. | Ne |
| `MONICA_CHANGELOG_ENABLED` | `false` | Ar egzempliorius rodo skiltį „Naujienos“ su balsais ir komentarais. | Taip |

## Duomenų bazė

| Nustatymas | Numatytoji reikšmė | Ką veikia |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` arba `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` SQLite atveju, kitais atvejais `laravel` | SQLite failo kelias arba duomenų bazės pavadinimas. |
| `DB_HOST` | `127.0.0.1` | Duomenų bazės serverio adresas. |
| `DB_PORT` | `3306` arba `5432` PostgreSQL atveju | Duomenų bazės serverio prievadas. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, tuščias | Paskyra, su kuria Monica prisijungia. |
| `DB_URL` | Nėra | Visas ryšys vienu adresu, vietoj pirmiau nurodytų nustatymų. |
| `DB_SOCKET` | Nėra | Unix lizdas MySQL ir MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` ir `utf8mb4_unicode_ci` MySQL ir MariaDB atveju, `utf8` PostgreSQL atveju | Ryšio simbolių rinkinys ir palyginimo taisyklė. |
| `MYSQL_ATTR_SSL_CA` | Nėra | Liudijimų institucijos failas, skirtas prisijungti prie MySQL ar MariaDB per TLS. |
| `DB_SSLMODE` | `prefer` | Kaip PostgreSQL naudoja TLS. |
| `DB_FOREIGN_KEYS` | `true` | Ar SQLite taiko išorinius raktus. Palikite įjungtą. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Kiek ilgai užklausa, kuria remiasi išmanusis sąrašas, gali veikti MySQL, MariaDB ar PostgreSQL, kol ji nutraukiama. SQLite tokios ribos neturi. |

Nė vieno iš jų negalima keisti iš administravimo erdvės.

## Sesijos ir talpykla

| Nustatymas | Numatytoji reikšmė | Ką veikia |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Kur laikomos sesijos: `database`, `file`, `redis` arba `memcached`. |
| `SESSION_LIFETIME` | `120` | Kiek minučių sesija trunka be veiklos. |
| `SESSION_ENCRYPT` | `false` | Ar sesijos turinys užšifruojamas ten, kur jis laikomas. |
| `SESSION_DOMAIN` | Nėra | Reikalingas tik norint dalytis sesijos slapuku su subdomenais. |
| `SESSION_SECURE_COOKIE` | Nėra | Nustatykite `true`, kad sesijos slapukas būtų siunčiamas tik per HTTPS. |
| `SESSION_COOKIE` | Programos pavadinimas su priedu `-session` | Sesijos slapuko pavadinimas. |
| `CACHE_STORE` | `database` | Kur laikoma talpykla: `database`, `file`, `redis`, `memcached` arba `dynamodb`. |
| `CACHE_PREFIX` | Sudaromas iš `APP_NAME` | Reikalingas tik tada, kai vieną talpyklą naudoja kelios programos. |
| `PENNANT_STORE` | `database` | Kur laikoma vėliavėlių būsena. Palikite kaip yra. |
| `REDIS_CLIENT` | `phpredis` | PHP plėtinys, kuriuo Monica jungiasi prie Redis. Palikite kaip yra. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Redis serveris, kai talpyklai, sesijoms ar eilei naudojamas Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Nėra | Paskyra, su kuria Monica jungiasi prie Redis. |
| `REDIS_URL` | Nėra | Visas Redis ryšys vienu adresu. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Nėra | Kaip Redis talpykla saugo savo reikšmes: `php`, `igbinary`, `msgpack` arba `json`, tada `lzf`, `zstd` arba `lz4`. PHP Redis plėtinys turi būti sukompiliuotas su tuo, kurį pasirinksite. Pakeitę bet kurį iš jų, paleiskite `php artisan cache:clear`. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Memcached serveris, kai jį naudoja talpykla ar sesijos. |

Nė vieno iš jų negalima keisti iš administravimo erdvės.

## Darbas fone

| Nustatymas | Numatytoji reikšmė | Ką veikia |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Kur laukia darbas fone: `database`, `redis`, `sqs` arba `sync`. Su `sync` niekas nelaukia: darbas atliekamas per užklausą, kuri jo paprašė, ir eilės vykdytojo nereikia. `.env.example` ir paskelbtas konteinerio vaizdas abu nustato `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Eilės, esančios už kiekvieno iš trijų prioritetų, su kuriais Monica siunčia darbą, pavadinimas. Pavadinimą keiskite, kai jo eilė tuščia, tada perkraukite vykdytojus. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Kur įrašomas nepavykęs darbas. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Pagrindinė duomenų bazė, `jobs`, `default`, `90` | Eilė `database`: jos ryšys, lentelė, numatytoji eilė ir kiek sekundžių praeina, kol nebaigtas darbas bandomas iš naujo. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Tas pats eilei `redis`. |

Nė vieno iš jų negalima keisti iš administravimo erdvės.

## El. paštas

| Nustatymas | Numatytoji reikšmė | Ką veikia | Administravimo erdvė |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Kas perduoda el. laiškus: `smtp`, `resend`, `sendmail` arba `ses`. `log` nieko nesiunčia ir kiekvieną laišką įrašo į žurnalą. | Taip |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP serveris. | Taip |
| `MAIL_SCHEME` | Nėra | SMTP ryšio schema, pavyzdžiui, `smtps`. | Taip |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Nėra | SMTP serverio paskyra, gaunama iš jūsų pašto tiekėjo. | Taip |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME` reikšmė | Adresas ir vardas, iš kurio siunčiami laiškai. | Taip |
| `RESEND_API_KEY` | Nėra | Jūsų Resend paskyros raktas iš jos prietaisų skydelio, kai `MAIL_MAILER` yra `resend`. | Taip |
| `RESEND_WEBHOOK_SECRET` | Nėra | Resend webhook pasirašymo paslaptis iš jos prietaisų skydelio. Be jos Resend siunčiamos pristatymo ataskaitos ignoruojamos. | Taip |
| `MAIL_URL` | Nėra | Visas SMTP ryšys vienu adresu. | Ne |
| `MAIL_EHLO_DOMAIN` | `APP_URL` serveris | Vardas, kuriuo Monica prisistato SMTP serveriui. | Ne |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` siuntėjo komanda. | Ne |
| `MAIL_LOG_CHANNEL` | Nėra | Žurnalo kanalas, į kurį rašo `log` siuntėjas. | Ne |

`ses` siuntėjas naudoja nustatymus `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` ir `AWS_DEFAULT_REGION`, išvardytus skyriuje „Failai“.

## Failai

| Nustatymas | Numatytoji reikšmė | Ką veikia | Administravimo erdvė |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Kur laikomi įkelti failai: `local` diegimo aplankas `storage/app/private`, `s3` krepšelis. | Ne |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Nėra | Krepšelio prisijungimo duomenys iš jūsų saugyklos tiekėjo. | Ne |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Nėra | Krepšelis ir jo regionas. | Ne |
| `AWS_ENDPOINT` | Nėra | S3 suderinamos saugyklos paslaugos, kuri nėra Amazon, adresas. | Ne |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Nustatykite `true` tokioms paslaugoms kaip MinIO. | Ne |
| `AWS_URL` | Nėra | Viešasis krepšelio adresas, kai jis skiriasi nuo galinio taško. | Ne |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Didžiausias vieno įkėlimo dydis. Laikykite jį mažesnį už `upload_max_filesize` ir `post_max_size` PHP konfigūracijoje. | Taip |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Nėra | Ilgiausia kraštinė pikseliais, kurią gali išlaikyti į vaizdo lauką pridėta JPEG, PNG ar WebP nuotrauka. Didesnė sumažinama ir išsaugoma kaip WebP, be EXIF duomenų, o originalas nesaugomas. Tuščia reikšmė palieka kiekvieną nuotrauką tokią, kokia įkelta. | Ne |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Kiek dienų laikomas failas, į kurį niekas nenurodo, kol jis pašalinamas. Laikykite ne mažiau nei 30, tiek dienų ištrintas įrašas laukia šiukšlinėje. | Taip |

## Prisijungimas

| Nustatymas | Numatytoji reikšmė | Ką veikia | Administravimo erdvė |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Ar kas nors gali susikurti paskyrą. Tai neturi įtakos žmonėms, kurie jau ją turi. | Taip |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Ar lankytojas gali palikti el. pašto adresą ir laukti paskyros, kol registracija uždaryta. Administratorius jį įleidžia administravimo erdvės skiltyje **Laukiančiųjų sąrašas**. | Taip |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Ar kas nors gali prisijungti per el. paštu atsiųstą nuorodą. | Taip |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Kiek laiko veikia prisijungimo nuoroda. | Taip |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Kiek laiko prisijungęs lieka tas, kas pažymi „prisiminti mane“. | Taip |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Kiek sekundžių galioja tapatybės patvirtinimas, kol jautrus pakeitimas jo paprašo dar kartą. | Ne |
| `TURNSTILE_ENABLED` | `false` | Ar Cloudflare Turnstile saugo viešas formas nuo robotų. | Ne |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Nėra | Jūsų Turnstile valdiklio raktai iš Cloudflare prietaisų skydelio. | Ne |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` reikšmė | Paslaptis, kuria remiasi prieigos raktai. Prieš keisdami `APP_KEY`, žr. šifravimo raktą aukščiau. | Ne |

### Prisijungimas per išorinį tiekėją

Tiekėjas siūlomas, kai užpildyti visi jo nustatymai. Kliento identifikatorių ir paslaptį sukurkite paties tiekėjo konsolėje ir ten kaip grįžimo adresą užregistruokite `/sso/{name}/callback`, po savo egzemplioriaus adresu. Visus šiuos nustatymus galima keisti iš administravimo erdvės.

| Tiekėjas | `{name}` | Nustatymai |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` ir `ENTRA_TENANT` (numatytoji `common`, kuri priima bet kurią Microsoft paskyrą) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` ir `OKTA_AUTH_SERVER` nestandartiniam autorizavimo serveriui |
| Bet kuris kitas OpenID Connect tiekėjas | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (pavadinimas ant mygtuko), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` arba `APPLE_CLIENT_SECRET` vietoj rakto |

Apple reikia paketo `socialiteproviders/apple`, kurio paskelbtas konteinerio vaizdas neturi. Be jo Apple nesiūlomas.

Kiekvienas tiekėjas skaito ir grįžimo adresą, kurį nustatyti reikia retai ir kurio administravimo erdvė pakeisti negali: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Priminimai ir pranešimai

| Nustatymas | Numatytoji reikšmė | Ką veikia | Administravimo erdvė |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Kiek į priekį paruošiamos priminimų datos. | Taip |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Kiek kartų bandomas atmestas pranešimas. | Taip |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Kiek nesėkmių išjungia kanalą. | Taip |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Kiek laiko laikomas pranešimas. | Taip |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Kiek laiko veikia kodas, patvirtinantis telefono numerį. | Ne |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Kiek bandymų leidžia kodas. | Ne |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Kiek kartų siunčiamas kodas. | Ne |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Kiek laiko reikia palaukti, kol vėl galima paprašyti kodo. | Ne |
| `TELEGRAM_BOT_TOKEN` | Nėra | Jūsų egzemplioriaus Telegram boto atpažinimo ženklas iš BotFather. | Taip |
| `TELEGRAM_BOT_URL` | Nėra | Viešasis boto adresas, pavyzdžiui, `https://t.me/YourBot`. | Taip |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Nėra | Paslaptis, įrodanti, kad skambutis tikrai atėjo iš Telegram. Sugeneruokite ją su `openssl rand -hex 32`. | Taip |
| `VONAGE_KEY`, `VONAGE_SECRET` | Nėra | Jūsų Vonage paskyros prisijungimo duomenys tekstinėms žinutėms. Už siunčiamas žinutes moka egzempliorių valdantis asmuo. | Taip |
| `VONAGE_SMS_FROM` | Nėra | Siuntėjas, kurį mato gavėjas. Kai kurios šalys atmeta viską, kas nėra tikras numeris. | Taip |

Telegram reikia paketo `laravel-notification-channels/telegram`, o tekstinėms žinutėms paketo `laravel/vonage-notification-channel`. Paskelbtas konteinerio vaizdas neturi nė vieno. Be paketo kanalas išvardijamas ir nurodoma, kad jis neprieinamas.

## API, asistentai ir telefonai

| Nustatymas | Numatytoji reikšmė | Ką veikia | Administravimo erdvė |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Kiek elementų telpa viename API sąrašo puslapyje, kai kvietėjas nieko neprašo. | Taip |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Didžiausias puslapis, kurio gali prašyti kvietėjas. | Taip |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Tie patys du skaičiai kontaktų suvestinių sąrašui. | Ne |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Kiek dienų laikoma integracijų veikla: kiekviena užklausa, kurią pateikė API raktai, prijungtos programos ir DI asistentai. Senesnis `MONICA_MCP_CALL_RETENTION_IN_DAYS` vis dar skaitomas, kai šis nenustatytas. | Ne |
| `LARAVELSABRE_ENABLED` | `true` | Ar telefonai ir kitos programos gali sinchronizuotis per CardDAV ir CalDAV. | Ne |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Nėra | Seniausia kiekvienos mobiliosios programos versija, kurią egzempliorius priima, pavyzdžiui, `1.2.0`. Tuščia reikšmė priima visas versijas. | Ne |

Raktai, pasirašantys prijungtų asistentų atpažinimo ženklus, yra du failai: `storage/oauth-private.key` ir `storage/oauth-public.key`. `php artisan monica:setup` juos sukuria, kai jų trūksta. Norėdami juos pateikti per aplinką, nustatykite `PASSPORT_PRIVATE_KEY` ir `PASSPORT_PUBLIC_KEY`.

## Paieška

| Nustatymas | Numatytoji reikšmė | Ką veikia |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Paieškos variklis: `database`, `meilisearch`, `typesense`, `algolia` arba `null`, kad paieška būtų išjungta. `database` nieko daugiau nereikalauja ir netoleruoja rašybos klaidų. |
| `SCOUT_PREFIX` | Nėra | Indeksų pavadinimų priešdėlis, kai vieną variklį naudoja keli egzemplioriai. |
| `SCOUT_QUEUE` | `true` | Ar įrašai indeksuojami fone. |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` reikšmė | Eilės ryšys, kurį naudoja indeksavimas. |
| `FULL_TEXT_INDEX` | `true` | Ar `database` variklis naudoja MySQL, MariaDB ir PostgreSQL viso teksto indeksus. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, nėra | Meilisearch serveris ir jo raktas. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, vietos rezervavimo ženklas | Typesense serveris ir jo raktas. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Nėra | Jūsų Algolia programos identifikatoriai. |

Pasirinkę variklį, paleiskite `php artisan monica:rebuild-search-index`. Meilisearch, Typesense ir Algolia kiekvienam reikia kliento paketo, o paskelbtas konteinerio vaizdas neturi nė vieno. Nė vieno iš šių nustatymų negalima keisti iš administravimo erdvės.

## Žurnalai ir klaidų ataskaitos

| Nustatymas | Numatytoji reikšmė | Ką veikia |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Kur patenka žurnalai: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` arba `null`. Paskelbtas konteinerio vaizdas nustato `stderr`. |
| `LOG_STACK` | `single` | Kanalai, į kuriuos rašo `stack` kanalas, atskirti kableliais. |
| `LOG_LEVEL` | `debug` | Mažiausiai svarbus pranešimas, kuris išsaugomas. `warning` ar `error` išlaiko failus mažus. |
| `LOG_DAILY_DAYS` | `14` | Kiek dienų laiko `daily` kanalas. |
| `SENTRY_LARAVEL_DSN` | Nėra | Jūsų Sentry projekto adresas. Nustačius, klaidos siunčiamos ten. `SENTRY_DSN` skaitomas, kai šis tuščias. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Nėra | Aplinka ir leidimas, kuriuos nurodo klaidos ataskaita. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Siunčiamų klaidų dalis. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Nėra | Užklausų, kurios sekamos ir profiliuojamos, dalis. Kol jie tušti, niekas nesekama. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, nėra | Ar Laravel Nightwatch stebi egzempliorių, ir jūsų Nightwatch paskyros atpažinimo ženklas. Kol jis įjungtas, šalia programos paleiskite `php artisan nightwatch:agent`. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Užklausų, kurias Nightwatch seka, dalis. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Ar tai, ką nešė forma, laikoma sekimo įraše. Palikite išjungtą: Monica pateikta forma yra kieno nors adresų knyga. |

Nė vieno iš jų negalima keisti iš administravimo erdvės.

## Nustatymai tik monicahq.com

Šie nustatymai lemia tai, ką parduoda monicahq.com. Savarankiškai talpinamas egzempliorius ignoruoja apribojimus ir nieko nesiūlo pirkti, todėl palikite juos nenustatytus.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Keturi apribojimai ir `CASHIER_CURRENCY` rodomi administravimo erdvės ekrane **Egzemplioriaus nustatymai**.

## Nustatymai tik kūrimui

Jie skirti žmonėms, kurie dirba su pačia Monica. Egzemplioriuje, kuriuo naudojasi žmonės, palikite juos nenustatytus.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope yra derinimo įrankis, pagal numatytąją reikšmę išjungtas: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Nustatymai, kuriuos galite palikti ramybėje

Monica skaito ir šiuos. Kiekvienas jų derina pirmiau minėtą paslaugą arba sujungia karkaso dalį, o jo numatytoji reikšmė tinka egzemplioriui. Jie išvardyti tam, kad šiame puslapyje būtų kiekvienas Monica skaitomas pavadinimas. Ką daro kiekvienas jų, sako saugyklos aplanko `config/` failai.

- **Autentiškumo patvirtinimas.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Sesijos.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Talpykla.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Kitos pašto paslaugos**, kurioms reikia paketo, kurio Monica neįdiegia. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Kitos eilės.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, kurio Monica nepalaiko. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, skirta vaizdui `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP programėlės.** `OPENAI_APPS_CHALLENGE_TOKEN`, žetonas, kurį OpenAI duoda MCP serverio domenui patvirtinti. Palikite tuščią, nebent skelbiate programėlę.
- **Žurnalai.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Paieška.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Tekstinės žinutės.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
