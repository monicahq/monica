---
id: hosting.configuration
title: เอกสารอ้างอิงการตั้งค่า
description: ค้นหาทุกการตั้งค่าที่อินสแตนซ์อ่านจากสภาพแวดล้อม พร้อมค่าเริ่มต้น หน้าที่ของมัน และว่าพื้นที่ผู้ดูแลเปลี่ยนค่านั้นได้หรือไม่
slug: ekasan-ang-ing-kan-tang-kha
section: chai-in-sa-taen-khong-tua-eng
last_updated: 2026-12-20
---

# เอกสารอ้างอิงการตั้งค่า

ทุกการตั้งค่าที่ Monica อ่านจากสภาพแวดล้อม ได้แก่ หน้าที่ของมัน ค่าเริ่มต้น และผู้ดูแลเปลี่ยนค่านั้นได้จากพื้นที่ผู้ดูแลหรือไม่ การตั้งค่าที่อินสแตนซ์ขาดไม่ได้เพื่อเริ่มทำงานอยู่ก่อน

*สำหรับผู้ดำเนินการอินสแตนซ์ที่โฮสต์เอง*

## การตั้งค่าไปถึง Monica ได้อย่างไร

Monica อ่านการตั้งค่าจากตัวแปรสภาพแวดล้อม บนเซิร์ฟเวอร์ คุณเขียนตัวแปรเหล่านั้นในไฟล์ชื่อ `.env` ที่รากของการติดตั้ง โดยเริ่มจากสำเนาของ `.env.example` ในคอนเทนเนอร์ คุณส่งตัวแปรให้คอนเทนเนอร์

Monica คอมไพล์การตั้งค่าของตัวเองเมื่อเตรียมสำหรับใช้งานจริง หลังเปลี่ยนค่าบนเซิร์ฟเวอร์ ให้รัน `php artisan monica:setup --build` อีกครั้ง แล้วรีสตาร์ตตัวประมวลผลคิว เพราะมันอ่านการตั้งค่าเพียงครั้งเดียวตอนเริ่มทำงาน

### พื้นที่ผู้ดูแลมาก่อน

การตั้งค่าบางอย่างเปลี่ยนได้จากพื้นที่ผู้ดูแลด้วย ที่หน้าจอ **การตั้งค่าอินสแตนซ์** คอลัมน์ **พื้นที่ผู้ดูแล** ของแต่ละตารางบอกว่าอันไหนบ้าง สำหรับการตั้งค่าเหล่านั้น:

- ค่าที่บันทึกจากพื้นที่ผู้ดูแลมีผลเหนือค่าในสภาพแวดล้อม
- การคืนค่าการตั้งค่าในพื้นที่ผู้ดูแลจะลบค่าที่บันทึกไว้ และค่าในสภาพแวดล้อมจะมีผลอีกครั้ง
- การเปลี่ยนแปลงถึงเว็บแอปพลิเคชันทันที และถึงตัวประมวลผลคิวภายในหนึ่งนาที

@doc(admin.configuration) อธิบายหน้าจอนี้

## การตั้งค่าที่ทุกอินสแตนซ์ต้องมี

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ |
| --- | --- | --- |
| `APP_KEY` | ไม่มี **จำเป็น** | คีย์เข้ารหัสของอินสแตนซ์ ดูด้านล่าง |
| `APP_URL` | `http://localhost` **จำเป็น** | ที่อยู่สาธารณะของอินสแตนซ์ เช่น `https://monica.example.com` Monica สร้างลิงก์จากค่านี้ และพาสคีย์ผูกกับโฮสต์ของมัน |
| `APP_ENV` | `production` | `production` สำหรับอินสแตนซ์ที่ผู้คนใช้ นอกจาก `local` และ `testing` แล้ว Monica เขียนทุกลิงก์ด้วย `https` ดังนั้นอินสแตนซ์ต้องให้บริการผ่าน HTTPS |
| `MONICA_SELF_HOSTED` | `false` **จำเป็น** | ตั้งเป็น `true` บัญชีจะไม่มีขีดจำกัดเรื่องห้องนิรภัย ผู้ติดต่อ หรือพื้นที่เก็บข้อมูล ไม่มีอะไรวางขาย และผู้ช่วย AI ไม่มีขีดจำกัดอัตราการเรียก ค่านี้แสดงในพื้นที่ผู้ดูแลและเปลี่ยนที่นั่นไม่ได้ |
| `DB_CONNECTION` | `sqlite` | ฐานข้อมูลที่เก็บข้อมูล: `sqlite`, `mysql`, `mariadb` หรือ `pgsql` ดูฐานข้อมูลด้านล่าง |
| `APP_TRUSTED_PROXIES` | ไม่มี | **จำเป็นเมื่ออยู่หลังรีเวิร์สพร็อกซี** ที่อยู่หรือช่วงที่อยู่ของพร็อกซีที่อยู่หน้าอินสแตนซ์ คั่นด้วยจุลภาค หรือ `*` เพื่อเชื่อทุกตัวที่เชื่อมต่อเข้ามา หากไม่มี Monica จะถือว่าพร็อกซีคือผู้เข้าชม และไม่สนใจสิ่งที่พร็อกซีบอกเกี่ยวกับคำขอ |

