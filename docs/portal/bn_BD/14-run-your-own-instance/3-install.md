---
id: hosting.install
title: Monica ইনস্টল করুন
description: প্রকাশিত ইমেজ থেকে Docker Compose দিয়ে, অথবা আপনার পরিচালিত সার্ভারে সোর্স থেকে একটি Monica ইনস্ট্যান্স ইনস্টল করুন, তারপর প্রথম অ্যাকাউন্ট তৈরি করুন।
slug: monica-install-korun
section: nijer-instans-chalan
last_updated: 2026-12-27
---

# Monica ইনস্টল করুন

এই পেজ আপনাকে একটি ফাঁকা সার্ভার থেকে এমন একটি ইনস্ট্যান্সে নিয়ে যায় যেখানে আপনি সাইন-ইন করতে পারেন। সেখানে পৌঁছানোর তিনটি উপায় দেখানো হয়েছে: Docker Compose দিয়ে প্রকল্পের প্রকাশিত ইমেজ থেকে, সোর্স থেকে নিজের সাজানো সার্ভারে, অথবা একটি হোস্টিং সরবরাহকারীর মাধ্যমে।

*নিজে হোস্ট করা ইনস্ট্যান্সের পরিচালকদের জন্য।*

## ইনস্টলের একটি উপায় বেছে নিন

সবকটি উপায়েই একই Monica পাবেন। তফাত শুধু এই যে, আপনাকে কী দেখে রাখতে হবে।

