---
id: import.monica-classic
title: Monica Classic’dan koʻchish
description: Monica Classic’dan maʼlumotlaringizni JSON fayl sifatida eksport qiling, uni Monicaâda oʻqing, u tushadigan seyfni tanlang va nimalar kelganini tekshiring.
slug: monica-classicdan-kochish
section: shu-yerdan-boshlang
last_updated: 2026-12-11
---

# Monica Classic’dan koʻchish

Monica Classic’da, yaʼni Monicaâning avvalgi versiyasida yozgan odamlaringizni shu versiyaga olib oʻting.

Monica Classic Monica 4 deb ham ataladi va import ekranlari shu nomdan foydalanadi. Koʻchish ikki qadamdan iborat: maʼlumotlaringizni Monica Classic’dan bitta fayl sifatida eksport qilasiz, soʻng bu faylni shu yerda import qilasiz. Faylda nima borligini koʻrib, qayerga tushishini tanlamaguningizcha Monicaâga hech narsa yozilmaydi, shuning uchun avval faylni oʻqib, keyin qaror qilishingiz mumkin.

## Boshlashdan oldin

- **Monica hisobi.** Hali boʻlmasa, avval @doc(start.create-account) ni bajaring.
- **Monica Classic hisobingizga kirish.** Eksport soʻrash uchun unga yana bir marta kirishingiz kerak.
- **Maʼlumotlar uchun seyf yoki yangisiga joy.** Import hamma narsani bitta @doc(concepts.model, "seyf") ga yozadi, u sizda bor seyf yoki import yaratadigan yangi seyf boʻlishi mumkin. Bepul tarif hisob saqlay oladigan kontaktlar va seyflar sonini @doc(reference.limits) roʻyxatdagidek cheklaydi. Fayldagi kontaktlar tarif ruxsat berganidan koʻp boʻlsa yoki yangi seyf chegaradan oshirsa, Monica boshlashni rad etadi va qaysi cheklov toʻsqinlik qilayotganini aytadi.

## Maʼlumotlaringizni Monica Classic’dan eksport qiling

Monica Classic ikki xil eksport taklif qiladi. **JSON ga eksport qilish** ni tanlang. SQL eksport Monica Classic’ni oʻz serverida yuritadigan odamlar uchun moʻljallangan, Monica uni oʻqiy olmaydi.

::::steps
:::step title="Eksport ekranini oching"
Monica Classic’ga kiring, **Sozlamalar** ni oching, soʻng **Maʼlumotlarni eksport qilish** ni tanlang.
:::

:::step title="JSON eksportini soʻrang"
**JSON ga eksport qilish** ostida **JSON ga eksport qilish** ni tanlang. Monica Classic **Eksportingiz yuborildi** deydi va eksport **Oxirgi eksportlar** ostida **Yuborilgan** deb chiqadi.

::screenshot{label="Monica Classic’ning Maʼlumotlarni eksport qilish ekrani, SQL ga eksport qilish va JSON ga eksport qilish tugmalari bilan, hamda Oxirgi eksportlar ostida Yuborilgan deb koʻrsatilgan JSON eksport" src="1-classic.settings.export.webp"}
:::

:::step title="Xatni kuting"
Faylni tayyorlash bir necha daqiqa oladi. Fayl tayyor boʻlganda Monica Classic sizga xat yuboradi.

::screenshot{label="Monica Classic’dan kelgan, maʼlumotlar eksporti yuklab olishga tayyor ekanini aytadigan va Eksportni yuklab olish tugmasi bor xat" src="2-classic.email--export-ready.webp"}
:::

:::step title="Faylni yuklab oling"
Xatdagi **Eksportni yuklab olish** ni yoki **Maʼlumotlarni eksport qilish** ekranida eksport yonidagi **Yuklab olish** ni tanlang. `.json` bilan tugaydigan fayl olasiz. Uni topadigan joyda saqlang.
:::
::::

:::warning
Fayl shifrlanmagan. Unda Monica Classic hisobingizdagi hamma narsa bor, shuning uchun uni qoʻlga kiritgan har kim hammasini oʻqiy oladi. Import tugagach, uni oʻchiring.
:::

## Faylni Monicaâda oʻqing

Monica avval butun faylni oʻqiydi va unda nima borligini aytadi. Bu qadam hech narsa yozmaydi.

::::steps
:::step title="Importni oching"
Monicaâda sozlamalaringizni oching va **Import qilish** ni tanlang.
:::

:::step title="Faylni tanlang"
**Import qilinadigan fayl** ichida yuklab olgan `.json` faylni tanlang, soʻng **Bu faylni oʻqish** ni tanlang. Fayl butun hisobni oʻz ichiga olgani uchun Monica avval parolingiz yoki kirish kalitingizni soʻraydi. Fayl 512 MB gacha boʻlishi mumkin.
:::

:::step title="Faylda nima borligini tekshiring"
**Monica 4 dan import qilish** ekrani ochiladi. **Faylda nima bor** ostida Monica fayldagi har bir turdagi narsani sanaydi: kontaktlar, eslatmalar, qaydlar, faoliyatlar, munosabatlar va hokazo. Biror narsa koʻchib oʻtmaydigan boʻlsa, hisob yonida buni aytadi.

