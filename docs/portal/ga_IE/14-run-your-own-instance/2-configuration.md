---
id: hosting.configuration
title: Tagairt chumraíochta
description: Féach suas gach socrú a léann ásc óna thimpeallacht, a réamhshocrú, cad a dhéanann sé, agus an féidir leis an spás riaracháin é a athrú.
slug: tagairt-chumrachta
section: rith-do-asc-fein
last_updated: 2026-12-20
---

# Tagairt chumraíochta

Gach socrú a léann Monica óna thimpeallacht: cad a dhéanann sé, a réamhshocrú, agus an féidir le riarthóir é a athrú ón spás riaracháin. Tagann na socruithe nach féidir le hásc tosú gan iad ar dtús.

*D’oibreoirí ásc féin-óstáilte.*

## Conas a shroicheann socrú Monica

Léann Monica a shocruithe ó athróga timpeallachta. Ar fhreastalaí, scríobhann tú iad i gcomhad darb ainm `.env` ag fréamh na suiteála, ag tosú ó chóip de `.env.example`. I gcoimeádán, tugann tú don choimeádán iad.

Tiomsaíonn Monica a chumraíocht nuair a shocraítear é don táirgeadh. Tar éis duit luach a athrú ar fhreastalaí, rith `php artisan monica:setup --build` arís, ansin atosaigh na hoibrithe scuaine, a léann a socruithe uair amháin nuair a thosaíonn siad.

### Tagann an spás riaracháin ar dtús

Is féidir cuid de na socruithe a athrú ón spás riaracháin freisin, ar scáileán **Socruithe an tsuiteála**. Deir an colún **Spás riaracháin** i ngach tábla cé acu. I gcás acu siúd:

- Buaileann luach a shábháiltear ón spás riaracháin an luach sa timpeallacht.
- Má chuireann tú an socrú ar ais sa spás riaracháin, baintear an luach sábháilte, agus tagann an luach sa timpeallacht i bhfeidhm arís.
- Sroicheann athrú an feidhmchlár gréasáin láithreach, agus oibrí scuaine laistigh de nóiméad.

Míníonn @doc(admin.configuration) an scáileán.

## Socruithe a bhfuil gach ásc ina ngá

| Socrú | Réamhshocrú | Cad a dhéanann sé |
| --- | --- | --- |
| `APP_KEY` | Ceann ar bith. **Riachtanach** | Eochair chriptithe an áisc. Féach thíos. |
| `APP_URL` | `http://localhost`. **Riachtanach** | Seoladh poiblí an áisc, mar `https://monica.example.com`. Tógann Monica a naisc uaidh, agus tá paseochracha ceangailte lena óstach. |
| `APP_ENV` | `production` | `production` d’ásc a úsáideann daoine. Lasmuigh de `local` agus `testing`, scríobhann Monica gach nasc le `https`, mar sin caithfear an t-ásc a sheirbheáil thar HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Riachtanach** | Socraigh é go `true`. Ansin níl aon teorainn ag cuntais ar thaisceadáin, ar theagmhálaithe ná ar stóras, ní thairgtear aon rud le díol, agus níl aon teorainn rátaí ag cúntóirí AI. Taispeántar é sa spás riaracháin agus ní féidir é a athrú ansin. |
| `DB_CONNECTION` | `sqlite` | Cén bunachar sonraí a choinníonn na sonraí: `sqlite`, `mysql`, `mariadb` nó `pgsql`. Féach Bunachar sonraí thíos. |
| `APP_TRUSTED_PROXIES` | Ceann ar bith | **Riachtanach taobh thiar de sheachfhreastalaí droim ar ais.** Seoltaí nó raonta na seachfhreastalaithe os comhair an áisc, scartha le camóga, nó `*` chun creidiúint a thabhairt d’aon cheann a cheanglaíonn. Gan é, glacann Monica an seachfhreastalaí mar an cuairteoir agus déanann sí neamhaird den méid a deir an seachfhreastalaí faoin iarratas. |

### An eochair chriptithe

Criptíonn `APP_KEY` an méid a stórálann Monica criptithe ina bhunachar sonraí, ag tosú le gach socrú a shábháiltear ón spás riaracháin, agus síníonn sé na naisc a sheolann Monica trí ríomhphost.

