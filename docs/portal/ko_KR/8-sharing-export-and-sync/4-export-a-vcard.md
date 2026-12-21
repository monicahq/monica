---
id: export.vcard
title: 연락처를 vCard로 내보내기
description: 연락처 하나를 어떤 주소록에서든 가져올 수 있는 .vcf 파일로 내려받아 한 번 전달하세요.
slug: yeollakcheoreul-vcardro-naebonaegi
section: gongyu-naebonaegi-donggihwa
last_updated: 2026-12-20
---

# 연락처를 vCard로 내보내기

vCard는 `.vcf`로 끝나는 작은 파일로, 휴대폰의 연락처 앱, 이메일 프로그램, 다른 Monica 사본 등 어떤 주소록에서든 읽을 수 있습니다. 연락처를 한 번 전달하고 싶을 때, 또는 누군가를 삭제하기 전에 사본을 남겨 두고 싶을 때 내보내세요.

## 연락처 내보내기

::::steps
:::step title="연락처 열기"
Joey Tribbiani처럼 내보낼 사람의 페이지를 여세요.
:::

:::step title="내보내기"
**연락처 편집** 옆의 메뉴를 열고 **vCard로 내보내기**를 선택하세요. 브라우저가 `joey-tribbiani.vcf`처럼 연락처의 이름을 딴 파일을 내려받습니다.

::screenshot{label="Joey Tribbiani 페이지의 상단. 연락처 편집 버튼과 그 옆의 메뉴 버튼이 있습니다" src="1-contacts.show.webp"}
:::

:::step title="다른 곳에서 열기"
연락처를 받을 기기나 프로그램에서 파일을 여세요. 대부분의 주소록은 바로 가져옵니다.
:::
::::

## 파일에 담기는 내용

파일에는 주소록이 이해하는 내용이 담깁니다. 이름, 별명, 생일과 그 밖의 매년 날짜, 이메일 주소, 전화번호, 우편 주소, 웹사이트, 분류, 사진입니다. 메모, 관계, 활동처럼 Monica에 적은 나머지는 모두 Monica에 남습니다.

:::warning
파일에는 민감함으로 표시한 필드도 포함됩니다. 파일을 받는 사람은 누구나 읽을 수 있습니다. 일부 정보만 공유하려면 대신 @doc(sharing.create-link, "공유 링크")를 사용하세요.
:::

## 연락처 여러 명

- **그룹.** 그룹 페이지에서 **사람 추가** 옆의 메뉴를 열고 **vCard로 내보내기**를 선택하세요. 파일에는 그룹 자체의 카드가 먼저 들어가고, 이어서 그룹에 속한 사람마다 카드가 하나씩 들어갑니다.
- **보관함 전체나 계정 전체.** 설정의 **내보내기** 또는 보관함 설정의 **이 보관함 내보내기**는 vCard가 아니라 `.json` 파일인 Monica 내보내기를 준비하며, 7일 동안 내려받을 수 있습니다.

연락처 파일을 가져오려면 @doc(import.vcard)를 따라 하세요. 휴대폰에서 연락처를 가져오거나 휴대폰과 보관함을 항상 맞춰 두려면 [CardDAV와 CalDAV](/docs/carddav)를 설정하세요. 양방향으로 동작합니다.

## 다음 단계

- 계속 동기화하려면 @doc(integrations.overview, "Monica를 다른 도구와 연결하기")를 참고하세요.