::screenshot{label="Monica 4 dan import qilish ekrani, fayl oʻqilganini aytadi, Faylda nima bor kontaktlar, eslatmalar, qoʻngʻiroqlar, faoliyatlar, manzillar, qaydlar va boshqa turlar sonini sanab beradi" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Monica faylni oʻqiy olmasa, sababini aytadi va hech narsa yozilmaydi. Eng keng tarqalgan sabab fayl Monica Classic’ning JSON eksporti emasligi, masalan SQL eksport. Uni JSON sifatida qayta eksport qiling va yangi faylni yuklang.

## Nega baʼzi narsalar koʻchib oʻtmaydi

**Nega baʼzi narsalar koʻchib oʻtmaydi** ostida Monica sababni va har bir sabab nechta narsani qamrab olishini aytadi. Eng koʻp uchraydigan ikkitasi:

- **Boshqa tomondan koʻrilgan oʻsha munosabat bir marta koʻchib oʻtdi.** Monica Classic har bir munosabatni ikki marta, har bir odam tomonidan bir martadan yozgan. Ross Emmaning ota-onasi, Emma esa Rossâning farzandi: Monica buni bir marta yozadi va u ikkala sahifada koʻrinadi.
- **Bu turdagi hech narsa seyfda saqlanmaydi.** Baʼzi narsalar undagi odamlarga emas, Monica Classic hisobiga tegishli edi, masalan uning boshqa foydalanuvchilari, oʻzgarishlar tarixi va eslatma qoidalari. Monicaâda ular uchun seyfda joy yoʻq.

Boshlashdan oldin bu roʻyxatni oʻqing. Siz uchun muhim narsa unda boʻlsa ham, faylni saqlab, keyinroq qaror qilishingiz mumkin.

## Qayerga tushishini tanlang

::::steps
:::step title="Seyfni tanlang"
**Fayl qayerga boradi** ostida **Seyf** ichida hamma narsani alohida seyfga solish uchun **Yangi seyf** ni qoldiring va **Yangi seyf nomi** ga nom bering. Yoki odamlarni oʻz seyfingizga qoʻshish uchun mavjud seyfni tanlang.

::screenshot{label="Fayl qayerga boradi paneli, Yangi seyf tanlangan, yangi seyf uchun Monica 4 nomi, Bu kontaktlardan qaysi biri siz ostida Ularning hech biri men emasman tanlangan, qolgan xotira va Importni boshlash tugmasi" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Qaysi kontakt siz ekanini ayting"
**Bu kontaktlardan qaysi biri siz** ichida, bor boʻlsa, Monica Classic’da sizni ifodalovchi kontaktni tanlang. U seyfda sizga qoʻshiladi va oʻzingiz haqingizda avval yozganingiz ustidan yozilmaydi. Aks holda **Ularning hech biri men emasman** ni tanlang.
:::

:::step title="Importni boshlang"
**Importni boshlash** ni tanlang. Monica jarayonni koʻrsatadi va faylni seyfga yozadi. Ekrandan chiqib ketishingiz mumkin: tugagach Monica sizga xat yuboradi.
:::
::::

Tarifingiz yana bir seyfga ruxsat bersa, birinchi marta yangi seyf xavfsizroq tanlov. Monica Classic’dan hamma narsa birga turadi va natija istaganingiz boʻlmasa, qolgan hech narsaga tegmay, @doc(vaults.delete) tushuntirganidek, shu seyfni oʻchirishingiz mumkin.

Davom etmoqchi boʻlmasangiz, ekran pastidan **Bu importni tashlab yuborish** ni tanlang. Yuklangan fayl oʻchiriladi va hech bir seyfga hech narsa yozilmagan boʻladi. Boshlamagan ham, tashlab yubormagan ham fayl yetti kundan keyin tashlab yuboriladi.

:::note
Bir xil faylni ikki marta import qilsangiz, Monica uning avval import qilinganini ogohlantiradi. Uni yana import qilish undagi hamma narsaning ikkinchi nusxasini qoʻshadi.
:::

## Nimalar kelganini tekshiring

Import tugaganda ekran **Import yakunlandi** deydi va **Koʻchib oʻtganlar** ni tur boʻyicha, nimalar kelgani va nimalar chiqarib qoldirilgani bilan koʻrsatadi.

::screenshot{label="Tugagan Monica 4 dan import qilish ekrani, Koʻchib oʻtganlar jadvali har bir tur uchun nechtasi kelgani va nechtasi chiqarib qoldirilganini koʻrsatadi" src="5-settings.accountImports.show--finished.webp"}

**Chiqarib qoldirilganlar va sababi** ostida Monica koʻchib oʻtmagan narsalarni har birining sababi bilan keltiradi. Masalan, oʻtib ketgan bir martalik sanaga eslatma chiqarib qoldiriladi, shuningdek bu Monica fayllarni saqlamasa, suratlar va hujjatlar ham.

Odamlaringizni koʻrish uchun **Seyfni ochish** ni tanlang. Importni istalgan vaqtda **Import qilish** ekranidagi **Oldingi importlar** ostida qayta topishingiz mumkin.

Importni u ishlab turganida **Importni toʻxtatish** bilan toʻxtatsangiz, Monica shu paytgacha yozgan hamma narsani olib tashlaydi va hisobingiz u boshlanishidan oldingidek boʻladi.

## Keyin nima qilish kerak

- Seyfdagi odamlaringizni @doc(contacts.list) koʻrsatganidek koʻrib chiqing.
- Oʻsha odam Monicaâda allaqachon boʻlgan boʻlsa, @doc(duplicates.review) uni siz uchun topadi.
- Olib oʻtgan odamlaringiz qanday tartiblanganini koʻrish uchun @doc(concepts.model) ni oʻqing.
