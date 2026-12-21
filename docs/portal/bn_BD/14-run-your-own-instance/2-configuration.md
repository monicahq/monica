---
id: hosting.configuration
title: কনফিগারেশন রেফারেন্স
description: একটি ইনস্ট্যান্স তার পরিবেশ থেকে যে সেটিংগুলি পড়ে, প্রতিটির ডিফল্ট মান, কাজ এবং প্রশাসন এলাকা থেকে তা বদলানো যায় কি না, সবই এখানে দেখে নিন।
slug: konfigurason-referens
section: nijer-instans-chalan
last_updated: 2026-12-20
---

# কনফিগারেশন রেফারেন্স

Monica তার পরিবেশ থেকে যত সেটিং পড়ে, তার প্রতিটি এখানে আছে: কী করে, ডিফল্ট মান কী, আর একজন প্রশাসক প্রশাসন এলাকা থেকে তা বদলাতে পারেন কি না। যে সেটিং ছাড়া ইনস্ট্যান্স চালুই হয় না, সেগুলি আগে এসেছে।

*নিজে হোস্ট করা ইনস্ট্যান্সের পরিচালকদের জন্য।*

## একটি সেটিং কীভাবে Monica-তে পৌঁছায়

Monica তার সেটিং পরিবেশ চলক (environment variable) থেকে পড়ে। সার্ভারে সেগুলি ইনস্টলেশনের মূল ফোল্ডারে `.env` নামের একটি ফাইলে লেখা হয়, `.env.example`-এর একটি কপি থেকে শুরু করে। কনটেইনারে সেগুলি কনটেইনারকে দেওয়া হয়।

প্রোডাকশনের জন্য প্রস্তুত করার সময় Monica তার কনফিগারেশন কম্পাইল করে রাখে। সার্ভারে কোনো মান বদলানোর পর আবার `php artisan monica:setup --build` চালান, তারপর কিউ ওয়ার্কারগুলি পুনরায় চালু করুন, কারণ ওয়ার্কার চালু হওয়ার সময় একবারই সেটিং পড়ে।

### প্রশাসন এলাকা আগে আসে

কিছু সেটিং প্রশাসন এলাকার **ইনস্ট্যান্স সেটিংস** স্ক্রিন থেকেও বদলানো যায়। কোনগুলি, তা প্রতিটি টেবিলের **প্রশাসন এলাকা** কলামে লেখা আছে। এগুলির ক্ষেত্রে:

- প্রশাসন এলাকা থেকে সংরক্ষণ করা মান পরিবেশের মানের চেয়ে অগ্রাধিকার পায়।
- প্রশাসন এলাকায় সেটিংটি ফিরিয়ে দিলে সংরক্ষিত মান সরে যায়, আর পরিবেশের মান আবার কার্যকর হয়।
- পরিবর্তন ওয়েব অ্যাপ্লিকেশনে সঙ্গে সঙ্গে পৌঁছায়, আর কিউ ওয়ার্কারে এক মিনিটের মধ্যে।

@doc(admin.configuration) স্ক্রিনটি ব্যাখ্যা করে।

## যে সেটিং প্রতিটি ইনস্ট্যান্সের দরকার

| সেটিং | ডিফল্ট | কী করে |
| --- | --- | --- |
| `APP_KEY` | নেই। **আবশ্যক** | ইনস্ট্যান্সের এনক্রিপশন কী। নিচে দেখুন। |
| `APP_URL` | `http://localhost`। **আবশ্যক** | ইনস্ট্যান্সের সার্বজনীন ঠিকানা, যেমন `https://monica.example.com`। Monica এর থেকেই নিজের লিঙ্ক তৈরি করে, আর পাসকি এর হোস্টের সঙ্গে বাঁধা থাকে। |
| `APP_ENV` | `production` | মানুষ যে ইনস্ট্যান্স ব্যবহার করে তার জন্য `production`। `local` ও `testing` ছাড়া অন্য মানে Monica প্রতিটি লিঙ্ক `https` দিয়ে লেখে, তাই ইনস্ট্যান্সটি HTTPS-এ চালাতে হবে। |
| `MONICA_SELF_HOSTED` | `false`। **আবশ্যক** | এটি `true` করুন। তখন অ্যাকাউন্টের সিন্দুক, পরিচিতি বা সংরক্ষণের কোনো সীমা থাকে না, কিছুই বিক্রির জন্য দেওয়া হয় না, আর AI সহায়কদের কোনো রেট সীমা থাকে না। এটি প্রশাসন এলাকায় দেখানো হয় এবং সেখানে বদলানো যায় না। |
| `DB_CONNECTION` | `sqlite` | ডেটা কোন ডেটাবেসে থাকবে: `sqlite`, `mysql`, `mariadb` বা `pgsql`। নিচে ডেটাবেস অংশ দেখুন। |
| `APP_TRUSTED_PROXIES` | নেই | **রিভার্স প্রক্সির পেছনে থাকলে আবশ্যক।** ইনস্ট্যান্সের সামনে থাকা প্রক্সিগুলির ঠিকানা বা পরিসর, কমা দিয়ে আলাদা করে, অথবা যে-ই সংযোগ করুক তাকে বিশ্বাস করতে `*`। এটি ছাড়া Monica প্রক্সিকেই দর্শক ধরে নেয় এবং অনুরোধ সম্পর্কে প্রক্সি যা বলে তা উপেক্ষা করে। |

