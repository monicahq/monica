---
id: contacts.change-template
title: Kontakt shablonini almashtirish
description: Kimnidir boshqa shablonga oʻtkazing, yozganingiz hammasiga nima boʻlishini oldindan koʻring va fikringizni oʻzgartirsangiz, ortga qayting.
slug: kontakt-shablonini-almashtirish
section: odamlar
last_updated: 2026-11-25
---

# Kontakt shablonini almashtirish

Har bir kontakt sahifasini shablon shakllantiradi. Shablon sahifada qaysi yorliqlar, boʻlimlar va maydonlar boʻlishini belgilaydi. Kimnidir istalgan vaqtda boshqa shablonga oʻtkazishingiz mumkin. U haqida yozganingiz hech qachon oʻchirilmaydi va bu sahifa uning har bir qismi qayerga ketishini aniq tushuntiradi.

Shablonlar bilan hali tanishmagan boʻlsangiz, ular nima ekanini va nega ikki odamning sahifalari har xil boʻlishi mumkinligini @doc(templates.introduction) tushuntiradi.

## Shablonni qachon almashtirish kerak

Sahifa endi odamga mos kelmay qolganda kontakt shablonini almashtiring. Masalan:

- Rachel Green’ni **Oddiy kontakt** bilan qoʻshgansiz. Endi u siz bilan ishlaydi va uning ish stoli, jamoasi va rahbari uchun **Ish** yorligʻi boʻlgan **Hamkasb** shablonini yaratgansiz. Rachel’ni **Hamkasb** ga oʻtkazish unga shu yorliqni beradi.
- Kimnidir adashib notoʻgʻri shablon bilan yaratgansiz va sahifa notoʻgʻri savollarni beryapti.
- Shablonni oʻchirmoqchisiz, Monica esa odamlar hamon undan foydalanayotganida rad etadi. Avval ularni boshqa shablonga oʻtkazing.

Koʻp odamni birdaniga, masalan hamon eski shablondagi hammani oʻtkazish uchun @doc(templates.change-many) tushuntirganidek, odamlar roʻyxatining **Statistika** sahifasidan foydalaning.

Bitta javobni tuzatish yoki bir odamga maydon qoʻshish uchun shablonni almashtirish shart emas. Buning oʻrniga @doc(contacts.edit) tushuntirganidek, boʻlimni tahrirlang. Kimgadir allaqachon ishlatayotgan shablonining yangiroq versiyasini berish uchun ham u kerak emas: kontakt sahifasi buni @doc(templates.apply-new-version) tushuntirganidek, oʻzi taklif qiladi.

## Shablonni almashtiring

Shablon **Kontaktni tahrirlash** ekranida tanlanadi, unda shablon odam haqida hal qilmaydigan narsalar bor: uning surati, nomi va shablonning oʻzi.

::::steps
:::step title="Kontaktni tahrirlashni oching"
Rachel sahifasini oching va **Kontaktni tahrirlash** ni tanlang.
:::

:::step title="Shablonlar roʻyxatini oching"
**Shablon** panelida **Rachel uchun ishlatiladigan shablon** ostidagi roʻyxatni oching. U kontaktlar uchun ishlata oladigan har bir shablonni koʻrsatadi. Bir nechta eʼlon qilingan versiyasi bor shablon ularning har birini keltiradi, eng yangisi **Oxirgi** deb belgilanadi. Rachel hozir ishlatayotgani belgilangan.
:::

:::step title="Shablonni tanlang"
**Hamkasb** ni tanlang. Monica hali hech narsani oʻzgartirmaydi. Oʻrniga **Rachel Hamkasb shabloniga oʻtkazilsinmi?** deb soʻraydigan va Rachel sahifasiga nima boʻlishini aniq sanab beradigan oyna chiqadi.
:::

:::step title="Nima boʻlishini oʻqing, soʻng tasdiqlang"
Oynadagi roʻyxatlarni oʻqing, ular quyida bayon qilingan. Ular sizga maʼqul boʻlsa, **Shablonni almashtirish** ni tanlang. Hammasini avvalgidek qoldirish uchun **Bekor qilish** ni tanlang.
:::
::::

Monica sizni Rachel sahifasiga qaytaradi, u endi **Hamkasb** yorliqlari va boʻlimlarini koʻrsatadi va **Rachel endi Hamkasb shablonidan foydalanadi.** deydi.

**Shablon** paneli faqat tanlash uchun boshqa narsa boʻlganda chiqadi. Kontaktlar uchun bitta shabloningiz va bitta eʼlon qilingan versiyangiz boʻlsa, oʻtadigan joy yoʻq va panel koʻrsatilmaydi.

## Tasdiqlashdan oldin Monica nimani aytadi

Shablonni tanlaganingizda chiqadigan oyna **Hech qanday maʼlumot yoʻqolmaydi.** bilan boshlanadi. Keyin faqat Rachel va shu shablon uchun quyidagilarni sanaydi:

- **Ishlatilmagan javoblarga oʻtadigan maʼlumotlar.** Har bir maydon, tegishli boʻlimi bilan nomlanadi, masalan **Salomatlik** dagi **Allergiyalar**. Bular yangi shablonda joyi yoʻq javoblar.
- **Qaytadigan maʼlumotlar.** Avval chetga qoʻyilgan va yangi shablonda yana joyi bor javoblar.
- **Toʻxtaydigan eslatmalar** va **Qayta ishlaydigan eslatmalar**.

Roʻyxat faqat unda biror narsa boʻlsa chiqadi. Oyna hech qanday roʻyxat koʻrsatmasa, hech narsa Ishlatilmagan javoblarga oʻtmaydi.

