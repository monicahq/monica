---
id: export.vcard
title: Kontaktni vCard sifatida eksport qilish
description: Bir kontaktni istalgan manzillar kitobi import qila oladigan .vcf fayl sifatida yuklab oling, uni bir martalik topshirish uchun.
slug: kontaktni-vcard-sifatida-eksport-qilish
section: ulashish-eksport-va-sinxronlash
last_updated: 2026-12-20
---

# Kontaktni vCard sifatida eksport qilish

vCard `.vcf` bilan tugaydigan kichik fayl boʻlib, uni istalgan manzillar kitobi oʻqiy oladi: telefondagi kontaktlar ilovasi, elektron pochta dasturi yoki Monica’ning boshqa nusxasi. Kontaktni bir marta topshirmoqchi boʻlsangiz yoki odamni oʻchirishdan oldin uning nusxasini saqlamoqchi boʻlsangiz, eksport qiling.

## Kontaktni eksport qiling

::::steps
:::step title="Kontaktni oching"
Eksport qilmoqchi boʻlgan odam sahifasini oching, masalan Joey Tribbiani.
:::

:::step title="Eksport qiling"
**Kontaktni tahrirlash** yonidagi menyuni oching va **vCard sifatida eksport qilish** ni tanlang. Brauzeringiz kontakt nomi bilan atalgan faylni yuklab oladi, masalan `joey-tribbiani.vcf`.

::screenshot{label="Joey Tribbiani sahifasining yuqori qismi: Kontaktni tahrirlash tugmasi va uning yonidagi menyu tugmasi" src="1-contacts.show.webp"}
:::

:::step title="Uni boshqa joyda oching"
Faylni kontaktni olishi kerak boʻlgan qurilmada yoki dasturda oching. Koʻpchilik manzillar kitoblari uni darhol import qiladi.
:::
::::

## Fayl nimani oʻz ichiga oladi

Fayl manzillar kitobi tushunadigan narsani oʻz ichiga oladi: ism, laqab, tugʻilgan kun va boshqa yillik sanalar, elektron pochta manzillari, telefon raqamlari, pochta manzillari, veb-sayt, kategoriyalar va surat. Monica’da yozgan boshqa hamma narsa, masalan qaydlar, munosabatlar va faoliyatlar, Monica’da qoladi.

:::warning
Fayl siz maxfiy deb belgilagan maydonlarni ham oʻz ichiga oladi. Uni olgan har kim ularni oʻqiy oladi. Faqat baʼzi tafsilotlarni ulashish uchun buning oʻrniga @doc(sharing.create-link, "ulashish havolasidan") foydalaning.
:::

## Bir nechta kontakt

- **Guruh.** Guruh sahifasida **Kimnidir qoʻshish** yonidagi menyuni oching va **vCard sifatida eksport qilish** ni tanlang. Faylda guruhning oʻz kartasi, keyin undagi har bir odam uchun karta boʻladi.
- **Butun seyf yoki butun hisob.** Sozlamalaringizdagi **Eksport qilish** yoki seyf sozlamalaridagi **Bu seyfni eksport qilish** Monica eksportini, vCard emas, `.json` faylini tayyorlaydi, uni yetti kun yuklab olishingiz mumkin.

Kontaktlar faylini olib kirish uchun @doc(import.vcard) ga amal qiling. Kontaktlarni telefondan olib kirish yoki telefon va seyfni doimo bir xil holda saqlash uchun [CardDAV va CalDAV](/docs/carddav) ni sozlang. U ikki tomonga ishlaydi.

## Keyingi qadamlar

- Uzluksiz sinxronlash uchun @doc(integrations.overview, "Monica’ni boshqa vositalarga ulang").
