---
id: templates.change
title: Pakeiskite šabloną
description: Pridėkite, perkelkite, pervardykite ar pašalinkite juodraščio lapus, skyrius ir laukus, tada paskelbkite rezultatą kaip naują versiją.
slug: pakeiskite-sablona
section: sablonai-ir-pritaikymas
last_updated: 2026-11-25
---

# Pakeiskite šabloną

Pridėkite, perkelkite, pervardykite ar pašalinkite šablono lapus, skyrius ir laukus, tada paskelbkite rezultatą kaip naują versiją. Šablone esantys kontaktai rodo tą patį, ką rodė, kol jų neperkeliate, kaip paaiškina @doc(templates.versions).

Atidarykite nustatymus, pasirinkite **Šablonai**, tada šablone **Atviras**, arba **Tęsti juodraštį**, jei juodraštis jau pradėtas.

## Juodraščio pradėjimas

Paskelbtos versijos pakeisti negalima. Kūrėjas rašo **Ši versija paskelbta, todėl jos pakeisti negalima**, o jo valdikliai neprieinami.

::screenshot{label="Paprasto kontakto kūrėjas, paskelbtas kaip v1, su pranešimu, kad jo pakeisti negalima, ir mygtuku Sukurti naują versiją" src="1-settings.templateBuilder.index.webp"}

Pasirinkite **Sukurti naują versiją**. Monica parašo **Pradėtas juodraštis.** ir nukopijuoja į jį paskelbtą versiją. Paskelbta versija nepasikeičia, ir kiekvienas joje esantis kontaktas veikia kaip anksčiau. Šablonas turi daugiausiai vieną juodraštį: jei jis yra, **Tęsti juodraštį** jį atidaro.

Norėdami atsisakyti juodraščio, pasirinkite **Ištrinti juodraštį**, tada **Ištrinti**. Tai, kas paskelbta, nepasikeičia.

## Lapai

Lapas yra kontakto puslapio skirtukas.

- **Pridėti lapą** ir duokite jam vieno ar dviejų žodžių pavadinimą, pavyzdžiui, `Darbas`.
- Skiltyje **Šis lapas** pasirinkite **Pervardyti**, **Pertvarkyti**, kad perkeltumėte skirtukus į kairę ir į dešinę, arba **Pašalinti**.

Lapą galima pašalinti tik tada, kai jame nėra skyriaus, o šablonas visada išlaiko bent vieną lapą.

## Skyriai

- **Pridėti skyrių į lapą Bendra**, kur pavadinime yra skirtuko, kuriame esate, pavadinimas, prideda skyrių. Pasirinkite jo ženklą, duokite pavadinimą ir pasirinkite **Pridėti**.
- **Pervardyti** pakeičia jo antraštę šiame šablone.
- **Perkelti į** deda jį į kitą lapą.
- Vilkite jį už rankenėlės, kad pakeistumėte jo vietą lape.
- **Pašalinti** nuima jį nuo šio šablono. Pats skyrius nepaliečiamas, o kiekvienas kitas jį turintis šablonas nepasikeičia.

Skyrių gali turėti daugiau nei vienas šablonas. Kai pakeičiate lauką bendrame ar paskelbtame skyriuje, Monica skyriui suteikia naują versiją, o kiti šablonai lieka lygiai tokie, kokie buvo.

## Laukai

- **Pridėti lauką** atidaro puslapį, kuriame klausiama **Kaip tai vadinasi?** ir **Ir kokios rūšies dalykas tai yra?** Įrašykite **Etiketė**, pasirinkite tipą ir pasirinkite **Pridėti lauką**. Tipas, siūlantis pasirinkimus, taip pat klausia, iš kurio verčių sąrašo pasirinkimai imami, kaip paaiškina @doc(customise.value-lists).
- Pasirinkite lauką, kad atidarytumėte jo nustatymus: jo **Etiketė**, **Pagalbos tekstas** ir **Pavyzdinis tekstas**, taip pat ar jis **Būtina**, **Jautru** ar **Paryškinta**. Pasirinkite **Išsaugoti lauką**.
- Vilkite lauką už rankenėlės, kad perkeltumėte jį savo skyriuje.
- Norėdami ištrinti lauką, atidarykite jį ir pasirinkite **Ištrinti lauką**, tada patvirtinkite. Jis pašalinamas tik iš juodraščio. Paskelbta versija jį išsaugo.

Lauko tipas po pridėjimo nekeičiamas. Norėdami jį pakeisti, pašalinkite lauką ir pridėkite norimą.

### Laukai pasikartojančiame bloke

