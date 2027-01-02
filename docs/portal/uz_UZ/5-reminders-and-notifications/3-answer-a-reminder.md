---
id: reminders.answer
title: Eslatmaga javob berish
description: Eslatma kuni kelganda esladingizmi yoki unutdingizmi, Monica’ga ayting va nima muddati oʻtganini yoki yaqinlashayotganini toping.
slug: eslatmaga-javob-berish
section: eslatmalar-va-bildirishnomalar
last_updated: 2027-01-01
---

# Eslatmaga javob berish

Eslatma kuni kelganda, uning mavzusidagi ishni bajarganingiz yoki bajarmaganingizni Monica’ga ayting. Javobingiz oʻsha sanani yopadi, u uchun hali yuborilishi kutilayotgan hamma narsani toʻxtatadi va saqlanadi, shunda vaqt oʻtishi bilan kimlar bilan aloqada boʻlayotganingizni koʻra olasiz.

## Eslatmalar qayerda kutadi

Eslatma toʻgʻri keladigan har bir sana javobingizni uch joyda kutadi:

- **Kontaktning sahifasida.** **Umumiy koʻrinish** yorligʻidagi **Eslatmalar** paneli uning sanalarini **Hammasi**, **Muddati oʻtgan**, **Bugun** va **Yaqinlashayotgan** ostida roʻyxatlaydi.
- **Kontaktning eslatmalar sahifasida.** Shu panelning pastidagi **Chandler’ning barcha eslatmalari** ni tanlang. U allaqachon javob berilgan sanalarning **Tarix** ini qoʻshadi va oxirgi 12 oyda ulardan nechtasini esladingiz, nechtasini unutganingizni koʻrsatadi.
- **Seyfda.** Seyfning yon panelida **Eslatmalar** ni tanlang. **Yaqinlashmoqda** seyfdagi hali kelmagan har bir sanani, avval muddati oʻtganlarini roʻyxatlaydi. **Nima boʻyicha guruhlangan** ostida **U qachon yuborilishi** yoki **Kontakt** ni tanlang.

::screenshot{label="Seyfning Eslatmalar ekrani Yaqinlashmoqda yorligʻida: Chandler Bing haqidagi muddati oʻtgan bitta eslatma Esladim va Unutdim tugmalari bilan, soʻng yaqinlashayotgan eslatmalar" src="1-reminders.index.webp"}

Seyfning **Eslatmalar** boʻlimida yana ikki yorliq bor. **Yuborilgan** allaqachon yetkazilgan eslatmalarni va qaysi kanalda ekanini roʻyxatlaydi. **Tarix** bergan javoblaringizni roʻyxatlaydi.

## Yordamchidan nima yaqinlashayotganini soʻrang

Monica’ga ulangan yordamchi seyf boshqaruv paneli bergan savolga bir yoʻla javob bera oladi: «Doʻstlar seyfimda bugun va shu hafta nimani eslab qolishim kerak?» U seyfdagi har bir kontakt va guruh uchun nima muddati oʻtganini, nima bugunga toʻgʻri kelishini va keyingi yetti kunda nima kelishini roʻyxatlaydi. Uzoqroq muddatni, bir yilgacha, soʻrang va u uzoqroqqa qaraydi.

Faqat tugʻilgan kunlar haqida soʻrash uchun shuni ayting: «Bugun kimning tugʻilgan kuni va kimniki yaqinlashmoqda?» Shunda yordamchi hech kim eslatma soʻramagan tugʻilgan kunlarni ham topadi va tugʻilgan yili maʼlum boʻlsa, har bir odam necha yoshga toʻlishini aytadi. Maxfiy deb belgilangan maydonga yozilgan tugʻilgan kun yordamchidan yashirin qoladi.

Yordamchini ulash uchun @doc(integrations.overview) sahifasini oʻqing. Skript xuddi shu narsani [API](/docs/api) orqali soʻrashi mumkin.

## Sanaga javob berish

Sana kelganda ikki javobdan birini tanlang:

- **Esladim**, eslatma nima haqida ekanini bajargan boʻlsangiz. Uni kunning oʻzidan tanlashingiz mumkin.
- **Unutdim**, kun oʻtib ketgan boʻlsa. Uni keyingi kundan tanlashingiz mumkin.

Monica **Eslandi deb saqlandi.** yoki **Unutildi deb saqlandi.** deb xabar beradi va sanani tarixga oʻtkazadi.

Javob yakuniy. Sanaga javob berganingizdan soʻng uni oʻzgartirib boʻlmaydi va oʻsha sana uchun hali yuborilishi kutilayotgan hech narsa chiqmaydi. Eslatmaning oʻzi davom etadi: yillik tugʻilgan kun kelasi yili yana keladi, javob beriladigan yangi sana bilan.

Javobsiz qoldirgan sana **Muddati oʻtgan** ostida qoladi. U keyingi sanalarning kelishini toʻxtatmaydi.

Eslatma, @doc(tasks.overview) tushuntirganidek, har safar kelganda vazifa ham yarata oladi. Sana va vazifa alohida yopiladi: sanaga javob berish vazifani bajarmaydi, vazifani bajarish esa sanaga javob bermaydi.

## Eslatma qachon toʻxtaydi

Eslatma oʻzi toʻxtashi mumkin va uning sahifasi sababini aytadi:

- **Yozuv oʻchirilgan paytda hech narsa yuborilmaydi.** U haqida boʻlgan kontakt oʻchirilgan.
- **Bu eslatmada amal qiladigan sana yoʻq.** U sanani maydondan oʻqigan va sana tozalangan. Yangi eslatma yaratish uchun sanani kontaktda **Menga bu sanani eslatib turing** belgilangan holda qayta yozing.
- **Bu eslatmada oʻqiladigan maydon yoʻq.** U oʻqigan maydon kontaktning shablonidan olib tashlangan. Maydonni joyiga qaytaring, eslatma esa oʻzi qayta boshlanadi.
- **Vazifa yopiqligida hech narsa yuborilmaydi.** Vazifani qayta oching, shunda hali kelmagan sanalar qaytadi.

## Keyingi qadamlar

- Eslatma sizga aynan qachon yetib kelishini bilish uchun @doc(reminders.how-they-work) sahifasini oʻqing.
- @doc(reminders.create, "Yana bitta eslatma oʻrnating").
