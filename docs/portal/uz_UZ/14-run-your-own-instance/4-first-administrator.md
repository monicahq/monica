---
id: admin.first-administrator
title: Oʻzingizni administrator qiling
description: Nusxangizning birinchi administratorini buyruq qatoridan tayinlang, soʻng administrator maydonidan administrator huquqini bering va olib qoʻying.
slug: ozingizni-administrator-qiling
section: oz-monica-nusxangizni-ishga-tushiring
last_updated: 2026-12-05
---

# Oʻzingizni administrator qiling

Yangi nusxada administrator yoʻq. Bu sahifa birinchisini buyruq qatoridan qanday tayinlashni va keyin xuddi shu huquqni boshqa kishiga qanday berish yoki qaytarib olishni koʻrsatadi.

*Oʻzi joylashtirilgan nusxa operatorlari uchun.*

## Nega buyruq kerak

Hech kim roʻyxatdan oʻtish bilan administrator boʻlmaydi, hisob yaratgan birinchi kishi ham. Quyidagi buyruqni ishga tushirmaguningizcha @doc(admin.overview, "administrator maydoni") hammaga «Sahifa topilmadi» deb javob beradi.

Buyruq faqat allaqachon mavjud hisobda ishlaydi, shuning uchun avval oʻzingiznikini boshqalar kabi yaratasiz.

:::note
Yagona istisno namuna hisobi. Ishlab chiqarishda boʻlmagan nusxada maʼlumotlar bazasini namunaviy maʼlumotlar bilan toʻldirish Monica Gellerni yaratadi va uni administrator qiladi.
:::

## Birinchi administratorni tayinlang

::::steps
:::step title="Hisobingizni yarating"
Nusxangizni brauzerda oching va roʻyxatdan oʻting. @doc(start.create-account) sizni bu jarayondan olib oʻtadi.
:::

:::step title="Buyruqni ishga tushiring"
Serverda, Monica oʻrnatilgan papkadan, roʻyxatdan oʻtgan manzilingiz bilan buyruqni ishga tushiring:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` yagona parametr. Manzildagi bosh harflar ahamiyatga ega emas.
:::

:::step title="Administrator maydonini oching"
Monicaâni brauzeringizda qayta yuklang. Yuqori panelda, **Hisob sozlamalari** yonida endi **Administrator maydoni** tugmasi turadi. Uni tanlang.
:::
::::

Buyruq ishlaganda, u ismingiz bilan javob beradi:

```
Monica Geller now administers this instance.
```

U ikki holatda rad etadi va ikkalasida ham hech narsani oʻzgartirmaydi:

| Buyruq javobi | Nimani bildiradi |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Bu manzilli hisob yoʻq. Yozilishini tekshiring yoki avval roʻyxatdan oʻting. |
| `Monica Geller already administers this instance.` | Bu kishi allaqachon administrator. |

## Boshqa kishiga administrator huquqini bering

Ichkariga kirgach, buyruq qatori sizga endi kerak emas. Kishining nusxangizda allaqachon hisobi boʻlishi kerak, chunki administrator maydoniga hech kim tashqaridan taklif qilinmaydi.

::::steps
:::step title="Administratorlar roʻyxatini oching"
Administrator maydonida **Administratorlar** ni tanlang.
:::

:::step title="Berishni boshlang"
**Administrator qoʻshish** ostida **Administrator huquqini berish** ni tanlang.
:::

:::step title="Kishini nomlang"
**Uning manzili** ga uning hisobi manzilini yozing, soʻng **Berish** ni tanlang.
:::
::::

U keyingi sahifadan boshlab **Administrator maydoni** tugmasini koʻradi. Roʻyxat huquqni kim berganini va qachon berganini koʻrsatadi. Birinchi administrator uchun u «konsoldan belgilangan» deb yozilgan.

Berishdan oldin nimani berayotganingizni biling. Administrator har qanday hisobni qidira oladi, faolsizlantira oladi yoki oʻchira oladi va butun nusxaning ishlashini oʻzgartira oladi. U seyf ichida saqlanganini koʻra olmaydi. @doc(admin.overview) chegaralarni tasvirlaydi.

Manzil hech kimga tegishli boʻlmasa, shakl «Bu nusxada hech kim oʻsha manzildan foydalanmaydi.» deb javob beradi.

## Administrator huquqini qaytarib oling

:::warning
Huquqni olib qoʻyish darhol kuchga kiradi. Kishi administrator maydonining har bir ekranini, allaqachon ochiq turganini ham yoʻqotadi.
:::

**Administratorlar** ekranida kishi yonidagi **Olib qoʻyish** ni, soʻng **Olib qoʻyish** ni tanlang. Uning hisobi va undagi hamma narsa avvalgidek qoladi. Huquqni keyinroq yana berishingiz mumkin.

Ikki qoida nusxani oxirgi administratoridan mahrum boʻlishdan saqlaydi:

- Oʻz huquqingizni olib qoʻya olmaysiz. Qatoringizda **Bu siz** yozilgan va tugma yoʻq. Buni boshqa administrator qilishi kerak.
- Roʻyxatda faqat bitta administrator boʻlsa, hech kimda **Olib qoʻyish** tugmasi koʻrinmaydi va ekran shunday deydi: «Bu nusxada bitta administrator bor, shuning uchun hech kimdan huquq olib qoʻyib boʻlmaydi. Avval uni ikkinchi kishiga bering.»

Yagona administrator hisobiga kirishni yoʻqotsangiz, buyruqni boshqa hisob uchun yana ishga tushiring.

## Administrator faolsizlantirilganda

Hisobi faolsizlantirilgan (@doc(admin.accounts) ga qarang) administrator tizimga kira olmaydi, shuning uchun administrator maydoniga ham yetib bora olmaydi. U **Administratorlar** roʻyxatida qoladi va **Kira olmaydi** deb belgilanadi. Uning huquqi olib qoʻyilmaydi, saqlanadi: hisobi qayta faollashtirilishi bilan u yana ishlaydi.

Oʻz hisobingizni ham xuddi shu sababdan faolsizlantira olmaysiz.

Keyin har bir soha nima qilishini koʻrish uchun @doc(admin.overview) ni oʻqing, soʻng @doc(admin.configuration, "nusxa sozlamalarini") koʻrib chiqing.
