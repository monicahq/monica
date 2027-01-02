---
id: customise.possession-conditions
title: Nurodykite, kokios būklės yra jūsų daiktai
description: Nustatykite būkles, kuriose gali būti turto objektas, nuo geriausios iki blogiausios, kiekvieną su sava spalva.
slug: nurodykite-kokios-bukles-yra-jusu-daiktai
section: sablonai-ir-pritaikymas
last_updated: 2026-12-20
---

# Nurodykite, kokios būklės yra jūsų daiktai

Turto būklė nurodo, kokios būklės yra daiktas: **Naujas**, **Naudotas**, **Sugedęs**. @doc(customise.possession-types, "Tipas") nurodo, kas tai yra, @doc(customise.locations, "vieta") nurodo, kur tai yra, @doc(customise.possession-tags, "raktažodis") nurodo, ką apie tai norite prisiminti, o būklė nurodo, kaip jis išsilaikė. Būklės priklauso jūsų paskyrai, todėl visi seifai naudoja tą patį sąrašą.

Atidarykite nustatymus ir skiltyje **Turtas** pasirinkite **Turto būklės**.

Jūsų paskyroje iš pradžių yra šešios, nuo geriausios iki blogiausios: **Naujas**, **Kaip naujas**, **Naudotas**, **Nusidėvėjęs**, **Pažeistas** ir **Sugedęs**. Jos parašytos kalba, kuria kūrėte paskyrą, ir bet kurią galite pakeisti, perkelti ar ištrinti.

Turto objektas dar neturi savo būklės. Sąrašas siūlomas, kai užrašote būklę prieš @doc(customise.possession-maintenance, "priežiūros darbą") ir po jo, taip pat būklę, kuria @doc(customise.possession-loans, "paskolintas daiktas") išėjo ir grįžo.

## Pridėkite būklę

::::steps
:::step title="Pavadinkite ją"
Skiltyje **Pridėti būklę** lauke **Pavadinimas** įveskite `Nepriekaištingas`. Būklę gali sudaryti iki 50 simbolių.

::screenshot{label="Turto būklių ekranas: virš būklių sąrašo, nuo Naujas iki Sugedęs, yra formos Pridėti būklę" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Pasirinkite piktogramą ir spalvą"
Pasirinkite **Piktograma**, kad išrinktumėte ženklą, arba **Piktogramos nėra**, jei jo nenorite. Pasirinkite **Spalva**, kad išrinktumėte vieną iš aštuonių spalvų. Žemiau esanti peržiūra parodo, kaip būklė atrodys.
:::

:::step title="Pridėkite ją"
Pasirinkite **Pridėti būklę** arba paspauskite Enter. Būklė prisideda prie sąrašo galo skiltyje **Jūsų būklės**.
:::
::::

Dvi būklės negali turėti to paties pavadinimo, net jei jos parašytos skirtingomis didžiosiomis raidėmis: kai sąraše yra **Naudotas**, `naudotas` atmetamas.

## Sudėliokite jas tvarka

Sąrašas skaitomas nuo geriausios iki blogiausios, o tvarka yra jūsų. Nuvilkite būklę už jos rankenėlės į kitą vietą arba naudokite jos mygtukus **Perkelti aukštyn** ir **Perkelti žemyn**, kurie veikia ir klaviatūra. Po perkėlimo fokusas lieka ant perkeltos būklės.

## Pakeiskite arba ištrinkite būklę

Prie būklės pasirinkite **Redaguoti**, kad pakeistumėte jos pavadinimą, piktogramą ar spalvą, tada **Išsaugoti pakeitimus**. **Atšaukti** arba klavišas Escape palieka ją kaip buvo. Būklė išlaiko savo vietą sąraše.

Prie būklės pasirinkite **Ištrinti** ir patvirtinkite. Ištrynimo atšaukti negalima, o po jos esančios būklės pasislenka aukštyn, kad užpildytų tarpą. Jei ištrinsite visas šešias, jos nebus pridėtos iš naujo.

## Per API arba asistentą

Viską, ką galima padaryti šiame ekrane, galima padaryti ir per [API žinyną](/docs/api) bei per asistentą, prijungtą taip, kaip paaiškinta [MCP vadove](/docs/mcp).
