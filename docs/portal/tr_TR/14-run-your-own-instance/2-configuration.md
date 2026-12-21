---
id: hosting.configuration
title: Yapılandırma başvurusu
description: Bir örneğin ortamından okuduğu her ayarı, varsayılan değeri, ne işe yaradığı ve yönetim alanından değiştirilip değiştirilemediğiyle birlikte arayın.
slug: yapilandirma-basvurusu
section: kendi-orneginizi-calistirin
last_updated: 2026-12-20
---

# Yapılandırma başvurusu

Monica’nın ortamından okuduğu her ayar: ne işe yaradığı, varsayılan değeri ve bir yöneticinin onu yönetim alanından değiştirip değiştiremeyeceği. Bir örneğin başlayabilmesi için gereken ayarlar en başta gelir.

*Kendi sunucusunda barındırılan bir örneği işletenler için.*

## Bir ayar Monica’ya nasıl ulaşır

Monica ayarlarını ortam değişkenlerinden okur. Bir sunucuda bunları, kurulumun kök dizinindeki `.env` adlı bir dosyaya yazarsınız; dosyaya `.env.example` dosyasının bir kopyasıyla başlarsınız. Bir kapsayıcıda ise bunları kapsayıcıya iletirsiniz.

Monica, üretim için kurulduğunda yapılandırmasını derler. Bir sunucuda bir değeri değiştirdikten sonra `php artisan monica:setup --build` komutunu yeniden çalıştırın, ardından ayarlarını yalnızca başlarken bir kez okuyan kuyruk işçilerini yeniden başlatın.

### Yönetim alanı önceliklidir

Bazı ayarlar **Örnek ayarları** ekranından, yani yönetim alanından da değiştirilebilir. Her tablonun **Yönetim alanı** sütunu hangilerinin değiştirilebildiğini söyler. Bunlar için:

- Yönetim alanından kaydedilen bir değer, ortamdaki değerin önüne geçer.
- Ayarı yönetim alanında geri almak kayıtlı değeri kaldırır ve ortamdaki değer yeniden geçerli olur.
- Bir değişiklik web uygulamasına hemen, bir kuyruk işçisine ise bir dakika içinde ulaşır.

@doc(admin.configuration) bu ekranı anlatır.

## Her örneğin ihtiyaç duyduğu ayarlar

| Ayar | Varsayılan | Ne işe yarar |
| --- | --- | --- |
| `APP_KEY` | Yok. **Zorunlu** | Bu örneğin şifreleme anahtarı. Aşağıya bakın. |
| `APP_URL` | `http://localhost`. **Zorunlu** | Bu örneğin herkese açık adresi, mesela `https://monica.example.com`. Monica bağlantılarını bundan oluşturur ve geçiş anahtarları bu adresin ana makinesine bağlıdır. |
| `APP_ENV` | `production` | İnsanların kullandığı bir örnek için `production`. `local` ve `testing` dışında Monica her bağlantıyı `https` ile yazar, bu yüzden bu örneğin HTTPS üzerinden sunulması gerekir. |
| `MONICA_SELF_HOSTED` | `false`. **Zorunlu** | `true` yapın. Bunun ardından hesapların kasa, kişi veya depolama sınırı olmaz, satışa sunulan hiçbir şey olmaz ve yapay zekâ asistanlarının istek sınırı olmaz. Yönetim alanında gösterilir ve oradan değiştirilemez. |
| `DB_CONNECTION` | `sqlite` | Verilerin hangi veritabanında tutulacağı: `sqlite`, `mysql`, `mariadb` veya `pgsql`. Aşağıdaki Veritabanı bölümüne bakın. |
| `APP_TRUSTED_PROXIES` | Yok | **Bir ters vekil sunucunun arkasında zorunludur.** Bu örneğin önündeki vekil sunucuların adresleri veya aralıkları, virgülle ayrılmış olarak; ya da bağlanan herhangi birine güvenmek için `*`. Bu ayar olmadan Monica vekil sunucuyu ziyaretçi sanır ve vekil sunucunun istek hakkında söylediklerini yok sayar. |

