---
id: signin.provider
title: GitHub, Google, Apple, Microsoft yoki Facebook bilan kirish
description: Kirish uchun GitHub, Google, Apple, Microsoft yoki Facebook hisobidan foydalaning va ulardan birini mavjud hisobingizga ulang.
slug: provayder-bilan-kirish
section: hisobingiz-va-xavfsizlik
last_updated: 2026-12-20
---

# GitHub, Google, Apple, Microsoft yoki Facebook bilan kirish

Monica’ga kirish uchun boshqa joyda allaqachon bor hisobdan foydalaning. Faqat Monica nusxangiz taklif qiladigan xizmatlar koʻrinadi, masalan, **GitHub bilan davom etish**, **Google bilan davom etish** va shunga oʻxshash tugmalar. Birortasi koʻrinmasa, Monica nusxangiz hech birini taklif qilmaydi.

Monica Keycloak, Auth0, Okta yoki tashkilotning identifikatsiya provayderini ham taklif qilishi mumkin, u Monica nusxangizni boshqaradigan kishi bergan nom bilan koʻrinadi.

## Kirish

Kirish ekranida xizmatni tanlang, masalan, **Google bilan davom etish**. Soʻrasa, u yerda kiring va Monica ismingiz hamda elektron pochta manzilingizni koʻrishiga ruxsat bering. Monica’ga tizimga kirgan holda qaytasiz. Ikki bosqichli tasdiqlashni yoqqan boʻlsangiz, Monica avval kod soʻraydi.

Monica har safar sizga **Siz Monica ga Google bilan kirdingiz** kabi mavzu bilan xat yuboradi.

## Birinchi marta

Xizmat bergan manzil bilan hech kimda hisob boʻlmasa, Monica siz uchun hisob yaratadi, unga xizmat ulashgan ism beriladi va parol boʻlmaydi. Apple’da elektron pochta manzilingizni yashirishni tanlagan boʻlsangiz, Monica oladigan manzil Apple sizga yoʻnaltiradigan manzil boʻladi va hisobingiz shu manzildan foydalanadi. Soʻng Monica manzilingizni tasdiqlashni soʻraydi, buni @doc(start.create-account) tushuntiradi.

Bu manzildan allaqachon bir hisob foydalanayotgan boʻlsa, Monica rad etadi va **Bu e-pochta manzilidan allaqachon bir hisob foydalanmoqda. Odatdagidek kiring, so’ng xavfsizlik sozlamalaringizdan Google ni ulang.** deydi. Bu hisobingizga manzilingiz bilan boshqa xizmat hisobi orqali kimdir kirib olishining oldini oladi.

## Xizmatni hisobingizga ulash

::::steps
:::step title="Xavfsizlik sozlamalarini oching"
Sozlamalarni oching va **Xavfsizlik va huquqlar** boʻlimini tanlang.
:::

:::step title="Ulang"
**Kirish** ostidagi **Tashqi provayderlar** boʻlimini oching va xizmat yonidagi **Ulash** tugmasini bosing. Monica avval bu siz ekaningizni tasdiqlashni soʻraydi.

::screenshot{label="Xavfsizlik sozlamalarining Tashqi provayderlar boʻlimi: Google va uning Ulash tugmasi" src="1-settings.security.index.webp"}
:::

:::step title="Ruxsat bering"
Soʻrasa, xizmatga kiring va Monica’ga ruxsat bering. Monica’ga qaytasiz, u **Google endi sizni tizimga kiritadi.** deydi.
:::
::::

Hisobingizni bir nechta xizmatga ulash mumkin, har birini bir martadan. Ulash kirish usulini qoʻshadi va hech birini olib tashlamaydi.

## Xizmatni uzish

**Tashqi provayderlar** ostida **Uzish** tugmasini bosing, soʻng tasdiqlang. Shundan keyin parol yoki kirish kaliti bilan kirasiz va Monica sizga **Google sizning Monica hisobingizdan uzildi** mavzusi bilan xat yuboradi.

Xizmatni faqat hisobingizda boshqa kirish yoʻli boʻlgandagina uzish mumkin. Na parol, na kirish kaliti boʻlmasa, Monica **Uni uzishdan oldin parol o’rnating yoki kirish kaliti qo’shing.** deydi. @doc(security.password) yoki @doc(security.passkeys) sahifasiga qarang.

## Monica’ni oʻzingiz boshqarsangiz

Xizmat u talab qiladigan har bir sozlama berilgandan keyin taklif qilinadi, ular muhitda yoki administrator maydonida, **Tashqi provayder orqali kirish** ostida beriladi. Xizmatda Monica nusxangizning `/sso/{name}/callback` manzilini roʻyxatdan oʻtkazing, bunda `{name}` ikkinchi ustundagi nom.

| Xizmat | Nom | Nimani kiritasiz |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY` yoki `APPLE_CLIENT_ID` va `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` va faqat bitta tashkilotni qabul qilish uchun `ENTRA_TENANT` |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` va maxsus avtorizatsiya serveri uchun `OKTA_AUTH_SERVER` |
| Boshqa har qanday OpenID Connect provayderi | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` va tugmadagi nom uchun `OIDC_NAME` |

Apple faqat uning paketi `composer require socialiteproviders/apple` bilan oʻrnatilgandan keyin taklif qilinadi, shu paytgacha administrator maydoni uning yoʻqligini aytadi. `APPLE_PRIVATE_KEY` bu Apple bergan `.p8` kalitining matni, kerak boʻlsa bir qatorda, yoki fayl yoʻli. Monica har safar u bilan yangi maxfiy qiymat imzolaydi, shuning uchun yangilash kerak emas. Maxfiy qiymatni oʻzingiz yaratishni xohlasangiz, kalitni boʻsh qoldiring va uni `APPLE_CLIENT_SECRET` sifatida bering: Apple uni koʻpi bilan olti oyga qabul qiladi, shuning uchun bundan oldin yangisini yaratishingiz kerak boʻladi. Ikkalasi ham berilsa, kalit ishlatiladi. Apple qaytish manzilini faqat https orqali xizmat qiladigan ochiq domenda qabul qiladi, shuning uchun uni oʻz kompyuteringizda ishlayotgan Monica’da sinab boʻlmaydi.

Keycloak, Auth0, Okta, Microsoft va oxirgi satr OpenID Connect dan foydalanadi. Xizmatga https orqali ulanish kerak, u kashfiyot hujjatini eʻlon qilishi va elektron pochta manzilini ulashishi kerak. Microsoft kirish nomini ulashadi, u elektron pochta shakliga ega boʻlsa, Monica uni elektron pochta manzili sifatida ishlatadi.
