---
id: integrations.overview
title: Monica’ni boshqa vositalarga ulash
description: Boshqa dasturlar yozuvlaringizga yetishi uchun telefon sinxronlash, API va AI yordamchi orasidan tanlang.
slug: monicani-boshqa-vositalarga-ulash
section: ulashish-eksport-va-sinxronlash
last_updated: 2026-12-18
---

# Monica’ni boshqa vositalarga ulash

Monica boshqa dasturlarga yozganlaringizga yetishning uch usulini taklif qiladi. Ular kim foydalanishi va nima qila olishi bilan farq qiladi. Quyidagi qoʻllanmalarda tafsilotlar bor, bu sahifa esa birini tanlashga yordam beradi.

## Telefon va kompyuteringiz: CardDAV va CalDAV

Monica kontaktlaringizni allaqachon foydalanayotgan kontaktlar va taqvim ilovalarida koʻrish uchun foydalaning.

- **Kontaktlar** ikki tomonga sinxronlanadi. Har bir seyf manzillar kitobi sifatida koʻrinadi. Telefonda qoʻshgan odamingiz Monica’da paydo boʻladi, Monica’dagi oʻzgarish esa telefoningizga yetadi.
- **Taqvimlar** faqat oʻqish uchun. Har bir seyf takrorlanadigan sanalar, masalan tugʻilgan kunlar, taqvimini va vazifalar roʻyxatini qoʻllaydigan ilovalar uchun javob kutayotgan eslatmalar roʻyxatini taklif qiladi.

Uni [CardDAV va CalDAV](/docs/carddav) bilan sozlang.

## Oʻz skriptlaringiz: API

Yozuvlaringizni oʻqiydigan yoki oʻzgartiradigan dastur yozganingizda, masalan boshqa tizimdan odamlarni import qilish uchun foydalaning. API JSON bilan javob beradi, skript esa sozlamalaringizda yaratgan API kaliti bilan kiradi. Kalit maxfiy deb belgilangan maydonlarga faqat yaratayotganda **Bu kalit maxfiy deb belgilangan maydonlar qiymatlarini oʻqishiga ruxsat berish** ni belgilasangiz yetadi, buni @doc(security.api-keys) koʻrsatadi.

[API maʼlumotnomasini](/docs/api) oʻqing.

## AI yordamchi: MCP

Claude yoki ChatGPT kabi yordamchi suhbatda odamlarni qidirishi, qoʻshishi yoki shablonlaringizni shakllantirishi uchun foydalaning. Yordamchi API kaliti bilan yoki Monica’ga sizning nomingizdan kirish orqali ulanadi. Yordamchini istalgan vaqt sozlamalaringizdan uzishingiz mumkin.

monicahq.com da Claude va ChatGPT uchun alohida rasmiy Monica plagini bor: [Claude uchun plaginni](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) yoki [ChatGPT uchun plaginni](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25) oching, uni ulang va Monica hisobingizga kiring. API kaliti kerak emas. Plaginlar faqat monicahq.com ga yetadi. Kimdir oʻz serverida yuritadigan nusxada Monica’ni yordamchiga maxsus ulanish sifatida qoʻshing, MCP qoʻllanmasida koʻrsatilganidek.

[MCP qoʻllanmasiga](/docs/mcp) amal qiling.

## Uchalasining umumiy tomonlari

- **Ular siz sifatida harakat qiladi.** Telefon, skript yoki yordamchi qilgan hamma narsa sizning nomingizdan, siz foydalanadigan ekranlar bilan bir xil qoidalar asosida bajariladi.
- **Ular faqat hisobingizga yetadi.** Kalit yoki ulanish hech qachon boshqa birovning yozuvlariga yetmaydi.
- **Ularda soʻrov cheklovlari bor.** API va CardDAV birgalikda har bir odam uchun daqiqasiga 60 soʻrov qabul qiladi. monicahq.com da yordamchining daqiqasiga 60 soʻrovdan iborat oʻz cheklovi bor. Kimdir oʻz serverida yuritadigan nusxa yordamchilar uchun cheklov qoʻymaydi.

## Qaysi birini tanlash kerak

| Siz xohlaysiz | Foydalaning |
| --- | --- |
| Monica kontaktlarini telefonda koʻrish | CardDAV |
| Tugʻilgan kunlarni taqvim ilovasida koʻrish | CalDAV |
| Odamlarni boshqa tizimdan bir marta import qilish | API |
| Kontaktlaringiz haqida oddiy soʻzlar bilan savol berish | MCP |
| Bitta kontaktni kimgadir topshirish | Hech biri: @doc(export.vcard, "vCard eksport qiling") yoki @doc(sharing.create-link, "havola ulashing") |