### Şifreleme anahtarı

`APP_KEY`, Monica’nın veritabanında şifreli olarak sakladığı her şeyi, başta yönetim alanından kaydedilen her ayar olmak üzere, şifreler ve e-postayla gönderdiği bağlantıları imzalar.

Aşağıdaki iki komuttan biriyle bir tane oluşturun ve `base64:` önekini koruyun:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Örnekteki her sürece aynı anahtarı verin: web uygulamasına, kuyruk işçisine ve zamanlayıcıya.

:::warning
`APP_KEY` anahtarının bir kopyasını sunucunun dışında saklayın. Anahtarı kaybederseniz ya da eskisini aşağıda anlatıldığı gibi saklamadan değiştirirseniz, yönetim alanından kaydedilen ayarlar ve Monica’nın şifrelediği diğer her şey bir daha okunamaz; hiçbir veritabanı yedeği bunları geri getirmez.
:::

Anahtarı değiştirmek için yenisini `APP_KEY` içine, eskisini `APP_PREVIOUS_KEYS` içine koyun. Monica yeni anahtarla şifreler ve eski anahtarın şifrelediklerini okumaya devam eder. `APP_PREVIOUS_KEYS`, virgülle ayrılmış birden fazla anahtar alır.

Geçiş anahtarları, siz ayarlamadıkça `APP_KEY` değerini alan `PASSKEYS_USER_HANDLE_SECRET` ayarına dayanır. `APP_KEY` değerini değiştirmeden önce `PASSKEYS_USER_HANDLE_SECRET` ayarını eski anahtara ayarlayın; böylece insanların daha önce kaydettiği geçiş anahtarları oluşturuldukları gizli değeri korur.

## Uygulama

