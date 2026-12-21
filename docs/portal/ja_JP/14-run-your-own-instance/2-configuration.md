---
id: hosting.configuration
title: 設定リファレンス
description: インスタンスが環境から読み取るすべての設定について、既定値、役割、管理者エリアから変更できるかどうかを確認できます。
slug: settei-referensu
section: jibun-no-insutansu-wo-unyo-suru
last_updated: 2026-12-20
---

# 設定リファレンス

Monica が環境から読み取るすべての設定を、役割、既定値、管理者が管理者エリアから変更できるかどうかとともにまとめています。インスタンスの起動に欠かせない設定を最初に載せています。

*セルフホストのインスタンスを運用する人向けです。*

## 設定が Monica に届くしくみ

Monica は設定を環境変数から読み取ります。サーバーでは、インストール先のルートに `.env` という名前のファイルを作り、`.env.example` のコピーから書き始めます。コンテナでは、設定をコンテナに渡します。

Monica は本番用に設定を整えるときに、設定をまとめてコンパイルします。サーバーで値を変えたら、`php artisan monica:setup --build` をもう一度実行し、そのあとキューワーカーを再起動してください。キューワーカーは起動時に一度だけ設定を読み込むためです。

### まず管理者エリアを確認する

一部の設定は、管理者エリアの **インスタンス設定** 画面からも変更できます。各表の **管理者エリア** 列に、どの設定が対象かが書かれています。対象の設定には次のことが当てはまります。

- 管理者エリアから保存した値は、環境の値より優先されます。
- 管理者エリアで設定を元に戻すと、保存した値が削除され、環境の値が再び適用されます。
- 変更はウェブアプリケーションにはすぐに、キューワーカーには1分以内に反映されます。

@doc(admin.configuration) で、この画面を説明しています。

## どのインスタンスにも必要な設定

| 設定 | 既定値 | 内容 |
| --- | --- | --- |
| `APP_KEY` | なし。**必須** | インスタンスの暗号化キーです。下の説明を参照してください。 |
| `APP_URL` | `http://localhost`。**必須** | インスタンスの公開アドレスです。たとえば `https://monica.example.com` のように指定します。Monica はこのアドレスからリンクを作り、パスキーはこのホストに結び付きます。 |
| `APP_ENV` | `production` | 人が使うインスタンスでは `production` にします。`local` と `testing` 以外では、Monica はすべてのリンクを `https` で書くため、インスタンスは HTTPS で提供する必要があります。 |
| `MONICA_SELF_HOSTED` | `false`。**必須** | `true` に設定してください。すると、アカウントの保管庫、連絡先、保存容量に上限がなくなり、販売されるものはなくなり、AI アシスタントにもレート制限がかかりません。管理者エリアには表示されますが、そこでは変更できません。 |
| `DB_CONNECTION` | `sqlite` | データを保存するデータベースです。`sqlite`、`mysql`、`mariadb`、`pgsql` から選びます。下のデータベースの項を参照してください。 |
| `APP_TRUSTED_PROXIES` | なし | **リバースプロキシの背後では必須です。** インスタンスの前に置いたプロキシのアドレスまたは範囲をカンマで区切って指定します。接続してきたものをすべて信用する場合は `*` です。指定しないと、Monica はプロキシを訪問者とみなし、プロキシが伝えるリクエストの情報を無視します。 |

### 暗号化キー

`APP_KEY` は、Monica がデータベースに暗号化して保存するもの（管理者エリアから保存したすべての設定を含みます）を暗号化し、メールで送るリンクに署名します。

次のどちらかのコマンドで生成し、`base64:` の接頭辞は残してください。

```
php artisan key:generate --show
```

```
echo -n 'base64:'; openssl rand -base64 32
```

インスタンスのすべてのプロセス（ウェブアプリケーション、キューワーカー、スケジューラー）に同じキーを渡します。

:::warning
`APP_KEY` のコピーはサーバーの外に保管してください。失くした場合、または下で説明する方法で古いキーを残さずに置き換えた場合、管理者エリアから保存した設定をはじめ、Monica が暗号化したものはすべて読めなくなります。データベースのバックアップがあっても元には戻りません。
:::

キーを変更するには、新しいキーを `APP_KEY` に、古いキーを `APP_PREVIOUS_KEYS` に書きます。Monica は新しいキーで暗号化し、古いキーで暗号化されたものも引き続き読めます。`APP_PREVIOUS_KEYS` には、カンマで区切って複数のキーを指定できます。

パスキーは `PASSKEYS_USER_HANDLE_SECRET` に依存しています。設定しない場合は `APP_KEY` の値が使われます。`APP_KEY` を変更する前に `PASSKEYS_USER_HANDLE_SECRET` に古いキーを設定し、すでに登録されたパスキーが作成時のシークレットを保てるようにしてください。

## アプリケーション

