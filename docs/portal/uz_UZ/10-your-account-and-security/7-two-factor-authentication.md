---
id: security.two-factor
title: Ikki bosqichli tasdiqlashni yoqish
description: Kirishingizga autentifikator ilovasidagi olti raqamli kodni qoʻshing, shunda faqat oʻgʻirlangan parol hisobingizni ocha olmaydi.
slug: ikki-bosqichli-tasdiqlash
section: hisobingiz-va-xavfsizlik
last_updated: 2026-12-20
---

# Ikki bosqichli tasdiqlashni yoqish

Parolni topib olish, qayta ishlatish yoki oʻgʻirlash mumkin. Ikki bosqichli tasdiqlash yoqilgan boʻlsa, Monica telefoningizdagi ilovadan olti raqamli kod ham soʻraydi: bu kod har oʻttiz soniyada oʻzgaradi va uni uzoqdan olib boʻlmaydi. Parolingizni bilib olgan kishi ham telefoningizsiz kira olmaydi.

Telefoningizda autentifikator ilovasi kerak, istalgan ilova yaraydi. Xavfsizlik kaliti ham xuddi shu ishni kodsiz bajaradi, buni quyida koʻrasiz.

## Yoqish

::::steps
:::step title="Xavfsizlik sozlamalarini oching"
Sozlamalarni oching va **Xavfsizlik va huquqlar** boʻlimini tanlang. **Kirish** ostida **Ikki bosqichli tasdiqlash** boʻlimini oching va **Autentifikator ilovasi** yonidagi **Yoqish** tugmasini bosing. Monica avval bu siz ekaningizni tasdiqlashni soʻraydi.

::screenshot{label="Xavfsizlik sozlamalarining Ikki bosqichli tasdiqlash boʻlimi: Autentifikator ilovasi qatori va uning Yoqish tugmasi" src="1-settings.security.index.webp"}
:::

:::step title="Ilovangizni ulang"
Autentifikator ilovangizda hisob qoʻshing va kamerani Monica koʻrsatgan kvadratga qarating. Kamera boʻlmasa, **Kamera yoʻqmi? Buning oʻrniga shuni ilovaga yozing.** ostida koʻrsatilgan kalitni yozing.
:::

:::step title="Ishlaganini tasdiqlang"
Ilovangiz koʻrsatgan oltita raqamni **Olti raqamli kod** maydoniga yozing, soʻng **Yoqish** tugmasini bosing.
:::

:::step title="Tiklash kodlaringizni saqlang"
Monica sakkizta tiklash kodini koʻrsatadi. Ularni hozir saqlang: ular faqat bir marta koʻrsatiladi. @doc(security.recovery-codes) ularni tushuntiradi.
:::
::::

Kod qabul qilinmaguncha hisobingizda hech narsa oʻzgarmaydi, shuning uchun sozlash paytida oʻzingizni qulflab qoʻya olmaysiz. Monica **Bu kod toʻgʻri emas.** desa, ilova joriy kodni koʻrsatayotganini tekshiring va yana urinib koʻring.

## Yoqilgan holda kirish

Parolingiz, kirish havolasi yoki tashqi xizmatdan keyin Monica **Yana bir qadam** ekranini koʻrsatadi. Ilovangiz koʻrsatgan kodni **Olti raqamli kod** maydoniga yozing va **Tasdiqlash** tugmasini bosing.

Monica kirish kalitidan keyin kod soʻramaydi, chunki kirish kaliti qurilma sizda ekanini ham, uni ocha olishingizni ham isbotlaydi.

Telefoningizni yoʻqotgan boʻlsangiz, shu maydonga tiklash kodlaringizdan birini yozing. Har biri bir marta ishlaydi.

## Kod oʻrniga xavfsizlik kalitidan foydalanish

Xavfsizlik kaliti bu yozadigan kod emas, tegadigan narsa: kichik USB yoki NFC kaliti, yoki kompyuteringiz yoxud telefoningizning barmoq izi oʻqigichi yoki ekran qulfi. U parolingizdan keyingi ikkinchi qadam, ilova bilan aynan bir xil, va siz birini, ikkinchisini yoki ikkalasini ishlata olasiz.

**Xavfsizlik va huquqlar** sahifasida **Ikki bosqichli tasdiqlash** boʻlimini oching, **Xavfsizlik kalitlari** yonidagi **Xavfsizlik kaliti qoʻshish** tugmasini bosing va brauzeringiz soʻraganini bajaring. Qoʻshgan birinchi kalitingiz ikki bosqichli tasdiqlashni yoqadi va ilova kabi sizga tiklash kodlarini beradi.

Kirganingizda **Yana bir qadam** ekrani **Xavfsizlik kaliti yoki kirish kalitidan foydalanish** variantini taklif qiladi. Brauzeringiz soʻraganda kalitingizga teging yoki qurilmangizni oching.

Oxirgi kalitingizni olib tashlasangiz va hech qanday ilova ulanmagan boʻlsa, ikki bosqichli tasdiqlash oʻchadi va tiklash kodlaringiz ishlamay qoladi.

Xavfsizlik kaliti faqat parolingizdan keyin qadam qoʻshadi. Kirish kaliti esa parolni almashtiradi va sizni oʻzi kiritadi: @doc(security.passkeys) buni tushuntiradi.

## Oʻchirib qoʻyish

**Xavfsizlik va huquqlar** sahifasida **Ikki bosqichli tasdiqlash** boʻlimini oching, **Oʻchirib qoʻyish** tugmasini bosing, soʻng tasdiqlang.

:::warning
Oʻchirib qoʻyish ilovangiz bilan ulanishni va tiklash kodlaringizni unutadi. Yana faqat parolingiz sizni kiritadi, xavfsizlik kaliti qoʻshgan boʻlsangiz bundan tashqari: u hamon soʻraladi, tiklash kodlaringiz esa ishlashda davom etadi. Qayta yoqish uchun ilovangizni boshidan yana ulaysiz.
:::

Monica ikki bosqichli tasdiqlashni yoqqaningizda yoki oʻchirganingizda xat yubormaydi.
