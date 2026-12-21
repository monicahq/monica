---
id: hosting.configuration
title: Asetusviite
description: Hae jokainen asetus, jonka instanssi lukee ympäristöstään: oletusarvo, mitä se tekee ja voiko ylläpitäjä muuttaa sitä ylläpitoalueella.
slug: asetusviite
section: yllapida-omaa-instanssia
last_updated: 2026-12-20
---

# Asetusviite

Jokainen asetus, jonka Monica lukee ympäristöstään: mitä se tekee, mikä sen oletusarvo on ja voiko ylläpitäjä muuttaa sitä ylläpitoalueelta. Asetukset, joita ilman instanssi ei käynnisty, ovat ensin.

*Itse isännöidyn instanssin pitäjille.*

## Miten asetus tavoittaa Monican

Monica lukee asetuksensa ympäristömuuttujista. Palvelimella kirjoitat ne tiedostoon nimeltä `.env`, joka on instanssin juurikansiossa. Aloita `.env.example`-tiedoston kopiosta. Kontissa annat ne kontille.

Monica kääntää asetuksensa, kun se valmistellaan tuotantoon. Kun olet muuttanut arvoa palvelimella, aja `php artisan monica:setup --build` uudelleen ja käynnistä sitten jonotyöntekijät uudelleen, koska ne lukevat asetuksensa vain käynnistyessään.

### Ylläpitoalue tulee ensin

Joitakin asetuksia voi muuttaa myös ylläpitoalueella, **Instanssin asetukset** -näkymässä. Kunkin taulukon **Ylläpitoalue**-sarake kertoo, mitkä. Niille pätee:

- Ylläpitoalueelta tallennettu arvo voittaa ympäristön arvon.
- Kun asetuksen palauttaa ylläpitoalueella, tallennettu arvo poistuu ja ympäristön arvo on taas voimassa.
- Muutos tavoittaa verkkosovelluksen heti ja jonotyöntekijän minuutin kuluessa.

@doc(admin.configuration) selittää näkymän.

## Asetukset, joita jokainen instanssi tarvitsee

| Asetus | Oletus | Mitä se tekee |
| --- | --- | --- |
| `APP_KEY` | Ei mitään. **Pakollinen** | Instanssin salausavain. Katso alla. |
| `APP_URL` | `http://localhost`. **Pakollinen** | Instanssin julkinen osoite, esimerkiksi `https://monica.example.com`. Monica muodostaa linkkinsä siitä, ja avainkoodit sidotaan sen isäntään. |
| `APP_ENV` | `production` | `production` instanssille, jota ihmiset käyttävät. Muissa kuin `local`- ja `testing`-ympäristöissä Monica kirjoittaa jokaisen linkin `https`-muodossa, joten instanssia on tarjottava HTTPS:n yli. |
| `MONICA_SELF_HOSTED` | `false`. **Pakollinen** | Aseta arvoksi `true`. Tileillä ei silloin ole rajaa holveille, yhteystiedoille tai tallennustilalle, mitään ei tarjota myytäväksi eikä tekoälyavustajilla ole pyyntörajaa. Se näkyy ylläpitoalueella, eikä sitä voi muuttaa siellä. |
| `DB_CONNECTION` | `sqlite` | Mikä tietokanta sisältää tiedot: `sqlite`, `mysql`, `mariadb` tai `pgsql`. Katso Tietokanta alla. |
| `APP_TRUSTED_PROXIES` | Ei mitään | **Pakollinen käänteisen välityspalvelimen takana.** Instanssin edessä olevien välityspalvelimien osoitteet tai osoitealueet pilkuilla erotettuina, tai `*`, jolloin uskotaan kaikkia, jotka ottavat yhteyden. Ilman sitä Monica pitää välityspalvelinta kävijänä eikä välitä siitä, mitä välityspalvelin kertoo pyynnöstä. |

### Salausavain