| 設定 | 既定値 | 内容 | 管理者エリア |
| --- | --- | --- | --- |
| `APP_NAME` | `Monica` | ページタイトルとメールに表示される名前です。 | いいえ |
| `APP_DEBUG` | `false` | エラーの詳細を画面に表示します。詳細には設定の一部が含まれるため、人が使うインスタンスでは `false` のままにしてください。 | いいえ |
| `APP_LOCALE` | `en` | 読む人がどの言語を望むか分からないときに使う言語です。 | いいえ |
| `APP_FALLBACK_LOCALE` | `en` | 翻訳のない文に使う言語です。 | いいえ |
| `APP_TRUSTED_HOSTS` | なし | `APP_URL` のホストとそのサブドメインのほかに、インスタンスが応答するホストを示す正規表現を、カンマで区切って指定します。設定すると、それ以外のホストへのリクエストは拒否されます。 | いいえ |
| `LARAVEL_CLOUDFLARE_ENABLED` | `false` | インスタンスを Cloudflare 経由で提供するときは `true` にします。Cloudflare のアドレス範囲が `APP_TRUSTED_PROXIES` と並んで信頼されます。どちらかを変更したら `php artisan cloudflare:reload` を実行してください。 | いいえ |
| `APP_PREVIOUS_KEYS` | なし | `APP_KEY` の以前の値を、カンマで区切って指定します。 | いいえ |
| `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` | `file`, `database` | `php artisan down` の状態を保存する場所です。 | いいえ |
| `MONICA_INSTANCE` | `APP_URL` のホスト | インスタンスが `/api/status` で報告する名前です。 | いいえ |
| `MONICA_VERSION` | インストールされているリリース | インスタンスが `/api/status` で報告するバージョンです。設定しないままにしてください。 | いいえ |
| `MONICA_COMMIT` | インストールされているコミット | `monica:setup` が、参照データをもう一度投入する必要があるかを判断するために比べるコミットです。設定しないままにしてください。 | いいえ |
| `MONICA_TERMS_URL` | `https://monicahq.com/en/terms` | お使いのインスタンスの利用規約の場所です。 | いいえ |
| `MONICA_PRIVACY_URL` | `https://monicahq.com/en/privacy` | お使いのインスタンスのプライバシーポリシーの場所です。 | いいえ |
| `MONICA_MARKETING_URL` | `https://www.monicahq.com` | このガイドのヘッダーがリンクする公開サイトです。 | いいえ |
| `MONICA_SEARCH_ENGINE_INDEXING` | `true` | 誰でも読めるページ（このガイド、開発者向けドキュメント、マーケットプレイス）を検索エンジンに載せてよいかどうかです。それ以外のページは、この設定にかかわらず対象外です。 | いいえ |
| `MONICA_SHARE_LINK_VISIT_RETENTION_IN_DAYS` | なし | 共有リンクの訪問記録を保管する日数です。空にすると、すべての訪問記録を保管します。 | いいえ |
| `MONICA_SUPPORT_ENABLED` | `false` | Monica の中から管理者に連絡できるようにするかどうかです。 | いいえ |
| `MONICA_CHANGELOG_ENABLED` | `false` | インスタンスに、投票やコメントを含む新着情報を表示するかどうかです。 | はい |

## データベース

| 設定 | 既定値 | 内容 |
| --- | --- | --- |
| `DB_CONNECTION` | `sqlite` | `sqlite`、`mysql`、`mariadb`、`pgsql` から選びます。 |
| `DB_DATABASE` | SQLite では `database/database.sqlite`、それ以外では `laravel` | SQLite ファイルのパス、またはデータベースの名前です。 |
| `DB_HOST` | `127.0.0.1` | データベースサーバーのホストです。 |
| `DB_PORT` | `3306`、PostgreSQL では `5432` | データベースサーバーのポートです。 |
| `DB_USERNAME`, `DB_PASSWORD` | `root`、空 | Monica が接続に使うアカウントです。 |
| `DB_URL` | なし | 上の設定の代わりに、接続全体を1つのアドレスで指定します。 |
| `DB_SOCKET` | なし | MySQL と MariaDB 用の Unix ソケットです。 |
| `DB_CHARSET`, `DB_COLLATION` | MySQL と MariaDB では `utf8mb4` と `utf8mb4_unicode_ci`、PostgreSQL では `utf8` | 接続の文字セットと照合順序です。 |
| `MYSQL_ATTR_SSL_CA` | なし | MySQL または MariaDB に TLS で接続するための認証局ファイルです。 |
| `DB_SSLMODE` | `prefer` | PostgreSQL が TLS をどう使うかを決めます。 |
| `DB_FOREIGN_KEYS` | `true` | SQLite が外部キーを強制するかどうかです。オンのままにしてください。 |
| `MONICA_SMART_LIST_QUERY_TIMEOUT_IN_SECONDS` | `5` | スマートリストのクエリが MySQL、MariaDB、PostgreSQL で実行できる時間で、超えると中止されます。SQLite にはこの制限がありません。 |

これらは、管理者エリアからは変更できません。

## セッションとキャッシュ

