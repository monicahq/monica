---
id: vaults.settings
title: Seyfning nomi, rangi, standart shabloni va boʻlimlarini oʻzgartirish
description: Seyfni qayta nomlang, uning rangi va tavsifini oʻzgartiring, undagi yangi kontaktlar boshlanadigan shablonni tanlang va u qaysi boʻlimlarni koʻrsatishini tanlang.
slug: seyf-sozlamalari
section: seyflar
last_updated: 2026-11-25
---

# Seyfning nomi, rangi, standart shabloni va boʻlimlarini oʻzgartirish

Har bir seyfning oʻz sozlamalari bor: u qanday atalishi, rangi, undagi yangi kontaktlar boshlanadigan shablon va u qaysi boʻlimlarni koʻrsatishi.

Bu sozlamalar **Umumiy** yorligʻi ostida. Uning yonidagi **Chiqindi qutisi** yorligʻi seyfdan oʻchirganlaringizni saqlaydi: buni @doc(vaults.trash) tushuntiradi.

Ularni ochish uchun seyfga oʻting va uning yon panelida **Seyf sozlamalari** ni tanlang.

::screenshot{label="Shaxsiy seyfning Seyf sozlamalari ekrani: Bu seyf qanday atalishi, Yangi kontakt nimadan boshlanishi, Bu seyf nimani koʻrsatadi va Bu seyfni oʻchirish" src="1-vaults.settings.index.webp"}

## Uni qayta nomlash yoki rangini oʻzgartirish

::::steps
:::step title="Tafsilotlarni oʻzgartiring"
**Bu seyf qanday atalishi** ostida **Nom**, **Tavsif** yoki **Rang** ni oʻzgartiring.
:::

:::step title="Saqlang"
Shu panel ostidagi **Oʻzgarishlarni saqlash** ni tanlang.
:::
::::

Monica **Seyf saqlandi.** deb xabar beradi. Yangi nom va rang seyf almashtirgichda va **Seyflaringiz** da darhol koʻrinadi. Seyf ichida hech narsa oʻzgarmaydi.

## Yangi kontakt nimadan boshlanishini tanlash

Shablon kontakt sahifasida qaysi yorliqlar, boʻlimlar va maydonlar boʻlishini belgilaydi. Har bir seyfda yangi kontaktlar uchun bitta standart shablon bor va **Kimnidir qoʻshish** shaklda boshqasini tanlamasangiz, uni ishlatadi. Shablonlarni @doc(concepts.model) tushuntiradi.

::::steps
:::step title="Shablonni tanlang"
**Yangi kontakt nimadan boshlanishi** ostida **Standart shablon** ni oching. Roʻyxat kontakt shablonlaringizning har birining eʼlon qilingan versiyalarini guruhlaydi va eng yangisini **(eng yangisi)** deb belgilaydi.
:::

:::step title="Saqlang"
Shu panel ostidagi **Oʻzgarishlarni saqlash** ni tanlang.
:::
::::

Monica **Shablon saqlandi.** deb xabar beradi. Faqat bundan keyin qoʻshadigan kontaktlaringiz undan boshlanadi: seyfdagi mavjud kontaktlar yozilgan shablonini saqlab qoladi. Ulardan birini boshqa versiyaga oʻtkazish uchun @doc(contacts.edit) sahifasiga qarang.

Roʻyxatda faqat eʼlon qilingan versiyalar koʻrinadi. Ustida ishlayotgan qoralamangiz eʼlon qilmaguningizcha taklif qilinmaydi.

Seyf standart sifatida ishlatadigan shablonni oʻchirsangiz, seyf shablonsiz qoladi. Shunda yangi kontakt shaklida siz bu yerda boshqa standartni tanlamaguningizcha **Bu seyfda yangi kontaktlar boshlanadigan shablon yoʻq** deb yoziladi.

## Seyf qaysi boʻlimlarni koʻrsatishini tanlash

Seyfning yon panelida **Boshqaruv paneli**, **Eslatmalar** va **Seyf sozlamalari** ostida uchta boʻlim bor:

| Boʻlim | U nimani oʻz ichiga oladi |
| --- | --- |
| **Odamlar** | Seyfdagi kontaktlar, oʻzingiz oʻylab topgan yozuv turlari va uning guruhlari |
| **Narsalar** | Seyfdagi mulklar. U faqat hisobingizda mulk turi boʻlganda paydo boʻladi |
| **Bilim** | Seyfdagi qaydlar va roʻyxatlar |

Ulardan birini bu seyfda hech qachon ishlatmasangiz, uni yashirishingiz mumkin.

::::steps
:::step title="Almashtirgichlarni buring"
**Bu seyf nimani koʻrsatadi** ostida ishlatmaydigan har bir boʻlimni oʻchiring. Har bir almashtirgich yonidagi soʻz **Koʻrsatilgan** yoki **Yashirin** deb aytadi.
:::

:::step title="Saqlang"
Shu panel ostidagi **Oʻzgarishlarni saqlash** ni tanlang.
:::
::::

Monica **Seyf saqlandi.** deb xabar beradi. Yashirilgan boʻlimlar shu seyfning yon panelidan chiqadi, yashirilgan **Odamlar** boʻlimi esa qidiruvdan ham chiqadi: bu seyfning odamlari uning qidiruvida ham, barcha seyflar boʻyicha qidirganingizda ham topilmaydi. Boshqa seyflaringizning yon panellariga taʼsir qilmaydi.

Boʻlimni yashirish hech narsani oʻchirmaydi va u hech qachon biror narsani maxfiy saqlash usuli emas:

- Kontakt, mulk yoki qayd hamon havola, eslatma yoki belgilangan sahifa orqali ochiladi.
- API va ulagan yordamchilaringiz boʻlimdagi hamma narsani hamon oʻqiydi va oʻzgartiradi.
- Almashtirgichni qayta yoqib saqlash boʻlimni avvalgidek qaytaradi.

## Keyingi qadamlar

- Endi kerak boʻlmagan @doc(vaults.delete, "seyfni oʻchiring").
- Yangi standart bilan @doc(contacts.add, "odam qoʻshing").