`APP_KEY` salaa sen, minkä Monica tallentaa tietokantaansa salattuna, aloittaen jokaisesta ylläpitoalueelta tallennetusta asetuksesta, ja allekirjoittaa sähköpostilla lähettämänsä linkit.

Luo avain jommallakummalla komennolla ja säilytä `base64:`-etuliite:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Anna sama avain instanssin jokaiselle prosessille: verkkosovellukselle, jonotyöntekijälle ja ajastimelle.

:::warning
Säilytä `APP_KEY`-avaimesta kopio palvelimen ulkopuolella. Jos kadotat sen tai vaihdat sen säilyttämättä vanhaa alla kuvatulla tavalla, ylläpitoalueelta tallennettuja asetuksia ja kaikkea muuta Monican salaamaa ei voi enää lukea, eikä mikään tietokannan varmuuskopio tuo niitä takaisin.
:::

Vaihda avain kirjoittamalla uusi `APP_KEY`-asetukseen ja vanha `APP_PREVIOUS_KEYS`-asetukseen. Monica salaa uudella avaimella ja osaa yhä lukea sen, minkä vanha salasi. `APP_PREVIOUS_KEYS` ottaa useita avaimia pilkuilla erotettuina.

Avainkoodit nojaavat asetukseen `PASSKEYS_USER_HANDLE_SECRET`, joka saa `APP_KEY`-avaimen arvon, ellet aseta sitä. Ennen kuin vaihdat `APP_KEY`-avaimen, aseta `PASSKEYS_USER_HANDLE_SECRET` vanhaksi avaimeksi, jotta ihmisten jo rekisteröimät avainkoodit säilyttävät salaisuuden, jolla ne luotiin.

## Sovellus

| Asetus | Oletus | Mitä se tekee | Ylläpitoalue |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Sivujen otsikoissa ja sähköposteissa näkyvä nimi. | Ei |
| `APP_DEBUG` | `false` | Näyttää virheen tiedot ruudulla. Pidä se arvossa `false` instanssissa, jota ihmiset käyttävät, koska nuo tiedot sisältävät osia asetuksistasi. | Ei |
| `APP_LOCALE` | `en` | Kieli, jota käytetään, kun mikään ei kerro, mitä kieltä lukija haluaa. | Ei |
| `APP_FALLBACK_LOCALE` | `en` | Kieli, jota käytetään lauseelle, jolla ei ole käännöstä. | Ei |
| `APP_TRUSTED_HOSTS` | Ei mitään | Pilkuilla erotetut säännölliset lausekkeet, jotka nimeävät isännät, joissa instanssi vastaa `APP_URL`-osoitteen isännän ja sen alidomainien lisäksi. Kun se on asetettu, pyyntö mihin tahansa muuhun isäntään hylätään. | Ei |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Aseta arvoksi `true`, kun instanssia tarjotaan Cloudflaren kautta. Sen osoitealueisiin luotetaan silloin `APP_TRUSTED_PROXIES`-asetuksen rinnalla. Aja `php artisan cloudflare:reload`, kun olet muuttanut jompaakumpaa. | Ei |
| `APP_PREVIOUS_KEYS` | Ei mitään | `APP_KEY`-avaimen aiemmat arvot pilkuilla erotettuina. | Ei |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Mihin `php artisan down` -komennon tila tallennetaan. | Ei |
| `MONICA_INSTANCE` | `APP_URL`-osoitteen isäntä | Nimi, jonka instanssi ilmoittaa osoitteessa `/api/status`. | Ei |
| `MONICA_VERSION` | Asennettu julkaisu | Versio, jonka instanssi ilmoittaa osoitteessa `/api/status`. Jätä se asettamatta. | Ei |
| `MONICA_COMMIT` | Asennettu commit | Commit, johon `monica:setup` vertaa päättääkseen, pitääkö viitetiedot kirjoittaa uudelleen. Jätä se asettamatta. | Ei |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Missä instanssisi käyttöehdot ovat. | Ei |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Missä instanssisi tietosuojaseloste on. | Ei |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Julkinen sivusto, johon tämän oppaan yläpalkki linkittää. | Ei |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Saavatko hakukoneet listata sivut, jotka kuka tahansa voi lukea: tämän oppaan, kehittäjädokumentaation ja markkinapaikan. Kaikki muut sivut jäävät pois riippumatta tästä. | Ei |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Ei mitään | Kuinka monta päivää jakolinkin käyntikertoja säilytetään. Tyhjä säilyttää jokaisen käyntikerran. | Ei |
| `MONICA_SUPPORT_ENABLED` | `false` | Voivatko ihmiset kirjoittaa ylläpitäjille Monican sisältä. | Ei |
| `MONICA_CHANGELOG_ENABLED` | `false` | Näyttääkö instanssi Uutta-sivun äänineen ja kommentteineen. | Kyllä |