### এনক্রিপশন কী

`APP_KEY` দিয়ে Monica তার ডেটাবেসে এনক্রিপ্ট করে রাখা সবকিছু এনক্রিপ্ট করে, প্রশাসন এলাকা থেকে সংরক্ষিত প্রতিটি সেটিং দিয়ে শুরু করে, আর ইমেইলে পাঠানো লিঙ্কে স্বাক্ষর দেয়।

যেকোনো একটি কমান্ডে একটি কী তৈরি করুন, এবং `base64:` উপসর্গটি রাখুন:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

ইনস্ট্যান্সের প্রতিটি প্রসেসকে একই কী দিন: ওয়েব অ্যাপ্লিকেশন, কিউ ওয়ার্কার ও শিডিউলার।

:::warning
`APP_KEY`-এর একটি কপি সার্ভারের বাইরে রাখুন। এটি হারিয়ে গেলে, বা নিচে বর্ণিত পদ্ধতিতে পুরোনোটি না রেখে বদলে ফেললে, প্রশাসন এলাকা থেকে সংরক্ষিত সেটিং এবং Monica যা কিছু এনক্রিপ্ট করেছিল তা আর পড়া যাবে না, আর কোনো ডেটাবেস ব্যাকআপ সেগুলি ফিরিয়ে আনতে পারবে না।
:::

কী বদলাতে চাইলে নতুনটি `APP_KEY`-এ আর পুরোনোটি `APP_PREVIOUS_KEYS`-এ রাখুন। Monica নতুন কী দিয়ে এনক্রিপ্ট করে, আর পুরোনো কী যা এনক্রিপ্ট করেছিল তা তখনও পড়তে পারে। `APP_PREVIOUS_KEYS`-এ কমা দিয়ে আলাদা করে একাধিক কী দেওয়া যায়।

পাসকি `PASSKEYS_USER_HANDLE_SECRET`-এর ওপর নির্ভর করে, যার মান আপনি না দিলে `APP_KEY`-এর মান হয়ে যায়। `APP_KEY` বদলানোর আগে `PASSKEYS_USER_HANDLE_SECRET`-এ পুরোনো কী বসিয়ে নিন, যাতে মানুষ আগে যেসব পাসকি নিবন্ধন করেছে সেগুলি তাদের তৈরির সময়ের গোপন মানই রাখে।

## অ্যাপ্লিকেশন

