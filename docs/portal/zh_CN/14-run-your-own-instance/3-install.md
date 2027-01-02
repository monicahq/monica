---
id: hosting.install
title: 安装 Monica
description: 用已发布的镜像通过 Docker Compose 安装 Monica 实例，或在你管理的服务器上从源码安装，然后创建第一个账户。
slug: anzhuang-monica
section: yunxing-ni-ziji-de-shili
last_updated: 2026-12-27
---

# 安装 Monica

本页带你从一台空服务器出发，得到一个可以登录的实例。它介绍三种方式：用 Docker Compose 和项目发布的镜像；在你自己搭建的服务器上从源码安装；或者通过托管服务商。

*写给自托管实例的运维人员。*

## 选择安装方式

它们得到的都是同一个 Monica，区别在于你需要照看的内容不同。

- **Docker Compose。** 镜像中包含 PHP、网页服务器和 Monica 本身。你写两个文件，启动四个容器。如果服务器上已经运行着 Docker，或者你不想自己安装 PHP，就选它。
- **从源码安装。** 你安装 PHP、网页服务器和数据库，然后获取代码并构建。如果你已经在服务器上运行 PHP 应用，并希望 Monica 和它们放在一起，就选它。
- **通过托管服务商。** 有些服务商提供现成的 Monica 部署。你不必自己写文件，但维护这套部署的是服务商，而不是 Monica 团队。提供这种部署的服务商有：
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) 运行 Docker Compose 版本，包括它的数据库、队列工作进程和调度器，并为你提供一个私有的 HTTPS 地址。
  - [Pethost](https://pethost.dev/templates/monica/) 运行带有 PostgreSQL、队列工作进程和调度器的 Monica。它会在实例启动之前创建你的管理员账户，并保持公开注册关闭。

## 开始之前

无论选择哪种方式，你都需要三样东西。

- **一个通过 HTTPS 提供服务的地址。** Monica 的每个链接都使用 `https`，通行密钥也只能在安全的地址上使用。本页使用 `https://monica.example.com`。请在看到它的每个地方换成你自己的地址。
- **能为该地址响应 HTTPS 的东西。** 使用 Docker Compose 时，这是容器前面的反向代理。从源码安装时，这是带证书的网页服务器。
- **一个加密密钥。** Monica 用它加密所存储的一部分内容。现在就生成一个并保存好：

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
请在服务器之外保留一份密钥的副本。如果丢失它，Monica 加密的内容就无法再读取，任何数据库备份也无法找回。@doc(hosting.configuration) 说明了这个密钥保护什么。
:::

## 用 Docker Compose 安装

服务器上需要安装带 Compose 插件的 Docker。项目把镜像发布在 GitHub 容器注册表中，名为 `ghcr.io/monicahq/monica`。本页使用标签 `main-apache`，它对应当前版本的 Monica 以及 Apache 网页服务器。

实例由四个容器组成，都写在同一个文件中：

- `app` 响应浏览器。它启动时也会把数据库更新到最新。
- `queue` 负责后台工作，例如发送邮件。
- `cron` 启动按固定时间运行的工作，例如提醒。
- `database` 是一台 MySQL 服务器。

前三个运行同一个镜像，必须收到相同的设置，其中最重要的是上面的密钥。下面的文件已经处理好了这一点。

::::steps
:::step title="创建文件夹"
在服务器上为实例创建一个文件夹，并在其中操作。

```
mkdir monica
cd monica
```
:::

:::step title="写入设置"
在该文件夹中创建名为 `.env` 的文件。把你自己的密钥、地址和数据库密码放进去。请选择由字母和数字组成的长密码。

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

:::step title="写入 Compose 文件"
在它旁边创建名为 `compose.yaml` 的文件。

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

:::step title="启动实例"
启动容器，然后观察第一个容器准备数据库的过程。

```
docker compose up -d
docker compose logs -f app
```

第一次启动需要一两分钟。当日志显示 Apache 已经启动时，按 Ctrl+C 退出日志。容器会继续运行。
:::

:::step title="在前面放上 HTTPS"
`app` 容器监听服务器的 8080 端口，且只对服务器本机开放。请让你的反向代理指向它。使用会自行获取证书的 Caddy，整个配置就是：

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

打开 `https://monica.example.com`。你应该会看到 Monica 的登录页面。

### 这两个文件决定了什么

- **`MONICA_SELF_HOSTED=true`** 会去掉保险库、联系人和存储方面的上限。没有它，monicahq.com 上免费方案的上限会适用于每个账户。
- **`APP_TRUSTED_PROXIES=*`** 让 Monica 相信反向代理对每个请求的说明。这里这样做是安全的，因为端口只对服务器本机开放，所以只有你的代理能访问容器。如果你把端口开放得更广，请改为填写你的代理的地址。
- **`QUEUE_CONNECTION=database`** 把后台工作交给 `queue` 容器。只用镜像的话，这些工作会在人们盯着屏幕等待时才去做。
- **`storage` 卷** 保存人们附加的文件，以及 Monica 为自己生成的密钥。`database` 卷保存其他一切。删除其中任何一个都会销毁数据。

:::warning
`docker compose down` 会保留你的数据。`docker compose down --volumes` 会删除两个卷，实例上的每个账户也随之消失。
:::

更改 `.env` 中的设置后，请再次运行 `docker compose up -d`。Compose 会用新的值重新创建容器。

要运行 Monica 的命令，例如指定管理员的那条命令，请在 `app` 容器中运行：

```
docker compose exec app php artisan monica:list-flags
```

### 如果 Monica 无法写入存储

Monica 在容器内以 `www-data` 用户运行。2026 年 12 月 16 日之前发布的镜像使用另一个用户，`storage` 卷中的文件仍属于那个用户。从这样的镜像更新后，`app` 容器会不断重启，其日志会提示 Monica 无法写入存储。

请将文件转交给新用户，然后重新启动 Monica：

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

这只会更改文件的所有者，不会更改文件内容。恢复用旧镜像制作的卷备份之后，也请执行同样的操作。

### 用 FrankenPHP 让 Monica 常驻内存

`main-apache` 镜像会为每个请求重新启动 Monica。项目还发布了 `main-octane-frankenphp`，它只启动一次 Monica，把它保留在内存中，并从内存里回答每个请求。如果你想让服务器省去这些重复的工作，就选它。如果没有理由更换，就继续用 `main-apache`：两者运行的是同一个 Monica。

这个镜像只回应浏览器，不处理其他事情。`queue` 和 `cron` 容器继续使用 `main-apache` 镜像。在 `compose.yaml` 中，把新镜像给 `app`，并在另外两个容器中写明原来的镜像：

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

只修改 `image` 行，文件的其余部分保持原样。然后运行 `docker compose up -d`。你的数据留在原处，想回去的话，把原来的行改回来即可。

## 从源码安装

### 服务器需要什么

| 软件 | 版本 | 用途 |
| --- | --- | --- |
| PHP | 8.4 或更高，并带有 PHP-FPM | 运行 Monica |
| Composer | 2 | 安装 PHP 软件包 |
| Bun | `package.json` 中 `packageManager` 下写明的版本 | 构建样式和脚本，只需一次 |
| Git | 任何较新的版本 | 获取代码 |
| 网页服务器 | nginx、Apache 或 Caddy | 响应 HTTPS，并把请求交给 PHP |
| 数据库 | SQLite、MySQL、MariaDB 或 PostgreSQL | 保存人们记录的一切 |

PHP 还需要扩展，其中包括 `bcmath`、`curl`、`intl`、`mbstring` 和 `sodium`。你不必手动检查这份清单：下面步骤中的一条命令会指出缺少哪些。Composer 不会检查另外三个已发布镜像自带的扩展，所以也请安装它们：`gd`、`zip`，以及你的数据库的 PDO 驱动（`pdo_sqlite`、`pdo_mysql` 或 `pdo_pgsql`）。`php -m` 会列出你的 PHP 已有的扩展。

这些步骤把 Monica 安装在 `/var/www/monica`，并假定网页服务器以用户 `www-data` 运行。请按你的服务器调整这两项。

::::steps
:::step title="获取代码"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="安装 PHP 软件包"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

第一条命令会列出你的 PHP 缺少什么。请安装缺少的扩展，然后运行第二条。
:::

:::step title="写入设置"
复制示例文件，然后在编辑器中打开 `.env`。

```
cp .env.example .env
```

修改这几行：

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

请保持 `MONICA_SELF_HOSTED=true` 与示例文件中一致。它会去掉保险库、联系人和存储方面的上限。

示例文件使用 SQLite，不需要数据库服务器。要使用 MySQL、MariaDB 或 PostgreSQL，请设置 `DB_CONNECTION`，并填写它下面以 `DB_` 开头的各行。@doc(hosting.configuration) 列出了每一项设置。
:::

:::step title="构建样式和脚本"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="准备数据库和应用"
按顺序运行设置命令的两个部分。

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

第一条链接存储文件夹，创建为 AI 助手的令牌签名的密钥，并编译配置。第二条创建数据表，并填充参考数据，例如市场的分类。如果数据库仍在启动，两条命令都最多等待一分钟；没有 SQLite 文件时，两条命令都会创建该文件。
:::

:::step title="把文件交给网页服务器"
网页服务器必须能写入两个文件夹；如果你使用 SQLite，还要能写入数据库文件夹。

```
chown -R www-data:www-data storage bootstrap/cache database
```

从现在起，请以该用户运行每一条 `php artisan` 命令，在前面加上 `sudo -u www-data`。以其他用户运行命令会留下网页服务器无法写入的文件。
:::
::::

:::note
Monica 会编译它的配置。每次编辑 `.env` 之后，请再次运行 `sudo -u www-data php artisan monica:setup --build --force`，然后重启队列工作进程。
:::

### 让网页服务器指向 Monica

网页服务器必须只提供 `public` 文件夹，不能提供其他文件夹，并把每个不是文件的请求交给 `index.php`。对于使用 PHP-FPM 的 nginx，站点配置如下：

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

PHP-FPM 套接字的路径取决于你的系统。nginx 和 PHP 默认只接受较小的上传，所以请把 nginx 中的 `client_max_body_size`，以及 PHP 中的 `upload_max_filesize` 和 `post_max_size`，调高到人们将要附加的文件的大小。然后添加证书，例如用 Certbot，让该地址通过 HTTPS 响应。

:::warning
绝不要把网页服务器指向 `/var/www/monica` 本身。该文件夹里有 `.env`，其中有你的密钥和密码，网页服务器会把它交给任何索取的人。
:::

### 让后台工作持续运行

网页服务器旁边必须运行两样东西。没有它们，就不会有邮件发出，也不会发送任何提醒。

**队列工作进程** 是一个永不停止的进程。请让你的系统保持它存活。使用 systemd 时，创建 `/etc/systemd/system/monica-queue.service`：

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

然后启动它，现在启动，并在每次开机时启动：

```
systemctl enable --now monica-queue
```

**调度器** 是由 cron 每分钟运行一次的命令。用 `crontab -u www-data -e` 打开网页服务器用户的 crontab，并添加这一行：

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

打开 `https://monica.example.com`。你应该会看到 Monica 的登录页面。

## 安装之后

如果你的托管服务商已经创建了你的管理员账户，请用设置时选择的邮箱地址和密码登录。跳过下面的三个步骤。

如果还没有人拥有账户，请按这些步骤创建第一位管理员。

::::steps
:::step title="创建你的账户"
在浏览器中打开你的实例并注册。@doc(start.create-account) 会带你完成。
:::

:::step title="确认你的邮箱地址"
Monica 会给你发一封邮件，里面有确认地址的链接。新实例不发送邮件：它把每封邮件写进日志。请在那里读取链接，并在你注册时用的浏览器中打开它。

使用 Docker Compose 时：

```
docker compose logs queue app
```

从源码安装时，日志是文件 `storage/logs/laravel.log`。请找以 `Confirm my email address:` 开头的那一行。它由队列工作进程写入，所以只有在工作进程运行之后才会出现。
:::

:::step title="让自己成为管理员"
按照 @doc(admin.first-administrator) 操作。使用 Docker Compose 时，请在它给出的命令前面加上 `docker compose exec app`。
:::
::::

自己安装 Monica 时适用这些默认情况。你的托管服务商可能会更改它们。

- **任何能访问它的人都可以注册。** 注册默认是开放的。管理员可以在管理区中关闭它：见 @doc(admin.configuration)。
- **在你设置 `MAIL_MAILER` 和与之配套的设置之前，它不发送邮件。** @doc(hosting.configuration) 的“邮件”一节列出了它们。
- **有些功能处于关闭状态。** 仍在开发中的功能放在功能开关后面，在新实例上，除了一个之外，每个功能开关都是关闭的。@doc(admin.flags) 介绍了如何开启它们。

## 下一步

- @doc(admin.first-administrator)，打开管理区。
- @doc(hosting.configuration)，查看每一项设置及其默认值。
- @doc(admin.flags)，开启仍在开发中的功能。

## 检查发布版压缩包

GitHub 上的每个发布版都附带一个压缩包和两份清单。`monica-v1.2.3.tar.bz2` 是应用本身。`monica-v1.2.3.php.cdx.json` 和 `monica-v1.2.3.js.cdx.json` 分别列出构成应用的 PHP 包和 JavaScript 包，以及它们的版本和许可证。两份清单都采用 CycloneDX 格式，安全工具可以读取。

压缩包有 GitHub 签名的声明作为依据。声明说明了是哪个仓库、哪个工作流构建了这个文件，因此你可以分辨正版发布和被人改动过的副本。每份清单都包含在一份关于应用压缩包的签名声明中。你可以用 [GitHub CLI](https://cli.github.com) 来检查。请把 `v1.2.3` 换成你下载的发布版。

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

每条命令都会输出文件已通过验证，验证失败时则报错。失败意味着这个文件不是该发布版构建出来的文件，所以不要安装它。

要检查某份清单是否由该发布版构建，请把它与关于应用压缩包的声明进行比对。文件与其中一份声明相符时，命令会输出 `true`。检查 JavaScript 清单时，用 `.js.cdx.json` 文件重复一遍。

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
只有在公开仓库中构建的发布版才有这些声明。在其他地方构建的发布版（例如在你自己的 fork 中）带有这些文件，但没有声明。
:::
