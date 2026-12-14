---
id: security.assistants
title: Ulangan ilovalaringizni boshqarish
description: Hisobingizga kirishga ruxsat bergan har bir ilovani, telefondagi Monica ilovasini yoki AI yordamchini koʻring va endi foydalanmayotganlaringizni uzing.
slug: ulangan-ilovalar
section: hisobingiz-va-xavfsizlik
last_updated: 2026-12-10
---

# Ulangan ilovalaringizni boshqarish

Baʼzi ilovalar hisobingizga API kaliti bilan emas, sizdan kirishni va ularni tasdiqlashni soʻrab kiradi: telefoningizdagi Monica ilovasi yoki Claude yoki ChatGPT kabi AI yordamchi. Har bir tasdiq bitta ulanishdir. Ilova tizimdan chiqmaguncha, 30 kun foydalanilmaguncha yoki siz uzmaguningizcha sizning nomingizdan harakat qiladi.

Har bir ilova bir xil usulda kiradi. Monica uning kirish sahifasini ochadi, siz odatdagidek kirasiz, soʻng Monica **Ulash** soʻzidan keyin ilova nomini va sizni qaytaradigan manzilni koʻrsatib soʻraydi. **Ruxsat berish** tugmasini faqat ulanishni oʻzingiz boshlagan boʻlsangina bosing, chunki ilova oʻz nomini oʻzi aytadi. Monica buni ilova har safar ulanganda, avval ruxsat bergan boʻlsangiz ham soʻraydi.

Telefoningizdagi ilovani ulash uchun @doc(security.mobile-app) sahifasiga qarang. [MCP qoʻllanmasi](/docs/mcp) yordamchini qanday ulashni tushuntiradi.

## Ulangan ilovalaringizni koʻrish

Sozlamalarni oching va **Xavfsizlik va huquqlar** boʻlimini tanlang. **Nima sizning nomingizdan harakat qiladi** ostida **Ulangan ilovalar** boʻlimini oching. U har bir ulanishni, eng yangisidan boshlab koʻrsatadi. Masalan, telefoningiz **Pixel 9** boʻlib koʻrinadi, undan keyin **Monica for mobile**, nima qila olishi, qachon ulangani va oxirgi marta qachon ishlatilgani chiqadi. Yordamchi oʻz nomi ostida koʻrinadi. Hech narsa ulanmagan boʻlsa, **Ulangan ilova yoʻq** deydi.

Har bir kirish alohida ulanishdir. Ikkita telefon ikki qator, yordamchini ikki marta ulagan boʻlsangiz, u ham ikki qator. Oʻrniga API kalitidan foydalanadigan ilova **API kalitlari** ostida koʻrsatiladi. @doc(security.api-keys) sahifasiga qarang.

:::note
Ulanishlar roʻyxatga olinishidan oldin ulagan yordamchingiz butun kirishi uchun bitta qator boʻlib koʻrinadi. U ishlashda davom etadi va uni uzish butun kirishini kesadi.
:::

## Ilovani uzish

Telefonni yoʻqotganingizda, sotganingizda yoki yordamchidan endi foydalanmasangiz, shuni qiling.

:::warning
Ilova kirishini darhol yoʻqotadi va qaytishidan oldin sizdan yana soʻrashi kerak.
:::

::::steps
:::step title="Boshlang"
Ilovada **Uzish** tugmasini bosing.
:::

:::step title="Tasdiqlang"
Monica ilova kirishini darhol yoʻqotishini va boshqa ulanishlaringiz oʻz holicha qolishini aytadi. **Uzish** tugmasini bosing. Monica avval bu siz ekaningizni tasdiqlashni soʻraydi.
:::
::::

Monica ilova uzilganini aytadi. Boshqa telefonlaringiz, yordamchilaringiz va API kalitlaringiz ishlashda davom etadi. Ilovadan chiqish ham shu bitta ulanish uchun xuddi shuni qiladi.

## Yordamchi muammo haqida xabar berganda

Monicaâning vositasi ishlamasa, yoʻq boʻlsa yoki yordamchini adashtirsa, yordamchi Monica nusxangiz administratorlariga hisobot yuborishi mumkin, shunda ular vositani tuzatadi. Undan soʻrovingizni oʻz soʻzlari bilan tasvirlash va seyflaringizdagi ismlar, sanalar va boshqa tafsilotlarni qoldirish soʻraladi. Hisobotda u qaysi hisobdan kelgani aytiladi.

Har bir hisobot hisobingiz jurnalida, chaqiruv esa integratsiya faoliyatingizda koʻrinadi.

## Ilova yoki kalit nima qilganini koʻrish

Sozlamalarni oching, **Xavfsizlik va huquqlar** boʻlimini tanlang, **Ulangan ilovalar** boʻlimini oching, soʻng **Integratsiya faoliyatini koʻrish** tugmasini bosing. U API kaliti, ulangan ilova yoki yordamchi hisobingizga yuborgan har bir soʻrovni, eng yangisidan boshlab, faqat oʻqiganini va Monica rad etganini ham qoʻshib koʻrsatadi. Soʻrovlarni alohida koʻrish uchun kalit yoki ilova yonidagi **Faoliyat** tugmasini bosing.

Har bir soʻrov uni qaysi kalit yoki ilova yuborganini, nima soʻraganini, qanday tugaganini va qancha vaqt olganini aytadi. Uning kelgan internet manzilini va qilgan oʻzgarishlarini koʻrish uchun uni oching, bu oʻzgarishlar @doc(account.logs) sahifasida ham koʻrinadi. Olib tashlagan ilova yoki kalitingiz bu yerda oʻz nomini saqlaydi va **Endi ulanmagan** deb belgilanadi.

Monica soʻrov nomlagan yozuvlarning faqat identifikatorlarini saqlaydi, yuborilgan yoki olingan narsani hech qachon. Soʻrovlar 90 kundan keyin yoki nusxangiz belgilagan muddatdan keyin olib tashlanadi.
