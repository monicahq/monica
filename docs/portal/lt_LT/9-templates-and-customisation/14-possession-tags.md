---
id: customise.possession-tags
title: Pažymėkite savo turtą raktažodžiais
description: Susikurkite žodžius, kuriais žymėsite savo turto objektus, kad galėtumėte juos rūšiuoti pagal tipus ir vietas.
slug: pazymekite-savo-turta-raktazodziais
section: sablonai-ir-pritaikymas
last_updated: 2026-11-20
---

# Pažymėkite savo turtą raktažodžiais

Turto raktažodis yra žodis, kuriuo žymėsite savo turtą, kad galėtumėte jį rūšiuoti nepriklausomai nuo tipų ir vietų: **Apdraustas**, **Parduoti**, **Trapus**. @doc(customise.possession-types, "Tipas") nurodo, kas tai yra, @doc(customise.locations, "vieta") nurodo, kur tai yra, o raktažodis nurodo, ką apie tai norite prisiminti. Raktažodžiai priklauso jūsų paskyrai, todėl visi seifai naudoja tą patį sąrašą.

Atidarykite nustatymus ir skiltyje **Turtas** pasirinkite **Turto raktažodžiai**.

Raktažodžius turto objektui priskiriate, kai @doc(customise.possessions, "jį pridedate"), o ten įvestas raktažodis, kurio sąraše dar nėra, prie jo prisideda.

## Pridėkite raktažodį

::::steps
:::step title="Pavadinkite jį"
Skiltyje **Pridėti raktažodį** lauke **Pavadinimas** įveskite `Apdraustas`. Raktažodį gali sudaryti iki 50 simbolių.

::screenshot{label="Turto raktažodžių ekranas: virš šešių esamų raktažodžių sąrašo yra formos Pridėti raktažodį" src="1-settings.possessionTags.index.webp"}
:::

:::step title="Pasirinkite spalvą"
Skiltyje **Spalva** pasirinkite vieną iš aštuonių spalvų. Žemiau esanti peržiūra parodo, kaip raktažodis atrodys.
:::

:::step title="Pridėkite jį"
Pasirinkite **Pridėti raktažodį** arba paspauskite Enter. Raktažodis prisideda prie sąrašo skiltyje **Jūsų raktažodžiai**, surikiuoto pagal pavadinimą.
:::
::::

Du raktažodžiai negali turėti to paties pavadinimo, net jei jie parašyti skirtingomis didžiosiomis raidėmis: kai sąraše yra **Apdraustas**, `apdraustas` atmetamas.

## Pakeiskite arba ištrinkite raktažodį

Prie raktažodžio pasirinkite **Redaguoti**, kad pakeistumėte jo pavadinimą ar spalvą, tada **Išsaugoti pakeitimus**. **Atšaukti** arba klavišas Escape palieka jį kaip buvo. Galima pakeisti vien savo pavadinimo didžiąsias raides.

Prie raktažodžio pasirinkite **Ištrinti** ir patvirtinkite. Patvirtinimo lange parašyta, kiek turto objektų turi šį raktažodį; jie jo netenka, o visa kita lieka. Ištrynimo atšaukti negalima.

## Per API arba asistentą

Viską, ką galima padaryti šiame ekrane, galima padaryti ir per [API žinyną](/docs/api) bei per asistentą, prijungtą taip, kaip paaiškinta [MCP vadove](/docs/mcp).
