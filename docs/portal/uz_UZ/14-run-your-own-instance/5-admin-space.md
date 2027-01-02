---
id: admin.overview
title: Administrator maydoni nima uchun kerak
description: Administrator administrator maydonida nima qila olishini, har bir soha nimani oʻz ichiga olishini, nima yetib boʻlmas qolishini va har bir harakat qanday qayd etilishini tushuning.
slug: administrator-maydoni-nima-uchun-kerak
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-20
---

# Administrator maydoni nima uchun kerak

Administrator maydoni nusxaning butunini boshqaradigan joy: undagi hisoblar, odamlar yuborgan narsalar, uning sozlamalari va qarorlar yozuvi. Bu sahifa har bir soha nima qilishini va administrator hech qachon nima qila olmasligini tushuntiradi.

*Nusxa administratorlari uchun.*

## Nusxa, seyflar emas

Monica’dagi har kimning oʻz hisobi bor va unda saqlagani faqat uniki. Administrator oʻz hisobidan tashqari yana bitta vakolatga ega: nusxani boshqarish. Bu Monica’dagi yagona yuqori vakolat.

Yuqori paneldagi **Administrator maydoni** tugmasi bilan kirasiz va **Administrator maydonidan chiqish** bilan oʻz hisobingizga qaytasiz. Ichkarida boʻlganingizda banner eslatib turadi: «Siz nusxaga qarayapsiz, oʻz hisobingizga emas. Bu yerda oʻzgartirgan hamma narsa nusxadagi har bir hisobga taalluqli.»

Birinchi marta kirish uchun @doc(admin.first-administrator) ga qarang.

## Sohalar

Administrator maydoni **Umumiy koʻrinish** da ochiladi. U nusxa oʻrnatilganidan beri nimani saqlayotganini sanaydi (hisoblar, odamlar, seyflar, kontaktlar, xotira va yuborilgan elektron xatlar), qaror kutayotgan bozor yuborilmalari nechta ekanini, yaqinda necha kishi kirgani yoki roʻyxatdan oʻtganini va nusxa yuborgan elektron xatlar nima boʻlganini koʻrsatadi: yetkazilgan, qaytib kelgan, spam deb belgilangan yoki hali yoʻlda. **Qayta sanash** raqamlarni yangilaydi.

Boshqa sohalar siz u yerda nima qilishingizga qarab guruhlangan.

**Koʻrib chiqish uchun** qaror kutayotgan narsalarni oʻz ichiga oladi:

- **Bozor tekshiruvi**: odamlar @doc(marketplace.overview, "bozorga") yuborgan shablonlar, ularni tasdiqlaysiz yoki rad etasiz. @doc(admin.moderation) ga qarang.
- **Agent hisobotlari**: AI agentlar kimningdir hisobida ishlayotganda duch kelgan muammolar, har biri nima soʻralgani va agent taklif qilgan tuzatish bilan.
- **Kutish roʻyxati**: roʻyxatdan oʻtish yopiq boʻlganda tashrif buyuruvchilar hisob kutish uchun qoldirgan manzillar. Birini qabul qilish shu odamga hisob yaratish havolasi bilan xat yuboradi.

**Odamlar** nusxada kim borligini oʻz ichiga oladi:

- **Hisoblar**: hisobni qidiring, uning cheklovlarini oʻzgartiring, uni faolsizlantiring yoki oʻchiring. @doc(admin.accounts) ga qarang.
- **Administratorlar**: administrator maydoniga yetib bora oladigan har bir kishi va bu huquqni berish yoki olib qoʻyish joyi.

**Nusxa** nusxa qanday ishlashini oʻz ichiga oladi:

- **Nusxa sozlamalari**: nusxani boshqaradigan narsa, serverga tegmasdan oʻzgartiriladi. @doc(admin.configuration) ga qarang.
- **Qidiruv tizimi**: nusxa qaysi qidiruv tizimidan foydalanadi, u javob beradimi va har bir indeksda nima bor.
- **Toʻlovlar**: nusxa Stripe orqali toʻlov qabul qila oladimi va hisob-kitob nima olib kelgan. Oʻzi joylashtirilgan nusxa toʻlov qabul qilmaydi, shuning uchun ekranda u yerda koʻrsatadigan narsa yoʻq.
- **Funksiya bayroqlari**: hali yaratilayotgan imkoniyatlar, har bir hisob uchun yoki bittasi uchun yoqiladi. @doc(admin.flags) ga qarang.
- **Administrator jurnali**: administrator maydonida qilingan hamma narsaning yozuvi.

@doc(admin.other-areas) oʻz sahifasi yoʻq sohalarni yoritadi.

## Faqat yoqilganda paydo boʻladigan sohalar

Ikki soha ortidagi imkoniyat yoqilmaguncha yoʻq. Ikkalasi ham standart holatda oʻchiq.