## Tietokanta

| Asetus | Oletus | Mitä se tekee |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` tai `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` SQLitelle, muuten `laravel` | SQLite-tiedoston polku tai tietokannan nimi. |
| `DB_HOST` | `127.0.0.1` | Tietokantapalvelimen isäntä. |
| `DB_PORT` | `3306` tai `5432` PostgreSQL:lle | Tietokantapalvelimen portti. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, tyhjä | Tili, jolla Monica ottaa yhteyden. |
| `DB_URL` | Ei mitään | Koko yhteys yhtenä osoitteena yllä olevien asetusten sijaan. |
| `DB_SOCKET` | Ei mitään | Unix-pistoke MySQL:lle ja MariaDB:lle. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` ja `utf8mb4_unicode_ci` MySQL:lle ja MariaDB:lle, `utf8` PostgreSQL:lle | Yhteyden merkistö ja vertailujärjestys. |
| `MYSQL_ATTR_SSL_CA` | Ei mitään | Varmenteen myöntäjän tiedosto MySQL:n tai MariaDB:n tavoittamiseksi TLS:n yli. |
| `DB_SSLMODE` | `prefer` | Miten PostgreSQL käyttää TLS:ää. |
| `DB_FOREIGN_KEYS` | `true` | Valvooko SQLite vierasavaimia. Jätä se päälle. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Kuinka kauan älylistan takana oleva kysely saa kestää MySQL-, MariaDB- tai PostgreSQL-tietokannassa, ennen kuin se hylätään. SQLitellä ei ole tällaista rajaa. |

Mitään näistä ei voi muuttaa ylläpitoalueella.

## Istunnot ja välimuisti

| Asetus | Oletus | Mitä se tekee |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Missä istunnot säilytetään: `database`, `file`, `redis` tai `memcached`. |
| `SESSION_LIFETIME` | `120` | Kuinka monta minuuttia istunto kestää ilman toimintaa. |
| `SESSION_ENCRYPT` | `false` | Salataanko istunnon sisältö siellä, missä se säilytetään. |
| `SESSION_DOMAIN` | Ei mitään | Tarvitaan vain istuntoevästeen jakamiseen alidomainien kanssa. |
| `SESSION_SECURE_COOKIE` | Ei mitään | Aseta arvoksi `true`, jos istuntoeväste lähetetään vain HTTPS:n yli. |
| `SESSION_COOKIE` | Sovelluksen nimi, jota seuraa `-session` | Istuntoevästeen nimi. |
| `CACHE_STORE` | `database` | Missä välimuisti säilytetään: `database`, `file`, `redis`, `memcached` tai `dynamodb`. |
| `CACHE_PREFIX` | Muodostetaan `APP_NAME`-asetuksesta | Tarvitaan vain, kun useat sovellukset jakavat yhden välimuistin. |
| `PENNANT_STORE` | `database` | Missä ominaisuuslippujen tila säilytetään. Jätä se ennalleen. |
| `REDIS_CLIENT` | `phpredis` | PHP-laajennus, jolla Monica tavoittaa Redisin. Jätä se ennalleen. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Redis-palvelin, kun välimuisti, istunnot tai jono käyttävät Redisiä. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Ei mitään | Tili, jolla Monica ottaa yhteyden Redisiin. |
| `REDIS_URL` | Ei mitään | Koko Redis-yhteys yhtenä osoitteena. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Ei mitään | Tapa, jolla Redis-välimuisti tallentaa arvonsa: `php`, `igbinary`, `msgpack` tai `json`, sitten `lzf`, `zstd` tai `lz4`. PHP:n Redis-laajennus on käännettävä valitsemasi vaihtoehdon tuella. Aja `php artisan cache:clear` kumman tahansa muutoksen jälkeen. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Memcached-palvelin, kun välimuisti tai istunnot käyttävät sitä. |

