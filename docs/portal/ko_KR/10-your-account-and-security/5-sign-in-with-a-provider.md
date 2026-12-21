---
id: signin.provider
title: GitHub, Google, Apple, Microsoft, Facebook으로 로그인하기
description: GitHub, Google, Apple, Microsoft 또는 Facebook 계정으로 로그인하고, 이미 가진 계정에 하나를 연결하세요.
slug: github-google-apple-microsoft-facebookeuro-login
section: gyejeonggwa-boan
last_updated: 2026-12-20
---

# GitHub, Google, Apple, Microsoft, Facebook으로 로그인하기

다른 곳에서 이미 가진 계정으로 Monica에 로그인합니다. 내 Monica가 제공하는 서비스만 **GitHub 로 계속**, **Google 로 계속**처럼 나타납니다. 하나도 보이지 않는다면 내 Monica가 제공하는 서비스가 없는 것입니다.

Monica는 Keycloak, Auth0, Okta 또는 조직의 ID 제공자를 제공할 수도 있습니다. 이런 서비스는 내 Monica를 운영하는 사람이 붙인 이름으로 나타납니다.

## 로그인하기

로그인 화면에서 서비스 이름이 붙은 **계속** 버튼을 선택하세요. 그 서비스에서 로그인하라고 하면 로그인하고, Monica가 내 이름과 이메일 주소를 볼 수 있도록 허용하세요. 그러면 Monica로 돌아와 로그인된 상태가 됩니다. 2단계 인증을 켜 두었다면 Monica가 먼저 코드를 요청합니다.

Monica는 로그인할 때마다 **Google 로 Monica에 로그인했습니다** 같은 제목의 이메일을 보냅니다.

## 처음 로그인할 때

서비스가 알려 준 주소로 가입한 계정이 없으면, Monica는 서비스가 공유한 이름으로 비밀번호가 없는 계정을 만듭니다. Apple에서 이메일 주소 숨기기를 선택했다면 Monica가 받는 주소는 Apple이 전달해 주는 주소이며, 계정에는 그 주소가 쓰입니다. 그다음 Monica는 @doc(start.create-account)에서 설명하듯이 주소를 확인하라고 요청합니다.

이미 그 주소를 쓰는 계정이 있으면 Monica는 거부하고 “**이미 해당 이메일 주소를 사용하는 계정이 있습니다. 평소대로 로그인한 다음 보안 설정에서 Google 를 연결하세요.**”라고 알려 줍니다. 내 주소를 사용한 서비스 계정으로 누군가 내 계정에 접근하는 일을 막기 위해서입니다.

## 서비스를 계정에 연결하기

::::steps
:::step title="보안 설정 열기"
설정을 열고 **보안과 접근**을 선택하세요.
:::

:::step title="연결하기"
**로그인** 아래의 **외부 제공자**를 열고 서비스 옆의 **연결하기**를 선택하세요. Monica가 먼저 본인이 맞는지 확인하라고 요청합니다.

::screenshot{label="Google이 보이고 연결하기 버튼이 있는, 보안 설정의 외부 제공자 섹션" src="1-settings.security.index.webp"}
:::

:::step title="허용하기"
서비스에서 로그인하라고 하면 로그인하고 Monica를 허용하세요. Monica로 돌아오면 “**이제 Google 로 로그인합니다.**”라고 알려 줍니다.
:::
::::

계정에는 여러 서비스를 연결할 수 있으며, 서비스마다 한 번씩만 연결됩니다. 서비스를 연결하면 로그인 방법이 하나 늘어나고, 줄어드는 것은 없습니다.

## 서비스 연결 해제하기

**외부 제공자**에서 **연결 해제**를 선택한 다음 확인하세요. 그 뒤로는 비밀번호나 패스키로 로그인하며, Monica는 **Google 가 Monica 계정에서 연결 해제되었습니다**라는 제목의 이메일을 보냅니다.

계정에 다른 로그인 방법이 있을 때만 서비스 연결을 해제할 수 있습니다. 비밀번호도 패스키도 없다면 Monica가 “**연결을 해제하기 전에 비밀번호를 설정하거나 패스키를 추가하세요.**”라고 알려 줍니다. @doc(security.password) 또는 @doc(security.passkeys)를 참고하세요.

## Monica를 직접 운영한다면

서비스에 필요한 설정을 모두 채우면 그 서비스가 제공됩니다. 환경 변수나 관리 공간의 **외부 제공자로 로그인**에서 채울 수 있습니다. 서비스 쪽에서는 내 Monica의 `/sso/{name}/callback` 주소를 등록하세요. 여기서 `{name}`은 두 번째 열의 이름입니다.

| 서비스 | 이름 | 채워야 하는 값 |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (서비스 ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, 또는 `APPLE_CLIENT_ID`와 `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, 그리고 한 조직만 받으려면 `ENTRA_TENANT` |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, 그리고 사용자 지정 인증 서버를 쓰려면 `OKTA_AUTH_SERVER` |
| 그 밖의 OpenID Connect 제공자 | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, 그리고 버튼에 표시할 이름을 정하는 `OIDC_NAME` |

Apple은 `composer require socialiteproviders/apple`로 패키지를 설치한 뒤에야 제공됩니다. 그전까지 관리 공간에는 패키지가 없다고 표시됩니다. `APPLE_PRIVATE_KEY`는 Apple이 주는 `.p8` 키의 내용이며, 필요하면 한 줄로 적거나 파일 경로를 적을 수 있습니다. Monica는 이 키로 매번 새 비밀 값을 서명하므로 갱신할 것이 없습니다. 비밀 값을 직접 만들고 싶다면 키를 비워 두고 `APPLE_CLIENT_SECRET`으로 넣으세요. Apple은 최대 6개월짜리만 받으므로 그 전에 새로 만들어야 합니다. 둘 다 넣으면 키가 쓰입니다. Apple은 https로 제공되는 공개 도메인의 돌아올 주소만 받으므로, 내 컴퓨터에서 돌아가는 Monica에서는 시험해 볼 수 없습니다.

Keycloak, Auth0, Okta, Microsoft와 마지막 줄은 OpenID Connect를 사용합니다. 서비스에는 https로 접속할 수 있어야 하고, 탐색 문서를 공개해야 하며, 이메일 주소를 공유해야 합니다. Microsoft는 로그인 이름을 공유하며, Monica는 그 이름이 이메일 주소 모양이면 이메일 주소로 사용합니다.