Shablonni tanlashdan oldin **Shablonni almashtirishning ayrim oqibatlari boʻladi.** satri xuddi shu qoidalarni umumiy tarzda beradi. Uni ochish uchun **Batafsil oʻqish** ni tanlang.

## Har bir maʼlumotga nima boʻladi

Shablonni almashtirish yozganingizni emas, sahifani oʻzgartiradi. Hamma narsa qayerga ketishi quyida.

### Yangi shablonda joyi bor javoblar

Javob yangi shablonning mos maydoniga koʻchadi. Maydon bir xil savolni bir xil usulda bersa mos keladi: bir xil maydon, bir xil turdagi, masalan sana uchun sana. Monica avval bir xil boʻlimdan qaraydi, keyin shablonning boshqa joyidan.

Rachelâning **Oddiy kontakt** da yozilgan tugʻilgan kuni, **Hamkasb** da tugʻilgan kun maydoni boʻlsa, oʻsha maydonda chiqadi. Uning eslatmasi tegmasdan ishlashda davom etadi.

### Yangi shablonda joyi yoʻq javoblar

Mos maydoni yoʻq javob **Ishlatilmagan javoblar** ga oʻtadi. U oʻchirilmaydi. U endi sahifada koʻrinmaydi, chunki sahifa endi bu savolni bermaydi, lekin Monica uni saqlaydi.

Bu javoblarni koʻrish uchun **Kontaktni tahrirlash** yonidagi menyuni oching, **Versiyalar tarixi** ni, soʻng **Ishlatilmagan javoblar** ni tanlang. **Endi soʻralmaydigan savollarga javoblar** ekrani har birini va u qachon ishlatilmay qolganini koʻrsatadi.

Ishlatilmagan javob kontakt yana mos maydonli shablondan foydalanishi bilan oʻzi qaytadi, odamni orqaga oʻtkazasizmi yoki maydonni shablonga qoʻshasizmi.

Bunday maydonda saqlangan fayl, masalan skanerlangan karta, javobi bilan birga saqlanadi va u bilan qaytadi.

### Eslatmalar

**Ishlatilmagan javoblar** ga oʻtgan sanadagi eslatma toʻxtaydi va sababini aytadi. U toʻxtab turganda hech narsa yubormaydi. Sana qaytganda yana boshlanadi.

Yangi shablonda joyi bor sanadagi eslatma ishlashda davom etadi.

### Hech qachon oʻzgarmaydigan narsalar

Baʼzi narsalar shablonga emas, odamga tegishli va shablonni almashtirish ularga hech qachon tegmaydi:

- nom va uning oʻqilish usuli;
- surat;
- munosabatlar, faoliyatlar va guruhlar;
- odam turgan seyf.

### Versiyalar tarixi

Hech narsani oʻzgartirishdan oldin Monica Rachel sahifasining avvalgi holatdagi nusxasini uning **Versiyalar tarixi** da saqlaydi. Tarix u qaysi shablon va qaysi versiyadan, qachondan qachongacha foydalanganini koʻrsatadi.

## Ortga qayting

Yangi shablon xato boʻlsa, ortga qaytishning ikki yoʻli bor.

- **Eski shablonni yana tanlang.** **Kontaktni tahrirlash** da Rachel avval ishlatgan shablonni tanlang. **Ishlatilmagan javoblar** ga oʻtgan javoblarning maydonlari yana bor, shuning uchun ular qaytadi va ularning eslatmalari yana ishlaydi.
- **Versiyalar tarixidan qaytaring.** **Kontaktni tahrirlash** yonidagi menyudan **Versiyalar tarixi** ni oching, u avval foydalangan shablon yozuvini toping va **Qaytarish** ni tanlang. Bu uni aynan oʻsha versiyaga qaytaradi.

Har ikki holatda borib-kelishda hech narsa yoʻqolmaydi.

Faqat hamon eʼlon qilingan, hamon yoqilgan shablonning versiyasigagina qaytarish mumkin. Aks holda tarix sababini yozuv yonida aytadi.

## API yoki yordamchi orqali

Skriptlar va AI yordamchilar xuddi shu qoidalar va xuddi shu rad etishlar bilan shuni qila oladi.

- [API maʼlumotnomasi](/docs/api) shablon almashtirishni qanday oldindan koʻrish va qanday bajarishni, bir vaqtda bitta kontakt uchun, bayon qiladi.
- Ulangan yordamchi oʻzgarishni oldindan koʻradi, nima boʻlishini aytadi va biror narsani oʻzgartirishdan oldin soʻraydi. Birini qanday ulashni [MCP qoʻllanmasi](/docs/mcp) va uni qanday boshqarishni @doc(security.assistants) tushuntiradi.

## Hozircha qila olmaydigan narsalaringiz

- **Odam boʻlmagan narsaning shablonini almashtirish**, masalan hayvonniki. Hozircha faqat kontaktlar shablonini almashtira oladi.
- **Koʻp odamni birdaniga oʻzgartirish.** Ekranda bir vaqtda bitta odamni oʻzgartirasiz.
- **Oʻchirilgan shablonni tanlash.** Oʻchirilgan shablon taklif qilinmaydi. Allaqachon unda turgan odam uni siz boshqa shablonga oʻtkazmaguningizcha saqlaydi.

## Keyingi qadamlar

- Odamlarga mos sahifa berish uchun @doc(templates.build-your-own, "oʻzingizning shabloningizni yarating").
- Shablon versiyasi nima ekanini tushunish uchun @doc(templates.versions) ni oʻqing.
- Eslatmalar javoblaringizga qanday amal qilishini koʻrish uchun @doc(reminders.how-they-work) ni oʻqing.
