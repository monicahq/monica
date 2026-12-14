---
id: customise.possession-provenance
title: Užrašykite, iš kur kilęs turto objektas
description: Užrašykite, kur turto objektas buvo pagamintas, kas jį turėjo ar laikė ir kas tai įrodo, tokia tvarka, kokia viskas vyko.
slug: uzrasykite-is-kur-kiles-turto-objektas
section: sablonai-ir-pritaikymas
last_updated: 2026-11-20
---

# Užrašykite, iš kur kilęs turto objektas

Vieno iš jūsų @doc(customise.possessions, "turto objektų") kilmė yra jo istorija: kur jis buvo pagamintas, kas jį turėjo, kas jį kurį laiką laikė ir kas tai įrodo. Kiekviena tos istorijos akimirka yra įvykis, o įvykiai skaitomi tokia tvarka, kokia vyko.

Monica Geller saugo močiutės žiedą. Jis buvo pagamintas Niujorke apie 1940 m., močiutė paliko jį jos mamai 1985 m., o mama padovanojo jai vestuvėms 2001 m. 2026 m. juvelyras jį patvirtino. Tai keturi įvykiai: kilmė, paveldėjimas, dovana ir autentiškumo patvirtinimas.

Atidarykite turto objektą ir jo skilčių sąraše pasirinkite **Kilmė**. Šalia esantis skaičius nurodo, kiek įvykių jame yra.

## Kas čia priklauso, o kas ne

Kilmė užrašo, kas laikė turto objektą ir iš ko tai žinoma. Joje nėra pinigų. Kai akimirka kainavo, pavyzdžiui, pirkimas, užrašykite kainą kaip @doc(customise.possession-transactions, "sandorį") ir susiekite su juo įvykį. Tada įvykis rodo sandorio sumą, ir kaina niekada neįvedama du kartus.

Įvykiu pažymėkite viską, kas pasakoja istoriją: kilmę, pirkimą, dovaną, paveldėjimą, pardavimą, buvimą pas ką nors kitą, praradimą ir radimą, pažymėjimą, parodą, paminėjimą kataloge.

## Perskaitykite istoriją

Skilties viršuje įvykiai apibendrinami:

- **Kilmė**: kur turto objektas buvo pagamintas, paimta iš jo kilmės įvykio, su data ir ar ji patvirtinta.
- **Nuosavybės grandinė**: kiek savininkų žinoma, įvardytų eilės tvarka. Jie imami iš nuosavybės įvykių lauko **Kam**.
- **Patvirtinta**: kiek įvykių paremti įrašu ir kiek remiasi vien atmintimi.

Toliau eina įvykiai, seniausias pirmas. Įvykis su nežinoma data eina paskutinis. Kiekvienas nurodo savo datą, tipą, ar patvirtintas, pavadinimą, nuo ko ir kam perėjo ir kur, o jei yra, ir aprašą, nuorodos numerį bei šaltinio nuorodą. Susietas įvykis taip pat rodo savo sandorį ir kiek jis kainavo; pasirinkite jį, kad atidarytumėte **Sandoriai**.

Virš sąrašo pasirinkite **Visi įvykiai**, **Nuosavybė**, **Saugojimas** arba **Autentiškumas**, kad matytumėte po vieną rūšį.

## Pridėkite įvykį

::::steps
:::step title="Atidarykite formą"
Skiltyje **Kilmė** pasirinkite **Pridėti įvykį**.

::screenshot{label="Sužadėtuvių žiedo kilmės puslapis: matyti mygtukas Pridėti įvykį ir trys išvardyti įvykiai" src="1-possessions.provenance.index.webp"}
:::

:::step title="Nurodykite, kas įvyko"
Pasirinkite **Tipas**, tada, jei norite, įrašykite **Pavadinimas**. Palikus tuščią, įvykis gauna savo tipo pavadinimą.
:::

:::step title="Nurodykite, kada, kiek tiksliai žinote"
Pasirinkite **Datos tikslumas**: tiksli data, mėnuo ir metai, metai, apie metus arba nežinoma. Datos laukas pasikeičia atitinkamai, o apie metus nurodytas įvykis rodomas kaip „Apie 1940“.

::screenshot{label="Kilmės įvykio forma, užpildyta sužadėtuvių žiedo kilme: pagamintas rankomis Niujorke apie 2000 metus" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Nurodykite, kas ir kur"
Užpildykite **Iš**, **Kam** ir **Vieta**, aprašą, kas įvyko ir kaip tai žinoma, nuorodos numerį ir šaltinio nuorodą.
:::

:::step title="Susiekite ir išsaugokite"
Pasirinkite **Susietas sandoris**, kai akimirka kainavo, pažymėkite **Šis įvykis patvirtintas**, kai jį patvirtina dokumentas, įrašas ar ekspertas, tada pasirinkite **Pridėti įvykį**.
:::
::::

Privalomas tik tipas ir datos tikslumas. Vien šeimos atmintis lieka nepatvirtinta: pažymėkite langelį, kai tai paremia įrašas.

## Pakeiskite arba ištrinkite įvykį

Prie įvykio pasirinkite **Redaguoti**, kad jį ištaisytumėte. Pasikeitus datai, jis persikelia į naują vietą sąraše.

Pasirinkite **Ištrinti**, kad pašalintumėte per klaidą užrašytą įvykį. Sandoris, su kuriuo jis susietas, lieka skiltyje **Sandoriai**.

:::warning
Įvykio ištrynimo atšaukti negalima.
:::

Dar kartą pasirinkite **Ištrinti**, kad patvirtintumėte, arba **Pasilikti**, kad paliktumėte viską kaip buvo. Ištrynus sandorį, su juo susieti įvykiai lieka be nuorodos. Ištrynus turto objektą, kartu ištrinami ir jo įvykiai.

## Per API arba asistentą

Įvykius taip pat galima išvardyti, užrašyti, keisti ir ištrinti per [API žinyną](/docs/api) bei per asistentą, prijungtą taip, kaip paaiškinta [MCP vadove](/docs/mcp).
