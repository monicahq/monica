---
id: hosting.configuration
title: 配置参考
description: 查阅实例从环境中读取的每一项设置，包括默认值、作用，以及能否在管理区中更改。
slug: peizhi-cankao
section: yunxing-ni-ziji-de-shili
last_updated: 2026-12-20
---

# 配置参考

Monica 从环境中读取的每一项设置：它的作用、默认值，以及管理员能否在管理区中更改。没有它们实例就无法启动的设置排在最前面。

*写给自托管实例的运维人员。*

## 设置如何传到 Monica

Monica 从环境变量中读取设置。在服务器上，你把它们写进安装根目录下名为 `.env` 的文件，以 `.env.example` 的副本为起点。在容器中，你把它们传给容器。

Monica 在为生产环境配置时会编译配置。在服务器上更改某个值之后，请再次运行 `php artisan monica:setup --build`，然后重启队列工作进程，因为它们只在启动时读取一次设置。

### 管理区优先

有些设置也可以在管理区的 **实例设置** 页面中更改。每张表的 **管理区** 列会说明是哪些。对这些设置：

- 在管理区中保存的值优先于环境中的值。
- 在管理区中还原某项设置，会删除保存的值，环境中的值重新生效。
- 更改会立即作用于网页应用，一分钟内作用于队列工作进程。

@doc(admin.configuration) 介绍了这个页面。

## 每个实例都需要的设置

| 设置 | 默认值 | 作用 |
| --- | --- | --- |
| `APP_KEY` | 无。**必填** | 实例的加密密钥。见下文。 |
| `APP_URL` | `http://localhost`。**必填** | 实例的公开地址，例如 `https://monica.example.com`。Monica 用它生成链接，通行密钥也与它的主机绑定。 |
| `APP_ENV` | `production` | 供人们使用的实例用 `production`。在 `local` 和 `testing` 之外，Monica 的每个链接都使用 `https`，所以实例必须通过 HTTPS 提供服务。 |
| `MONICA_SELF_HOSTED` | `false`。**必填** | 设为 `true`。这样账户在保险库、联系人或存储方面没有上限，不会出售任何东西，AI 助手也没有速率限制。它显示在管理区中，不能在那里更改。 |
| `DB_CONNECTION` | `sqlite` | 数据存放在哪种数据库：`sqlite`、`mysql`、`mariadb` 或 `pgsql`。见下文的数据库一节。 |
| `APP_TRUSTED_PROXIES` | 无 | **在反向代理之后必填。** 实例前面的代理的地址或地址段，用逗号分隔；也可以写 `*`，表示信任任何连接进来的代理。没有它，Monica 会把代理当作访问者，并忽略代理对请求的说明。 |

### 加密密钥

`APP_KEY` 会加密 Monica 在数据库中加密存放的内容，首先就是在管理区中保存的每一项设置，同时也为它通过邮件发送的链接签名。

用下面任一条命令生成一个，并保留 `base64:` 前缀：

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

把同一个密钥交给实例的每个进程：网页应用、队列工作进程和调度器。

:::warning
请在服务器之外保留一份 `APP_KEY` 的副本。如果丢失它，或者替换它却没有按下文所述保留旧密钥，那么在管理区中保存的设置以及 Monica 加密的其他一切都将无法再读取，任何数据库备份也无法找回。
:::

要更换密钥，请把新密钥放进 `APP_KEY`，旧密钥放进 `APP_PREVIOUS_KEYS`。Monica 会用新密钥加密，并且仍能读取旧密钥加密的内容。`APP_PREVIOUS_KEYS` 可以放多个密钥，用逗号分隔。

通行密钥依赖 `PASSKEYS_USER_HANDLE_SECRET`，不设置时它取 `APP_KEY` 的值。更改 `APP_KEY` 之前，请先把 `PASSKEYS_USER_HANDLE_SECRET` 设为旧密钥，这样人们已经注册的通行密钥仍保有创建时使用的密钥。

## 应用

