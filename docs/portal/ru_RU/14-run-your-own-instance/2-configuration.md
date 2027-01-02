---
id: hosting.configuration
title: Справочник по настройкам
description: Найдите каждую настройку, которую экземпляр читает из окружения: значение по умолчанию, назначение и возможность изменить её в панели администратора.
slug: spravochnik-po-nastroykam
section: zapusk-sobstvennogo-ekzemplyara
last_updated: 2026-12-20
---

# Справочник по настройкам

Все настройки, которые Monica читает из окружения: что они делают, какое значение у них по умолчанию и можно ли изменить их в панели администратора. Сначала идут настройки, без которых экземпляр не запустится.

*Для тех, кто обслуживает собственный экземпляр.*

## Как настройка попадает в Monica

Monica читает настройки из переменных окружения. На сервере их записывают в файл `.env` в корне установки, взяв за основу копию `.env.example`. В контейнере их передают самому контейнеру.

Monica компилирует конфигурацию при подготовке к работе в production. После изменения значения на сервере снова выполните `php artisan monica:setup --build`, а затем перезапустите обработчики очереди: они читают настройки один раз, при запуске.

### Сначала панель администратора

Некоторые настройки можно изменить и в панели администратора, на экране **Настройки экземпляра**. В столбце **Администрирование** каждой таблицы указано, какие именно. Для них действует следующее:

- Значение, сохранённое в панели администратора, важнее значения в окружении.
- Если сбросить настройку в панели администратора, сохранённое значение удаляется, и снова действует значение из окружения.
- Изменение доходит до веб-приложения сразу, а до обработчика очереди — в течение минуты.

Экран описан в @doc(admin.configuration).

## Настройки, нужные каждому экземпляру

| Настройка | По умолчанию | Что делает |
| --- | --- | --- |
| `APP_KEY` | Не задано. **Обязательное** | Ключ шифрования экземпляра. См. ниже. |
| `APP_URL` | `http://localhost`. **Обязательное** | Публичный адрес экземпляра, например `https://monica.example.com`. Monica строит из него свои ссылки, а ключи доступа привязаны к его хосту. |
| `APP_ENV` | `production` | `production` для экземпляра, которым пользуются люди. Если значение не `local` и не `testing`, Monica пишет все ссылки с `https`, поэтому экземпляр должен работать по HTTPS. |
| `MONICA_SELF_HOSTED` | `false`. **Обязательное** | Укажите `true`. Тогда у аккаунтов нет ограничений на хранилища, контакты и место на диске, ничего не предлагается к покупке, а у ИИ-ассистентов нет лимита запросов. Значение показано в панели администратора, изменить его там нельзя. |
| `DB_CONNECTION` | `sqlite` | В какой базе данных хранятся данные: `sqlite`, `mysql`, `mariadb` или `pgsql`. См. раздел «База данных» ниже. |
| `APP_TRUSTED_PROXIES` | Не задано | **Обязательное при работе за обратным прокси.** Адреса или диапазоны прокси перед экземпляром через запятую или `*`, чтобы доверять любому, кто подключится. Без этой настройки Monica принимает прокси за посетителя и игнорирует то, что прокси сообщает о запросе. |

### Ключ шифрования

`APP_KEY` шифрует то, что Monica хранит в базе данных в зашифрованном виде, начиная со всех настроек, сохранённых в панели администратора, и подписывает ссылки, которые она рассылает по почте.

Создайте ключ любой из двух команд и сохраните префикс `base64:`:

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

Один и тот же ключ нужен каждому процессу экземпляра: веб-приложению, обработчику очереди и планировщику.

:::warning
Храните копию `APP_KEY` вне сервера. Если ключ потерян или заменён без сохранения старого (как описано ниже), настройки, сохранённые в панели администратора, и всё остальное, что Monica зашифровала, больше не прочитать, и резервная копия базы данных их не вернёт.
:::

