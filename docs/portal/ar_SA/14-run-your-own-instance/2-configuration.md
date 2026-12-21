---
id: hosting.configuration
title: مرجع الإعدادات
description: ابحث عن كل إعداد تقرؤه النسخة من بيئتها، مع قيمته الافتراضية وما يفعله وهل تستطيع مساحة المسؤول تغييره.
slug: marja-al-iaddadat
section: shaghghil-nuskhatak-al-khassa
last_updated: 2026-12-20
---

# مرجع الإعدادات

كل إعداد يقرؤه Monica من بيئته: ما يفعله، وقيمته الافتراضية، وهل يستطيع المسؤول تغييره من مساحة المسؤول. تأتي أولًا الإعدادات التي لا تستطيع النسخة أن تبدأ بدونها.

*لمشغّلي النسخ المستضافة ذاتيًا.*

## كيف يصل الإعداد إلى Monica

يقرأ Monica إعداداته من متغيرات البيئة. على الخادم، تكتبها في ملف اسمه `.env` في جذر التثبيت، بدءًا من نسخة من `.env.example`. وفي الحاوية، تمرّرها إلى الحاوية.

يجمّع Monica إعداداته عند تجهيزه للإنتاج. بعد أن تغيّر قيمة على الخادم، شغّل `php artisan monica:setup --build` مرة أخرى، ثم أعد تشغيل عمّال الطابور، فهم يقرؤون إعداداتهم مرة واحدة عند بدء التشغيل.

### مساحة المسؤول أولًا

يمكن أيضًا تغيير بعض الإعدادات من مساحة المسؤول، في شاشة **إعدادات النسخة**. يبيّن عمود **مساحة المسؤول** في كل جدول أيّها. وفي هذه الإعدادات:

- القيمة المحفوظة من مساحة المسؤول تتقدم على القيمة في البيئة.
- عند إعادة الإعداد في مساحة المسؤول تُزال القيمة المحفوظة، وتسري القيمة في البيئة من جديد.
- يصل التغيير إلى تطبيق الويب فورًا، وإلى عامل الطابور خلال دقيقة.

يشرح @doc(admin.configuration) هذه الشاشة.

## الإعدادات التي تحتاجها كل نسخة

| الإعداد | القيمة الافتراضية | ما يفعله |
| --- | --- | --- |
| `APP_KEY` | لا شيء. **مطلوب** | مفتاح تشفير النسخة. انظر أدناه. |
| `APP_URL` | `http://localhost`. **مطلوب** | العنوان العام للنسخة، مثل `https://monica.example.com`. يبني Monica روابطه منه، وترتبط مفاتيح المرور بمضيفه. |
| `APP_ENV` | `production` | `production` لنسخة يستخدمها الناس. خارج `local` و`testing`، يكتب Monica كل رابط بـ`https`، لذا يجب تقديم النسخة عبر HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **مطلوب** | اضبطه على `true`. عندها لا يكون للحسابات حد للخزنات أو جهات الاتصال أو التخزين، ولا يُعرض شيء للبيع، ولا يوجد حد لمعدل طلبات مساعدات الذكاء الاصطناعي. يظهر في مساحة المسؤول ولا يمكن تغييره هناك. |
| `DB_CONNECTION` | `sqlite` | قاعدة البيانات التي تحتفظ بالبيانات: `sqlite` أو `mysql` أو `mariadb` أو `pgsql`. انظر قسم قاعدة البيانات أدناه. |
| `APP_TRUSTED_PROXIES` | لا شيء | **مطلوب خلف وكيل عكسي.** عناوين الوكلاء أو نطاقاتهم الموجودة أمام النسخة، مفصولة بفواصل، أو `*` لتصديق أي وكيل يتصل. بدونه يعدّ Monica الوكيل هو الزائر ويتجاهل ما يقوله الوكيل عن الطلب. |

### مفتاح التشفير

يشفّر `APP_KEY` ما يخزّنه Monica مشفرًا في قاعدة بياناته، بدءًا بكل إعداد محفوظ من مساحة المسؤول، ويوقّع الروابط التي يرسلها بالبريد الإلكتروني.