| 设置 | 默认值 | 作用 | 管理区 |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | 显示在页面标题和邮件中的名称。 | 否 |
| `APP_DEBUG` | `false` | 在屏幕上显示错误的详细信息。供人们使用的实例请保持 `false`，因为这些详细信息包含部分配置。 | 否 |
| `APP_LOCALE` | `en` | 没有任何信息说明读者想用哪种语言时所用的语言。 | 否 |
| `APP_FALLBACK_LOCALE` | `en` | 某个句子没有翻译时所用的语言。 | 否 |
| `APP_TRUSTED_HOSTS` | 无 | 用逗号分隔的正则表达式，指明实例除了 `APP_URL` 的主机及其子域名之外还响应哪些主机。一旦设置，对任何其他主机的请求都会被拒绝。 | 否 |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | 实例通过 Cloudflare 提供服务时设为 `true`。这样它的地址段会与 `APP_TRUSTED_PROXIES` 一同被信任。更改其中任何一项后，请运行 `php artisan cloudflare:reload`。 | 否 |
| `APP_PREVIOUS_KEYS` | 无 | `APP_KEY` 的早先取值，用逗号分隔。 | 否 |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down` 的状态存放在哪里。 | 否 |
| `MONICA_INSTANCE` | `APP_URL` 的主机 | 实例在 `/api/status` 报告的名称。 | 否 |
| `MONICA_VERSION` | 已安装的版本 | 实例在 `/api/status` 报告的版本。请不要设置。 | 否 |
| `MONICA_COMMIT` | 已安装的提交 | `monica:setup` 用来比较、以判断是否需要重新填充参考数据的提交。请不要设置。 | 否 |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | 你的实例的使用条款所在的位置。 | 否 |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | 你的实例的隐私政策所在的位置。 | 否 |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | 本指南页眉所链接的公开网站。 | 否 |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | 搜索引擎能否收录任何人都能阅读的页面：本指南、开发者文档和市场。无论此项如何设置，其他页面都不会被收录。 | 否 |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | 无 | 分享链接的访问记录保留多少天。留空则保留每一条访问记录。 | 否 |
| `MONICA_SUPPORT_ENABLED` | `false` | 人们能否在 Monica 内部给管理员写信。 | 否 |
| `MONICA_CHANGELOG_ENABLED` | `false` | 实例是否显示“最新动态”及其投票和评论。 | 是 |

## 数据库

| 设置 | 默认值 | 作用 |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`、`mysql`、`mariadb` 或 `pgsql`。 |
| `DB_DATABASE` | SQLite 为 `database/database.sqlite`，其他为 `laravel` | SQLite 文件的路径，或数据库的名称。 |
| `DB_HOST` | `127.0.0.1` | 数据库服务器的主机。 |
| `DB_PORT` | `3306`，PostgreSQL 为 `5432` | 数据库服务器的端口。 |
| `DB_USERNAME`, `DB_PASSWORD` | `root`，空 | Monica 用来连接的账户。 |
| `DB_URL` | 无 | 把整个连接写成一个地址，代替上面的各项设置。 |
| `DB_SOCKET` | 无 | Unix 套接字，用于 MySQL 和 MariaDB。 |
| `DB_CHARSET`, `DB_COLLATION` | MySQL 和 MariaDB 为 `utf8mb4` 和 `utf8mb4_unicode_ci`，PostgreSQL 为 `utf8` | 连接的字符集和排序规则。 |
| `MYSQL_ATTR_SSL_CA` | 无 | 证书颁发机构文件，用于通过 TLS 连接 MySQL 或 MariaDB。 |
| `DB_SSLMODE` | `prefer` | PostgreSQL 如何使用 TLS。 |
| `DB_FOREIGN_KEYS` | `true` | SQLite 是否强制检查外键。请保持开启。 |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | 智能列表背后的查询在 MySQL、MariaDB 或 PostgreSQL 上最多能运行多久，超时就会被放弃。SQLite 没有这样的限制。 |

这些设置都不能在管理区中更改。

## 会话与缓存