### คีย์เข้ารหัส

`APP_KEY` เข้ารหัสสิ่งที่ Monica เก็บแบบเข้ารหัสในฐานข้อมูล โดยเริ่มจากทุกการตั้งค่าที่บันทึกจากพื้นที่ผู้ดูแล และลงนามลิงก์ที่ส่งทางอีเมล

สร้างคีย์ด้วยคำสั่งใดคำสั่งหนึ่งต่อไปนี้ และเก็บคำนำหน้า `base64:` ไว้:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

ให้คีย์เดียวกันกับทุกโปรเซสของอินสแตนซ์ ได้แก่เว็บแอปพลิเคชัน ตัวประมวลผลคิว และตัวกำหนดเวลา

:::warning
เก็บสำเนาของ `APP_KEY` ไว้นอกเซิร์ฟเวอร์ หากคีย์หายไป หรือถูกแทนที่โดยไม่เก็บคีย์เก่าไว้ตามที่อธิบายด้านล่าง การตั้งค่าที่บันทึกจากพื้นที่ผู้ดูแลและทุกอย่างที่ Monica เข้ารหัสจะอ่านไม่ได้อีก และการสำรองฐานข้อมูลก็เอากลับมาไม่ได้
:::

หากต้องการเปลี่ยนคีย์ ให้ใส่คีย์ใหม่ใน `APP_KEY` และคีย์เก่าใน `APP_PREVIOUS_KEYS` Monica จะเข้ารหัสด้วยคีย์ใหม่และยังอ่านสิ่งที่คีย์เก่าเข้ารหัสไว้ได้ `APP_PREVIOUS_KEYS` รับได้หลายคีย์ คั่นด้วยจุลภาค

พาสคีย์อาศัย `PASSKEYS_USER_HANDLE_SECRET` ซึ่งใช้ค่าของ `APP_KEY` เว้นแต่คุณจะตั้งไว้ ก่อนเปลี่ยน `APP_KEY` ให้ตั้ง `PASSKEYS_USER_HANDLE_SECRET` เป็นคีย์เก่า เพื่อให้พาสคีย์ที่ผู้คนลงทะเบียนไว้แล้วยังคงใช้ความลับที่ใช้สร้างมันขึ้นมา