| Ayar | Varsayılan | Ne işe yarar | Yönetim alanı |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Sayfa başlıklarında ve e-postalarda gösterilen ad. | Hayır |
| `APP_DEBUG` | `false` | Bir hatanın ayrıntısını ekranda gösterir. İnsanların kullandığı bir örnekte `false` bırakın, çünkü bu ayrıntı yapılandırmanızdan parçalar içerir. | Hayır |
| `APP_LOCALE` | `en` | Okuyucunun hangi dili istediği belli olmadığında kullanılan dil. | Hayır |
| `APP_FALLBACK_LOCALE` | `en` | Çevirisi olmayan bir cümle için kullanılan dil. | Hayır |
| `APP_TRUSTED_HOSTS` | Yok | `APP_URL` adresinin ana makinesi ve alt alan adları dışında bu örneğin yanıt verdiği ana makineleri adlandıran, virgülle ayrılmış düzenli ifadeler. Ayarlandığında başka her ana makine için gelen istek reddedilir. | Hayır |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Örnek Cloudflare üzerinden sunulduğunda `true` yapın. Bunun ardından Cloudflare’in adres aralıkları `APP_TRUSTED_PROXIES` ayarının yanında güvenilir sayılır. İkisinden birini değiştirdikten sonra `php artisan cloudflare:reload` komutunu çalıştırın. | Hayır |
| `APP_PREVIOUS_KEYS` | Yok | `APP_KEY` ayarının önceki değerleri, virgülle ayrılmış. | Hayır |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down` komutunun durumunun tutulduğu yer. | Hayır |
| `MONICA_INSTANCE` | `APP_URL` adresinin ana makinesi | `/api/status` adresinde bildirilen örnek adı. | Hayır |
| `MONICA_VERSION` | Kurulu sürüm | `/api/status` adresinde bildirilen sürüm. Ayarlamadan bırakın. | Hayır |
| `MONICA_COMMIT` | Kurulu olan commit | `monica:setup`’ın referans verilerinin yeniden yüklenmesi gerekip gerekmediğine karar vermek için karşılaştırdığı commit. Ayarlamadan bırakın. | Hayır |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Örneğinizin kullanım koşullarının bulunduğu yer. | Hayır |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Örneğinizin gizlilik politikasının bulunduğu yer. | Hayır |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Bu rehberin üst çubuğunun bağlantı verdiği herkese açık site. | Hayır |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Arama motorlarının herkesin okuyabildiği sayfaları, yani bu rehberi, geliştirici belgelerini ve pazarı listeleyip listeleyemeyeceği. Bu ayar ne derse desin diğer her sayfa dışarıda bırakılır. | Hayır |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Yok | Bir paylaşım bağlantısının ziyaretlerinin kaç gün saklanacağı. Boş bırakılırsa her ziyaret saklanır. | Hayır |
| `MONICA_SUPPORT_ENABLED` | `false` | İnsanların Monica’nın içinden yöneticilere yazıp yazamayacağı. | Hayır |
| `MONICA_CHANGELOG_ENABLED` | `false` | Yenilikler’in oyları ve yorumlarıyla birlikte örnekte gösterilip gösterilmeyeceği. | Evet |

## Veritabanı

| Ayar | Varsayılan | Ne işe yarar |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` veya `pgsql`. |
| `DB_DATABASE` | SQLite için `database/database.sqlite`, aksi halde `laravel` | SQLite dosyasının yolu veya veritabanının adı. |
| `DB_HOST` | `127.0.0.1` | Veritabanı sunucusunun ana makinesi. |
| `DB_PORT` | `3306`, PostgreSQL için `5432` | Veritabanı sunucusunun bağlantı noktası. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, boş | Monica’nın bağlandığı hesap. |
| `DB_URL` | Yok | Yukarıdaki ayarlar yerine, bağlantının tamamı tek bir adres olarak. |
| `DB_SOCKET` | Yok | MySQL ve MariaDB için bir Unix soketi. |
| `DB_CHARSET`, `DB_COLLATION` | MySQL ve MariaDB için `utf8mb4` ve `utf8mb4_unicode_ci`, PostgreSQL için `utf8` | Bağlantının karakter kümesi ve harmanlaması. |
| `MYSQL_ATTR_SSL_CA` | Yok | MySQL veya MariaDB’ye TLS üzerinden ulaşmak için sertifika yetkilisi dosyası. |
| `DB_SSLMODE` | `prefer` | PostgreSQL’in TLS’yi nasıl kullandığı. |
| `DB_FOREIGN_KEYS` | `true` | SQLite’ın yabancı anahtarları uygulayıp uygulamayacağı. Açık bırakın. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Bir akıllı listenin arkasındaki sorgunun MySQL, MariaDB veya PostgreSQL üzerinde vazgeçilmeden önce ne kadar süre çalışabileceği. SQLite’ta böyle bir sınır yoktur. |

Bunların hiçbiri yönetim alanından değiştirilemez.

## Oturumlar ve önbellek

| Ayar | Varsayılan | Ne işe yarar |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Oturumların tutulduğu yer: `database`, `file`, `redis` veya `memcached`. |
| `SESSION_LIFETIME` | `120` | Bir oturumun etkinlik olmadan kaç dakika sürdüğü. |
| `SESSION_ENCRYPT` | `false` | Bir oturumun içeriğinin tutulduğu yerde şifrelenip şifrelenmeyeceği. |
| `SESSION_DOMAIN` | Yok | Yalnızca oturum çerezini alt alan adlarıyla paylaşmak için gerekir. |
| `SESSION_SECURE_COOKIE` | Yok | Oturum çerezini yalnızca HTTPS üzerinden göndermek için `true` yapın. |
| `SESSION_COOKIE` | Uygulamanın adı ve ardından `-session` | Oturum çerezinin adı. |
| `CACHE_STORE` | `database` | Önbelleğin tutulduğu yer: `database`, `file`, `redis`, `memcached` veya `dynamodb`. |
| `CACHE_PREFIX` | `APP_NAME` ayarından oluşturulur | Yalnızca birden fazla uygulama tek bir önbelleği paylaştığında gerekir. |
| `PENNANT_STORE` | `database` | Bayrakların durumunun tutulduğu yer. Olduğu gibi bırakın. |
| `REDIS_CLIENT` | `phpredis` | Monica’nın Redis’e ulaşırken kullandığı PHP uzantısı. Olduğu gibi bırakın. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Önbellek, oturumlar veya kuyruk Redis kullandığında Redis sunucusu. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Yok | Monica’nın Redis’e bağlandığı hesap. |
| `REDIS_URL` | Yok | Redis bağlantısının tamamı tek bir adres olarak. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Yok | Redis önbelleğinin değerlerini nasıl depoladığı: `php`, `igbinary`, `msgpack` veya `json`, ardından `lzf`, `zstd` veya `lz4`. PHP Redis eklentisi seçtiğiniz seçenekle derlenmiş olmalıdır. Herhangi birini değiştirdikten sonra `php artisan cache:clear` komutunu çalıştırın. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Önbellek veya oturumlar Memcached kullandığında Memcached sunucusu. |