| সেটিং | ডিফল্ট | কী করে | প্রশাসন এলাকা |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | পেজের শিরোনাম ও ইমেইলে দেখানো নাম। | না |
| `APP_DEBUG` | `false` | স্ক্রিনে ত্রুটির বিস্তারিত দেখায়। মানুষ যে ইনস্ট্যান্স ব্যবহার করে তাতে এটি `false` রাখুন, কারণ ওই বিস্তারিতে আপনার কনফিগারেশনের অংশ থাকে। | না |
| `APP_LOCALE` | `en` | পাঠক কোন ভাষা চান তা কিছু না বললে যে ভাষা ব্যবহার হয়। | না |
| `APP_FALLBACK_LOCALE` | `en` | যে বাক্যের অনুবাদ নেই তার জন্য ব্যবহৃত ভাষা। | না |
| `APP_TRUSTED_HOSTS` | নেই | `APP_URL`-এর হোস্ট ও তার সাবডোমেইন ছাড়া আর যেসব হোস্টে ইনস্ট্যান্স সাড়া দেয় তাদের নামের রেগুলার এক্সপ্রেশন, কমা দিয়ে আলাদা করে। এটি দেওয়া হলে অন্য যেকোনো হোস্টের অনুরোধ প্রত্যাখ্যাত হয়। | না |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | ইনস্ট্যান্স Cloudflare দিয়ে চালালে এটি `true` করুন। তখন `APP_TRUSTED_PROXIES`-এর পাশাপাশি Cloudflare-এর ঠিকানা পরিসরও বিশ্বস্ত ধরা হয়। দুটির যেকোনোটি বদলানোর পর `php artisan cloudflare:reload` চালান। | না |
| `APP_PREVIOUS_KEYS` | নেই | `APP_KEY`-এর আগের মান, কমা দিয়ে আলাদা করে। | না |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down`-এর অবস্থা কোথায় রাখা হয়। | না |
| `MONICA_INSTANCE` | `APP_URL`-এর হোস্ট | `/api/status`-এ ইনস্ট্যান্স যে নামে নিজেকে জানায়। | না |
| `MONICA_VERSION` | ইনস্টল করা রিলিজ | `/api/status`-এ ইনস্ট্যান্স যে সংস্করণ জানায়। এটি ফাঁকা রাখুন। | না |
| `MONICA_COMMIT` | ইনস্টল করা কমিট | যে কমিটের সঙ্গে `monica:setup` তুলনা করে ঠিক করে রেফারেন্স ডেটা আবার ভরতে হবে কি না। এটি ফাঁকা রাখুন। | না |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | আপনার ইনস্ট্যান্সের ব্যবহারের শর্ত কোথায় আছে। | না |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | আপনার ইনস্ট্যান্সের গোপনীয়তা নীতি কোথায় আছে। | না |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | এই নির্দেশিকার হেডার যে সার্বজনীন সাইটে লিঙ্ক করে। | না |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | যে পেজ যে কেউ পড়তে পারে, অর্থাৎ এই নির্দেশিকা, ডেভেলপার ডকুমেন্টেশন ও মার্কেটপ্লেস, সার্চ ইঞ্জিন সেগুলি তালিকাভুক্ত করতে পারবে কি না। এটি যা-ই হোক, বাকি প্রতিটি পেজ বাদ থাকে। | না |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | নেই | একটি ভাগ করার লিঙ্কের দেখা কত দিন রাখা হয়। ফাঁকা রাখলে প্রতিটি দেখা রাখা হয়। | না |
| `MONICA_SUPPORT_ENABLED` | `false` | মানুষ Monica-র ভেতর থেকে প্রশাসকদের লিখতে পারবে কি না। | না |
| `MONICA_CHANGELOG_ENABLED` | `false` | ইনস্ট্যান্স ভোট ও মন্তব্যসহ নতুন কী দেখাবে কি না। | হ্যাঁ |

## ডেটাবেস

| সেটিং | ডিফল্ট | কী করে |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` বা `pgsql`। |
| `DB_DATABASE` | SQLite-এর জন্য `database/database.sqlite`, নইলে `laravel` | SQLite ফাইলের পথ, বা ডেটাবেসের নাম। |
| `DB_HOST` | `127.0.0.1` | ডেটাবেস সার্ভারের হোস্ট। |
| `DB_PORT` | `3306`, বা PostgreSQL-এর জন্য `5432` | ডেটাবেস সার্ভারের পোর্ট। |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, ফাঁকা | যে অ্যাকাউন্ট দিয়ে Monica সংযোগ করে। |
| `DB_URL` | নেই | উপরের সেটিংগুলির বদলে একটিমাত্র ঠিকানা হিসেবে পুরো সংযোগ। |
| `DB_SOCKET` | নেই | MySQL ও MariaDB-র জন্য একটি Unix সকেট। |
| `DB_CHARSET`, `DB_COLLATION` | MySQL ও MariaDB-র জন্য `utf8mb4` ও `utf8mb4_unicode_ci`, PostgreSQL-এর জন্য `utf8` | সংযোগের অক্ষরসংকেত ও কোলেশন। |
| `MYSQL_ATTR_SSL_CA` | নেই | TLS দিয়ে MySQL বা MariaDB-তে পৌঁছানোর জন্য সার্টিফিকেট অথরিটি ফাইল। |
| `DB_SSLMODE` | `prefer` | PostgreSQL কীভাবে TLS ব্যবহার করে। |
| `DB_FOREIGN_KEYS` | `true` | SQLite ফরেন কী বাধ্যতামূলক করবে কি না। এটি চালু রাখুন। |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | MySQL, MariaDB বা PostgreSQL-এ একটি স্মার্ট তালিকার পেছনের কোয়েরি বাতিল হওয়ার আগে কতক্ষণ চলতে পারে। SQLite-এ এমন কোনো সীমা নেই। |

