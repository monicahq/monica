---
id: templates.build-your-own
title: Byg din egen kontaktskabelon
description: Kopiér Enkel kontakt, tilføj et afsnit om Hvordan vi mødte hinanden, udgiv din skabelon og tilføj en ven med den, trin for trin.
slug: byg-din-egen-kontaktskabelon
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Byg din egen kontaktskabelon

Lav en skabelon til dine venner med et afsnit om **Hvordan vi mødte hinanden**, udgiv den, og tilføj nogen med den.

**Enkel kontakt**, den skabelon Monica starter dig med, dækker det, de fleste vil gemme. I denne vejledning kopierer du den, tilføjer et afsnit om, hvordan du mødte hver ven, med en tekstlinje og en dato, og bruger den til Mike Hannigan.

## Det lærer du

Hvordan en skabelon kopieres, ændres som kladde, udgives og så bruges til en ny kontakt. @doc(templates.versions) forklarer, hvorfor skabeloner fungerer i versioner, og er værd at læse først.

## Før du går i gang

Du behøver intet andet end din konto. Intet i denne vejledning ændrer en kontakt, du allerede har.

## Trin 1: Kopiér Enkel kontakt og giv kopien et navn

Du arbejder på en kopi, så **Enkel kontakt** og alle kontakter, der bruger den, forbliver, som de er. Du navngiver kopien, før den laves, fordi dens slug, det korte navn i adressen, ikke kan ændres bagefter.

::::steps
:::step title="Åbn dine skabeloner"
Åbn dine indstillinger, og vælg **Skabeloner** under **Kontakter og typer**. **Enkel kontakt** står under **Følger med Monica**.
:::

:::step title="Kopiér den"
Vælg **Kopier** på **Enkel kontakt**.

::screenshot{label="Skærmen Skabeloner, med Enkel kontakt og Enkelt dyr under Følger med Monica, hver med Kopier og Åben" src="1-settings.templates.index.webp"}
:::

:::step title="Giv kopien et navn"
I **Navn** erstatter du **Kopi af Enkel kontakt** med `Venner`. **Slug** følger med, mens du skriver, og bliver til `venner`. Vælg **Lav kopien**.

::screenshot{label="Formularen til at kopiere Enkel kontakt, med Kopi af Enkel kontakt som navn og copy-of-basic-contact som slug" src="2-settings.templateCopy.new.webp"}
:::
::::

**Tjek dit arbejde.** Monica siger **Skabelonen er kopieret.** og åbner byggeren for **Venner**, markeret **Kladde**, med `venner` i adressen. Kopien står under **Dine skabeloner**.

## Trin 2: Tilføj afsnittet Hvordan vi mødte hinanden

::::steps
:::step title="Åbn fanen Generelt"
Vælg fanen **Generelt** i byggeren.
:::

:::step title="Tilføj et afsnit"
Vælg **Tilføj et afsnit til Generelt**. Vælg et mærke til det, skriv `Hvordan vi mødte hinanden` i **Afsnittets navn**, og vælg derefter **Tilføj den**.
:::

:::step title="Tilføj en tekstlinje"
I **Hvordan vi mødte hinanden** vælger du **Tilføj et felt**. Skriv `Hvor` i **Etiket**, vælg **Kort tekst**, og vælg derefter **Tilføj feltet**.
:::

:::step title="Tilføj en dato"
Vælg **Tilføj et felt** igen. Skriv `Hvornår` i **Etiket**, vælg **Dato**, og vælg derefter **Tilføj feltet**.

::screenshot{label="Afsnittet Hvordan vi mødte hinanden i byggeren til kladden Venner, med et felt Hvor af kort tekst og et felt Hvornår af dato" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Tjek dit arbejde.** **Hvordan vi mødte hinanden** står på fanen **Generelt** i kladden, med sine to felter. Vælg et felt for at se dets indstillinger i panelet ved siden af, såsom **Påkrævet** eller **Følsomt**.

## Trin 3: Udgiv den

En kladde er usynlig for dine kontakter. Udgivelsen gør den til en version, de kan bruge.

::::steps
:::step title="Udgiv"
Vælg **Udgiv denne version**.
:::
::::

**Tjek dit arbejde.** Monica siger **Version 1 er udgivet.** Byggeren siger nu **Denne version er udgivet, så den kan ikke ændres**: en senere ændring starter en ny version ved siden af.

::screenshot{label="Toppen af skabelonen Venner efter udgivelsen, med version 1 markeret Udgivet og en knap til at oprette en ny version" src="4-settings.templateBuilder.index--published.webp"}

## Trin 4: Tilføj Mike med den

::::steps
:::step title="Åbn formularen til en ny person"
I din boks **Privat** vælger du **Personer** og derefter **Tilføj nogen**.
:::

:::step title="Vælg skabelonen"
Under **Hvad denne kontakt tager udgangspunkt i** vælger du **Venner** i **Skabelon**. Listen vises, fordi din konto nu har mere end én kontaktskabelon.
:::

:::step title="Skriv navnet"
Skriv `Mike` i **Fornavn** og `Hannigan` i **Efternavn**, og vælg derefter **Opret kontakten**.
:::
::::

**Tjek dit arbejde.** Mikes side åbner. På fanen **Generelt** venter **Hvordan vi mødte hinanden** på, at du udfylder det. Vælg **Redigér** i det, skriv `Central Perk` og datoen, og vælg **Gem dette afsnit**.

::screenshot{label="Afsnittet Hvordan vi mødte hinanden på fanen Generelt for Mike Hannigan, med Central Perk som sted og 6. marts 2003 som dato" src="5-contacts.show.webp"}

## Det, du gjorde

Du kopierede en skabelon, ændrede den som kladde, udgav den og gav en ny kontakt dens form. **Enkel kontakt** og alle kontakter på den blev ikke ændret.

Hvis et trin ikke svarede til det, du ser:

- **Ingen liste Skabelon i formularen til en ny kontakt.** Den vises kun, når du har mere end én udgivet kontaktskabelon. Tjek, at du udgav **Venner** i trin 3.
- **Tilføj et felt afvises.** Byggeren viser en udgivet version. Vælg **Opret en ny version** for først at starte en kladde.

## Næste skridt

- @doc(templates.change, "Ændr skabelonen") igen: din næste ændring bliver version 2.
- @doc(templates.apply-new-version, "Flyt en kontakt til version 2"), når du har udgivet den.
- For at bruge **Venner** til hver ny kontakt i en boks vælger du den som standardskabelon i @doc(vaults.settings, "boksens indstillinger").
