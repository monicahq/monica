---
id: customise.possession-types
title: Beskriv det du äger
description: Ställ in de sorters saker du äger och de uppgifter varje sort har, delade av alla valv på ditt konto.
slug: agodelstyper
section: mallar-och-anpassning
last_updated: 2026-12-20
---

# Beskriv det du äger

En ägodelstyp är en sorts sak du äger, till exempel **Böcker**, **Bilar** eller **Musikinstrument**. Den säger vilka uppgifter en sak av den sorten har: en författare, ett registreringsnummer, en stämning. Typerna hör till ditt konto, så varje valv ser samma.

Öppna dina inställningar och välj **Ägodelstyper** under **Ägodelar**.

## Typerna du börjar med

Ditt konto levereras med 25 färdigskrivna typer, var och en med fält som passar den och en ikon för sin sort: **Böcker**, **Serier**, **Vinylskivor**, **Mynt**, **Vin**, **Bilar**, **Cyklar**, **Hushållsapparater**, **Elektronik och datorer**, **Möbler**, **Smycken**, **Musikinstrument**, **Bostäder** och fler. **Övrigt** har inget fält alls, för det som inte passar någon annanstans.

De är skrivna på det språk du valde när du registrerade dig. De är dina precis som varje typ du skapar: byt namn på dem, ändra deras fält eller radera de du inte behöver. En typ som du raderar kommer inte tillbaka.

En typ beskriver en sorts sak. Var sakerna förvaras är den separata listan över @doc(customise.locations, "platser"), och sakerna själva är dina @doc(customise.possessions, "ägodelar").

## Lägg till en typ

::::steps
:::step title="Skapa den"
Välj **Ny typ**. En typ som heter **Typ utan titel** öppnas.
:::

:::step title="Ge den ett namn"
Skriv `Kontorsutrustning` i **Namn** och lämna sedan fältet. Välj en färg under **Färg** och en ikon under **Ikon**. En typ utan ikon visar en tom sida.
:::

:::step title="Lägg till dess fält"
Välj **Lägg till ett fält**. Ett textfält visas. Ge det namnet `Serienummer`. Välj **Lägg till ett fält** igen för `Skick`, ställ in dess **Sort** på **Val från en lista** och lägg till valen `Ny`, `Begagnad` och `Trasig`.

::screenshot{label="Ägodelstypen Elektronik och datorer, som visar dess namn, färg och ikon, och dess fältgrupper med sina fält och sorter" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Varje ändring sparas så fort du lämnar ett fält. Det finns ingen knapp att trycka på.

## Gruppera fält

När en typ har många fält samlar du dem under ett namn. Välj **Lägg till en grupp**, ge den namnet `Köp` och använd sedan plusknappen på gruppen för att lägga till `Pris` och `Butik` i den.

Flytta en grupp eller ett fält med dess upp- och nedknappar. Ett fält flyttas bland fälten i sin egen grupp, eller bland de fristående fälten.

Att ta bort en grupp behåller dess fält. De blir fristående fält, efter de som redan finns.

## Sorter av fält

| Sort | Innehåller |
| --- | --- |
| Text | Några ord, till exempel ett serienummer |
| Tal | En kvantitet, till exempel en effekt |
| År | Ett år, till exempel en årgång |
| Datum | En dag, till exempel när en garanti går ut |
| Ja eller nej | Ett av två svar |
| Val från en lista | Ett av de val du skrev |
| Omdöme från ett till fem | Ett betyg |

## Dela eller säkerhetskopiera en typ

Välj **Exportera som JSON** på en typ för att se dess fil. Kopiera den eller ladda ner den. Filen innehåller namnet, färgen, ikonen, grupperna och fälten, och inget du har skrivit om en sak du äger.

För att hämta in en fil väljer du **Importera JSON** i listan över typer, klistrar in filen och väljer **Kontrollera filen**. Monica listar varje problem den hittar innan något skapas. En fil som kan importeras kommer som en ny typ, och de typer du redan har förblir som de är.

## Radera en typ

Välj **Radera den här typen** längst ned på en typ. Dess grupper och fält försvinner med den, och likaså varje ägodel av den typen, med de uppgifter den innehöll. Det går inte att ångra.