Gin ceann le ceachtar den dá ordú seo, agus coinnigh an réimír `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Tabhair an eochair chéanna do gach próiseas den ásc: an feidhmchlár gréasáin, an t-oibrí scuaine agus an sceidealóir.

:::warning
Coinnigh cóip de `APP_KEY` lasmuigh den fhreastalaí. Má chailleann tú í, nó má athraíonn tú í gan an tseaneochair a choinneáil mar a thuairiscítear thíos, ní féidir na socruithe a sábháladh ón spás riaracháin ná aon rud eile a chriptigh Monica a léamh a thuilleadh, agus ní thugann aon chúltaca den bhunachar sonraí ar ais iad.
:::

Chun an eochair a athrú, cuir an eochair nua in `APP_KEY` agus an tseaneochair in `APP_PREVIOUS_KEYS`. Criptíonn Monica leis an eochair nua agus is féidir léi fós an méid a chriptigh an tseaneochair a léamh. Glacann `APP_PREVIOUS_KEYS` le roinnt eochracha scartha le camóga.

Braitheann paseochracha ar `PASSKEYS_USER_HANDLE_SECRET`, a ghlacann luach `APP_KEY` mura socraíonn tú é. Sula n-athraíonn tú `APP_KEY`, socraigh `PASSKEYS_USER_HANDLE_SECRET` go dtí an tseaneochair, ionas go gcoinníonn na paseochracha a chláraigh daoine cheana an rún lenar cruthaíodh iad.

## An feidhmchlár

| Socrú | Réamhshocrú | Cad a dhéanann sé | Spás riaracháin |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | An t-ainm a thaispeántar i dteidil leathanach agus i ríomhphoist. | Níl |
| `APP_DEBUG` | `false` | Taispeánann sé mionsonraí earráide ar an scáileán. Coinnigh `false` é ar ásc a úsáideann daoine, mar go bhfuil codanna de do chumraíocht sna mionsonraí sin. | Níl |
| `APP_LOCALE` | `en` | An teanga a úsáidtear nuair nach ndeir aon rud cén teanga a theastaíonn ón léitheoir. | Níl |
| `APP_FALLBACK_LOCALE` | `en` | An teanga a úsáidtear le haghaidh abairte nach bhfuil aon aistriúchán uirthi. | Níl |
| `APP_TRUSTED_HOSTS` | Ceann ar bith | Sloinn rialta, scartha le camóga, a ainmníonn na hóstaigh ar a bhfreagraíonn an t-ásc seachas óstach `APP_URL` agus a fhofhearainn. Nuair a shocraítear é, diúltaítear d’iarratas ar aon óstach eile. | Níl |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Socraigh é go `true` nuair a sheirbheáiltear an t-ásc trí Cloudflare. Ansin cuirtear muinín ina raonta seoltaí in aice le `APP_TRUSTED_PROXIES`. Rith `php artisan cloudflare:reload` tar éis ceachtar acu a athrú. | Níl |
| `APP_PREVIOUS_KEYS` | Ceann ar bith | Luachanna níos luaithe de `APP_KEY`, scartha le camóga. | Níl |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | An áit a gcoinnítear staid `php artisan down`. | Níl |
| `MONICA_INSTANCE` | Óstach `APP_URL` | An t-ainm a thuairiscíonn an t-ásc ag `/api/status`. | Níl |
| `MONICA_VERSION` | An scaoileadh suiteáilte | An leagan a thuairiscíonn an t-ásc ag `/api/status`. Fág gan socrú é. | Níl |
| `MONICA_COMMIT` | An commit suiteáilte | An commit a chuireann `monica:setup` i gcomparáid chun cinneadh an gá na sonraí tagartha a líonadh arís. Fág gan socrú é. | Níl |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | An áit a bhfuil téarmaí úsáide d’áisc. | Níl |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | An áit a bhfuil polasaí príobháideachta d’áisc. | Níl |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | An suíomh poiblí a nasctar le ceanntásc an treorach seo. | Níl |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | An bhfuil cead ag cuardaitheoirí gréasáin na leathanaigh a fhéadann aon duine a léamh a liostú: an treoir seo, na doiciméid forbróra agus an margadh. Fágtar gach leathanach eile ar lár is cuma cad a deir sé. | Níl |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Ceann ar bith | Cé mhéad lá a choinnítear cuairteanna ar nasc comhroinnte. Má fhágtar folamh é, coinnítear gach cuairt. | Níl |
| `MONICA_SUPPORT_ENABLED` | `false` | An bhfuil cead ag daoine scríobh chuig na riarthóirí ó istigh i Monica. | Níl |
| `MONICA_CHANGELOG_ENABLED` | `false` | An dtaispeánann an t-ásc Nuacht, lena vótaí agus a thráchtanna. | Tá |

## Bunachar sonraí

| Socrú | Réamhshocrú | Cad a dhéanann sé |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` nó `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` do SQLite, `laravel` ar shlí eile | Cosán an chomhaid SQLite, nó ainm an bhunachair sonraí. |
| `DB_HOST` | `127.0.0.1` | Óstach fhreastalaí an bhunachair sonraí. |
| `DB_PORT` | `3306`, nó `5432` do PostgreSQL | Port fhreastalaí an bhunachair sonraí. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, folamh | An cuntas lena nasctar Monica. |
| `DB_URL` | Ceann ar bith | An nasc iomlán mar sheoladh amháin, in ionad na socruithe thuas. |
| `DB_SOCKET` | Ceann ar bith | Soicéad Unix, do MySQL agus MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` agus `utf8mb4_unicode_ci` do MySQL agus MariaDB, `utf8` do PostgreSQL | Tacar carachtar agus comhthiomsú an naisc. |
| `MYSQL_ATTR_SSL_CA` | Ceann ar bith | Comhad an údaráis dheimhniúcháin, chun MySQL nó MariaDB a shroicheadh thar TLS. |
| `DB_SSLMODE` | `prefer` | Conas a úsáideann PostgreSQL TLS. |
| `DB_FOREIGN_KEYS` | `true` | An gcuireann SQLite eochracha eachtracha i bhfeidhm. Fág air é. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | An fhad a fhéadann an fiosrúchán taobh thiar de liosta cliste rith ar MySQL, MariaDB nó PostgreSQL sula dtréigtear é. Níl aon teorainn den sórt sin ag SQLite. |

Ní féidir aon cheann acu seo a athrú ón spás riaracháin.

## Seisiúin agus taisce

| Socrú | Réamhshocrú | Cad a dhéanann sé |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | An áit a gcoinnítear seisiúin: `database`, `file`, `redis` nó `memcached`. |
| `SESSION_LIFETIME` | `120` | Cé mhéad nóiméad a mhaireann seisiún gan ghníomhaíocht. |
| `SESSION_ENCRYPT` | `false` | An gcriptítear ábhar seisiúin san áit a gcoinnítear é. |
| `SESSION_DOMAIN` | Ceann ar bith | Ní theastaíonn sé ach chun fianán an tseisiúin a roinnt le fofhearainn. |
| `SESSION_SECURE_COOKIE` | Ceann ar bith | Socraigh é go `true` chun fianán an tseisiúin a sheoladh thar HTTPS amháin. |
| `SESSION_COOKIE` | Ainm an fheidhmchláir agus `-session` ina dhiaidh | Ainm fhianán an tseisiúin. |
| `CACHE_STORE` | `database` | An áit a gcoinnítear an taisce: `database`, `file`, `redis`, `memcached` nó `dynamodb`. |
| `CACHE_PREFIX` | Tógtha ó `APP_NAME` | Ní theastaíonn sé ach nuair a roinneann roinnt feidhmchlár taisce amháin. |
| `PENNANT_STORE` | `database` | An áit a gcoinnítear staid na mbratach. Fág mar atá sé. |
| `REDIS_CLIENT` | `phpredis` | An eisínteacht PHP lena shroicheann Monica Redis. Fág mar atá sé. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | An freastalaí Redis, nuair a úsáideann an taisce, na seisiúin nó an scuaine Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Ceann ar bith | An cuntas lena nasctar Monica le Redis. |
| `REDIS_URL` | Ceann ar bith | An nasc Redis iomlán mar sheoladh amháin. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Ceann ar bith | An chaoi a stórálann taisce Redis a luachanna: `php`, `igbinary`, `msgpack` nó `json`, agus ansin `lzf`, `zstd` nó `lz4`. Caithfear an breiseán PHP Redis a thógáil leis an gceann a roghnaíonn tú. Rith `php artisan cache:clear` tar éis ceachtar acu a athrú. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | An freastalaí Memcached, nuair a úsáideann an taisce nó na seisiúin é. |

Ní féidir aon cheann acu seo a athrú ón spás riaracháin.

## Obair sa chúlra

| Socrú | Réamhshocrú | Cad a dhéanann sé |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | An áit a bhfanann obair sa chúlra: `database`, `redis`, `sqs` nó `sync`. Le `sync`, ní fhanann aon rud: déantar an obair le linn an iarratais a d’iarr é, agus ní theastaíonn aon oibrí scuaine. Socraíonn `.env.example` agus an íomhá coimeádáin fhoilsithe araon `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Ainm na scuaine taobh thiar de gach ceann den trí thosaíocht lena seolann Monica a cuid oibre. Athraigh ainm fad a bhíonn a scuaine folamh, ansin atosaigh na hoibrithe. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | An áit a dtaifeadtar obair a theip. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | An príomhbhunachar sonraí, `jobs`, `default`, `90` | An scuaine `database`: a nasc, a tábla, a réamhscuaine, agus cé mhéad soicind a théann thart sula ndéantar triail eile as obair nár chríochnaigh. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | An rud céanna don scuaine `redis`. |

