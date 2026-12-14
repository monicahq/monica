---
id: customise.possession-maintenance
title: Užrašykite ant turto objekto atliktus darbus
description: Užrašykite ant turto objekto atliktus darbus, po vieną įrašą kiekvienam darbui, ir pažiūrėkite, kada reikės kito.
slug: uzrasykite-ant-turto-objekto-atliktus-darbus
section: sablonai-ir-pritaikymas
last_updated: 2026-11-20
---

# Užrašykite ant turto objekto atliktus darbus

Priežiūros įrašas nurodo, kokie darbai buvo atlikti ant vieno iš jūsų @doc(customise.possessions, "turto objektų"), kas juos atliko ir kada reikėtų juos atlikti iš naujo. Kiekvienas įrašas yra vienas darbas su vienu daiktu: apžiūra, valymas, remontas, restauravimas. Įrašų sąrašas yra istorija, kaip apie turto objektą buvo rūpinamasi.

Rachel Green pas laikrodininką sutvarko močiutės laikrodį 2026 m. kovo 12 d. už 40 $. Jis buvo atiduotas **Nusidėvėjęs**, o grįžo **Kaip naujas**, ir laikrodininkas prašo atnešti jį dar kartą po metų. Rachel prideda vieną priežiūros įrašą šiam darbui. Kai kitais metais laikrodis vėl keliaus pas laikrodininką, ji prideda dar vieną.

Atidarykite turto objektą ir jo skilčių sąraše pasirinkite **Priežiūra**, tarp **Kilmė** ir **Paskolinimai**. Šalia esantis skaičius nurodo, kiek įrašų jame yra.

## Ką laiko įrašas

- **Tipas**: kokio pobūdžio buvo darbas. Pasirinkite vieną iš **Apžiūra**, **Valymas**, **Techninė priežiūra**, **Remontas**, **Restauravimas**, **Dalies keitimas**, **Konservavimas** arba **Kita**. Kiekvienas tipas sąraše turi savo spalvą.
- **Pavadinimas**: kas buvo padaryta, keliais žodžiais, pavyzdžiui, `Metinė priežiūra` arba `Naujas dirželis`.
- **Atliko**: asmuo arba dirbtuvė, atlikusi darbą, įrašyta tekstu.
- **Atlikta**: diena, kai darbas buvo atliktas. Ji negali būti ateityje.
- **Išlaidos** ir **Valiuta**: kiek darbas kainavo. Išlaidoms reikia valiutos, ir jos negali būti mažesnės už nulį.
- **Būklė prieš** ir **Būklė po**: būklė, kurioje turto objektas buvo prieš darbą ir po jo. Kartu jos parodo, ką darbas pakeitė.
- **Kitas terminas**: diena, kai darbą reikėtų atlikti iš naujo. Ji negali būti ankstesnė už dieną, kai darbas buvo atliktas.
- **Aprašymas**: kas buvo rasta ir kas padaryta, tiek smulkiai, kiek norite.

Būklės yra jūsų paskyros, išvardytos jūsų nustatyta tvarka skiltyje @doc(customise.possession-conditions, "Turto būklės"). Pervadinkite ten būklę, ir kiekvienas įrašas rodys naują pavadinimą. Ištrinkite vieną, ir įrašuose, kurie ją nurodė, toje pusėje bus rašoma **Neužrašyta**.

Išlaidos saugomos tik įraše. Jos neįtraukiamos į turto objekto @doc(customise.possession-transactions, "sandorius"), nei į jo deklaruotą vertę ir niekada nekonvertuojamos į kitą valiutą. Jei norite, kad pinigai atsirastų kartu su sandoriais, užrašykite ir sandorį.

## Pridėkite įrašą

::::steps
:::step title="Atidarykite formą"
Skiltyje **Priežiūra** pasirinkite **Priežiūros įrašas**. Virš sąrašo atsidaro forma **Naujas priežiūros įrašas**.

::screenshot{label="Sužadėtuvių žiedo priežiūros puslapis: matyti mygtukas Priežiūros įrašas ir išvardytas valymas bei kaištelių patikra" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Nurodykite, kas buvo padaryta"
Pasirinkite **Tipas**, įrašykite **Pavadinimas** ir įveskite dieną, kada jis buvo **Atlikta**.
:::

:::step title="Pridėkite turimą informaciją"
Jei žinote, užpildykite **Atliko**, **Išlaidos** ir jų **Valiuta**, **Būklė prieš** ir **Būklė po**, dieną, kada darbą reikia atlikti iš naujo (**Kitas terminas**), ir **Aprašymas**.

::screenshot{label="Priežiūros įrašo forma, užpildyta sužadėtuvių žiedo valymo ir kaištelių patikros duomenimis: išlaidos, būklės ir kito termino data" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Išsaugokite jį"
Pasirinkite **Pridėti įrašą**. Įrašas prisideda prie sąrašo, o šalia **Priežiūra** esantis skaičius atsinaujina.
:::
::::

Tipas, pavadinimas ir atlikimo diena yra privalomi. Visa kita galima palikti tuščia ir pridėti vėliau.

## Perskaitykite sąrašą

Pirmas eina naujausias darbas. Kai du darbai atlikti tą pačią dieną, pirma rodomas tas, kurį pridėjote vėliau.

Kiekvienas įrašas nurodo savo tipą, pavadinimą, išlaidas (arba **Be išlaidų**), kas atliko, atlikimo dieną, būklę prieš ir po (pavyzdžiui, **Nusidėvėjęs → Kaip naujas**), dieną, kada kitas terminas (arba **Nesuplanuota**), ir aprašymą.

## Kai darbas pradelstas

Naujausias įrašas turi ženklą **Pradelsta**, kai jo kito termino data praėjo. Šiandienos kito termino data nėra pradelsta iki rytojaus.

Pradelstas gali būti tik naujausias įrašas. Vėlesnis darbas pakeičia ankstesnio tvarkaraštį: jei laikrodį reikėjo sutvarkyti vasarį, o Rachel jį sutvarkė kovą, vasario data nebesvarbi ir skaičiuojama tik kovą nustatyta data.

## Ištaisykite arba ištrinkite

Kiekvienas darbas yra atskiras įrašas. Kai darbas atliekamas iš naujo, pridėkite naują įrašą, o ne redaguokite seną, kad istorija liktų išsami.

Kad ištaisytumėte klaidą, prie įrašo pasirinkite **Redaguoti**. Atsidaro užpildyta forma **Redaguoti priežiūros įrašą**. Pakeiskite, ką reikia, ir pasirinkite **Išsaugoti pakeitimus**. Sąrašo tvarka ir ženklas **Pradelsta** pasikeičia pagal pakeitimą.

:::warning
Ištrynimo atšaukti negalima, o priežiūros istorija netenka to darbo.
:::

Pasirinkite **Ištrinti**, perskaitykite įspėjimą, tada dar kartą pasirinkite **Ištrinti** arba **Pasilikti**, kad paliktumėte viską kaip buvo. Ištrynus turto objektą, kartu ištrinami ir jo priežiūros įrašai.

## Ko dar nėra

Dokumentų, pavyzdžiui, sąskaitos ar dirbtuvės pažymėjimo, prie priežiūros įrašo kol kas pridėti negalima. Kol kas svarbiausią iš jų informaciją įrašykite apraše.

## Per API arba asistentą

Priežiūros įrašus taip pat galima išvardyti, pridėti, keisti ir ištrinti per [API žinyną](/docs/api) bei per asistentą, prijungtą taip, kaip paaiškinta [MCP vadove](/docs/mcp).