এগুলির কোনোটিই প্রশাসন এলাকা থেকে বদলানো যায় না।

## সেশন ও ক্যাশ

| সেটিং | ডিফল্ট | কী করে |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | সেশন কোথায় রাখা হয়: `database`, `file`, `redis` বা `memcached`। |
| `SESSION_LIFETIME` | `120` | কোনো কাজ না করলে একটি সেশন কত মিনিট টিকে থাকে। |
| `SESSION_ENCRYPT` | `false` | সেশনের বিষয়বস্তু যেখানে রাখা হয় সেখানে এনক্রিপ্ট করা থাকবে কি না। |
| `SESSION_DOMAIN` | নেই | শুধু সাবডোমেইনের সঙ্গে সেশন কুকি ভাগ করতে দরকার। |
| `SESSION_SECURE_COOKIE` | নেই | সেশন কুকি শুধু HTTPS দিয়ে পাঠাতে এটি `true` করুন। |
| `SESSION_COOKIE` | অ্যাপ্লিকেশনের নাম, তারপর `-session` | সেশন কুকির নাম। |
| `CACHE_STORE` | `database` | ক্যাশ কোথায় রাখা হয়: `database`, `file`, `redis`, `memcached` বা `dynamodb`। |
| `CACHE_PREFIX` | `APP_NAME` থেকে তৈরি | একাধিক অ্যাপ্লিকেশন একটি ক্যাশ ভাগ করলেই শুধু দরকার। |
| `PENNANT_STORE` | `database` | ফ্ল্যাগের অবস্থা কোথায় রাখা হয়। যেমন আছে তেমন রাখুন। |
| `REDIS_CLIENT` | `phpredis` | যে PHP এক্সটেনশন দিয়ে Monica Redis-এ পৌঁছায়। যেমন আছে তেমন রাখুন। |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | ক্যাশ, সেশন বা কিউ Redis ব্যবহার করলে সেই Redis সার্ভার। |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | নেই | যে অ্যাকাউন্ট দিয়ে Monica Redis-এ সংযোগ করে। |
| `REDIS_URL` | নেই | একটিমাত্র ঠিকানা হিসেবে পুরো Redis সংযোগ। |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | নেই | Redis ক্যাশ তার মানগুলো যেভাবে সংরক্ষণ করে: `php`, `igbinary`, `msgpack` বা `json`, তারপর `lzf`, `zstd` বা `lz4`। আপনি যেটি বেছে নেবেন, PHP Redis এক্সটেনশন সেটি সহ তৈরি হতে হবে। যেকোনো একটি বদলানোর পর `php artisan cache:clear` চালান। |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | ক্যাশ বা সেশন Memcached ব্যবহার করলে সেই সার্ভার। |

এগুলির কোনোটিই প্রশাসন এলাকা থেকে বদলানো যায় না।

## ব্যাকগ্রাউন্ডের কাজ

| সেটিং | ডিফল্ট | কী করে |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | ব্যাকগ্রাউন্ডের কাজ কোথায় অপেক্ষা করে: `database`, `redis`, `sqs` বা `sync`। `sync` হলে কিছুই অপেক্ষা করে না: যে অনুরোধ কাজটি চেয়েছে সেই অনুরোধের সময়েই তা করা হয়, আর কোনো কিউ ওয়ার্কার লাগে না। `.env.example` ও প্রকাশিত কনটেইনার ইমেজ দুটিতেই `sync` দেওয়া আছে। |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica তার কাজ যে তিনটি অগ্রাধিকারে পাঠায়, প্রতিটির পেছনের কিউয়ের নাম। কিউ ফাঁকা থাকা অবস্থায় নাম বদলান, তারপর ওয়ার্কার পুনরায় চালু করুন। |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | ব্যর্থ কাজ কোথায় নথিভুক্ত হয়। |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | প্রধান ডেটাবেস, `jobs`, `default`, `90` | `database` কিউ: তার সংযোগ, তার টেবিল, তার ডিফল্ট কিউ, আর শেষ না হওয়া কাজ আবার চেষ্টা করার আগে কত সেকেন্ড যায়। |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` কিউয়ের জন্য একই জিনিস। |

এগুলির কোনোটিই প্রশাসন এলাকা থেকে বদলানো যায় না।

## ইমেইল

| সেটিং | ডিফল্ট | কী করে | প্রশাসন এলাকা |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | কী দিয়ে ইমেইল যায়: `smtp`, `resend`, `sendmail` বা `ses`। `log` কিছুই পাঠায় না, প্রতিটি ইমেইল লগে লেখে। | হ্যাঁ |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP সার্ভার। | হ্যাঁ |
| `MAIL_SCHEME` | নেই | SMTP সংযোগের স্কিম, যেমন `smtps`। | হ্যাঁ |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | নেই | SMTP সার্ভারের অ্যাকাউন্ট, আপনার ইমেইল সরবরাহকারীর কাছ থেকে। | হ্যাঁ |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, `APP_NAME`-এর মান | যে ঠিকানা ও নাম থেকে ইমেইল পাঠানো হয়। | হ্যাঁ |
| `RESEND_API_KEY` | নেই | `MAIL_MAILER` `resend` হলে আপনার Resend অ্যাকাউন্টের কী, তার ড্যাশবোর্ড থেকে। | হ্যাঁ |
| `RESEND_WEBHOOK_SECRET` | নেই | Resend ওয়েবহুকের স্বাক্ষরের গোপন মান, তার ড্যাশবোর্ড থেকে। এটি ছাড়া Resend-এর পাঠানো ডেলিভারি রিপোর্ট উপেক্ষা করা হয়। | হ্যাঁ |
| `MAIL_URL` | নেই | একটিমাত্র ঠিকানা হিসেবে পুরো SMTP সংযোগ। | না |
| `MAIL_EHLO_DOMAIN` | `APP_URL`-এর হোস্ট | SMTP সার্ভারের কাছে Monica যে নামে নিজের পরিচয় দেয়। | না |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` মেইলারের কমান্ড। | না |
| `MAIL_LOG_CHANNEL` | নেই | `log` মেইলার যে লগ চ্যানেলে লেখে। | না |

