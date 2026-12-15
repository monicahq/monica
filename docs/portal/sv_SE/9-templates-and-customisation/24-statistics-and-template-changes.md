---
id: templates.change-many
title: Se hur dina poster använder mallar, och ändra många på en gång
description: Räkna personer, djur eller andra poster i ett valv efter mall och version, se vilka fält som fylls i och flytta många poster till en annan mall i ett enda steg.
slug: statistik-och-mallbyten
section: mallar-och-anpassning
last_updated: 2026-11-25
---

# Se hur dina poster använder mallar, och ändra många på en gång

Varje person, varje djur och varje annan post i ett valv följer en mall, och en exakt version av den. Med tiden får ett valv poster spridda över flera mallar och flera versioner. Sidan **Statistik** visar den spridningen med en blick, berättar vilka fält som människor faktiskt fyller i och låter dig flytta många poster till en annan mall i ett enda beslut.

Om du inte har mött mallar än förklarar @doc(templates.introduction) vad de är, och @doc(templates.versions) förklarar varför en post stannar på den version den skapades med.

## Öppna statistiken

Varje lista med poster har en knapp **Statistik** bredvid sin knapp för att lägga till: **Lägg till någon** i listan över personer, **Lägg till djur** i listan över djur, och så vidare för varje sorts post du har skapat. På en smal skärm flyttas knappen in i menyn överst i listan.

Sidan räknar varje post av den sorten i det valv du befinner dig i. En sökning, ett filter eller en sida du valde i listan ändrar inte siffrorna. Raden under titeln, till exempel **Valvet Familj · Icke arkiverade Djur**, påminner om vad som räknas.

## Vad sidan visar

### Översikt

Siffrorna överst:

- **Antalet poster**, till exempel **Djur 18**. Arkiverade poster ingår inte.
- **Mallar som används**: hur många mallar minst en av de posterna följer.
- **På äldre versioner**: hur många poster som följer en annan version av sin mall än den den publicerar nu. Den här siffran döljs när den är noll.
- **Arkiverad**, till exempel **Arkiverade Djur 2**. Arkiverade poster räknas här och ingen annanstans.

För personer visas också en siffra **Ofullständiga kontakter**. Ofullständiga kontakter räknas i totalen, visas för sig och lämnas utanför fältens ifyllnadsgrad, eftersom de inte är ifyllda än.

### Mallar

En rad per mall av den sorten:

- mallens namn, märkt **Standard** när nya poster av den sorten utgår från den i det här valvet, och **Inaktiv** när den är avstängd men fortfarande följs av några poster,
- hur många poster som följer den, och deras andel av totalen, till exempel **14 djur · 78%**,
- de versioner de posterna ligger på, till exempel **v3 · 11 poster** och **v2 · 3 poster**.

Välj en version för att öppna listan filtrerad på den mallen och den versionen. Välj **Visa 14 djur** för att öppna listan filtrerad på enbart mallen. Listan visar filtren överst, till exempel **Mall: Husdjur** och **Version: v2**. Ta bort ett genom att välja det, eller välj **Rensa filter**.

En mall som ingen följer har ändå sin rad, med **0**, så att du kan se att den erbjuds.

### Ifyllnadsgrad för fält

Välj en mall, och eventuellt en av dess versioner. Monica listar varje fält i den mallen, grupperat efter avsnitt, med hur många poster som fyller i det, till exempel **Chipnummer: 5 av 11 · 45%**.

- Det andra talet räknar de poster som erbjuds fältet. Ett fält som lades till i version 3 erbjuds bara de poster som ligger på version 3, och Monica anger **Tillgänglig från v3** under det.
- En post räknas en gång per fält, även när den innehåller flera värden i det.
- Ett värde som lagts åt sidan av ett tidigare mallbyte räknas inte.
- Välj **Lägst ifyllnadsgrad först** för att se de fält som människor försummar överst, eller **Ordning i formuläret** för att läsa dem som formuläret visar dem.

När ingen följer den mall du valde anger Monica **Inga poster använder den här mallen än.**

## Flytta många poster till en annan mall

Hur du byter mall för en enskild person förklaras i @doc(contacts.change-template). När många poster behöver samma ändring gör du det från statistiken i stället.

::::steps
:::step title="Välj mallen att lämna"
På raden **Mallar** för den mall dina poster lämnar, till exempel **Häst**, öppnar du menyn och väljer **Byt mall…**. Menyn erbjuder det bara när raden har poster och en annan mall kan ta emot dem.
:::

