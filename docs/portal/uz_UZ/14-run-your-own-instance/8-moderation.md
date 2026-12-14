---
id: admin.moderation
title: Bozorga yuborilganlarni moderatsiya qilish
description: Kimdir bozorga yuborgan narsani oʻqing, uni katalogga kiriting yoki sabab bilan rad eting va muallifga nima aytilishini bilib oling.
slug: bozorga-yuborilganlarni-moderatsiya-qilish
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-05
---

# Bozorga yuborilganlarni moderatsiya qilish

Nusxangiz bozoriga administrator oʻqib chiqmaguncha hech narsa tushmaydi. Bu sahifa yuborilmalar qayerda kutishini, birini qanday qabul qilish yoki rad etishni va muallif nima olishini koʻrsatadi.

*Nusxa administratorlari uchun.*

@doc(marketplace.overview, "Bozor") odamlar yaratgan va nusxadagi boshqalarga taklif qiladigan shablonlar va boʻlimlarning ommaviy katalogi hisoblanadi.

## Hozircha navbat boʻsh

Odamlar hali hech narsa yubora olmaydi. Kimdir shablonini ulashadigan ekranda **Eʻlon yozish hali ochilmagan** deb yozilgan va nusxaning hech bir sozlamasi uni oldinroq ochmaydi. Nashr etish yaratilgunga qadar **Bozor tekshiruvi** **Hech narsa kutmayapti** ni koʻrsatadi va quyida yozilgan hamma narsa yuborilmalar kelganda nima qilishingizni tasvirlaydi.

Katalogning oʻzi `marketplace` bayrogʻi bilan ushlab turiladi. @doc(admin.flags) bayroq qanday yoqilishini tushuntiradi.

## Yuborilmalar qayerda kutadi

Administrator maydonida **Koʻrib chiqish uchun** ostidagi **Bozor tekshiruvi** ni tanlang. **Umumiy koʻrinish** ham nechta yuborilma kutayotganini **Moderatsiyani ochish** nomli havola bilan aytadi.

Roʻyxat qaror kutayotgan har bir versiyani, eng eskisi birinchi, oʻz ichiga oladi. Har bir muallif eʻlonning bir versiyasini yuboradi, shuning uchun katalogda allaqachon turgan eʻlon muallifi yangi versiya yuborgan sari shu yerga qaytadi. Qator eʻlon nomini, muallifini, turkumini, versiya raqamini, yuborilgan kunni va qancha kutganini beradi.

## Yuborilmani oʻqing

::::steps
:::step title="Yuborilmani oching"
Qatorida **Oʻqish** ni tanlang. Ekran tepasi muallifni, turkumni, versiyani va yuborilgan kunni takrorlaydi.
:::

:::step title="Muallif nima deyayotganini oʻqing"
**Muallif nima deyishi** odamlar katalogda oʻqiydigan **Xulosa** va **Tavsif** ni oʻz ichiga oladi. Muallif yangilanishni tushuntirgan boʻlsa, **Bu versiyada nima oʻzgardi** uni koʻrsatadi.
:::

:::step title="Odamlar nimani oʻrnatishini oʻqing"
**Odamlar nimani oʻrnatishi** bu versiya hisobga nusxalaydigan tuzilmani aynan yuborilganidek koʻrsatadi. U shablonning oldindan koʻrinishi emas, tuzilmali matn (JSON) sifatida koʻrsatiladi. U tavsifga mos kelishini va hech bir maydonda ommaviy boʻlmasligi kerak narsa yoʻqligini tekshiring.
:::

:::step title="Qaror qiling"
**Qaroringiz** quyida tasvirlangan ikki tanlovni oʻz ichiga oladi.
:::
::::

:::warning
Qaror yakuniy. Versiya qabul qilingach yoki rad etilgach, ekran faqat kim qaror qilganini aytadi va administrator maydonida uni bekor qilish usuli yoʻq.
:::

## Uni katalogga kiriting

**Katalogga kiritish** ni tanlang. Monica **U katalogda.** bilan tasdiqlaydi.

- Versiya shu daqiqadan odamlar katalogdan oʻrnatadigan versiyaga aylanadi.
- Avvalgi versiyasi bor hech kim koʻchirilmaydi. Kimdir allaqachon oʻrnatgan nusxa aynan avvalgidek qoladi.
- Muallif sarlavhasi eʻlon nomi va undan keyin **bozorda** soʻzi turgan elektron xat oladi. U tasdiqlangan versiyani nomlaydi va **Uni bozorda koʻrish** tugmasini oʻz ichiga oladi.

## Uni rad eting

Sababini **Nega rad etilayotgani** ga yozing, soʻng **Bu versiyani rad etish** ni tanlang. Sabab majburiy va muallif uni soʻzma-soʻz oʻqiydi, shuning uchun u tuzatishi kerak boʻlgan narsani yozing.

Masalan, Ross Geller «Muzey hamkasblari» nomli shablonning 2-versiyasini yuboradi va bitta maydon tavsifda hech aytilmagan uy manzilini soʻraydi. Siz shunday yozishingiz mumkin: «Uy manzili maydoni tavsifda aytilmagan. Uni olib tashlang yoki nima uchun ekanini tushuntiring, soʻng yangi versiya yuboring.»

- Versiya katalogdan tashqarida qoladi.
- Xuddi shu eʻlonning avvalgi versiyasi allaqachon katalogda boʻlsa, u oʻsha yerda qoladi va odamlar uni oʻrnatishda davom etadi.
- Muallif versiya qabul qilinmaganini aytadigan va sizning sababingizni koʻrsatadigan elektron xat oladi. U shuningdek u yaratgan hech narsaga tegilmaganini va hisobidan hech narsa olib tashlanmaganini aytadi.

Muallif rad etishga yangi versiya yuborib javob beradi, u shu navbatga qaytadi.

## Nima saqlanadi

Ikkala qaror ham **Administrator jurnali** ga, ismingiz, versiya raqami va eʻlon nomi bilan yoziladi. Eʻlon qaror qilgan administrator nomini ham saqlaydi, boshqa administrator allaqachon qaror qilingan versiyani ochganda aynan shuni koʻradi.

## Keyingi qadamlar

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
