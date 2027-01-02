---
id: hosting.install
title: ثبّت Monica
description: ثبّت نسخة من Monica باستخدام Docker Compose من الصورة المنشورة، أو من المصادر على خادم تديره بنفسك، ثم أنشئ أول حساب.
slug: thabbit-monica
section: shaghghil-nuskhatak-al-khassa
last_updated: 2026-12-27
---

# ثبّت Monica

تأخذك هذه الصفحة من خادم فارغ إلى نسخة يمكنك تسجيل الدخول إليها. وتعرض ثلاث طرق للوصول إلى ذلك: عبر Docker Compose من الصورة التي ينشرها المشروع، أو من المصادر على خادم تجهّزه بنفسك، أو عبر مزوّد استضافة.

*لمشغّلي النسخ المستضافة ذاتيًا.*

## اختر طريقة للتثبيت

كلها تعطيك Monica نفسه. والفرق في ما عليك أن تتولاه.

- **Docker Compose.** تحمل الصورة PHP وخادم الويب وMonica نفسه. تكتب ملفين وتشغّل أربع حاويات. اخترها إن كان Docker يعمل أصلًا على خادمك، أو إن كنت تفضّل ألا تثبّت PHP بنفسك.
- **من المصادر.** تثبّت PHP وخادم ويب وقاعدة بيانات، ثم تجلب الشيفرة وتبنيها. اخترها إن كنت تشغّل أصلًا تطبيقات PHP على الخادم وتريد Monica بجانبها.
- **من مزوّد استضافة.** يقدّم بعض المزوّدين نشرًا جاهزًا لـMonica. لا تكتب الملفات بنفسك، لكن المزوّد، لا فريق Monica، هو من يصون هذا الإعداد. المزوّدون الذين يقدمون ذلك:
  - يشغّل [Weeny Cloud](https://weeny.cloud/deploy/monica) نسخة Docker Compose مع قاعدة بياناتها وعامل الطابور والمجدوِل، ويمنحك عنوان HTTPS خاصًا.
  - يشغّل [Pethost](https://pethost.dev/templates/monica/) نسخة Monica مع PostgreSQL وعامل طابور ومجدوِل. وينشئ حساب المسؤول قبل بدء النسخة ويُبقي التسجيل العام مغلقًا.

## قبل أن تبدأ

مهما كانت الطريقة التي تختارها، تحتاج إلى ثلاثة أشياء.

- **عنوان يُقدَّم عبر HTTPS.** يكتب Monica كل روابطه بـ`https`، ولا تعمل مفاتيح المرور إلا على عنوان آمن. تستخدم هذه الصفحة `https://monica.example.com`. استخدم عنوانك أنت في كل موضع تراه فيه.
- **شيء يجيب عبر HTTPS على ذلك العنوان.** مع Docker Compose هو وكيل عكسي أمام الحاوية. ومن المصادر هو خادم الويب، مع شهادة.
- **مفتاح تشفير.** يشفّر Monica به جزءًا مما يخزّنه. ولّد واحدًا الآن واحتفظ به:

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
احتفظ بنسخة من المفتاح خارج الخادم. إذا فقدته، فلن يمكن بعد ذلك قراءة ما شفّره Monica، ولن تعيده أي نسخة احتياطية من قاعدة البيانات. يوضح @doc(hosting.configuration) ما الذي يحميه المفتاح.
:::

## التثبيت باستخدام Docker Compose

تحتاج إلى Docker مع إضافة Compose على الخادم. ينشر المشروع صورته في سجل حاويات GitHub باسم `ghcr.io/monicahq/monica`. تستخدم هذه الصفحة الوسم `main-apache`، وهو يحمل الإصدار الحالي من Monica مع خادم الويب Apache.

تتألف النسخة من أربع حاويات، موصوفة كلها في ملف واحد:

- `app` يجيب المتصفح. وحين يبدأ، يحدّث قاعدة البيانات أيضًا.
- `queue` ينجز العمل في الخلفية، مثل إرسال بريد إلكتروني.
- `cron` يبدأ العمل الذي يجري في أوقات محددة، مثل التذكيرات.
- `database` خادم MySQL.

تشغّل الحاويات الثلاث الأولى الصورة نفسها ويجب أن تتلقى الإعدادات نفسها، وأهمها المفتاح. تتكفل الملفات أدناه بذلك.

::::steps
:::step title="أنشئ مجلدًا"
أنشئ على الخادم مجلدًا للنسخة، واعمل منه.

```
mkdir monica
cd monica
```
:::

:::step title="اكتب الإعدادات"
في ذلك المجلد، أنشئ ملفًا اسمه `.env`. ضع فيه مفتاحك وعنوانك وكلمة مرور قاعدة بياناتك. اختر كلمة مرور طويلة من أحرف وأرقام.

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

:::step title="اكتب ملف Compose"
بجانبه، أنشئ ملفًا اسمه `compose.yaml`.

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

:::step title="شغّل النسخة"
شغّل الحاويات، ثم راقب الحاوية الأولى وهي تجهّز قاعدة البيانات.

```
docker compose up -d
docker compose logs -f app
```

يستغرق البدء الأول دقيقة أو دقيقتين. وحين يُظهر السجل أن Apache قد بدأ، اضغط Ctrl+C لمغادرة السجل. تواصل الحاويات عملها.
:::

:::step title="ضع HTTPS أمامها"
تستمع الحاوية `app` إلى المنفذ 8080 في الخادم، للخادم وحده. وجّه الوكيل العكسي إليها. مع Caddy، الذي يحصل على الشهادة بنفسه، هذا هو الإعداد كله:

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

افتح `https://monica.example.com`. يجب أن ترى شاشة تسجيل الدخول في Monica.

### ما يحدده الملفان

- **`MONICA_SELF_HOSTED=true`** يزيل الحدود عن الخزنات وجهات الاتصال والتخزين. وبدونه تنطبق على كل حساب حدود الخطة المجانية في monicahq.com.
- **`APP_TRUSTED_PROXIES=*`** يخبر Monica أن يصدّق ما يقوله الوكيل العكسي عن كل طلب. هذا آمن هنا لأن المنفذ مفتوح للخادم وحده، فلا يصل إلى الحاوية غير وكيلك. وإن فتحت المنفذ لأوسع من ذلك، فأعطِ عنوان وكيلك بدلًا منه.
- **`QUEUE_CONNECTION=database`** يسلّم العمل في الخلفية إلى الحاوية `queue`. أما الصورة وحدها فكانت ستنجز هذا العمل والناس ينتظرون على شاشاتهم.
- **وحدة التخزين `storage`** تحمل الملفات التي يرفقها الناس والمفاتيح التي يولّدها Monica لنفسه. وتحمل وحدة التخزين `database` كل شيء آخر. إزالة أي منهما تُتلف بيانات.

:::warning
يُبقي `docker compose down` بياناتك. أما `docker compose down --volumes` فيحذف وحدتي التخزين كلتيهما، ومعهما كل حساب في النسخة.
:::

حين تغيّر إعدادًا في `.env`، شغّل `docker compose up -d` مرة أخرى. يعيد Compose إنشاء الحاويات بالقيم الجديدة.

لتشغيل أمر من Monica، مثل الأمر الذي يسمّي مسؤولًا، شغّله في الحاوية `app`:

```
docker compose exec app php artisan monica:list-flags
```

### إذا لم يستطع Monica الكتابة في وحدة تخزينه

يعمل Monica داخل الحاوية بالمستخدم `www-data`. كانت الصور المنشورة قبل 16 ديسمبر 2026 تستعمل مستخدمًا آخر، ولا تزال الملفات في وحدة التخزين `storage` ملكًا لذلك المستخدم. بعد التحديث من صورة كهذه، تعيد الحاوية `app` التشغيل مرارًا وتكرارًا، ويذكر سجلّها أن Monica لا يستطيع الكتابة في وحدة تخزينه.

انقل ملكية الملفات إلى المستخدم الجديد، ثم شغّل Monica مرة أخرى:

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

يغيّر هذا مالك الملفات، لا محتواها. افعل الشيء نفسه بعد استعادة نسخة احتياطية من وحدة التخزين أُنشئت مع صورة أقدم.

### أبقِ Monica محمّلًا مع FrankenPHP

تبدأ الصورة `main-apache` تشغيل Monica من جديد مع كل طلب. ينشر المشروع أيضًا `main-octane-frankenphp`، التي تبدأ Monica مرة واحدة، وتُبقيه في الذاكرة، وتجيب عن كل طلب من هناك. اخترها إن أردت أن توفّر على الخادم هذا العمل المتكرر. ابقَ مع `main-apache` إن لم يكن لديك سبب للتغيير: كلتاهما تشغّل Monica نفسه.

تجيب هذه الصورة المتصفح ولا شيء غيره. تبقى الحاويتان `queue` و`cron` على الصورة `main-apache`. في `compose.yaml`، أعطِ الصورة الجديدة للحاوية `app`، وسمِّ الصورة السابقة في الحاويتين الأخريين:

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

غيّر أسطر `image` فقط واترك بقية الملف كما هي. ثم شغّل `docker compose up -d`. تبقى بياناتك حيث هي، ويمكنك العودة بإعادة الأسطر السابقة.

## التثبيت من المصادر

### ما يحتاجه الخادم

| البرنامج | الإصدار | الغرض منه |
| --- | --- | --- |
| PHP | 8.4 أو أحدث، مع PHP-FPM | يشغّل Monica |
| Composer | 2 | يثبّت حزم PHP |
| Bun | الإصدار المذكور تحت `packageManager` في `package.json` | يبني الأنماط والبرامج النصية، مرة واحدة |
| Git | أي إصدار حديث | يجلب الشيفرة |
| خادم ويب | nginx أو Apache أو Caddy | يجيب عبر HTTPS ويسلّم الطلبات إلى PHP |
| قاعدة بيانات | SQLite أو MySQL أو MariaDB أو PostgreSQL | تحمل كل ما يسجّله الناس |

تحتاج PHP أيضًا إلى إضافات، منها `bcmath` و`curl` و`intl` و`mbstring` و`sodium`. لا حاجة إلى التحقق من هذه القائمة يدويًا: فأحد الأوامر في الخطوات أدناه يسمّي المفقود منها. ولا يتحقق Composer من ثلاث أخرى تحملها الصورة المنشورة، فثبّتها أيضًا: `gd` و`zip` وبرنامج تشغيل PDO لقاعدة بياناتك (`pdo_sqlite` أو `pdo_mysql` أو `pdo_pgsql`). يسرد `php -m` ما لدى PHP عندك.

تثبّت الخطوات Monica في `/var/www/monica` وتفترض أن خادم الويب يعمل بالمستخدم `www-data`. عدّل الاثنين ليناسبا خادمك.

::::steps
:::step title="اجلب الشيفرة"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="ثبّت حزم PHP"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

يسرد الأمر الأول ما تفتقر إليه PHP عندك. ثبّت الإضافات المفقودة، ثم شغّل الثاني.
:::

:::step title="اكتب الإعدادات"
انسخ ملف المثال، ثم افتح `.env` في محرر.

```
cp .env.example .env
```

غيّر هذه الأسطر:

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

اترك `MONICA_SELF_HOSTED=true` كما هو في ملف المثال. فهو يزيل الحدود عن الخزنات وجهات الاتصال والتخزين.

يستخدم ملف المثال SQLite، الذي لا يحتاج إلى خادم قاعدة بيانات. لاستخدام MySQL أو MariaDB أو PostgreSQL، اضبط `DB_CONNECTION` واملأ أسطر `DB_` التي تحته. يسرد @doc(hosting.configuration) كل الإعدادات.
:::

:::step title="ابنِ الأنماط والبرامج النصية"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="جهّز قاعدة البيانات والتطبيق"
شغّل نصفي أمر الإعداد، بهذا الترتيب.

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

يربط الأول مجلد التخزين، وينشئ المفاتيح التي توقّع رموز مساعدات الذكاء الاصطناعي، ويجمّع الإعدادات. وينشئ الثاني الجداول ويملأ البيانات المرجعية، مثل فئات السوق. وينتظر كلاهما حتى دقيقة إن كانت قاعدة البيانات لا تزال تبدأ، وينشئان ملف SQLite إن لم يكن موجودًا.
:::

:::step title="سلّم الملفات إلى خادم الويب"
يجب أن يستطيع خادم الويب الكتابة في مجلدين، وفي مجلد قاعدة البيانات إن كنت تستخدم SQLite.

```
chown -R www-data:www-data storage bootstrap/cache database
```

من الآن فصاعدًا، شغّل كل أمر `php artisan` بذلك المستخدم، بوضع `sudo -u www-data` أمامه. فالأمر الذي يُشغَّل بمستخدم آخر يترك ملفات لا يستطيع خادم الويب الكتابة فيها.
:::
::::

:::note
يجمّع Monica إعداداته. في كل مرة تعدّل `.env`، شغّل `sudo -u www-data php artisan monica:setup --build --force` مرة أخرى، ثم أعد تشغيل عامل الطابور.
:::

### وجّه خادم الويب إلى Monica

يجب أن يقدّم خادم الويب المجلد `public` وحده، وأن يرسل كل طلب ليس ملفًا إلى `index.php`. مع nginx وPHP-FPM، يبدو الموقع هكذا:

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

يعتمد مسار مقبس PHP-FPM على نظامك. يقبل nginx وPHP رفعًا صغيرًا فقط افتراضيًا، فارفع `client_max_body_size` في nginx، و`upload_max_filesize` و`post_max_size` في PHP، إلى حجم الملفات التي سيرفقها الناس. ثم أضف شهادة، مثلًا بواسطة Certbot، ليجيب العنوان عبر HTTPS.

:::warning
لا توجّه خادم الويب أبدًا إلى `/var/www/monica` نفسه. فذلك المجلد يحمل `.env` بمفتاحك وكلمات مرورك، وسيسلّمه خادم الويب لكل من يطلبه.
:::

### أبقِ العمل في الخلفية جاريًا

يجب أن يعمل شيئان بجانب خادم الويب. وبدونهما لا يغادر بريد إلكتروني ولا يُرسل تذكير.

**عامل الطابور** عملية لا تتوقف أبدًا. دع نظامك يُبقيها حية. مع systemd، أنشئ `/etc/systemd/system/monica-queue.service`:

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

ثم شغّله الآن وعند كل إقلاع:

```
systemctl enable --now monica-queue
```

**المجدوِل** أمر يشغّله cron كل دقيقة. افتح crontab لمستخدم خادم الويب بالأمر `crontab -u www-data -e` وأضف هذا السطر:

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

افتح `https://monica.example.com`. يجب أن ترى شاشة تسجيل الدخول في Monica.

## بعد التثبيت

إذا كان مزوّد الاستضافة قد أنشأ حساب المسؤول لك، فسجّل الدخول بعنوان البريد الإلكتروني وكلمة المرور اللذين اخترتهما أثناء الإعداد. وتجاوز الخطوات الثلاث أدناه.

إذا لم يكن لأحد حساب بعد، فاتبع هذه الخطوات لإنشاء أول مسؤول.

::::steps
:::step title="أنشئ حسابك"
افتح نسختك في المتصفح وسجّل. يرشدك @doc(start.create-account) خلال ذلك.
:::

:::step title="أكّد عنوان بريدك الإلكتروني"
يرسل إليك Monica رابطًا بالبريد الإلكتروني لتأكيد عنوانك. لا ترسل النسخة الجديدة أي بريد: بل تكتب كل رسالة في سجلها. اقرأ الرابط هناك، وافتحه في المتصفح الذي سجّلت منه.

مع Docker Compose:

```
docker compose logs queue app
```

ومن المصادر، السجل هو الملف `storage/logs/laravel.log`. ابحث عن السطر الذي يبدأ بـ`Confirm my email address:`. يكتبه عامل الطابور، فلا يظهر إلا بعد أن يعمل العامل.
:::

:::step title="سمِّ نفسك مسؤولًا"
اتبع @doc(admin.first-administrator). ومع Docker Compose، ضع `docker compose exec app` أمام الأمر الذي يعطيه.
:::
::::

تنطبق هذه الافتراضات حين تثبّت Monica بنفسك. وقد يغيّرها مزوّد الاستضافة.

- **يستطيع أي شخص يصل إليها أن يسجّل.** التسجيل مفتوح افتراضيًا. ويغلقه المسؤول من مساحة المسؤول: انظر @doc(admin.configuration).
- **لا ترسل بريدًا إلكترونيًا** حتى تضبط `MAIL_MAILER` والإعدادات المرتبطة به. يسردها قسم البريد الإلكتروني في @doc(hosting.configuration).
- **بعض القدرات معطّلة.** فما زال قيد البناء منها يقع خلف أعلام، وكل علم إلا واحدًا معطّل في نسخة جديدة. يبيّن @doc(admin.flags) كيف تفعّلها.

## الخطوات التالية

- @doc(admin.first-administrator) لفتح مساحة المسؤول.
- @doc(hosting.configuration) لكل إعداد وقيمته الافتراضية.
- @doc(admin.flags) لتفعيل القدرات التي ما زالت قيد البناء.

## التحقق من أرشيف إصدار

يتضمن كل إصدار على GitHub أرشيفًا واحدًا وقائمتي جرد. `monica-v1.2.3.tar.bz2` هو التطبيق. تسرد `monica-v1.2.3.php.cdx.json` و`monica-v1.2.3.js.cdx.json` حزم PHP وحزم JavaScript التي دخلت في التطبيق، مع إصداراتها وتراخيصها. قائمتا الجرد بصيغة CycloneDX التي تستطيع أدوات الأمان قراءتها.

الأرشيف مدعوم ببيان موقّع من GitHub. يذكر أي مستودع وأي سير عمل بنى الملف، فيمكنك التمييز بين إصدار أصلي ونسخة عدّلها أحدهم. وتُحمل كل قائمة جرد داخل بيان موقّع عن أرشيف التطبيق. تتحقق منه باستخدام [GitHub CLI](https://cli.github.com). استبدل `v1.2.3` بالإصدار الذي نزّلته.

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

يطبع كل أمر أن الملف موثَّق، ويفشل إن لم يكن كذلك. الفشل يعني أن الملف ليس الذي بناه الإصدار، فلا تثبّته.

للتحقق من أن قائمة الجرد هي التي بناها الإصدار، قارنها بالبيانات الخاصة بأرشيف التطبيق. يطبع الأمر `true` عندما يطابق الملف أحدها. كرّر الأمر مع الملف `.js.cdx.json` لقائمة جرد JavaScript.

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
البيانات موجودة للإصدارات المبنية في المستودع العام. أما الإصدار المبني في مكان آخر، مثل نسختك الخاصة من المستودع (fork)، فيحمل الملفات من دونها.
:::