Ní féidir aon cheann acu seo a athrú ón spás riaracháin.

## Ríomhphost

| Socrú | Réamhshocrú | Cad a dhéanann sé | Spás riaracháin |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Cad a iompraíonn an ríomhphost: `smtp`, `resend`, `sendmail` nó `ses`. Ní sheolann `log` aon rud agus scríobhann sé gach ríomhphost sa loga. | Tá |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | An freastalaí SMTP. | Tá |
| `MAIL_SCHEME` | Ceann ar bith | Scéim an naisc SMTP, mar `smtps`. | Tá |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Ceann ar bith | Cuntas an fhreastalaí SMTP, ó do sholáthraí poist. | Tá |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, luach `APP_NAME` | An seoladh agus an t-ainm a sheoltar ríomhphost uathu. | Tá |
| `RESEND_API_KEY` | Ceann ar bith | Eochair do chuntais Resend, óna painéal rialaithe, nuair is `resend` é `MAIL_MAILER`. | Tá |
| `RESEND_WEBHOOK_SECRET` | Ceann ar bith | Rún sínithe chrúca gréasáin Resend, óna painéal rialaithe. Gan é, déantar neamhaird de na tuarascálacha seachadta a sheolann Resend. | Tá |
| `MAIL_URL` | Ceann ar bith | An nasc SMTP iomlán mar sheoladh amháin. | Níl |
| `MAIL_EHLO_DOMAIN` | Óstach `APP_URL` | An t-ainm lena gcuireann Monica é féin in aithne don fhreastalaí SMTP. | Níl |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Ordú an phoist `sendmail`. | Níl |
| `MAIL_LOG_CHANNEL` | Ceann ar bith | An cainéal logála a scríobhann an post `log` chuige. | Níl |