Bunların hiçbiri yönetim alanından değiştirilemez.

## Arka plan işleri

| Ayar | Varsayılan | Ne işe yarar |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Arka plan işlerinin beklediği yer: `database`, `redis`, `sqs` veya `sync`. `sync` ile hiçbir şey beklemez: iş, onu isteyen istek sırasında yapılır ve kuyruk işçisi gerekmez. `.env.example` ve yayımlanan kapsayıcı imajı ikisi de `sync` ayarlar. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica’nın işlerini gönderdiği üç önceliğin her birinin arkasındaki kuyruğun adı. Bir adı, kuyruğu boşken değiştirin, ardından işçileri yeniden başlatın. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Başarısız olan işlerin kaydedildiği yer. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Ana veritabanı, `jobs`, `default`, `90` | `database` kuyruğu: bağlantısı, tablosu, varsayılan kuyruğu ve bitmeyen bir işin yeniden denenmeden önce kaç saniye geçtiği. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` kuyruğu için aynıları. |

Bunların hiçbiri yönetim alanından değiştirilemez.

## E-posta

| Ayar | Varsayılan | Ne işe yarar | Yönetim alanı |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | E-postayı neyin taşıdığı: `smtp`, `resend`, `sendmail` veya `ses`. `log` hiçbir şey göndermez ve her e-postayı günlüğe yazar. | Evet |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP sunucusu. | Evet |
| `MAIL_SCHEME` | Yok | SMTP bağlantısının şeması, mesela `smtps`. | Evet |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Yok | SMTP sunucusunun hesabı; e-posta sağlayıcınızdan alınır. | Evet |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME` değeri | E-postanın gönderildiği adres ve ad. | Evet |
| `RESEND_API_KEY` | Yok | `MAIL_MAILER` değeri `resend` olduğunda Resend hesabınızın anahtarı; kontrol panelinden alınır. | Evet |
| `RESEND_WEBHOOK_SECRET` | Yok | Resend web kancasının imza gizli değeri; kontrol panelinden alınır. Bu olmadan Resend’in gönderdiği teslim raporları yok sayılır. | Evet |
| `MAIL_URL` | Yok | SMTP bağlantısının tamamı tek bir adres olarak. | Hayır |
| `MAIL_EHLO_DOMAIN` | `APP_URL` adresinin ana makinesi | Monica’nın SMTP sunucusuna kendini tanıttığı ad. | Hayır |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` e-posta göndericisinin komutu. | Hayır |
| `MAIL_LOG_CHANNEL` | Yok | `log` e-posta göndericisinin yazdığı günlük kanalı. | Hayır |

`ses` e-posta göndericisi, Dosyalar bölümünde listelenen `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` ve `AWS_DEFAULT_REGION` ayarlarını kullanır.

## Dosyalar

| Ayar | Varsayılan | Ne işe yarar | Yönetim alanı |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Yüklenen dosyaların tutulduğu yer: kurulumun `storage/app/private` klasörü için `local`, bir kova için `s3`. | Hayır |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Yok | Kovanın kimlik bilgileri; depolama sağlayıcınızdan alınır. | Hayır |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Yok | Kova ve bölgesi. | Hayır |
| `AWS_ENDPOINT` | Yok | S3 ile uyumlu olan ve Amazon’a ait olmayan bir depolama hizmetinin adresi. | Hayır |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO gibi hizmetler için `true` yapın. | Hayır |
| `AWS_URL` | Yok | Uç noktadan farklı olduğunda kovanın herkese açık adresi. | Hayır |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Tek bir yüklemenin en büyük boyutu. PHP yapılandırmasındaki `upload_max_filesize` ve `post_max_size` değerlerinin altında tutun. | Evet |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Yok | Bir resim alanına eklenen JPEG, PNG veya WebP fotoğrafının koruyabileceği en uzun kenar, piksel olarak. Daha büyük olan küçültülür ve EXIF verileri olmadan WebP olarak kaydedilir, özgün dosya saklanmaz. Boş bırakılırsa her fotoğraf yüklendiği gibi kalır. | Hayır |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Hiçbir şeyin işaret etmediği bir dosyanın kaldırılmadan önce kaç gün saklanacağı. Silinen bir kaydın çöp kutusunda beklediği gün sayısı olan 30’da veya daha yukarıda tutun. | Evet |

## Oturum açma

| Ayar | Varsayılan | Ne işe yarar | Yönetim alanı |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Birinin hesap oluşturup oluşturamayacağı. Zaten hesabı olanlar etkilenmez. | Evet |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Kayıt kapalıyken bir ziyaretçinin bir hesap beklemek için e-posta adresini bırakıp bırakamayacağı. Bir yönetici onu yönetim alanındaki **Bekleme listesi** bölümünden kabul eder. | Evet |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Birinin kendisine e-postayla gönderilen bir bağlantıyla oturum açıp açamayacağı. | Evet |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Bir oturum açma bağlantısının ne kadar süre çalıştığı. | Evet |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | “Beni hatırla” kutusunu işaretleyen birinin ne kadar süre oturumu açık kaldığı. | Evet |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Hassas bir değişiklik yeniden istemeden önce kimlik doğrulamasının kaç saniye geçerli kaldığı. | Hayır |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile’ın herkese açık formlardan robotları uzak tutup tutmayacağı. | Hayır |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Yok | Turnstile bileşeninizin anahtarları; Cloudflare kontrol panelinden alınır. | Hayır |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` değeri | Geçiş anahtarlarının dayandığı bir gizli değer. `APP_KEY` değerini değiştirmeden önce yukarıdaki şifreleme anahtarı bölümüne bakın. | Hayır |

