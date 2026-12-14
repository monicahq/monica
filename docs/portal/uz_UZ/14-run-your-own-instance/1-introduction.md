---
id: hosting.introduction
title: Oʻz Monica nusxangizni ishga tushiring
description: Monica nusxasi nimadan iborat ekanini, oʻzingiz ishga tushirganingizda nima oʻzgarishini va har bir ish uchun qaysi sahifani oʻqishni bilib oling.
slug: oz-monica-nusxangizni-ishga-tushiring
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-06
---

# Oʻz Monica nusxangizni ishga tushiring

Monica ochiq manbali, uning nusxasini oʻz serveringizda ishga tushirishingiz mumkin. Bunday nusxa «nusxa» (instance) deb ataladi. Bu sahifalar uni ishga tushiradigan kishi uchun.

*Oʻzi joylashtirgan nusxa operatorlari uchun.*

## Xuddi shu mahsulot, chegaralarsiz

Oʻzingiz ishga tushirgan nusxa monicahq.com bilan bir xil Monica. Hech bir imkoniyat faqat joylashtirilgan versiya uchun saqlab qoʻyilmagan va bu qoʻllanmaning hammasi nusxangizdan foydalanuvchilarga ham tegishli.

Oʻzgaradigan narsa chegaralar. Nusxa oʻzi joylashtirilgan deb eʼlon qilingach, undagi hisobda seyflar, kontaktlar yoki xotira boʻyicha chegara boʻlmaydi, hech narsa sotuvga taklif qilinmaydi va AI yordamchilar sekinlashtirilmaydi. @doc(reference.limits) har bir raqamni sanab beradi va qaysilarini oʻzgartirish mumkinligini aytadi.

:::note
Nusxa siz `MONICA_SELF_HOSTED` ni `true` qilib belgilamaguningizcha oʻzi joylashtirilgan hisoblanmaydi. Busiz monicahq.com dagi bepul tarif chegaralari har bir hisobga qoʻllanadi. @doc(hosting.configuration) sahifasiga qarang.
:::

## Ikki rol

Bu sahifalar ikki kishiga murojaat qiladi, ular koʻpincha bir kishi boʻladi.

- **Operator** serverni ishga tushiradi: Monicaâni oʻrnatadi, muhitini sozlaydi, uni ishlab turadigan va zaxiralangan holda saqlaydi.
- **Administrator** nusxada hisobga ega va administrator huquqiga ega. U Monica ichidagi administrator maydonida ishlaydi va hech qachon buyruq qatoriga muhtoj boʻlmaydi.

Har bir sahifa birinchi xatboshisi ostida ikkisidan qaysi biriga moʻljallanganini aytadi.

## Nusxa nimadan iborat

- **Veb-ilova.** Monicaâning oʻzi, PHP’da yozilgan, brauzerga, API’ga va u bilan sinxronlanadigan telefonlarga javob beradi.
- **Maʼlumotlar bazasi.** SQLite, MySQL, MariaDB yoki PostgreSQL. Unda odamlar yozgan hamma narsa saqlanadi.
- **Navbat ishchisi.** Fonda ish bajaradigan jarayon, masalan elektron xat yuborish, shunda ekranda hech kim kutib turmaydi.
- **Rejalashtiruvchi.** Belgilangan vaqtlarda ishni boshlaydigan jarayon. U har besh daqiqada muddati kelgan bildirishnomalarni yetkazadi va har kecha tartibga keltiradi.
- **Chiqadigan elektron pochta.** Monica tizimga kirish havolalarini, xavfsizlik xabarnomalarini va eslatmalarni elektron xat bilan yuboradi. Pochta xizmatini sozlamaguningizcha u har bir xatni jurnaliga yozadi va hech narsa yubormaydi.
- **Fayl saqlash.** Odamlar biriktirgan fayllar va suratlar, odatda server diskida yoki S3 bilan mos keladigan idishda.
- **Qidiruv tizimi.** Ixtiyoriy. Usiz Monica oʻz maʼlumotlar bazasidan qidiradi.

## Litsenziya

Monica GNU Affero General Public License 3-versiya yoki undan keyingi versiyasi (`AGPL-3.0-or-later`) ostida nashr etilgan. Uni ishga tushirishingiz, oʻrganishingiz va oʻzgartirishingiz mumkin. Oʻzgartirgan versiyangizdan boshqalar foydalansa, litsenziya ularga oʻzgarishlaringizning manba kodini taklif qilishingizni talab qiladi. Toʻliq matn repozitoriydagi `LICENSE.md` faylida.

## Nusxangizni sozlash

1. @doc(hosting.configuration). Monicaâga muhit orqali beradigan har bir sozlama.
2. @doc(hosting.install). Nusxani Docker Compose bilan yoki manba kodidan oʻrnating.

## Nusxangizni boshqarish

3. @doc(admin.first-administrator). Siz tayinlamaguningizcha hech kim administrator emas.
4. @doc(admin.overview). Administrator nima qila oladi va nimani hech qachon qila olmaydi.
5. @doc(admin.configuration). Serverga tegmasdan sozlamani oʻzgartiring.
6. @doc(admin.accounts). Xotira, kirish, nofaollashtirish va oʻchirish.
7. @doc(admin.moderation). Odamlar bozorga yuborgan narsalarni koʻrib chiqing.
8. @doc(admin.flags). Hali yaratilayotgan imkoniyatni kim koʻrishini hal qiling.
9. @doc(admin.other-areas). Yordam soʻrovlari, agent hisobotlari, yangiliklar boʻyicha fikrlar va hisob-kitob.

:::note
Bu boʻlim hali yozilmoqda. Unda elektron pochta, fayl saqlash, tizimga kirish variantlari, qidiruv, zaxira nusxalar, yangilashlar va monitoring hali yoritilmagan.
:::