## แอปพลิเคชัน

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ | พื้นที่ผู้ดูแล |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | ชื่อที่แสดงในชื่อหน้าและในอีเมล | ไม่ |
| `APP_DEBUG` | `false` | แสดงรายละเอียดของข้อผิดพลาดบนหน้าจอ ให้เป็น `false` บนอินสแตนซ์ที่ผู้คนใช้ เพราะรายละเอียดนั้นรวมส่วนหนึ่งของการตั้งค่าของคุณ | ไม่ |
| `APP_LOCALE` | `en` | ภาษาที่ใช้เมื่อไม่มีอะไรบอกว่าผู้อ่านต้องการภาษาใด | ไม่ |
| `APP_FALLBACK_LOCALE` | `en` | ภาษาที่ใช้กับประโยคที่ไม่มีคำแปล | ไม่ |
| `APP_TRUSTED_HOSTS` | ไม่มี | นิพจน์ปกติ คั่นด้วยจุลภาค ระบุโฮสต์ที่อินสแตนซ์ตอบรับ นอกเหนือจากโฮสต์ของ `APP_URL` และโดเมนย่อยของมัน เมื่อตั้งแล้ว คำขอที่ส่งไปยังโฮสต์อื่นจะถูกปฏิเสธ | ไม่ |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | ตั้งเป็น `true` เมื่ออินสแตนซ์ให้บริการผ่าน Cloudflare ช่วงที่อยู่ของ Cloudflare จะได้รับความเชื่อถือควบคู่กับ `APP_TRUSTED_PROXIES` รัน `php artisan cloudflare:reload` หลังเปลี่ยนอย่างใดอย่างหนึ่ง | ไม่ |
| `APP_PREVIOUS_KEYS` | ไม่มี | ค่าก่อนหน้าของ `APP_KEY` คั่นด้วยจุลภาค | ไม่ |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | ที่เก็บสถานะของ `php artisan down` | ไม่ |
| `MONICA_INSTANCE` | โฮสต์ของ `APP_URL` | ชื่อที่อินสแตนซ์รายงานที่ `/api/status` | ไม่ |
| `MONICA_VERSION` | รุ่นที่ติดตั้ง | รุ่นที่อินสแตนซ์รายงานที่ `/api/status` ปล่อยไว้ไม่ต้องตั้ง | ไม่ |
| `MONICA_COMMIT` | คอมมิตที่ติดตั้ง | คอมมิตที่ `monica:setup` ใช้เทียบเพื่อตัดสินว่าต้องเพิ่มข้อมูลอ้างอิงอีกครั้งหรือไม่ ปล่อยไว้ไม่ต้องตั้ง | ไม่ |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | ที่อยู่ของข้อกำหนดการใช้งานของอินสแตนซ์คุณ | ไม่ |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | ที่อยู่ของนโยบายความเป็นส่วนตัวของอินสแตนซ์คุณ | ไม่ |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | เว็บไซต์สาธารณะที่ส่วนหัวของคู่มือนี้ลิงก์ไป | ไม่ |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | ให้เสิร์ชเอนจินแสดงหน้าที่ทุกคนอ่านได้หรือไม่ ได้แก่คู่มือนี้ เอกสารสำหรับนักพัฒนา และมาร์เก็ตเพลส หน้าอื่นทั้งหมดไม่ถูกแสดงไม่ว่าค่านี้จะเป็นอย่างไร | ไม่ |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | ไม่มี | เก็บการเข้าชมลิงก์แบ่งปันไว้กี่วัน ถ้าว่างไว้จะเก็บทุกการเข้าชม | ไม่ |
| `MONICA_SUPPORT_ENABLED` | `false` | ให้ผู้คนเขียนถึงผู้ดูแลจากภายใน Monica ได้หรือไม่ | ไม่ |
| `MONICA_CHANGELOG_ENABLED` | `false` | อินสแตนซ์แสดง มีอะไรใหม่ พร้อมโหวตและความคิดเห็นหรือไม่ | ใช่ |

## ฐานข้อมูล

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` หรือ `pgsql` |
| `DB_DATABASE` | `database/database.sqlite` สำหรับ SQLite และ `laravel` ในกรณีอื่น | พาธของไฟล์ SQLite หรือชื่อฐานข้อมูล |
| `DB_HOST` | `127.0.0.1` | โฮสต์ของเซิร์ฟเวอร์ฐานข้อมูล |
| `DB_PORT` | `3306` หรือ `5432` สำหรับ PostgreSQL | พอร์ตของเซิร์ฟเวอร์ฐานข้อมูล |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, ว่าง | บัญชีที่ Monica ใช้เชื่อมต่อ |
| `DB_URL` | ไม่มี | การเชื่อมต่อทั้งหมดในรูปที่อยู่เดียว แทนการตั้งค่าข้างต้น |
| `DB_SOCKET` | ไม่มี | Unix socket สำหรับ MySQL และ MariaDB |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` และ `utf8mb4_unicode_ci` สำหรับ MySQL และ MariaDB, `utf8` สำหรับ PostgreSQL | ชุดอักขระและการเรียงลำดับของการเชื่อมต่อ |
| `MYSQL_ATTR_SSL_CA` | ไม่มี | ไฟล์ผู้ออกใบรับรอง สำหรับเชื่อมต่อ MySQL หรือ MariaDB ผ่าน TLS |
| `DB_SSLMODE` | `prefer` | วิธีที่ PostgreSQL ใช้ TLS |
| `DB_FOREIGN_KEYS` | `true` | SQLite บังคับใช้คีย์นอกหรือไม่ ให้เปิดไว้ |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | คำสั่งค้นหาเบื้องหลังสมาร์ทลิสต์ทำงานบน MySQL, MariaDB หรือ PostgreSQL ได้นานเท่าใดก่อนจะถูกยกเลิก SQLite ไม่มีขีดจำกัดนี้ |