`ses` মেইলার ফাইল অংশে তালিকাভুক্ত `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` ও `AWS_DEFAULT_REGION` সেটিং ব্যবহার করে।

## ফাইল

| সেটিং | ডিফল্ট | কী করে | প্রশাসন এলাকা |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | আপলোড করা ফাইল কোথায় রাখা হয়: ইনস্টলেশনের `storage/app/private` ফোল্ডারের জন্য `local`, একটি বাকেটের জন্য `s3`। | না |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | নেই | বাকেটের পরিচয়পত্র, আপনার সংরক্ষণ সরবরাহকারীর কাছ থেকে। | না |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | নেই | বাকেট ও তার অঞ্চল। | না |
| `AWS_ENDPOINT` | নেই | S3-সামঞ্জস্যপূর্ণ কিন্তু Amazon-এর নয় এমন একটি সংরক্ষণ পরিষেবার ঠিকানা। | না |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO-র মতো পরিষেবার জন্য এটি `true` করুন। | না |
| `AWS_URL` | নেই | বাকেটের সার্বজনীন ঠিকানা, যখন তা এন্ডপয়েন্ট থেকে আলাদা। | না |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | একটিমাত্র আপলোডের সর্বোচ্চ আকার। এটি PHP কনফিগারেশনের `upload_max_filesize` ও `post_max_size`-এর নিচে রাখুন। | হ্যাঁ |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | নেই | একটি ছবির ক্ষেত্রে যোগ করা JPEG, PNG বা WebP ছবি যে লম্বাতম দিকটি, পিক্সেলে, ধরে রাখতে পারে। এর চেয়ে বড় ছবি ছোট করে EXIF ডেটা ছাড়া WebP হিসেবে সংরক্ষণ করা হয়, আর মূলটি রাখা হয় না। ফাঁকা রাখলে প্রতিটি ছবি যেমন আপলোড হয়েছে তেমন রাখা হয়। | না |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | কোনো কিছু যে ফাইলের দিকে নির্দেশ করে না, তা সরানোর আগে কত দিন রাখা হয়। এটি 30 বা তার বেশি রাখুন, কারণ মুছে ফেলা রেকর্ড ট্র্যাশে ততদিন অপেক্ষা করে। | হ্যাঁ |

## সাইন-ইন

