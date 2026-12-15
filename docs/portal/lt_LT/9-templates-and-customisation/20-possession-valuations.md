---
id: customise.possession-valuations
title: Užrašykite, kiek vertas turto objektas
description: Užrašykite turto objekto vertės įvertinimus, kiekvieną su savo data, ir pažiūrėkite, kaip jo vertė keitėsi per metus.
slug: uzrasykite-kiek-vertas-turto-objektas
section: sablonai-ir-pritaikymas
last_updated: 2026-11-20
---

# Užrašykite, kiek vertas turto objektas

Vertinimas nurodo, kiek vienas iš jūsų @doc(customise.possessions, "turto objektų") buvo vertas tam tikrą dieną ir iš kur ta suma: jūsų paties įvertinimas, ekspertizė, draudimo deklaracija, aukciono rezultatas, panašaus skelbimo kaina ar jums pateiktas pasiūlymas. Pagal datą naujausias vertinimas yra tai, kiek turto objektas vertas dabar.

Monica Geller 2019 m. įvertino močiutės žiedą 1 500 $ pagal panašių žiedų skelbimus. 2026 m. kovą juvelyras jį įvertino 2 100 $. Ji užrašo abu, ir ekspertizė tampa dabartine žiedo verte.

Atidarykite turto objektą ir jo skilčių sąraše pasirinkite **Vertinimai**. Šalia esantis skaičius nurodo, kiek vertinimų jame yra.

## Kodėl vertinimai niekada nekeičiami

Kiekvienas vertinimas saugomas tiksliai taip, kaip jį užrašėte, todėl sąrašas parodo, kaip vertė keitėsi per metus. Kad ištaisytumėte sumą, užrašykite naują vertinimą, o ne keiskite seną. Vertinimas, datuotas prieš dabartinį, patenka į istoriją, o dabartinė vertė lieka kaip buvo.

Naudokite vertinimą, kai tik kas nors įvardija turto objekto sumą. **Deklaruota vertė**, kurią nurodote pridėdami turto objektą, yra tai, kiek kainuotų jį pakeisti; kai turto objektas turi vertinimą, vertinimas užima jos vietą visur, kur rodoma dabartinė vertė.

## Perskaitykite, kiek jis vertas

Skilties viršuje parodoma vertė:

- **Dabartinė vertė**: naujausio vertinimo suma su jo tipu ir data.
- **Pokytis, palyginti su ankstesniu vertinimu**: kiek ji pakilo ar nukrito nuo prieš tai buvusio vertinimo.
- **Apdrausta**: ką apima jo aktyvus @doc(customise.possession-insurance, "draudimo įrašas"). Kai ši suma mažesnė už dabartinę vertę, nurodoma, kiek mažesnė.

Dvi sumos lyginamos tik tada, kai jos ta pačia valiuta. Niekas niekada nekonvertuojama.

Turto objekto **Apžvalga** rodo tą pačią dabartinę vertę, iš kur ji kilusi ir kaip pasikeitė, su nuoroda užrašyti naują. Skiltis **Draudimas** taip pat palygina su ja draudimo sumą.

## Užrašykite vertinimą

::::steps
:::step title="Atidarykite formą"
Skiltyje **Vertinimai** pasirinkite **Užrašyti vertinimą**. Taip pat galite pasirinkti **Užrašyti vertinimą** meniu šalia **Redaguoti**, turto objekto viršuje.

::screenshot{label="Sužadėtuvių žiedo vertinimų puslapis: matyti mygtukas Užrašyti vertinimą ir trijų vertinimų istorija" src="1-possessions.valuations.index.webp"}
:::

:::step title="Nurodykite, iš kur suma"
Pasirinkite **Tipas**, **Data**, kuriai suma galioja, ir **Patikimumas**, jei žinote, kiek ji tikra: tikra, tikėtina ar neaišku.
:::

:::step title="Įveskite sumą"
Užpildykite **Suma** ir jos **Valiuta**. Po jomis esanti eilutė nurodo, ką vertinimas keičia: ar jis tampa dabartine verte ir kiek ją pakeičia.
:::

:::step title="Išsaugokite jį"
Jei norite, pridėkite, kas nurodė sumą, kaip, nuorodos numerį, nuorodą, kur galima patikrinti, pastabą arba pažymėjimą ar skelbimą, tada pasirinkite **Pridėti vertinimą**.
:::
::::

Tipas, data, suma ir jos valiuta yra privalomi.

## Perskaitykite istoriją

Vertinimai išvardyti pradedant naujausiu, o tas, kuris nusako dabartinę vertę, pažymėtas **Dabartinė vertė**. Kiekvienas nurodo savo tipą, datą, kas jį nurodė, sumą ir kaip ji pasikeitė nuo prieš tai buvusios, tada patikimumą, metodą, nuorodos numerį, šaltinio nuorodą, pastabą ir prie jo pridėtus dokumentus.

## Ištrinkite vieną

Ištrinkite vertinimą tik tada, kai jis užrašytas per klaidą, pavyzdžiui, įvestas du kartus. Pasirinkite **Ištrinti**, ir įspėjimas nurodo, kokia tampa dabartinė vertė jam išnykus.

:::warning
Ištrynimo atšaukti negalima, o prie vertinimo pridėti dokumentai pasišalina kartu su juo.
:::

Dar kartą pasirinkite **Ištrinti**, kad patvirtintumėte, arba **Pasilikti**, kad paliktumėte viską kaip buvo. Ištrynus turto objektą, kartu ištrinami ir jo vertinimai.

## Per API arba asistentą

Vertinimus taip pat galima išvardyti, užrašyti ir ištrinti per [API žinyną](/docs/api) bei per asistentą, prijungtą taip, kaip paaiškinta [MCP vadove](/docs/mcp).