Mitään näistä ei voi muuttaa ylläpitoalueella.

## Taustatyö

| Asetus | Oletus | Mitä se tekee |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Missä taustatyö odottaa: `database`, `redis`, `sqs` tai `sync`. Arvolla `sync` mikään ei odota: työ tehdään sen pyytäneen pyynnön aikana, eikä jonotyöntekijää tarvita. `.env.example` ja julkaistu konttikuva asettavat molemmat arvon `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Jonon nimi kullekin kolmesta tärkeysasteesta, joilla Monica lähettää työnsä. Vaihda nimi, kun sen jono on tyhjä, ja käynnistä sitten työntekijät uudelleen. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Minne epäonnistunut työ kirjataan. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Päätietokanta, `jobs`, `default`, `90` | `database`-jono: sen yhteys, taulu, oletusjono ja kuinka monen sekunnin kuluttua keskeneräinen työ yritetään uudelleen. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | Sama `redis`-jonolle. |

Mitään näistä ei voi muuttaa ylläpitoalueella.

## Sähköposti

| Asetus | Oletus | Mitä se tekee | Ylläpitoalue |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Mikä kuljettaa sähköpostin: `smtp`, `resend`, `sendmail` tai `ses`. `log` ei lähetä mitään ja kirjoittaa jokaisen sähköpostin lokiin. | Kyllä |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP-palvelin. | Kyllä |
| `MAIL_SCHEME` | Ei mitään | SMTP-yhteyden skeema, kuten `smtps`. | Kyllä |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Ei mitään | SMTP-palvelimen tili, sähköpostipalvelun tarjoajalta. | Kyllä |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME`-asetuksen arvo | Osoite ja nimi, joista sähköposti lähetetään. | Kyllä |
| `RESEND_API_KEY` | Ei mitään | Resend-tilisi avain sen hallintapaneelista, kun `MAIL_MAILER` on `resend`. | Kyllä |
| `RESEND_WEBHOOK_SECRET` | Ei mitään | Resendin webhookin allekirjoitussalaisuus sen hallintapaneelista. Ilman sitä Resendin lähettämät toimitusraportit ohitetaan. | Kyllä |
| `MAIL_URL` | Ei mitään | Koko SMTP-yhteys yhtenä osoitteena. | Ei |
| `MAIL_EHLO_DOMAIN` | `APP_URL`-osoitteen isäntä | Nimi, jolla Monica esittäytyy SMTP-palvelimelle. | Ei |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail`-lähettäjän komento. | Ei |
| `MAIL_LOG_CHANNEL` | Ei mitään | Lokikanava, johon `log`-lähettäjä kirjoittaa. | Ei |

`ses`-lähettäjä käyttää asetuksia `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` ja `AWS_DEFAULT_REGION`, jotka on lueteltu kohdassa Tiedostot.

## Tiedostot

| Asetus | Oletus | Mitä se tekee | Ylläpitoalue |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Missä ladatut tiedostot säilytetään: `local` instanssin `storage/app/private`-kansiossa, `s3` bucketissa. | Ei |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Ei mitään | Bucketin tunnistetiedot tallennuspalvelun tarjoajalta. | Ei |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Ei mitään | Bucket ja sen alue. | Ei |
| `AWS_ENDPOINT` | Ei mitään | S3:n kanssa yhteensopivan tallennuspalvelun osoite, kun se ei ole Amazonin. | Ei |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Aseta arvoksi `true` palveluille, kuten MinIO. | Ei |
| `AWS_URL` | Ei mitään | Bucketin julkinen osoite, kun se eroaa päätepisteestä. | Ei |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Suurin yksittäinen lataus. Pidä se pienempänä kuin PHP-asetusten `upload_max_filesize` ja `post_max_size`. | Kyllä |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Ei mitään | Pisin sivu pikseleinä, jonka kuvakenttään lisätty JPEG-, PNG- tai WebP-kuva saa säilyttää. Suurempi kuva pienennetään ja tallennetaan WebP-muotoon ilman EXIF-tietojaan, eikä alkuperäistä säilytetä. Tyhjä säilyttää jokaisen kuvan sellaisena kuin se ladattiin. | Ei |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Kuinka monta päivää tiedostoa, johon mikään ei viittaa, säilytetään ennen sen poistamista. Pidä se arvossa 30 tai yli, eli niin monta päivää kuin poistettu tietue odottaa roskakorissa. | Kyllä |

## Kirjautuminen

| Asetus | Oletus | Mitä se tekee | Ylläpitoalue |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Saako joku luoda tilin. Niihin, joilla on jo tili, tämä ei vaikuta. | Kyllä |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Saako vierailija jättää sähköpostiosoitteen odottaakseen tiliä, kun rekisteröityminen on suljettu. Ylläpitäjä päästää heidät sisään ylläpitoalueen **Jonotuslista**-näkymästä. | Kyllä |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Saako joku kirjautua sisään sähköpostilla lähetetyllä linkillä. | Kyllä |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Kuinka kauan kirjautumislinkki toimii. | Kyllä |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Kuinka kauan ”muista minut” -valinnan tehnyt pysyy kirjautuneena. | Kyllä |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Kuinka monta sekuntia henkilöllisyyden vahvistus kestää, ennen kuin arkaluonteinen muutos kysyy sitä uudelleen. | Ei |
| `TURNSTILE_ENABLED` | `false` | Pitääkö Cloudflare Turnstile robotit loitolla julkisista lomakkeista. | Ei |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Ei mitään | Turnstile-widgetisi avaimet Cloudflaren hallintapaneelista. | Ei |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY`-asetuksen arvo | Salaisuus, johon avainkoodit nojaavat. Katso yllä oleva salausavain ennen kuin vaihdat `APP_KEY`-avaimen. | Ei |

