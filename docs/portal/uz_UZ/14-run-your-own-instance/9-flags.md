---
id: admin.flags
title: Bayroqlarni yoqish va oʻchirish
description: Bayroq nima ekanini bilib oling va birini administrator maydonidan yoki buyruq qatoridan barcha hisoblar uchun yoki bitta hisob uchun yoqing yoki oʻchiring.
slug: bayroqlarni-yoqish-va-ochirish
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-05
---

# Bayroqlarni yoqish va oʻchirish

Bayroq hali yaratilayotgan imkoniyatni siz yoqmaguningizcha koʻzdan uzoqda saqlaydi. Bu sahifa bayroqlar nima ekanini va birini hamma uchun yoki bitta hisob uchun qanday almashtirishni tushuntiradi.

*Nusxa administratorlari uchun.*

## Bayroq nima

Monicaâning ayrim qismlari tugallanmasdan chiqadi. Ularning har biri bayroq ortida turadi va bayroq administrator yoqmaguncha oʻchiq. Imkoniyatni avval oʻz hisobingizda sinab koʻrishingiz, unga ishonch hosil qilgach hammaga berishingiz mumkin.

:::note
Yangi nusxada `mcp-server` dan boshqa har bir bayroq har bir hisob uchun oʻchiq. Boshqalarning ortidagi imkoniyatlar siz ularni yoqmaguningizcha nusxangizdagi hamma uchun yoʻq.
:::

Bayroq faqat tayyorlik haqida, boshqa hech narsa haqida emas. U hech qachon tarifga bogʻliq emas va oʻzi joylashtirilgan nusxada boshqa joydagi kabi ishlaydi.

Bayroqlar vaqtinchalik. Imkoniyat tugagach, Monicaâning yangi versiyasi uni hammaga beradi va uning bayrogʻi yoʻqoladi. Shuning uchun roʻyxat versiyadan versiyaga oʻzgaradi va boʻsh boʻlishi mumkin. Yozilayotgan paytda unda `groups`, `carddav` va `vcard-export` kabi nomlar bor. Ularni faqat misol deb oling.

## Bayroq oʻchiq boʻlganda odamlar nimani koʻradi

Bayrogʻi oʻchiq kishi imkoniyatdan hech narsani koʻrmaydi: menyu bandi ham, tugma ham, sahifa ham yoʻq. Monica uni xira qilib koʻrsatmaydi.

Bayroqni oʻchirish hech narsani oʻchirmaydi. Odamlar imkoniyat bilan yaratgan narsa saqlanadi va bayroq yana yoqilganda qaytadi.

## Funksiya bayroqlari ekranini oching

Yuqori panelda **Administrator maydoni** ni, soʻng yon panelda **Nusxa** ostidagi **Funksiya bayroqlari** ni tanlang.

Ekran har bir bayroqni nomi bilan roʻyxatlaydi. Nom ostida «12 ta hisobdan 3 tasi uchun yoniq» kabi satr nechta hisobda borligini aytadi. Nishon **Har bir hisob uchun yoniq** yoki **Har bir hisob uchun oʻchirilgan** deydi. Ekran **Hech qanday bayroq eʻlon qilinmagan** desa, nusxangizning har bir imkoniyati allaqachon hamma uchun mavjud.

## Bayroqni barcha hisoblar uchun almashtiring

::::steps
:::step title="Bayroqni tanlang"
Bayroq yonida **Har bir hisob uchun faollashtirish** ni tanlang.
:::

:::step title="Nima qilishini oʻqing"
Karta nima boʻlishini aytadi. **Uni faollashtirish** ni tanlang.
:::

:::step title="Bu siz ekaningizni tasdiqlang"
Parolingizni kiriting, kirish kalitingiz boʻlsa uni ishlating yoki **Menga tasdiqlash havolasini yuboring** ni tanlang. Bir ozdan keyin sizdan yana soʻralmaydi.
:::
::::

Imkoniyat har bir kishi ochadigan keyingi sahifadan boshlab har bir hisobda paydo boʻladi. Keyin yaratilgan hisoblarda ham u bor.