| সেটিং | ডিফল্ট | কী করে | প্রশাসন এলাকা |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | কেউ অ্যাকাউন্ট তৈরি করতে পারবে কি না। যাদের অ্যাকাউন্ট আগে থেকেই আছে তারা প্রভাবিত হয় না। | হ্যাঁ |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | নিবন্ধন বন্ধ থাকলে কোনো দর্শক অ্যাকাউন্টের অপেক্ষায় থাকতে একটি ইমেইল ঠিকানা রেখে যেতে পারবে কি না। একজন প্রশাসক প্রশাসন এলাকার **অপেক্ষা তালিকা** থেকে তাঁকে ঢুকতে দেন। | হ্যাঁ |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | কেউ ইমেইলে পাঠানো লিঙ্ক দিয়ে সাইন-ইন করতে পারবে কি না। | হ্যাঁ |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | একটি সাইন-ইন লিঙ্ক কত সময় কাজ করে। | হ্যাঁ |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | যে “আমাকে মনে রাখুন” বাছাই করে সে কত দিন সাইন-ইন থাকে। | হ্যাঁ |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | পরিচয়ের নিশ্চিতকরণ কত সেকেন্ড টেকে, এরপর কোনো স্পর্শকাতর পরিবর্তনে আবার তা চাওয়া হয়। | না |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile সার্বজনীন ফর্ম থেকে রোবট দূরে রাখবে কি না। | না |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | নেই | আপনার Turnstile উইজেটের কী, Cloudflare ড্যাশবোর্ড থেকে। | না |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY`-এর মান | পাসকি যে গোপন মানের ওপর নির্ভর করে। `APP_KEY` বদলানোর আগে উপরের এনক্রিপশন কী অংশ দেখুন। | না |

### বাইরের সরবরাহকারী দিয়ে সাইন-ইন

একটি সরবরাহকারীর সব সেটিং পূরণ হলে তবেই তা দেওয়া হয়। সরবরাহকারীর নিজের কনসোলে ক্লায়েন্ট শনাক্তকারী ও গোপন মান তৈরি করুন, আর ফেরত আসার ঠিকানা হিসেবে আপনার ইনস্ট্যান্সের ঠিকানার নিচে `/sso/{name}/callback` নিবন্ধন করুন। এই সবকটি সেটিং প্রশাসন এলাকা থেকে বদলানো যায়।

| সরবরাহকারী | `{name}` | সেটিং |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, এবং `ENTRA_TENANT` (ডিফল্ট `common`, যা যেকোনো Microsoft অ্যাকাউন্ট গ্রহণ করে) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, এবং কাস্টম অথরাইজেশন সার্ভারের জন্য `OKTA_AUTH_SERVER` |
| অন্য যেকোনো OpenID Connect সরবরাহকারী | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (বোতামের নাম), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, অথবা কী-এর বদলে `APPLE_CLIENT_SECRET` |

Apple-এর জন্য `socialiteproviders/apple` প্যাকেজ লাগে, যা প্রকাশিত কনটেইনার ইমেজে নেই। এটি ছাড়া Apple দেওয়া হয় না।

প্রতিটি সরবরাহকারী একটি ফেরত আসার ঠিকানাও পড়ে, যা আপনাকে খুব কমই দিতে হয় এবং যা প্রশাসন এলাকা থেকে বদলানো যায় না: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`।

## অনুস্মারক ও বিজ্ঞপ্তি

| সেটিং | ডিফল্ট | কী করে | প্রশাসন এলাকা |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | অনুস্মারকের তারিখ কত দিন আগে থেকে প্রস্তুত করা হয়। | হ্যাঁ |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | প্রত্যাখ্যাত একটি বিজ্ঞপ্তি কতবার চেষ্টা করা হয়। | হ্যাঁ |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | কতগুলি ব্যর্থতায় একটি চ্যানেল বন্ধ হয়ে যায়। | হ্যাঁ |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | একটি বিজ্ঞপ্তি কত মাস রাখা হয়। | হ্যাঁ |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | ফোন নম্বর প্রমাণের কোড কত মিনিট কাজ করে। | না |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | একটি কোডে কতবার চেষ্টা করা যায়। | না |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | একটি কোড কতবার পাঠানো হয়। | না |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | কোড আবার চাওয়ার আগে কত সেকেন্ড অপেক্ষা করতে হয়। | না |
| `TELEGRAM_BOT_TOKEN` | নেই | আপনার ইনস্ট্যান্সের Telegram বটের টোকেন, BotFather থেকে। | হ্যাঁ |
| `TELEGRAM_BOT_URL` | নেই | বটের সার্বজনীন ঠিকানা, যেমন `https://t.me/YourBot`। | হ্যাঁ |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | নেই | কোনো কল সত্যিই Telegram থেকে এসেছে তার প্রমাণ দেওয়া গোপন মান। `openssl rand -hex 32` দিয়ে তৈরি করুন। | হ্যাঁ |
| `VONAGE_KEY`, `VONAGE_SECRET` | নেই | টেক্সট মেসেজের জন্য আপনার Vonage অ্যাকাউন্টের পরিচয়পত্র। যা পাঠানো হয় তার খরচ ইনস্ট্যান্স যিনি চালান তিনি দেন। | হ্যাঁ |
| `VONAGE_SMS_FROM` | নেই | প্রাপক যে প্রেরক দেখেন। কিছু দেশ আসল নম্বর ছাড়া অন্য কিছু প্রত্যাখ্যান করে। | হ্যাঁ |