### Kirjautuminen ulkoisen palvelun kautta

Palvelu tarjotaan, kun kaikki sen asetukset on täytetty. Luo asiakastunnus ja salaisuus palvelun omassa konsolissa ja rekisteröi siellä paluuosoitteeksi `/sso/{name}/callback` instanssisi osoitteen alle. Kaikkia näitä asetuksia voi muuttaa ylläpitoalueella.

| Palvelu | `{name}` | Asetukset |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` ja `ENTRA_TENANT` (oletus `common`, joka hyväksyy minkä tahansa Microsoft-tilin) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` ja `OKTA_AUTH_SERVER` mukautetulle valtuutuspalvelimelle |
| Mikä tahansa muu OpenID Connect -palvelu | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (painikkeessa näkyvä nimi), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` tai `APPLE_CLIENT_SECRET` avaimen sijaan |

Apple tarvitsee `socialiteproviders/apple`-paketin, jota julkaistu konttikuva ei sisällä. Ilman sitä Applea ei tarjota.

Jokainen palvelu lukee myös paluuosoitteen, jota tarvitsee harvoin asettaa ja jota ylläpitoalue ei voi muuttaa: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Muistutukset ja ilmoitukset

| Asetus | Oletus | Mitä se tekee | Ylläpitoalue |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Kuinka pitkälle eteenpäin muistutusten päivämäärät valmistellaan. | Kyllä |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Kuinka monta kertaa hylätty ilmoitus yritetään. | Kyllä |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Kuinka monta epäonnistumista kytkee kanavan pois. | Kyllä |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Kuinka kauan ilmoitusta säilytetään. | Kyllä |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Kuinka kauan puhelinnumeron varmistava koodi toimii. | Ei |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Kuinka monta yritystä koodi sallii. | Ei |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Kuinka monta kertaa koodi lähetetään. | Ei |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Kuinka kauan joku odottaa, ennen kuin voi pyytää koodia uudelleen. | Ei |
| `TELEGRAM_BOT_TOKEN` | Ei mitään | Instanssisi Telegram-botin tunniste BotFatherilta. | Kyllä |
| `TELEGRAM_BOT_URL` | Ei mitään | Botin julkinen osoite, kuten `https://t.me/YourBot`. | Kyllä |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Ei mitään | Salaisuus, joka todistaa, että kutsu tuli todella Telegramista. Luo se komennolla `openssl rand -hex 32`. | Kyllä |
| `VONAGE_KEY`, `VONAGE_SECRET` | Ei mitään | Vonage-tilisi tunnistetiedot tekstiviestejä varten. Instanssia ylläpitävä maksaa lähetetyistä viesteistä. | Kyllä |
| `VONAGE_SMS_FROM` | Ei mitään | Lähettäjä, jonka vastaanottaja näkee. Jotkin maat hylkäävät kaiken, mikä ei ole oikea numero. | Kyllä |

