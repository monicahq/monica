---
id: integrations.overview
title: Monica를 다른 도구와 연결하기
description: 휴대폰 동기화, API, AI 어시스턴트 중에서 골라 다른 소프트웨어가 내 기록에 접근하게 하세요.
slug: monicareul-dareun-doguwa-yeongyeolhagi
section: gongyu-naebonaegi-donggihwa
last_updated: 2026-12-18
---

# Monica를 다른 도구와 연결하기

Monica에는 다른 소프트웨어가 내 기록에 접근하는 세 가지 방법이 있습니다. 누가 쓰는지와 할 수 있는 일이 서로 다릅니다. 아래에 링크된 가이드에 자세한 내용이 있으며, 이 페이지는 그중 하나를 고르는 데 도움을 줍니다.

## 휴대폰과 컴퓨터: CardDAV와 CalDAV

이미 쓰고 있는 연락처 앱과 캘린더 앱에서 Monica 연락처를 보려면 이 방법을 쓰세요.

- **연락처**는 양방향으로 동기화됩니다. 각 보관함이 주소록으로 나타납니다. 휴대폰에서 추가한 사람은 Monica에 나타나고, Monica에서 바꾼 내용은 휴대폰에 전달됩니다.
- **캘린더**는 읽기 전용입니다. 각 보관함은 생일 같은 반복되는 날짜의 캘린더와, 작업 목록을 지원하는 앱을 위한 답변 대기 중인 리마인더 목록을 제공합니다.

[CardDAV와 CalDAV](/docs/carddav)로 설정하세요.

## 직접 만든 스크립트: API

다른 시스템의 사람들을 가져오는 것처럼 기록을 읽거나 바꾸는 프로그램을 직접 만들 때 쓰세요. API는 JSON으로 응답하며, 스크립트는 설정에서 만든 API 키로 로그인합니다. 키가 민감함으로 표시된 필드에 접근하려면, @doc(security.api-keys)에서 설명하듯 키를 만들 때 **이 키가 민감으로 표시된 필드의 값을 읽도록 허용**을 체크해야 합니다.

[API 레퍼런스](/docs/api)를 읽어 보세요.

## AI 어시스턴트: MCP

Claude나 ChatGPT 같은 어시스턴트가 대화 속에서 사람을 찾고, 추가하고, 템플릿을 다듬게 하려면 이 방법을 쓰세요. 어시스턴트는 API 키로 연결하거나, 나를 대신해 Monica에 로그인해서 연결합니다. 어시스턴트의 연결은 설정에서 언제든 끊을 수 있습니다.

monicahq.com에서는 Claude와 ChatGPT 각각에 공식 Monica 플러그인이 있습니다. [Claude용 플러그인](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) 또는 [ChatGPT용 플러그인](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25)을 열어 연결하고, Monica 계정에 로그인하세요. API 키는 필요하지 않습니다. 플러그인은 monicahq.com에만 연결됩니다. 누군가 자신의 서버에서 운영하는 인스턴스에서는 MCP 가이드에 나온 대로 Monica를 사용자 지정 커넥터로 어시스턴트에 추가하세요.

[MCP 가이드](/docs/mcp)를 따라 하세요.

## 세 가지의 공통점

- **나로서 동작합니다.** 휴대폰, 스크립트, 어시스턴트가 하는 모든 일은 내 이름으로 이루어지며, 내가 쓰는 화면과 같은 규칙을 따릅니다.
- **내 계정에만 접근합니다.** 키나 연결은 다른 사람의 기록에 접근하지 않습니다.
- **요청 제한이 있습니다.** API와 CardDAV를 합쳐 한 사람당 분당 60건의 요청을 받습니다. monicahq.com에서는 어시스턴트에게 분당 60건의 별도 제한이 있습니다. 누군가 자신의 서버에서 운영하는 인스턴스는 어시스턴트에 제한을 두지 않습니다.

## 어떤 것을 고를까

| 하고 싶은 일 | 사용할 것 |
| --- | --- |
| 휴대폰에서 Monica 연락처 보기 | CardDAV |
| 캘린더 앱에서 생일 보기 | CalDAV |
| 다른 시스템의 사람들을 한 번 가져오기 | API |
| 연락처에 대해 일상적인 말로 질문하기 | MCP |
| 연락처 하나를 누군가에게 건네기 | 둘 다 아님. @doc(export.vcard, "vCard로 내보내거나") @doc(sharing.create-link, "링크를 공유하세요") |