ولّد مفتاحًا بأي من الأمرين، وأبقِ البادئة `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

أعطِ المفتاح نفسه لكل عملية في النسخة: تطبيق الويب وعامل الطابور والمجدوِل.

:::warning
احتفظ بنسخة من `APP_KEY` خارج الخادم. إذا فقدته، أو استبدلته دون الاحتفاظ بالقديم كما هو موضح أدناه، فلن يمكن بعد ذلك قراءة الإعدادات المحفوظة من مساحة المسؤول ولا كل ما شفّره Monica، ولن تعيدها أي نسخة احتياطية من قاعدة البيانات.
:::

لتغيير المفتاح، ضع الجديد في `APP_KEY` والقديم في `APP_PREVIOUS_KEYS`. يشفّر Monica بالمفتاح الجديد ويظل قادرًا على قراءة ما شفّره القديم. يقبل `APP_PREVIOUS_KEYS` عدة مفاتيح مفصولة بفواصل.

تعتمد مفاتيح المرور على `PASSKEYS_USER_HANDLE_SECRET`، وقيمته هي قيمة `APP_KEY` ما لم تضبطه. قبل أن تغيّر `APP_KEY`، اضبط `PASSKEYS_USER_HANDLE_SECRET` على المفتاح القديم، لتحتفظ مفاتيح المرور التي سجّلها الناس بالسر الذي أُنشئت به.

## التطبيق

| الإعداد | القيمة الافتراضية | ما يفعله | مساحة المسؤول |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | الاسم الظاهر في عناوين الصفحات ورسائل البريد. | لا |
| `APP_DEBUG` | `false` | يعرض تفاصيل الخطأ على الشاشة. أبقِه `false` في نسخة يستخدمها الناس، فهذه التفاصيل تتضمن أجزاءً من إعداداتك. | لا |
| `APP_LOCALE` | `en` | اللغة المستخدمة حين لا يحدد شيء اللغة التي يريدها القارئ. | لا |
| `APP_FALLBACK_LOCALE` | `en` | اللغة المستخدمة لجملة ليس لها ترجمة. | لا |
| `APP_TRUSTED_HOSTS` | لا شيء | تعبيرات نمطية، مفصولة بفواصل، تسمّي المضيفين الذين تستجيب لهم النسخة إلى جانب مضيف `APP_URL` ونطاقاته الفرعية. بعد ضبطه يُرفض أي طلب لمضيف آخر. | لا |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | اضبطه على `true` حين تُقدَّم النسخة عبر Cloudflare. تصبح نطاقات عناوينه موثوقة إلى جانب `APP_TRUSTED_PROXIES`. شغّل `php artisan cloudflare:reload` بعد تغيير أي منهما. | لا |
| `APP_PREVIOUS_KEYS` | لا شيء | القيم السابقة لـ`APP_KEY`، مفصولة بفواصل. | لا |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | المكان الذي تُحفظ فيه حالة `php artisan down`. | لا |
| `MONICA_INSTANCE` | مضيف `APP_URL` | الاسم الذي تبلّغ به النسخة عند `/api/status`. | لا |
| `MONICA_VERSION` | الإصدار المثبّت | الإصدار الذي تبلّغ به النسخة عند `/api/status`. اتركه دون ضبط. | لا |
| `MONICA_COMMIT` | الإيداع (commit) المثبّت | الإيداع (commit) الذي يقارنه `monica:setup` ليقرر هل تحتاج البيانات المرجعية إلى تحميل من جديد. اتركه دون ضبط. | لا |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | مكان شروط استخدام نسختك. | لا |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | مكان سياسة الخصوصية في نسختك. | لا |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | الموقع العام الذي يرتبط به رأس هذا الدليل. | لا |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | هل يجوز لمحركات البحث أن تدرج الصفحات التي يستطيع أي شخص قراءتها: هذا الدليل ووثائق المطورين والسوق. أما كل صفحة أخرى فتُستثنى مهما كانت قيمته. | لا |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | لا شيء | عدد الأيام التي تُحفظ فيها زيارات رابط المشاركة. وإذا تُرك فارغًا حُفظت كل الزيارات. | لا |
| `MONICA_SUPPORT_ENABLED` | `false` | هل يجوز للناس مراسلة المسؤولين من داخل Monica. | لا |
| `MONICA_CHANGELOG_ENABLED` | `false` | هل تعرض النسخة «ما الجديد» مع أصواته وتعليقاته. | نعم |

## قاعدة البيانات

| الإعداد | القيمة الافتراضية | ما يفعله |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite` أو `mysql` أو `mariadb` أو `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` لـSQLite، و`laravel` فيما عدا ذلك | مسار ملف SQLite، أو اسم قاعدة البيانات. |
| `DB_HOST` | `127.0.0.1` | مضيف خادم قاعدة البيانات. |
| `DB_PORT` | `3306`، أو `5432` لـPostgreSQL | منفذ خادم قاعدة البيانات. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`، فارغة | الحساب الذي يتصل به Monica. |
| `DB_URL` | لا شيء | الاتصال كله في عنوان واحد، بدلًا من الإعدادات أعلاه. |
| `DB_SOCKET` | لا شيء | مقبس Unix، لـMySQL وMariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` و`utf8mb4_unicode_ci` لـMySQL وMariaDB، و`utf8` لـPostgreSQL | مجموعة المحارف وقواعد المطابقة للاتصال. |
| `MYSQL_ATTR_SSL_CA` | لا شيء | ملف سلطة الشهادات، للوصول إلى MySQL أو MariaDB عبر TLS. |
| `DB_SSLMODE` | `prefer` | كيف يستخدم PostgreSQL بروتوكول TLS. |
| `DB_FOREIGN_KEYS` | `true` | هل يفرض SQLite المفاتيح الأجنبية. أبقِه مفعّلًا. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | المدة التي يجوز أن يعمل فيها الاستعلام الذي تقوم عليه قائمة ذكية في MySQL أو MariaDB أو PostgreSQL قبل التخلي عنه. ولا يضع SQLite حدًا كهذا. |