| 设置 | 默认值 | 作用 |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | 会话存放在哪里：`database`、`file`、`redis` 或 `memcached`。 |
| `SESSION_LIFETIME` | `120` | 会话在没有活动的情况下持续多少分钟。 |
| `SESSION_ENCRYPT` | `false` | 会话内容在存放处是否加密。 |
| `SESSION_DOMAIN` | 无 | 只有要与子域名共享会话 cookie 时才需要。 |
| `SESSION_SECURE_COOKIE` | 无 | 设为 `true`，则只通过 HTTPS 发送会话 cookie。 |
| `SESSION_COOKIE` | 应用名称加上 `-session` | 会话 cookie 的名称。 |
| `CACHE_STORE` | `database` | 缓存存放在哪里：`database`、`file`、`redis`、`memcached` 或 `dynamodb`。 |
| `CACHE_PREFIX` | 由 `APP_NAME` 生成 | 只有多个应用共用一个缓存时才需要。 |
| `PENNANT_STORE` | `database` | 功能开关的状态存放在哪里。请保持原样。 |
| `REDIS_CLIENT` | `phpredis` | Monica 用来连接 Redis 的 PHP 扩展。请保持原样。 |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | 缓存、会话或队列使用 Redis 时的 Redis 服务器。 |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | 无 | Monica 连接 Redis 所用的账户。 |
| `REDIS_URL` | 无 | 把整个 Redis 连接写成一个地址。 |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | 无 | Redis 缓存存储值的方式：`php`、`igbinary`、`msgpack` 或 `json`，再加上 `lzf`、`zstd` 或 `lz4`。PHP Redis 扩展必须用你所选的方式编译。更改其中任何一项后，请运行 `php artisan cache:clear`。 |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | 缓存或会话使用 Memcached 时的 Memcached 服务器。 |

这些设置都不能在管理区中更改。

## 后台任务

| 设置 | 默认值 | 作用 |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | 后台任务在哪里排队：`database`、`redis`、`sqs` 或 `sync`。使用 `sync` 时没有任何排队：任务在发出请求的那次请求中完成，也不需要队列工作进程。`.env.example` 和已发布的容器镜像都设为 `sync`。 |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica 发送任务时使用的三种优先级各自对应的队列名称。请在队列为空时更改名称，然后重启工作进程。 |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | 失败的任务记录在哪里。 |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | 主数据库，`jobs`，`default`，`90` | `database` 队列：它的连接、它的表、它的默认队列，以及未完成的任务经过多少秒后重试。 |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` 队列的相同设置。 |

这些设置都不能在管理区中更改。

## 邮件

| 设置 | 默认值 | 作用 | 管理区 |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | 由什么发送邮件：`smtp`、`resend`、`sendmail` 或 `ses`。`log` 不发送任何东西，而是把每封邮件写进日志。 | 是 |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP 服务器。 | 是 |
| `MAIL_SCHEME` | 无 | SMTP 连接的协议，例如 `smtps`。 | 是 |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | 无 | SMTP 服务器的账户，由你的邮件服务商提供。 | 是 |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`，`APP_NAME` 的值 | 发送邮件所用的地址和名称。 | 是 |
| `RESEND_API_KEY` | 无 | 当 `MAIL_MAILER` 为 `resend` 时，你的 Resend 账户的密钥，来自它的控制台。 | 是 |
| `RESEND_WEBHOOK_SECRET` | 无 | Resend webhook 的签名密钥，来自它的控制台。没有它，Resend 发来的投递报告会被忽略。 | 是 |
| `MAIL_URL` | 无 | 把整个 SMTP 连接写成一个地址。 | 否 |
| `MAIL_EHLO_DOMAIN` | `APP_URL` 的主机 | Monica 向 SMTP 服务器自我介绍时使用的名称。 | 否 |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` 发送方式的命令。 | 否 |
| `MAIL_LOG_CHANNEL` | 无 | `log` 发送方式写入的日志通道。 | 否 |

`ses` 发送方式使用“文件”一节列出的 `AWS_ACCESS_KEY_ID`、`AWS_SECRET_ACCESS_KEY` 和 `AWS_DEFAULT_REGION` 设置。

## 文件

| 设置 | 默认值 | 作用 | 管理区 |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | 上传的文件存放在哪里：`local` 表示安装目录的 `storage/app/private` 文件夹，`s3` 表示存储桶。 | 否 |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | 无 | 存储桶的凭据，由你的存储服务商提供。 | 否 |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | 无 | 存储桶及其所在区域。 | 否 |
| `AWS_ENDPOINT` | 无 | 兼容 S3 但不是 Amazon 的存储服务的地址。 | 否 |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | 对 MinIO 等服务设为 `true`。 | 否 |
| `AWS_URL` | 无 | 存储桶的公开地址，当它与端点不同时使用。 | 否 |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | 单次上传的最大大小。请让它小于 PHP 配置中的 `upload_max_filesize` 和 `post_max_size`。 | 是 |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | 无 | 添加到图像字段的 JPEG、PNG 或 WebP 照片可保留的最长边，单位为像素。更大的照片会被缩小并保存为 WebP，同时去掉 EXIF 数据，不保留原图。留空则所有照片都按上传时的样子保存。 | 否 |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | 没有任何内容指向的文件在被删除前保留多少天。请保持在 30 或以上，即已删除的记录在回收站中等待的天数。 | 是 |

## 登录

| 设置 | 默认值 | 作用 | 管理区 |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | 是否允许人们创建账户。已有账户的人不受影响。 | 是 |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | 注册关闭期间，访客能否留下邮箱地址来等候账户。管理员在管理区的 **等候名单** 中放行他们。 | 是 |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | 是否允许人们通过邮件发给他们的链接登录。 | 是 |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | 登录链接有效多久。 | 是 |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | 勾选“记住我”的人保持登录多久。 | 是 |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | 身份确认有效多少秒，之后敏感更改会再次要求确认。 | 否 |
| `TURNSTILE_ENABLED` | `false` | 是否用 Cloudflare Turnstile 阻止机器人使用公开表单。 | 否 |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | 无 | 你的 Turnstile 小组件的密钥，来自 Cloudflare 控制台。 | 否 |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` 的值 | 通行密钥所依赖的密钥。更改 `APP_KEY` 之前，请先看上文的加密密钥。 | 否 |

