---
id: customise.possessions
title: Lägg till något du äger
description: Registrera något du äger i ett valv, med dess typ, var den förvaras, vad den är värd och dess taggar.
slug: lagg-till-nagot-du-ager
section: mallar-och-anpassning
last_updated: 2026-12-14
---

# Lägg till något du äger

En ägodel är något du äger, registrerat i ett valv: en bil, en klocka, den fina kameran. Den har en @doc(customise.possession-types, "typ"), kan förvaras på en @doc(customise.locations, "plats") och kan ha @doc(customise.possession-tags, "taggar").

Öppna ett valv och välj **Alla ägodelar** i sidofältet. Så länge valvet inte innehåller något förklarar skärmen vad en ägodel sparar. Välj **Lägg till din första ägodel**, eller välj en av dina typer under **Eller börja från en typ** för att öppna formuläret med den typen redan vald. När valvet innehåller något väljer du **Lägg till en ägodel**.

## Hitta det du äger

När valvet innehåller något öppnas **Alla ägodelar** på **Alla platser**: hur många ägodelar valvet innehåller, på hur många platser, och vad de uppges vara värda. De ägodelar du har framhävt kommer först under **Framhävda här**, och allt annat följer i namnordning, med typ, var den förvaras och dess värde. En ägodel som du har lånat ut har märket **Utlånad**.

Kolumnen till vänster listar dina platser, var och en under den plats den ligger inuti, med hur många av det här valvets ägodelar som förvaras där eller någonstans inuti. Välj en för att bara se vad den innehåller. Panelen överst visar dess adress, eller den adress den får från platsen runt omkring, och en stapel som delar upp dess ägodelar mellan platserna inuti. Ägodelar som förvaras på själva platsen räknas som **Ingen bestämd plats**. Varje plats har sin egen adress i webbläsaren, så att du kan bokmärka den eller gå tillbaka till den.

Värden läggs ihop per valuta och räknas aldrig om, så ett valv med både euro och dollar visar två summor. **Hantera** bredvid listan öppnar dina platser i inställningarna.

## Öppna en ägodel

Välj en ägodel i **Alla ägodelar** för att öppna dess sida. Överst på sidan står dess typ, var den förvaras, dess namn, en stjärna när den är framhävd och dess taggar.

**Översikt** visar dess beskrivning och sedan, under **Information**, de fält i dess typ som du har fyllt i, i de grupper som typen definierar. Fält som lämnats tomma visas inte. Bredvid dem anger **Nuvarande uppskattat värde** dess senaste @doc(customise.possession-valuations, "värdering"), varifrån den kommer och hur den förändrades jämfört med den förra, eller dess uppgivna värde så länge den saknar värdering. En kort lista anger dess typ, var den förvaras, dess status, hur och när du fick den och av vem (båda läses från dess @doc(customise.possession-transactions, "transaktioner")), vem som försäkrar den och för hur mycket (läses från dess @doc(customise.possession-insurance, "försäkring")), och hur många du har när det är fler än en.

**Transaktioner** registrerar de pengar och det ägande som bytte händer för den, **Försäkring** registrerar hur den är försäkrad, en post per försäkringsperiod, **Värderingar** registrerar vad den är värd över åren, **Proveniens** registrerar @doc(customise.possession-provenance, "var den kommer ifrån") och vem som har haft den, **Underhåll** registrerar @doc(customise.possession-maintenance, "arbetet som gjorts på den"), en post per jobb, **Lån** registrerar @doc(customise.possession-loans, "vem som har den") när den lämnar dina händer utan att byta ägare, och **Platser** registrerar @doc(customise.possession-locations, "var den förvaras") nu och överallt där den har funnits. Sidans sista avsnitt, **Dokument**, finns i listan men kommer i en senare version.

**Redigera** öppnar formuläret som du lade till ägodelen med, ifyllt med det den innehåller: dess namn, dess beskrivning, fälten i dess typ, var den förvaras, dess uppgivna värde, dess taggar och om den är framhävd. Ändra det du behöver och välj **Spara ändringar**. Dess typ går inte att ändra. Att tömma ett fält tar bort det som fanns i det.