การตั้งค่าเหล่านี้ไม่มีอันใดเปลี่ยนได้จากพื้นที่ผู้ดูแล

## เซสชันและแคช

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | ที่เก็บเซสชัน: `database`, `file`, `redis` หรือ `memcached` |
| `SESSION_LIFETIME` | `120` | เซสชันอยู่ได้กี่นาทีโดยไม่มีการใช้งาน |
| `SESSION_ENCRYPT` | `false` | เนื้อหาของเซสชันถูกเข้ารหัสในที่ที่เก็บหรือไม่ |
| `SESSION_DOMAIN` | ไม่มี | จำเป็นเฉพาะเมื่อต้องแบ่งคุกกี้เซสชันกับโดเมนย่อย |
| `SESSION_SECURE_COOKIE` | ไม่มี | ตั้งเป็น `true` เพื่อส่งคุกกี้เซสชันผ่าน HTTPS เท่านั้น |
| `SESSION_COOKIE` | ชื่อของแอปพลิเคชันตามด้วย `-session` | ชื่อของคุกกี้เซสชัน |
| `CACHE_STORE` | `database` | ที่เก็บแคช: `database`, `file`, `redis`, `memcached` หรือ `dynamodb` |
| `CACHE_PREFIX` | สร้างจาก `APP_NAME` | จำเป็นเฉพาะเมื่อหลายแอปพลิเคชันใช้แคชร่วมกัน |
| `PENNANT_STORE` | `database` | ที่เก็บสถานะของแฟล็ก ปล่อยไว้ตามเดิม |
| `REDIS_CLIENT` | `phpredis` | ส่วนขยาย PHP ที่ Monica ใช้เข้าถึง Redis ปล่อยไว้ตามเดิม |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | เซิร์ฟเวอร์ Redis เมื่อแคช เซสชัน หรือคิวใช้ Redis |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | ไม่มี | บัญชีที่ Monica ใช้เชื่อมต่อ Redis |
| `REDIS_URL` | ไม่มี | การเชื่อมต่อ Redis ทั้งหมดในรูปที่อยู่เดียว |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | ไม่มี | วิธีที่แคช Redis จัดเก็บค่าต่าง ๆ: `php`, `igbinary`, `msgpack` หรือ `json` แล้วตามด้วย `lzf`, `zstd` หรือ `lz4` ต้องคอมไพล์ส่วนขยาย PHP Redis มาพร้อมตัวที่คุณเลือก เรียกใช้ `php artisan cache:clear` หลังเปลี่ยนค่าใดค่าหนึ่ง |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | เซิร์ฟเวอร์ Memcached เมื่อแคชหรือเซสชันใช้มัน |

การตั้งค่าเหล่านี้ไม่มีอันใดเปลี่ยนได้จากพื้นที่ผู้ดูแล

## งานเบื้องหลัง

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | ที่ที่งานเบื้องหลังรออยู่: `database`, `redis`, `sqs` หรือ `sync` เมื่อเป็น `sync` จะไม่มีอะไรรอ งานทำระหว่างคำขอที่เรียกมัน และไม่ต้องมีตัวประมวลผลคิว ทั้ง `.env.example` และอิมเมจคอนเทนเนอร์ที่เผยแพร่ตั้งค่านี้เป็น `sync` |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | ชื่อคิวของแต่ละลำดับความสำคัญทั้งสามที่ Monica ส่งงานเข้าไป เปลี่ยนชื่อขณะที่คิวนั้นว่าง แล้วรีสตาร์ตตัวประมวลผล |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | ที่บันทึกงานที่ล้มเหลว |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | ฐานข้อมูลหลัก, `jobs`, `default`, `90` | คิว `database`: การเชื่อมต่อ ตาราง คิวเริ่มต้น และจำนวนวินาทีก่อนที่งานซึ่งยังไม่เสร็จจะถูกลองใหม่ |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | เช่นเดียวกันสำหรับคิว `redis` |

การตั้งค่าเหล่านี้ไม่มีอันใดเปลี่ยนได้จากพื้นที่ผู้ดูแล