### 通过外部提供方登录

当某个提供方的所有设置都填好后，它才会提供给用户。请在提供方自己的控制台中创建客户端标识符和密钥，并在那里把 `/sso/{name}/callback` 注册为返回地址，接在你的实例地址之后。所有这些设置都可以在管理区中更改。

| 提供方 | `{name}` | 设置 |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`，以及 `ENTRA_TENANT`（默认 `common`，接受任何 Microsoft 账户） |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`，以及用于自定义授权服务器的 `OKTA_AUTH_SERVER` |
| 任何其他 OpenID Connect 提供方 | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME`（按钮上的名称）, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`，或用 `APPLE_CLIENT_SECRET` 代替密钥 |

Apple 需要 `socialiteproviders/apple` 软件包，已发布的容器镜像不包含它。没有它，就不会提供 Apple 登录。

每个提供方还会读取一个你很少需要设置的返回地址，管理区也不能更改它：`GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`。

## 提醒与通知

| 设置 | 默认值 | 作用 | 管理区 |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | 提前多久准备提醒的日期。 | 是 |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | 被拒绝的通知最多重试几次。 | 是 |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | 失败多少次会关闭一个通道。 | 是 |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | 通知保留多久。 | 是 |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | 验证手机号码的验证码有效多久。 | 否 |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | 一个验证码允许尝试几次。 | 否 |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | 验证码最多发送几次。 | 否 |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | 再次索取验证码前要等待多久。 | 否 |
| `TELEGRAM_BOT_TOKEN` | 无 | 你的实例的 Telegram 机器人令牌，来自 BotFather。 | 是 |
| `TELEGRAM_BOT_URL` | 无 | 机器人的公开地址，例如 `https://t.me/YourBot`。 | 是 |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | 无 | 证明某次调用确实来自 Telegram 的密钥。用 `openssl rand -hex 32` 生成。 | 是 |
| `VONAGE_KEY`, `VONAGE_SECRET` | 无 | 你的 Vonage 账户的凭据，用于短信。发送的费用由运行实例的人承担。 | 是 |
| `VONAGE_SMS_FROM` | 无 | 收件人看到的发送方。有些国家会拒绝任何不是真实号码的发送方。 | 是 |

Telegram 需要 `laravel-notification-channels/telegram` 软件包，短信需要 `laravel/vonage-notification-channel`。已发布的容器镜像两者都不包含。没有对应的软件包时，该通道仍会列出，并说明它不可用。

## API、助手与手机

| 设置 | 默认值 | 作用 | 管理区 |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | 调用方没有指定时，API 列表的一页有多少项。 | 是 |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | 调用方可以请求的最大页面大小。 | 是 |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | 联系人摘要列表的同样两个数字。 | 否 |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | 集成活动保留多少天：API 密钥、已连接的应用和 AI 助手发出的每个请求。如果没有设置此项，仍会读取较早的 `MONICA_MCP_CALL_RETENTION_IN_DAYS`。 | 否 |
| `LARAVELSABRE_ENABLED` | `true` | 手机和其他应用能否通过 CardDAV 和 CalDAV 同步。 | 否 |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | 无 | 实例接受的每个移动应用的最旧版本，例如 `1.2.0`。留空则接受所有版本。 | 否 |

