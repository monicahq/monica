---
id: import.vcard
title: vCard faylini import qilish
description: .vcf fayldagi kontaktlarni seyfga olib kiring, avval fayl nimani oʻz ichiga olganini koʻring va seyfda allaqachon bor odamlarga nima boʻlishini tanlang.
slug: vcard-faylini-import-qilish
section: ulashish-eksport-va-sinxronlash
last_updated: 2026-12-20
---

# vCard faylini import qilish

`.vcf` bilan tugaydigan vCard fayli telefon, pochta provayderi yoki boshqa kontaktlar ilovasi eksport qiladigan fayldir. U bitta yoki koʻp kontaktni oʻz ichiga oladi. Monica uni oʻqiydi, nimani oʻz ichiga olganini koʻrsatadi va tasdiqlaganingizdan keyin kontaktlarni seyfga qoʻshadi.

Importni ikki joydan boshlashingiz mumkin:

- **Seyfning Odamlar sahifasidan.** Kontaktlar shu seyfga tushadi va hech narsa sizdan qayerga ekanini soʻramaydi.
- **Sozlamalaringizning Import ekranidan.** Fayl oʻqilgach seyfni tanlaysiz yoki yangisiga nom berasiz.

## Boshlashdan oldin

- **Bu siz ekaningizni tasdiqlash usuli.** **Bu faylni oʻqish** ni tanlaganingizda, Monica bu siz ekaningizni parol, kirish kaliti yoki elektron pochta manzilingizga yuborilgan havola bilan tasdiqlashingizni soʻraydi.
- **Kontaktlar uchun seyf yoki yangisi uchun joy.** Bepul tarif hisob qancha kontakt va seyf saqlashini cheklaydi, buni @doc(reference.limits) roʻyxatga chiqaradi. Fayl cheklovdan oshib ketsa, Monica boshlashni rad etadi va qaysi cheklov ekanini aytadi.

## Faylni seyfga import qiling

::::steps
:::step title="Importni seyfdan oching"
Seyfni oching, keyin **Odamlar** ni. **Kimnidir qoʻshish** yonidagi menyuda **vCard faylini import qilish** ni tanlang. Ekran kontaktlar tushadigan seyfni nomlaydi.
:::

:::step title="Faylni tanlang"
`.vcf` faylingizni tanlang va **Bu faylni oʻqish** ni bosing. Hali hech narsa yozilmaydi. Monica fayl nechta kontaktni oʻz ichiga olganini va ularda nechta elektron pochta, telefon raqami, manzil va surat borligini roʻyxatga chiqaradi.
:::

:::step title="Importni boshlang"
Seyf koʻrsatiladi va uni oʻzgartirib boʻlmaydi. **Importni boshlash** ni bosing. U tugagach, sizga xat keladi, ekran esa nechta kontakt oʻtganini va qaysi kartalar qoldirilganini koʻrsatadi.
:::
::::

Bu usul faqat vCard faylini qabul qiladi. Seyfdan yuborilgan Monica eksporti oʻqilgandan keyin rad etiladi va sabab sizni sozlamalaringizdagi Import ekraniga yoʻnaltiradi.

## Faylni sozlamalardan import qiling

::::steps
:::step title="Import ekranini oching"
**Sozlamalar** ni, keyin **Import qilish** ni oching. Ekran qabul qiladigan har bir fayl turini roʻyxatga chiqaradi: Monica 4 eksporti va Monica eksporti, ikkalasi `.json` bilan tugaydi, hamda `.vcf` bilan tugaydigan vCard fayli.
:::

:::step title="Faylni tanlang"
`.vcf` faylingizni tanlang va **Bu faylni oʻqish** ni bosing. Hali hech narsa yozilmaydi va Monica fayl nimani oʻz ichiga olganini roʻyxatga chiqaradi.
:::

:::step title="Seyfni tanlang"
Mavjud seyfni tanlang yoki yangisiga nom bering. vCard fayli hech qachon qaysi kontakt siz ekaningizni soʻramaydi, chunki u hech kimni nomlamaydi.
:::

:::step title="Importni boshlang"
**Importni boshlash** ni bosing. U tugagach, sizga xat keladi, ekran esa nechta kontakt oʻtganini va qaysi kartalar qoldirilganini koʻrsatadi.
:::
::::

## Odamlar seyfda allaqachon boʻlganda

Har bir import qilingan kontakt oʻzi kelgan kartaning identifikatorini eslab qoladi. Seyfda bu fayl kartalaridan yaratilgan kontaktlar allaqachon boʻlsa, Monica nechtaligini aytadi va hammasi uchun bir marta soʻraydi:

- **Qoldirib ketish.** Bu allaqachon tanlangan variant.
- **Yangi kontaktlar sifatida qayta qoʻshish.** Shunda har bir juftlik Takrorlar ekranida paydo boʻladi, u yerda ularni birlashtirishingiz mumkin.

Import faqat kontaktlarni qoʻshadi. U seyfda allaqachon bor kontaktni hech qachon oʻzgartirmaydi, unga birlashmaydi va uning oʻrnini bosmaydi.

## Nima oʻtadi

Har bir ism, elektron pochta manzili, telefon raqami, pochta manzili, tugʻilgan kun va ichiga joylangan surat oʻtadi. Kontakt shablonida maydoni boʻlmagan narsa kontakt kartasida qoladi va hisobot uni sanaydi. Veb manzil sifatida berilgan surat yuklab olinmaydi va hisobot uni oʻtkazilmagan deb sanaydi.

Baʼzi kartalar qoldiriladi va hisobot har birini fayldagi oʻrni hamda koʻtargan nomi bilan roʻyxatga chiqaradi:

- shikastlangan yoki kesilgan karta;
- nomi, tashkiloti, laqabi, elektron pochta manzili ham, telefon raqami ham boʻlmagan karta;
- boshqa kartalarni aʼzo sifatida roʻyxatga chiqaradigan guruh kartasi.

Faylning har bir kartasi yoki import qilinadi yoki roʻyxatga chiqariladi, shuning uchun hech biri jimgina yoʻqolmaydi.

## Importni bekor qilish

Import yozayotgan paytda uning yozgan hamma narsasini olib tashlash uchun **Importni toʻxtatish** ni, keyin **Toʻxtatish va ortga qaytarish** ni bosing. Hisobingiz u boshlanishidan oldingi holatda qoladi.

## Keyingi qadamlar

- Kontaktni fayl sifatida olib chiqish uchun @doc(export.vcard).
- Monica Classic’dan oʻtish uchun @doc(import.monica-classic).