لا يمكن تغيير أي منها من مساحة المسؤول.

## الجلسات والذاكرة المؤقتة

| الإعداد | القيمة الافتراضية | ما يفعله |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | مكان حفظ الجلسات: `database` أو `file` أو `redis` أو `memcached`. |
| `SESSION_LIFETIME` | `120` | عدد الدقائق التي تدومها الجلسة دون نشاط. |
| `SESSION_ENCRYPT` | `false` | هل يُشفَّر محتوى الجلسة في مكان حفظه. |
| `SESSION_DOMAIN` | لا شيء | لا يلزم إلا لمشاركة ملف تعريف الارتباط للجلسة مع النطاقات الفرعية. |
| `SESSION_SECURE_COOKIE` | لا شيء | اضبطه على `true` لإرسال ملف تعريف الارتباط للجلسة عبر HTTPS فقط. |
| `SESSION_COOKIE` | اسم التطبيق متبوعًا بـ`-session` | اسم ملف تعريف الارتباط للجلسة. |
| `CACHE_STORE` | `database` | مكان حفظ الذاكرة المؤقتة: `database` أو `file` أو `redis` أو `memcached` أو `dynamodb`. |
| `CACHE_PREFIX` | مبني من `APP_NAME` | لا يلزم إلا حين تتشارك عدة تطبيقات ذاكرة مؤقتة واحدة. |
| `PENNANT_STORE` | `database` | مكان حفظ حالة الأعلام. اتركه كما هو. |
| `REDIS_CLIENT` | `phpredis` | امتداد PHP الذي يصل به Monica إلى Redis. اتركه كما هو. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | خادم Redis، حين تستخدمه الذاكرة المؤقتة أو الجلسات أو الطابور. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | لا شيء | الحساب الذي يتصل به Monica بـRedis. |
| `REDIS_URL` | لا شيء | اتصال Redis كله في عنوان واحد. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | لا شيء | الطريقة التي تخزّن بها ذاكرة Redis المؤقتة قيمها: `php` أو `igbinary` أو `msgpack` أو `json`، ثم `lzf` أو `zstd` أو `lz4`. يجب أن يكون امتداد PHP Redis مبنيًا بما تختاره. شغّل `php artisan cache:clear` بعد تغيير أي منهما. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | خادم Memcached، حين تستخدمه الذاكرة المؤقتة أو الجلسات. |