- **Docker Compose।** ইমেজে PHP, ওয়েব সার্ভার আর Monica নিজেই থাকে। আপনি দুটি ফাইল লিখে চারটি কনটেইনার চালু করেন। আপনার সার্ভারে Docker আগে থেকেই চললে, বা নিজে PHP ইনস্টল করতে না চাইলে এটি বেছে নিন।
- **সোর্স থেকে।** আপনি PHP, একটি ওয়েব সার্ভার ও একটি ডেটাবেস ইনস্টল করেন, তারপর কোড এনে তা বিল্ড করেন। সার্ভারে আপনি আগে থেকেই PHP অ্যাপ্লিকেশন চালালে এবং Monica-কে সেগুলির পাশে রাখতে চাইলে এটি বেছে নিন।
- **হোস্টিং সরবরাহকারীর কাছ থেকে।** কিছু সরবরাহকারী Monica-র তৈরি করা ডিপ্লয়মেন্ট দেয়। ফাইল আপনাকে নিজে লিখতে হয় না, কিন্তু সেই সেটআপ Monica দল নয়, সরবরাহকারীই রক্ষণাবেক্ষণ করে। যাঁরা একটি দেন:
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) ডেটাবেস, কিউ ওয়ার্কার ও শিডিউলারসহ Docker Compose সংস্করণ চালায়, আর আপনাকে একটি ব্যক্তিগত HTTPS ঠিকানা দেয়।
  - [Pethost](https://pethost.dev/templates/monica/) PostgreSQL, একটি কিউ ওয়ার্কার ও একটি শিডিউলারসহ Monica চালায়। ইনস্ট্যান্স চালু হওয়ার আগেই এটি আপনার প্রশাসক অ্যাকাউন্ট তৈরি করে দেয় এবং সার্বজনীন নিবন্ধন বন্ধ রাখে।

## শুরু করার আগে

যে উপায়ই বেছে নিন, তিনটি জিনিস দরকার।

- **HTTPS দিয়ে চলা একটি ঠিকানা।** Monica তার প্রতিটি লিঙ্ক `https` দিয়ে লেখে, আর পাসকি কেবল নিরাপদ ঠিকানায় কাজ করে। এই পেজে `https://monica.example.com` ব্যবহার করা হয়েছে। যেখানেই এটি দেখবেন, সেখানে নিজের ঠিকানা বসান।
- **ওই ঠিকানার জন্য HTTPS-এ সাড়া দেওয়ার কিছু।** Docker Compose-এ এটি কনটেইনারের সামনের একটি রিভার্স প্রক্সি। সোর্স থেকে ইনস্টলে এটি আপনার ওয়েব সার্ভার, সার্টিফিকেটসহ।
- **একটি এনক্রিপশন কী।** Monica যা সংরক্ষণ করে তার একটি অংশ এটি দিয়ে এনক্রিপ্ট করে। এখনই একটি তৈরি করে রেখে দিন:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
কীটির একটি কপি সার্ভারের বাইরে রাখুন। এটি হারিয়ে গেলে Monica যা এনক্রিপ্ট করেছিল তা আর পড়া যাবে না, আর কোনো ডেটাবেস ব্যাকআপ তা ফিরিয়ে আনতে পারবে না। কীটি কী রক্ষা করে তা @doc(hosting.configuration) বলে।
:::

## Docker Compose দিয়ে ইনস্টল

সার্ভারে Compose প্লাগইনসহ Docker লাগবে। প্রকল্পটি তার ইমেজ GitHub কনটেইনার রেজিস্ট্রিতে `ghcr.io/monicahq/monica` নামে প্রকাশ করে। এই পেজে `main-apache` লেবেল ব্যবহার করা হয়েছে, যাতে Apache ওয়েব সার্ভারসহ Monica-র বর্তমান সংস্করণ থাকে।

ইনস্ট্যান্সটি চারটি কনটেইনার দিয়ে তৈরি, সবকটি একটি ফাইলে বর্ণিত:

- `app` ব্রাউজারকে উত্তর দেয়। চালু হওয়ার সময় এটি ডেটাবেসকেও হালনাগাদ করে।
- `queue` ব্যাকগ্রাউন্ডের কাজ করে, যেমন ইমেইল পাঠানো।
- `cron` নির্দিষ্ট সময়ে চলা কাজ শুরু করে, যেমন অনুস্মারক।
- `database` একটি MySQL সার্ভার।

প্রথম তিনটি একই ইমেজ চালায় এবং অবশ্যই একই সেটিং পাবে, সবার আগে কীটি। নিচের ফাইলগুলি সেটির ব্যবস্থা করে।

::::steps
:::step title="একটি ফোল্ডার তৈরি করুন"
সার্ভারে ইনস্ট্যান্সের জন্য একটি ফোল্ডার তৈরি করুন, এবং সেখান থেকে কাজ করুন।

```
mkdir monica
cd monica
```
:::

:::step title="সেটিং লিখুন"
ওই ফোল্ডারে `.env` নামের একটি ফাইল তৈরি করুন। তাতে আপনার নিজের কী, ঠিকানা ও ডেটাবেস পাসওয়ার্ড বসান। অক্ষর ও অঙ্ক দিয়ে তৈরি একটি লম্বা পাসওয়ার্ড বেছে নিন।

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

:::step title="Compose ফাইল লিখুন"
এর পাশে `compose.yaml` নামের একটি ফাইল তৈরি করুন।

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

:::step title="ইনস্ট্যান্স চালু করুন"
কনটেইনারগুলি চালু করুন, তারপর প্রথমটি কীভাবে ডেটাবেস প্রস্তুত করে তা দেখুন।

```
docker compose up -d
docker compose logs -f app
```

প্রথমবার চালু হতে এক-দুই মিনিট লাগে। লগে Apache চালু হয়েছে দেখালে লগ ছেড়ে বেরোতে Ctrl+C চাপুন। কনটেইনারগুলি চলতেই থাকে।
:::

:::step title="সামনে HTTPS বসান"
`app` কনটেইনার সার্ভারের 8080 পোর্টে শোনে, শুধু সার্ভারের নিজের জন্য। আপনার রিভার্স প্রক্সিকে সেদিকে নির্দেশ করুন। Caddy নিজেই সার্টিফিকেট জোগাড় করে, তাই তার ক্ষেত্রে পুরো কনফিগারেশন হলো:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

`https://monica.example.com` খুলুন। Monica-র সাইন-ইন স্ক্রিন দেখতে পাবেন।

### দুটি ফাইল কী ঠিক করে

- **`MONICA_SELF_HOSTED=true`** সিন্দুক, পরিচিতি ও সংরক্ষণের সীমা সরিয়ে দেয়। এটি না থাকলে monicahq.com-এর বিনামূল্যের প্ল্যানের সীমা প্রতিটি অ্যাকাউন্টে খাটে।
- **`APP_TRUSTED_PROXIES=*`** Monica-কে বলে, প্রতিটি অনুরোধ সম্পর্কে রিভার্স প্রক্সি যা বলে তা বিশ্বাস করতে। এখানে এটি নিরাপদ, কারণ পোর্টটি শুধু সার্ভারের নিজের জন্য খোলা, তাই কেবল আপনার প্রক্সিই কনটেইনারে পৌঁছাতে পারে। পোর্ট আরও বেশি খুলে দিলে তার বদলে আপনার প্রক্সির ঠিকানা দিন।
- **`QUEUE_CONNECTION=database`** ব্যাকগ্রাউন্ডের কাজ `queue` কনটেইনারের হাতে দেয়। শুধু ইমেজ থাকলে মানুষ স্ক্রিনে অপেক্ষা করতে করতেই সেই কাজ হতো।
- **`storage` ভলিউম** মানুষের সংযুক্ত করা ফাইল আর Monica নিজের জন্য যে কী তৈরি করে সেগুলি রাখে। `database` ভলিউম বাকি সবকিছু রাখে। যেকোনো একটি সরালে ডেটা নষ্ট হয়।

:::warning
`docker compose down` আপনার ডেটা রেখে দেয়। `docker compose down --volumes` দুটি ভলিউমই মুছে ফেলে, আর সঙ্গে ইনস্ট্যান্সের প্রতিটি অ্যাকাউন্টও।
:::

`.env`-এ কোনো সেটিং বদলালে আবার `docker compose up -d` চালান। Compose নতুন মান দিয়ে কনটেইনারগুলি আবার তৈরি করে।

Monica-র কোনো কমান্ড চালাতে, যেমন প্রশাসক ঠিক করার কমান্ড, তা `app` কনটেইনারে চালান:

```
docker compose exec app php artisan monica:list-flags
```

### Monica তার স্টোরেজে লিখতে না পারলে

Monica কনটেইনারের ভেতরে `www-data` ব্যবহারকারী হিসেবে চলে। 16 ডিসেম্বর 2026-এর আগে প্রকাশিত ইমেজগুলি অন্য একজন ব্যবহারকারী ব্যবহার করত, আর `storage` ভলিউমের ফাইলগুলি এখনও সেই ব্যবহারকারীর মালিকানায় আছে। এমন ইমেজ থেকে আপডেট করার পর `app` কনটেইনার বারবার রিস্টার্ট হয়, আর তার লগে লেখা থাকে যে Monica তার স্টোরেজে লিখতে পারছে না।

ফাইলগুলির মালিকানা নতুন ব্যবহারকারীকে দিন, তারপর Monica আবার চালু করুন:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

এতে ফাইলের মালিক বদলায়, ভেতরের বিষয়বস্তু নয়। পুরোনো ইমেজ দিয়ে তৈরি ভলিউমের ব্যাকআপ পুনরুদ্ধার করার পরও একই কাজ করুন।

### FrankenPHP দিয়ে Monica লোড করা রাখুন

`main-apache` ইমেজ প্রতিটি অনুরোধের জন্য Monica আবার চালু করে। প্রকল্পটি `main-octane-frankenphp`-ও প্রকাশ করে, যা Monica একবার চালু করে, মেমোরিতে রেখে দেয় এবং প্রতিটি অনুরোধের উত্তর সেখান থেকেই দেয়। এই বারবার করা কাজ থেকে সার্ভারকে বাঁচাতে চাইলে এটি বেছে নিন। পরিবর্তনের কোনো কারণ না থাকলে `main-apache`-এই থাকুন: দুটোই একই Monica চালায়।

এই ইমেজ শুধু ব্রাউজারের অনুরোধের উত্তর দেয়, আর কিছু নয়। `queue` ও `cron` কনটেইনার `main-apache` ইমেজেই থাকে। `compose.yaml`-এ নতুন ইমেজটি `app`-কে দিন, আর বাকি দুটিতে আগেরটির নাম লিখুন:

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

শুধু `image` লাইনগুলি বদলান, ফাইলের বাকি অংশ যেমন আছে তেমন রাখুন। তারপর `docker compose up -d` চালান। আপনার ডেটা যেখানে আছে সেখানেই থাকে, আর আগের লাইনগুলি ফিরিয়ে দিলে আপনি আগের অবস্থায় ফিরে যেতে পারেন।

## সোর্স থেকে ইনস্টল

### সার্ভারের যা লাগে

| সফটওয়্যার | সংস্করণ | কীসের জন্য |
| --- | --- | --- |
| PHP | 8.4 বা তার পরের, PHP-FPM সহ | Monica চালায় |
| Composer | 2 | PHP প্যাকেজ ইনস্টল করে |
| Bun | `package.json`-এর `packageManager`-এ উল্লিখিত সংস্করণ | স্টাইল ও স্ক্রিপ্ট বিল্ড করে, একবার |
| Git | যেকোনো সাম্প্রতিক সংস্করণ | কোড আনে |
| একটি ওয়েব সার্ভার | nginx, Apache বা Caddy | HTTPS-এ সাড়া দেয় এবং অনুরোধ PHP-র কাছে দেয় |
| একটি ডেটাবেস | SQLite, MySQL, MariaDB বা PostgreSQL | মানুষ যা লিপিবদ্ধ করে সব রাখে |

PHP-র এক্সটেনশনও লাগে, যার মধ্যে `bcmath`, `curl`, `intl`, `mbstring` ও `sodium`। সেই তালিকা হাতে মিলিয়ে দেখতে হবে না: নিচের ধাপগুলির একটি কমান্ড বলে দেয় কোনগুলি নেই। Composer আরও তিনটি পরীক্ষা করে না, যেগুলি প্রকাশিত ইমেজে আছে, তাই সেগুলিও ইনস্টল করুন: `gd`, `zip`, আর আপনার ডেটাবেসের PDO ড্রাইভার (`pdo_sqlite`, `pdo_mysql` বা `pdo_pgsql`)। আপনার PHP-তে কী আছে তা `php -m` দেখায়।

ধাপগুলি Monica-কে `/var/www/monica`-এ ইনস্টল করে এবং ধরে নেয় ওয়েব সার্ভার `www-data` ব্যবহারকারী হিসেবে চলে। আপনার সার্ভার অনুযায়ী দুটিই বদলে নিন।

::::steps
:::step title="কোড আনুন"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="PHP প্যাকেজ ইনস্টল করুন"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

প্রথম কমান্ডটি দেখায় আপনার PHP-তে কী নেই। যে এক্সটেনশনগুলি নেই সেগুলি ইনস্টল করুন, তারপর দ্বিতীয়টি চালান।
:::

:::step title="সেটিং লিখুন"
উদাহরণ ফাইলটি কপি করুন, তারপর `.env` একটি এডিটরে খুলুন।

```
cp .env.example .env
```

এই লাইনগুলি বদলান:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

`MONICA_SELF_HOSTED=true` উদাহরণ ফাইলে যেমন আছে তেমনই রাখুন। এটি সিন্দুক, পরিচিতি ও সংরক্ষণের সীমা সরিয়ে দেয়।

উদাহরণ ফাইলে SQLite ব্যবহার করা হয়েছে, যার জন্য কোনো ডেটাবেস সার্ভার লাগে না। MySQL, MariaDB বা PostgreSQL ব্যবহার করতে `DB_CONNECTION` ঠিক করুন এবং তার নিচের `DB_` লাইনগুলি পূরণ করুন। প্রতিটি সেটিং @doc(hosting.configuration)-এ তালিকাভুক্ত।
:::

:::step title="স্টাইল ও স্ক্রিপ্ট বিল্ড করুন"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="ডেটাবেস ও অ্যাপ্লিকেশন প্রস্তুত করুন"
সেটআপ কমান্ডের দুটি অংশ এই ক্রমে চালান।

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

প্রথমটি storage ফোল্ডারের লিঙ্ক তৈরি করে, AI সহায়কদের টোকেনে স্বাক্ষর দেওয়া কী তৈরি করে, এবং কনফিগারেশন কম্পাইল করে। দ্বিতীয়টি টেবিল তৈরি করে এবং রেফারেন্স ডেটা পূরণ করে, যেমন মার্কেটপ্লেসের বিভাগ। ডেটাবেস তখনও চালু হতে থাকলে দুটিই এক মিনিট পর্যন্ত অপেক্ষা করে, আর SQLite ফাইল না থাকলে তৈরি করে।
:::

:::step title="ওয়েব সার্ভারকে ফাইল দিন"
ওয়েব সার্ভারকে দুটি ফোল্ডারে লিখতে পারতে হবে, আর SQLite ব্যবহার করলে ডেটাবেস ফোল্ডারেও।

```
chown -R www-data:www-data storage bootstrap/cache database
```

এখন থেকে প্রতিটি `php artisan` কমান্ড ওই ব্যবহারকারী হিসেবে চালান, সামনে `sudo -u www-data` বসিয়ে। অন্য ব্যবহারকারী হিসেবে চালানো কমান্ড এমন ফাইল রেখে যায় যাতে ওয়েব সার্ভার লিখতে পারে না।
:::
::::

:::note
Monica তার কনফিগারেশন কম্পাইল করে রাখে। `.env` সম্পাদনা করলে প্রতিবার আবার `sudo -u www-data php artisan monica:setup --build --force` চালান, তারপর কিউ ওয়ার্কার পুনরায় চালু করুন।
:::

### ওয়েব সার্ভারকে Monica-র দিকে নির্দেশ করুন

ওয়েব সার্ভারকে `public` ফোল্ডার, আর অন্য কোনো ফোল্ডার নয়, পরিবেশন করতে হবে, এবং ফাইল নয় এমন প্রতিটি অনুরোধ `index.php`-তে পাঠাতে হবে। PHP-FPM-সহ nginx-এর জন্য একটি সাইট এরকম দেখায়:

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

PHP-FPM সকেটের পথ আপনার সিস্টেমের ওপর নির্ভর করে। nginx ও PHP ডিফল্টে শুধু ছোট আপলোড গ্রহণ করে, তাই মানুষ যে আকারের ফাইল সংযুক্ত করবে সে অনুযায়ী nginx-এর `client_max_body_size` এবং PHP-র `upload_max_filesize` ও `post_max_size` বাড়ান। তারপর একটি সার্টিফিকেট যোগ করুন, যেমন Certbot দিয়ে, যাতে ঠিকানাটি HTTPS-এ সাড়া দেয়।

:::warning
ওয়েব সার্ভারকে কখনো `/var/www/monica` ফোল্ডারেই নির্দেশ করবেন না। ওই ফোল্ডারে আপনার কী ও পাসওয়ার্ডসহ `.env` আছে, আর ওয়েব সার্ভার তা যে চাইবে তাকেই দিয়ে দেবে।
:::

### ব্যাকগ্রাউন্ডের কাজ চালু রাখুন

ওয়েব সার্ভারের পাশে দুটি জিনিস চলতে হবে। এগুলি ছাড়া কোনো ইমেইল বেরোয় না এবং কোনো অনুস্মারক পাঠানো হয় না।

**কিউ ওয়ার্কার** এমন একটি প্রসেস যা কখনো থামে না। আপনার সিস্টেমকে এটি চালু রাখতে দিন। systemd দিয়ে `/etc/systemd/system/monica-queue.service` তৈরি করুন:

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

তারপর এটি চালু করুন, এখন এবং প্রতিটি বুটে:

```
systemctl enable --now monica-queue
```

**শিডিউলার** এমন একটি কমান্ড যা cron প্রতি মিনিটে চালায়। `crontab -u www-data -e` দিয়ে ওয়েব সার্ভার ব্যবহারকারীর crontab খুলে এই লাইনটি যোগ করুন:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

`https://monica.example.com` খুলুন। Monica-র সাইন-ইন স্ক্রিন দেখতে পাবেন।

## ইনস্টলের পর

আপনার হোস্টিং সরবরাহকারী যদি আপনার প্রশাসক অ্যাকাউন্ট আগেই তৈরি করে দিয়ে থাকে, তবে সেটআপের সময় যে ইমেইল ঠিকানা ও পাসওয়ার্ড বেছেছিলেন তা দিয়ে সাইন-ইন করুন। নিচের তিনটি ধাপ বাদ দিন।

কারও অ্যাকাউন্ট এখনও না থাকলে প্রথম প্রশাসক তৈরি করতে এই ধাপগুলি অনুসরণ করুন।

::::steps
:::step title="অ্যাকাউন্ট তৈরি করুন"
ব্রাউজারে আপনার ইনস্ট্যান্স খুলে সাইন আপ করুন। @doc(start.create-account) ধাপে ধাপে দেখায়।
:::

:::step title="ইমেইল ঠিকানা নিশ্চিত করুন"
Monica আপনার ঠিকানা নিশ্চিত করতে একটি লিঙ্ক ইমেইল করে। নতুন ইনস্ট্যান্স কোনো ইমেইল পাঠায় না: প্রতিটি ইমেইল সে তার লগে লেখে। লিঙ্কটি সেখানে পড়ুন, আর যে ব্রাউজারে সাইন আপ করেছেন সেটিতে খুলুন।

Docker Compose-এ:

```
docker compose logs queue app
```

সোর্স থেকে ইনস্টলে লগ হলো `storage/logs/laravel.log` ফাইল। `Confirm my email address:` দিয়ে শুরু হওয়া লাইনটি খুঁজুন। কিউ ওয়ার্কার এটি লেখে, তাই ওয়ার্কার চালু থাকলে তবেই এটি আসে।
:::

:::step title="নিজেকে প্রশাসক করুন"
@doc(admin.first-administrator) অনুসরণ করুন। Docker Compose-এ তা যে কমান্ড দেয়, তার সামনে `docker compose exec app` বসান।
:::
::::

নিজে Monica ইনস্টল করলে এই ডিফল্টগুলি খাটে। আপনার হোস্টিং সরবরাহকারী এগুলি বদলে দিতে পারে।

- **যে-ই পৌঁছাতে পারে সে-ই সাইন আপ করতে পারে।** নিবন্ধন ডিফল্টে খোলা। একজন প্রশাসক প্রশাসন এলাকা থেকে তা বন্ধ করেন: @doc(admin.configuration) দেখুন।
- **এটি কোনো ইমেইল পাঠায় না,** যতক্ষণ না আপনি `MAIL_MAILER` ও তার সঙ্গের সেটিংগুলি ঠিক করেন। @doc(hosting.configuration)-এর ইমেইল অংশে সেগুলি তালিকাভুক্ত।
- **কিছু সুবিধা বন্ধ থাকে।** যেগুলি এখনও তৈরি হচ্ছে সেগুলি ফ্ল্যাগের পেছনে থাকে, আর একটি বাদে প্রতিটি ফ্ল্যাগ নতুন ইনস্ট্যান্সে বন্ধ। কীভাবে চালু করবেন তা @doc(admin.flags) দেখায়।

## পরের ধাপ

- প্রশাসন এলাকা খুলতে @doc(admin.first-administrator)।
- প্রতিটি সেটিং ও তার ডিফল্টের জন্য @doc(hosting.configuration)।
- যে সুবিধাগুলি এখনও তৈরি হচ্ছে সেগুলি চালু করতে @doc(admin.flags)।

## রিলিজ আর্কাইভ যাচাই করুন

GitHub-এর প্রতিটি রিলিজে একটি আর্কাইভ ও দুটি ইনভেন্টরি থাকে। `monica-v1.2.3.tar.bz2` হল অ্যাপ্লিকেশন। `monica-v1.2.3.php.cdx.json` ও `monica-v1.2.3.js.cdx.json` অ্যাপ্লিকেশনে যে PHP প্যাকেজ ও JavaScript প্যাকেজ ব্যবহৃত হয়েছে সেগুলির তালিকা দেয়, সংস্করণ ও লাইসেন্সসহ। দুটি ইনভেন্টরিই CycloneDX ফরম্যাটে, যা নিরাপত্তা সরঞ্জাম পড়তে পারে।

আর্কাইভটি GitHub-এর একটি স্বাক্ষরিত বিবৃতি দ্বারা সমর্থিত। তাতে বলা থাকে কোন রিপোজিটরি ও কোন ওয়ার্কফ্লো ফাইলটি তৈরি করেছে, ফলে আপনি আসল রিলিজ আর কারও বদলানো কপির পার্থক্য বুঝতে পারেন। প্রতিটি ইনভেন্টরি অ্যাপ্লিকেশন আর্কাইভ সম্পর্কিত একটি স্বাক্ষরিত বিবৃতির ভেতরে থাকে। আপনি এটি [GitHub CLI](https://cli.github.com) দিয়ে যাচাই করেন। `v1.2.3`-এর জায়গায় আপনার ডাউনলোড করা রিলিজটি বসান।

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

প্রতিটি কমান্ড ফাইলটি যাচাই হয়েছে বলে জানায়, আর যাচাই না হলে ব্যর্থ হয়। ব্যর্থতার অর্থ ফাইলটি রিলিজ যা তৈরি করেছিল তা নয়, তাই এটি ইনস্টল করবেন না।

একটি ইনভেন্টরি রিলিজ যা তৈরি করেছিল তা-ই কি না যাচাই করতে, সেটিকে অ্যাপ্লিকেশন আর্কাইভ সম্পর্কিত বিবৃতিগুলির সঙ্গে মেলান। ফাইলটি সেগুলির একটির সঙ্গে মিললে কমান্ডটি `true` ছাপে। JavaScript ইনভেন্টরির জন্য `.js.cdx.json` ফাইল দিয়ে আবার চালান।

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
বিবৃতিগুলি শুধু প্রকাশ্য রিপোজিটরিতে তৈরি রিলিজের জন্য থাকে। অন্য কোথাও তৈরি রিলিজ, যেমন আপনার নিজের ফর্কে, ফাইলগুলি পায় কিন্তু বিবৃতিগুলি পায় না।
:::
