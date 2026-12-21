---
id: signin.provider
title: 使用 GitHub、Google、Apple、Microsoft 或 Facebook 登录
description: 用 GitHub、Google、Apple、Microsoft 或 Facebook 账户登录，并把其中一个连接到你已有的账户。
slug: shiyong-github-google-apple-microsoft-facebook-denglu
section: ni-de-zhanghu-yu-anquan
last_updated: 2026-12-20
---

# 使用 GitHub、Google、Apple、Microsoft 或 Facebook 登录

用你在别处已有的账户登录 Monica。只会出现你的 Monica 提供的服务，显示为 **使用 GitHub 继续**、**使用 Google 继续** 等。如果一个都没有，说明你的 Monica 没有提供。

Monica 也可以提供 Keycloak、Auth0、Okta，或某个组织的身份提供方，它会以托管你的 Monica 的人所起的名称显示。

## 登录

在登录页面，选择对应服务的按钮，例如 **使用 Google 继续**。如果需要，先在该服务登录，并允许 Monica 查看你的姓名和邮箱地址。随后你会回到 Monica，并已登录。如果你开启了两步验证，Monica 会先要求输入验证码。

每次登录，Monica 都会给你发邮件，主题类似 **你使用 Google 登录了 Monica**。

## 第一次使用时

如果没有任何账户使用该服务提供的地址，Monica 会为你创建一个账户，以该服务共享的姓名命名，且没有密码。如果你在 Apple 选择了隐藏邮箱地址，Monica 收到的就是 Apple 转发给你的地址，你的账户也使用这个地址。随后 Monica 会要求你验证地址，详见 @doc(start.create-account)。

如果已有账户使用该地址，Monica 会拒绝并显示 **已有账户使用该邮箱地址。请用你平时的方式登录，然后在安全设置中连接 Google。** 这样可以防止有人借助一个使用你的地址的服务账户进入你的账户。

## 把服务连接到你的账户

::::steps
:::step title="打开安全设置"
打开你的设置，选择 **安全与访问**。
:::

:::step title="连接"
在 **登录** 下打开 **外部提供方**，选择服务旁边的 **连接**。Monica 会先要求你确认是本人操作。

::screenshot{label="安全设置中的“外部提供方”部分，列出 Google 以及一个连接按钮" src="1-settings.security.index.webp"}
:::

:::step title="允许"
如果需要，请先登录该服务，并允许 Monica。随后你会回到 Monica，它会显示 **Google 现在为你登录。**
:::
::::

你的账户可以连接多个服务，每个服务只能连接一次。连接一个服务会增加一种登录方式，不会减少任何一种。

## 断开服务

在 **外部提供方** 下，选择 **断开**，然后确认。此后你用密码或通行密钥登录，Monica 会给你发一封主题为 **Google 已从你的 Monica 账户断开** 的邮件。

只有当你的账户还有其他登录方式时，才能断开服务。如果账户既没有密码也没有通行密钥，Monica 会显示 **断开之前，请先设置密码或添加通行密钥。** 请参阅 @doc(security.password) 或 @doc(security.passkeys)。

## 如果你自己托管 Monica

一个服务所需的每项设置都提供之后，它才会出现，设置可以放在环境变量中，也可以放在管理区的 **通过外部提供方登录** 下。请在该服务处登记你的 Monica 的地址 `/sso/{name}/callback`，其中 `{name}` 是第二列中的名称。

| 服务 | 名称 | 需要提供的内容 |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`、`GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`、`GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID`（服务 ID）、`APPLE_TEAM_ID`、`APPLE_KEY_ID`、`APPLE_PRIVATE_KEY`，或者 `APPLE_CLIENT_ID` 和 `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`、`ENTRA_CLIENT_SECRET`，以及仅接受某一个组织时用的 `ENTRA_TENANT` |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`、`FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`、`KEYCLOAK_REALM`、`KEYCLOAK_CLIENT_ID`、`KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`、`AUTH0_CLIENT_ID`、`AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`、`OKTA_CLIENT_ID`、`OKTA_CLIENT_SECRET`，以及自定义授权服务器用的 `OKTA_AUTH_SERVER` |
| 任何其他 OpenID Connect 提供方 | `openidconnect` | `OIDC_BASE_URL`、`OIDC_CLIENT_ID`、`OIDC_CLIENT_SECRET`，以及按钮上显示名称用的 `OIDC_NAME` |

Apple 只有在安装了它的软件包之后才会出现，安装命令是 `composer require socialiteproviders/apple`；在此之前，管理区会提示缺少该软件包。`APPLE_PRIVATE_KEY` 是 Apple 提供给你的 `.p8` 密钥的文本，必要时可写成一行，也可以是该文件的路径。Monica 每次都会用它签发新的密钥，因此无需续期。如果你更想自己生成密钥，请把私钥留空，并以 `APPLE_CLIENT_SECRET` 提供：Apple 接受的此类密钥最长有效六个月，所以你必须在到期前生成新的。两者都提供时，使用私钥。Apple 只接受通过 https 提供服务的公共域名上的返回地址，因此无法在你自己电脑上运行的 Monica 上试用。

Keycloak、Auth0、Okta、Microsoft 以及最后一行使用 OpenID Connect。该服务必须通过 https 访问，发布发现文档，并共享邮箱地址。Microsoft 共享的是登录名，当它的格式像邮箱地址时，Monica 就把它用作邮箱地址。