| 設定 | 既定値 | 内容 |
| --- | --- | --- |
| `SESSION_DRIVER` | `database` | セッションの保存場所です。`database`、`file`、`redis`、`memcached` から選びます。 |
| `SESSION_LIFETIME` | `120` | 操作がない状態でセッションが続く時間（分）です。 |
| `SESSION_ENCRYPT` | `false` | セッションの内容を、保存先で暗号化するかどうかです。 |
| `SESSION_DOMAIN` | なし | セッションクッキーをサブドメインと共有するときだけ必要です。 |
| `SESSION_SECURE_COOKIE` | なし | セッションクッキーを HTTPS でのみ送るには `true` にします。 |
| `SESSION_COOKIE` | アプリケーション名のあとに `-session` を付けたもの | セッションクッキーの名前です。 |
| `CACHE_STORE` | `database` | キャッシュの保存場所です。`database`、`file`、`redis`、`memcached`、`dynamodb` から選びます。 |
| `CACHE_PREFIX` | `APP_NAME` から作られます | 複数のアプリケーションが1つのキャッシュを共有するときだけ必要です。 |
| `PENNANT_STORE` | `database` | フラグの状態の保存場所です。そのままにしてください。 |
| `REDIS_CLIENT` | `phpredis` | Monica が Redis に接続するときに使う PHP 拡張です。そのままにしてください。 |
| `REDIS_HOST`, `REDIS_PORT` | `127.0.0.1`, `6379` | キャッシュ、セッション、キューが Redis を使うときの Redis サーバーです。 |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | なし | Monica が Redis への接続に使うアカウントです。 |
| `REDIS_URL` | なし | Redis への接続全体を1つのアドレスで指定します。 |
| `REDIS_SERIALIZER`, `REDIS_COMPRESSION` | なし | Redis キャッシュが値を保存する方式です。`php`、`igbinary`、`msgpack`、`json` から選び、続けて `lzf`、`zstd`、`lz4` から選びます。PHP Redis 拡張は、選んだものに対応してビルドされている必要があります。どちらかを変更したら `php artisan cache:clear` を実行してください。 |
| `MEMCACHED_HOST`, `MEMCACHED_PORT` | `127.0.0.1`, `11211` | キャッシュまたはセッションが Memcached を使うときの Memcached サーバーです。 |

これらは、管理者エリアからは変更できません。

## バックグラウンド処理

| 設定 | 既定値 | 内容 |
| --- | --- | --- |
| `QUEUE_CONNECTION` | `database` | バックグラウンド処理が待機する場所です。`database`、`redis`、`sqs`、`sync` から選びます。`sync` では何も待機せず、処理を依頼したリクエストの間に実行するため、キューワーカーは不要です。`.env.example` と公開されているコンテナイメージは、どちらも `sync` を設定しています。 |
| `MONICA_QUEUE_HIGH`, `MONICA_QUEUE_DEFAULT`, `MONICA_QUEUE_LOW` | `high`, `default`, `low` | Monica が処理を送る3つの優先度それぞれに対応するキューの名前です。名前を変えるときは、そのキューが空の間に変更し、そのあとワーカーを再起動してください。 |
| `QUEUE_FAILED_DRIVER` | `database-uuids` | 失敗した処理を記録する場所です。 |
| `DB_QUEUE_CONNECTION`, `DB_QUEUE_TABLE`, `DB_QUEUE`, `DB_QUEUE_RETRY_AFTER` | メインのデータベース、`jobs`、`default`、`90` | `database` キューの接続、テーブル、既定のキュー、そして終わらなかった処理を再試行するまでの秒数です。 |
| `REDIS_QUEUE_CONNECTION`, `REDIS_QUEUE`, `REDIS_QUEUE_RETRY_AFTER` | `default`, `default`, `90` | `redis` キューについての同じ設定です。 |

これらは、管理者エリアからは変更できません。

## メール

| 設定 | 既定値 | 内容 | 管理者エリア |
| --- | --- | --- | --- |
| `MAIL_MAILER` | `log` | メールを運ぶ手段です。`smtp`、`resend`、`sendmail`、`ses` から選びます。`log` は何も送らず、各メールをログに書き込みます。 | はい |
| `MAIL_HOST`, `MAIL_PORT` | `127.0.0.1`, `2525` | SMTP サーバーです。 | はい |
| `MAIL_SCHEME` | なし | SMTP 接続のスキームです。たとえば `smtps` です。 | はい |
| `MAIL_USERNAME`, `MAIL_PASSWORD` | なし | SMTP サーバーのアカウントです。メールプロバイダーから入手します。 | はい |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | `hello@example.com`、`APP_NAME` の値 | メールの送信元のアドレスと名前です。 | はい |
| `RESEND_API_KEY` | なし | `MAIL_MAILER` が `resend` のときに使う、Resend アカウントのキーです。Resend のダッシュボードから入手します。 | はい |
| `RESEND_WEBHOOK_SECRET` | なし | Resend の Webhook の署名シークレットです。Resend のダッシュボードから入手します。これがないと、Resend が送る配信レポートは無視されます。 | はい |
| `MAIL_URL` | なし | SMTP 接続全体を1つのアドレスで指定します。 | いいえ |
| `MAIL_EHLO_DOMAIN` | `APP_URL` のホスト | Monica が SMTP サーバーに名乗るときの名前です。 | いいえ |
| `MAIL_SENDMAIL_PATH` | `/usr/sbin/sendmail -bs -i` | `sendmail` メーラーが実行するコマンドです。 | いいえ |
| `MAIL_LOG_CHANNEL` | なし | `log` メーラーが書き込むログチャンネルです。 | いいえ |