为已连接助手的令牌签名的密钥是两个文件，`storage/oauth-private.key` 和 `storage/oauth-public.key`。它们缺失时，`php artisan monica:setup` 会创建它们。如果想改为通过环境提供，请设置 `PASSPORT_PRIVATE_KEY` 和 `PASSPORT_PUBLIC_KEY`。

## 搜索

| 设置 | 默认值 | 作用 |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | 搜索引擎：`database`、`meilisearch`、`typesense`、`algolia`，或用 `null` 关闭搜索。`database` 不需要任何其他东西，但不容忍输入错误。 |
| `SCOUT_PREFIX` | 无 | 多个实例共用一个引擎时，索引名称的前缀。 |
| `SCOUT_QUEUE` | `true` | 记录是否在后台建立索引。 |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` 的值 | 建立索引所用的队列连接。 |
| `FULL_TEXT_INDEX` | `true` | `database` 引擎是否使用 MySQL、MariaDB 和 PostgreSQL 的全文索引。 |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`，无 | Meilisearch 服务器及其密钥。 |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`，一个占位值 | Typesense 服务器及其密钥。 |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | 无 | 你的 Algolia 应用的标识。 |

选好引擎之后，请运行 `php artisan monica:rebuild-search-index`。Meilisearch、Typesense 和 Algolia 各自需要一个客户端软件包，已发布的容器镜像一个也不包含。这些设置都不能在管理区中更改。

## 日志与错误报告

| 设置 | 默认值 | 作用 |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | 日志去向：`stack`、`single`、`daily`、`stderr`、`syslog`、`errorlog`、`slack`、`papertrail` 或 `null`。已发布的容器镜像设为 `stderr`。 |
| `LOG_STACK` | `single` | `stack` 通道写入的各个通道，用逗号分隔。 |
| `LOG_LEVEL` | `debug` | 保留的最低严重程度的消息。用 `warning` 或 `error` 可以让文件保持较小。 |
| `LOG_DAILY_DAYS` | `14` | `daily` 通道保留多少天。 |
| `SENTRY_LARAVEL_DSN` | 无 | 你的 Sentry 项目的地址。设置之后，错误会发送到那里。此项为空时会读取 `SENTRY_DSN`。 |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | 无 | 错误报告所带的环境和版本。 |
| `SENTRY_SAMPLE_RATE` | `1.0` | 发送的错误所占的比例。 |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | 无 | 被追踪和被分析性能的请求所占的比例。它们为空时不会追踪任何东西。 |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`，无 | Laravel Nightwatch 是否监视实例，以及你的 Nightwatch 账户的令牌。开启期间，请在应用旁边运行 `php artisan nightwatch:agent`。 |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch 追踪的请求所占的比例。 |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | 表单所携带的内容是否保存在追踪记录中。请保持关闭：提交给 Monica 的表单就是某个人的通讯录。 |

这些设置都不能在管理区中更改。

## 仅供 monicahq.com 使用的设置

这些设置决定 monicahq.com 出售什么。自托管实例会忽略这些上限，也不出售任何东西，所以请不要设置它们。

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`。

这四项上限和 `CASHIER_CURRENCY` 出现在管理区的 **实例设置** 页面中。

## 仅供开发使用的设置

这些设置是为参与 Monica 本身开发的人准备的。在供人们使用的实例上请不要设置它们。

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope 是一个调试工具，默认关闭：`TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`。

## 可以不管的设置

Monica 也会读取这些设置。每一项要么调整上文提到的某个服务，要么连接框架的某个部分，它的默认值适合实例使用。把它们列出来，是为了让 Monica 读取的每个名称都出现在本页。仓库中 `config/` 下的文件说明了每一项的作用。

- **身份验证。** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`。
- **会话。** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`。
- **缓存。** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`。
- **Redis。** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`。
- **其他邮件服务**，需要 Monica 不会安装的软件包。`POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`。
- **其他队列。** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`。
- **SQL Server**，Monica 不支持。`DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`。
- **Cloudflare。** `LARAVEL_CLOUDFLARE_REPLACE_IP`。
- **Octane**，用于 `main-octane-frankenphp` 镜像。`OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`。
- **MCP 应用。** `OPENAI_APPS_CHALLENGE_TOKEN`，OpenAI 为验证 MCP 服务器的域名而提供的令牌。除非你要发布应用，否则请留空。
- **日志。** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`。
- **搜索。** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`。
- **短信。** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`。
- **Sentry。** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`。
- **Nightwatch。** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`。