لا يمكن تغيير أي منها من مساحة المسؤول.

## العمل في الخلفية

| الإعداد | القيمة الافتراضية | ما يفعله |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | مكان انتظار العمل في الخلفية: `database` أو `redis` أو `sqs` أو `sync`. مع `sync` لا ينتظر شيء: ينجز العمل أثناء الطلب الذي طلبه، ولا حاجة إلى عامل طابور. يضبط كل من `.env.example` والصورة المنشورة للحاوية القيمة `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | اسم الطابور خلف كل من الأولويات الثلاث التي يرسل Monica عمله بها. غيّر اسمًا حين يكون طابوره فارغًا، ثم أعد تشغيل العمّال. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | مكان تسجيل العمل الذي فشل. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | قاعدة البيانات الرئيسية، `jobs`, `default`, `90` | طابور `database`: اتصاله وجدوله وطابوره الافتراضي، وعدد الثواني التي تمر قبل إعادة محاولة عمل لم ينتهِ. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | الشيء نفسه لطابور `redis`. |

لا يمكن تغيير أي منها من مساحة المسؤول.

## البريد الإلكتروني

| الإعداد | القيمة الافتراضية | ما يفعله | مساحة المسؤول |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | ما ينقل البريد: `smtp` أو `resend` أو `sendmail` أو `ses`. لا يرسل `log` شيئًا ويكتب كل رسالة في السجل. | نعم |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | خادم SMTP. | نعم |
| `MAIL_SCHEME` | لا شيء | مخطط اتصال SMTP، مثل `smtps`. | نعم |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | لا شيء | حساب خادم SMTP، من مزوّد بريدك. | نعم |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`، قيمة `APP_NAME` | العنوان والاسم اللذان يُرسل البريد منهما. | نعم |
| `RESEND_API_KEY` | لا شيء | مفتاح حسابك في Resend، من لوحة التحكم الخاصة به، حين يكون `MAIL_MAILER` هو `resend`. | نعم |
| `RESEND_WEBHOOK_SECRET` | لا شيء | سر التوقيع لخطّاف الويب في Resend، من لوحة التحكم الخاصة به. بدونه تُتجاهل تقارير التسليم التي يرسلها Resend. | نعم |
| `MAIL_URL` | لا شيء | اتصال SMTP كله في عنوان واحد. | لا |
| `MAIL_EHLO_DOMAIN` | مضيف `APP_URL` | الاسم الذي يعرّف به Monica نفسه لخادم SMTP. | لا |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | أمر ناقل البريد `sendmail`. | لا |
| `MAIL_LOG_CHANNEL` | لا شيء | قناة السجل التي يكتب إليها ناقل البريد `log`. | لا |

يستخدم ناقل البريد `ses` الإعدادات `AWS_ACCESS_KEY_ID` و`AWS_SECRET_ACCESS_KEY` و`AWS_DEFAULT_REGION` المذكورة تحت قسم الملفات.

## الملفات