## อีเมล

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ | พื้นที่ผู้ดูแล |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | ตัวที่ส่งอีเมล: `smtp`, `resend`, `sendmail` หรือ `ses` `log` ไม่ส่งอะไรและเขียนทุกอีเมลลงบันทึก | ใช่ |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | เซิร์ฟเวอร์ SMTP | ใช่ |
| `MAIL_SCHEME` | ไม่มี | รูปแบบของการเชื่อมต่อ SMTP เช่น `smtps` | ใช่ |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | ไม่มี | บัญชีของเซิร์ฟเวอร์ SMTP จากผู้ให้บริการอีเมลของคุณ | ใช่ |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, ค่าของ `APP_NAME` | ที่อยู่และชื่อที่ใช้ส่งอีเมล | ใช่ |
| `RESEND_API_KEY` | ไม่มี | คีย์ของบัญชี Resend ของคุณ จากแดชบอร์ดของมัน เมื่อ `MAIL_MAILER` เป็น `resend` | ใช่ |
| `RESEND_WEBHOOK_SECRET` | ไม่มี | ความลับสำหรับลงนามของเว็บฮุก Resend จากแดชบอร์ดของมัน หากไม่มี รายงานการส่งที่ Resend ส่งมาจะถูกละเลย | ใช่ |
| `MAIL_URL` | ไม่มี | การเชื่อมต่อ SMTP ทั้งหมดในรูปที่อยู่เดียว | ไม่ |
| `MAIL_EHLO_DOMAIN` | โฮสต์ของ `APP_URL` | ชื่อที่ Monica ใช้แนะนำตัวกับเซิร์ฟเวอร์ SMTP | ไม่ |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | คำสั่งของตัวส่ง `sendmail` | ไม่ |
| `MAIL_LOG_CHANNEL` | ไม่มี | ช่องบันทึกที่ตัวส่ง `log` เขียนลง | ไม่ |

ตัวส่ง `ses` ใช้การตั้งค่า `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` และ `AWS_DEFAULT_REGION` ที่ระบุไว้ในหัวข้อไฟล์

## ไฟล์

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ | พื้นที่ผู้ดูแล |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | ที่เก็บไฟล์ที่อัปโหลด: `local` คือโฟลเดอร์ `storage/app/private` ของการติดตั้ง `s3` คือบักเก็ต | ไม่ |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | ไม่มี | ข้อมูลประจำตัวของบักเก็ต จากผู้ให้บริการพื้นที่เก็บข้อมูลของคุณ | ไม่ |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | ไม่มี | บักเก็ตและภูมิภาคของมัน | ไม่ |
| `AWS_ENDPOINT` | ไม่มี | ที่อยู่ของบริการพื้นที่เก็บข้อมูลที่เข้ากันได้กับ S3 และไม่ใช่ของ Amazon | ไม่ |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | ตั้งเป็น `true` สำหรับบริการเช่น MinIO | ไม่ |
| `AWS_URL` | ไม่มี | ที่อยู่สาธารณะของบักเก็ต เมื่อต่างจากเอนด์พอยต์ | ไม่ |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | การอัปโหลดครั้งเดียวที่ใหญ่ที่สุด ให้ต่ำกว่า `upload_max_filesize` และ `post_max_size` ในการตั้งค่า PHP | ใช่ |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | ไม่มี | ด้านที่ยาวที่สุด เป็นพิกเซล ที่รูป JPEG, PNG หรือ WebP ซึ่งเพิ่มในฟิลด์ภาพเก็บไว้ได้ รูปที่ใหญ่กว่าจะถูกย่อและบันทึกเป็น WebP โดยไม่มีข้อมูล EXIF และไม่เก็บต้นฉบับไว้ ถ้าว่างไว้จะเก็บทุกรูปตามที่อัปโหลด | ไม่ |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | ไฟล์ที่ไม่มีอะไรชี้ถึงถูกเก็บไว้กี่วันก่อนถูกลบ ให้ตั้งตั้งแต่ 30 ขึ้นไป ซึ่งเป็นจำนวนวันที่ระเบียนที่ลบแล้วรออยู่ในถังขยะ | ใช่ |