Uni qaytarib olish uchun **Har bir hisob uchun faolsizlantirish** ni, soʻng **Uni faolsizlantirish** ni tanlang.

:::warning
Bayroqni barcha hisoblar uchun faolsizlantirish imkoniyatni hamma uchun birdaniga, ular ochadigan keyingi sahifadan boshlab olib tashlaydi. Ularning maʼlumotlari saqlanadi, lekin bayroq yana yoqilmaguncha ularga yetib boʻlmaydi.
:::

## Bayroqni bitta hisob uchun almashtiring

Aytaylik, Rachel Green imkoniyatni hammadan oldin sinab koʻrishni soʻradi.

Yon panelda **Hisoblar** ni oching va uning hisobini tanlang (@doc(admin.accounts) ga qarang). **Funksiya bayroqlari** boʻlimida har bir bayroq shu hisob uchun **Yoniq** yoki **Oʻchirilgan** koʻrsatadi. **Yoqish** yoki **Oʻchirish** ni tanlang. Oʻzgarish darhol kuchga kiradi va bu parol soʻramaydi.

Shu boʻlimdagi **Barcha hisoblar uchun bayroqlar** havolasi sizni asosiy ekranga qaytaradi.

## Oxirgi almashtirish ustun turadi

Bitta hisob uchun almashtirilgan bayroq faqat shu hisobga qoʻllanadi, kimdir bayroqni barcha hisoblar uchun almashtirmaguncha. Barcha hisoblar uchun almashtirish bitta hisob uchun qilingan har bir tanlovni, har ikki yoʻnalishda ham, almashtiradi.

Masalan, `groups` ni Rachel uchun yoqasiz, soʻng barcha hisoblar uchun oʻchirasiz. Rachel ham uni yoʻqotadi. Uni yana u uchun yoqing va faqat unda bor boʻladi.

## Buyruq qatoridan

Ikki buyruq serverdagi terminaldan xuddi shuni qiladi. Ular parol soʻramaydi.

`monica:list-flags` har bir bayroqni, u har bir hisob uchun yoqilganmi va nechta hisobda borligini koʻrsatadi:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Haqiqiy nusxa bu qisqartirilgan misoldan koʻproq bayroqni roʻyxatlaydi. Umuman bayroq boʻlmaganda buyruq `No flag is declared.` deb javob beradi.

`monica:switch-flag` bayroq nomini, soʻng `on` yoki `off` ni, soʻng ikki parametrdan aynan bittasini oladi: nazarda tutilgan hisob egasining manzili bilan `--email=` yoki `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Buyruq mavjud boʻlmagan bayroqni, nusxada hech kim ishlatmaydigan manzilni, `on` yoki `off` dan boshqa holatni va ikkala parametr bilan yoki hech biri bilan chaqiruvni rad etadi. Manzil bosh harflaridan qatʼi nazar solishtiriladi.

## MCP server kaliti

Bir bayroq boshqacha: `mcp-server`. U tugallanishni kutmaydi. U boshidan yoniq va roʻyxatda butunlay qoladi. Bu AI yordamchilarga hisobga yetib borishga imkon beradigan MCP serverni (@doc(security.assistants) ga qarang) bitta hisobdan yoki hammadan qaytarib olish usulingiz.

U hisob uchun oʻchiq boʻlganda yordamchilar bu hisobga endi yetib bora olmaydi, yangi yordamchi ulab boʻlmaydi va MCP server haqidagi sahifalar yoʻqoladi. Allaqachon ulangan yordamchilar saqlanadi va kishi xavfsizlik sozlamalarida MCP server hozircha mavjud emasligini oʻqiydi.

## Nima qayd etiladi

Har bir almashtirish **Administrator jurnali** ga bayroq nomi bilan va, bitta hisob uchun, kishi ismi bilan yoziladi. Buyruq qatoridan qilingan almashtirish ham u yerga yoziladi.

## Keyingi qadamlar

- @doc(admin.accounts) hisobni ochish va uning bayroqlarini koʻrish uchun.
- @doc(admin.configuration) bayroq boʻlmagan sozlamalar uchun.
- @doc(admin.overview) administrator maydonining qolgan qismi uchun.