| الإعداد | القيمة الافتراضية | ما يفعله | مساحة المسؤول |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | مكان حفظ الملفات المرفوعة: `local` لمجلد `storage/app/private` في التثبيت، و`s3` لحاوية تخزين. | لا |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | لا شيء | بيانات اعتماد حاوية التخزين، من مزوّد التخزين. | لا |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | لا شيء | حاوية التخزين ومنطقتها. | لا |
| `AWS_ENDPOINT` | لا شيء | عنوان خدمة تخزين متوافقة مع S3 وليست من Amazon. | لا |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | اضبطه على `true` لخدمات مثل MinIO. | لا |
| `AWS_URL` | لا شيء | العنوان العام لحاوية التخزين، حين يختلف عن نقطة النهاية. | لا |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | أكبر حجم لرفع واحد. أبقِه أقل من `upload_max_filesize` و`post_max_size` في إعدادات PHP. | نعم |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | لا شيء | أطول ضلع، بالبكسل، يجوز أن تحتفظ به صورة JPEG أو PNG أو WebP تُضاف إلى حقل صورة. وتُصغَّر الصورة الأكبر وتُحفظ بصيغة WebP، دون بيانات EXIF، ولا يُحتفظ بالأصل. وإذا تُرك فارغًا حُفظت كل صورة كما رُفعت. | لا |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | عدد الأيام التي يُحتفظ فيها بملف لا يشير إليه شيء قبل إزالته. أبقِه 30 أو أكثر، وهو عدد الأيام التي ينتظرها سجل محذوف في سلة المهملات. | نعم |

## تسجيل الدخول

| الإعداد | القيمة الافتراضية | ما يفعله | مساحة المسؤول |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | هل يجوز لأحد إنشاء حساب. لا يتأثر من لديهم حساب بالفعل. | نعم |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | هل يجوز لزائر أن يترك عنوان بريد إلكتروني لينتظر حسابًا بينما التسجيل مغلق. يُدخله مسؤول من **قائمة الانتظار** في مساحة المسؤول. | نعم |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | هل يجوز لأحد تسجيل الدخول برابط يُرسل إليه بالبريد. | نعم |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | المدة التي يعمل فيها رابط تسجيل الدخول. | نعم |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | المدة التي يبقى فيها مسجّلًا للدخول من يحدد «تذكّرني». | نعم |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | عدد الثواني التي يبقى فيها تأكيد الهوية صالحًا قبل أن يطلبه تغيير حساس مجددًا. | لا |
| `TURNSTILE_ENABLED` | `false` | هل يبعد Cloudflare Turnstile الروبوتات عن النماذج العامة. | لا |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | لا شيء | مفاتيح أداة Turnstile الخاصة بك، من لوحة تحكم Cloudflare. | لا |
| `PASSKEYS_USER_HANDLE_SECRET` | قيمة `APP_KEY` | سر تعتمد عليه مفاتيح المرور. انظر مفتاح التشفير أعلاه قبل أن تغيّر `APP_KEY`. | لا |

### تسجيل الدخول عبر مزوّد خارجي

يُعرض المزوّد حين تكتمل كل إعداداته. أنشئ معرّف العميل والسر في وحدة تحكم المزوّد نفسه، وسجّل `/sso/{name}/callback` هناك عنوانًا للعودة، تحت عنوان نسختك. يمكن تغيير كل هذه الإعدادات من مساحة المسؤول.

| المزوّد | `{name}` | الإعدادات |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`، و`ENTRA_TENANT` (الافتراضي `common`، ويقبل أي حساب Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`، و`OKTA_AUTH_SERVER` لخادم تفويض مخصص |
| أي مزوّد OpenID Connect آخر | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (الاسم على الزر)، `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`، أو `APPLE_CLIENT_SECRET` بدلًا من المفتاح |

يحتاج Apple إلى الحزمة `socialiteproviders/apple`، ولا تتضمنها الصورة المنشورة للحاوية. وبدونها لا يُعرض Apple.

يقرأ كل مزوّد أيضًا عنوان عودة نادرًا ما تحتاج إلى ضبطه، ولا تستطيع مساحة المسؤول تغييره: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## التذكيرات والإشعارات