## การเข้าสู่ระบบ

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ | พื้นที่ผู้ดูแล |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | ให้ใครสร้างบัญชีได้หรือไม่ คนที่มีบัญชีอยู่แล้วไม่ได้รับผลกระทบ | ใช่ |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | ให้ผู้เยี่ยมชมทิ้งที่อยู่อีเมลไว้เพื่อรอบัญชีได้หรือไม่ ขณะที่การลงทะเบียนปิดอยู่ ผู้ดูแลอนุญาตให้พวกเขาเข้าจาก **ลิสต์รอคิว** ในพื้นที่ผู้ดูแล | ใช่ |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | ให้ใครเข้าสู่ระบบด้วยลิงก์ที่ส่งทางอีเมลได้หรือไม่ | ใช่ |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | ลิงก์เข้าสู่ระบบใช้ได้นานเท่าใด | ใช่ |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | คนที่ติ๊ก “จำฉันไว้” อยู่ในระบบได้นานเท่าใด | ใช่ |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | การยืนยันตัวตนมีผลกี่วินาที ก่อนที่การเปลี่ยนแปลงสำคัญจะขอใหม่ | ไม่ |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile กันหุ่นยนต์ออกจากฟอร์มสาธารณะหรือไม่ | ไม่ |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | ไม่มี | คีย์ของวิดเจ็ต Turnstile ของคุณ จากแดชบอร์ด Cloudflare | ไม่ |
| `PASSKEYS_USER_HANDLE_SECRET` | ค่าของ `APP_KEY` | ความลับที่พาสคีย์อาศัย ดูคีย์เข้ารหัสด้านบนก่อนเปลี่ยน `APP_KEY` | ไม่ |

### เข้าสู่ระบบด้วยผู้ให้บริการภายนอก

ผู้ให้บริการจะถูกเสนอเมื่อกรอกครบทุกการตั้งค่าของมัน สร้างตัวระบุไคลเอนต์และความลับในคอนโซลของผู้ให้บริการเอง และลงทะเบียน `/sso/{name}/callback` ที่นั่นเป็นที่อยู่สำหรับส่งกลับ ต่อท้ายที่อยู่ของอินสแตนซ์คุณ การตั้งค่าเหล่านี้ทั้งหมดเปลี่ยนได้จากพื้นที่ผู้ดูแล

| ผู้ให้บริการ | `{name}` | การตั้งค่า |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` และ `ENTRA_TENANT` (ค่าเริ่มต้น `common` ซึ่งรับบัญชี Microsoft ทุกบัญชี) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` และ `OKTA_AUTH_SERVER` สำหรับเซิร์ฟเวอร์การอนุญาตแบบกำหนดเอง |
| ผู้ให้บริการ OpenID Connect รายอื่น | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (ชื่อบนปุ่ม), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` หรือ `APPLE_CLIENT_SECRET` แทนคีย์ |

Apple ต้องใช้แพ็กเกจ `socialiteproviders/apple` ซึ่งอิมเมจคอนเทนเนอร์ที่เผยแพร่ไม่มี หากไม่มีแพ็กเกจนี้ จะไม่เสนอ Apple

ผู้ให้บริการแต่ละรายยังอ่านที่อยู่สำหรับส่งกลับที่คุณแทบไม่ต้องตั้ง และพื้นที่ผู้ดูแลเปลี่ยนไม่ได้: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`

## การเตือนและการแจ้งเตือน

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ | พื้นที่ผู้ดูแล |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | เตรียมวันที่ของการเตือนล่วงหน้าได้ไกลเท่าใด | ใช่ |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | ลองส่งการแจ้งเตือนที่ถูกปฏิเสธกี่ครั้ง | ใช่ |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | ล้มเหลวกี่ครั้งจึงปิดช่องทาง | ใช่ |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | เก็บการแจ้งเตือนไว้นานเท่าใด | ใช่ |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | รหัสที่พิสูจน์หมายเลขโทรศัพท์ใช้ได้นานเท่าใด | ไม่ |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | รหัสหนึ่งให้ลองได้กี่ครั้ง | ไม่ |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | ส่งรหัสได้กี่ครั้ง | ไม่ |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | ต้องรอกี่วินาทีก่อนขอรหัสอีกครั้ง | ไม่ |
| `TELEGRAM_BOT_TOKEN` | ไม่มี | โทเค็นของบอท Telegram ของอินสแตนซ์คุณ จาก BotFather | ใช่ |
| `TELEGRAM_BOT_URL` | ไม่มี | ที่อยู่สาธารณะของบอท เช่น `https://t.me/YourBot` | ใช่ |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | ไม่มี | ความลับที่พิสูจน์ว่าการเรียกมาจาก Telegram จริง สร้างด้วย `openssl rand -hex 32` | ใช่ |
| `VONAGE_KEY`, `VONAGE_SECRET` | ไม่มี | ข้อมูลประจำตัวของบัญชี Vonage ของคุณ สำหรับข้อความ SMS ผู้ที่รันอินสแตนซ์จ่ายสำหรับสิ่งที่ส่ง | ใช่ |
| `VONAGE_SMS_FROM` | ไม่มี | ผู้ส่งที่ผู้รับเห็น บางประเทศปฏิเสธผู้ส่งที่ไม่ใช่หมายเลขจริง | ใช่ |