`ses` メーラーは、ファイルの項に載せている `AWS_ACCESS_KEY_ID`、`AWS_SECRET_ACCESS_KEY`、`AWS_DEFAULT_REGION` の設定を使います。

## ファイル

| 設定 | 既定値 | 内容 | 管理者エリア |
| --- | --- | --- | --- |
| `FILESYSTEM_DISK` | `local` | アップロードされたファイルの保存場所です。`local` はインストール先の `storage/app/private` フォルダ、`s3` はバケットを指します。 | いいえ |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | なし | バケットの認証情報です。ストレージのプロバイダーから入手します。 | いいえ |
| `AWS_BUCKET`, `AWS_DEFAULT_REGION` | なし | バケットとそのリージョンです。 | いいえ |
| `AWS_ENDPOINT` | なし | Amazon のものではない、S3 互換のストレージサービスのアドレスです。 | いいえ |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` | MinIO などのサービスでは `true` にします。 | いいえ |
| `AWS_URL` | なし | エンドポイントと異なる場合の、バケットの公開アドレスです。 | いいえ |
| `MONICA_MAX_FILE_SIZE_IN_KILOBYTES` | `10240` | 1回のアップロードの最大サイズです。PHP の設定の `upload_max_filesize` と `post_max_size` を超えないようにしてください。 | はい |
| `MONICA_PHOTO_MAX_SIDE_IN_PIXELS` | なし | 画像フィールドに追加した JPEG、PNG、WebP の写真が保てる最長辺のピクセル数です。それより大きい写真は縮小され、EXIF データを除いた WebP として保存され、元の写真は残りません。空にすると、すべての写真をアップロードしたまま保存します。 | いいえ |
| `MONICA_ORPHANED_FILE_GRACE_PERIOD_IN_DAYS` | `30` | どこからも参照されなくなったファイルを、削除するまで保管する日数です。削除した記録がゴミ箱で待つ日数である30日以上にしてください。 | はい |

## サインイン

| 設定 | 既定値 | 内容 | 管理者エリア |
| --- | --- | --- | --- |
| `MONICA_REGISTRATION_ENABLED` | `true` | アカウントを作成できるかどうかです。すでにアカウントを持っている人には影響しません。 | はい |
| `MONICA_PREVIEW_LIST_ENABLED` | `false` | 登録が閉じられている間に、訪問者がアカウントを待つためのメールアドレスを残せるかどうかです。管理者は、管理者エリアの**待機リスト**から参加を認めます。 | はい |
| `MONICA_MAGIC_LINK_ENABLED` | `true` | メールで届くリンクでサインインできるかどうかです。 | はい |
| `MONICA_MAGIC_LINK_DURATION_MINUTES` | `5` | サインインリンクが使える時間（分）です。 | はい |
| `MONICA_REMEMBER_DURATION_DAYS` | `400` | 「ログイン状態を保持する」にチェックを入れた人が、サインインしたままでいられる日数です。 | はい |
| `AUTH_PASSWORD_TIMEOUT` | `10800` | 本人確認の有効時間（秒）です。この時間が過ぎると、重要な変更で再び本人確認を求められます。 | いいえ |
| `TURNSTILE_ENABLED` | `false` | Cloudflare Turnstile で、公開フォームへのロボットのアクセスを防ぐかどうかです。 | いいえ |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | なし | Turnstile ウィジェットのキーです。Cloudflare のダッシュボードから入手します。 | いいえ |
| `PASSKEYS_USER_HANDLE_SECRET` | `APP_KEY` の値 | パスキーが依存するシークレットです。`APP_KEY` を変更する前に、上の暗号化キーの項を読んでください。 | いいえ |

### 外部プロバイダーでのサインイン

プロバイダーの設定がすべて入力されると、そのプロバイダーが選べるようになります。プロバイダー側のコンソールでクライアント ID とシークレットを作成し、リターンアドレスとして、インスタンスのアドレスの下の `/sso/{name}/callback` を登録してください。これらの設定はすべて、管理者エリアから変更できます。

| プロバイダー | `{name}` | 設定 |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`、そして `ENTRA_TENANT`（既定値は `common` で、あらゆる Microsoft アカウントを受け付けます） |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`、そしてカスタム認可サーバーでは `OKTA_AUTH_SERVER` |
| その他の OpenID Connect プロバイダー | `openidconnect` | `OIDC_BASE_URL`, `OIDC_NAME`（ボタンに表示される名前）, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`, `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`、またはキーの代わりに `APPLE_CLIENT_SECRET` |

Apple には `socialiteproviders/apple` パッケージが必要ですが、公開されているコンテナイメージには含まれていません。パッケージがないと、Apple は選べません。

各プロバイダーは、めったに設定する必要のないリターンアドレスも読み取ります。これは管理者エリアからは変更できません。`GITHUB_REDIRECT_URI`, `GOOGLE_REDIRECT_URI`, `ENTRA_REDIRECT_URI`, `FACEBOOK_REDIRECT_URI`, `KEYCLOAK_REDIRECT_URI`, `AUTH0_REDIRECT_URI`, `OKTA_REDIRECT_URI`, `OIDC_REDIRECT_URI`, `APPLE_REDIRECT_URI`。

