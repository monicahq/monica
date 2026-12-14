---
id: admin.accounts
title: Hisoblarni boshqarish
description: Administrator maydonidan hisobni toping, uning xotira chegarasi yoki umrbod huquqini oʻzgartiring, egasining kirishini toʻxtating, u uchun bayroqni almashtiring yoki hisobni butunlay oʻchiring.
slug: hisoblarni-boshqarish
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-05
---

# Hisoblarni boshqarish

Administrator maydonidan nusxangizdagi har qanday hisobni topib, u bilan ish qila olasiz. Bu sahifa qila oladigan har bir ishni va u hisob egasi uchun nimani oʻzgartirishini koʻrib chiqadi.

*Nusxa administratorlari uchun.*

Siz hisob nima ekanini koʻrasiz, uning seyflari ichidagini hech qachon. @doc(admin.overview) bu chegarani tushuntiradi. Bu yerda qilgan hamma ishingiz administrator jurnaliga ismingiz bilan yoziladi.

## Hisobni toping

Administrator maydonida **Hisoblar** ni tanlang. Roʻyxat har bir hisobni eng yangisi birinchi, standart holatda sahifada 20 tadan koʻrsatadi. Har bir qator kishining ismi va manzilini, qoʻshilgan kunini va qoʻllanilsa «faolsizlangan» yoki «oʻchirilgan» ni beradi.

**Manzil yoki ism** ga manzil yoki ismning bir qismini yozing, soʻng **Qidirib koʻrish** ni tanlang. Roʻyxatni yana toraytirishingiz mumkin:

- **Holat**: kira oladigan hisoblar, faolsizlangan hisoblar, kishisi oʻchirilgan hisoblar yoki hech kimi yoʻq hisoblar.
- **Qoʻshilgan**: oxirgi 7 kun, 30 kun yoki 12 oy.
- **Bayroq**: berilgan bayroq yoqilgan hisoblar.
- **Kirish**: hisob toʻliq mahsulotga qanday ega. Bu filtr oʻzi joylashtirilgan nusxada yoʻq, u hech kimdan pul olmaydi.

**Tozalash** butun roʻyxatni qaytaradi. Hisobni ochish uchun ismni tanlang.

## Hisob sahifasini oʻqing

**Hisob** u qachon yaratilganini, nechta seyf va kontakt saqlashini va qayerda ishlashini koʻrsatadi. **Kishi** uning ismi, manzili va u tasdiqlanganmi, qanday kirishi, ikki bosqichli autentifikatsiya yoqilganmi va oxirgi marta qachon kirganini koʻrsatadi.

Odamlardan pul oladigan nusxada **Toʻlovlar** paneli hisob nima uchun toʻlashini qoʻshadi. Oʻzi joylashtirilgan nusxa uni koʻrsatmaydi.

:::note
Nusxa faqat `MONICA_SELF_HOSTED` yoqilgandagina oʻzi joylashtirilgan hisoblanadi, standart holatda esa u oʻchiq. Uni yoqmaguningizcha nusxangiz xotirani oʻlchaydi va toʻlov ekranlarini koʻrsatadi. @doc(hosting.configuration) ga qarang.
:::

Hisob oʻzingizniki boʻlsa, bildirishnoma buni aytadi. Oʻz xotira chegarangiz va umrbod huquqingizni oʻzgartira olasiz, lekin bu yerdan oʻzingizni faolsizlantira yoki oʻchira olmaysiz.

## Xotira chegarasini oʻzgartiring

**Cheklovlar va kirish** ostida **Saqlash joyi** qatori hisob qancha saqlayotganini va, bor boʻlsa, uning chegarasini koʻrsatadi.

::::steps
:::step title="Shaklni oching"
**Cheklovni oʻzgartirish** ni tanlang.
:::

:::step title="Chegarani yozing"
Yangi chegarani **Baytdagi cheklov** ga yozing. Umuman chegara boʻlmasligi uchun uni boʻsh qoldiring.
:::

:::step title="Saqlang"
**Cheklovni saqlash** ni tanlang.
:::
::::

Hisob allaqachon saqlayotganidan past chegara hech narsani oʻchirmaydi. U hisob yana chegara ostiga tushgunicha keyingi yuklashni rad etadi. @doc(reference.limits) hisob qanday chegaralar bilan boshlashini sanab beradi.

Oʻzi joylashtirilgan nusxada hech bir hisob oʻlchanmaydi. Qatorda «cheksiz» yoziladi va tugma bor boʻlsa-da, saqlagan raqamingiz qoʻllanmaydi.

## Umrbod huquq bering yoki olib qoʻying

Umrbod huquq hisobga toʻliq mahsulotni toʻlovsiz va hisob-fakturasiz, xuddi bir martalik xarid qilingandek beradi.