**Pasikartojanti grupė** turi laukus, kurių klausiama kiekvienam įrašui iš naujo, pavyzdžiui, kiekvieno augintinio prižiūrėtojo asmens ir vaidmens. Atidarykite pasikartojančią grupę ir pasirinkite **Pridėti lauką viduje**. Pasikartojanti grupė negali būti kitos pasikartojančios grupės viduje.

### Jautrūs ir paryškinti laukai

- **Jautru** paslepia reikšmę ekrane, kol ją parodote, ir praleidžia ją bendrinimo nuorodoje, nebent įtraukiate jautrius laukus. Tai ne spyna: bet kas, prisijungęs prie jūsų paskyros, gali ją parodyti.
- **Paryškinta** rodo reikšmę kontakto puslapio antraštėje, taip pat jo skyriuje.

Monica taip pat kai kuriuos laukus naudoja dublikatams aptikti, pavyzdžiui, **Paprasto kontakto** el. pašto ir telefono laukus. Šio nustatymo kūrėjuje kol kas pakeisti negalima.

## Juodraščio paskelbimas

Pasirinkite **Paskelbti šią versiją**. Monica parašo, kad versija paskelbta, ir nuo tada jos pakeisti negalima.

:::note
Kai šablonas turi kelis lapus, prieš paskelbiant kiekviename lape turi būti bent vienas skyrius. Pirma pašalinkite tuščią lapą arba pridėkite į jį skyrių.
:::

Paskelbimas nekeičia jokio kontakto. Kaip perkelti kontaktus į naują versiją, žr. @doc(templates.apply-new-version). Kad nauji kontaktai pradėtų nuo jos, pasirinkite ją kaip numatytąjį šabloną @doc(vaults.settings, "seifo nustatymuose").

## Ką šablonas aprašo

Kurdami šabloną, **Ką jis aprašo** nurodo, ar jis skirtas kontaktams, ar vienai jūsų sukurtai įrašų rūšiai, pavyzdžiui, **Gyvūnai**. Tai nusprendžia, kur šablonas siūlomas: kontaktų šablonas rodomas tik tada, kai kas nors prideda kontaktą, o gyvūnų šablonas tik tada, kai kas nors prideda gyvūną.

Šio pasirinkimo vėliau pakeisti negalima, nes kiekvienas su šablonu sukurtas įrašas tada rodytų laukus, skirtus kam nors kitam. Jei pasirinkote ne tą, sukurkite kitą šabloną ir ištrinkite šį, kol jo niekas nenaudoja.

## Šablono pervardijimas ar ištrynimas

Šablone pasirinkite **Redaguoti**, kad pakeistumėte jo **Pavadinimas** ir **Aprašymas**. Jo trumpasis pavadinimas, trumpas pavadinimas jo adrese, niekada nesikeičia, todėl senos nuorodos toliau veikia.

Norėdami ištrinti šabloną, tame pačiame ekrane pasirinkite **Ištrinti šabloną**, tada patvirtinkite. Monica atsisako, kol kuris nors kontaktas dar naudoja vieną jo versiją, ir parašo **Šablonas vis dar atvaizduoja įrašus ir lieka.** Pirma perkelkite tuos kontaktus į kitą šabloną, po vieną, kaip paaiškina @doc(contacts.change-template), arba visus iš karto iš sąrašo statistikos, kaip paaiškina @doc(templates.change-many). Ištrinto šablono trumpasis pavadinimas lieka užimtas, todėl sena nuoroda niekada negali pasiekti kažko kito.

Paskutinio kontaktų šablono ištrinti negalima, nes naujas seifas jūsų pačių kontaktą pradeda nuo jo. Ekranas tai sako vietoj mygtuko. Kai ištrinate šabloną, nuo kurio seifas pradeda savo naujus įrašus, tas seifas pereina prie **Paprastas kontaktas**, o kai jo nebėra, prie kito Monica pateikto šablono, tada prie vieno iš jūsų pačių.

Ekranuose minima galimybė šabloną išjungti, užuot jį ištrynus. Žiniatinklyje tam kol kas nėra valdiklio.

## Pateikiami šablonai

Monica pateikiami šablonai, pavyzdžiui, **Paprastas kontaktas**, **Paprastas gyvūnas** ir **Gyvūnas**, išvardyti skiltyje **Pateikiama su Monica**. Jie veikia tokie, kokie yra, o sąrašas siūlo prieš keičiant nukopijuoti vieną iš jų. Savo kopiją padarykite pagal @doc(templates.build-your-own).

## Kiti žingsniai

- @doc(templates.apply-new-version, "Perkelkite kontaktus į naują versiją").
- @doc(templates.import-export, "Bendrinkite šabloną kaip failą").
