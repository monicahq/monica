---
id: hosting.monitoring
title: Nusxangizni Sentry bilan kuzatish
description: Oʻz Monica nusxangizni Sentryâga ulang, uning xatolarini koʻring, nima qilishini sanang va sekin sahifa vaqtini qayerda sarflashini toping.
slug: kuzatuv
section: malumotnoma
last_updated: 2026-12-04
---

# Nusxangizni Sentry bilan kuzatish

Bu sahifa Monicaâni oʻzi yuritadigan kishilar uchun. monicahq.com dan foydalansangiz, bu yerda sozlaydigan hech narsa yoʻq.

[Sentry](https://sentry.io) kuzatuv xizmati. Monica nusxangiz Sentry loyihasining manzilini bilgach, u yerga uch xil maʼlumot yuboradi:

- **Xatolar**, har biri unga nima olib kelganini koʻrsatadi, shunda nusxangiz foydalanuvchilari aytishidan oldin muammodan xabar topasiz.
- **Oʻlchovlar**, nusxa nima qilayotganini sanash: shu hafta necha kishi kirdi, nechta xat ketdi, yordamchi vositani qanchalik tez-tez chaqirdi.
- **Profillar**, sekin sahifa yoki sekin fon vazifasi vaqtini funksiyama-funksiya qayerda sarflashini koʻrsatadi.

Monicaâni yuritish uchun bularning hech biri kerak emas. Nusxangiz sogʻlom ekanini jurnallarini oʻqimasdan bilmoqchi boʻlsangiz yoki biror narsa sekin va sababini bilmoqchi boʻlsangiz, foydalaning.

## Nusxangizni ulash

Sentryâda Laravel turidagi loyiha yarating va Sentry bergan manzilni nusxalang (u `https://` bilan boshlanadi va son bilan tugaydi). Soʻng uni nusxangiz sozlamalarida kiriting:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Shundan keyin xatolar va oʻlchovlar Sentryâga yetib boradi. Manzilni boʻsh qoldiring, nusxangizdan hech narsa chiqmaydi.

## Sozlamalar

| Sozlama | Nima qiladi | Standart qiymat |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Sentry loyihangiz manzili. U boʻsh turganda hech narsa yuborilmaydi. | Boʻsh |
| `SENTRY_ENABLE_METRICS` | Quyidagi oʻlchovlarni yuboradi. Xatolarni qoldirib, hisoblarni toʻxtatish uchun uni `false` qiling. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Sentry boshidan oxirigacha kuzatadigan soʻrovlar va vazifalar ulushi, `0` dan `1` gacha. | Oʻchiq |
| `SENTRY_PROFILES_SAMPLE_RATE` | Kuzatilgan soʻrovlar va vazifalardan profil ham olinadigan ulushi, `0` dan `1` gacha. | Oʻchiq |

`0.1` oʻntadan bittani bildiradi. `1` hammasini bildiradi, bu sinab koʻrayotganda toʻgʻri, band nusxada esa qimmat.

## Nima oʻlchanadi

Har bir oʻlchov bu hisob. Sentry tanlagan davringizda u necha marta sodir boʻlganini koʻrsatadi va hisobni uning atributlari boʻyicha boʻlishga imkon beradi.

| Oʻlchov | Qachon sanaladi | Atributlar |
| --- | --- | --- |
| `account.created` | Kimdir hisob yaratganda | `method`: `password`, `passkey` yoki `provider` |
| `account.deleted` | Hisob oʻchirilganda | `requested_by`: `owner` yoki `administrator` |
| `sign_in` | Odam kirganda yoki rad etilganda | `method`: `password`, `email_link`, `passkey` yoki `provider`. `outcome`: `accepted` yoki `refused` |
| `email.sent` | Xat chiqib ketganda | `type`: xat turi, masalan, `login_failed` yoki `new_login`, yoki Monica hisob jurnalida saqlamaydigan xat uchun `other` |
| `mcp.tool_called` | MCP orqali ulangan yordamchi vositani chaqirganda | `tool`: vosita nomi yoki `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` yoki `error` |
| `data.transferred` | Hisob eksporti, hisob importi yoki vCard eksporti tugaganda | `kind`: `account_export`, `account_import` yoki `vcard_export`. `outcome`: `succeeded`, `failed` yoki `refused` |

Hisoblarni oʻqishni osonlashtiradigan bir necha tafsilot:

- Ikki bosqichli tasdiqlash bilan kirish ikkinchi qadam tugaganda bir marta sanaladi.
- Ilova yoki yordamchining oʻz kaliti yoki ulanishidan foydalanishi kirish emas, shuning uchun sanalmaydi.
- Guruhni vCard sifatida eksport qilish fayldagi har bir kartochka uchun bittadan sanaladi.
- Xato tufayli tugamasdan bekor qilingan narsa bajarilgan deb sanalmaydi.

Soʻrovlar, maʼlumotlar bazasi soʻrovlari va vazifalar bu yerda oʻlchanmaydi: ularning davomiyligi kuzatuv ulushini belgilaganingizdan keyin Sentryâga allaqachon yetib boradi.

## Sekin sahifa vaqtini qayerda sarflashini toping

Profil olish ikki narsani talab qiladi.

Birinchidan, kuzatuv yoqilgan boʻlishi kerak, chunki Monica faqat Sentry allaqachon kuzatayotgan soʻrov yoki vazifadan profil oladi. Ikkala ulushni ham belgilang:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Bu qiymatlar bilan Sentry oʻntadan bitta soʻrovni kuzatadi va kuzatganining hammasidan profil oladi. Kuzatuv ulushisiz profil ulushi hech narsadan profil olmaydi.

Ikkinchidan, PHPga Excimer kengaytmasi kerak, u kod ishlayotganda nima qilayotganini yozib boradi. Monicaâning Docker tasvirida u allaqachon bor. Monicaâni oʻz serveringizga oʻrnatsangiz, uni `pecl install excimer` bilan oʻrnating va yoqing, soʻng PHPni qayta ishga tushiring. Usiz har bir sahifa baribir ishlaydi, Sentry esa shunchaki profil olmaydi.

Sentryâda **Traces** ostida sekin soʻrovni oching. Uning profili biriktirilgan va vaqtni qaysi funksiyalar olganini koʻrsatadi.

:::note
`/up` dagi sogʻliqni tekshirish hech qachon kuzatilmaydi va profil olinmaydi, shuning uchun uni har daqiqada tekshiradigan kuzatuv xizmati Sentry loyihangizni toʻldirmaydi.
:::

## Nusxangizdan nima chiqib ketadi

Monica manzillar daftari mazmunini Sentryâga hech qachon yubormaydi. Oʻlchov faqat yuqorida sanalgan qiymatlarni oʻz ichiga oladi, ularning hammasi qatʼiy roʻyxatdan tanlangan: hech qachon hisob, odam, seyf, elektron pochta manzili yoki kimdir yozgan narsa emas. Monica Sentryâning shaxsiy maʼlumotlarni yigʻishini, masalan, soʻrov qilayotgan odamlarning manzillarini, oʻchiq holda saqlaydi.

Xato hisoboti u yuz bergan kod joyini oʻz ichiga oladi, profil esa ishlagan funksiyalar nomlarini oʻz ichiga oladi.

## Keyingi qadamlar

- Monica ishlatadigan sonlarni @doc(reference.limits) sahifasida tekshiring.
- Nusxangiz qaysi xatlarni yuborishini @doc(reference.emails) sahifasida koʻring.
