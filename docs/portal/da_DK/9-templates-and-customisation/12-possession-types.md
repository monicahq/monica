---
id: customise.possession-types
title: Beskriv de ting, du ejer
description: Sæt de slags ting, du ejer, og de detaljer, hver slags har, op, delt af alle bokse på din konto.
slug: beskriv-de-ting-du-ejer
section: skabeloner-og-tilpasning
last_updated: 2026-12-20
---

# Beskriv de ting, du ejer

En ejendelstype er en slags ting, du ejer, såsom **Bøger**, **Biler** eller **Musikinstrumenter**. Den siger, hvilke detaljer en ting af den slags har: en forfatter, et registreringsnummer, en stemning. Typer hører til din konto, så alle bokse ser de samme.

Åbn dine indstillinger, og vælg **Ejendelstyper** under **Ejendele**.

## De typer, du starter med

Din konto kommer med 25 typer, der allerede er skrevet, hver med felter, der passer til den, og et ikon af sin slags: **Bøger**, **Tegneserier**, **Vinylplader**, **Mønter**, **Vin**, **Biler**, **Cykler**, **Husholdningsapparater**, **Elektronik og computere**, **Møbler**, **Smykker**, **Musikinstrumenter**, **Boliger** og flere. **Andet** har slet intet felt, til alt, der ikke passer andre steder.

De er skrevet på det sprog, du valgte, da du tilmeldte dig. De er dine som enhver type, du opretter: omdøb dem, ændr deres felter, eller slet dem, du ikke har brug for. En type, du sletter, kommer ikke tilbage.

En type beskriver en slags ting. Hvor tingene opbevares, er den separate liste over @doc(customise.locations, "placeringer"), og tingene selv er dine @doc(customise.possessions, "ejendele").

## Tilføj en type

::::steps
:::step title="Opret den"
Vælg **Ny type**. En type kaldet **Type uden titel** åbner.
:::

:::step title="Giv den et navn"
I **Navn** skriver du `Kontorudstyr` og forlader derefter feltet. Vælg en farve under **Farve** og et ikon under **Ikon**. En type uden ikon viser en blank side.
:::

:::step title="Tilføj dens felter"
Vælg **Tilføj et felt**. Et tekstfelt vises. Kald det `Serienummer`. Vælg **Tilføj et felt** igen til `Stand`, sæt dets **Slags** til **Valg fra en liste**, og tilføj valgene `Ny`, `Brugt` og `I stykker`.

::screenshot{label="Ejendelstypen Elektronik og computere, med dens navn, farve og ikon og dens feltgrupper med felter og slags" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Hver ændring gemmes, så snart du forlader et felt. Der er ingen knap at trykke på.

## Gruppér felter

Når en type har mange felter, så saml dem under et navn. Vælg **Tilføj en gruppe**, kald den `Køb`, og brug derefter plusknappen på gruppen til at tilføje `Pris` og `Butik` inde i den.

Flyt en gruppe eller et felt med dens knapper op og ned. Et felt flytter sig blandt felterne i sin egen gruppe eller blandt de enkeltstående felter.

Hvis du fjerner en gruppe, beholdes dens felter. De bliver enkeltstående felter efter dem, der allerede er der.

## Slags felter

| Slags | Rummer |
| --- | --- |
| Tekst | Nogle få ord, såsom et serienummer |
| Tal | En mængde, såsom en effekt |
| År | Et årstal, såsom en årgang |
| Dato | En dag, såsom udløbet af en garanti |
| Ja eller nej | Ét af to svar |
| Valg fra en liste | Ét af de valg, du skrev |
| Vurdering fra et til fem | En score |

## Del eller tag sikkerhedskopi af en type

Vælg **Eksportér som JSON** på en type for at se dens fil. Kopiér den, eller hent den. Filen rummer navnet, farven, ikonet, grupperne og felterne og intet af det, du har skrevet om en ting, du ejer.

For at hente en fil ind vælger du **Importér JSON** på listen over typer, indsætter filen og vælger **Kontroller filen**. Monica oplister alle problemer, den finder, før noget oprettes. En fil, der kan importeres, kommer som en ny type, og de typer, du allerede har, bliver, som de er.

## Slet en type

Nederst på en type vælger du **Slet denne type**. Dens grupper og felter går med den, og det samme gør hver ejendel af den type, med de detaljer, den rummede. Det kan ikke fortrydes.