Telegram ต้องใช้แพ็กเกจ `laravel-notification-channels/telegram` และข้อความ SMS ต้องใช้ `laravel/vonage-notification-channel` อิมเมจคอนเทนเนอร์ที่เผยแพร่ไม่มีทั้งสองอย่าง หากไม่มีแพ็กเกจของมัน ช่องทางนั้นจะปรากฏในรายการและบอกว่าใช้ไม่ได้

## API ผู้ช่วย และโทรศัพท์

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ | พื้นที่ผู้ดูแล |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | หนึ่งหน้าของรายการ API มีกี่รายการ เมื่อผู้เรียกไม่ได้ขออะไร | ใช่ |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | หน้าที่ใหญ่ที่สุดที่ผู้เรียกขอได้ | ใช่ |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | ตัวเลขสองค่าเดียวกันสำหรับรายการสรุปผู้ติดต่อ | ไม่ |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | เก็บกิจกรรมของการเชื่อมต่อไว้กี่วัน ได้แก่ทุกคำขอที่คีย์ API แอปที่เชื่อมต่อ และผู้ช่วย AI ทำ ค่า `MONICA_MCP_CALL_RETENTION_IN_DAYS` ที่เก่ากว่ายังถูกอ่านเมื่อไม่ได้ตั้งค่านี้ | ไม่ |
| `LARAVELSABRE_ENABLED` | `true` | โทรศัพท์และแอปอื่นซิงก์ผ่าน CardDAV และ CalDAV ได้หรือไม่ | ไม่ |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | ไม่มี | รุ่นเก่าที่สุดของแอปมือถือแต่ละแอปที่อินสแตนซ์ยอมรับ เช่น `1.2.0` ถ้าว่างจะรับทุกรุ่น | ไม่ |

คีย์ที่ลงนามโทเค็นของผู้ช่วยที่เชื่อมต่อคือสองไฟล์ `storage/oauth-private.key` และ `storage/oauth-public.key` `php artisan monica:setup` สร้างให้เมื่อไม่มี หากต้องการส่งคีย์ผ่านสภาพแวดล้อมแทน ให้ตั้ง `PASSPORT_PRIVATE_KEY` และ `PASSPORT_PUBLIC_KEY`

## การค้นหา

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | เสิร์ชเอนจิน: `database`, `meilisearch`, `typesense`, `algolia` หรือ `null` เพื่อปิดการค้นหา `database` ไม่ต้องมีอะไรเพิ่มและไม่ทนต่อการพิมพ์ผิด |
| `SCOUT_PREFIX` | ไม่มี | คำนำหน้าชื่อดัชนี เมื่อหลายอินสแตนซ์ใช้เอนจินเดียวกัน |
| `SCOUT_QUEUE` | `true` | ระเบียนถูกทำดัชนีเบื้องหลังหรือไม่ |
| `SCOUT_QUEUE_CONNECTION` | ค่าของ `QUEUE_CONNECTION` | การเชื่อมต่อคิวที่การทำดัชนีใช้ |
| `FULL_TEXT_INDEX` | `true` | เอนจิน `database` ใช้ดัชนีข้อความเต็มของ MySQL, MariaDB และ PostgreSQL หรือไม่ |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, ไม่มี | เซิร์ฟเวอร์ Meilisearch และคีย์ของมัน |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, ค่าตัวอย่าง | เซิร์ฟเวอร์ Typesense และคีย์ของมัน |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | ไม่มี | ตัวระบุของแอปพลิเคชัน Algolia ของคุณ |

หลังเลือกเอนจิน ให้รัน `php artisan monica:rebuild-search-index` Meilisearch, Typesense และ Algolia แต่ละตัวต้องใช้แพ็กเกจไคลเอนต์ และอิมเมจคอนเทนเนอร์ที่เผยแพร่ไม่มีเลยสักตัว การตั้งค่าเหล่านี้ไม่มีอันใดเปลี่ยนได้จากพื้นที่ผู้ดูแล

## บันทึกและรายงานข้อผิดพลาด

