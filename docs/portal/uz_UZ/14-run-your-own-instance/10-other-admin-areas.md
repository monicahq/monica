---
id: admin.other-areas
title: Administrator maydonining boshqa sohalari
description: Qoʻllab-quvvatlash, agent hisobotlari, oʻzgarishlar jurnali haqida fikrlar va toʻlovlar sohalari nima uchun ekanini, har birini nima yoqishini va u yerda nima qila olishingizni bilib oling.
slug: administrator-maydonining-boshqa-sohalari
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-06
---

# Administrator maydonining boshqa sohalari

Administrator maydonining toʻrt sohasi faqat ayrim nusxalarda muhim. Har biri uchun bu sahifa u nima uchun ekanini, uni nima yoqishini va u yerda nima qila olishingizni aytadi.

*Nusxa administratorlari uchun.*

@doc(admin.overview) administrator maydonini butunligicha taqdim etadi. Quyidagi sohalarda qilgan har bir oʻzgarishingiz **Administrator jurnali** ga yoziladi.

## Qoʻllab-quvvatlash soʻrovlari

**Nima uchun:** odamlar rasmlari ostidagi menyuda **Yordam va qoʻllab-quvvatlash** dan yuborganini oʻqish va javob berish. Administrator nusxadan foydalanadigan yagona kishi boʻlmagan har qanday nusxada foydali.

**Nima yoqadi:** muhitda `MONICA_SUPPORT_ENABLED=true`. U standart holatda oʻchiq va uni **Nusxa sozlamalari** dan oʻzgartirib boʻlmaydi. U oʻchiq turganda bu soha va har bir qoʻllab-quvvatlash ekrani yoʻq, allaqachon yozilgan soʻrovlar esa saqlanadi. Odamlar bu bandni faqat nusxada kamida bitta faol administrator boʻlganda koʻradi, shunda soʻrov hech kimni kutib turmaydi.

**Nima qila olasiz:**

- **Navbatni oʻqing.** Koʻrinishlar: **Koʻrib chiqish uchun**, **Foydalanuvchidan javob kutilmoqda**, **Hal qilingan** va **Hammasi**. Yangi soʻrovlar va siz kutgan odamlardan kelgan javoblar **Koʻrib chiqish uchun** ga tushadi. Qidirishingiz va **Turkum**, **GitHub** va **Yoshi** boʻyicha filtrlashingiz mumkin.
- **Javob bering.** Soʻrovni oching va **Javob berish** ostida yozing. Javob kishiga elektron xat bilan yuboriladi va uning soʻrovlarida ismingiz bilan imzolanib koʻrsatiladi. **Keyin uni quyidagiga oʻtkazing** siz **Javob yuborish** ni tanlaganingizda soʻrov oladigan holatni tanlaydi.
- **Ichki qayd qoldiring.** **Ichki qayd** ni tanlang, yozing, soʻng **Qayd qoʻshish** ni. Uni faqat administratorlar koʻradi va kishiga u borligi hech qachon aytilmaydi.
- **Holatni oʻzgartiring.** **Maqom** ostidan birini tanlang va **Koʻchish** ni tanlang. **Holatlar tarixi** uni kim va qachon oʻtkazganini saqlaydi.
- **GitHub issue’ni bogʻlang.** **Bogʻlangan GitHub issue’lar** ostida issue’ni `owner/repository#number` shaklida yozing yoki manzilini qoʻying, soʻng **Havola** ni tanlang. Unga GitHub hisobi yoki token kerak emas: Monica havolani saqlaydi va GitHubâga hech qachon murojaat qilmaydi. Kishi bogʻlangan issue’larni oʻz soʻrovida koʻradi. **Bogʻlanishni olib tashlash** birini olib tashlaydi.
- **Biriktirmalarni oʻqing.** Kishi yuborgan fayllar uning xabari ostida koʻrinadi va ularni yuklab olishingiz mumkin. Javob fayl olib yura olmaydi.

**Bu soʻrov haqida** hisobni, uning kirishini, tilini, Monica versiyasini, hisob qancha saqlayotganini va qachon roʻyxatdan oʻtganini **Bu hisobni ochish** bilan koʻrsatadi.

## Agent hisobotlari

**Nima uchun:** AI yordamchi kimningdir hisobida ishlayotganda duch kelgan muammolarni oʻqish. Monicaâning vositasi ishlamasa, yetishmasa yoki yomon tasvirlangan boʻlsa, yordamchi `submit-feedback` vositasi bilan hisobot yubora oladi.

**Nima yoqadi:** hech narsa. Soha doim bor va yordamchi hisobot yuborguncha boʻsh qoladi. Hisobotlar nusxangizda qoladi va boshqa hech qayerga yuborilmaydi, shuning uchun soha odamlar yordamchi ulagan har qanday joyda foydali.

