---
id: reminders.how-they-work
title: Kaip priminimai jus pasiekia
description: Sužinokite, kada priminimas išsiunčiamas, kodėl jis turi savo laiko juostą ir kas gali jį sulaikyti.
slug: kaip-priminimai-jus-pasiekia
section: priminimai-ir-pranesimai
last_updated: 2026-09-29
---

# Kaip priminimai jus pasiekia

Kada tiksliai jums pranešama, kokiu kanalu ir kas gali sulaikyti priminimą.

## Priminimas ir jo datos

Priminimas yra taisyklė: „Chandler gimtadienis, kasmet balandžio 8 d., 9:00 Niujorko laiku“. Kiekviena diena, į kurią patenka taisyklė, yra atskira data, į kurią atsakote atskirai. Pasikartojantis priminimas turi daug datų, o vieną kartą įvykstantis turi vieną.

Monica nesaugo visų būsimų datų iš karto. Kiekvieną naktį ji suplanuoja datas, patenkančias į ateinančius mėnesius, pagal numatytuosius nustatymus 90 dienų, ir laikui bėgant prideda daugiau. Todėl seifo **Priminimai** rodo artimiausius kelis mėnesius, o ne artimiausius dešimt metų.

Kai pakeičiate priminimo grafiką, Monica atšaukia suplanuotas datas ir pagal naują taisyklę suplanuoja naujas. Datos, į kurias jau atsakėte, lieka tokios, kokios buvo.

## Pačią dieną

Data laikoma atėjusia, kai ateina jos vietos laikas, paties priminimo laiko juostoje. Kas kelias minutes Monica išsiunčia viską, kam atėjo laikas, vieną kartą kiekvienu jūsų įjungtu kanalu. Todėl priminimas 9:00 ateina 9:00 arba po kelių minučių.

Nieko nesiunčiama prieš tą dieną. Monica niekada neperspėja likus savaitei iki gimtadienio: jei norite laiko nusipirkti dovaną, pridėkite antrą priminimą savaite anksčiau.

## Kodėl priminimas turi savo laiko juostą

Kiekvienas priminimas nustatomas laiko juostoje, kurią pasirinkote jį pridėdami, ir joje lieka. Jei persikeliate iš Niujorko į Londoną, Chandler gimtadienio priminimas vis tiek ateina 9:00 Niujorko laiku, tai yra 14:00 Londone. Monica taip daro, kad su vieta susieta data neslinktų dėl to, kad keliavote ar pakeitėte nustatymą. Redaguokite priminimą, kad suteiktumėte jam kitą juostą.

## Kai kanalas sugenda

Jei kanalas pranešimo nepriima, Monica bando dar kartą, pagal numatytuosius nustatymus iš viso iki trijų bandymų. Jei kelis kartus iš eilės, pagal numatytuosius nustatymus penkis, tuo kanalu nieko nepavyksta išsiųsti, Monica kanalą išjungia ir atsiunčia jums el. laišką su tema **Telegram išjungtas** arba su to kanalo, kuris sugedo, pavadinimu, ir nurodo, ką gavo atgal. Nieko neprarandama: sutvarkykite nustatymus, vėl įjunkite kanalą, ir jis vėl perduos pranešimus. @doc(notifications.channels) parodo kur.

Šiame puslapyje nurodyti skaičiai yra numatytieji. Tas, kas valdo jūsų naudojamą Monica, gali juos pakeisti.

## Tylos valandos ir dienos suvestinė

Monica gali sulaikyti pranešimus tylos valandomis, pavyzdžiui, naktį, ir išsiųsti juos, kai tos valandos baigiasi. Ji taip pat gali sujungti dienos pranešimus į vieną suvestinę, išsiunčiamą jūsų pasirinktą valandą, užuot siuntusi po vieną žinutę.

Abu nustatomi per [API](/docs/api). Programoje kol kas nėra ekrano, kuris juos keistų.

## Kas sustabdo priminimą

- **Atsakote į datą.** Viskas, kas dar laukė išsiuntimo dėl tos datos, atmetama. @doc(reminders.answer) paaiškina atsakymus.
- **Ištrinate priminimą.** Daugiau nieko nesiunčiama.
- **Kontaktas ištrintas.** Jo priminimai sustoja kartu su juo.
- **Dingsta data, kurią jis skaitė.** Gimtadienio priminimas sustoja, kai gimtadienis išvalomas, o naują galima sukurti vėl įrašius datą. Jis taip pat sustoja, kai laukas išimamas iš kontakto šablono, ir vėl pats pradeda veikti, kai laukas sugrįžta.
- **Neįjungtas joks kanalas.** Monica toliau užrašo jūsų priminimus, o jūs juos matote tik atidarę programą.

## Kiti žingsniai

- @doc(notifications.channels, "Pasirinkite, kaip gaunate pranešimus").
- @doc(reminders.create, "Nustatykite priminimą").
