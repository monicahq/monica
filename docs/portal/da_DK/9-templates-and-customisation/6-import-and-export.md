---
id: templates.import-export
title: Del en skabelon som en fil
description: Eksportér en skabelon eller ét afsnit som en fil, og importér den i en anden konto eller instans.
slug: del-en-skabelon-som-en-fil
section: skabeloner-og-tilpasning
last_updated: 2026-12-20
---

# Del en skabelon som en fil

Eksportér en skabelon eller et enkelt afsnit som en fil, og importér den i en anden konto, på monicahq.com eller på en hvilken som helst anden instans. Brug det til at flytte en skabelon, du har bygget, til en ny konto, til at give den til én person eller til at gemme en kopi af en struktur, der tog dig tid at få rigtig.

## Hvad en fil indeholder

En fil indeholder kun strukturen: hver side, hvert afsnit og hvert felt, i den rækkefølge, du har lagt dem, og de værdilister, felterne vælger fra. Den indeholder aldrig kontakter, noter, påmindelser, filer eller fotos. Et felt, der hedder **Kaldenavn**, eksporteres. De kaldenavne, du har skrevet i det, gør ikke.

:::note
Etiketter følger med. Hvis du har opkaldt et felt efter nogen, så omdøb det, før filen forlader dig.
:::

## Eksportér en skabelon

Kun en skabelon med en udgivet version kan eksporteres.

::::steps
:::step title="Åbn delingsskærmen"
Åbn skabelonen i dine indstillinger, åbn menuen ved **Opret en ny version**, og vælg **Del på markedspladsen**, som hedder **Eksporter skabelonen**, når markedspladsen ikke er åben på din konto. Skærmen **Del Venner**, med navnet på din skabelon, tilbyder to måder at dele på.
:::

:::step title="Åbn filen"
I **Eksporter en fil** vælger du **Se hvad der er indeni** for at læse filen først, eller **Eksporter skabelonen** for at gå direkte til den.

::screenshot{label="Delingsskærmen for Enkel kontakt, med Eksporter en fil, Udgiv på markedspladsen og Hvad der aldrig forlader dig, uanset hvad" src="1-settings.templateShare.index.webp"}
:::

:::step title="Gem den"
Vælg **Hent filen** for at gemme den, eller **Kopier til udklipsholderen**.
:::
::::

Filen er en JSON-fil opkaldt efter skabelonen og dens version, såsom `venner-v1.json`.

## Eksportér ét afsnit

Et udgivet afsnit kan deles for sig selv for at blive føjet til en skabelon, som nogen allerede har. På afsnittet i byggeren vælger du **Del dette afsnit** og eksporterer det derefter på samme måde.

## Importér en skabelon

::::steps
:::step title="Åbn importskærmen"
I **Skabeloner** vælger du **Importer en fil**.
:::

:::step title="Indsæt filen"
Åbn `.json`-filen i en teksteditor, kopiér det hele, og indsæt det i **Filen**, de yderste klammer med.

::screenshot{label="Skærmen Importer en skabelon, med feltet til at indsætte filen og knappen Kontroller filen" src="2-settings.templateImport.new.webp"}
:::

:::step title="Kontrollér den"
Vælg **Kontroller filen**. Monica læser den uden at importere noget og siger enten **Denne fil kan importeres**, med det navn, den får, dens struktur og de værdilister, den medbringer, eller **Denne fil kan ikke importeres**, med årsagen.
:::

:::step title="Importér den"
Vælg **Importer den som en kladde**.
:::
::::

Monica siger **Skabelonen er importeret.** Den kommer som en kladde, og intet tilbydes en kontakt, før du udgiver den, som @doc(templates.change) viser. Import rører aldrig en kontakt, du allerede har.

## Når filen møder det, du allerede har

- **Navnet** beholdes, som det er, selv om du allerede har en skabelon med det navn. Sluggen får et nummer tilføjet, hvis den er optaget, såsom `venner-2`.
- **En værdiliste**, du allerede har, under samme nøgle genbruges frem for at blive oprettet to gange.
- **En slags profil**, du allerede har, genbruges. En manglende oprettes.
- **Afsnit** oprettes altid som nye.

## Importér ét afsnit

Et afsnit importeres på en side i en kladde. Åbn kladden i byggeren, gå til den side, det hører til på, og vælg **Importer et afsnit**. Resten fungerer som for en skabelon: indsæt, kontrollér, og vælg derefter **Læg den på denne side**. Det havner sidst på siden.

## Næste skridt

- Læs @doc(marketplace.overview) om at dele med alle.