## リマインダーと通知

| 設定 | 既定値 | 内容 | 管理者エリア |
| --- | --- | --- | --- |
| `MONICA_REMINDER_GENERATION_WINDOW_IN_DAYS` | `90` | リマインダーの日付を、どれだけ先まで準備しておくかです。 | はい |
| `MONICA_NOTIFICATION_MAXIMUM_ATTEMPTS` | `3` | 拒否された通知を再試行する回数です。 | はい |
| `MONICA_NOTIFICATION_CHANNEL_FAILURE_THRESHOLD` | `5` | 何回失敗するとチャンネルをオフにするかです。 | はい |
| `MONICA_NOTIFICATION_RETENTION_MONTHS` | `12` | 通知を保管する期間（月）です。 | はい |
| `MONICA_NOTIFICATION_PROOF_CODE_MINUTES` | `10` | 電話番号を確認するコードが使える時間（分）です。 | いいえ |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_ATTEMPTS` | `5` | コード1つに許される入力の回数です。 | いいえ |
| `MONICA_NOTIFICATION_PROOF_MAXIMUM_SENDS` | `3` | コードを送信する回数です。 | いいえ |
| `MONICA_NOTIFICATION_PROOF_RESEND_SECONDS` | `60` | コードを再度依頼できるようになるまでの待ち時間（秒）です。 | いいえ |
| `TELEGRAM_BOT_TOKEN` | なし | お使いのインスタンスの Telegram ボットのトークンです。BotFather から入手します。 | はい |
| `TELEGRAM_BOT_URL` | なし | ボットの公開アドレスです。たとえば `https://t.me/YourBot` です。 | はい |
| `TELEGRAM_BOT_WEBHOOK_SECRET` | なし | 呼び出しが本当に Telegram から来たことを証明するシークレットです。`openssl rand -hex 32` で生成します。 | はい |
| `VONAGE_KEY`, `VONAGE_SECRET` | なし | ショートメッセージ用の Vonage アカウントの認証情報です。送信にかかる費用は、インスタンスを運用する人が負担します。 | はい |
| `VONAGE_SMS_FROM` | なし | 受信者に表示される送信者です。実在の番号以外を認めない国もあります。 | はい |

Telegram には `laravel-notification-channels/telegram` パッケージが、ショートメッセージには `laravel/vonage-notification-channel` が必要です。公開されているコンテナイメージには、どちらも含まれていません。パッケージがないと、そのチャンネルは一覧に表示されますが、利用できないと表示されます。

## API、アシスタント、スマートフォン

| 設定 | 既定値 | 内容 | 管理者エリア |
| --- | --- | --- | --- |
| `MONICA_API_DEFAULT_ITEMS_PER_PAGE` | `25` | 呼び出し側が何も指定しないときに、API の一覧の1ページに含まれる項目数です。 | はい |
| `MONICA_API_MAXIMUM_ITEMS_PER_PAGE` | `100` | 呼び出し側が指定できる最大のページサイズです。 | はい |
| `MONICA_API_DEFAULT_CONTACT_SUMMARIES_PER_PAGE`, `MONICA_API_MAXIMUM_CONTACT_SUMMARIES_PER_PAGE` | `100`, `500` | 連絡先サマリーの一覧についての、同じ2つの数です。 | いいえ |
| `MONICA_INTEGRATION_CALL_RETENTION_IN_DAYS` | `90` | 連携のアクティビティを保管する日数です。APIキー、接続済みのアプリ、AI アシスタントが行ったすべてのリクエストが対象です。以前の `MONICA_MCP_CALL_RETENTION_IN_DAYS` も、こちらが設定されていないときは読み取られます。 | いいえ |
| `LARAVELSABRE_ENABLED` | `true` | スマートフォンなどのアプリが、CardDAV と CalDAV で同期できるかどうかです。 | いいえ |
| `MONICA_MINIMUM_ANDROID_VERSION`, `MONICA_MINIMUM_IOS_VERSION` | なし | インスタンスが受け付けるモバイルアプリの最も古いバージョンです。たとえば `1.2.0` です。空にすると、すべてのバージョンを受け付けます。 | いいえ |

接続済みのアシスタントのトークンに署名するキーは、`storage/oauth-private.key` と `storage/oauth-public.key` の2つのファイルです。`php artisan monica:setup` は、これらがないときに作成します。環境から渡したいときは、`PASSPORT_PRIVATE_KEY` と `PASSPORT_PUBLIC_KEY` を設定してください。

## 検索

