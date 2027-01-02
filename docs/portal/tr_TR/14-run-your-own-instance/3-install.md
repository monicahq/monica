---
id: hosting.install
title: Monica’yı kurun
description: Yayımlanan imajdan Docker Compose ile ya da yönettiğiniz bir sunucuda kaynak koddan bir Monica örneği kurun, ardından ilk hesabı oluşturun.
slug: monicayi-kurun
section: kendi-orneginizi-calistirin
last_updated: 2026-12-27
---

# Monica’yı kurun

Bu sayfa sizi boş bir sunucudan oturum açabileceğiniz bir örneğe götürür. Oraya varmanın üç yolunu gösterir: Docker Compose ile, projenin yayımladığı imajdan; kaynak koddan, kendi kurduğunuz bir sunucuda; ya da bir barındırma sağlayıcısı üzerinden.

*Kendi sunucusunda barındırılan bir örneği işletenler için.*

## Bir kurulum yolu seçin

Hepsi size aynı Monica’yı verir. Aralarındaki fark, neyle sizin ilgilenmeniz gerektiğidir.

- **Docker Compose.** İmaj PHP’yi, web sunucusunu ve Monica’nın kendisini taşır. İki dosya yazar ve dört kapsayıcı başlatırsınız. Sunucunuzda Docker zaten çalışıyorsa ya da PHP’yi kendiniz kurmak istemiyorsanız bunu seçin.
- **Kaynak koddan.** PHP’yi, bir web sunucusunu ve bir veritabanını kurar, ardından kodu alıp derlersiniz. Sunucuda zaten PHP uygulamaları çalıştırıyorsanız ve Monica’yı onların yanında istiyorsanız bunu seçin.
- **Bir barındırma sağlayıcısından.** Bazı sağlayıcılar hazır bir Monica dağıtımı sunar. Dosyaları kendiniz yazmazsınız, ama bu kurulumu Monica ekibi değil sağlayıcı sürdürür. Bunu sunan sağlayıcılar:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica), Docker Compose sürümünü veritabanı, kuyruk işçisi ve zamanlayıcısıyla çalıştırır ve size özel bir HTTPS adresi verir.
  - [Pethost](https://pethost.dev/templates/monica/), Monica’yı PostgreSQL, bir kuyruk işçisi ve bir zamanlayıcıyla çalıştırır. Örnek başlamadan önce yönetici hesabınızı oluşturur ve herkese açık kaydı kapalı tutar.

## Başlamadan önce

Hangi yolu seçerseniz seçin üç şeye ihtiyacınız var.

- **HTTPS üzerinden sunulan bir adres.** Monica her bağlantısını `https` ile yazar ve geçiş anahtarları yalnızca güvenli bir adreste çalışır. Bu sayfa `https://monica.example.com` adresini kullanır. Gördüğünüz her yerde kendi adresinizi kullanın.
- **O adres için HTTPS yanıtı veren bir şey.** Docker Compose ile bu, kapsayıcının önündeki bir ters vekil sunucudur. Kaynak koddan kurulumda bu, sertifikalı web sunucunuzdur.
- **Bir şifreleme anahtarı.** Monica sakladığı şeylerin bir kısmını onunla şifreler. Şimdi bir tane oluşturun ve saklayın:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Anahtarın bir kopyasını sunucunun dışında saklayın. Anahtarı kaybederseniz Monica’nın şifrelediği şeyler bir daha okunamaz ve hiçbir veritabanı yedeği onları geri getirmez. @doc(hosting.configuration) anahtarın neyi koruduğunu anlatır.
:::

## Docker Compose ile kurun

Sunucuda Compose eklentisiyle birlikte Docker gerekir. Proje imajını GitHub kapsayıcı kayıt defterinde `ghcr.io/monicahq/monica` olarak yayımlar. Bu sayfa `main-apache` etiketini kullanır; bu etiket Monica’nın güncel sürümünü Apache web sunucusuyla birlikte taşır.

Örnek, tek bir dosyada tanımlanan dört kapsayıcıdan oluşur:

- `app` tarayıcıya yanıt verir. Başladığında veritabanını da güncel hâle getirir.
- `queue` e-posta göndermek gibi arka plan işlerini yapar.
- `cron` hatırlatıcılar gibi belirli zamanlarda çalışan işleri başlatır.
- `database` bir MySQL sunucusudur.

İlk üçü aynı imajı çalıştırır ve aynı ayarları, her şeyden önce anahtarı almak zorundadır. Aşağıdaki dosyalar bunu sağlar.

::::steps
:::step title="Bir klasör oluşturun"
Sunucuda örnek için bir klasör oluşturun ve ondan çalışın.

```
mkdir monica
cd monica
```
:::

:::step title="Ayarları yazın"
O klasörde `.env` adlı bir dosya oluşturun. Kendi anahtarınızı, adresinizi ve veritabanı parolanızı içine koyun. Harf ve rakamlardan oluşan uzun bir parola seçin.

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

:::step title="Compose dosyasını yazın"
Yanına `compose.yaml` adlı bir dosya oluşturun.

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

:::step title="Örneği başlatın"
Kapsayıcıları başlatın, ardından ilkinin veritabanını hazırlamasını izleyin.

```
docker compose up -d
docker compose logs -f app
```

İlk başlatma bir iki dakika sürer. Günlük Apache’nin başladığını gösterdiğinde günlükten çıkmak için Ctrl+C tuşlarına basın. Kapsayıcılar çalışmaya devam eder.
:::

:::step title="Önüne HTTPS koyun"
`app` kapsayıcısı sunucunun 8080 numaralı bağlantı noktasını dinler, yalnızca sunucunun kendisi için. Ters vekil sunucunuzu ona yönlendirin. Sertifikayı kendisi alan Caddy ile yapılandırmanın tamamı şudur:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

`https://monica.example.com` adresini açın. Monica’nın oturum açma ekranını görmelisiniz.

### İki dosyanın belirlediği şeyler

- **`MONICA_SELF_HOSTED=true`**, kasa, kişi ve depolama sınırlarını kaldırır. Bu olmadan monicahq.com’daki ücretsiz planın sınırları her hesap için geçerli olur.
- **`APP_TRUSTED_PROXIES=*`**, Monica’ya ters vekil sunucunun her istek hakkında söylediğine inanmasını söyler. Bu burada güvenlidir, çünkü bağlantı noktası yalnızca sunucuya açıktır; yani kapsayıcıya yalnızca sizin vekil sunucunuz ulaşabilir. Bağlantı noktasını daha geniş açarsanız bunun yerine vekil sunucunuzun adresini verin.
- **`QUEUE_CONNECTION=database`**, arka plan işlerini `queue` kapsayıcısına devreder. İmaj tek başına bu işi, insanlar ekranlarında beklerken yapardı.
- **`storage` birimi**, insanların eklediği dosyaları ve Monica’nın kendisi için oluşturduğu anahtarları tutar. `database` birimi diğer her şeyi tutar. İkisinden birini kaldırmak veriyi yok eder.

:::warning
`docker compose down` verilerinizi korur. `docker compose down --volumes` her iki birimi de siler ve onlarla birlikte örnekteki her hesabı.
:::

`.env` dosyasında bir ayarı değiştirdiğinizde `docker compose up -d` komutunu yeniden çalıştırın. Compose, kapsayıcıları yeni değerlerle yeniden oluşturur.

Bir yöneticiyi adlandıran komut gibi bir Monica komutunu çalıştırmak için onu `app` kapsayıcısında çalıştırın:

```
docker compose exec app php artisan monica:list-flags
```

### Monica depolama alanına yazamıyorsa

Monica, kapsayıcının içinde `www-data` kullanıcısı olarak çalışır. 16 Aralık 2026’dan önce yayımlanan imajlar başka bir kullanıcı kullanıyordu ve `storage` birimindeki dosyalar hâlâ o kullanıcıya aittir. Böyle bir imajdan güncelleme yaptıktan sonra `app` kapsayıcısı tekrar tekrar yeniden başlar ve günlüğünde Monica’nın depolama alanına yazamadığı belirtilir.

Dosyaları yeni kullanıcıya verin, ardından Monica’yı yeniden başlatın:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Bu, dosyaların içeriğini değil, sahibini değiştirir. Daha eski bir imajla alınmış bir birim yedeğini geri yükledikten sonra da aynısını yapın.

### Monica’yı FrankenPHP ile yüklü tutun

`main-apache` imajı Monica’yı her istekte yeniden başlatır. Proje ayrıca `main-octane-frankenphp` imajını yayımlar; bu imaj Monica’yı bir kez başlatır, bellekte tutar ve her isteğe oradan yanıt verir. Sunucuyu bu tekrarlanan işten kurtarmak istiyorsanız bunu seçin. Değiştirmek için bir nedeniniz yoksa `main-apache` ile kalın: ikisi de aynı Monica’yı çalıştırır.

Bu imaj yalnızca tarayıcıya yanıt verir, başka bir şeye vermez. `queue` ve `cron` kapsayıcıları `main-apache` imajını korur. `compose.yaml` içinde yeni imajı `app` kapsayıcısına verin, diğer ikisinde eski imajı belirtin:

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

Yalnızca `image` satırlarını değiştirin, dosyanın geri kalanına dokunmayın. Ardından `docker compose up -d` komutunu çalıştırın. Verileriniz olduğu yerde kalır, eski satırları geri koyarak önceki duruma dönebilirsiniz.

## Kaynak koddan kurun

### Sunucunun ihtiyaç duyduğu şeyler

| Yazılım | Sürüm | Ne işe yarar |
| --- | --- | --- |
| PHP | 8.4 veya üstü, PHP-FPM ile | Monica’yı çalıştırır |
| Composer | 2 | PHP paketlerini kurar |
| Bun | `package.json` içinde `packageManager` altında adı geçen sürüm | Stilleri ve betikleri bir kez derler |
| Git | Yakın tarihli herhangi bir sürüm | Kodu alır |
| Bir web sunucusu | nginx, Apache veya Caddy | HTTPS yanıtı verir ve istekleri PHP’ye iletir |
| Bir veritabanı | SQLite, MySQL, MariaDB veya PostgreSQL | İnsanların kaydettiği her şeyi tutar |

PHP’nin ayrıca uzantılara ihtiyacı vardır; bunların arasında `bcmath`, `curl`, `intl`, `mbstring` ve `sodium` bulunur. Bu listeyi elle denetlemeniz gerekmez: aşağıdaki adımlarda bir komut eksik olanları söyler. Composer, yayımlanan imajın taşıdığı diğer üçünü denetlemez, bu yüzden onları da kurun: `gd`, `zip` ve veritabanınızın PDO sürücüsü (`pdo_sqlite`, `pdo_mysql` veya `pdo_pgsql`). `php -m` komutu PHP’nizde nelerin bulunduğunu listeler.

Adımlar Monica’yı `/var/www/monica` içine kurar ve web sunucusunun `www-data` kullanıcısı olarak çalıştığını varsayar. İkisini de sunucunuza göre uyarlayın.

::::steps
:::step title="Kodu alın"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="PHP paketlerini kurun"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

İlk komut PHP’nizde nelerin eksik olduğunu listeler. Eksik uzantıları kurun, ardından ikincisini çalıştırın.
:::

:::step title="Ayarları yazın"
Örnek dosyayı kopyalayın, ardından `.env` dosyasını bir düzenleyicide açın.

```
cp .env.example .env
```

Şu satırları değiştirin:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

`MONICA_SELF_HOSTED=true` satırını örnek dosyadaki hâliyle bırakın. Kasa, kişi ve depolama sınırlarını kaldırır.

Örnek dosya, veritabanı sunucusu gerektirmeyen SQLite’ı kullanır. MySQL, MariaDB veya PostgreSQL kullanmak için `DB_CONNECTION` ayarını yapın ve altındaki `DB_` satırlarını doldurun. @doc(hosting.configuration) her ayarı listeler.
:::

:::step title="Stilleri ve betikleri derleyin"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Veritabanını ve uygulamayı hazırlayın"
Kurulum komutunun iki yarısını bu sırayla çalıştırın.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

İlki depolama klasörünü bağlar, yapay zekâ asistanlarının belirteçlerini imzalayan anahtarları oluşturur ve yapılandırmayı derler. İkincisi tabloları oluşturur ve pazarın kategorileri gibi başvuru verilerini doldurur. İkisi de henüz başlamakta olan bir veritabanını en fazla bir dakika bekler ve dosya yoksa SQLite dosyasını oluşturur.
:::

:::step title="Dosyaları web sunucusuna verin"
Web sunucusu iki klasöre ve SQLite kullanıyorsanız veritabanı klasörüne yazabilmelidir.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Bundan sonra her `php artisan` komutunu o kullanıcı olarak, önüne `sudo -u www-data` koyarak çalıştırın. Başka bir kullanıcıyla çalıştırılan bir komut, web sunucusunun yazamayacağı dosyalar bırakır.
:::
::::

:::note
Monica yapılandırmasını derler. `.env` dosyasını her düzenlediğinizde `sudo -u www-data php artisan monica:setup --build --force` komutunu yeniden çalıştırın, ardından kuyruk işçisini yeniden başlatın.
:::

### Web sunucusunu Monica’ya yönlendirin

Web sunucusu `public` klasörünü ve yalnızca onu sunmalı, dosya olmayan her isteği `index.php` dosyasına göndermelidir. PHP-FPM ile nginx için bir site şöyle görünür:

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

PHP-FPM soketinin yolu sisteminize bağlıdır. nginx ve PHP varsayılan olarak yalnızca küçük yüklemeleri kabul eder; bu yüzden nginx’te `client_max_body_size` değerini, PHP’de ise `upload_max_filesize` ve `post_max_size` değerlerini insanların ekleyeceği dosyaların boyutuna çıkarın. Ardından, örneğin Certbot ile bir sertifika ekleyin ki adres HTTPS üzerinden yanıt versin.

:::warning
Web sunucusunu asla `/var/www/monica` klasörünün kendisine yönlendirmeyin. Bu klasör, anahtarınızı ve parolalarınızı içeren `.env` dosyasını tutar ve web sunucusu onu isteyen herkese verir.
:::

### Arka plan işlerini çalışır durumda tutun

İki şey web sunucusunun yanında çalışmalıdır. Onlar olmadan hiçbir e-posta çıkmaz ve hiçbir hatırlatıcı gönderilmez.

**Kuyruk işçisi** hiç durmayan bir süreçtir. Sisteminizin onu ayakta tutmasına izin verin. systemd ile `/etc/systemd/system/monica-queue.service` dosyasını oluşturun:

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

Ardından onu şimdi ve her açılışta başlatın:

```
systemctl enable --now monica-queue
```

**Zamanlayıcı**, cron’un her dakika çalıştırdığı bir komuttur. `crontab -u www-data -e` ile web sunucusu kullanıcısının crontab’ını açın ve şu satırı ekleyin:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

`https://monica.example.com` adresini açın. Monica’nın oturum açma ekranını görmelisiniz.

## Kurulumdan sonra

Barındırma sağlayıcınız yönetici hesabınızı zaten oluşturduysa kurulum sırasında seçtiğiniz e-posta adresi ve parolayla oturum açın. Aşağıdaki üç adımı atlayın.

Henüz kimsenin hesabı yoksa ilk yöneticiyi oluşturmak için şu adımları izleyin.

::::steps
:::step title="Hesabınızı oluşturun"
Örneğinizi bir tarayıcıda açın ve kaydolun. @doc(start.create-account) size bunu adım adım gösterir.
:::

:::step title="E-posta adresinizi doğrulayın"
Monica adresinizi doğrulamanız için size bir bağlantı e-postalar. Yeni bir örnek e-posta göndermez: her birini günlüğüne yazar. Bağlantıyı orada okuyun ve kaydolduğunuz tarayıcıda açın.

Docker Compose ile:

```
docker compose logs queue app
```

Kaynak koddan kurulumda günlük `storage/logs/laravel.log` dosyasıdır. `Confirm my email address:` ile başlayan satırı arayın. Onu kuyruk işçisi yazar, bu yüzden yalnızca işçi çalıştığında görünür.
:::

:::step title="Kendinizi yönetici yapın"
@doc(admin.first-administrator) sayfasını izleyin. Docker Compose ile verdiği komutun önüne `docker compose exec app` koyun.
:::
::::

Monica’yı kendiniz kurduğunuzda bu varsayılanlar geçerlidir. Barındırma sağlayıcınız bunları değiştirebilir.

- **Ona ulaşan herkes kaydolabilir.** Kayıt varsayılan olarak açıktır. Bir yönetici bunu yönetim alanından kapatır: bkz. @doc(admin.configuration).
- **`MAIL_MAILER` ve onunla birlikte gelen ayarları yapana kadar e-posta göndermez.** @doc(hosting.configuration) sayfasının E-posta bölümü bunları listeler.
- **Bazı özellikler kapalıdır.** Hâlâ geliştirilmekte olanlar bayrakların arkasındadır ve yeni bir örnekte biri dışındaki her bayrak kapalıdır. @doc(admin.flags) onları nasıl açacağınızı gösterir.

## Sonraki adımlar

- Yönetim alanını açmak için @doc(admin.first-administrator).
- Her ayar ve varsayılan değeri için @doc(hosting.configuration).
- Hâlâ geliştirilmekte olan özellikleri açmak için @doc(admin.flags).

## Bir sürüm arşivini doğrulayın

GitHub’daki her sürüm bir arşiv ve iki envanter içerir. `monica-v1.2.3.tar.bz2` uygulamanın kendisidir. `monica-v1.2.3.php.cdx.json` ve `monica-v1.2.3.js.cdx.json` uygulamaya giren PHP paketlerini ve JavaScript paketlerini, sürümleri ve lisanslarıyla birlikte listeler. İki envanter de güvenlik araçlarının okuyabildiği CycloneDX biçimindedir.

Arşivin arkasında GitHub’ın imzaladığı bir bildirim vardır. Bildirim, dosyayı hangi deponun ve hangi iş akışının ürettiğini söyler. Böylece gerçek bir sürümü, birinin değiştirdiği bir kopyadan ayırt edebilirsiniz. Her envanter, uygulama arşivine ilişkin imzalı bir bildirimin içinde taşınır. Doğrulamayı [GitHub CLI](https://cli.github.com) ile yaparsınız. `v1.2.3` yerine indirdiğiniz sürümü yazın.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Her komut dosyanın doğrulandığını yazdırır, doğrulanamazsa hata verir. Hata, dosyanın sürümün ürettiği dosya olmadığı anlamına gelir, bu yüzden onu kurmayın.

Bir envanterin sürümün ürettiği envanter olduğunu doğrulamak için onu uygulama arşivine ilişkin bildirimlerle karşılaştırın. Dosya bunlardan biriyle eşleştiğinde komut `true` yazdırır. JavaScript envanteri için komutu `.js.cdx.json` dosyasıyla yineleyin.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Bildirimler yalnızca herkese açık depoda üretilen sürümler için vardır. Başka bir yerde, örneğin kendi fork’unuzda, üretilen bir sürüm dosyaları bildirimler olmadan taşır.
:::
