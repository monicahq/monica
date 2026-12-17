---
id: customise.value-lists
title: Ændr de valg, en liste tilbyder
description: Tilføj, omdøb eller tag valg ud af brug i et felt, såsom kontaktkategorier og telefonetiketter.
slug: aendr-de-valg-en-liste-tilbyder
section: skabeloner-og-tilpasning
last_updated: 2026-12-14
---

# Ændr de valg, en liste tilbyder

En værdiliste rummer de valg, et felt tilbyder. En kontakts **Kategori** vælger fra **Kontaktkategorier**, et telefonnummers etiket fra **Telefonetiketter**, og så videre. Omdøb værdierne til de ord, du faktisk bruger, tilføj dine egne, og læg dem i den rækkefølge, du vil se dem i.

Åbn dine indstillinger, og vælg **Værdilister** under **Kontakter og typer**.

::screenshot{label="Skærmen Værdilister, med de medfølgende lister såsom Køn, Kontaktkategorier og Telefonetiketter, hver med sine værdier" src="1-settings.valueLists.index.webp"}

## Tilføj en værdi

Sig, at du vil have en kategori til de mennesker, du kender fra Central Perk. I **Kontaktkategorier** vælger du **Tilføj en værdi**, skriver `Faste gæster i Central Perk` i **Værdiens navn** og vælger **Tilføj**. Monica siger **Værdien er tilføjet.** sidst på listen. Træk den derhen, hvor du vil have den: værdierne tilbydes i den rækkefølge, du lægger dem i.

## Omdøb en værdi

Vælg **Redigér** på værdien, og skriv det nye navn. Alt, der tilbyder den, og hver kontakt, der allerede har den, viser det nye navn med det samme.

## Vælg dine foretrukne lande

Landet i en adresse vælges fra en liste over alle lande i verden, hver navngivet på dit sprog. Din liste **Lande** afgør, hvilke der kommer først: det er dine favoritter, så de lande, du bruger mest, altid er et tastetryk væk. Når du skriver i feltet, indsnævres listen, så `jap` finder Japan, uanset om det er en favorit.

For at tilføje en favorit vælger du **Tilføj en værdi** i **Lande**, vælger landet i **Land** og vælger **Tilføj**. Det navngives på sproget hos den, der læser, så Monica viser dig Litauen og Lituanie til en, der læser på fransk. Et land, der allerede står på listen, kan ikke tilføjes to gange.

Monica bruger også landet til at sætte adressen op, som landet selv skriver den: postnummeret før byen i Frankrig, byen, staten og postnummeret på én linje i USA.

For et sted, der ikke er et land, såsom en region, du vil behandle som et, skriver du dets navn i **Land** og vælger **Tilføj** efterfulgt af det navn, sidst på listen. Det vises præcis, som du skrev det, og en adresse dér beholder sine dele i den rækkefølge, du skrev dem i. Landet i en adresse fungerer på samme måde: et navn, der ikke passer til noget land, kan stadig noteres, som det er skrevet.

:::note
En adresse, der blev gemt, før du kunne vælge blandt alle lande, beholder det land, den rummer, vist som det blev skrevet, indtil du vælger et andet.
:::

## Vælg de valutaer, du regner i

Hvert beløb, du noterer på en @doc(customise.possessions, "ejendel"), fra dens opgivne værdi til et lånedepositum, regnes i en valuta. Din liste **Valutaer** afgør, hvilke du tilbydes, i dens rækkefølge, så de valutaer, du bruger hver dag, står øverst, og dem, du aldrig bruger, er af vejen.

Sig, at Ross købte en maske i rupiah på en udgravning i Indonesien. I **Valutaer** vælger du **Tilføj en værdi**, begynder at skrive `rupiah` i **Valuta**, vælger **Indonesisk rupiah** og vælger **Tilføj**. Fra da af kan hvert beløb på en ejendel regnes i den. Enhver valuta i brug i dag kan tilføjes, og hver kun én gang.

En valuta vælges frem for at blive skrevet, fordi Monica skal vide, hvilken valuta en værdi står for: den navngiver den på sproget hos den, der læser, og skriver beløb, som den valuta skrives. En værdi, du skrev som et navn, før du kunne vælge en valuta, siger det, når du redigerer den, og spørger, hvilken valuta den står for. Indtil du vælger en, kan ejendele ikke regnes i den.

**Hold op med at tilbyde** på en valuta holder den ude af nye beløb. Hvert beløb, der allerede er regnet i den, beholder den, og redigering af den post tilbyder den stadig.

:::note
Beløb omregnes aldrig. En boks med euro og dollar viser én sum i hver.
:::

## Tag en værdi ud af brug

Hvad du kan gøre, afhænger af, om noget bruger værdien. Hver værdi siger **ikke brugt endnu**, **brugt én gang** eller hvor mange gange den bruges.

- **En værdi, som intet bruger,** kan slettes. Vælg **Slet** og derefter **Slet værdien**.
- **En værdi i brug** kan ikke slettes, så intet, der allerede er skrevet, mister sit svar. Vælg **Hold op med at tilbyde** i stedet. Den tilbydes ikke længere i nye svar, og hver kontakt, der allerede har den, beholder den. **Tilbyd igen** bringer den tilbage, hvor den var.

## Dine egne lister

Vælg **Tilføj en liste** for at lave din egen liste, såsom hvordan du mødte nogen. Et felt i en skabelon kan så vælge sine valg fra den, som @doc(templates.change) viser.

En liste, du har lavet, kan omdøbes eller slettes, og sletningen sletter dens værdier. Før du sletter en, så tjek, at intet felt i dine skabeloner vælger fra den: Det tjekker Monica ikke for dig. De lister, der fulgte med din konto, kan ikke slettes, fordi Monica selv læser fra dem.

## Næste skridt

- @doc(templates.change, "Tilføj et felt"), der vælger fra din liste.