Чтобы сменить ключ, впишите новый в `APP_KEY`, а старый в `APP_PREVIOUS_KEYS`. Monica шифрует новым ключом и по-прежнему читает то, что зашифровано старым. В `APP_PREVIOUS_KEYS` можно указать несколько ключей через запятую.

Ключи доступа опираются на `PASSKEYS_USER_HANDLE_SECRET`, который принимает значение `APP_KEY`, если его не задать. Перед сменой `APP_KEY` укажите в `PASSKEYS_USER_HANDLE_SECRET` старый ключ, чтобы уже зарегистрированные ключи доступа сохранили секрет, с которым были созданы.

## Приложение

| Настройка | По умолчанию | Что делает | Администрирование |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | Название, которое показывается в заголовках страниц и письмах. | Нет |
| `APP_DEBUG` | `false` | Показывает подробности ошибки на экране. На экземпляре, которым пользуются люди, оставьте `false`: в подробностях есть части вашей конфигурации. | Нет |
| `APP_LOCALE` | `en` | Язык, который используется, если неизвестно, какой нужен читателю. | Нет |
| `APP_FALLBACK_LOCALE` | `en` | Язык для фразы, у которой нет перевода. | Нет |
| `APP_TRUSTED_HOSTS` | Не задано | Регулярные выражения через запятую, которые называют хосты, на которых экземпляр отвечает, помимо хоста из `APP_URL` и его поддоменов. После задания запрос к любому другому хосту отклоняется. | Нет |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | Укажите `true`, если экземпляр работает через Cloudflare. Тогда его диапазоны адресов считаются доверенными наряду с `APP_TRUSTED_PROXIES`. После изменения любой из двух настроек выполните `php artisan cloudflare:reload`. | Нет |
| `APP_PREVIOUS_KEYS` | Не задано | Прежние значения `APP_KEY` через запятую. | Нет |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | Где хранится состояние `php artisan down`. | Нет |
| `MONICA_INSTANCE` | Хост из `APP_URL` | Имя, под которым экземпляр представляется по адресу `/api/status`. | Нет |
| `MONICA_VERSION` | Установленный выпуск | Версия, которую экземпляр сообщает по адресу `/api/status`. Не задавайте её. | Нет |
| `MONICA_COMMIT` | Установленный коммит | Коммит, с которым `monica:setup` сравнивает установленный, чтобы решить, нужно ли заново заполнить справочные данные. Оставьте не заданным. | Нет |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | Где находятся условия использования вашего экземпляра. | Нет |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | Где находится политика конфиденциальности вашего экземпляра. | Нет |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | Публичный сайт, на который ведёт шапка этого руководства. | Нет |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | Могут ли поисковые системы показывать страницы, доступные всем: это руководство, документацию для разработчиков и маркетплейс. Остальные страницы исключены при любом значении. | Нет |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | Не задано | Сколько дней хранятся посещения по ссылке общего доступа. Пустое значение сохраняет каждое посещение. | Нет |
| `MONICA_SUPPORT_ENABLED` | `false` | Могут ли люди писать администраторам прямо из Monica. | Нет |
| `MONICA_CHANGELOG_ENABLED` | `false` | Показывает ли экземпляр раздел «Что нового» с голосами и комментариями. | Да |

## База данных