Úsáideann an post `ses` na socruithe `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` agus `AWS_DEFAULT_REGION` atá liostaithe faoi Comhaid.

## Comhaid

| Socrú | Réamhshocrú | Cad a dhéanann sé | Spás riaracháin |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | An áit a gcoinnítear comhaid uaslódáilte: `local` don fhillteán `storage/app/private` den suiteáil, `s3` do bhuicéad. | Níl |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Ceann ar bith | Dintiúir an bhuicéid, ó do sholáthraí stórais. | Níl |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Ceann ar bith | An buicéad agus a réigiún. | Níl |
| `AWS_ENDPOINT` | Ceann ar bith | Seoladh seirbhíse stórais atá comhoiriúnach le S3 agus nach le hAmazon í. | Níl |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Socraigh é go `true` do sheirbhísí mar MinIO. | Níl |
| `AWS_URL` | Ceann ar bith | Seoladh poiblí an bhuicéid, nuair a bhíonn sé difriúil ón gcríochphointe. | Níl |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | An uaslódáil aonair is mó. Coinnigh faoi bhun `upload_max_filesize` agus `post_max_size` i gcumraíocht PHP é. | Tá |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Ceann ar bith | An taobh is faide, i bpixil, a fhéadann grianghraf JPEG, PNG nó WebP a cuireadh le réimse íomhá a choinneáil. Laghdaítear ceann níos mó agus sábháiltear mar WebP é, gan a shonraí EXIF, agus ní choinnítear an bunchóip. Má fhágtar folamh é, coinnítear gach grianghraf mar a uaslódáladh é. | Níl |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Cé mhéad lá a choinnítear comhad nach dtugann aon rud air tagairt sula mbaintear é. Coinnigh ag 30 nó níos mó é, líon na laethanta a fhanann taifead scriosta sa bhruscar. | Tá |