:::step title="Kontrollera vilka poster som flyttas"
Monica visar satsen, till exempel **Häst · 4 djur · Valvet Familj**. Den tar varje post med den mallen i det här valvet som inte är arkiverad. För att bara ta posterna på en version väljer du den versionen ovanför antalet. Välj **Visa dessa 4 djur** för att se dem i listan.
:::

:::step title="Välj vart de ska"
Välj den mall posterna ska följa under **Flytta till**. Varje annan mall som är påslagen och har en publicerad version erbjuds. Posterna går till den version den publicerar nu. Välj sedan **Förhandsgranska ändringar**.
:::

:::step title="Läs förhandsgranskningen"
Monica räknar ut vad flytten skulle göra, utan att ändra något än, enligt beskrivningen nedan. Välj **Tillbaka** för att ändra ditt val.
:::

:::step title="Bekräfta"
Välj **Flytta 4 djur**. Siffran är antalet poster som förhandsgranskningen säger kan flyttas.
:::
::::

Monica visar sedan resultatet. En stor sats tar en stund: sidan visar hur långt den har kommit och uppdateras av sig själv. Du kan lämna den och komma tillbaka.

### Uppdatera poster till den nyaste versionen av deras mall

När några poster i en mall ligger på en äldre version erbjuder dess rad **Uppdatera till v3…**, med den version mallen publicerar nu. Det är samma tre steg, med målet redan inställt och bara de poster som ligger på äldre versioner medtagna. Till och med ett valv med en enda mall kan använda det.

### Vad förhandsgranskningen berättar

Förhandsgranskningen namnger flytten, till exempel **Häst → Husdjur v3**, anger hur många poster som kan flyttas och räknar:

- **Poster redo att flyttas**,
- **Poster utan fältvärden som lagts åt sidan eller återställts**: deras sida ändrar bara form,
- **Poster med fältvärden som lagts åt sidan**: några av deras värden har inget motsvarande fält i den nya mallen,
- **Poster med återställda fältvärden**: värden som lagts åt sidan av ett tidigare byte kommer tillbaka, eftersom den nya mallen har ett fält för dem igen,
- **Påminnelser pausade** och **Påminnelser återupptagna**.

Välj **Information per fält** för att se varje berört fält och hur många poster det gäller, till exempel **Stallnamn · 2 djur**.

**Lagda åt sidan** betyder att Monica behåller värdet men inte längre visar det, eftersom sidan inte längre frågar efter det. Ingenting raderas. Ett värde som lagts åt sidan kommer tillbaka av sig självt så snart posten följer en mall med ett motsvarande fält igen. För en person kan du läsa de här värdena under **Oanvända svar**, som @doc(contacts.change-template) förklarar.

Om ett annat mallbyte redan flyttar några av posterna listar förhandsgranskningen dem och anger hur många som återstår i den här satsen. De posterna lämnas utanför.

### Vad som händer under flytten

Varje post flyttas precis som en enskild kontakt: Monica sparar först dess nuvarande tillstånd i dess versionshistorik, flyttar sedan varje värde till det motsvarande fältet, lägger åt sidan det som saknar plats och pausar påminnelserna på det som lades åt sidan. Du kan återställa vilken post som helst från dess versionshistorik.

En post som ändrades efter förhandsgranskningen, till exempel för att någon flyttade den för hand, hoppas över i stället för att flyttas till något som ingen förhandsgranskade. Det gäller också en post som arkiverades eller raderades under tiden. De andra flyttas ändå.

### Resultatet

Resultatet anger hur många poster som flyttades, hoppades över eller misslyckades, till exempel **Flyttade: 3 djur · Hoppades över: 1**, och ger orsaken för varje post som inte flyttades, till exempel **Mallen för det här djuret ändrades efter förhandsgranskningen.** Statistiken räknar bara de poster som faktiskt flyttades.

Välj **Visa berörda djur** för att öppna listan som bara visar de poster den här ändringen flyttade, eller **Tillbaka till statistiken**. Filtret visas ovanför listan, och du kan ta bort det som vilket annat filter som helst.

## Vad du inte kan göra

- Flytta poster från ett valv till ett annat, eller göra en person till ett djur. Ett mallbyte låter posten stanna där den är och vara av den sort den är.
- Välja poster en och en. En sats är en mall, eller en version av den, i ett valv. En sorts post kan innehålla tusentals poster, och att välja bland dem är vad den filtrerade listan är till för.
- Flytta poster till en äldre version av en annan mall. En sats går alltid till den version mallen publicerar nu.