Telegram-এর জন্য `laravel-notification-channels/telegram` প্যাকেজ আর টেক্সট মেসেজের জন্য `laravel/vonage-notification-channel` লাগে। প্রকাশিত কনটেইনার ইমেজে দুটির কোনোটিই নেই। প্যাকেজ না থাকলে চ্যানেলটি তালিকায় থাকে এবং বলে যে এটি পাওয়া যাচ্ছে না।

## API, সহায়ক ও ফোন

| সেটিং | ডিফল্ট | কী করে | প্রশাসন এলাকা |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | কলকারী কিছু না চাইলে API তালিকার একটি পেজে কতগুলি আইটেম থাকে। | হ্যাঁ |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | কলকারী সর্বোচ্চ যত বড় পেজ চাইতে পারে। | হ্যাঁ |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | পরিচিতির সারাংশের তালিকার জন্য একই দুটি সংখ্যা। | না |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | ইন্টিগ্রেশনের কার্যকলাপ কত দিন রাখা হয়: API কী, সংযুক্ত অ্যাপ ও AI সহায়কদের করা প্রতিটি অনুরোধ। এটি নির্ধারিত না থাকলে পুরোনো `MONICA_MCP_CALL_RETENTION_IN_DAYS` এখনও পড়া হয়। | না |
| `LARAVELSABRE_ENABLED` | `true` | ফোন ও অন্য অ্যাপ CardDAV ও CalDAV দিয়ে সিঙ্ক করতে পারবে কি না। | না |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | নেই | প্রতিটি মোবাইল অ্যাপের সবচেয়ে পুরোনো যে সংস্করণ ইনস্ট্যান্স গ্রহণ করে, যেমন `1.2.0`। ফাঁকা থাকলে সব সংস্করণ গ্রহণ করা হয়। | না |

সংযুক্ত সহায়কদের টোকেনে যে কীগুলি স্বাক্ষর দেয় সেগুলি দুটি ফাইল, `storage/oauth-private.key` ও `storage/oauth-public.key`। এগুলি না থাকলে `php artisan monica:setup` তৈরি করে দেয়। এগুলি পরিবেশের মাধ্যমে দিতে চাইলে `PASSPORT_PRIVATE_KEY` ও `PASSPORT_PUBLIC_KEY` ঠিক করুন।

## অনুসন্ধান

| সেটিং | ডিফল্ট | কী করে |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | সার্চ ইঞ্জিন: `database`, `meilisearch`, `typesense`, `algolia`, বা অনুসন্ধান বন্ধ করতে `null`। `database`-এর আর কিছু লাগে না, তবে টাইপের ভুল সহ্য করে না। |
| `SCOUT_PREFIX` | নেই | একাধিক ইনস্ট্যান্স একটি ইঞ্জিন ভাগ করলে ইনডেক্সের নামের একটি উপসর্গ। |
| `SCOUT_QUEUE` | `true` | রেকর্ড ব্যাকগ্রাউন্ডে ইনডেক্স হবে কি না। |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION`-এর মান | ইনডেক্সিং যে কিউ সংযোগ ব্যবহার করে। |
| `FULL_TEXT_INDEX` | `true` | `database` ইঞ্জিন MySQL, MariaDB ও PostgreSQL-এর ফুল টেক্সট ইনডেক্স ব্যবহার করবে কি না। |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, নেই | Meilisearch সার্ভার ও তার কী। |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, একটি স্থানধারক | Typesense সার্ভার ও তার কী। |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | নেই | আপনার Algolia অ্যাপ্লিকেশনের শনাক্তকারী। |

একটি ইঞ্জিন বেছে নেওয়ার পর `php artisan monica:rebuild-search-index` চালান। Meilisearch, Typesense ও Algolia প্রতিটির জন্য একটি ক্লায়েন্ট প্যাকেজ লাগে, আর প্রকাশিত কনটেইনার ইমেজে এগুলির কোনোটিই নেই। এই সেটিংগুলির কোনোটিই প্রশাসন এলাকা থেকে বদলানো যায় না।

## লগ ও ত্রুটির রিপোর্ট

| সেটিং | ডিফল্ট | কী করে |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | লগ কোথায় যায়: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` বা `null`। প্রকাশিত কনটেইনার ইমেজ `stderr` দেয়। |
| `LOG_STACK` | `single` | `stack` চ্যানেল যেসব চ্যানেলে লেখে, কমা দিয়ে আলাদা করে। |
| `LOG_LEVEL` | `debug` | সবচেয়ে কম গুরুতর যে বার্তা রাখা হয়। `warning` বা `error` দিলে ফাইল ছোট থাকে। |
| `LOG_DAILY_DAYS` | `14` | `daily` চ্যানেল কত দিনের লগ রাখে। |
| `SENTRY_LARAVEL_DSN` | নেই | আপনার Sentry প্রকল্পের ঠিকানা। এটি দিলে ত্রুটি সেখানে পাঠানো হয়। এটি ফাঁকা থাকলে `SENTRY_DSN` পড়া হয়। |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | নেই | ত্রুটির রিপোর্টে যে পরিবেশ ও রিলিজ থাকে। |
| `SENTRY_SAMPLE_RATE` | `1.0` | যত অংশ ত্রুটি পাঠানো হয়। |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | নেই | যত অংশ অনুরোধের ট্রেস ও প্রোফাইল নেওয়া হয়। এগুলি ফাঁকা থাকলে কিছুই ট্রেস হয় না। |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, নেই | Laravel Nightwatch ইনস্ট্যান্স পর্যবেক্ষণ করবে কি না, আর আপনার Nightwatch অ্যাকাউন্টের টোকেন। এটি চালু থাকলে অ্যাপ্লিকেশনের পাশে `php artisan nightwatch:agent` চালান। |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch যত অংশ অনুরোধ ট্রেস করে। |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | ফর্মে যা ছিল তা ট্রেসে রাখা হবে কি না। এটি বন্ধ রাখুন: Monica-তে জমা দেওয়া একটি ফর্ম কারও ঠিকানার খাতা। |