## Síniú isteach

| Socrú | Réamhshocrú | Cad a dhéanann sé | Spás riaracháin |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | An bhfuil cead ag duine cuntas a chruthú. Ní bhíonn tionchar aige ar dhaoine a bhfuil ceann acu cheana. | Tá |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | An bhfuil cead ag cuairteoir seoladh ríomhphoist a fhágáil chun fanacht le cuntas agus clárú dúnta. Ligeann riarthóir isteach iad ó **Liosta feithimh** an spáis riaracháin. | Tá |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | An bhfuil cead ag duine síniú isteach le nasc a seoladh chuige trí ríomhphost. | Tá |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Cé chomh fada a oibríonn nasc síniú isteach. | Tá |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Cé chomh fada a fhanann duine a chuireann tic le “cuimhnigh orm” sínithe isteach. | Tá |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Cé mhéad soicind a mhaireann deimhniú céannachta sula n-iarrann athrú íogair é arís. | Níl |
| `TURNSTILE_ENABLED` | `false` | An gcoinníonn Cloudflare Turnstile róbónna amach ó na foirmeacha poiblí. | Níl |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Ceann ar bith | Eochracha do ghiuirléid Turnstile, ó phainéal rialaithe Cloudflare. | Níl |
| `PASSKEYS_USER_HANDLE_SECRET` | Luach `APP_KEY` | Rún a mbraitheann paseochracha air. Féach an eochair chriptithe thuas sula n-athraíonn tú `APP_KEY`. | Níl |

### Síniú isteach le soláthraí seachtrach

Tairgtear soláthraí nuair a líontar a shocruithe go léir. Cruthaigh an t-aitheantóir cliaint agus an rún i gconsól an tsoláthraí féin, agus cláraigh `/sso/{name}/callback` ansin mar an seoladh fillte, faoi sheoladh d’áisc. Is féidir na socruithe seo go léir a athrú ón spás riaracháin.

