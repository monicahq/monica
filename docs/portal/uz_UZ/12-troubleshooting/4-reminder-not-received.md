---
id: troubleshoot.reminder-not-received
title: Eslatma kelmadi
description: Nega kelmaganini bilish uchun tekshiruvlarni tartib bilan, eslatma sanasi va vaqt mintaqasidan kanallaringizgacha bajaring.
slug: eslatma-kelmadi
section: muammolarni-hal-qilish
last_updated: 2026-09-29
---

# Eslatma kelmadi

Bu tekshiruvlarni tartib bilan bajaring. Har biri qayerga qarashni aytadi. Eslatmadan pochta qutingizgacha butun yoʻlni @doc(reminders.how-they-work) tushuntiradi.

## 1. Eslatma bormi va faolmi?

Kontakt sahifasini oching, keyin **Eslatmalar** panelining pastidagi **… haqidagi barcha eslatmalar** ni oching. Eslatmani oching.

- **Uning sahifasida u toʻxtatilgani yozilgan**, masalan **Yozuv oʻchirilgan paytda hech narsa yuborilmaydi** yoki **Bu eslatmada amal qiladigan sana yoʻq**. Uning kontakti oʻchirilgan yoki u oʻqiydigan sana tozalangan yoki shablondan olib tashlangan. @doc(reminders.answer) har bir holatni va nima qilish kerakligini roʻyxatga chiqaradi.
- **Sana hali roʻyxatda yoʻq.** Monica kelgusi oylarning sanalarini har kecha rejalashtiradi. Uzoq kunga yangi qoʻshgan eslatmangizning sanasi hali koʻrinmasligi mumkin.

## 2. Sanaga allaqachon javob berilganmi?

Sana **Esladim** yoki **Unutdim** deb belgilangach, u uchun boshqa hech narsa yuborilmaydi. Eslatmaning **Tarix** iga qarang.

## 3. Kun va vaqt toʻgʻri edimi?

Eslatma oʻz kunida, oʻz mahalliy vaqtida, oʻz vaqt mintaqasida keladi va hech qachon oldin emas. Nyu-Yorkda 9:00 ga qoʻyilgan eslatma Parijda 15:00 da keladi. Uning **Vaqt mintaqasi** ni koʻrish uchun eslatmani **Tahrirlash** bilan oching, buni @doc(reminders.create) tushuntiradi.

## 4. Kanal yoqilgan va ishlayaptimi?

Sozlamalaringizni oching va **Bildirishnomalar** ni tanlang.

- **Hamma kanallar oʻchiq.** Monica eslatmani yozib qoʻyadi, lekin hech narsa yubormaydi. Bittasini yoqing.
- **Kanal oʻchirilgani aytilgan.** Unda bir necha marta ketma-ket hech narsa yetib bormadi, shuning uchun Monica uni ishlatishni toʻxtatdi va sizga xat yubordi. Sababini tuzating va uni qayta yoqing. @doc(notifications.channels) ga qarang.
- **Kanalda Sinov yuborish ni tanlang.** Sinov kelsa, kanal ishlaydi.

## 5. U chiqib ketdimi?

Sozlamalaringizda **Jurnallar** ni, keyin **Yuborilgan xatlar** ni tanlang. Eslatma xati eslatmaning soʻzlari ostida roʻyxatda boʻladi. U oʻsha yerda boʻlsa, muammo Monica va pochta qutingiz orasida: @doc(troubleshoot.no-email) ga qarang.

Hozir oʻzingizga nusxa ham yuborishingiz mumkin: seyfning **Eslatmalar** ida eslatmada **Yana** ni, keyin **Menga sinov yuborish** ni tanlang.

## 6. Tinch soatlar va kunlik xulosa

API orqali tinch soatlar yoki kunlik xulosa belgilagan boʻlsangiz, eslatma tinch soatlar tugaguncha kutishi yoki siz tanlagan soatdagi xulosa ichida kelishi mumkin.

## Nusxani boshqaradigan kishi uchun

Eslatmalar doimo ishlab turgan ikki narsani talab qiladi:

- **Rejalashtiruvchi**, har daqiqada. U sanalarni har kecha rejalashtiradi va muddati kelganini har besh daqiqada yuboradi.
- **`high` va `low` navbatlarga xizmat qiladigan navbat ishchisi.**

Rejalashtiruvchi ishlamasa, hech qanday eslatma yuborilmaydi, sinov xabarlari esa ishlayveradi, bu buni sezmay qolishni osonlashtiradi.
