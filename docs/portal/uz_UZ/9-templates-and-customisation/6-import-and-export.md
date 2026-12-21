---
id: templates.import-export
title: Shablonni fayl sifatida ulashish
description: Shablonni yoki bitta boʻlimni fayl sifatida eksport qiling va boshqa hisob yoki nusxaga import qiling.
slug: shablonni-fayl-sifatida-ulashish
section: shablonlar-va-moslashtirish
last_updated: 2026-12-20
---

# Shablonni fayl sifatida ulashish

Shablonni yoki bitta boʻlimni fayl sifatida eksport qiling va boshqa hisobga, monicahq.com da yoki istalgan boshqa nusxada, import qiling. Yaratgan shabloningizni yangi hisobga koʻchirish, bir kishiga berish yoki toʻgʻrilash uchun koʻp vaqt ketgan tuzilmaning nusxasini saqlash uchun foydalaning.

## Fayl nimani oʻz ichiga oladi

Fayl faqat tuzilmani oʻz ichiga oladi: har bir sahifa, boʻlim va maydon, siz tartiblagan tartibda, hamda maydonlar tanlaydigan qiymatlar roʻyxatlari. U hech qachon kontaktlar, qaydlar, eslatmalar, fayllar yoki suratlarni oʻz ichiga olmaydi. **Taxallus** deb nomlangan maydon eksport qilinadi, unga yozgan taxalluslaringiz esa yoʻq.

:::note
Yorliqlar koʻchadi. Maydonga kimningdir nomini bergan boʻlsangiz, fayl chiqib ketishidan oldin uning nomini oʻzgartiring.
:::

## Shablonni eksport qilish

Faqat eʻlon qilingan versiyasi bor shablonni eksport qilish mumkin.

::::steps
:::step title="Ulashish ekranini oching"
Shablonni sozlamalaringizda oching, **Yangi versiya yaratish** menyusini oching va **Bozorda ulashish** ni tanlang, bozor hisobingizda ochiq boʻlmasa u **Shablonni eksport qilish** deb yoziladi. **Doʻstlar ni ulashish** ekrani, shabloningiz nomi bilan, ulashishning ikki yoʻlini taklif qiladi.
:::

:::step title="Faylni oching"
**Fayl eksport qilish** da avval faylni oʻqish uchun **Ichida nima borligini koʻrish** ni yoki toʻgʻridan-toʻgʻri unga oʻtish uchun **Shablonni eksport qilish** ni tanlang.

::screenshot{label="Oddiy kontaktning Ulashish ekrani, Fayl eksport qilish, Bozorda eʻlon qilish va har ikki holatda ham Hech qachon chiqib ketmaydigan narsa bilan" src="1-settings.templateShare.index.webp"}
:::

:::step title="Saqlang"
Saqlash uchun **Faylni yuklab olish** ni yoki **Vaqtinchalik xotiraga nusxa olish** ni tanlang.
:::
::::

Fayl shablon va uning versiyasi nomidagi JSON fayl, masalan `dostlar-v1.json`.

## Bitta boʻlimni eksport qilish

Eʻlon qilingan boʻlim yolgʻiz oʻzi ham koʻchishi mumkin, kimdadir allaqachon bor shablonga qoʻshish uchun. Tuzgichda boʻlimda **Bu boʻlimni ulashish** ni tanlang, keyin uni xuddi shunday eksport qiling.

## Shablonni import qilish

::::steps
:::step title="Import ekranini oching"
**Shablonlar** da **Fayl import qilish** ni tanlang.
:::

:::step title="Faylni joylashtiring"
`.json` faylni matn muharririda oching, hammasini nusxalang va tashqi qavslarni ham qoʻshib, **Fayl** maydoniga joylashtiring.

::screenshot{label="Shablonni import qilish ekrani, faylni joylashtirish uchun maydon va Bu faylni tekshirish tugmasi bilan" src="2-settings.templateImport.new.webp"}
:::

:::step title="Tekshiring"
**Bu faylni tekshirish** ni tanlang. Monica uni hech narsa import qilmasdan oʻqiydi va yo **Bu faylni import qilish mumkin** deydi, olishi kerak boʻlgan nomi, tuzilmasi va olib keladigan qiymatlar roʻyxatlari bilan, yo **Bu faylni import qilib boʻlmaydi** deydi, sababi bilan.
:::

:::step title="Import qiling"
**Uni qoralama sifatida import qilish** ni tanlang.
:::
::::

Monica **Shablon import qilindi.** deydi. U qoralama sifatida keladi va siz uni eʻlon qilmaguningizcha, hech narsa kontaktga taklif qilinmaydi, buni @doc(templates.change) koʻrsatadi. Import qilish sizda allaqachon bor kontaktga hech qachon tegmaydi.

## Fayl sizda bor narsaga duch kelganda

- **Nom** oʻz holicha saqlanadi, sizda shu nomli shablon allaqachon bor boʻlsa ham. Slug band boʻlsa, unga raqam qoʻshiladi, masalan `dostlar-2`.
- Sizda allaqachon bor, xuddi shu kalitli **qiymatlar roʻyxati** ikki marta yaratilmasdan qayta ishlatiladi.
- Sizda allaqachon bor **profil turi** qayta ishlatiladi. Yoʻq boʻlgani yaratiladi.
- **Boʻlimlar** har doim yangi yaratiladi.

## Bitta boʻlimni import qilish

Boʻlim qoralamaning sahifasiga import qilinadi. Qoralamani tuzgichda oching, boʻlim tegishli sahifaga oʻting va **Boʻlim import qilish** ni tanlang. Qolgani shablon kabi ishlaydi: joylashtiring, tekshiring, keyin **Uni shu sahifaga qoʻyish**. U sahifa oxiriga tushadi.

## Keyingi qadamlar

- Hamma bilan ulashish haqida @doc(marketplace.overview) ni oʻqing.