| 設定 | 既定値 | 内容 |
| --- | --- | --- |
| `SCOUT_DRIVER` | `database` | 検索エンジンです。`database`、`meilisearch`、`typesense`、`algolia`、検索をオフにする `null` から選びます。`database` はほかに何も必要としませんが、入力ミスには対応できません。 |
| `SCOUT_PREFIX` | なし | 複数のインスタンスが1つのエンジンを共有するときの、インデックス名の接頭辞です。 |
| `SCOUT_QUEUE` | `true` | レコードをバックグラウンドでインデックスに登録するかどうかです。 |
| `SCOUT_QUEUE_CONNECTION` | `QUEUE_CONNECTION` の値 | インデックス登録が使うキュー接続です。 |
| `FULL_TEXT_INDEX` | `true` | `database` エンジンが、MySQL、MariaDB、PostgreSQL の全文インデックスを使うかどうかです。 |
| `MEILISEARCH_HOST`, `MEILISEARCH_KEY` | `http://localhost:7700`、なし | Meilisearch サーバーとそのキーです。 |
| `TYPESENSE_HOST`, `TYPESENSE_PORT`, `TYPESENSE_PROTOCOL`, `TYPESENSE_API_KEY` | `localhost`, `8108`, `http`、プレースホルダー | Typesense サーバーとそのキーです。 |
| `ALGOLIA_APP_ID`, `ALGOLIA_SECRET` | なし | お使いの Algolia アプリケーションの識別子です。 |

エンジンを選んだら、`php artisan monica:rebuild-search-index` を実行してください。Meilisearch、Typesense、Algolia にはそれぞれクライアントパッケージが必要ですが、公開されているコンテナイメージにはどれも含まれていません。これらの設定は、管理者エリアからは変更できません。

## ログとエラーレポート

| 設定 | 既定値 | 内容 |
| --- | --- | --- |
| `LOG_CHANNEL` | `stack` | ログの出力先です。`stack`、`single`、`daily`、`stderr`、`syslog`、`errorlog`、`slack`、`papertrail`、`null` から選びます。公開されているコンテナイメージは `stderr` を設定しています。 |
| `LOG_STACK` | `single` | `stack` チャンネルが書き込むチャンネルを、カンマで区切って指定します。 |
| `LOG_LEVEL` | `debug` | 記録される最も軽いメッセージのレベルです。`warning` または `error` にすると、ファイルが小さく済みます。 |
| `LOG_DAILY_DAYS` | `14` | `daily` チャンネルが保管する日数です。 |
| `SENTRY_LARAVEL_DSN` | なし | お使いの Sentry プロジェクトのアドレスです。設定すると、エラーがそこに送られます。これが空のときは `SENTRY_DSN` が読み取られます。 |
| `SENTRY_ENVIRONMENT`, `SENTRY_RELEASE` | なし | エラーレポートに含める環境とリリースです。 |
| `SENTRY_SAMPLE_RATE` | `1.0` | 送信するエラーの割合です。 |
| `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` | なし | トレースとプロファイルを取るリクエストの割合です。空の間は、何もトレースされません。 |
| `NIGHTWATCH_ENABLED`, `NIGHTWATCH_TOKEN` | `false`、なし | Laravel Nightwatch でインスタンスを監視するかどうかと、Nightwatch アカウントのトークンです。オンの間は、アプリケーションと並べて `php artisan nightwatch:agent` を実行してください。 |
| `NIGHTWATCH_REQUEST_SAMPLE_RATE` | `1.0` | Nightwatch がトレースするリクエストの割合です。 |
| `NIGHTWATCH_CAPTURE_REQUEST_PAYLOAD` | `false` | フォームが運んだ内容をトレースに残すかどうかです。オフのままにしてください。Monica に送られたフォームは、誰かのアドレス帳だからです。 |

これらは、管理者エリアからは変更できません。

## monicahq.com 専用の設定

これらの設定は、monicahq.com が販売するものを形づくります。セルフホストのインスタンスでは、上限は無視され、販売されるものもないため、設定しないままにしてください。

`MONICA_FREE_STORAGE_LIMIT_IN_BYTES`, `MONICA_FREE_VAULT_LIMIT`, `MONICA_FREE_CONTACT_LIMIT`, `MONICA_PAID_STORAGE_LIMIT_IN_BYTES`, `MONICA_MCP_REQUESTS_PER_MINUTE`, `MONICA_OFFER_TAG`, `MONICA_PRODUCT_TAG_KEY`, `MONICA_PRODUCT_TAG_VALUE`, `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`, `CASHIER_CURRENCY`, `CASHIER_CURRENCY_LOCALE`, `CASHIER_INVOICE_RENDERER`, `CASHIER_LOGGER`, `CASHIER_PAPER`, `CASHIER_PATH`, `CASHIER_PAYMENT_NOTIFICATION`, `CASHIER_REMOTE_ENABLED`。

4つの上限と `CASHIER_CURRENCY` は、管理者エリアの **インスタンス設定** 画面に表示されます。

## 開発専用の設定

Monica 自体の開発に携わる人のための設定です。人が使うインスタンスでは、設定しないままにしてください。

`APP_FAKER_LOCALE`, `MONICA_SCREENSHOT_LINK_ENABLED`, `MONICA_SCREENSHOT_LINK_LIFETIME_IN_MINUTES`, `DEBUGBAR_ENABLED`, `DEBUGBAR_EDITOR`, `DEBUGBAR_THEME`, `DEBUGBAR_LOCAL_SITES_PATH`, `DEBUGBAR_REMOTE_SITES_PATH`, `DB_TEST_DRIVER`, `DB_TEST_HOST`, `DB_TEST_PORT`, `DB_TEST_DATABASE`, `DB_TEST_USERNAME`, `DB_TEST_PASSWORD`, `LOCALIZATION_FILTER_ENABLED`, `VENDOR_PATH`.