| Soláthraí | `{name}` | Socruithe |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, agus `ENTRA_TENANT` (`common` mar réamhshocrú, a ghlacann le haon chuntas Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, agus `OKTA_AUTH_SERVER` d’fhreastalaí údaraithe saincheaptha |
| Aon soláthraí OpenID Connect eile | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (an t-ainm ar an gcnaipe), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, nó `APPLE_CLIENT_SECRET` in ionad na heochrach |

Teastaíonn an pacáiste `socialiteproviders/apple` ó Apple, nach bhfuil san íomhá coimeádáin fhoilsithe. Gan é, ní thairgtear Apple.

Léann gach soláthraí seoladh fillte freisin nach mbíonn gá leat é a shocrú go minic, agus nach féidir leis an spás riaracháin a athrú: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Meabhrúcháin agus fógraí

| Socrú | Réamhshocrú | Cad a dhéanann sé | Spás riaracháin |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Cé chomh fada roimh ré a ullmhaítear dátaí na meabhrúchán. | Tá |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Cé mhéad uair a thriailtear fógra a diúltaíodh. | Tá |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Cé mhéad teip a mhúchann cainéal. | Tá |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Cé chomh fada a choinnítear fógra. | Tá |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Cé chomh fada a oibríonn an cód a chruthaíonn uimhir ghutháin. | Níl |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Cé mhéad iarracht a cheadaíonn cód. | Níl |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Cé mhéad uair a sheoltar cód. | Níl |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Cé chomh fada a fhanann duine sula n-iarrann sé an cód arís. | Níl |
| `TELEGRAM_BOT_TOKEN` | Ceann ar bith | Comhartha róbait Telegram d’áisc, ó BotFather. | Tá |
| `TELEGRAM_BOT_URL` | Ceann ar bith | Seoladh poiblí an róbait, mar `https://t.me/YourBot`. | Tá |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Ceann ar bith | An rún a chruthaíonn gur ó Telegram a tháinig glao i ndáiríre. Gin é le `openssl rand -hex 32`. | Tá |
| `VONAGE_KEY`, `VONAGE_SECRET` | Ceann ar bith | Dintiúir do chuntais Vonage, do theachtaireachtaí téacs. Íocann an té a rithéann an t-ásc as an méid a sheoltar. | Tá |
| `VONAGE_SMS_FROM` | Ceann ar bith | An seoltóir a fheiceann faighteoir. Diúltaíonn roinnt tíortha d’aon rud nach uimhir fhíor é. | Tá |

Teastaíonn an pacáiste `laravel-notification-channels/telegram` ó Telegram agus teastaíonn `laravel/vonage-notification-channel` ó theachtaireachtaí téacs. Níl ceachtar acu san íomhá coimeádáin fhoilsithe. Gan a phacáiste, liostaítear cainéal agus deir sé nach bhfuil sé ar fáil.

## API, cúntóirí agus fóin

| Socrú | Réamhshocrú | Cad a dhéanann sé | Spás riaracháin |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Cé mhéad mír atá ar leathanach amháin de liosta API nuair a iarrann an glaoitheoir aon rud. | Tá |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | An leathanach is mó a fhéadfaidh glaoitheoir a iarraidh. | Tá |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | An dá uimhir chéanna don liosta achoimrí teagmhálaithe. | Níl |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Cé mhéad lá a choinnítear gníomhaíocht comhtháthaithe: gach iarratas a rinne eochracha API, aipeanna nasctha agus cúntóirí AI. Léitear an `MONICA_MCP_CALL_RETENTION_IN_DAYS` níos sine fós nuair nach bhfuil an ceann seo socraithe. | Níl |
| `LARAVELSABRE_ENABLED` | `true` | An bhfuil cead ag fóin agus aipeanna eile sioncronú thar CardDAV agus CalDAV. | Níl |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Ceann ar bith | An leagan is sine de gach aip shoghluaiste a ghlacann an t-ásc leis, mar `1.2.0`. Má fhágtar folamh é, glactar le gach leagan. | Níl |

Is dhá chomhad iad na heochracha a shíníonn comharthaí na gcúntóirí nasctha, `storage/oauth-private.key` agus `storage/oauth-public.key`. Cruthaíonn `php artisan monica:setup` iad nuair a bhíonn siad ar iarraidh. Chun iad a sholáthar tríd an timpeallacht ina ionad sin, socraigh `PASSPORT_PRIVATE_KEY` agus `PASSPORT_PUBLIC_KEY`.

## Cuardach

| Socrú | Réamhshocrú | Cad a dhéanann sé |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | An t-inneall cuardaigh: `database`, `meilisearch`, `typesense`, `algolia`, nó `null` chun an cuardach a mhúchadh. Ní theastaíonn aon rud eile ó `database` agus ní fhulaingíonn sé botúin chlóscríbhneoireachta. |
| `SCOUT_PREFIX` | Ceann ar bith | Réimír d’ainmneacha na n-innéacsanna, nuair a roinneann roinnt áisc inneall amháin. |
| `SCOUT_QUEUE` | `true` | An innéacsaítear taifid sa chúlra. |
| `SCOUT_QUEUE_CONNECTION` | Luach `QUEUE_CONNECTION` | An nasc scuaine a úsáideann innéacsú. |
| `FULL_TEXT_INDEX` | `true` | An úsáideann an t-inneall `database` innéacsanna lántéacs MySQL, MariaDB agus PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, ceann ar bith | An freastalaí Meilisearch agus a eochair. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, ionadchoinneálaí | An freastalaí Typesense agus a eochair. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Ceann ar bith | Aitheantóirí d’fheidhmchláir Algolia. |

Tar éis duit inneall a roghnú, rith `php artisan monica:rebuild-search-index`. Teastaíonn pacáiste cliaint ó Meilisearch, Typesense agus Algolia, agus níl aon cheann acu san íomhá coimeádáin fhoilsithe. Ní féidir aon cheann de na socruithe seo a athrú ón spás riaracháin.

## Logaí agus tuarascálacha earráide

| Socrú | Réamhshocrú | Cad a dhéanann sé |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | An áit a dtéann logaí: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` nó `null`. Socraíonn an íomhá coimeádáin fhoilsithe `stderr`. |
| `LOG_STACK` | `single` | Na cainéil a scríobhann an cainéal `stack` chucu, scartha le camóga. |
| `LOG_LEVEL` | `debug` | An teachtaireacht is lú tromchúise a choinnítear. Coinníonn `warning` nó `error` na comhaid beaga. |
| `LOG_DAILY_DAYS` | `14` | Cé mhéad lá a choinníonn an cainéal `daily`. |
| `SENTRY_LARAVEL_DSN` | Ceann ar bith | Seoladh do thionscadail Sentry. Seoltar earráidí ansin nuair a shocraítear é. Léitear `SENTRY_DSN` nuair a bhíonn an ceann seo folamh. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Ceann ar bith | An timpeallacht agus an scaoileadh a iompraíonn tuarascáil earráide. |
| `SENTRY_SAMPLE_RATE` | `1.0` | An sciar d’earráidí a sheoltar. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Ceann ar bith | An sciar d’iarratais a rianaítear agus a phróifílítear. Ní rianaítear aon rud fad a bhíonn siad folamh. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, ceann ar bith | An bhfaireann Laravel Nightwatch ar an ásc, agus comhartha do chuntais Nightwatch. Fad a bhíonn sé air, rith `php artisan nightwatch:agent` in aice leis an bhfeidhmchlár. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | An sciar d’iarratais a rianaíonn Nightwatch. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | An gcoinnítear an méid a d’iompair foirm i rian. Fág as é: is leabhar seoltaí duine foirm a chuirtear isteach chuig Monica. |

Ní féidir aon cheann acu seo a athrú ón spás riaracháin.

## Socruithe do monicahq.com amháin

Cumann na socruithe seo an méid a dhíolann monicahq.com. Déanann ásc féin-óstáilte neamhaird de na teorainneacha agus ní thairgeann sé aon rud le díol, mar sin fág gan socrú iad.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Tá na ceithre theorainn agus `CASHIER_CURRENCY` ar scáileán **Socruithe an tsuiteála** den spás riaracháin.

## Socruithe d’fhorbairt amháin

Tá siad seo ann do dhaoine a oibríonn ar Monica féin. Fág gan socrú iad ar ásc a úsáideann daoine.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Is uirlis dífhabhtaithe é Laravel Telescope, as de réir réamhshocraithe: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Socruithe is féidir a fhágáil mar atá

Léann Monica iad seo freisin. Tiúnann gach ceann acu seirbhís a ainmníodh thuas, nó nascann sé cuid den chreat, agus oireann a réamhshocrú d’ásc. Liostaítear iad ionas go bhfuil gach ainm a léann Monica ar an leathanach seo. Deir na comhaid faoi `config/` sa stóras cad a dhéanann gach ceann acu.

- **Fíordheimhniú.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Seisiúin.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Taisce.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Seirbhísí poist eile**, a theastaíonn pacáiste uathu nach suiteálann Monica. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Scuaineanna eile.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, nach dtacaíonn Monica leis. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, don íomhá `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Aipeanna MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, an comhartha a thugann OpenAI chun fearann fhreastalaí MCP a fhíorú. Fág folamh é mura bhfoilsíonn tú aip.
- **Logaí.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Cuardach.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Teachtaireachtaí téacs.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
