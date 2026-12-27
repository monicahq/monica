---
id: hosting.install
title: Monica’ni oʻrnatish
description: Monica nusxasini nashr etilgan tasvirdan Docker Compose bilan yoki oʻzingiz boshqaradigan serverda manba kodidan oʻrnating, soʻng birinchi hisobni yarating.
slug: monicani-ornatish
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-27
---

# Monica’ni oʻrnatish

Bu sahifa sizni boʻsh serverdan kira oladigan nusxagacha olib boradi. U yerga yetishning uch yoʻlini koʻrsatadi: loyiha nashr etgan tasvirdan Docker Compose bilan, manba kodidan oʻzingiz sozlagan serverda yoki hosting provayderi orqali.

*Oʻzi joylashtirilgan nusxa operatorlari uchun.*

## Oʻrnatish yoʻlini tanlang

Bularning hammasi bir xil Monica’ni beradi. Ular sizga nimani kuzatish kerakligi bilan farq qiladi.

- **Docker Compose.** Tasvirda PHP, veb-server va Monica’ning oʻzi bor. Ikki fayl yozasiz va toʻrtta konteynerni ishga tushirasiz. Serveringizda Docker allaqachon ishlayotgan boʻlsa yoki PHPni oʻzingiz oʻrnatishni xohlamasangiz, shuni tanlang.
- **Manba kodidan.** PHP, veb-server va maʼlumotlar bazasini oʻrnatasiz, soʻng kodni olib, uni qurasiz. Serverda PHP ilovalarini allaqachon ishlatsangiz va Monica ularning yonida tursin desangiz, shuni tanlang.
- **Hosting provayderidan.** Ayrim provayderlar Monica’ning tayyor joylashtirilishini taklif qiladi. Fayllarni oʻzingiz yozmaysiz, lekin bu sozlamani Monica jamoasi emas, provayder qoʻllab-quvvatlaydi. Bunday variantni taklif qiladigan provayderlar:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) Docker Compose versiyasini maʼlumotlar bazasi, navbat ishchisi va rejalashtiruvchisi bilan ishga tushiradi va sizga shaxsiy HTTPS manzilini beradi.
  - [Pethost](https://pethost.dev/templates/monica/) Monica’ni PostgreSQL, navbat ishchisi va rejalashtiruvchi bilan ishga tushiradi. U nusxa ishga tushishidan oldin administrator hisobingizni yaratadi va ommaviy roʻyxatdan oʻtishni yopiq saqlaydi.

## Boshlashdan oldin

Qaysi yoʻlni tanlamang, sizga uchta narsa kerak.

- **HTTPS orqali xizmat qiladigan manzil.** Monica har bir havolasini `https` bilan yozadi, kirish kalitlari esa faqat xavfsiz manzilda ishlaydi. Bu sahifa `https://monica.example.com` dan foydalanadi. Uni koʻrgan har bir joyda oʻz manzilingizdan foydalaning.
- **Shu manzil uchun HTTPSga javob beradigan narsa.** Docker Compose bilan bu konteyner oldidagi teskari proksi. Manba kodidan oʻrnatishda bu sertifikatli veb-serveringiz.
- **Shifrlash kaliti.** Monica saqlaydigan narsaning bir qismini u bilan shifrlaydi. Hozir bittasini yarating va saqlang:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
Kalit nusxasini serverdan tashqarida saqlang. Uni yoʻqotsangiz, Monica shifrlagan narsani oʻqib boʻlmaydi va hech qanday maʼlumotlar bazasi zaxirasi uni qaytarmaydi. @doc(hosting.configuration) kalit nimani himoya qilishini aytadi.
:::

## Docker Compose bilan oʻrnatish

Serverda Compose plagini bilan Docker kerak. Loyiha tasvirini GitHub konteyner reyestrida `ghcr.io/monicahq/monica` sifatida nashr etadi. Bu sahifa `main-apache` yorligʻidan foydalanadi, unda Monica’ning joriy versiyasi Apache veb-serveri bilan bor.

Nusxa toʻrtta konteynerdan iborat, hammasi bitta faylda tasvirlangan:

- `app` brauzerga javob beradi. U ishga tushganda maʼlumotlar bazasini ham yangilaydi.
- `queue` fondagi ishni bajaradi, masalan elektron xat yuborishni.
- `cron` belgilangan vaqtlarda ishlaydigan ishni, masalan eslatmalarni ishga tushiradi.
- `database` MySQL serveri.

Dastlabki uchtasi bir xil tasvirni ishga tushiradi va bir xil sozlamalarni, eng avvalo yuqoridagi kalitni olishi kerak. Quyidagi fayllar bunga gʻamxoʻrlik qiladi.

::::steps
:::step title="Papka yarating"
Serverda nusxa uchun papka yarating va undan ishlang.

```
mkdir monica
cd monica
```
:::

:::step title="Sozlamalarni yozing"
Shu papkada `.env` nomli fayl yarating. Unga oʻz kalitingiz, manzilingiz va maʼlumotlar bazasi parolingizni yozing. Harflar va raqamlardan iborat uzun parol tanlang.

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

:::step title="Compose faylini yozing"
Uning yonida `compose.yaml` nomli fayl yarating.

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

:::step title="Nusxani ishga tushiring"
Konteynerlarni ishga tushiring, soʻng birinchisi maʼlumotlar bazasini qanday tayyorlashini kuzating.

```
docker compose up -d
docker compose logs -f app
```

Birinchi ishga tushish bir-ikki daqiqa oladi. Jurnalda Apache ishga tushgani koʻringach, jurnaldan chiqish uchun Ctrl+C bosing. Konteynerlar ishlashda davom etadi.
:::

:::step title="Uning oldiga HTTPS qoʻying"
`app` konteyneri serverning 8080-portida, faqat serverning oʻzi uchun tinglaydi. Teskari proksingizni shunga yoʻnaltiring. Sertifikatni oʻzi oladigan Caddy bilan butun konfiguratsiya shu:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

`https://monica.example.com` ni oching. Monica’ning kirish ekranini koʻrishingiz kerak.

### Ikki fayl nimani hal qiladi

- **`MONICA_SELF_HOSTED=true`** seyflar, kontaktlar va xotira boʻyicha chegaralarni olib tashlaydi. Usiz monicahq.com dagi bepul tarif chegaralari har bir hisobga qoʻllanadi.
- **`APP_TRUSTED_PROXIES=*`** Monica’ga teskari proksi har bir soʻrov haqida aytganiga ishonishni buyuradi. Bu yerda xavfsiz, chunki port faqat serverning oʻzi uchun ochiq, shuning uchun konteynerga faqat sizning proksingiz yetib bora oladi. Portni kengroq ochsangiz, oʻrniga proksingiz manzilini bering.
- **`QUEUE_CONNECTION=database`** fondagi ishni `queue` konteyneriga topshiradi. Tasvirning oʻzi bu ishni odamlar ekranda kutib turganda bajargan boʻlardi.
- **`storage` volyumi** odamlar biriktirgan fayllarni va Monica oʻzi uchun yaratadigan kalitlarni saqlaydi. `database` volyumi qolgan hamma narsani saqlaydi. Ikkalasidan birini olib tashlash maʼlumotlarni yoʻq qiladi.

:::warning
`docker compose down` maʼlumotlaringizni saqlaydi. `docker compose down --volumes` ikkala volyumni oʻchiradi va ular bilan nusxadagi har bir hisobni.
:::

`.env` dagi sozlamani oʻzgartirganingizda `docker compose up -d` ni yana ishga tushiring. Compose konteynerlarni yangi qiymatlar bilan qayta yaratadi.

Monica’ning buyrugʻini, masalan administrator tayinlaydigan buyruqni ishga tushirish uchun uni `app` konteynerida ishga tushiring:

```
docker compose exec app php artisan monica:list-flags
```

### Agar Monica oʻz xotirasiga yoza olmasa

Monica konteyner ichida `www-data` foydalanuvchisi sifatida ishlaydi. 2026-yil 16-dekabrdan oldin chiqarilgan tasvirlar boshqa foydalanuvchidan foydalangan va `storage` volyumidagi fayllar hali ham oʻshanga tegishli. Bunday tasvirdan yangilangandan keyin `app` konteyneri qayta-qayta ishga tushadi va uning jurnalida Monica oʻz xotirasiga yoza olmasligi aytiladi.

Fayllarni yangi foydalanuvchiga oʻtkazing, soʻng Monica’ni yana ishga tushiring:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

Bu fayllarning egasini oʻzgartiradi, ichidagi maʼlumotni emas. Eskiroq tasvir bilan olingan volyum zaxira nusxasini tiklaganingizdan keyin ham shunday qiling.

### Monica’ni FrankenPHP bilan yuklangan holda saqlang

`main-apache` tasviri har bir soʻrov uchun Monica’ni qaytadan ishga tushiradi. Loyiha `main-octane-frankenphp` tasvirini ham nashr etadi, u Monica’ni bir marta ishga tushiradi, xotirada saqlaydi va har bir soʻrovga shu yerdan javob beradi. Serverni bu takroriy ishdan qutqarmoqchi boʻlsangiz, uni tanlang. Oʻzgartirishga sabab boʻlmasa, `main-apache` bilan qoling: ikkalasi ham bir xil Monica’ni ishga tushiradi.

Bu tasvir faqat brauzerga javob beradi, boshqa hech narsaga emas. `queue` va `cron` konteynerlari `main-apache` tasvirini saqlab qoladi. `compose.yaml` da yangi tasvirni `app` ga bering, qolgan ikkitasida esa avvalgisini yozing:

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

Faqat `image` qatorlarini oʻzgartiring, faylning qolgan qismini oʻz holicha qoldiring. Keyin `docker compose up -d` ni ishga tushiring. Maʼlumotlaringiz oʻz joyida qoladi, avvalgi qatorlarni qaytarib, orqaga qaytishingiz mumkin.

## Manba kodidan oʻrnatish

### Serverga nima kerak

| Dastur | Versiya | Nima uchun kerak |
| --- | --- | --- |
| PHP | 8.4 yoki undan keyingisi, PHP-FPM bilan | Monica’ni ishga tushiradi |
| Composer | 2 | PHP paketlarini oʻrnatadi |
| Bun | `package.json` dagi `packageManager` ostida nomlangan versiya | Uslublar va skriptlarni bir marta quradi |
| Git | Har qanday yaqinda chiqqan versiya | Kodni oladi |
| Veb-server | nginx, Apache yoki Caddy | HTTPSga javob beradi va soʻrovlarni PHPga uzatadi |
| Maʼlumotlar bazasi | SQLite, MySQL, MariaDB yoki PostgreSQL | Odamlar yozgan hamma narsani saqlaydi |

PHPga kengaytmalar ham kerak, ular orasida `bcmath`, `curl`, `intl`, `mbstring` va `sodium` bor. Bu roʻyxatni qoʻlda tekshirish shart emas: quyidagi qadamlardagi buyruq yetishmayotganlarini nomlaydi. Composer yana uchtasini tekshirmaydi, ular nashr etilgan tasvirda bor, shuning uchun ularni ham oʻrnating: `gd`, `zip` va maʼlumotlar bazangizning PDO drayveri (`pdo_sqlite`, `pdo_mysql` yoki `pdo_pgsql`). `php -m` PHPingizda nima borligini koʻrsatadi.

Qadamlar Monica’ni `/var/www/monica` ga oʻrnatadi va veb-server `www-data` foydalanuvchisi sifatida ishlaydi deb faraz qiladi. Ikkalasini ham serveringizga moslang.

::::steps
:::step title="Kodni oling"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="PHP paketlarini oʻrnating"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

Birinchi buyruq PHPingizda nima yetishmasligini koʻrsatadi. Yetishmayotgan kengaytmalarni oʻrnating, soʻng ikkinchisini ishga tushiring.
:::

:::step title="Sozlamalarni yozing"
Namuna faylidan nusxa oling, soʻng `.env` ni tahrirlovchida oching.

```
cp .env.example .env
```

Bu satrlarni oʻzgartiring:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

`MONICA_SELF_HOSTED=true` ni namuna faylidagidek qoldiring. U seyflar, kontaktlar va xotira boʻyicha chegaralarni olib tashlaydi.

Namuna fayl SQLitedan foydalanadi, unga maʼlumotlar bazasi serveri kerak emas. MySQL, MariaDB yoki PostgreSQLdan foydalanish uchun `DB_CONNECTION` ni belgilang va uning ostidagi `DB_` satrlarini toʻldiring. @doc(hosting.configuration) har bir sozlamani sanab beradi.
:::

:::step title="Uslublar va skriptlarni quring"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="Maʼlumotlar bazasi va ilovani tayyorlang"
Sozlash buyrugʻining ikki yarmini shu tartibda ishga tushiring.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

Birinchisi saqlash papkasini bogʻlaydi, AI yordamchilar tokenlarini imzolaydigan kalitlarni yaratadi va konfiguratsiyani kompilyatsiya qiladi. Ikkinchisi jadvallarni yaratadi va maʼlumotnoma maʼlumotlarini, masalan bozor toifalarini toʻldiradi. Ikkalasi ham hali ishga tushayotgan maʻlumotlar bazasini bir daqiqagacha kutadi va SQLite fayli boʻlmasa, uni yaratadi.
:::

:::step title="Fayllarni veb-serverga bering"
Veb-server ikki papkaga, SQLitedan foydalansangiz maʼlumotlar bazasi papkasiga ham yozishi kerak.

```
chown -R www-data:www-data storage bootstrap/cache database
```

Bundan keyin har bir `php artisan` buyrugʻini shu foydalanuvchi sifatida, oldiga `sudo -u www-data` qoʻyib ishga tushiring. Boshqa foydalanuvchi sifatida ishga tushirilgan buyruq veb-server yoza olmaydigan fayllar qoldiradi.
:::
::::

:::note
Monica konfiguratsiyasini kompilyatsiya qiladi. `.env` ni har tahrirlaganingizda `sudo -u www-data php artisan monica:setup --build --force` ni yana ishga tushiring, soʻng navbat ishchisini qayta ishga tushiring.
:::

### Veb-serverni Monica’ga yoʻnaltiring

Veb-server `public` papkasini va boshqa hech qaysisini xizmat qilishi, fayl boʻlmagan har bir soʻrovni `index.php` ga yuborishi kerak. PHP-FPM bilan nginx uchun sayt shunday koʻrinadi:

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

PHP-FPM soketining yoʻli tizimingizga bogʻliq. nginx va PHP standart holatda faqat kichik yuklashlarni qabul qiladi, shuning uchun nginxda `client_max_body_size` ni, PHPda `upload_max_filesize` va `post_max_size` ni odamlar biriktiradigan fayllar hajmigacha oshiring. Soʻng manzil HTTPS orqali javob berishi uchun, masalan Certbot bilan, sertifikat qoʻshing.

:::warning
Veb-serverni hech qachon `/var/www/monica` ning oʻziga yoʻnaltirmang. Bu papkada kalitingiz va parollaringiz bilan `.env` bor va veb-server uni soʻragan har kimga beradi.
:::

### Fondagi ishni ishlatib turing

Veb-server yonida ikki narsa ishlashi kerak. Usiz hech bir elektron xat chiqmaydi va hech bir eslatma yuborilmaydi.

**Navbat ishchisi** hech qachon toʻxtamaydigan jarayon. Uni tizimingiz tirik saqlasin. systemd bilan `/etc/systemd/system/monica-queue.service` yarating:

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

Soʻng uni hozir va har bir yuklanishda ishga tushiring:

```
systemctl enable --now monica-queue
```

**Rejalashtiruvchi** cron har daqiqada ishga tushiradigan buyruq. Veb-server foydalanuvchisining crontabini `crontab -u www-data -e` bilan oching va bu satrni qoʻshing:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

`https://monica.example.com` ni oching. Monica’ning kirish ekranini koʻrishingiz kerak.

## Oʻrnatishdan keyin

Hosting provayderingiz administrator hisobingizni allaqachon yaratgan boʻlsa, sozlash paytida tanlagan elektron pochta manzili va parol bilan kiring. Quyidagi uch qadamni oʻtkazib yuboring.

Hali hech kimning hisobi yoʻq boʻlsa, birinchi administratorni yaratish uchun bu qadamlarni bajaring.

::::steps
:::step title="Hisobingizni yarating"
Nusxangizni brauzerda oching va roʻyxatdan oʻting. @doc(start.create-account) sizni bu jarayondan olib oʻtadi.
:::

:::step title="Elektron pochta manzilingizni tasdiqlang"
Monica manzilingizni tasdiqlash uchun sizga havola yuboradi. Yangi nusxa hech qanday xat yubormaydi: u har birini jurnaliga yozadi. Havolani u yerdan oʻqing va uni roʻyxatdan oʻtgan brauzeringizda oching.

Docker Compose bilan:

```
docker compose logs queue app
```

Manba kodidan oʻrnatilganda jurnal `storage/logs/laravel.log` fayli. `Confirm my email address:` bilan boshlanadigan satrni qidiring. Uni navbat ishchisi yozadi, shuning uchun u ishchi ishlagandan keyingina paydo boʻladi.
:::

:::step title="Oʻzingizni administrator qiling"
@doc(admin.first-administrator) ga amal qiling. Docker Compose bilan u beradigan buyruq oldiga `docker compose exec app` qoʻying.
:::
::::

Bu standart qiymatlar Monica’ni oʻzingiz oʻrnatganingizda qoʻllanadi. Hosting provayderingiz ularni oʻzgartirgan boʻlishi mumkin.

- **Unga yetib kelgan har kim roʻyxatdan oʻta oladi.** Roʻyxatdan oʻtish standart holatda ochiq. Administrator uni administrator maydonidan yopadi: @doc(admin.configuration) ga qarang.
- **U elektron xat yubormaydi**, siz `MAIL_MAILER` va unga mos sozlamalarni belgilamaguningizcha. @doc(hosting.configuration) ning Elektron pochta qismi ularni sanab beradi.
- **Ayrim imkoniyatlar oʻchirilgan.** Hali yaratilayotganlari bayroqlar ortida turadi va bittasidan boshqa har bir bayroq yangi nusxada oʻchiq. @doc(admin.flags) ularni qanday yoqishni koʻrsatadi.

## Keyingi qadamlar

- @doc(admin.first-administrator) administrator maydonini ochish uchun.
- @doc(hosting.configuration) har bir sozlama va uning standart qiymati uchun.
- @doc(admin.flags) hali yaratilayotgan imkoniyatlarni yoqish uchun.

## Nashr arxivini tekshirish

GitHub’dagi har bir nashrda bitta arxiv va ikkita roʻyxat bor. `monica-v1.2.3.tar.bz2` ilovaning oʻzi. `monica-v1.2.3.php.cdx.json` va `monica-v1.2.3.js.cdx.json` ilovaga kirgan PHP paketlari va JavaScript paketlarini versiyalari va litsenziyalari bilan sanab beradi. Ikkala roʻyxat ham xavfsizlik vositalari oʻqiy oladigan CycloneDX formatida.

Arxiv GitHub imzolagan bayonot bilan tasdiqlanadi. Bayonotda faylni qaysi repozitoriy va qaysi workflow yaratgani aytilgan, shuning uchun haqiqiy nashrni kimdir oʻzgartirgan nusxadan ajratib olasiz. Har bir roʻyxat ilova arxiviga oid imzolangan bayonot ichida keladi. Tekshirishni [GitHub CLI](https://cli.github.com) bilan bajarasiz. `v1.2.3` oʻrniga yuklab olgan nashringizni yozing.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

Har bir buyruq fayl tekshirilganini chiqaradi, tekshirilmasa xato bilan tugaydi. Xato fayl nashr yaratgan fayl emasligini bildiradi, shuning uchun uni oʻrnatmang.

Roʻyxat nashr yaratgan roʻyxat ekanini tekshirish uchun uni ilova arxiviga oid bayonotlar bilan solishtiring. Fayl ulardan biriga mos kelsa, buyruq `true` chiqaradi. JavaScript roʻyxati uchun buni `.js.cdx.json` fayli bilan takrorlang.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
Bayonotlar ommaviy repozitoriyda yaratilgan nashrlar uchun mavjud. Boshqa joyda, masalan oʻzingizning fork’ingizda, yaratilgan nashrda fayllar bayonotlarsiz keladi.
:::