Laravel Telescope はデバッグ用のツールで、既定ではオフです。`TELESCOPE_ENABLED`, `TELESCOPE_DOMAIN`, `TELESCOPE_PATH`, `TELESCOPE_DRIVER`, `TELESCOPE_QUEUE_CONNECTION`, `TELESCOPE_QUEUE`, `TELESCOPE_QUEUE_DELAY`, `TELESCOPE_RESPONSE_SIZE_LIMIT`, `TELESCOPE_BATCH_WATCHER`, `TELESCOPE_CACHE_WATCHER`, `TELESCOPE_CLIENT_REQUEST_WATCHER`, `TELESCOPE_COMMAND_WATCHER`, `TELESCOPE_DUMP_WATCHER`, `TELESCOPE_DUMP_WATCHER_ALWAYS`, `TELESCOPE_EVENT_WATCHER`, `TELESCOPE_EXCEPTION_WATCHER`, `TELESCOPE_GATE_WATCHER`, `TELESCOPE_JOB_WATCHER`, `TELESCOPE_LOG_WATCHER`, `TELESCOPE_MAIL_WATCHER`, `TELESCOPE_MODEL_WATCHER`, `TELESCOPE_NOTIFICATION_WATCHER`, `TELESCOPE_QUERY_WATCHER`, `TELESCOPE_REDIS_WATCHER`, `TELESCOPE_REQUEST_WATCHER`, `TELESCOPE_SCHEDULE_WATCHER`, `TELESCOPE_VIEW_WATCHER`。

## 触れなくてよい設定

Monica はこれらも読み取ります。それぞれ、上で挙げたサービスを調整するか、フレームワークの一部をつなぐもので、既定値のままでインスタンスに合います。Monica が読み取るすべての名前がこのページに載るように、一覧にしています。それぞれの役割は、リポジトリの `config/` の下のファイルに書かれています。