**Hisobot nimani oʻz ichiga oladi:** tur (**Xato**, **Yetishmayotgan vosita**, **Tavsif tushunarsiz** yoki **Yaxshilash**), jiddiylik (**Vazifani toʻxtatadi**, **Aylanma yechim kerak** yoki **Kichik**), **Odam nima soʻradi** (yordamchi seyfdagi nomlar yoki tafsilotlarsiz oʻz soʻzlari bilan bayon qiladi), **Agent nima qilib koʻrdi**, **Nima xato ketdi** va hech kim tekshirmagan **Taklif qilingan tuzatish**. Yordamchi ish qilgan kishi bu haqda oʻz jurnalida bitta satr koʻradi.

**Nima qila olasiz:** holat, **Tur** va **Jiddiylik** boʻyicha filtrlang. **Yangi** hisobotni **Qabul qilish** yoki **Olib tashlash** bilan, qabul qilinganini **Tuzatilgan deb belgilash** yoki **Olib tashlash** bilan, tuzatilgan yoki olib tashlanganini esa **Qayta ochish** bilan oʻtkazish mumkin. **Qayd qoʻshish** boshqa administratorlar uchun qayd qoldiradi. **Markdown sifatida nusxalash** butun hisobotni nusxalaydi, masalan issue’ga qoʻyish uchun.

## Oʻzgarishlar jurnali haqida fikrlar

**Nima uchun:** odamlar Yangiliklarda, Monicaâga kiritilgan oʻzgarishlar roʻyxatida qoldirgan izohlar va ovozlarni oʻqish.

**Nima yoqadi:** `MONICA_CHANGELOG_ENABLED=true`, standart holatda oʻchiq, yoki **Nusxa sozlamalari** dagi **Yangiliklar** ostidagi xuddi shu sozlama (@doc(admin.configuration) ga qarang). U oʻchiq turganda Yangiliklar, uning havolasi va bu soha yoʻq. Izohlar va ovozlar saqlanadi. Ular nusxangizda qoladi, shuning uchun uni yoqish faqat undan foydalanuvchi odamlarning fikrini eshitishni xohlasangiz mantiqli.

**Nima qila olasiz:**

- **Koʻrib chiqing.** Yangi izohlar siz **Koʻrib chiqilgan deb belgilash** ni tanlamaguningizcha **Koʻrib chiqish uchun** ostida kutadi. Boshqa koʻrinishlar: **Shaxsiy**, **Yashirin** va **Barcha izohlar**.
- **Javob bering.** Ommaviy izohga javob uning ostida hamma uchun, ismingiz va **Administrator** nishoni bilan imzolanib koʻrsatiladi. Shaxsiy izohga javob uning muallifiga elektron xat bilan yuboriladi va uni boshqa hech kim koʻrmaydi. Javob berish izohni koʻrib chiqilgan deb ham belgilaydi.
- **Yashirish.** **Yangiliklar sahifasidan yashirish** ommaviy izohni muallifidan boshqa hamma uchun sahifadan olib tashlaydi. **Yana koʻrsatish** uni qaytaradi. Izohni yashirish uni koʻrib chiqilgan deb ham belgilaydi. Shaxsiy izohni yashirib boʻlmaydi, chunki uni boshqa hech kim koʻrmaydi.
- **Ovozlarni oʻqing.** **Ovozlar** oxirgi 30 kunda nashr etilgan oʻzgarishlarni, har birini nechta kishi yoqtirgani yoki yoqtirmagani bilan roʻyxatlaydi.

## Toʻlovlar

**Nima uchun:** kirishni sotadigan nusxa Stripe orqali toʻlov qabul qila olishini tekshirish. Bu monicahq.com da mantiqli va oddiy oʻzi joylashtirilgan nusxada yoʻq.

**Nima yoqadi:** soha doim koʻrsatiladi. `MONICA_SELF_HOSTED` true boʻlganda, namuna muhit fayli shuni belgilaydi, ekran faqat **Bu nusxa toʻlov qabul qilmaydi, shuning uchun Stripe haqida koʻrsatadigan narsa yoʻq.** deydi. Bu qiymat muhitda belgilanadi va **Nusxa sozlamalari** da faqat oʻqish uchun. Oʻzgaruvchisiz Monica kirishni sotadigan nusxadek ishlaydi.

**Aks holda u nimani koʻrsatadi:**

- **Sotuvda nima bor.** Har bir taklif va uning har bir valyutadagi miqdori, Stripeâdan oʻqilgan. Nusxa bu katalogni soatiga bir marta qayta oʻqiydi. **Katalogni qayta oʻqish** uni darhol oʻqiydi, shunda Stripeâda oʻzgargan narx kutmasdan har bir narx ekraniga yetib boradi.
- **Stripe tasdiqlari.** Stripeâda bu nusxa uchun yoqilgan endpoint bormi, qaysi tasdiqlarni yubormaydi va oxirgi 7 va 30 kunda nechtasi kelgan.
- **Hisob-kitobdan nima tushgani.** Nechta hisobda toʻliq huquq bor va u nima orqali, obunalar, qaytarishlar va nizolarning oxirgi 30 kundagi holati va oylar boʻyicha toʻlovlar.

**Qayta tekshirish** butun tekshiruvni yana bir marta ishga tushiradi.

## Keyingi qadamlar

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