| Настройка | По умолчанию | Что делает |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`, `mysql`, `mariadb` или `pgsql`. |
| `DB_DATABASE` | `database/database.sqlite` для SQLite, иначе `laravel` | Путь к файлу SQLite или имя базы данных. |
| `DB_HOST` | `127.0.0.1` | Хост сервера базы данных. |
| `DB_PORT` | `3306` или `5432` для PostgreSQL | Порт сервера базы данных. |
| `DB_USERNAME`, `DB_PASSWORD` | `root`, пусто | Учётная запись, под которой Monica подключается. |
| `DB_URL` | Не задано | Всё подключение одним адресом вместо настроек выше. |
| `DB_SOCKET` | Не задано | Сокет Unix для MySQL и MariaDB. |
| `DB_CHARSET`, `DB_COLLATION` | `utf8mb4` и `utf8mb4_unicode_ci` для MySQL и MariaDB, `utf8` для PostgreSQL | Набор символов и правило сортировки подключения. |
| `MYSQL_ATTR_SSL_CA` | Не задано | Файл центра сертификации для подключения к MySQL или MariaDB по TLS. |
| `DB_SSLMODE` | `prefer` | Как PostgreSQL использует TLS. |
| `DB_FOREIGN_KEYS` | `true` | Проверяет ли SQLite внешние ключи. Оставьте включённым. |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | Как долго может выполняться запрос, на котором построен умный список, в MySQL, MariaDB или PostgreSQL, прежде чем его прервут. В SQLite такого ограничения нет. |

Ни одну из этих настроек нельзя изменить в панели администратора.

## Сеансы и кэш

| Настройка | По умолчанию | Что делает |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | Где хранятся сеансы: `database`, `file`, `redis` или `memcached`. |
| `SESSION_LIFETIME` | `120` | Сколько минут сеанс действует без активности. |
| `SESSION_ENCRYPT` | `false` | Шифруется ли содержимое сеанса в месте хранения. |
| `SESSION_DOMAIN` | Не задано | Нужна только для того, чтобы делить cookie сеанса с поддоменами. |
| `SESSION_SECURE_COOKIE` | Не задано | Укажите `true`, чтобы cookie сеанса отправлялась только по HTTPS. |
| `SESSION_COOKIE` | Название приложения с суффиксом `-session` | Имя cookie сеанса. |
| `CACHE_STORE` | `database` | Где хранится кэш: `database`, `file`, `redis`, `memcached` или `dynamodb`. |
| `CACHE_PREFIX` | Строится из `APP_NAME` | Нужен только тогда, когда один кэш делят несколько приложений. |
| `PENNANT_STORE` | `database` | Где хранится состояние флагов. Оставьте как есть. |
| `REDIS_CLIENT` | `phpredis` | Расширение PHP, через которое Monica обращается к Redis. Оставьте как есть. |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | Сервер Redis, если кэш, сеансы или очередь используют Redis. |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | Не задано | Учётная запись, под которой Monica подключается к Redis. |
| `REDIS_URL` | Не задано | Всё подключение к Redis одним адресом. |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | Не задано | Как кэш Redis хранит свои значения: `php`, `igbinary`, `msgpack` или `json`, затем `lzf`, `zstd` или `lz4`. Расширение PHP Redis должно быть собрано с выбранным вариантом. После изменения любого из них выполните `php artisan cache:clear`. |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | Сервер Memcached, если его используют кэш или сеансы. |

Ни одну из этих настроек нельзя изменить в панели администратора.

## Фоновая работа

| Настройка | По умолчанию | Что делает |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | Где ждёт фоновая работа: `database`, `redis`, `sqs` или `sync`. При `sync` ничего не ждёт: работа выполняется во время запроса, который её вызвал, и обработчик очереди не нужен. И `.env.example`, и опубликованный образ контейнера задают `sync`. |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Имя очереди для каждого из трёх приоритетов, с которыми Monica отправляет работу. Меняйте имя, пока очередь пуста, затем перезапустите обработчики. |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | Где записывается работа, завершившаяся ошибкой. |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | Основная база данных, `jobs`, `default`, `90` | Очередь `database`: её подключение, таблица, очередь по умолчанию и число секунд до повторной попытки для работы, которая не завершилась. |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | То же для очереди `redis`. |

Ни одну из этих настроек нельзя изменить в панели администратора.

## Электронная почта

| Настройка | По умолчанию | Что делает | Администрирование |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | Чем доставляется почта: `smtp`, `resend`, `sendmail` или `ses`. `log` ничего не отправляет и записывает каждое письмо в журнал. | Да |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | Сервер SMTP. | Да |
| `MAIL_SCHEME` | Не задано | Схема подключения SMTP, например `smtps`. | Да |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | Не задано | Учётная запись сервера SMTP, выдаётся почтовым провайдером. | Да |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`, значение `APP_NAME` | Адрес и имя, от которых отправляется почта. | Да |
| `RESEND_API_KEY` | Не задано | Ключ вашего аккаунта Resend из её панели, если `MAIL_MAILER` равен `resend`. | Да |
| `RESEND_WEBHOOK_SECRET` | Не задано | Секрет подписи вебхука Resend из его панели. Без него отчёты о доставке, которые присылает Resend, игнорируются. | Да |
| `MAIL_URL` | Не задано | Всё подключение SMTP одним адресом. | Нет |
| `MAIL_EHLO_DOMAIN` | Хост из `APP_URL` | Имя, которым Monica представляется серверу SMTP. | Нет |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | Команда способа отправки `sendmail`. | Нет |
| `MAIL_LOG_CHANNEL` | Не задано | Канал журнала, в который пишет способ отправки `log`. | Нет |