### Dış bir sağlayıcı üzerinden oturum açma

Bir sağlayıcı, tüm ayarları doldurulduğunda sunulur. İstemci kimliğini ve gizli değeri sağlayıcının kendi konsolunda oluşturun ve orada dönüş adresi olarak, örneğinizin adresinin altında `/sso/{name}/callback` yolunu kaydedin. Bu ayarların hepsi yönetim alanından değiştirilebilir.

| Sağlayıcı | `{name}` | Ayarlar |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` ve `ENTRA_TENANT` (varsayılan `common`, her Microsoft hesabını kabul eder) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` ve özel bir yetkilendirme sunucusu için `OKTA_AUTH_SERVER` |
| Diğer herhangi bir OpenID Connect sağlayıcısı | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (düğmedeki ad), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` veya anahtar yerine `APPLE_CLIENT_SECRET` |

Apple, yayımlanan kapsayıcı imajında bulunmayan `socialiteproviders/apple` paketine ihtiyaç duyar. Bu paket olmadan Apple sunulmaz.

Her sağlayıcı ayrıca nadiren ayarlamanız gereken ve yönetim alanının değiştiremediği bir dönüş adresi okur: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Hatırlatıcılar ve bildirimler

| Ayar | Varsayılan | Ne işe yarar | Yönetim alanı |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | Hatırlatıcıların tarihlerinin ne kadar önceden hazırlandığı. | Evet |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Reddedilen bir bildirimin kaç kez denendiği. | Evet |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Kaç başarısızlığın bir kanalı kapattığı. | Evet |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Bir bildirimin ne kadar süre saklandığı. | Evet |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Bir telefon numarasını doğrulayan kodun ne kadar süre çalıştığı. | Hayır |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Bir kodun kaç deneme hakkı tanıdığı. | Hayır |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Bir kodun kaç kez gönderildiği. | Hayır |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Birinin kodu yeniden istemeden önce ne kadar beklediği. | Hayır |
| `TELEGRAM_BOT_TOKEN` | Yok | Örneğinizin Telegram botunun belirteci; BotFather’dan alınır. | Evet |
| `TELEGRAM_BOT_URL` | Yok | Botun herkese açık adresi, mesela `https://t.me/YourBot`. | Evet |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Yok | Bir çağrının gerçekten Telegram’dan geldiğini kanıtlayan gizli değer. `openssl rand -hex 32` ile oluşturun. | Evet |
| `VONAGE_KEY`, `VONAGE_SECRET` | Yok | Kısa mesajlar için Vonage hesabınızın kimlik bilgileri. Gönderilenlerin ücretini örneği işleten öder. | Evet |
| `VONAGE_SMS_FROM` | Yok | Alıcının gördüğü gönderen. Bazı ülkeler gerçek bir numara olmayan her şeyi reddeder. | Evet |