- **認証。** `AUTH_GUARD`, `AUTH_MODEL`, `AUTH_PASSWORD_BROKER`, `AUTH_PASSWORD_RESET_TOKEN_TABLE`。
- **セッション。** `SESSION_CONNECTION`, `SESSION_STORE`, `SESSION_TABLE`, `SESSION_PATH`, `SESSION_SAME_SITE`, `SESSION_HTTP_ONLY`, `SESSION_EXPIRE_ON_CLOSE`, `SESSION_PARTITIONED_COOKIE`。
- **キャッシュ。** `CACHE_STORAGE_DISK`, `CACHE_STORAGE_PATH`, `DB_CACHE_CONNECTION`, `DB_CACHE_TABLE`, `DB_CACHE_LOCK_CONNECTION`, `DB_CACHE_LOCK_TABLE`, `REDIS_CACHE_CONNECTION`, `REDIS_CACHE_LOCK_CONNECTION`, `MEMCACHED_PERSISTENT_ID`, `MEMCACHED_USERNAME`, `MEMCACHED_PASSWORD`, `DYNAMODB_CACHE_TABLE`, `DYNAMODB_ENDPOINT`。
- **Redis。** `REDIS_DB`, `REDIS_CACHE_DB`, `REDIS_CLUSTER`, `REDIS_PREFIX`, `REDIS_PERSISTENT`, `REDIS_MAX_RETRIES`, `REDIS_BACKOFF_ALGORITHM`, `REDIS_BACKOFF_BASE`, `REDIS_BACKOFF_CAP`。
- **その他のメールサービス**。Monica がインストールしないパッケージが必要です。`POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID`。
- **その他のキュー。** `BEANSTALKD_QUEUE_HOST`, `BEANSTALKD_QUEUE`, `BEANSTALKD_QUEUE_RETRY_AFTER`, `SQS_PREFIX`, `SQS_QUEUE`, `SQS_SUFFIX`。
- **SQL Server**。Monica は対応していません。`DB_ENCRYPT`, `DB_TRUST_SERVER_CERTIFICATE`。
- **Cloudflare。** `LARAVEL_CLOUDFLARE_REPLACE_IP`。
- **Octane**。`main-octane-frankenphp` イメージ用です。`OCTANE_SERVER`, `OCTANE_HTTPS`, `OCTANE_STATE_FILE`, `OCTANE_ROADRUNNER_COMMAND`, `OCTANE_ROADRUNNER_HTTP_MIDDLEWARE`。
- **MCP アプリ。** `OPENAI_APPS_CHALLENGE_TOKEN`。MCP サーバーのドメインを確認するために OpenAI が渡すトークンです。アプリを公開しないかぎり、空のままにしてください。
- **ログ。** `LOG_DEPRECATIONS_CHANNEL`, `LOG_DEPRECATIONS_TRACE`, `LOG_STDERR_FORMATTER`, `LOG_SYSLOG_FACILITY`, `LOG_SLACK_WEBHOOK_URL`, `LOG_SLACK_USERNAME`, `LOG_SLACK_EMOJI`, `LOG_PAPERTRAIL_HANDLER`, `PAPERTRAIL_URL`, `PAPERTRAIL_PORT`, `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`。
- **検索。** `SCOUT_IDENTIFY`, `TYPESENSE_PATH`, `TYPESENSE_CONNECTION_TIMEOUT_SECONDS`, `TYPESENSE_HEALTHCHECK_INTERVAL_SECONDS`, `TYPESENSE_NUM_RETRIES`, `TYPESENSE_RETRY_INTERVAL_SECONDS`, `TYPESENSE_IMPORT_ACTION`, `TYPESENSE_MAX_TOTAL_RESULTS`, `TURBOPUFFER_API_KEY`, `TURBOPUFFER_BASE_URL`, `TURBOPUFFER_REGION`, `TURBOPUFFER_TIMEOUT`, `TURBOPUFFER_CONNECT_TIMEOUT`, `TURBOPUFFER_RETRIES`。
- **ショートメッセージ。** `VONAGE_APPLICATION_ID`, `VONAGE_PRIVATE_KEY`, `VONAGE_SIGNATURE_SECRET`, `VONAGE_APP_NAME`, `VONAGE_APP_VERSION`。
- **Sentry。** `SENTRY_ORG_ID`, `SENTRY_SEND_DEFAULT_PII`, `SENTRY_SPOTLIGHT`, `SENTRY_ENABLE_LOGS`, `SENTRY_ENABLE_METRICS`, `SENTRY_LOG_LEVEL`, `SENTRY_LOGS_LEVEL`, `SENTRY_LOG_FLUSH_THRESHOLD`, `SENTRY_STRICT_TRACE_CONTINUATION`, `SENTRY_BREADCRUMBS_CACHE_ENABLED`, `SENTRY_BREADCRUMBS_COMMAND_JOBS_ENABLED`, `SENTRY_BREADCRUMBS_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_BREADCRUMBS_LIVEWIRE_ENABLED`, `SENTRY_BREADCRUMBS_LOGS_ENABLED`, `SENTRY_BREADCRUMBS_NOTIFICATIONS_ENABLED`, `SENTRY_BREADCRUMBS_QUEUE_INFO_ENABLED`, `SENTRY_BREADCRUMBS_SQL_BINDINGS_ENABLED`, `SENTRY_BREADCRUMBS_SQL_QUERIES_ENABLED`, `SENTRY_CRONS_MONITOR_SCHEDULED_TASKS`, `SENTRY_TRACE_CACHE_ENABLED`, `SENTRY_TRACE_CONTINUE_AFTER_RESPONSE`, `SENTRY_TRACE_DEFAULT_INTEGRATIONS_ENABLED`, `SENTRY_TRACE_GEN_AI_ENABLED`, `SENTRY_TRACE_GEN_AI_CHAT_ENABLED`, `SENTRY_TRACE_GEN_AI_EMBEDDINGS_ENABLED`, `SENTRY_TRACE_GEN_AI_EVALUATE_ENABLED`, `SENTRY_TRACE_GEN_AI_EXECUTE_TOOL_ENABLED`, `SENTRY_TRACE_GEN_AI_INVOKE_AGENT_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_ENABLED`, `SENTRY_TRACE_HTTP_CLIENT_REQUESTS_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_LIVEWIRE_ENABLED`, `SENTRY_TRACE_MISSING_ROUTES_ENABLED`, `SENTRY_TRACE_NOTIFICATIONS_ENABLED`, `SENTRY_TRACE_QUEUE_ENABLED`, `SENTRY_TRACE_QUEUE_JOBS_ENABLED`, `SENTRY_TRACE_REDIS_COMMANDS`, `SENTRY_TRACE_REDIS_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_BINDINGS_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_ENABLED`, `SENTRY_TRACE_SQL_ORIGIN_THRESHOLD_MS`, `SENTRY_TRACE_SQL_QUERIES_ENABLED`, `SENTRY_TRACE_VIEWS_ENABLED`。
- **Nightwatch。** `NIGHTWATCH_SERVER`, `NIGHTWATCH_DEPLOY`, `LARAVEL_CLOUD_DEPLOY_UUID`, `FORGE_DEPLOY_COMMIT`, `VAPOR_COMMIT_HASH`, `NIGHTWATCH_LOG_LEVEL`, `NIGHTWATCH_INGEST_URI`, `NIGHTWATCH_INGEST_TIMEOUT`, `NIGHTWATCH_INGEST_CONNECTION_TIMEOUT`, `NIGHTWATCH_INGEST_EVENT_BUFFER`, `NIGHTWATCH_COMMAND_SAMPLE_RATE`, `NIGHTWATCH_EXCEPTION_SAMPLE_RATE`, `NIGHTWATCH_FEATURE_SAMPLE_RATE`, `NIGHTWATCH_SCHEDULED_TASK_SAMPLE_RATE`, `NIGHTWATCH_CAPTURE_EXCEPTION_SOURCE_CODE`, `NIGHTWATCH_IGNORE_CACHE_EVENTS`, `NIGHTWATCH_IGNORE_MAIL`, `NIGHTWATCH_IGNORE_NOTIFICATIONS`, `NIGHTWATCH_IGNORE_OUTGOING_REQUESTS`, `NIGHTWATCH_IGNORE_QUERIES`, `NIGHTWATCH_REDACT_HEADERS`, `NIGHTWATCH_REDACT_PAYLOAD_FIELDS`。