Способ отправки `ses` использует настройки `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` и `AWS_DEFAULT_REGION`, перечисленные в разделе «Файлы».

## Файлы

| Настройка | По умолчанию | Что делает | Администрирование |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | Где хранятся загруженные файлы: `local` для папки `storage/app/private` установки, `s3` для бакета. | Нет |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | Не задано | Учётные данные бакета, выдаются поставщиком услуги хранения файлов. | Нет |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | Не задано | Бакет и его регион. | Нет |
| `AWS_ENDPOINT` | Не задано | Адрес сервиса хранения, совместимого с S3, но не принадлежащего Amazon. | Нет |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | Укажите `true` для таких сервисов, как MinIO. | Нет |
| `AWS_URL` | Не задано | Публичный адрес бакета, если он отличается от endpoint. | Нет |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | Наибольший размер одной загрузки. Держите значение ниже `upload_max_filesize` и `post_max_size` в конфигурации PHP. | Да |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | Не задано | Самая длинная сторона в пикселях, которую может сохранить фото JPEG, PNG или WebP, добавленное в поле изображения. Более крупное уменьшается и сохраняется в формате WebP, без данных EXIF, а оригинал не хранится. Пустое значение оставляет каждое фото как загружено. | Нет |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | Сколько дней хранится файл, на который ничто не ссылается, прежде чем его удалят. Держите значение не меньше 30: столько дней удалённая запись лежит в корзине. | Да |

## Вход

| Настройка | По умолчанию | Что делает | Администрирование |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | Может ли кто-либо создать аккаунт. Тех, у кого он уже есть, это не затрагивает. | Да |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | Может ли посетитель оставить адрес электронной почты и ждать аккаунт, пока регистрация закрыта. Администратор допускает такого человека из раздела **Список ожидания** панели администратора. | Да |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | Можно ли войти по ссылке, присланной по почте. | Да |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | Сколько действует ссылка для входа. | Да |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | Как долго остаётся в системе тот, кто отметил «Запомнить меня». | Да |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | Сколько секунд действует подтверждение личности, прежде чем важное изменение запросит его снова. | Нет |
| `TURNSTILE_ENABLED` | `false` | Защищает ли Cloudflare Turnstile публичные формы от роботов. | Нет |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Не задано | Ключи вашего виджета Turnstile из панели Cloudflare. | Нет |
| `PASSKEYS_USER_HANDLE_SECRET` | Значение `APP_KEY` | Секрет, на который опираются ключи доступа. Прежде чем менять `APP_KEY`, прочитайте выше о ключе шифрования. | Нет |

### Вход через внешнего провайдера

Провайдер предлагается, когда заполнены все его настройки. Создайте идентификатор клиента и секрет в консоли самого провайдера и зарегистрируйте там `/sso/{name}/callback` как адрес возврата, добавив его к адресу вашего экземпляра. Все эти настройки можно изменить в панели администратора.

