---
id: troubleshoot.limit-reached
title: Men cheklovga yetdim
description: Monica seyf, kontakt yoki fayl qoʻshishni rad etganda nomlaydigan cheklovni toping va bu haqida nima qilish mumkinligini koʻring.
slug: cheklovga-yetdim
section: muammolarni-hal-qilish
last_updated: 2026-09-29
---

# Men cheklovga yetdim

Monica nimanidir qoʻshishni rad etadi va cheklovni nomlaydi. Koʻp cheklovlar monicahq.com dagi bepul tarifga tegishli. Kimdir oʻz serverida yuritadigan nusxada ularning hech biri yoʻq, bitta faylning hajmi va soʻrovlar tezligidan tashqari. @doc(reference.limits) har bir raqamni roʻyxatga chiqaradi.

Hisobingizdagi hech narsa cheklovga yetganingizda olib tashlanmaydi. Monica faqat keyingi qoʻshishni rad etadi.

## Bepul tarif 1 seyfni sigʻdiradi

Ikkinchi seyf yaratishga urindingiz. monicahq.com dagi bepul tarif bittani sigʻdiradi. Sozlamalaringizdagi **Toʻlovlar** dan toʻliq kirish oling yoki hammani bor seyfingizda saqlang. Ikkinchi seyf qachon foydali ekanini @doc(vaults.introduction) tushuntiradi.

## Bepul tarif barcha seyflar boʻyicha 30 kontaktni sigʻdiradi

Bepul tarifdan tashqari kontakt qoʻshishga urindingiz. Qisman kontaktlar va siz uchun turgan kontakt hisoblanmaydi. Quyidagilarni qilishingiz mumkin:

- sozlamalaringizdagi **Toʻlovlar** dan toʻliq kirish olish;
- faqat ism kerak boʻlsa, kimnidir buning oʻrniga @doc(contacts.add, "toʻliqsiz kontakt") sifatida qoʻshish;
- ikki marta yozilgan odamlarni birlashtirish, buni @doc(duplicates.merge) koʻrsatadi.

## This file would take the account past the storage it is allowed.

Suratlar va fayllar hisobingiz xotirasiga hisoblanadi: bepul tarifda 100 MB, toʻliq kirishda esa koʻproq. Endi kerak boʻlmagan suratlar yoki fayllarni olib tashlang yoki toʻliq kirish oling.

## Fayl juda katta

Bitta fayl odatda 10 MB gacha, odamning surati 5 MB gacha boʻlishi mumkin. Yuklashdan oldin faylni kichraytiring.

## Soʻrovlar juda koʻp

Skript, telefon yoki yordamchi sizning nomingizdan bir daqiqada 60 tadan koʻp soʻrov yubordi. API va telefon sinxronlash bu ruxsatni birga ishlatadi. Bir daqiqa kuting, keyin skriptni sekinlashtiring. [API maʼlumotnomasi](/docs/api) soʻrovlar tezligini qanday boshqarishni tushuntiradi.

## Raqamlar boshqacha boʻlganda

Monicaângizni boshqaradigan kishi boshqa cheklovlar oʻrnatishi mumkin. Shunda koʻrgan xabaringiz sizga tegishli raqamni aytadi.
