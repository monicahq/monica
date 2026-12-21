---
id: templates.import-export
title: Del en mal som en fil
description: Eksporter en mal eller én seksjon som en fil, og importer den til en annen konto eller instans.
slug: del-en-mal-som-en-fil
section: maler-og-tilpasning
last_updated: 2026-12-20
---

# Del en mal som en fil

Eksporter en mal eller én enkelt seksjon som en fil, og importer den til en annen konto, på monicahq.com eller på en annen instans. Bruk det for å flytte en mal du har bygget til en ny konto, for å gi den til én person, eller for å ta vare på en kopi av en struktur det tok tid å få riktig.

## Hva en fil rommer

En fil rommer bare strukturen: hver side, seksjon og felt, i rekkefølgen du ordnet dem, og verdilistene feltene velger fra. Den rommer aldri kontakter, notater, påminnelser, filer eller bilder. Et felt som heter **Kallenavn** eksporteres, men kallenavnene du skrev i det, gjør ikke det.

:::note
Etiketter følger med. Hvis du har oppkalt et felt etter noen, gir du det nytt navn før filen forlater deg.
:::

## Eksporter en mal

Bare en mal med en publisert versjon kan eksporteres.

::::steps
:::step title="Åpne delingsskjermen"
Åpne malen i innstillingene dine, åpne menyen til **Opprett en ny versjon**, og velg **Del på markedsplassen**, som heter **Eksporter malen** når markedsplassen ikke er åpen på kontoen din. Skjermen **Del Venner**, med navnet på malen din, tilbyr to måter å dele på.
:::

:::step title="Åpne filen"
I **Eksporter en fil** velger du **Se hva som er inni** for å lese filen først, eller **Eksporter malen** for å gå rett til den.

::screenshot{label="Delingsskjermen for Enkel kontakt, med Eksporter en fil, Publiser på markedsplassen og Det som aldri forlater deg, uansett" src="1-settings.templateShare.index.webp"}
:::

:::step title="Ta vare på den"
Velg **Last ned filen** for å lagre den, eller **Kopier til utklippstavlen**.
:::
::::

Filen er en JSON-fil oppkalt etter malen og versjonen, for eksempel `venner-v1.json`.

## Eksporter én seksjon

En publisert seksjon kan reise for seg selv, for å legges til i en mal noen allerede har. På seksjonen i byggeren velger du **Del denne seksjonen**, og eksporterer den på samme måte.

## Importer en mal

::::steps
:::step title="Åpne importskjermen"
I **Maler** velger du **Importer en fil**.
:::

:::step title="Lim inn filen"
Åpne `.json`-filen i et tekstredigeringsprogram, kopier hele innholdet, og lim det inn i **Filen**, med de ytterste klammeparentesene.

::screenshot{label="Skjermen Importer en mal, med boksen for å lime inn filen og knappen Kontroller filen" src="2-settings.templateImport.new.webp"}
:::

:::step title="Kontroller den"
Velg **Kontroller filen**. Monica leser den uten å importere noe, og sier enten **Denne filen kan importeres**, med navnet den får, strukturen og verdilistene den tar med, eller **Denne filen kan ikke importeres**, med grunnen.
:::

:::step title="Importer den"
Velg **Importer den som et utkast**.
:::
::::

Monica sier **Malen er importert**. Den kommer som et utkast, og ingenting tilbys en kontakt før du publiserer den, slik @doc(templates.change) viser. Importen rører aldri en kontakt du allerede har.

## Når filen møter det du allerede har

- **Navnet** beholdes som det er, selv om du allerede har en mal med det navnet. Sluggen får et tall lagt til hvis den er tatt, for eksempel `venner-2`.
- **En verdiliste** du allerede har, med samme nøkkel, brukes på nytt i stedet for å opprettes to ganger.
- **En profiltype** du allerede har, brukes på nytt. En som mangler, opprettes.
- **Seksjoner** opprettes alltid nye.

## Importer én seksjon

En seksjon importeres til siden i et utkast. Åpne utkastet i byggeren, gå til siden den hører hjemme på, og velg **Importer en seksjon**. Resten fungerer som for en mal: lim inn, kontroller, og velg så **Legg den på denne siden**. Den havner på slutten av siden.

## Neste steg

- Les @doc(marketplace.overview) om deling med alle.