| الإعداد | القيمة الافتراضية | ما يفعله | مساحة المسؤول |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | إلى أي مدى مقدّمًا تُجهَّز تواريخ التذكيرات. | نعم |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | عدد مرات إعادة المحاولة لإشعار رُفض. | نعم |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | عدد حالات الفشل التي تعطّل قناة. | نعم |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | المدة التي يُحتفظ فيها بالإشعار. | نعم |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | المدة التي يعمل فيها الرمز الذي يثبت ملكية رقم هاتف. | لا |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | عدد المحاولات التي يتيحها الرمز. | لا |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | عدد مرات إرسال الرمز. | لا |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | المدة التي ينتظرها الشخص قبل أن يطلب الرمز مجددًا. | لا |
| `TELEGRAM_BOT_TOKEN` | لا شيء | رمز بوت Telegram الخاص بنسختك، من BotFather. | نعم |
| `TELEGRAM_BOT_URL` | لا شيء | العنوان العام للبوت، مثل `https://t.me/YourBot`. | نعم |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | لا شيء | السر الذي يثبت أن الطلب جاء فعلًا من Telegram. ولّده بالأمر `openssl rand -hex 32`. | نعم |
| `VONAGE_KEY`, `VONAGE_SECRET` | لا شيء | بيانات اعتماد حسابك في Vonage، للرسائل النصية. من يشغّل النسخة يدفع ثمن ما يُرسل. | نعم |
| `VONAGE_SMS_FROM` | لا شيء | المرسِل الذي يراه المستلم. ترفض بعض الدول كل ما ليس رقمًا حقيقيًا. | نعم |

يحتاج Telegram إلى الحزمة `laravel-notification-channels/telegram`، وتحتاج الرسائل النصية إلى `laravel/vonage-notification-channel`. ولا تتضمن الصورة المنشورة للحاوية أيًّا منهما. وبدون حزمتها تُدرج القناة وتذكر أنها غير متاحة.

## API والمساعدات والهواتف

| الإعداد | القيمة الافتراضية | ما يفعله | مساحة المسؤول |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | عدد العناصر في صفحة واحدة من قائمة API حين لا يطلب المستدعي شيئًا. | نعم |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | أكبر صفحة يجوز للمستدعي أن يطلبها. | نعم |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | الرقمان نفسهما لقائمة ملخصات جهات الاتصال. | لا |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | عدد الأيام التي يُحتفظ فيها بنشاط التكامل: كل طلب قدّمته مفاتيح API والتطبيقات المتصلة ومساعدات الذكاء الاصطناعي. ما زال `MONICA_MCP_CALL_RETENTION_IN_DAYS` الأقدم يُقرأ حين لا يُضبط هذا. | لا |
| `LARAVELSABRE_ENABLED` | `true` | هل يجوز للهواتف والتطبيقات الأخرى أن تتزامن عبر CardDAV وCalDAV. | لا |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | لا شيء | أقدم إصدار من كل تطبيق جوال تقبله النسخة، مثل `1.2.0`. القيمة الفارغة تقبل كل إصدار. | لا |

المفاتيح التي توقّع رموز المساعدات المتصلة ملفان: `storage/oauth-private.key` و`storage/oauth-public.key`. ينشئهما `php artisan monica:setup` حين يكونان مفقودين. ولتوفيرهما عبر البيئة بدلًا من ذلك، اضبط `PASSPORT_PRIVATE_KEY` و`PASSPORT_PUBLIC_KEY`.

## البحث

| الإعداد | القيمة الافتراضية | ما يفعله |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | محرك البحث: `database` أو `meilisearch` أو `typesense` أو `algolia`، أو `null` لإيقاف البحث. لا يحتاج `database` إلى شيء آخر، ولا يتسامح مع أخطاء الكتابة. |
| `SCOUT_PREFIX` | لا شيء | بادئة لأسماء الفهارس، حين تتشارك عدة نسخ محركًا واحدًا. |
| `SCOUT_QUEUE` | `true` | هل تُفهرس السجلات في الخلفية. |
| `SCOUT_QUEUE_CONNECTION` | قيمة `QUEUE_CONNECTION` | اتصال الطابور الذي تستخدمه الفهرسة. |
| `FULL_TEXT_INDEX` | `true` | هل يستخدم محرك `database` فهارس النص الكامل في MySQL وMariaDB وPostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`، لا شيء | خادم Meilisearch ومفتاحه. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`، قيمة نائبة | خادم Typesense ومفتاحه. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | لا شيء | معرّفا تطبيقك في Algolia. |