Telegram tarvitsee `laravel-notification-channels/telegram`-paketin ja tekstiviestit tarvitsevat paketin `laravel/vonage-notification-channel`. Julkaistu konttikuva ei sisällä kumpaakaan. Ilman pakettiaan kanava on luettelossa ja kertoo, ettei se ole käytettävissä.

## API, avustajat ja puhelimet

| Asetus | Oletus | Mitä se tekee | Ylläpitoalue |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Kuinka monta kohdetta API-listan yksi sivu sisältää, kun kutsuja ei pyydä mitään. | Kyllä |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Suurin sivu, jota kutsuja saa pyytää. | Kyllä |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Samat kaksi lukua yhteystietojen yhteenvetojen listalle. | Ei |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Kuinka monta päivää integraatioiden toimintaa säilytetään: jokainen pyyntö, jonka API-avaimet, yhdistetyt sovellukset ja tekoälyavustajat tekivät. Vanhempi `MONICA_MCP_CALL_RETENTION_IN_DAYS` luetaan yhä, kun tätä ei ole asetettu. | Ei |
| `LARAVELSABRE_ENABLED` | `true` | Saavatko puhelimet ja muut sovellukset synkronoida CardDAV:n ja CalDAV:n yli. | Ei |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Ei mitään | Vanhin versio kustakin mobiilisovelluksesta, jonka instanssi hyväksyy, kuten `1.2.0`. Tyhjänä hyväksytään kaikki versiot. | Ei |

Avaimet, jotka allekirjoittavat yhdistettyjen avustajien tunnisteet, ovat kaksi tiedostoa, `storage/oauth-private.key` ja `storage/oauth-public.key`. `php artisan monica:setup` luo ne, jos ne puuttuvat. Jos haluat antaa ne ympäristön kautta, aseta `PASSPORT_PRIVATE_KEY` ja `PASSPORT_PUBLIC_KEY`.

## Haku