| Провайдер | `{name}` | Настройки |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` и `ENTRA_TENANT` (по умолчанию `common`, что допускает любой аккаунт Microsoft) |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` и `OKTA_AUTH_SERVER` для собственного сервера авторизации |
| Любой другой провайдер OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME` (название на кнопке), `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` или `APPLE_CLIENT_SECRET` вместо ключа |

Для Apple нужен пакет `socialiteproviders/apple`, которого нет в опубликованном образе контейнера. Без него Apple не предлагается.

Каждый провайдер читает также адрес возврата, который редко приходится задавать и который нельзя изменить в панели администратора: `GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`.

## Напоминания и уведомления

| Настройка | По умолчанию | Что делает | Администрирование |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | На сколько дней вперёд готовятся даты напоминаний. | Да |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | Сколько раз повторяется попытка отправить уведомление, которое было отклонено. | Да |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | Сколько сбоев отключают канал. | Да |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | Как долго хранится уведомление. | Да |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | Сколько действует код, подтверждающий номер телефона. | Нет |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | Сколько попыток ввода допускает код. | Нет |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | Сколько раз код отправляется. | Нет |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | Сколько нужно подождать, прежде чем запросить код снова. | Нет |
| `TELEGRAM_BOT_TOKEN` | Не задано | Токен Telegram-бота вашего экземпляра, выдаётся BotFather. | Да |
| `TELEGRAM_BOT_URL` | Не задано | Публичный адрес бота, например `https://t.me/YourBot`. | Да |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | Не задано | Секрет, подтверждающий, что вызов действительно пришёл от Telegram. Создайте его командой `openssl rand -hex 32`. | Да |
| `VONAGE_KEY`, `VONAGE_SECRET` | Не задано | Учётные данные вашего аккаунта Vonage для текстовых сообщений. За отправленное платит тот, кто запускает экземпляр. | Да |
| `VONAGE_SMS_FROM` | Не задано | Отправитель, которого видит получатель. В некоторых странах отклоняют всё, что не является настоящим номером. | Да |

Для Telegram нужен пакет `laravel-notification-channels/telegram`, а для текстовых сообщений `laravel/vonage-notification-channel`. В опубликованном образе контейнера нет ни того, ни другого. Без своего пакета канал остаётся в списке и сообщает, что он недоступен.

## API, ассистенты и телефоны

| Настройка | По умолчанию | Что делает | Администрирование |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | Сколько элементов содержит одна страница списка API, если вызывающий ничего не запросил. | Да |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | Наибольшая страница, которую вправе запросить вызывающий. | Да |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | Те же два числа для списка кратких сведений о контактах. | Нет |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | Сколько дней хранится активность интеграций: каждый запрос, который сделали API-ключи, подключённые приложения и ИИ-ассистенты. Прежняя `MONICA_MCP_CALL_RETENTION_IN_DAYS` по-прежнему читается, если эта не задана. | Нет |
| `LARAVELSABRE_ENABLED` | `true` | Могут ли телефоны и другие приложения синхронизироваться по CardDAV и CalDAV. | Нет |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | Не задано | Самая старая версия каждого мобильного приложения, которую принимает экземпляр, например `1.2.0`. Пустое значение означает, что принимаются все версии. | Нет |

Ключи, которыми подписываются токены подключённых ассистентов, лежат в двух файлах: `storage/oauth-private.key` и `storage/oauth-public.key`. `php artisan monica:setup` создаёт их, если их нет. Чтобы передать их через окружение, задайте `PASSPORT_PRIVATE_KEY` и `PASSPORT_PUBLIC_KEY`.

## Поиск

| Настройка | По умолчанию | Что делает |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | Поисковый движок: `database`, `meilisearch`, `typesense`, `algolia` или `null`, чтобы отключить поиск. `database` не требует ничего дополнительного и не прощает опечаток. |
| `SCOUT_PREFIX` | Не задано | Префикс для имён индексов, если один движок делят несколько экземпляров. |
| `SCOUT_QUEUE` | `true` | Индексируются ли записи в фоне. |
| `SCOUT_QUEUE_CONNECTION` | Значение `QUEUE_CONNECTION` | Подключение к очереди, которое использует индексация. |
| `FULL_TEXT_INDEX` | `true` | Использует ли движок `database` полнотекстовые индексы MySQL, MariaDB и PostgreSQL. |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`, не задано | Сервер Meilisearch и его ключ. |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`, значение-заглушка | Сервер Typesense и его ключ. |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | Не задано | Идентификаторы вашего приложения Algolia. |