Telegram için `laravel-notification-channels/telegram` paketi, kısa mesajlar için ise `laravel/vonage-notification-channel` paketi gerekir. Yayımlanan kapsayıcı imajı ikisini de içermez. Paketi olmayan bir kanal listelenir ve kullanılamadığını söyler.

## API, asistanlar ve telefonlar

| Ayar | Varsayılan | Ne işe yarar | Yönetim alanı |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Çağıran bir şey istemediğinde bir API listesinin tek sayfasında kaç öğe bulunduğu. | Evet |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Çağıranın isteyebileceği en büyük sayfa. | Evet |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Kişi özetleri listesi için aynı iki sayı. | Hayır |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Entegrasyon etkinliğinin kaç gün saklandığı: API anahtarlarının, bağlı uygulamaların ve yapay zekâ asistanlarının yaptığı her istek. Bu ayarlanmadığında daha eski `MONICA_MCP_CALL_RETENTION_IN_DAYS` ayarı hâlâ okunur. | Hayır |
| `LARAVELSABRE_ENABLED` | `true` | Telefonların ve diğer uygulamaların CardDAV ve CalDAV üzerinden eşitlenip eşitlenemeyeceği. | Hayır |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Yok | Bu örneğin kabul ettiği her mobil uygulamanın en eski sürümü, mesela `1.2.0`. Boş bırakmak her sürümü kabul eder. | Hayır |

Bağlı asistanların belirteçlerini imzalayan anahtarlar iki dosyadır: `storage/oauth-private.key` ve `storage/oauth-public.key`. `php artisan monica:setup` bunlar eksik olduğunda onları oluşturur. Bunları ortam üzerinden sağlamak için `PASSPORT_PRIVATE_KEY` ve `PASSPORT_PUBLIC_KEY` ayarlayın.

## Arama

