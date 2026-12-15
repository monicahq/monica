---
id: reference.field-types
title: Maydon turlari
description: Shablon oʻz ichiga olishi mumkin boʻlgan har bir maydon turini, qisqa matndan elektron pochta va telefon raqamigacha, va har biri nimani saqlashini koʻring.
slug: maydon-turlari
section: malumotnoma
last_updated: 2026-12-05
---

# Maydon turlari

Shablonga qoʻshish mumkin boʻlgan har bir maydon turi, quruvchi koʻrsatadigan nom bilan. @doc(templates.change) birini qanday qoʻshishni tushuntiradi.

## Javob saqlaydigan maydonlar

| Turi | Nimani saqlaydi | Izohlar |
| --- | --- | --- |
| **Qisqa matn** | Siz belgilagan uzunlikkacha bir qator matn | |
| **Uzun matn** | Xatboshi kerak boʻlgan har qanday narsa uchun bir necha qator | |
| **Son** | Oʻz eng kichik, eng katta qiymati va kasr xonalari bilan son | |
| **Davomiylik** | Daqiqalarda yoziladigan va haftalar, kunlar, soatlar va daqiqalarda koʻrsatiladigan vaqt oraligʻi | Bir daqiqadan bir yilgacha. Qaytib keladigan narsa, masalan, har uch oyda bir tashrif, eslatma hisoblanadi |
| **Ha yoki yoʻq** | Bitta belgilash katagi | |
| **URL** | Veb-manzil | Saqlashdan oldin tekshiriladi |
| **Elektron pochta** | Elektron pochta manzili va u nima uchun, masalan, **Uy** yoki **Ish** | Saqlashdan oldin tekshiriladi. Takrorlarni topish uchun kimnidir aniqlashi mumkin |
| **Telefon** | Yozilganidek saqlanadigan telefon raqami va u nima uchun | Takrorlarni topish uchun kimnidir aniqlashi mumkin |
| **Manzil** | Koʻcha, shahar, pochta indeksi va mamlakat bir blokda va u nima uchun | |
| **Ochiladigan roʻyxat** | Yopiq menyuda qiymatlar roʻyxatidan bitta variant | Qiymatlar roʻyxati kerak |
| **Radio tugmalar** | Qiymatlar roʻyxatidan bitta variant, hammasi bir vaqtda koʻrinadi | Qiymatlar roʻyxati kerak. Beshtadan kam variantda yaxshi |
| **Koʻp tanlovli** | Bir xil qiymatlar roʻyxatidan bir nechta variant | Qiymatlar roʻyxati kerak |
| **Sana** | Aniq kun | Eslatmani boshqarishi mumkin |
| **Qaytariladigan sana** | Har yili qaytib keladigan kun, masalan, tugʻilgan kun | Yil nomaʼlum boʻlishi mumkin. Eslatmani boshqarishi mumkin |
| **Yozuv munosabati** | Boshqa yozuvga ishora, masalan, uy hayvonining qarovchisi | U qanday yozuvga ishora qilishi mumkinligini oʻzingiz tanlaysiz |
| **Fayl** | Qabul qiladigan fayl turlari bilan cheklangan har qanday yuklash | Saqlash joyiga hisoblanadi |
| **Rasm** | Yozuvda rasm sifatida koʻrsatiladigan yuklash. Monica nusxangizni boshqaradigan kishi oʻlcham belgilamagan boʻlsa, yuklanganidek saqlanadi: bundan kattaroq JPEG, PNG yoki WebP surat shu oʻlchamgacha kichraytiriladi va EXIF maʼlumotlarisiz WebP sifatida saqlanadi | Saqlash joyiga hisoblanadi |
| **Profil surati** | Yozuv tepasida koʻrsatiladigan yagona surat | Saqlash joyiga hisoblanadi |

## Guruhlaydigan yoki joylashtiradigan maydonlar

| Turi | Nima qiladi |
| --- | --- |
| **Takrorlagich** | Qayta-qayta toʻldiriladigan maydonlar guruhi, masalan, bir nechta elektron pochta yoki bir nechta qarovchi. Takrorlagich boshqa takrorlagich ichida boʻlishi mumkin emas |
| **Sarlavha** | Boʻlim ichidagi nom |
| **Ajratgich** | Ikki maydonlar guruhi orasidagi chiziq |
| **Yordam matni** | Boʻlimni toʻldiradigan kishiga eslatma |

## Har bir maydonda bor variantlar

- **Majburiy**: boʻlimni usiz saqlab boʻlmaydi.
- **Maxfiy**: siz koʻrsatmaguningizcha ekranda yashirin turadi va qoʻshmasangiz ulashish havolalaridan chiqarib qoldiriladi. @doc(concepts.privacy) sahifasiga qarang.
- **Ajratib koʻrsatilgan**: yozuvning sarlavhasida va oʻz boʻlimida koʻrsatiladi.
- **Yordam matni** va **Oʻrin belgisi**: uni toʻldiradigan kishiga koʻrsatiladigan yoʻl-yoʻriq.

Maydon turi qoʻshilgandan keyin oʻzgarmaydi. Uni oʻzgartirish uchun maydonni olib tashlang va boshqasini qoʻshing.

## Hali mavjud emas

Quruvchi **Keyinroq** deb belgilangan, hali tanlab boʻlmaydigan turlarni ham koʻrsatadi: **Erkin teglar**, **Aniqlashtirilgan munosabat**, **Pul**, **Toʻliq ism**, **Baho**, **Boy matn**, **Rang**, **Geografik joylashuv** va **Hisoblangan qiymat**.