После выбора движка выполните `php artisan monica:rebuild-search-index`. Для Meilisearch, Typesense и Algolia нужен клиентский пакет, а в опубликованном образе контейнера нет ни одного из них. Ни одну из этих настроек нельзя изменить в панели администратора.

## Журналы и отчёты об ошибках

| Настройка | По умолчанию | Что делает |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | Куда попадают журналы: `stack`, `single`, `daily`, `stderr`, `syslog`, `errorlog`, `slack`, `papertrail` или `null`. Опубликованный образ контейнера задаёт `stderr`. |
| `LOG_STACK` | `single` | Каналы, в которые пишет канал `stack`, через запятую. |
| `LOG_LEVEL` | `debug` | Наименее серьёзное сообщение, которое сохраняется. `warning` или `error` не дают файлам разрастись. |
| `LOG_DAILY_DAYS` | `14` | Сколько дней хранит канал `daily`. |
| `SENTRY_LARAVEL_DSN` | Не задано | Адрес вашего проекта Sentry. После его задания ошибки отправляются туда. Если он пуст, читается `SENTRY_DSN`. |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | Не задано | Окружение и выпуск, которые указываются в отчёте об ошибке. |
| `SENTRY_SAMPLE_RATE` | `1.0` | Доля ошибок, которые отправляются. |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | Не задано | Доля запросов, для которых собираются трассировки и профили. Пока они пусты, ничего не трассируется. |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`, не задано | Следит ли Laravel Nightwatch за экземпляром, и токен вашего аккаунта Nightwatch. Пока он включён, запускайте `php artisan nightwatch:agent` рядом с приложением. |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Доля запросов, которые трассирует Nightwatch. |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | Сохраняется ли в трассировке то, что передала форма. Оставьте выключенным: форма, отправленная в Monica, содержит чью-то адресную книгу. |

Ни одну из этих настроек нельзя изменить в панели администратора.

## Настройки только для monicahq.com

Эти настройки определяют то, что продаёт monicahq.com. Самостоятельно размещённый экземпляр игнорирует ограничения и ничего не предлагает к покупке, поэтому не задавайте их.

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`.

Четыре ограничения и `CASHIER_CURRENCY` видны на экране **Настройки экземпляра** в панели администратора.

## Настройки только для разработки

Они нужны тем, кто работает над самой Monica. На экземпляре, которым пользуются люди, не задавайте их.

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope, инструмент отладки, по умолчанию выключен: `TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`.

## Настройки, которые можно не трогать

Monica читает и эти настройки. Каждая из них подстраивает сервис, названный выше, или связывает часть фреймворка, а значение по умолчанию подходит экземпляру. Они перечислены, чтобы на этой странице было каждое имя, которое читает Monica. Что делает каждая, сказано в файлах папки `config/` репозитория.

- **Аутентификация.** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`.
- **Сеансы.** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`.
- **Кэш.** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`.
- **Redis.** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`.
- **Другие почтовые сервисы**, для которых нужен пакет, не устанавливаемый Monica. `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`.
- **Другие очереди.** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`.
- **SQL Server**, который Monica не поддерживает. `DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`.
- **Cloudflare.** `LARAVEL_CLOUDFLARE_REPLACE_IP`.
- **Octane**, для образа `main-octane-frankenphp`. `OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`.
- **Приложения MCP.** `OPENAI_APPS_CHALLENGE_TOKEN`, токен, который OpenAI выдаёт для проверки домена сервера MCP. Оставьте его пустым, если не публикуете приложение.
- **Журналы.** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`.
- **Поиск.** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`.
- **Текстовые сообщения.** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`.
- **Sentry.** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`.
- **Nightwatch.** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`.
