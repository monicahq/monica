---
id: vaults.trash
title: Återställ något du raderade
description: Hitta det du raderade från ett valv i dess papperskorg, ta tillbaka det med allt som följde med, eller radera det permanent innan de 30 dagarna har gått.
slug: papperskorgen
section: valv
last_updated: 2026-11-25
---

# Återställ något du raderade

När du raderar något från ett valv är det inte borta direkt. Det väntar 30 dagar i valvets papperskorg, ifall du ångrar dig, och raderas sedan permanent.

## Vad som hamnar i papperskorgen

Personer, djur och de andra poster du sparar, grupper, relationer, aktiviteter, påminnelser, gruppmedlemskap, anteckningar om en grupp och filer som hör till en grupp.

Att radera vissa saker tar med sig andra:

- **Att radera en person** skickar också med personens relationer, gruppmedlemskap, påminnelser och de aktiviteter som ingen annan deltog i.
- **Att radera en grupp** skickar också med dess medlemskap, anteckningar, filer och påminnelser. Personerna i gruppen finns kvar.

Det som följde med något kommer tillbaka med det.

## Öppna papperskorgen

::::steps
:::step title="Öppna valvets inställningar"
I valvets sidofält väljer du **Valvinställningar**.
:::

:::step title="Välj fliken Papperskorg"
Fliken säger hur många saker som väntar där.
:::
::::

Den nyaste raderingen kommer först. Varje rad säger vad som raderades, var det hörde hemma, när det raderades och hur många dagar det fortfarande väntar. Håll muspekaren över eller fokusera antalet dagar för att se datumet då det raderas permanent. Antalet visas som en varning när tre dagar eller färre återstår.

**Visa** låter dig titta på en sorts sak i taget. Under **Allt** listas inte en aktivitet som raderades med en person för sig, eftersom den kommer tillbaka med personen. Välj **Aktiviteter** för att se den.

## Återställ något

Välj **Återställa** på dess rad. Det går tillbaka dit det var, och Monica säger vad som kom tillbaka med det. En person som du återställer får tillbaka de påminnelser som raderingen stoppade. En delningslänk som återkallades när personen raderades förblir återkallad.

### När Återställa är nedtonad

Vissa saker väntar på att något annat ska komma tillbaka först, och raden säger vad:

- En aktivitet eller en påminnelse som raderades med en person väntar på personen. Återställ i stället personen.
- En relation väntar tills båda personerna är tillbaka.
- Ett medlemskap, en anteckning eller en fil väntar tills dess grupp är tillbaka.
- En post vars typ du raderade från kontoinställningarna kan inte komma tillbaka.

## Radera något permanent

Välj **Radera permanent** på dess rad och bekräfta sedan. Allt som raderades med det försvinner också. Det kan inte ångras.

För att tömma allt på en gång väljer du **Töm papperskorgen**. Bekräftelsen räknar det som kommer att raderas.

:::warning
Något som raderats permanent kan inte återställas, varken av dig eller av oss. En fil som raderats permanent tas bort från ditt lagringsutrymme när ingenting annat använder den.
:::

## Via API:et eller en assistent

Allt som fliken Papperskorg gör kan göras via API:et och av en assistent som är ansluten till Monica: lista papperskorgen, återställa något, radera det permanent och tömma papperskorgen.

## Nästa steg

- @doc(vaults.settings, "Ändra ett valvs inställningar").
- @doc(vaults.delete) för att radera ett helt valv, vilket inte hamnar i papperskorgen.