| การตั้งค่า | ค่าเริ่มต้น | หน้าที่ |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | ที่ที่บันทึกไป: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` หรือ `null` อิมเมจคอนเทนเนอร์ที่เผยแพร่ตั้งค่าเป็น `stderr` |
| `LOG_STACK` | `single` | ช่องที่ช่อง `stack` เขียนลง คั่นด้วยจุลภาค |
| `LOG_LEVEL` | `debug` | ข้อความที่ร้ายแรงน้อยที่สุดที่ถูกเก็บ `warning` หรือ `error` ทำให้ไฟล์เล็ก |
| `LOG_DAILY_DAYS` | `14` | ช่อง `daily` เก็บไว้กี่วัน |
| `SENTRY_LARAVEL_DSN` | ไม่มี | ที่อยู่ของโปรเจกต์ Sentry ของคุณ เมื่อตั้งแล้ว ข้อผิดพลาดจะถูกส่งไปที่นั่น `SENTRY_DSN` ถูกอ่านเมื่อค่านี้ว่าง |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | ไม่มี | สภาพแวดล้อมและรุ่นที่รายงานข้อผิดพลาดระบุ |
| `SENTRY_SAMPLE_RATE` | `1.0` | สัดส่วนของข้อผิดพลาดที่ถูกส่ง |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | ไม่มี | สัดส่วนของคำขอที่ถูกติดตามและทำโปรไฟล์ จะไม่ติดตามอะไรขณะที่ค่าว่าง |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, ไม่มี | Laravel Nightwatch เฝ้าดูอินสแตนซ์หรือไม่ และโทเค็นของบัญชี Nightwatch ของคุณ ขณะที่เปิดอยู่ ให้รัน `php artisan nightwatch:agent` ควบคู่กับแอปพลิเคชัน |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | สัดส่วนของคำขอที่ Nightwatch ติดตาม |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | สิ่งที่ฟอร์มส่งมาถูกเก็บไว้ในการติดตามหรือไม่ ให้ปิดไว้ เพราะฟอร์มที่ส่งถึง Monica คือสมุดที่อยู่ของใครสักคน |

การตั้งค่าเหล่านี้ไม่มีอันใดเปลี่ยนได้จากพื้นที่ผู้ดูแล

## การตั้งค่าสำหรับ monicahq.com เท่านั้น

การตั้งค่าเหล่านี้กำหนดสิ่งที่ monicahq.com ขาย อินสแตนซ์ที่โฮสต์เองจะไม่สนใจขีดจำกัดและไม่เสนอสิ่งใดขาย จึงให้ปล่อยไว้ไม่ต้องตั้ง

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`

ขีดจำกัดทั้งสี่และ `CASHIER_CURRENCY` ปรากฏบนหน้าจอ **การตั้งค่าอินสแตนซ์** ของพื้นที่ผู้ดูแล

## การตั้งค่าสำหรับการพัฒนาเท่านั้น

การตั้งค่าเหล่านี้มีไว้สำหรับคนที่ทำงานกับ Monica เอง ให้ปล่อยไว้ไม่ต้องตั้งบนอินสแตนซ์ที่ผู้คนใช้

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope เป็นเครื่องมือดีบัก ปิดไว้เป็นค่าเริ่มต้น: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`

## การตั้งค่าที่ปล่อยไว้ได้

Monica อ่านการตั้งค่าเหล่านี้ด้วย แต่ละอันปรับแต่งบริการที่กล่าวถึงข้างต้น หรือเชื่อมส่วนหนึ่งของเฟรมเวิร์ก และค่าเริ่มต้นของมันเหมาะกับอินสแตนซ์อยู่แล้ว มีรายการไว้เพื่อให้ทุกชื่อที่ Monica อ่านอยู่ในหน้านี้ ไฟล์ใต้ `config/` ในที่เก็บโค้ดบอกว่าแต่ละอันทำอะไร

- **การตรวจสอบความแท้** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`
- **เซสชัน** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`
- **แคช** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`
- **Redis** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`
- **บริการอีเมลอื่น** ซึ่งต้องใช้แพ็กเกจที่ Monica ไม่ได้ติดตั้ง `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`
- **คิวอื่น** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`
- **SQL Server** ซึ่ง Monica ไม่รองรับ `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`
- **Cloudflare** `LARAVEL_CLOUDFLARE_REPLACE_IP`
- **Octane** สำหรับอิมเมจ `main-octane-frankenphp` `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`
- **แอป MCP** `OPENAI_APPS_CHALLENGE_TOKEN` โทเค็นที่ OpenAI ให้เพื่อยืนยันโดเมนของเซิร์ฟเวอร์ MCP ปล่อยว่างไว้ เว้นแต่คุณเผยแพร่แอป
- **บันทึกกิจกรรม** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`
- **การค้นหา** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`
- **ข้อความ SMS** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`
- **Sentry** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`
