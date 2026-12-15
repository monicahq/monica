---
id: hosting.monitoring
title: Sentry로 인스턴스 모니터링하기
description: 내 Monica를 Sentry에 연결해 오류를 확인하고, 하는 일을 세고, 느린 페이지가 시간을 어디에 쓰는지 찾아보세요.
slug: sentryro-inseuteonseu-moniteoringhagi
section: chamgo-jaryo
last_updated: 2026-12-04
---

# Sentry로 인스턴스 모니터링하기

이 페이지는 Monica를 직접 운영하는 사람을 위한 것입니다. monicahq.com에서 Monica를 쓴다면 여기에서 설정할 것은 없습니다.

[Sentry](https://sentry.io)는 모니터링 서비스입니다. 내 Monica가 Sentry 프로젝트의 주소를 알면 세 가지 정보를 그곳으로 보냅니다.

- **오류**: 각 오류와 그에 이른 과정이 함께 와서, 인스턴스를 쓰는 사람들이 알려 주기 전에 문제를 알 수 있습니다.
- **측정값**: 인스턴스가 하는 일의 횟수입니다. 이번 주에 몇 명이 로그인했는지, 이메일이 몇 통 나갔는지, 어시스턴트가 도구를 몇 번 호출했는지 등입니다.
- **프로파일**: 느린 페이지나 느린 백그라운드 작업이 시간을 어디에 쓰는지를 함수 단위로 보여 줍니다.

Monica를 운영하는 데 이 중 어느 것도 필요하지 않습니다. 로그를 읽지 않고도 인스턴스가 건강한지 알고 싶거나, 무언가 느려서 이유를 알고 싶을 때 쓰세요.

## 인스턴스 연결하기

Sentry에서 Laravel 종류의 프로젝트를 만들고 Sentry가 주는 주소(`https://`로 시작하고 숫자로 끝납니다)를 복사하세요. 그다음 인스턴스의 설정에 넣으세요.

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

이때부터 오류와 측정값이 Sentry로 갑니다. 주소를 비워 두면 인스턴스 밖으로 아무것도 나가지 않습니다.

## 설정

| 설정 | 하는 일 | 기본값 |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Sentry 프로젝트의 주소. 비어 있는 동안에는 아무것도 보내지 않습니다. | 비어 있음 |
| `SENTRY_ENABLE_METRICS` | 아래의 측정값을 보냅니다. 오류는 계속 보내고 횟수 세기만 멈추려면 `false`로 설정하세요. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Sentry가 처음부터 끝까지 따라가는 요청과 작업의 비율로, `0`에서 `1` 사이입니다. | 꺼짐 |
| `SENTRY_PROFILES_SAMPLE_RATE` | 따라가는 요청과 작업 중 프로파일도 하는 비율로, `0`에서 `1` 사이입니다. | 꺼짐 |

`0.1`은 열 번에 한 번을 뜻합니다. `1`은 전부를 뜻하며, 시험해 보는 동안에는 맞지만 바쁜 인스턴스에서는 비용이 큽니다.

## 측정하는 것

각 측정값은 횟수입니다. Sentry는 내가 고른 기간에 몇 번 일어났는지 보여 주고, 속성별로 나누어 볼 수 있게 해 줍니다.

| 측정값 | 세는 때 | 속성 |
| --- | --- | --- |
| `account.created` | 누군가 계정을 만들 때 | `method`: `password`, `passkey` 또는 `provider` |
| `account.deleted` | 계정이 삭제될 때 | `requested_by`: `owner` 또는 `administrator` |
| `sign_in` | 누군가 로그인하거나 거부될 때 | `method`: `password`, `email_link`, `passkey` 또는 `provider`. `outcome`: `accepted` 또는 `refused` |
| `email.sent` | 이메일이 나갈 때 | `type`: `login_failed`나 `new_login` 같은 이메일의 종류, 또는 계정의 기록에 보관하지 않는 이메일은 `other` |
| `mcp.tool_called` | MCP로 연결된 어시스턴트가 도구를 호출할 때 | `tool`: 도구의 이름, 또는 `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` 또는 `error` |
| `data.transferred` | 계정 내보내기, 계정 가져오기 또는 vCard 내보내기가 끝날 때 | `kind`: `account_export`, `account_import` 또는 `vcard_export`. `outcome`: `succeeded`, `failed` 또는 `refused` |

몇 가지 세부 사항을 알면 횟수를 읽기 쉽습니다.

- 2단계 인증을 거친 로그인은 두 번째 단계가 끝날 때 한 번 셉니다.
- 앱이나 어시스턴트가 자기 키나 연결을 쓰는 것은 로그인이 아니므로 세지 않습니다.
- 그룹을 vCard로 내보내면 파일에 든 카드 한 장마다 하나씩 셉니다.
- 오류 때문에 끝나기 전에 취소된 것은 끝난 것으로 세지 않습니다.

요청, 데이터베이스 쿼리, 작업은 여기에서 측정하지 않습니다. 추적 비율을 설정하면 그 소요 시간이 이미 Sentry에 도착합니다.

## 느린 페이지가 시간을 어디에 쓰는지 찾기

프로파일링에는 두 가지가 필요합니다.

첫째, 추적이 켜져 있어야 합니다. Monica는 Sentry가 이미 따라가고 있는 요청이나 작업만 프로파일하기 때문입니다. 두 비율을 모두 설정하세요.

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

이 값이면 Sentry는 요청 열 개 중 하나를 따라가고, 따라가는 것은 모두 프로파일합니다. 추적 비율 없이 프로파일 비율만 있으면 아무것도 프로파일하지 않습니다.

둘째, PHP에 Excimer 확장이 필요합니다. 코드가 실행되는 동안 무엇을 하는지 기록합니다. Monica의 Docker 이미지에는 이미 들어 있습니다. 자기 서버에 Monica를 설치했다면 `pecl install excimer`로 설치하고 활성화한 뒤 PHP를 다시 시작하세요. 없어도 모든 페이지는 동작하며, Sentry가 프로파일을 받지 못할 뿐입니다.

Sentry에서 **추적** 아래의 느린 요청을 여세요. 프로파일이 붙어 있으며 어떤 함수에서 시간이 걸렸는지 보여 줍니다.

:::note
`/up`의 상태 점검은 따라가거나 프로파일하지 않으므로, 모니터링 서비스가 1분마다 확인해도 Sentry 프로젝트가 가득 차지 않습니다.
:::

## 인스턴스 밖으로 나가는 것

Monica는 주소록의 내용을 Sentry로 절대 보내지 않습니다. 측정값에는 위에 나열한 값만 담기며, 모두 고정된 목록에서 고른 것입니다. 계정, 사람, 보관함, 이메일 주소, 누군가 쓴 내용은 절대 들어가지 않습니다. Monica는 또한 요청하는 사람들의 주소 같은 Sentry의 개인 정보 수집도 꺼 둡니다.

오류 보고서에는 오류가 일어난 코드의 위치가 포함되고, 프로파일에는 실행된 함수의 이름이 포함됩니다.

## 다음 단계

- Monica가 쓰는 숫자는 @doc(reference.limits)에서 확인하세요.
- 내 인스턴스가 보내는 이메일은 @doc(reference.emails)에서 확인하세요.