| Asetus | Oletus | Mitä se tekee |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Hakukone: `database`, `meilisearch`, `typesense`, `algolia` tai `null` haun kytkemiseksi pois. `database` ei tarvitse muuta eikä siedä kirjoitusvirheitä. |
| `SCOUT_PREFIX` | Ei mitään | Indeksien nimien etuliite, kun useat instanssit jakavat yhden hakukoneen. |
| `SCOUT_QUEUE` | `true` | Indeksoidaanko tietueet taustalla. |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION`-asetuksen arvo | Jonoyhteys, jota indeksointi käyttää. |
| `FULL_TEXT_INDEX` | `true` | Käyttääkö `database`-hakukone MySQL:n, MariaDB:n ja PostgreSQL:n kokotekstiindeksejä. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, ei mitään | Meilisearch-palvelin ja sen avain. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, paikkamerkki | Typesense-palvelin ja sen avain. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Ei mitään | Algolia-sovelluksesi tunnisteet. |

Kun olet valinnut hakukoneen, aja `php artisan monica:rebuild-search-index`. Meilisearch, Typesense ja Algolia tarvitsevat kukin asiakaspaketin, eikä julkaistu konttikuva sisällä yhtäkään. Mitään näistä asetuksista ei voi muuttaa ylläpitoalueella.

## Lokit ja virheraportit

| Asetus | Oletus | Mitä se tekee |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Minne lokit menevät: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` tai `null`. Julkaistu konttikuva asettaa arvon `stderr`. |
| `LOG_STACK` | `single` | Kanavat, joihin `stack`-kanava kirjoittaa, pilkuilla erotettuina. |
| `LOG_LEVEL` | `debug` | Vähiten vakava viesti, joka säilytetään. `warning` tai `error` pitää tiedostot pieninä. |
| `LOG_DAILY_DAYS` | `14` | Kuinka monta päivää `daily`-kanava säilyttää. |
| `SENTRY_LARAVEL_DSN` | Ei mitään | Sentry-projektisi osoite. Virheet lähetetään sinne, kun se on asetettu. `SENTRY_DSN` luetaan, kun tämä on tyhjä. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Ei mitään | Ympäristö ja julkaisu, jotka virheraportti sisältää. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Lähetettävien virheiden osuus. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Ei mitään | Jäljitettävien ja profiloitavien pyyntöjen osuus. Mitään ei jäljitetä, kun ne ovat tyhjiä. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, ei mitään | Valvooko Laravel Nightwatch instanssia, ja Nightwatch-tilisi tunniste. Kun se on päällä, aja `php artisan nightwatch:agent` sovelluksen rinnalla. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatchin jäljittämien pyyntöjen osuus. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Säilytetäänkö jäljessä se, mitä lomake sisälsi. Jätä se pois päältä: Monicaan lähetetty lomake on jonkun osoitekirja. |

Mitään näistä ei voi muuttaa ylläpitoalueella.

## Asetukset vain monicahq.comille

Nämä asetukset muotoilevat sen, mitä monicahq.com myy. Itse isännöity instanssi ohittaa rajat eikä tarjoa mitään myytäväksi, joten jätä ne asettamatta.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Neljä rajaa ja `CASHIER_CURRENCY` näkyvät ylläpitoalueen **Instanssin asetukset** -näkymässä.

## Asetukset vain kehitystä varten

Nämä ovat olemassa ihmisille, jotka työskentelevät itse Monican parissa. Jätä ne asettamatta instanssissa, jota ihmiset käyttävät.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope on virheenjäljitystyökalu, oletuksena pois päältä: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Asetukset, jotka voit jättää rauhaan

Monica lukee myös nämä. Kukin säätää jotakin yllä mainittua palvelua tai kytkee osan kehyksestä, ja sen oletus sopii instanssille. Ne on lueteltu, jotta jokainen Monican lukema nimi on tällä sivulla. Repositorion `config/`-kansion tiedostot kertovat, mitä kukin tekee.

- **Aitouden varmistus.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Istunnot.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Välimuisti.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Muut sähköpostipalvelut**, jotka tarvitsevat paketin, jota Monica ei asenna. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Muut jonot.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, jota Monica ei tue. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, `main-octane-frankenphp`-kuvaa varten. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP-sovellukset.** `OPENAI_APPS_CHALLENGE_TOKEN`, tunniste, jonka OpenAI antaa MCP-palvelimen verkkotunnuksen vahvistamiseksi. Jätä se tyhjäksi, ellet julkaise sovellusta.
- **Lokit.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Haku.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Tekstiviestit.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
