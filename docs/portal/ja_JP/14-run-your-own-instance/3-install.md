---
id: hosting.install
title: Monica をインストールする
description: 公開されているイメージを使う Docker Compose、または自分で管理するサーバー上のソースから Monica のインスタンスをインストールし、最初のアカウントを作成します。
slug: monica-wo-insutoru-suru
section: jibun-no-insutansu-wo-unyo-suru
last_updated: 2026-12-27
---

# Monica をインストールする

このページでは、空のサーバーから、サインインできるインスタンスまでを順に説明します。方法は3つあります。プロジェクトが公開しているイメージを使う Docker Compose、自分で整えたサーバー上でソースからインストールする方法、そしてホスティングプロバイダーを使う方法です。

*セルフホストのインスタンスを運用する人向けです。*

## インストール方法を選ぶ

どの方法でも、得られる Monica は同じです。違いは、自分で面倒を見る範囲です。

- **Docker Compose。** イメージには PHP、ウェブサーバー、Monica 本体が入っています。2つのファイルを書いて、4つのコンテナを起動します。サーバーですでに Docker が動いている場合や、PHP を自分でインストールしたくない場合に向いています。
- **ソースから。** PHP、ウェブサーバー、データベースをインストールし、コードを取得してビルドします。サーバーですでに PHP のアプリケーションを動かしていて、その隣で Monica を動かしたい場合に向いています。
- **ホスティングプロバイダーから。** Monica をすぐに使える形でデプロイできるプロバイダーがあります。自分でファイルを書く必要はありませんが、その構成を保守するのは Monica のチームではなくプロバイダーです。提供しているプロバイダーは次のとおりです。
  - [Weeny Cloud](https://weeny.cloud/deploy/monica) は、データベース、キューワーカー、スケジューラーとともに Docker Compose 版を動かし、非公開の HTTPS アドレスを提供します。
  - [Pethost](https://pethost.dev/templates/monica/) は、PostgreSQL、キューワーカー、スケジューラーとともに Monica を動かします。インスタンスが起動する前に管理者アカウントを作成し、一般の登録は閉じたままにします。

## 始める前に

どの方法を選んでも、次の3つが必要です。

- **HTTPS で提供されるアドレス。** Monica はすべてのリンクを `https` で書き、パスキーは安全なアドレスでしか動きません。このページでは `https://monica.example.com` を使います。このアドレスが出てくる場所では、ご自身のアドレスに置き換えてください。
- **そのアドレスに HTTPS で応答するもの。** Docker Compose では、コンテナの前に置くリバースプロキシです。ソースからの場合は、証明書を設定したウェブサーバーです。
- **暗号化キー。** Monica は保存するものの一部を、このキーで暗号化します。今のうちに生成して、保管しておいてください。

```
echo -n 'base64:'; openssl rand -base64 32
```

:::warning
キーのコピーはサーバーの外に保管してください。失くすと、Monica が暗号化したものは読めなくなり、データベースのバックアップがあっても元には戻りません。キーが何を守っているかは、@doc(hosting.configuration) で説明しています。
:::

## Docker Compose でインストールする

サーバーに、Compose プラグイン付きの Docker が必要です。プロジェクトは、イメージを GitHub のコンテナレジストリに `ghcr.io/monicahq/monica` として公開しています。このページでは `main-apache` というラベルを使います。これは、Apache ウェブサーバーを備えた Monica の最新バージョンを指します。

インスタンスは4つのコンテナでできていて、すべて1つのファイルに記述します。

- `app` はブラウザーに応答します。起動時に、データベースも最新の状態にします。
- `queue` は、メールの送信などのバックグラウンド処理を行います。
- `cron` は、リマインダーなど、決まった時刻に実行する処理を開始します。
- `database` は MySQL サーバーです。

最初の3つは同じイメージを動かし、同じ設定、とりわけ上のキーを受け取る必要があります。下のファイルがそれを担います。

::::steps
:::step title="フォルダを作成する"
サーバー上にインスタンス用のフォルダを作成し、そこで作業します。

```
mkdir monica
cd monica
```
:::

:::step title="設定を書く"
そのフォルダに、`.env` という名前のファイルを作成します。ご自身のキー、アドレス、データベースのパスワードを書き込みます。パスワードは、英字と数字でできた長いものにしてください。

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

:::step title="Compose ファイルを書く"
その隣に、`compose.yaml` という名前のファイルを作成します。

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

:::step title="インスタンスを起動する"
コンテナを起動し、最初のコンテナがデータベースを準備する様子を見守ります。

```
docker compose up -d
docker compose logs -f app
```

最初の起動には 1、2分かかります。Apache が起動したことがログに表示されたら、Ctrl+C を押してログから抜けます。コンテナは動き続けます。
:::

:::step title="前面に HTTPS を置く"
`app` コンテナは、サーバーのポート 8080 で、サーバー自身に対してのみ待ち受けています。リバースプロキシをそこに向けてください。証明書を自分で取得してくれる Caddy なら、設定全体は次のとおりです。

```
monica.example.com {
    reverse_proxy 127.0.0.1:8080
}
```
:::
::::

`https://monica.example.com` を開きます。Monica のサインイン画面が表示されるはずです。

### 2つのファイルが決めること

- **`MONICA_SELF_HOSTED=true`** は、保管庫、連絡先、保存容量の上限をなくします。これがないと、monicahq.com の無料プランの上限がすべてのアカウントに適用されます。
- **`APP_TRUSTED_PROXIES=*`** は、リバースプロキシが各リクエストについて伝える内容を信用するよう、Monica に伝えます。ポートはサーバー自身に対してのみ開いていて、コンテナに届くのは自分のプロキシだけなので、ここでは安全です。ポートをもっと広く開く場合は、代わりにプロキシのアドレスを指定してください。
- **`QUEUE_CONNECTION=database`** は、バックグラウンド処理を `queue` コンテナに任せます。イメージのままでは、人が画面の前で待っている間にその処理を行ってしまいます。
- **`storage` ボリューム** には、人が添付したファイルと、Monica が自分用に生成するキーが入っています。`database` ボリュームには、それ以外のすべてが入っています。どちらかを削除すると、データが失われます。

:::warning
`docker compose down` はデータを残します。`docker compose down --volumes` は2つのボリュームを削除し、インスタンスのすべてのアカウントも一緒に失われます。
:::

`.env` の設定を変えたら、`docker compose up -d` をもう一度実行します。Compose が新しい値でコンテナを作り直します。

管理者を指名するコマンドなど、Monica のコマンドを実行するには、`app` コンテナの中で実行します。

```
docker compose exec app php artisan monica:list-flags
```

### Monica がストレージに書き込めない場合

Monica は、コンテナの中で `www-data` ユーザーとして動きます。2026年12月16日より前に公開されたイメージは別のユーザーを使っていたため、`storage` ボリュームのファイルは今もそのユーザーのものです。そのようなイメージから更新すると、`app` コンテナが何度も再起動を繰り返し、Monica がストレージに書き込めないことがログに表示されます。

ファイルの所有者を新しいユーザーに変えてから、Monica をもう一度起動します。

```
docker compose stop app
docker compose run --rm --no-deps --user root --entrypoint chown app -R www-data:www-data storage
docker compose up -d
```

変わるのはファイルの所有者だけで、中身は変わりません。以前のイメージで作ったボリュームのバックアップを復元したあとも、同じ操作をしてください。

### FrankenPHP で Monica を読み込んだままにする

`main-apache` イメージは、リクエストのたびに Monica を起動し直します。プロジェクトは `main-octane-frankenphp` も公開しており、こちらは Monica を一度だけ起動してメモリに保持し、すべてのリクエストにそこから応答します。この繰り返しの処理をサーバーに省かせたい場合は、こちらを選んでください。変更する理由がなければ `main-apache` のままにしてください。どちらも同じ Monica を実行します。

このイメージはブラウザへの応答だけを行います。`queue` コンテナと `cron` コンテナは `main-apache` イメージのままです。`compose.yaml` で、`app` に新しいイメージを指定し、ほかの 2 つには元のイメージを明記します。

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

`image` の行だけを変更し、ファイルのほかの部分はそのままにします。そのあと `docker compose up -d` を実行します。データはそのまま残り、元の行に戻せば元の構成に戻せます。

## ソースからインストールする

### サーバーに必要なもの

| ソフトウェア | バージョン | 用途 |
| --- | --- | --- |
| PHP | 8.4以降、PHP-FPM 付き | Monica を動かす |
| Composer | 2 | PHP パッケージをインストールする |
| Bun | `package.json` の `packageManager` に書かれているバージョン | スタイルとスクリプトを、一度だけビルドする |
| Git | 最近のバージョンならどれでも | コードを取得する |
| ウェブサーバー | nginx、Apache、Caddy | HTTPS に応答し、リクエストを PHP に渡す |
| データベース | SQLite、MySQL、MariaDB、PostgreSQL | 人が記録するすべてを保存する |

PHP には拡張機能も必要です。`bcmath`、`curl`、`intl`、`mbstring`、`sodium` などです。この一覧を手で確認する必要はありません。下の手順にあるコマンドが、足りないものを教えてくれます。ただし、公開イメージには入っているものの Composer が確認しない拡張が3つあるため、これらもインストールしてください。`gd`、`zip`、そしてお使いのデータベースの PDO ドライバー（`pdo_sqlite`、`pdo_mysql`、`pdo_pgsql`）です。`php -m` で、お使いの PHP にあるものを一覧できます。

手順では、Monica を `/var/www/monica` にインストールし、ウェブサーバーがユーザー `www-data` として動くと仮定しています。どちらも、お使いのサーバーに合わせて読み替えてください。

::::steps
:::step title="コードを取得する"
```
git clone https://github.com/monicahq/monica.git /var/www/monica
cd /var/www/monica
```
:::

:::step title="PHP パッケージをインストールする"
```
composer check-platform-reqs --no-dev
composer install --no-dev
```

最初のコマンドは、お使いの PHP に足りないものを一覧します。足りない拡張をインストールしてから、2つ目を実行してください。
:::

:::step title="設定を書く"
サンプルファイルをコピーし、`.env` をエディターで開きます。

```
cp .env.example .env
```

次の行を変更します。

```
APP_ENV=production
APP_KEY=base64:put-your-own-key-here
APP_DEBUG=false
APP_URL=https://monica.example.com
DEBUGBAR_ENABLED=false
QUEUE_CONNECTION=database
```

`MONICA_SELF_HOSTED=true` は、サンプルファイルのままにしてください。これで、保管庫、連絡先、保存容量の上限がなくなります。

サンプルファイルは SQLite を使っていて、データベースサーバーは不要です。MySQL、MariaDB、PostgreSQL を使うには、`DB_CONNECTION` を設定し、その下の `DB_` で始まる行を入力します。すべての設定は @doc(hosting.configuration) に一覧があります。
:::

:::step title="スタイルとスクリプトをビルドする"
```
bun install --frozen-lockfile
bun run build
```
:::

:::step title="データベースとアプリケーションを準備する"
セットアップコマンドの2つの部分を、この順番で実行します。

```
php artisan monica:setup --build --force
php artisan monica:setup --deploy --force
```

1つ目は、storage フォルダへのリンクを作り、AI アシスタントのトークンに署名するキーを作成し、設定をコンパイルします。2つ目はテーブルを作成し、マーケットプレイスのカテゴリなどの参照データを入力します。どちらも、データベースがまだ起動中であれば最長1分待ち、SQLite ファイルがなければ作成します。
:::

:::step title="ファイルをウェブサーバーに渡す"
ウェブサーバーは、2つのフォルダに書き込める必要があります。SQLite を使う場合は、データベースのフォルダにも書き込める必要があります。

```
chown -R www-data:www-data storage bootstrap/cache database
```

これ以降は、`php artisan` コマンドをすべてそのユーザーとして実行してください。コマンドの前に `sudo -u www-data` を付けます。別のユーザーで実行すると、ウェブサーバーが書き込めないファイルが残ってしまいます。
:::
::::

:::note
Monica は設定をコンパイルします。`.env` を編集するたびに、`sudo -u www-data php artisan monica:setup --build --force` をもう一度実行し、そのあとキューワーカーを再起動してください。
:::

### ウェブサーバーを Monica に向ける

ウェブサーバーは `public` フォルダだけを提供し、ファイルではないリクエストはすべて `index.php` に渡す必要があります。PHP-FPM を使う nginx では、サイトの設定は次のようになります。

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

PHP-FPM のソケットのパスは、お使いのシステムによって異なります。nginx と PHP は、既定では小さなアップロードしか受け付けません。そのため、人が添付するファイルのサイズに合わせて、nginx の `client_max_body_size`、PHP の `upload_max_filesize` と `post_max_size` を引き上げてください。そのあと、たとえば Certbot で証明書を追加し、このアドレスが HTTPS で応答するようにします。

:::warning
ウェブサーバーを `/var/www/monica` そのものに向けてはいけません。このフォルダには、キーやパスワードを含む `.env` があり、ウェブサーバーは求めた人の誰にでもそれを渡してしまいます。
:::

### バックグラウンド処理を動かし続ける

ウェブサーバーの隣で、2つのものを動かし続ける必要があります。これがないと、メールは送られず、リマインダーも送信されません。

**キューワーカー** は、止まらないプロセスです。システムに動かし続けさせてください。systemd では、`/etc/systemd/system/monica-queue.service` を作成します。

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

そのあと、今すぐ、そして起動のたびに開始されるようにします。

```
systemctl enable --now monica-queue
```

**スケジューラー** は、cron が1分ごとに実行するコマンドです。`crontab -u www-data -e` でウェブサーバーのユーザーの crontab を開き、次の行を追加します。

```
* * * * * cd /var/www/monica && php artisan schedule:run >> /dev/null 2>&1
```

`https://monica.example.com` を開きます。Monica のサインイン画面が表示されるはずです。

## インストールのあとで

ホスティングプロバイダーがすでに管理者アカウントを作成している場合は、セットアップ時に選んだメールアドレスとパスワードでサインインしてください。下の3つの手順は不要です。

まだ誰もアカウントを持っていない場合は、次の手順で最初の管理者を作成します。

::::steps
:::step title="アカウントを作成する"
ブラウザーでインスタンスを開き、サインアップします。手順は @doc(start.create-account) で説明しています。
:::

:::step title="メールアドレスを確認する"
Monica が、アドレスを確認するためのリンクをメールで送ります。新しいインスタンスはメールを送らず、各メールをログに書き込みます。そこでリンクを読み、サインアップに使ったブラウザーで開いてください。

Docker Compose では次のようにします。

```
docker compose logs queue app
```

ソースからの場合、ログは `storage/logs/laravel.log` ファイルです。`Confirm my email address:` で始まる行を探してください。この行はキューワーカーが書き込むため、ワーカーが動いているときにしか現れません。
:::

:::step title="自分を管理者にする"
@doc(admin.first-administrator) に従ってください。Docker Compose では、そこに書かれているコマンドの前に `docker compose exec app` を付けます。
:::
::::

これらの既定の状態は、Monica を自分でインストールしたときのものです。ホスティングプロバイダーによっては変更されている場合があります。

- **アクセスできる人なら誰でもサインアップできます。** 登録は、既定で開いています。管理者が管理者エリアから閉じられます。@doc(admin.configuration) を参照してください。
- **メールは送られません。** `MAIL_MAILER` と、それに付随する設定を行うまでです。@doc(hosting.configuration) のメールの項に、それらが一覧にあります。
- **一部の機能はオフになっています。** まだ開発中のものはフラグの背後にあり、新しいインスタンスでは、1つを除くすべてのフラグがオフです。オンにする方法は @doc(admin.flags) で説明しています。

## 次のステップ

- @doc(admin.first-administrator)：管理者エリアを開く。
- @doc(hosting.configuration)：すべての設定とその既定値。
- @doc(admin.flags)：まだ開発中の機能をオンにする。

## リリースアーカイブを確認する

GitHub の各リリースには、アーカイブが1つとインベントリが2つ付いています。`monica-v1.2.3.tar.bz2` がアプリケーションです。`monica-v1.2.3.php.cdx.json` と `monica-v1.2.3.js.cdx.json` は、アプリケーションに含まれる PHP パッケージと JavaScript パッケージを、バージョンとライセンスとともに一覧にしたものです。どちらのインベントリも CycloneDX 形式で、セキュリティツールが読み取れます。

アーカイブには、GitHub が署名した証明があります。どのリポジトリのどのワークフローがそのファイルをビルドしたかが記されているので、本物のリリースと改変されたコピーを見分けられます。各インベントリは、アプリケーションアーカイブについての署名付きの証明に含まれています。確認には [GitHub CLI](https://cli.github.com) を使います。`v1.2.3` は、ダウンロードしたリリースに置き換えてください。

```bash
gh release download v1.2.3 --repo monicahq/monica
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica
```

各コマンドは、ファイルが検証されたことを表示し、検証できない場合は失敗します。失敗は、そのファイルがリリースでビルドされたものではないことを意味するので、インストールしないでください。

インベントリがリリースでビルドされたものであることを確認するには、アプリケーションアーカイブについての証明と照合します。ファイルがそのいずれかと一致すると、コマンドは `true` を表示します。JavaScript のインベントリには、`.js.cdx.json` ファイルで同じコマンドを繰り返してください。

```bash
gh attestation verify monica-v1.2.3.tar.bz2 --repo monicahq/monica \
  --predicate-type https://cyclonedx.org/bom --format json \
  | jq -e --arg s "$(jq -r .serialNumber monica-v1.2.3.php.cdx.json)" \
    'any(.[]; .verificationResult.statement.predicate.serialNumber == $s)'
```

:::note
証明は、公開リポジトリでビルドされたリリースにのみ存在します。自分のフォークなど、ほかの場所でビルドされたリリースには、証明なしでファイルだけが含まれます。
:::