| Ayar | Varsayılan | Ne işe yarar |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Arama motoru: `database`, `meilisearch`, `typesense`, `algolia` veya aramayı kapatmak için `null`. `database` başka hiçbir şeye ihtiyaç duymaz ve yazım hatalarını hoş görmez. |
| `SCOUT_PREFIX` | Yok | Birden fazla örnek tek bir motoru paylaştığında dizinlerin adları için bir önek. |
| `SCOUT_QUEUE` | `true` | Kayıtların arka planda dizinlenip dizinlenmeyeceği. |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` değeri | Dizinlemenin kullandığı kuyruk bağlantısı. |
| `FULL_TEXT_INDEX` | `true` | `database` motorunun MySQL, MariaDB ve PostgreSQL’in tam metin dizinlerini kullanıp kullanmayacağı. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, yok | Meilisearch sunucusu ve anahtarı. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, bir yer tutucu | Typesense sunucusu ve anahtarı. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Yok | Algolia uygulamanızın tanımlayıcıları. |

Bir motor seçtikten sonra `php artisan monica:rebuild-search-index` komutunu çalıştırın. Meilisearch, Typesense ve Algolia’nın her biri bir istemci paketi gerektirir ve yayımlanan kapsayıcı imajı bunların hiçbirini içermez. Bu ayarların hiçbiri yönetim alanından değiştirilemez.

## Günlükler ve hata raporları

| Ayar | Varsayılan | Ne işe yarar |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Günlüklerin gittiği yer: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` veya `null`. Yayımlanan kapsayıcı imajı `stderr` ayarlar. |
| `LOG_STACK` | `single` | `stack` kanalının yazdığı kanallar, virgülle ayrılmış. |
| `LOG_LEVEL` | `debug` | Saklanan en az ciddi ileti. `warning` veya `error` dosyaları küçük tutar. |
| `LOG_DAILY_DAYS` | `14` | `daily` kanalının kaç gün sakladığı. |
| `SENTRY_LARAVEL_DSN` | Yok | Sentry projenizin adresi. Ayarlandığında hatalar oraya gönderilir. Bu boş olduğunda `SENTRY_DSN` okunur. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Yok | Bir hata raporunun taşıdığı ortam ve sürüm. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Gönderilen hataların payı. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Yok | İzlenen ve profillenen isteklerin payı. Bunlar boşken hiçbir şey izlenmez. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, yok | Laravel Nightwatch’ın örneği izleyip izlemeyeceği ve Nightwatch hesabınızın belirteci. Açıkken uygulamanın yanında `php artisan nightwatch:agent` komutunu çalıştırın. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch’ın izlediği isteklerin payı. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Bir formun taşıdığı şeyin bir izde saklanıp saklanmayacağı. Kapalı bırakın: Monica’ya gönderilen bir form birinin adres defteridir. |

Bunların hiçbiri yönetim alanından değiştirilemez.

## Yalnızca monicahq.com için ayarlar

Bu ayarlar monicahq.com’un neyi sattığını belirler. Kendi sunucusunda barındırılan bir örnek sınırları yok sayar ve satışa hiçbir şey sunmaz; bu yüzden bunları ayarlamadan bırakın.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Dört sınır ve `CASHIER_CURRENCY`, yönetim alanının **Örnek ayarları** ekranında görünür.

## Yalnızca geliştirme için ayarlar

Bunlar Monica’nın kendisi üzerinde çalışan kişiler için vardır. İnsanların kullandığı bir örnekte bunları ayarlamadan bırakın.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope varsayılan olarak kapalı olan bir hata ayıklama aracıdır: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Olduğu gibi bırakabileceğiniz ayarlar

Monica bunları da okur. Her biri yukarıda adı geçen bir hizmeti ayarlar ya da altyapının bir parçasını bağlar ve varsayılan değeri bir örneğe uygundur. Monica’nın okuduğu her ad bu sayfada bulunsun diye listelenmişlerdir. Her birinin ne yaptığını depodaki `config/` altındaki dosyalar söyler.

- **Kimlik doğrulama.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Oturumlar.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Önbellek.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Diğer e-posta hizmetleri**, Monica’nın kurmadığı bir paket gerektirir. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Diğer kuyruklar.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, Monica’nın desteklemediği bir veritabanı. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, `main-octane-frankenphp` imajı için. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **MCP uygulamaları.** `OPENAI_APPS_CHALLENGE_TOKEN`, OpenAI’nin MCP sunucusunun alan adını doğrulamak için verdiği belirteç. Bir uygulama yayımlamıyorsanız boş bırakın.
- **Günlükler.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Arama.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Kısa mesajlar.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
