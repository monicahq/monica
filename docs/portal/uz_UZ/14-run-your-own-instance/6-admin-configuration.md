---
id: admin.configuration
title: Nusxa sozlamalarini administrator maydonidan oʻzgartirish
description: Nusxangiz sozlamasini administrator maydonidan oʻzgartiring, uni joylashtirish qiymatiga qaytaring, ogohlantirishlarni oʻqing va Telegram botini roʻyxatdan oʻtkazing.
slug: nusxa-sozlamalarini-administrator-maydonidan-ozgartirish
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-20
---

# Nusxa sozlamalarini administrator maydonidan oʻzgartirish

**Nusxa sozlamalari** ekrani nusxangiz xatti-harakatini terminalsiz va qayta ishga tushirishsiz oʻzgartirishga imkon beradi. Bu sahifa sozlamani qanday oʻzgartirish, uni qanday qaytarish va ekran yoʻl-yoʻlakay sizga nimalarni aytishini koʻrsatadi.

*Nusxa administratorlari uchun.*

Bu ekrandagi har bir sozlamaning muhit oʻzgaruvchisi ham bor. @doc(hosting.configuration) ularning hammasini standart qiymatlari bilan sanab beradi. Oʻzgarish hozir kerak boʻlsa ekrandan, uni joylashtirishingizning qolgan qismi bilan yozib qoʻymoqchi boʻlsangiz muhitdan foydalaning.

## Ekranni oching

Yuqori panelda **Administrator maydoni** ni, soʻng yon panelda **Nusxa** ostidagi **Nusxa sozlamalari** ni tanlang. **Administrator maydoni** ni koʻrmasangiz, hali administrator emassiz: @doc(admin.first-administrator) ga qarang.

Sozlamalar guruhlarga ajratilgan: **Bu nusxa**, **Hisoblar**, **Kirish**, **Tashqi provayder orqali kirish**, **Eslatmalar va bildirishnomalar**, **Fayllar**, **API**, **Yangiliklar** va **Chiquvchi xizmatlar**. Ularning ostida **Telegram boti** paneli va, unda biror narsa boʻlsa, **Endi ishlatilmaydi** keladi.

## Har bir sozlama nimani koʻrsatadi

Har bir sozlama bir qator: u nimani hal qilishini aytadigan jumla va nusxa hozir amal qiladigan qiymatli maydon. Ularning yonida:

