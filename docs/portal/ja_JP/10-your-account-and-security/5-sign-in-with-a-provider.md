---
id: signin.provider
title: GitHub、Google、Apple、Microsoft、Facebook でサインインする
description: GitHub、Google、Apple、Microsoft、Facebook のアカウントでサインインします。すでにあるアカウントに接続する方法も説明します。
slug: github-google-apple-microsoft-facebook-de-sainin-suru
section: akaunto-to-sekyuriti
last_updated: 2026-12-20
---

# GitHub、Google、Apple、Microsoft、Facebook でサインインする

ほかですでに持っているアカウントで、Monica にサインインできます。表示されるのは、お使いの Monica が提供しているサービスだけで、**GitHub で続行**、**Google で続行**のようになります。何も表示されない場合、お使いの Monica はどのサービスも提供していません。

Monica は、Keycloak、Auth0、Okta、または組織のアイデンティティプロバイダーを提供することもあります。その場合は、お使いの Monica を運用している人が付けた名前で表示されます。

## サインインする

サインイン画面で、**〇〇で続行**から目的のサービスを選びます。サービス側でサインインを求められたら行い、Monica が名前とメールアドレスを見ることを許可します。Monica に戻ると、サインインが完了しています。2要素認証をオンにしている場合は、先に Monica がコードを求めます。

そのたびに Monica はメールを送ります。件名は「GoogleでMonicaにサインインしました」のようになります。

## 初めてのとき

サービスが伝えたアドレスでアカウントを持っている人がいない場合、Monica はアカウントを作成します。名前はサービスが共有した名前で、パスワードはありません。Apple でメールアドレスを非公開にした場合、Monica が受け取るのは Apple が転送するアドレスで、アカウントもそのアドレスを使います。そのあと Monica はアドレスの確認を求めます。詳しくは @doc(start.create-account) をご覧ください。

そのアドレスをすでにアカウントが使っている場合、Monica は拒否し、**そのメールアドレスは既に別のアカウントで使われています。いつもの方法でサインインし、セキュリティ設定から Google を接続してください。** と表示します。これは、同じアドレスのサービスアカウントを使って、ほかの人があなたのアカウントに入ることを防ぎます。

## アカウントにサービスを接続する

::::steps
:::step title="セキュリティ設定を開く"
設定を開き、**セキュリティとアクセス**を選びます。
:::

:::step title="接続する"
**サインイン**の下にある**外部プロバイダー**を開き、サービスの横の**接続**を選びます。Monica はまず、ご本人であることの確認を求めます。

::screenshot{label="セキュリティ設定の外部プロバイダーのセクション。Google と接続ボタンが表示されています" src="1-settings.security.index.webp"}
:::

:::step title="許可する"
サービス側でサインインを求められたら行い、Monica を許可します。Monica に戻ると、**Google でサインインできるようになりました。** と表示されます。
:::
::::

アカウントには複数のサービスを接続できますが、同じサービスは1回だけです。サービスを接続すると、サインイン方法が1つ増え、減ることはありません。

## サービスの接続を解除する

**外部プロバイダー**で**接続を解除**を選び、確認します。それ以降は、パスワードまたはパスキーでサインインします。Monica は「GoogleがMonicaアカウントから接続解除されました」という件名のメールを送ります。

サービスの接続を解除できるのは、アカウントにほかのサインイン手段がある場合だけです。パスワードもパスキーもない場合、Monica は**接続を解除する前に、パスワードを設定するかパスキーを追加してください。** と表示します。@doc(security.password) または @doc(security.passkeys) をご覧ください。

## Monica を運用している場合

サービスは、必要な設定がすべて揃うと提供されます。設定は、環境変数か、管理者エリアの**外部プロバイダーでのサインイン**で指定します。サービス側には、お使いの Monica のアドレス `/sso/{name}/callback` を登録します。`{name}` は、2列目の名前です。

| サービス | 名前 | 指定するもの |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`、`GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`、`GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`（Services ID）、`APPLE_TEAM_ID`、`APPLE_KEY_ID`、`APPLE_PRIVATE_KEY`、または `APPLE_CLIENT_ID` と `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`、`ENTRA_CLIENT_SECRET`、1つの組織だけを受け付ける場合は `ENTRA_TENANT` も |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`、`FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`、`KEYCLOAK_REALM`、`KEYCLOAK_CLIENT_ID`、`KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`、`AUTH0_CLIENT_ID`、`AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`、`OKTA_CLIENT_ID`、`OKTA_CLIENT_SECRET`、カスタム認可サーバーを使う場合は `OKTA_AUTH_SERVER` も |
| ほかの OpenID Connect プロバイダー | `openidconnect` | `OIDC_BASE_URL`、`OIDC_CLIENT_ID`、`OIDC_CLIENT_SECRET`、ボタンに表示する名前として `OIDC_NAME` も |

Apple は、`composer require socialiteproviders/apple` でパッケージをインストールしたあとにのみ提供されます。それまでは、管理者エリアにパッケージがないと表示されます。`APPLE_PRIVATE_KEY` は、Apple から渡される `.p8` キーのテキスト（必要なら1行にしたもの）か、そのファイルのパスです。Monica はこのキーで毎回新しいシークレットに署名するため、更新の必要はありません。シークレットを自分で生成したい場合は、キーを空にして、`APPLE_CLIENT_SECRET` として指定します。Apple が受け付けるシークレットの有効期間は最長6か月なので、それまでに新しいものを生成する必要があります。両方を指定した場合は、キーが使われます。Apple は、https で配信される公開ドメインの戻り先アドレスしか受け付けないため、自分のコンピューターで動かしている Monica では試せません。

Keycloak、Auth0、Okta、Microsoft、そして最後の行は OpenID Connect を使います。サービスには https で到達できる必要があり、ディスカバリードキュメントを公開し、メールアドレスを共有しなければなりません。Microsoft はサインイン名を共有し、それがメールアドレスの形をしている場合に、Monica はそれをメールアドレスとして使います。