- **Qoʻllab-quvvatlash soʻrovlari** odamlar Monica ichidan administratorlarga yoza olganda **Koʻrib chiqish uchun** ostida paydo boʻladi. Har bir soʻrovni shu yerda oʻqiysiz va unga javob berasiz. U `MONICA_SUPPORT_ENABLED` bilan yoqiladi.
- **Oʻzgarishlar jurnali haqida fikrlar** nusxa Yangiliklarni koʻrsatganda paydo boʻladi. U odamlar u yerda qoldirgan izohlar va ovozlarni oʻz ichiga oladi. U `MONICA_CHANGELOG_ENABLED` bilan yoki **Nusxa sozlamalari** dan yoqiladi.

Ulardan biri oʻchiq boʻlganda uning ekranlari administratorga ham «Sahifa topilmadi» deb javob beradi. @doc(hosting.configuration) ikkala sozlamani sanab beradi.

## Administrator hech qachon nima qila olmaydi

Monica odamlarga hayotlari haqida yozgan narsa ularniki boʻlib qolishiga vaʼda beradi. Administrator maydoni shu vaʼda atrofida qurilgan.

- Seyf ichidagini oʻqish. Siz hisob nima ekanini koʻrasiz: unda kim bor, qanday kiradi, nechta seyf va kontakt saqlaydi, qancha xotira ishlatadi. Seyfda saqlangan kontakt, qayd, maydon yoki faylni hech qachon koʻrmaysiz va hech bir ekran unga havola qilmaydi. Sizga yetib boradigani kishi oʻzi yuborishni tanlagan narsa: qoʻllab-quvvatlash soʻrovining matni va fayllari hamda agent hisoboti, uni agent seyfdagi nomlar va tafsilotlarsiz yozadi.
- Boshqa kishi sifatida kirish. Administrator maydonida boshqa kishi nomidan harakat qilish yoki uning hisobini ochish usuli yoʻq.
- Oʻzingizga huquq berish yoki oʻzingizdan olib qoʻyish. Huquq boshqa administratordan yoki buyruq qatoridan keladi va uni faqat boshqa administrator olib qoʻya oladi.
- Bu yerdan oʻz hisobingizni faolsizlantirish yoki oʻchirish. Bu administratorning tasodifan oʻzini qulflab qoʻyishiga yoʻl qoʻymaydi.
- Yozuvni oʻzgartirish. Administrator jurnalidagi hech narsani tahrirlab yoki olib tashlab boʻlmaydi.

@doc(concepts.privacy) xuddi shu chegarani nusxangizdan foydalanuvchi odamlar tomonidan tushuntiradi.

## Unga kim yetib bora oladi

Faqat kira oladigan administrator. Boshqa hamma uchun administrator maydonining har bir manzili xuddi mavjud emasdek «Sahifa topilmadi» deb javob beradi: tashrif buyuruvchi, oddiy hisobli kishi va hisobi faolsizlantirilgan administrator.

Ayrim oʻzgarishlar avval bu siz ekaningizni parol, kirish kaliti yoki elektron pochta bilan yuborilgan havola orqali tasdiqlashingizni soʻraydi, chunki ular har bir hisobga taʼsir qiladi: nusxa sozlamasini oʻzgartirish, bayroqni barcha hisoblar uchun almashtirish va qidiruv indeksini qayta qurish.

## Administrator jurnali

Administrator maydonida qilingan har bir harakat **Administrator jurnali** ga eng yangisi birinchi, kim va qachon qilgani bilan yoziladi. Yozuvlar kunlar boʻyicha guruhlangan. Yozuvni bitta administratorga toraytirishingiz mumkin, hisob sahifasida esa uni shu hisobga toraytiradigan **Bu hisobning yozuvini koʻrish** tugmasi bor.

Jurnal quyidagilarni qayd etadi:

- bozor yuborilmasini tasdiqlash yoki rad etish;
- hisobni faolsizlantirish, qayta faollashtirish yoki oʻchirish va uning xotira chegarasi yoki umrbod huquqini oʻzgartirish;
- administrator huquqini berish yoki olib qoʻyish, buyruq qatoridan ham;
- nusxa sozlamasini oʻzgartirish yoki qaytarish va Telegram botini roʻyxatdan oʻtkazish;
- bayroqni bitta hisob yoki barcha hisoblar uchun almashtirish;
- qidiruv indeksini qayta qurishni boshlash va Stripe katalogini qayta oʻqish;
- qoʻllab-quvvatlash soʻroviga javob berish, uning holatini oʻzgartirish yoki unga qayd qoldirish;
- Yangiliklardagi izohni koʻrib chiqish, yashirish yoki unga javob berish;
- agent hisoboti holatini oʻzgartirish yoki unga qayd qoldirish.

Hisob oʻchirilganda jurnal uning hisob raqamini saqlaydi va kimniki boʻlgani haqida boshqa hech narsa saqlamaydi.

:::note
Yozuvlar fonda, navbat ishchisi tomonidan yoziladi. Yangi harakat jurnalda koʻrinmasa, ishchi ishlayotganini tekshiring.
:::
