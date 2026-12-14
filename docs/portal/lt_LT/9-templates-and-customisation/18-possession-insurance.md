---
id: customise.possession-insurance
title: Užrašykite, kaip apdraustas turto objektas
description: Užrašykite, kas apdraudžia turto objektą, kokia suma ir iki kada, po vieną įrašą kiekvienam poliso laikotarpiui.
slug: uzrasykite-kaip-apdraustas-turto-objektas
section: sablonai-ir-pritaikymas
last_updated: 2026-11-20
---

# Užrašykite, kaip apdraustas turto objektas

Draudimo įrašas nurodo, kas apdraudžia vieną iš jūsų @doc(customise.possessions, "turto objektų"), kokia suma ir iki kada. Kiekvienas įrašas apima vieną poliso laikotarpį, todėl įrašų sąrašas yra turto objekto draudimo apsaugos istorija.

Monica Geller savo močiutės žiedą apdraudžia pagal namų draudimą 1 900 $ suma, nurodytu atskirai, iki 2027 m. sausio 1 d. Kai polisas atnaujinamas nauja verte, ji prideda naują įrašą, o senąjį pažymi kaip pasibaigusį.

Atidarykite turto objektą ir jo skilčių sąraše pasirinkite **Draudimas**, tiesiai po **Sandoriai**. Šalia esantis skaičius nurodo, kiek įrašų jame yra.

## Kodėl tai svarbu

Skilties viršuje parodoma draudimo apsauga:

- **Dabartinis draudimas**: aktyvaus įrašo draudimo suma, draudikas ir ar turto objektas nurodytas atskirai, ar patenka į bendrą namų turinį.
- **Dabartinė numatoma vertė**: naujausias turto objekto @doc(customise.possession-valuations, "vertinimas") arba jo deklaruota vertė, kol vertinimo nėra, ir kaip ji palyginama su draudimo suma.
- **Kitas atnaujinimas**: diena, kai aktyvus įrašas baigiasi arba atnaujinamas, ir kiek liko iki jos.

Kai turto objektas apdraustas mažesne nei ta vertė suma, įspėjimas nurodo, kiek mažesne, ir pasiūlo paprašyti draudiko atnaujinti draudimo sumą prieš atnaujinimą. Abi vertės lyginamos tik tada, kai jos ta pačia valiuta. Niekas niekada nekonvertuojama.

Turto objekto **Apžvalga** eilutę **Apdraustas** paima iš to paties įrašo.

## Pridėkite įrašą

::::steps
:::step title="Atidarykite formą"
Skiltyje **Draudimas** pasirinkite **Pridėti draudimo įrašą**.

::screenshot{label="Sužadėtuvių žiedo draudimo puslapis: matyti mygtukas Pridėti draudimo įrašą ir išvardytas Chubb polisas" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Nurodykite draudiką ir būseną"
Įrašykite **Draudikas** ir pasirinkite **Būsena**: aktyvus, laukiamas, pasibaigęs arba atšauktas. Būsena yra ta, kurią pasirenkate; ji nesikeičia pati, kai praeina pabaigos data.
:::

:::step title="Įveskite sumą ir datas"
Užpildykite **Draudimo suma** ir jos **Valiuta** bei **Išskaita**, jei ji yra. Pridėkite dieną, kada laikotarpis **Prasideda**, ir dieną, kada jis **Baigiasi arba atnaujinamas**, arba palikite pabaigą tuščią polisui be pabaigos datos.

::screenshot{label="Draudimo įrašo forma, užpildyta sužadėtuvių žiedo Chubb poliso duomenimis: draudimo suma, valiuta, išskaita ir pradžios data" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Išsaugokite jį"
Pažymėkite **Polise nurodytas atskirai**, kai polisas įvardija šį turto objektą. Jei norite, pridėkite poliso numerį, ką jis apima, kam skambinti draudiko įmonėje arba pastabą, tada pasirinkite **Pridėti įrašą**.
:::
::::

Draudikas, būsena ir draudimo suma su valiuta yra privalomi.

## Perskaitykite sąrašą

Pirma eina aktyvūs įrašai, po jų laukiami, pasibaigę ir atšaukti, o kiekvienoje grupėje pirmas yra vėliausiai prasidėjęs. Kiekvienas įrašas nurodo savo draudiką ir būseną, ką jis apima, draudimo sumą, poliso numerį, laikotarpį, išskaitą, ar nurodytas atskirai, kam skambinti, pastabą ir kada buvo pridėtas ir paskutinį kartą pakeistas.

## Ištaisykite arba ištrinkite

Kai polisas atnaujinamas nauja draudimo suma arba keičiate draudiką, pridėkite naują įrašą, o ne redaguokite seną. Pasirinkite **Redaguoti**, kad ištaisytumėte įrašo klaidą, pakeiskite, ką reikia, ir pasirinkite **Išsaugoti pakeitimus**. Kiti įrašai nepaliečiami.

:::warning
Ištrynimo atšaukti negalima, o apsaugos istorija netenka to poliso laikotarpio.
:::

Pasirinkite **Ištrinti**, perskaitykite įspėjimą, tada dar kartą pasirinkite **Ištrinti** arba **Pasilikti**, kad paliktumėte viską kaip buvo. Ištrynus turto objektą, kartu ištrinami ir jo draudimo įrašai.

## Per API arba asistentą

Draudimo įrašus taip pat galima išvardyti, pridėti, keisti ir ištrinti per [API žinyną](/docs/api) bei per asistentą, prijungtą taip, kaip paaiškinta [MCP vadove](/docs/mcp).
