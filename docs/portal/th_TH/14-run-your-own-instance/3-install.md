---
id: hosting.install
title: ติดตั้ง Monica
description: ติดตั้งอินสแตนซ์ของ Monica ด้วย Docker Compose จากอิมเมจที่เผยแพร่ หรือจากซอร์สบนเซิร์ฟเวอร์ที่คุณดูแล แล้วสร้างบัญชีแรก
slug: tit-tang-monica
section: chai-in-sa-taen-khong-tua-eng
last_updated: 2026-12-27
---

# ติดตั้ง Monica

หน้านี้พาคุณจากเซิร์ฟเวอร์เปล่าไปสู่อินสแตนซ์ที่คุณเข้าสู่ระบบได้ มีสามทางไปถึงจุดนั้น ได้แก่ Docker Compose จากอิมเมจที่โครงการเผยแพร่ จากซอร์สบนเซิร์ฟเวอร์ที่คุณตั้งค่าเอง หรือผ่านผู้ให้บริการโฮสติ้ง

*สำหรับผู้ดำเนินการอินสแตนซ์ที่โฮสต์เอง*

## เลือกวิธีติดตั้ง

ทุกวิธีให้ Monica ตัวเดียวกัน ต่างกันที่สิ่งที่คุณต้องดูแล

- **Docker Compose** อิมเมจมี PHP เว็บเซิร์ฟเวอร์ และ Monica อยู่ในตัว คุณเขียนสองไฟล์และเริ่มสี่คอนเทนเนอร์ เลือกวิธีนี้หากเซิร์ฟเวอร์ของคุณรัน Docker อยู่แล้ว หรือไม่อยากติดตั้ง PHP เอง
- **จากซอร์ส** คุณติดตั้ง PHP เว็บเซิร์ฟเวอร์ และฐานข้อมูล แล้วดึงโค้ดมาสร้าง เลือกวิธีนี้หากคุณรันแอปพลิเคชัน PHP บนเซิร์ฟเวอร์อยู่แล้วและต้องการ Monica อยู่ข้างกัน
- **จากผู้ให้บริการโฮสติ้ง** ผู้ให้บริการบางรายมีการติดตั้ง Monica สำเร็จรูป คุณไม่ต้องเขียนไฟล์เอง แต่การตั้งค่านั้นผู้ให้บริการเป็นผู้ดูแล ไม่ใช่ทีม Monica ผู้ให้บริการที่มีให้:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) รันเวอร์ชัน Docker Compose พร้อมฐานข้อมูล ตัวประมวลผลคิว และตัวกำหนดเวลา และให้ที่อยู่ HTTPS ส่วนตัวแก่คุณ
  - [Pethost](https://pethost.dev/templates/monica/) รัน Monica ด้วย PostgreSQL ตัวประมวลผลคิว และตัวกำหนดเวลา มันสร้างบัญชีผู้ดูแลของคุณก่อนอินสแตนซ์เริ่มทำงาน และปิดการลงทะเบียนสาธารณะไว้

## ก่อนเริ่ม

ไม่ว่าคุณเลือกวิธีใด คุณต้องมีสามอย่าง

- **ที่อยู่ที่ให้บริการผ่าน HTTPS** Monica เขียนทุกลิงก์ของมันด้วย `https` และพาสคีย์ใช้ได้เฉพาะบนที่อยู่ที่ปลอดภัย หน้านี้ใช้ `https://monica.example.com` ให้ใช้ที่อยู่ของคุณเองทุกที่ที่เห็นมัน
- **สิ่งที่ตอบ HTTPS ให้ที่อยู่นั้น** กับ Docker Compose คือรีเวิร์สพร็อกซีหน้าคอนเทนเนอร์ จากซอร์สคือเว็บเซิร์ฟเวอร์ของคุณ พร้อมใบรับรอง
- **คีย์เข้ารหัส** Monica ใช้มันเข้ารหัสส่วนหนึ่งของสิ่งที่เก็บ สร้างตอนนี้และเก็บไว้:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
เก็บสำเนาของคีย์ไว้นอกเซิร์ฟเวอร์ หากคีย์หายไป สิ่งที่ Monica เข้ารหัสจะอ่านไม่ได้อีก และการสำรองฐานข้อมูลก็เอากลับมาไม่ได้ @doc(hosting.configuration) บอกว่าคีย์ปกป้องอะไร
:::

## ติดตั้งด้วย Docker Compose

คุณต้องมี Docker พร้อมปลั๊กอิน Compose บนเซิร์ฟเวอร์ โครงการเผยแพร่อิมเมจบน GitHub container registry ในชื่อ `ghcr.io/monicahq/monica` หน้านี้ใช้แท็ก `main-apache` ซึ่งเป็นเวอร์ชันปัจจุบันของ Monica พร้อมเว็บเซิร์ฟเวอร์ Apache

อินสแตนซ์ประกอบด้วยสี่คอนเทนเนอร์ ทั้งหมดอธิบายไว้ในไฟล์เดียว:

- `app` ตอบเบราว์เซอร์ เมื่อเริ่มทำงาน มันยังปรับฐานข้อมูลให้เป็นปัจจุบันด้วย
- `queue` ทำงานเบื้องหลัง เช่น การส่งอีเมล
- `cron` เริ่มงานที่ทำตามเวลาที่กำหนด เช่น การเตือน
- `database` คือเซิร์ฟเวอร์ MySQL

สามตัวแรกรันอิมเมจเดียวกันและต้องได้รับการตั้งค่าเดียวกัน โดยเฉพาะคีย์ข้างต้น ไฟล์ด้านล่างจัดการเรื่องนี้ให้

::::steps
:::step title="สร้างโฟลเดอร์"
สร้างโฟลเดอร์สำหรับอินสแตนซ์บนเซิร์ฟเวอร์ และทำงานจากโฟลเดอร์นั้น

```
mkdir monica
cd monica
```
:::

:::step title="เขียนการตั้งค่า"
ในโฟลเดอร์นั้น สร้างไฟล์ชื่อ `.env` ใส่คีย์ ที่อยู่ และรหัสผ่านฐานข้อมูลของคุณเองลงไป เลือกรหัสผ่านยาวที่ประกอบด้วยตัวอักษรและตัวเลข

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

:::step title="เขียนไฟล์ Compose"
ข้างไฟล์นั้น สร้างไฟล์ชื่อ `compose.yaml`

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

:::step title="เริ่มอินสแตนซ์"
เริ่มคอนเทนเนอร์ แล้วดูตัวแรกเตรียมฐานข้อมูล

```
docker compose up -d
docker compose logs -f app
```

การเริ่มครั้งแรกใช้เวลาหนึ่งถึงสองนาที เมื่อบันทึกแสดงว่า Apache เริ่มแล้ว ให้กด Ctrl+C เพื่อออกจากบันทึก คอนเทนเนอร์ยังทำงานต่อไป
:::

:::step title="ใส่ HTTPS ไว้ด้านหน้า"
คอนเทนเนอร์ `app` รับฟังที่พอร์ต 8080 ของเซิร์ฟเวอร์ สำหรับตัวเซิร์ฟเวอร์เท่านั้น ให้ชี้รีเวิร์สพร็อกซีของคุณมาที่มัน กับ Caddy ซึ่งขอใบรับรองเอง การตั้งค่าทั้งหมดคือ:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

เปิด `https://monica.example.com` คุณควรเห็นหน้าจอเข้าสู่ระบบของ Monica

### สองไฟล์นี้กำหนดอะไร

- **`MONICA_SELF_HOSTED=true`** ยกเลิกขีดจำกัดเรื่องห้องนิรภัย ผู้ติดต่อ และพื้นที่เก็บข้อมูล หากไม่มี ขีดจำกัดของแพ็กเกจฟรีบน monicahq.com จะมีผลกับทุกบัญชี
- **`APP_TRUSTED_PROXIES=*`** บอก Monica ให้เชื่อสิ่งที่รีเวิร์สพร็อกซีบอกเกี่ยวกับแต่ละคำขอ ซึ่งปลอดภัยในที่นี้เพราะพอร์ตเปิดให้ตัวเซิร์ฟเวอร์เท่านั้น จึงมีแต่พร็อกซีของคุณที่เข้าถึงคอนเทนเนอร์ได้ หากคุณเปิดพอร์ตกว้างกว่านั้น ให้ใส่ที่อยู่ของพร็อกซีของคุณแทน
- **`QUEUE_CONNECTION=database`** มอบงานเบื้องหลังให้คอนเทนเนอร์ `queue` ถ้ามีแต่อิมเมจ มันจะทำงานนั้นขณะที่ผู้คนรออยู่บนหน้าจอ
- **วอลุ่ม `storage`** เก็บไฟล์ที่ผู้คนแนบและคีย์ที่ Monica สร้างให้ตัวเอง วอลุ่ม `database` เก็บทุกอย่างที่เหลือ การลบวอลุ่มใดวอลุ่มหนึ่งทำลายข้อมูล

:::warning
`docker compose down` เก็บข้อมูลของคุณไว้ `docker compose down --volumes` ลบทั้งสองวอลุ่ม และทุกบัญชีในอินสแตนซ์ไปด้วย
:::

เมื่อคุณเปลี่ยนการตั้งค่าใน `.env` ให้รัน `docker compose up -d` อีกครั้ง Compose จะสร้างคอนเทนเนอร์ใหม่ด้วยค่าใหม่

หากต้องการรันคำสั่งของ Monica เช่นคำสั่งที่ระบุผู้ดูแล ให้รันในคอนเทนเนอร์ `app`:

```
docker compose exec app php artisan monica:list-flags
```

### หาก Monica เขียนลงที่เก็บข้อมูลไม่ได้

Monica ทำงานในนามผู้ใช้ `www-data` ภายในคอนเทนเนอร์ อิมเมจที่เผยแพร่ก่อนวันที่ 16 ธันวาคม 2026 ใช้ผู้ใช้อื่น และไฟล์ในวอลุ่ม `storage` ยังเป็นของผู้ใช้นั้น หลังอัปเดตจากอิมเมจดังกล่าว คอนเทนเนอร์ `app` จะรีสตาร์ตซ้ำแล้วซ้ำเล่า และบันทึกของคอนเทนเนอร์จะแจ้งว่า Monica เขียนลงที่เก็บข้อมูลไม่ได้

โอนไฟล์ให้ผู้ใช้ใหม่ แล้วเริ่ม Monica อีกครั้ง:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

วิธีนี้เปลี่ยนเจ้าของไฟล์ ไม่ใช่เนื้อหาในไฟล์ ให้ทำแบบเดียวกันหลังกู้คืนข้อมูลสำรองของวอลุ่มที่สร้างด้วยอิมเมจรุ่นก่อน

### ให้ Monica โหลดค้างไว้ด้วย FrankenPHP

อิมเมจ `main-apache` เริ่ม Monica ใหม่ทุกครั้งที่มีคำขอ โครงการเผยแพร่ `main-octane-frankenphp` ด้วย ซึ่งเริ่ม Monica เพียงครั้งเดียว เก็บไว้ในหน่วยความจำ และตอบทุกคำขอจากตรงนั้น เลือกใช้ถ้าคุณต้องการให้เซิร์ฟเวอร์ไม่ต้องทำงานซ้ำ ๆ นี้ ใช้ `main-apache` ต่อไปถ้าไม่มีเหตุผลที่ต้องเปลี่ยน: ทั้งสองรัน Monica ตัวเดียวกัน

อิมเมจนี้ตอบเฉพาะเบราว์เซอร์เท่านั้น คอนเทนเนอร์ `queue` และ `cron` ยังคงใช้อิมเมจ `main-apache` ใน `compose.yaml` ให้ระบุอิมเมจใหม่กับ `app` และระบุอิมเมจเดิมในอีกสองตัว:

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

เปลี่ยนเฉพาะบรรทัด `image` และปล่อยส่วนที่เหลือของไฟล์ไว้ตามเดิม จากนั้นรัน `docker compose up -d` ข้อมูลของคุณยังอยู่ที่เดิม และคุณย้อนกลับได้โดยคืนบรรทัดเดิม

## ติดตั้งจากซอร์ส

### เซิร์ฟเวอร์ต้องมีอะไร

| ซอฟต์แวร์ | รุ่น | ใช้ทำอะไร |
| --- | --- | --- |
| PHP | 8.4 ขึ้นไป พร้อม PHP-FPM | รัน Monica |
| Composer | 2 | ติดตั้งแพ็กเกจ PHP |
| Bun | รุ่นที่ระบุไว้ใต้ `packageManager` ใน `package.json` | สร้างสไตล์และสคริปต์ ครั้งเดียว |
| Git | รุ่นล่าสุดใดก็ได้ | ดึงโค้ด |
| เว็บเซิร์ฟเวอร์ | nginx, Apache หรือ Caddy | ตอบ HTTPS และส่งคำขอต่อให้ PHP |
| ฐานข้อมูล | SQLite, MySQL, MariaDB หรือ PostgreSQL | เก็บทุกอย่างที่ผู้คนบันทึก |

PHP ยังต้องมีส่วนขยาย ซึ่งรวมถึง `bcmath`, `curl`, `intl`, `mbstring` และ `sodium` คุณไม่ต้องตรวจรายการนั้นด้วยมือ คำสั่งในขั้นตอนด้านล่างจะบอกตัวที่ขาด Composer ไม่ตรวจอีกสามตัวซึ่งอิมเมจที่เผยแพร่มีอยู่ ดังนั้นให้ติดตั้งด้วย: `gd`, `zip` และไดรเวอร์ PDO ของฐานข้อมูลของคุณ (`pdo_sqlite`, `pdo_mysql` หรือ `pdo_pgsql`) `php -m` แสดงรายการที่ PHP ของคุณมี

ขั้นตอนเหล่านี้ติดตั้ง Monica ใน `/var/www/monica` และสมมติว่าเว็บเซิร์ฟเวอร์รันในนามผู้ใช้ `www-data` ปรับทั้งสองอย่างให้เข้ากับเซิร์ฟเวอร์ของคุณ

::::steps
:::step title="ดึงโค้ด"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="ติดตั้งแพ็กเกจ PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

คำสั่งแรกแสดงสิ่งที่ PHP ของคุณขาด ติดตั้งส่วนขยายที่ขาด แล้วรันคำสั่งที่สอง
:::

:::step title="เขียนการตั้งค่า"
คัดลอกไฟล์ตัวอย่าง แล้วเปิด `.env` ในโปรแกรมแก้ไข

```
cp .env.example .env
```

เปลี่ยนบรรทัดเหล่านี้:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

ปล่อย `MONICA_SELF_HOSTED=true` ไว้ตามที่ไฟล์ตัวอย่างเป็น มันยกเลิกขีดจำกัดเรื่องห้องนิรภัย ผู้ติดต่อ และพื้นที่เก็บข้อมูล

ไฟล์ตัวอย่างใช้ SQLite ซึ่งไม่ต้องมีเซิร์ฟเวอร์ฐานข้อมูล หากต้องการใช้ MySQL, MariaDB หรือ PostgreSQL ให้ตั้ง `DB_CONNECTION` และกรอกบรรทัด `DB_` ใต้มัน @doc(hosting.configuration) แสดงทุกการตั้งค่า
:::

:::step title="สร้างสไตล์และสคริปต์"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="เตรียมฐานข้อมูลและแอปพลิเคชัน"
รันสองครึ่งของคำสั่งตั้งค่า ตามลำดับนี้

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

คำสั่งแรกเชื่อมโฟลเดอร์พื้นที่เก็บข้อมูล สร้างคีย์ที่ลงนามโทเคนของผู้ช่วย AI และคอมไพล์การตั้งค่า คำสั่งที่สองสร้างตารางและเติมข้อมูลอ้างอิง เช่น หมวดหมู่ของมาร์เก็ตเพลส ทั้งสองคำสั่งจะรอได้นานถึงหนึ่งนาทีหากฐานข้อมูลยังเริ่มทำงานไม่เสร็จ และสร้างไฟล์ SQLite เมื่อยังไม่มี
:::

:::step title="มอบไฟล์ให้เว็บเซิร์ฟเวอร์"
เว็บเซิร์ฟเวอร์ต้องเขียนได้ในสองโฟลเดอร์ และในโฟลเดอร์ฐานข้อมูลหากคุณใช้ SQLite

```
chown -R www-data:www-data storage bootstrap/cache database
```

ตั้งแต่นี้ไป ให้รันทุกคำสั่ง `php artisan` ในนามผู้ใช้นั้น โดยใส่ `sudo -u www-data` ไว้ข้างหน้า คำสั่งที่รันในนามผู้ใช้อื่นจะทิ้งไฟล์ที่เว็บเซิร์ฟเวอร์เขียนไม่ได้
:::
::::

:::note
Monica คอมไพล์การตั้งค่าของมัน ทุกครั้งที่คุณแก้ `.env` ให้รัน `sudo -u www-data php artisan monica:setup --build --force` อีกครั้ง แล้วรีสตาร์ตตัวประมวลผลคิว
:::

### ชี้เว็บเซิร์ฟเวอร์มาที่ Monica

เว็บเซิร์ฟเวอร์ต้องให้บริการโฟลเดอร์ `public` และไม่ใช่โฟลเดอร์อื่น และส่งทุกคำขอที่ไม่ใช่ไฟล์ไปที่ `index.php` สำหรับ nginx กับ PHP-FPM ไซต์มีหน้าตาดังนี้:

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

พาธของซ็อกเก็ต PHP-FPM ขึ้นกับระบบของคุณ ค่าเริ่มต้นของ nginx และ PHP รับการอัปโหลดได้เพียงเล็กน้อย ดังนั้นให้เพิ่ม `client_max_body_size` ใน nginx และ `upload_max_filesize` กับ `post_max_size` ใน PHP ให้เท่ากับขนาดไฟล์ที่ผู้คนจะแนบ จากนั้นเพิ่มใบรับรอง เช่นด้วย Certbot เพื่อให้ที่อยู่ตอบผ่าน HTTPS

:::warning
อย่าชี้เว็บเซิร์ฟเวอร์ไปที่ `/var/www/monica` เอง โฟลเดอร์นั้นมี `.env` ซึ่งเก็บคีย์และรหัสผ่านของคุณ และเว็บเซิร์ฟเวอร์จะยื่นให้ใครก็ตามที่ขอ
:::

### ให้งานเบื้องหลังทำงานต่อไป

ต้องมีสองอย่างทำงานอยู่ข้างเว็บเซิร์ฟเวอร์ หากไม่มี จะไม่มีอีเมลออกไปและไม่มีการเตือนถูกส่ง

**ตัวประมวลผลคิว** คือโปรเซสที่ไม่หยุด ให้ระบบของคุณรักษามันให้ทำงานอยู่ กับ systemd ให้สร้าง `/etc/systemd/system/monica-queue.service`:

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

จากนั้นเริ่มมัน ทั้งตอนนี้และทุกครั้งที่บูต:

```
systemctl enable --now monica-queue
```

**ตัวกำหนดเวลา** คือคำสั่งที่ cron รันทุกนาที เปิด crontab ของผู้ใช้เว็บเซิร์ฟเวอร์ด้วย `crontab -u www-data -e` แล้วเพิ่มบรรทัดนี้:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

เปิด `https://monica.example.com` คุณควรเห็นหน้าจอเข้าสู่ระบบของ Monica

## หลังการติดตั้ง

หากผู้ให้บริการโฮสติ้งของคุณสร้างบัญชีผู้ดูแลให้แล้ว ให้เข้าสู่ระบบด้วยที่อยู่อีเมลและรหัสผ่านที่คุณเลือกตอนตั้งค่า ข้ามสามขั้นตอนด้านล่าง

หากยังไม่มีใครมีบัญชี ให้ทำตามขั้นตอนเหล่านี้เพื่อสร้างผู้ดูแลคนแรก

::::steps
:::step title="สร้างบัญชีของคุณ"
เปิดอินสแตนซ์ของคุณในเบราว์เซอร์แล้วสมัคร @doc(start.create-account) พาคุณผ่านขั้นตอนนี้
:::

:::step title="ยืนยันที่อยู่อีเมลของคุณ"
Monica ส่งลิงก์ให้คุณทางอีเมลเพื่อยืนยันที่อยู่ อินสแตนซ์ใหม่ไม่ส่งอีเมล มันเขียนทุกอีเมลลงบันทึก อ่านลิงก์ที่นั่น แล้วเปิดในเบราว์เซอร์ที่คุณใช้สมัคร

กับ Docker Compose:

```
docker compose logs queue app
```

จากซอร์ส บันทึกคือไฟล์ `storage/logs/laravel.log` มองหาบรรทัดที่ขึ้นต้นด้วย `Confirm my email address:` ตัวประมวลผลคิวเป็นผู้เขียนมัน จึงปรากฏเมื่อตัวประมวลผลทำงานแล้วเท่านั้น
:::

:::step title="ระบุตัวคุณเป็นผู้ดูแล"
ทำตาม @doc(admin.first-administrator) กับ Docker Compose ให้ใส่ `docker compose exec app` ไว้หน้าคำสั่งที่มันให้
:::
::::

ค่าเริ่มต้นเหล่านี้ใช้เมื่อคุณติดตั้ง Monica เอง ผู้ให้บริการโฮสติ้งของคุณอาจเปลี่ยนค่าเหล่านั้น

- **ใครเข้าถึงได้ก็สมัครได้** การลงทะเบียนเปิดอยู่เป็นค่าเริ่มต้น ผู้ดูแลปิดได้จากพื้นที่ผู้ดูแล ดู @doc(admin.configuration)
- **ไม่ส่งอีเมล** จนกว่าคุณจะตั้ง `MAIL_MAILER` และการตั้งค่าที่มาคู่กัน ส่วนอีเมลของ @doc(hosting.configuration) แสดงรายการเหล่านั้น
- **ความสามารถบางอย่างปิดอยู่** ความสามารถที่ยังพัฒนาอยู่อยู่หลังแฟล็ก และทุกแฟล็กยกเว้นหนึ่งปิดอยู่บนอินสแตนซ์ใหม่ @doc(admin.flags) แสดงวิธีเปิด

## ขั้นตอนถัดไป

- @doc(admin.first-administrator) เพื่อเปิดพื้นที่ผู้ดูแล
- @doc(hosting.configuration) สำหรับทุกการตั้งค่าและค่าเริ่มต้น
- @doc(admin.flags) เพื่อเปิดความสามารถที่ยังพัฒนาอยู่

## ตรวจสอบไฟล์เก็บถาวรของรุ่นที่เผยแพร่

ทุกรุ่นที่เผยแพร่บน GitHub มีไฟล์เก็บถาวรหนึ่งไฟล์และรายการส่วนประกอบสองรายการ `monica-v1.2.3.tar.bz2` คือตัวแอปพลิเคชัน ส่วน `monica-v1.2.3.php.cdx.json` และ `monica-v1.2.3.js.cdx.json` แสดงรายการแพ็กเกจ PHP และแพ็กเกจ JavaScript ที่อยู่ในแอปพลิเคชัน พร้อมเวอร์ชันและสัญญาอนุญาต รายการทั้งสองใช้รูปแบบ CycloneDX ซึ่งเครื่องมือด้านความปลอดภัยอ่านได้

ไฟล์เก็บถาวรมีคำรับรองที่ GitHub ลงนามไว้ คำรับรองนี้ระบุว่าไฟล์ถูกสร้างจากรีโพสิทอรีใดและเวิร์กโฟลว์ใด คุณจึงแยกรุ่นที่เผยแพร่จริงออกจากสำเนาที่มีผู้แก้ไขได้ รายการส่วนประกอบแต่ละรายการอยู่ในคำรับรองที่ลงนามไว้ซึ่งเกี่ยวกับไฟล์เก็บถาวรของแอปพลิเคชัน คุณตรวจสอบด้วย [GitHub CLI](https://cli.github.com) โดยแทน `v1.2.3` ด้วยรุ่นที่คุณดาวน์โหลด

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

แต่ละคำสั่งจะแสดงว่าไฟล์ผ่านการตรวจสอบแล้ว และจะล้มเหลวเมื่อไฟล์ไม่ผ่าน ความล้มเหลวหมายความว่าไฟล์นั้นไม่ใช่ไฟล์ที่รุ่นที่เผยแพร่สร้างขึ้น จึงไม่ควรติดตั้ง

หากต้องการตรวจว่ารายการส่วนประกอบเป็นรายการที่รุ่นที่เผยแพร่สร้างขึ้นจริง ให้เทียบกับคำรับรองที่เกี่ยวกับไฟล์เก็บถาวรของแอปพลิเคชัน คำสั่งจะแสดง `true` เมื่อไฟล์ตรงกับคำรับรองใดคำรับรองหนึ่ง ทำซ้ำด้วยไฟล์ `.js.cdx.json` สำหรับรายการส่วนประกอบ JavaScript

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
คำรับรองมีเฉพาะรุ่นที่สร้างในรีโพสิทอรีสาธารณะ รุ่นที่สร้างที่อื่น เช่นในฟอร์กของคุณเอง จะมีไฟล์เหล่านี้โดยไม่มีคำรับรอง
:::