**Umrbod huquq** qatorida **Umrbod huquq berish** ni, soʻng **Berish** ni tanlang. U darhol kuchga kiradi.

Uni qaytarib olish uchun **Umrbod huquqni olib qoʻyish** ni, soʻng **Olib qoʻyish** ni tanlang. Hisob bepul tarifga qaytadi. Huquq sotib olingan boʻlsa, buyurtma yozuvda qaytarilgan deb belgilanib qoladi. Hech narsa oʻchirilmaydi.

Oʻzi joylashtirilgan nusxada bepul tarif chegaralari hech kimga qoʻllanmaydi, shuning uchun tugmalar bor, lekin berish kishi uchun hech narsani oʻzgartirmaydi.

## Hisobni faolsizlantiring

Faolsizlantirish hech narsani oʻchirmasdan kishining Monicaâdan foydalanishini toʻxtatadi. Kimnidir chetlatish kerak boʻlsa va uni qayta kiritishni xohlashingiz mumkin boʻlsa, undan foydalaning.

:::warning
Faolsizlantirish kishini darhol, har bir qurilmada va har bir kalit orqali chetlatadi. Hech narsa oʻchirilmaydi va uni istalgan vaqt bekor qilishingiz mumkin.
:::

**Bu hisobni faolsizlantirish** ostida **Hisobni faolsizlantirish** ni, soʻng **Uni faolsizlantirish** ni tanlang. Shu daqiqadan:

- Ular parol, elektron pochta bilan yuborilgan havola, kirish kaliti yoki Google kabi provayder orqali kira olmaydi.
- Ular ochgan sessiya keyingi bosishda toʻxtaydi va ularni kirish sahifasiga yuboradi.
- Ularning @doc(security.api-keys, "API kalitlari") rad etiladi. Bunga CardDAV orqali kontaktlarni sinxronlaydigan qurilmalar ham kiradi, chunki ular API kalitidan foydalanadi.
- Ularning @doc(security.assistants, "ulangan yordamchilari") va @doc(security.mobile-app, "mobil ilova") rad etiladi.

Ularning seyflari, kontaktlari, API kalitlari va ulanishlari joyida qoladi. Ularning birortasi bekor qilinmaydi.

Bekor qilish uchun hisobni oching, **Hisobni qayta faollashtirish** ni, soʻng **Uni qayta faollashtirish** ni tanlang. Ular yana kira oladi, kalitlari va ulanishlari avvalgidek ishlaydi.

## Bitta hisob uchun bayroqni almashtiring

Hisob sahifasining **Funksiya bayroqlari** boʻlimi har bir bayroqni **Yoqish** yoki **Oʻchirish** bilan roʻyxatlaydi. Bu yerda almashtirilgan bayroq faqat shu hisobga qoʻllanadi, kimdir uni barcha hisoblar uchun almashtirmaguncha. @doc(admin.flags) bayroqlar nima uchun ekanini tushuntiradi.

## Hisobni oʻchiring

Oʻchirish hisobni va undagi hamma narsani olib tashlaydi: har bir seyf, har bir kontakt, u saqlagan har bir fayl, har bir API kaliti va har bir sessiya. Odamlardan pul oladigan nusxada ishlayotgan obuna avval toʻxtatiladi va allaqachon toʻlangan kunlar qaytarilmaydi.

Oʻzingiznikidan boshqa har qanday hisobni oʻchira olasiz. Oʻzingiznikini oʻchirish uchun @doc(account.delete) ga qarang.

:::warning
Hisobni oʻchirishni bekor qilib boʻlmaydi. Keyin hech narsani, na siz, na kishining oʻzi tiklay olmaydi. Faqat kimnidir chetlatish kerak boʻlsa, hisobni oʻrniga faolsizlantiring.
:::

::::steps
:::step title="Tasdiqlashni oching"
Hisob sahifasining pastida **Bu hisobni oʻchirish** ostida **Hisobni oʻchirish** ni tanlang.
:::

:::step title="Manzilni yozing"
**Elektron pochta manzili** ga hisob manzilini dialog koʻrsatganidek aynan yozing, masalan `rachel.green@fortunata.example`. Bosh harflar ahamiyatga ega emas. Hisobda hech kim boʻlmaganda dialog oʻrniga **Hisob raqami** ni soʻraydi.
:::

:::step title="Tasdiqlang"
**Hisobni oʻchirish** ni tanlang. Sizni «Hisob oʻchirildi.» xabari bilan roʻyxatga qaytaradi.
:::
::::

Administrator jurnali hisob raqamini saqlaydi va kimniki boʻlgani haqida boshqa hech narsa saqlamaydi. Biror narsa xato ketsa, masalan obunani toʻxtatish uchun Stripeâga yetib boʻlmasa, hech narsa oʻchirilmaydi va dialog qayta urinib koʻrishni aytadi.
