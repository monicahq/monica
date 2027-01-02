---
id: tasks.overview
title: Qilishingiz kerak boʻlgan ishlarni kuzatib boring
description: Vazifalarni ular tegishli boʻlgan odamlar va narsalar yonida, yordamchi yoki API orqali saqlang va eslatma ularni siz uchun yaratsin.
slug: vazifalar
section: seyflar
last_updated: 2027-01-01
---

# Qilishingiz kerak boʻlgan ishlarni kuzatib boring

Vazifa siz qilmoqchi boʻlgan bitta ish: Monica’ning tugʻilgan kuniga stol band qilish, Ross’ga kitobini qaytarib yuborish, Marcel haqida veterinarga qoʻngʻiroq qilish. U seyfda, tegishli boʻlgan odamlar va narsalar yonida turadi.

:::note
Vazifalarning hali ekrani yoʻq. Ularni Monica’ga ulangan yordamchi yoki [API](/docs/api) orqali yaratasiz va bajarilgan deb belgilaysiz. **Seyflar** sahifasi har bir seyfdagi hali bajarilmagan vazifalarni sanaydi, vazifa haqidagi eslatmalar esa boshqa eslatmalaringiz bilan birga koʻrinadi.
:::

## Vazifada nimalar bor

- **Sarlavha** va xohlasangiz, uzunroq tavsif.
- U bajarilishi kerak boʻlgan **kun**, yoki hech qanday kun. Unda kunning vaqti yoʻq.
- **U nima haqida**: oʻsha seyfdagi odamlar, profillar, guruhlar, faoliyatlar, mol-mulk, qaydlar yoki roʻyxatlar. Bitta vazifa ulardan bir nechtasi haqida boʻlishi mumkin.
- **Uni kim bajaradi.** Hech kimga biriktirilmagan vazifa soʻramasangiz, bu siz.
- **Boshqa vazifalar.** Vazifa boshqasidan oldin turishi yoki shunchaki unga bogʻliq boʻlishi mumkin. Vazifa boshqasini kutayotgan boʻlsa, Monica buni aytadi va baribir uni bajarishingizga imkon beradi.

## Yordamchidan soʻrang

@doc(integrations.overview) koʻrsatganidek, yordamchi ulangach, unga nima xohlayotganingizni oddiy soʻzlar bilan ayting:

- «Juma kunigacha Monica’ning tugʻilgan kuniga stol band qilish vazifasini qoʻsh, u Monica haqida.»
- «Doʻstlar seyfimda shu hafta nima qilishim kerak?»
- «Stolni band qildim. Uni bajarilgan deb belgila.»

## Bajarish, bekor qilish yoki oʻchirish

Vazifa tugagach, uni **bajarilgan** deb belgilang. Undan voz kechgan, lekin izini saqlamoqchi boʻlsangiz, uni **bekor qiling**. Ikkalasini ham qayta ochish mumkin.

:::warning
Oʻchirilgan vazifa chiqindi qutisiga tushmaydi. U eslatmalari bilan birga butunlay yoʻqoladi. U nima haqida boʻlgan boʻlsa, oʻsha narsa qoladi.
:::

## Vazifa haqida eslatma olish

Vazifada xohlagancha eslatma boʻlishi mumkin, har biri oʻz kunida. Ular sizga, @doc(reminders.how-they-work) tushuntirganidek, odatdagi kanallaringiz orqali yetib keladi. Vazifani bajarish yoki bekor qilish ularni toʻxtatadi. Uni qayta ochish hali kelmagan sanalarni qaytaradi.

## Vazifani eslatma yaratsin

Ayrim eslatmalar har safar kelganda sizdan biror ish qilishni soʻraydi. Aytaylik, Chandler’ning ijara haqi har oyning birinchi kunida toʻlanishi kerak: yordamchidan eslatma vazifa yaratadigan qilishni soʻrang, shunda har oy yangi vazifa topasiz, u eslatma nomi bilan ataladi, oʻsha kuni bajarilishi kerak va Chandler haqida boʻladi.

Faqat kelgusi sanalar vazifa yaratadi va bir kun uchun hech qachon ikkita yaratmaydi. Eslatmani oʻzgartirish yoki oʻchirish allaqachon yaratilgan vazifalarni oʻz holicha qoldiradi.

Eslatmaning sanasi va uning vazifasi alohida yopiladi. Vazifani bajarish sanaga javob bermaydi, @doc(reminders.answer, "sanaga javob berish") esa vazifani bajarmaydi.

Maxfiy deb belgilangan maydonni oʻqiydigan eslatma maydon aytadigan narsaning hammasini aytadigan vazifalar yaratadi. Yordamchi ularni hech qachon koʻrmaydi, skript esa ularni faqat maxfiy maydonlarni oʻqishga ruxsat berilgan API kaliti bilan koʻradi.

## Eksportdagi vazifalar

Hisobingizni eksport qilsangiz, vazifalari ham u bilan ketadi: ularning holati, tarixi, nima haqida ekani, tartibi va eslatmalari. Faylni import qilish ularni qaytaradi, import siz uchun roʻyxatlab beradigan bir nechta istisnodan tashqari:

- Mol-mulk, qaydlar va roʻyxatlarga bogʻlanishlar tashlab ketiladi, chunki eksport hozircha ularni olib oʻtmaydi.
- Vazifa biriktirilgan boshqa kishi tashlab ketiladi. Sizga biriktirilgani sizniki boʻlib qoladi.
- Allaqachon oʻtib ketgan bir kunga qoʻyilgan eslatma tashlab ketiladi.

## Keyingi qadamlar

- @doc(integrations.overview, "Yordamchi yoki skriptni ulang").
- Odam haqida @doc(reminders.create).