Öppna menyn bredvid **Redigera** för att:

- **Lägg till bland framhävda** eller **Ta bort från framhävda**. En ägodel som du framhäver hamnar efter de som redan är framhävda.
- **Registrera en värdering**, vilket öppnar formuläret i **Värderingar**.
- **Radera den här ägodelen**. Du får en fråga först, och ägodelen försvinner tillsammans med värdena i dess fält, dess transaktioner, dess försäkringsposter, dess underhållsposter, dess värderingar och dess provenienshändelser. Det går inte att ångra.

## Ändra dess taggar

Taggarna under en ägodels namn kan ändras från dess sida.

- **Lägg till en tagg** öppnar en lista med alla taggar i ditt konto, var och en med antalet andra ägodelar som har den. Kryssa i en tagg för att sätta den på ägodelen, så stängs listan.
- Skriv för att begränsa listan. När ingen tagg har det namn du skrev skapar **Skapa** en ny tagg i ditt konto och sätter den på ägodelen. Den får nästa färg i paletten, som du kan ändra under @doc(customise.possession-tags, "Ägodelstaggar").
- Krysset på en tagg, eller att kryssa ur den i listan, tar bort den. Du får en fråga först. Taggen finns kvar i ditt konto för dina andra ägodelar.

Gå upp och ned i listan med piltangenterna, tryck på Enter för att kryssa i eller ur, och på Escape för att stänga den.

## Namnge den och välj dess typ

::::steps
:::step title="Namnge den"
Skriv vad den är i **Namn**, till exempel `Världens bästa chef-mugg`. Namnet och typen är det enda du måste fylla i.
:::

:::step title="Välj dess typ"
Öppna **Sort** och välj en. Skriv några bokstäver för att begränsa listan, gå upp och ned med piltangenterna och tryck på Enter, eller tryck på Escape för att stänga den. De typer du senast använde i det här valvet står först, och erbjuds igen som snabbval under väljaren.
:::

:::step title="Fyll i dess fält"
Typens fält visas under väljaren, i de grupper som typen definierar. De är alla valfria. Om du väljer en annan typ ersätts de.

::screenshot{label="Formuläret Lägg till en ägodel för en ägodel av typen Smycken, med namn, typ och dess fält, platsen, det uppgivna värdet och taggarna" src="1-possessions.new.webp"}
:::
::::

## Ange var den förvaras

Välj en plats under **Plats**. Varje plats visas med de platser den ligger inuti, till exempel `Hem › Vardagsrum`. När platsen eller en plats runt omkring har en adress visar formuläret den och säger varifrån den kommer. En plats som saknas lägger du till med **Lägg till en plats**. Platsen du väljer öppnar ägodelens första @doc(customise.possession-locations, "vistelse"), och att ändra den senare i redigeringsformuläret registrerar en flytt.

## Ange vad den är värd

Under **Vad den är värd** är **Uppgivet värde** vad det skulle kosta att ersätta den i dag, i den valuta du väljer. De valutor som erbjuds är de i @doc(customise.value-lists, "listan Valutor"), och den första är ditt språks valuta när listan innehåller den. För att räkna i en annan valuta lägger du först till den i den listan. När ägodelen har lagts till är det bättre att registrera vad den är värd en viss dag som en @doc(customise.possession-valuations, "värdering"), som då tar det uppgivna värdets plats.

Hur du fick den frågas inte efter här. När ägodelen har lagts till registrerar du köpet, gåvan eller arvet som en @doc(customise.possession-transactions, "transaktion").

## Tagga den

Skriv en tagg och tryck på Enter eller komma. En tagg som ditt konto redan har återanvänds, även om den skrivs med andra stora och små bokstäver, och föreslås medan du skriver. Alla andra ord blir en ny tagg i ditt konto när du sparar. Backsteg i det tomma fältet tar bort den sista taggen.

## Framhäv den

Kryssa i **Framhäv den här ägodelen** för att placera den överst i **Alla ägodelar**, efter de ägodelar som redan är framhävda.

Foton kommer i en senare version.

## Från API:et eller en assistent

Allt på den här skärmen kan också göras via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