এগুলির কোনোটিই প্রশাসন এলাকা থেকে বদলানো যায় না।

## শুধু monicahq.com-এর সেটিং

এই সেটিংগুলি ঠিক করে monicahq.com কী বিক্রি করে। নিজে হোস্ট করা ইনস্ট্যান্স এই সীমাগুলি উপেক্ষা করে এবং কিছুই বিক্রির জন্য দেয় না, তাই এগুলি ফাঁকা রাখুন।

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`।

চারটি সীমা ও `CASHIER_CURRENCY` প্রশাসন এলাকার **ইনস্ট্যান্স সেটিংস** স্ক্রিনে দেখা যায়।

## শুধু ডেভেলপমেন্টের সেটিং

যাঁরা Monica নিজেই তৈরি করেন, এগুলি তাঁদের জন্য। মানুষ যে ইনস্ট্যান্স ব্যবহার করে তাতে এগুলি ফাঁকা রাখুন।

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`।

Laravel Telescope একটি ডিবাগিং টুল, যা ডিফল্টে বন্ধ থাকে: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`।

## যে সেটিং ছেড়ে দিতে পারেন

Monica এগুলিও পড়ে। প্রতিটি উপরে উল্লিখিত কোনো পরিষেবাকে ঠিকঠাক করে, বা ফ্রেমওয়ার্কের একটি অংশকে জোড়া দেয়, আর তার ডিফল্ট একটি ইনস্ট্যান্সের জন্য মানানসই। এগুলি তালিকাভুক্ত করা হয়েছে যাতে Monica যত নাম পড়ে তার প্রতিটি এই পেজে থাকে। প্রতিটি কী করে তা রিপোজিটরির `config/`-এর ফাইলগুলিতে লেখা আছে।

- **প্রামাণিকতা যাচাই।** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`।
- **সেশন।** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`।
- **ক্যাশ।** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`।
- **Redis।** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`।
- **অন্য ইমেইল সেবা**, যার জন্য এমন একটি প্যাকেজ লাগে যা Monica ইনস্টল করে না। `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`।
- **অন্য কিউ।** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`।
- **SQL Server**, যা Monica সমর্থন করে না। `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`।
- **Cloudflare।** `LARAVEL_CLOUDFLARE_REPLACE_IP`।
- **Octane**, `main-octane-frankenphp` ইমেজের জন্য। `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`।
- **MCP অ্যাপ।** `OPENAI_APPS_CHALLENGE_TOKEN`, MCP সার্ভারের ডোমেন যাচাই করতে OpenAI যে টোকেন দেয়। অ্যাপ প্রকাশ না করলে এটি ফাঁকা রাখুন।
- **লগ।** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`।
- **অনুসন্ধান।** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`।
- **টেক্সট মেসেজ।** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`।
- **Sentry।** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`।
- **Nightwatch।** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`।
