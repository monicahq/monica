---
id: customise.possession-types
title: Beskriv tingene du eier
description: Sett opp hva slags ting du eier og detaljene hver type har, delt av alle hvelv på kontoen din.
slug: beskriv-tingene-du-eier
section: maler-og-tilpasning
last_updated: 2026-12-20
---

# Beskriv tingene du eier

En eiendelstype er en slags ting du eier, for eksempel **Bøker**, **Biler** eller **Musikkinstrumenter**. Den sier hvilke detaljer en ting av det slaget har: en forfatter, et registreringsnummer, en stemming. Typer hører til kontoen din, så alle hvelv ser de samme.

Åpne innstillingene dine, og velg **Eiendelstyper** under **Eiendeler**.

## Typene du starter med

Kontoen din kommer med 25 typer som allerede er skrevet, hver med felt som passer og et ikon av sitt slag: **Bøker**, **Tegneserier**, **Vinylplater**, **Mynter**, **Vin**, **Biler**, **Sykler**, **Husholdningsapparater**, **Elektronikk og datamaskiner**, **Møbler**, **Smykker**, **Musikkinstrumenter**, **Boliger** og flere. **Annet** har ikke noe felt i det hele tatt, for alt som ikke passer andre steder.

De er skrevet på språket du valgte da du registrerte deg. De er dine, som alle typer du oppretter: gi dem nytt navn, endre feltene deres, eller slett de du ikke trenger. En type du sletter, kommer ikke tilbake.

En type beskriver en slags ting. Hvor tingene oppbevares, står i en egen liste over @doc(customise.locations, "plasseringer"), og tingene selv er @doc(customise.possessions, "eiendelene") dine.

## Legg til en type

::::steps
:::step title="Opprett den"
Velg **Ny type**. En type som heter **Type uten tittel** åpnes.
:::

:::step title="Gi den navn"
Skriv `Kontorutstyr` i **Navn**, og forlat så feltet. Velg en farge under **Farge** og et ikon under **Ikon**. En type uten ikon viser en blank side.
:::

:::step title="Legg til feltene"
Velg **Legg til et felt**. Et tekstfelt vises; gi det navnet `Serienummer`. Velg **Legg til et felt** igjen for `Tilstand`, sett **Type** til **Valg fra en liste**, og legg til valgene `Ny`, `Brukt` og `Ødelagt`.

::screenshot{label="Eiendelstypen Elektronikk og datamaskiner, med navn, farge og ikon, og feltgruppene med feltene og typene deres" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Hver endring lagres så snart du forlater et felt. Det er ingen knapp å trykke på.

## Grupper felt

Når en type har mange felt, samler du dem under et navn. Velg **Legg til en gruppe**, gi den navnet `Kjøp`, og bruk så plussknappen på gruppen for å legge til `Pris` og `Butikk` inni den.

Flytt en gruppe eller et felt med opp- og nedknappene. Et felt flyttes blant feltene i sin egen gruppe, eller blant de frittstående feltene.

Å fjerne en gruppe beholder feltene. De blir frittstående felt, etter de som allerede er der.

## Slags felt

| Slag | Rommer |
| --- | --- |
| Tekst | Noen få ord, for eksempel et serienummer |
| Tall | En mengde, for eksempel en effekt |
| År | Et årstall, for eksempel en årgang |
| Dato | En dag, for eksempel slutten på en garanti |
| Ja eller nei | Ett av to svar |
| Valg fra en liste | Ett av valgene du skrev |
| Vurdering fra én til fem | En poengsum |

## Del eller ta vare på en type

Velg **Eksporter som JSON** på en type for å se filen. Kopier den eller last den ned. Filen rommer navnet, fargen, ikonet, gruppene og feltene, og ingenting du har skrevet om en ting du eier.

For å hente inn en fil velger du **Importer JSON** i listen over typer, limer inn filen og velger **Kontroller filen**. Monica lister hvert problem den finner før noe opprettes. En fil som kan importeres, kommer som en ny type, og typene du allerede har, blir som de er.

## Slett en type

Nederst på en type velger du **Slett denne typen**. Gruppene og feltene går med den, og det gjør også hver eiendel av den typen, med detaljene den rommet. Dette kan ikke angres.