- **Muhit oʻzgaruvchisi**: bu yerda hech kim oʻzgartirmaganda qiymatni beradigan oʻzgaruvchining nomi, masalan `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Qaytarish**: bu tugma faqat qiymat shu ekranda oʻzgartirilgan boʻlsa bor. Unsiz sozlama hamon joylashtirish qiymati bilan ishlaydi.
- Bu yerda saqlangan qiymat muhitdagidan farq qilganda «Bu nusxa 5 bilan joylashtirilgan. Bu qiymat endi amal qilmaydi.» kabi jumla.

## Sozlamani oʻzgartiring

Aytaylik, kirish havolalari nusxangizdagi odamlar uchun juda tez tugaydi. Standart holatda havola 5 daqiqa ishlaydi, siz 15 ni xohlaysiz.

::::steps
:::step title="Sozlamani toping"
**Kirish** ostida «Kirish havolasi qancha vaqt ishlaydi.» ni toping.
:::

:::step title="Yangi qiymatni yozing"
Qiymatni `15` bilan almashtiring, soʻng **Saqlash** ni tanlang. Yoqilgan yoki oʻchirilgan sozlama maydon oʻrniga **Ha** va **Yoʻq** ni taklif qiladi.
:::

:::step title="Bu siz ekaningizni tasdiqlang"
**Bu siz ekaningizni tasdiqlang** kartasi parolingizni soʻraydi. Kirish kalitingiz boʻlsa, uni ham ishlatishingiz mumkin yoki elektron pochta bilan havola olish uchun **Menga tasdiqlash havolasini yuboring** ni tanlang. Tasdiqlaganingizdan keyin Monica sozlamani saqlaydi. Bir ozdan keyin sizdan yana soʻralmaydi.
:::
::::

Oʻzgarish har bir hisobga taalluqli. U har kim ochadigan keyingi sahifadan boshlab amal qiladi, fondagi ish esa uni taxminan bir daqiqa ichida oladi. Allaqachon ishlayotgan ish eski qiymat bilan tugaydi.

Monica maʼnosiz qiymatni rad etadi va sababini maydon ostida aytadi. Son kamida 1 boʻlgan butun son boʻlishi kerak. APIning standart sahifa hajmi uning eng katta sahifasidan oshmasligi kerak va bepul xotira chegarasi pullikdan oshmasligi kerak.

## Sozlamani qaytaring

Bu yerda saqlangan qiymat u saqlanib turguncha muhit oʻzgaruvchisidan ustun turadi. Saqlangan qiymatni olib tashlamaguningizcha muhitni tahrirlash bu sozlamaga taʼsir qilmaydi.

Uni olib tashlash uchun **Qaytarish** ni, soʻng **Qaytarish** ni tanlang va bu siz ekaningizni tasdiqlang. Nusxa joylashtirishi beradigan qiymatga qaytadi va **Qaytarish** tugmasi yoʻqoladi.

## Maxfiy qiymatlar

Maxfiy qiymat, masalan pochta serveringiz paroli, hech qachon qayta koʻrsatilmaydi. Maydon boʻsh qoladi va ekran faqat «Maxfiy qiymat oʻrnatilgan. U hech qachon qayta koʻrsatilmaydi.» yoki «Hech qanday maxfiy qiymat oʻrnatilmagan.» deydi.

Maxfiy qiymatni almashtirish uchun yangisini, masalan `your-new-secret` ni yozing va saqlang. Boʻsh maydonni saqlash maxfiy qiymatni oʻz holicha qoldiradi. Bu yerda saqlangan maxfiy qiymatni tashlab yuborish uchun **Tozalash** ni, soʻng **Tozalash** ni tanlang. Muhit maxfiy qiymat bersa, nusxa yana shundan foydalanadi.

## Bu yerda oʻzgartirib boʻlmaydigan sozlamalar

Oʻzgartirib boʻlmaydigan sozlama ekranda qoladi, uning ostida sababi bilan:

- «Bu nusxaning joylashtirilishi belgilaydi.» Sozlama joylashtirishning oʻzini tasvirlaydi. Nusxa oʻzi joylashtirilganmi yoki yoʻqmi shunday yagona sozlama va uni faqat muhit hal qiladi.
- «Bu serverda mavjud emas, chunki uning paketi oʻrnatilmagan.» Sozlama ixtiyoriy paket talab qiladigan narsaga tegishli: Telegram, matnli xabarlar yoki tashqi kirish provayderlaridan biri. Avval paketni oʻrnating.

## Xavfli oʻzgarishdan oldingi ogohlantirishlar

Bir nechta oʻzgarish nimanidir olib qoʻyadi. Ular uchun **Saqlash** ga birinchi bosish ogohlantirish koʻrsatadi va davom etish uchun **Saqlash** ni yana tanlaysiz.

| Oʻzgarish | Nima boʻladi |
| --- | --- |
| Kirish havolalarini oʻchirish | Allaqachon yuborilgan havolalar ishlamay qoladi va uni ushlab turgan kishiga kirishning boshqa usuli kerak boʻladi. |
| Roʻyxatdan oʻtishni ochish | Nusxaga yetib kelgan har kim siz uni yana yopmaguningizcha hisob yarata oladi. |
| Fikrlarni oʻchirib qoʻyish | Endi hech kim fikr ulasha olmaydi va uni tahrirlay olmaydi. |
| Bildirishnomalarni kamroq oy saqlash | Eskiroq bildirishnomalar keyingi tozalashda butunlay olib tashlanadi. |
| Biriktirilmagan fayllarni kamroq kun saqlash | Ancha oldin ajratilgan fayllar olib tashlanishi mumkin va yozuvni tiklash ularni endi qaytarmaydi. |
| Telegram bot tokeni yoki maxfiy qiymatini almashtirish | Botni qayta roʻyxatdan oʻtkazmaguningizcha Telegram nusxaga yetib bormaydi. |

Telegram ogohlantirishi faqat bot roʻyxatdan oʻtgan va yangilangan paytda koʻrinadi.

## Telegram boti paneli

Odamlar Telegram’ni bot bilan gaplashib ulaydi, Telegram esa ular aytganini nusxangiz manzilini bilgandan keyingina uzatadi. **Telegram boti** paneli Telegram’ga shu manzilni aytadi.

Panel bot roʻyxatdan oʻtganmi va qachondan beri ekanini hamda **Telegramga berilgan manzil** ni koʻrsatadi. Roʻyxatdan oʻtkazishdan keyin biror narsa oʻzgargan boʻlsa (nusxa manzili, bot tokeni yoki maxfiy qiymat), u roʻyxatdan oʻtkazish eskirganini aytadi va uni yana qilishni soʻraydi.

:::note
Telegram’ga `laravel-notification-channels/telegram` paketi kerak, Docker tasvirida u yoʻq. Usiz uchta Telegram sozlamasi faqat oʻqish uchun va panel tugmalari hech narsa qilmaydi.
:::

1. **Chiquvchi xizmatlar** ostida botingiz tokenini saqlang.
2. **Maxfiy qiymat yaratish** ni tanlang. Monica yangi tasodifiy maxfiy qiymatni saqlaydi, Telegram u bilan chaqiruvlarini isbotlaydi. Uni hech qachon koʻrmaysiz. Roʻyxatdan oʻtkazish joriy maxfiy qiymatga tayansa, ogohlantirish **Maxfiy qiymat yaratish** ni ikkinchi marta tanlashni soʻraydi.
3. **Telegramda roʻyxatdan oʻtkazish** ni tanlang va bu siz ekaningizni tasdiqlang.

**Telegramda roʻyxatdan oʻtkazish** mavjud boʻlmaganda panel nima yetishmayotganini aytadi: «Avval bot tokenini oʻrnating.», «Avval maxfiy qiymatni oʻrnating.» yoki Telegram faqat internetdan yetib boradigan HTTPS manzilga chaqiruv qilishini. Botning manzili boʻsh boʻlsa, roʻyxatdan oʻtkazish uni Telegram xabar qilganidan toʻldiradi.

**Telegram orqali tekshirish** hech narsani oʻzgartirmaydi va faqat tokenni talab qiladi. U Telegram xabarlarni hozir qayerga yuborishini (shu nusxaga, boshqa joyga yoki hech qayerga) va oxirgi yetkazish muvaffaqiyatsiz boʻlgan-boʻlmaganini aytadi. U maxfiy qiymatni tasdiqlay olmaydi, chunki Telegram qaysi birini saqlashini aytmaydi.

## Endi ishlatilmaydigan qiymatlar

Monica’ning yangiroq versiyasi sozlamani olib tashlaganda, siz u uchun saqlagan qiymat saqlanib qoladi va uni endi hech narsa oʻqimaydi. Monica uni saqlaydi va **Endi ishlatilmaydi** ostida nomi bilan roʻyxatlaydi, shunda yangilash hech qachon qarorlaringizdan birini jimgina olib tashlamaydi.

Ekranni tartibga solish uchun **Olib tashlash** ni, soʻng **Olib tashlash** ni tanlang va bu siz ekaningizni tasdiqlang. Bu nusxaning ishlashini oʻzgartirmaydi.

## Nima qayd etiladi

Har bir oʻzgarish, har bir qaytarilgan qiymat, har bir olib tashlangan qiymat va botning har bir roʻyxatdan oʻtkazilishi **Administrator jurnali** ga yoziladi. Maxfiy qiymat uchun jurnal uning oʻzgarganini aytadi va nima saqlashini hech qachon aytmaydi.

## Keyingi qadamlar

- @doc(hosting.configuration) har bir sozlama va uning standart qiymati uchun.
- @doc(admin.flags) hali yaratilayotgan imkoniyatni chiqarish uchun.
- @doc(admin.overview) administrator maydonining qolgan qismi uchun.
