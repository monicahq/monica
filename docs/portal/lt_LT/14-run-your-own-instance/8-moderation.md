---
id: admin.moderation
title: Peržiūrėkite prekyvietės pateikimus
description: Perskaitykite, ką kas nors pateikė prekyvietei, įleiskite tai į katalogą arba atmeskite nurodę priežastį ir sužinokite, ką gauna autorius.
slug: perziurekite-prekyvietes-pateikimus
section: paleiskite-savo-egzemplioriu
last_updated: 2026-12-05
---

# Peržiūrėkite prekyvietės pateikimus

Niekas nepasiekia jūsų egzemplioriaus prekyvietės, kol administratorius to neperskaito. Šis puslapis parodo, kur pateikimai laukia, kaip vieną priimti ar atmesti ir ką gauna autorius.

*Egzemplioriaus administratoriams.*

@doc(marketplace.overview, "Prekyvietė") yra viešas šablonų ir skyrių katalogas, kuriuos žmonės sukūrė ir siūlo visiems kitiems egzemplioriaus naudotojams.

## Eilė kol kas tuščia

Žmonės kol kas nieko pateikti negali. Ekrane, kuriame kas nors bendrina šabloną, parašyta **Skelbimo rašymas dar neatidarytas**, ir joks egzemplioriaus nustatymas jo neatidaro anksčiau. Kol skelbimų pateikimas nebus sukurtas, **Prekyvietės peržiūra** rodo **Niekas nelaukia**, o viskas toliau aprašo, ką darysite, kai pateikimai pasirodys.

Patį katalogą sulaiko vėliavėlė `marketplace`. @doc(admin.flags) paaiškina, kaip įjungiama vėliavėlė.

## Kur laukia pateikimai

Administravimo erdvėje, skiltyje **Tvarkytinos**, pasirinkite **Prekyvietės peržiūra**. **Apžvalga** taip pat sako, kiek pateikimų laukia, su nuoroda **Atidaryti peržiūrą**.

Sąraše yra kiekviena versija, laukianti sprendimo, seniausios pirmiausia. Kiekvienas autorius siunčia skelbimo versiją, todėl skelbimas, kuris jau yra kataloge, čia sugrįžta, kai tik jo autorius atsiunčia naują versiją. Eilutėje nurodytas skelbimo pavadinimas, jo autorius, kategorija, versijos numeris, išsiuntimo diena ir kiek laiko ji laukia.

## Perskaitykite pateikimą

::::steps
:::step title="Atidarykite pateikimą"
Jo eilutėje pasirinkite **Perskaityti**. Ekrano viršuje pakartojami autorius, kategorija, versija ir pateikimo diena.
:::

:::step title="Perskaitykite, ką sako autorius"
Skiltyje **Ką sako autorius** yra **Suvestinė** ir **Aprašymas**, kuriuos žmonės skaitys kataloge. Kai autorius paaiškino naujinimą, **Kas pasikeitė šioje versijoje** jį parodo.
:::

:::step title="Perskaitykite, ką žmonės įdiegs"
**Ką žmonės įdiegs** rodo struktūrą, kurią ši versija nukopijuoja į paskyrą, būtent tokią, kokia buvo pateikta. Ji rodoma kaip struktūrizuotas tekstas (JSON), o ne šablono peržiūra. Patikrinkite, ar ji atitinka aprašymą ir ar jokiame lauke nėra to, kas neturėtų būti vieša.
:::

:::step title="Nuspręskite"
Skiltyje **Jūsų sprendimas** yra du toliau aprašyti pasirinkimai.
:::
::::

:::warning
Sprendimas galutinis. Kai versija priimta ar atmesta, ekranas tik sako, kas nusprendė, o administravimo erdvėje nėra būdo to atšaukti.
:::

## Įleiskite į katalogą

Pasirinkite **Įleisti į katalogą**. Monica patvirtina žinute **Jis yra kataloge.**

- Versija nuo tos akimirkos tampa ta, kurią žmonės diegia iš katalogo.
- Niekas, turintis ankstesnę versiją, nepersikelia. Jau įdiegta kopija lieka tiksliai tokia, kokia buvo.
- Autorius gauna laišką, kurio pavadinimas yra skelbimo pavadinimas, po kurio eina **yra prekyvietėje**. Jame nurodyta patvirtinta versija ir yra mygtukas **Pamatyti prekyvietėje**.

## Atmeskite

Laukelyje **Kodėl tai atmetama** parašykite priežastį, tada pasirinkite **Atmesti šią versiją**. Priežastis privaloma, o autorius ją skaito pažodžiui, todėl rašykite tai, ką jam reikėtų ištaisyti.

Pavyzdžiui, Ross Geller pateikia šablono, pavadinto Muziejaus kolegos, 2 versiją, ir vienas laukas prašo namų adreso, kurio aprašymas niekur nemini. Galėtumėte parašyti: „Laukas Namų adresas aprašyme nepaminėtas. Pašalinkite jį arba paaiškinkite, kam jis skirtas, tada atsiųskite naują versiją.“

- Versija lieka už katalogo ribų.
- Kai ankstesnė to paties skelbimo versija jau yra kataloge, ta ankstesnė versija ten lieka, ir žmonės toliau ją diegia.
- Autorius gauna laišką, kuriame sakoma, kad versija nepriimta, ir parodoma jūsų priežastis. Jame taip pat sakoma, kad nieko, ką jis sukūrė, neliesta ir nieko iš jo paskyros nepašalinta.

Į atmetimą autorius atsako pateikdamas naują versiją, kuri grįžta į šią eilę.

## Kas išsaugoma

Abu sprendimai įrašomi į **Administratorių žurnalas** su jūsų vardu, versijos numeriu ir skelbimo pavadinimu. Skelbimas taip pat išsaugo nusprendusio administratoriaus vardą, kurį mato kitas administratorius, atidaręs jau nuspręstą versiją.

## Kiti žingsniai

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