بعد اختيار محرك، شغّل `php artisan monica:rebuild-search-index`. يحتاج Meilisearch وTypesense وAlgolia كلٌّ إلى حزمة عميل، ولا تتضمن الصورة المنشورة للحاوية أيًّا منها. لا يمكن تغيير أي من هذه الإعدادات من مساحة المسؤول.

## السجلات وتقارير الأخطاء

| الإعداد | القيمة الافتراضية | ما يفعله |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | وجهة السجلات: `stack` أو `single` أو `daily` أو `stderr` أو `syslog` أو `errorlog` أو `slack` أو `papertrail` أو `null`. تضبط الصورة المنشورة للحاوية `stderr`. |
| `LOG_STACK` | `single` | القنوات التي تكتب إليها قناة `stack`، مفصولة بفواصل. |
| `LOG_LEVEL` | `debug` | أقل الرسائل خطورة التي يُحتفظ بها. يُبقي `warning` أو `error` الملفات صغيرة. |
| `LOG_DAILY_DAYS` | `14` | عدد الأيام التي تحتفظ بها قناة `daily`. |
| `SENTRY_LARAVEL_DSN` | لا شيء | عنوان مشروعك في Sentry. تُرسل الأخطاء إليه بمجرد ضبطه. يُقرأ `SENTRY_DSN` حين يكون هذا فارغًا. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | لا شيء | البيئة والإصدار اللذان يحملهما تقرير الخطأ. |
| `SENTRY_SAMPLE_RATE` | `1.0` | نسبة الأخطاء التي تُرسل. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | لا شيء | نسبة الطلبات التي تُتتبَّع وتُحلَّل أداءً. لا يُتتبَّع شيء ما دامتا فارغتين. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`، لا شيء | هل يراقب Laravel Nightwatch النسخة، ورمز حسابك في Nightwatch. ما دام مفعّلًا، شغّل `php artisan nightwatch:agent` بجانب التطبيق. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | نسبة الطلبات التي يتتبعها Nightwatch. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | هل يُحفظ في التتبّع ما حمله النموذج. أبقِه معطّلًا: فالنموذج المرسل إلى Monica هو دفتر عناوين شخص ما. |

لا يمكن تغيير أي منها من مساحة المسؤول.

## إعدادات monicahq.com فقط

تحدد هذه الإعدادات ما يبيعه monicahq.com. تتجاهل النسخة المستضافة ذاتيًا الحدود ولا تعرض شيئًا للبيع، فاتركها دون ضبط.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

تظهر الحدود الأربعة و`CASHIER_CURRENCY` في شاشة **إعدادات النسخة** في مساحة المسؤول.

## إعدادات التطوير فقط

وُجدت هذه الإعدادات لمن يعملون على Monica نفسه. اتركها دون ضبط في نسخة يستخدمها الناس.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope أداة لتصحيح الأخطاء، وهي معطّلة افتراضيًا: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## إعدادات يمكنك تركها

يقرأ Monica هذه أيضًا. كل منها يضبط خدمة مذكورة أعلاه، أو يربط جزءًا من الإطار، وقيمته الافتراضية تناسب النسخة. تُدرج هنا ليكون كل اسم يقرؤه Monica في هذه الصفحة. تشرح الملفات تحت `config/` في المستودع ما يفعله كل منها.

- **المصادقة.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **الجلسات.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **الذاكرة المؤقتة.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **خدمات بريد أخرى**، تحتاج إلى حزمة لا يثبّتها Monica. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **طوابير أخرى.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**، الذي لا يدعمه Monica. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**، للصورة `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **تطبيقات MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`، الرمز الذي تمنحه OpenAI للتحقق من نطاق خادم MCP. اتركه فارغًا ما لم تنشر تطبيقًا.
- **السجلات.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **البحث.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **الرسائل النصية.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
