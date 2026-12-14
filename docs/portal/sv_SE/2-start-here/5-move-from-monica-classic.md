---
id: import.monica-classic
title: Flytta från Monica Classic
description: Exportera dina data från Monica Classic som en JSON-fil, läs den i Monica, välj vilket valv den ska till och kontrollera vad som följde med.
slug: flytta-fran-monica-classic
section: borja-har
last_updated: 2026-12-11
---

# Flytta från Monica Classic

Ta med dig de personer du registrerade i Monica Classic, den tidigare versionen av Monica, till den här.

Monica Classic kallas också Monica 4, och det är det namn som importskärmarna använder. Flytten sker i två steg: du exporterar dina data från Monica Classic som en enda fil och importerar sedan filen här. Ingenting skrivs in i Monica förrän du har sett vad filen innehåller och valt vart den ska, så du kan läsa filen först och bestämma efteråt.

## Innan du börjar

- **Ett Monica-konto.** Om du inte har något ännu, följ först @doc(start.create-account).
- **Åtkomst till ditt Monica Classic-konto.** Du behöver logga in på det en gång till, för att be om exporten.
- **Ett valv för uppgifterna, eller plats för ett nytt.** Importen skriver allt i ett enda @doc(concepts.model, "valv"), antingen ett du redan har eller ett nytt som den skapar. Gratisplanen begränsar hur många kontakter och valv ett konto rymmer, som @doc(reference.limits) listar. Om filen innehåller fler kontakter än planen tillåter, eller om ett nytt valv skulle gå över gränsen, vägrar Monica att starta och säger vilken gräns som är i vägen.

## Exportera dina data från Monica Classic

Monica Classic erbjuder två exporter. Välj **Exportera till Json**. SQL-exporten är avsedd för den som kör Monica Classic på en egen server, och Monica kan inte läsa den.

::::steps
:::step title="Öppna exportskärmen"
Logga in på Monica Classic, öppna **inställningar** och välj sedan **Exportera data**.
:::

:::step title="Be om JSON-exporten"
Under **Exportera till Json** väljer du **Exportera till Json**. Monica Classic säger **Din export har skickats in**, och exporten visas under **Senaste exporter** som **Inskickad**.

::screenshot{label="Skärmen Exportera data i Monica Classic, med knapparna Exportera till SQL och Exportera till Json, och en JSON-export listad som Inskickad under Senaste exporter" src="1-classic.settings.export.webp"}
:::

:::step title="Vänta på e-postmeddelandet"
Det tar några minuter att förbereda filen. Monica Classic skickar ett e-postmeddelande när den är klar.

::screenshot{label="E-postmeddelandet från Monica Classic som säger att dataexporten är klar att ladda ner, med en knapp Ladda ner export" src="2-classic.email--export-ready.webp"}
:::

:::step title="Ladda ner filen"
Välj **Ladda ner export** i e-postmeddelandet, eller **Ladda ner** bredvid exporten på skärmen **Exportera data**. Du får en fil som slutar på `.json`. Spara den på ett ställe där du hittar den.
:::
::::

:::warning
Filen är inte krypterad. Den innehåller allt i ditt Monica Classic-konto, så den som kommer över den kan läsa allt. Radera den när importen är klar.
:::

## Läs filen i Monica

Monica läser först igenom hela filen och talar om vad den innehåller. Det här steget skriver ingenting.

::::steps
:::step title="Öppna Importera"
Öppna dina inställningar i Monica och välj **Importera**.
:::

:::step title="Välj filen"
Välj den `.json`-fil du laddade ner i **Filen att importera** och välj sedan **Läs den här filen**. Monica ber först om ditt lösenord eller din passnyckel, eftersom filen innehåller ett helt konto. Filen kan vara upp till 512 MB.
:::

:::step title="Kontrollera vad filen innehåller"
Skärmen **Importera från Monica 4** öppnas. Under **Vad filen innehåller** räknar Monica varje sorts sak i filen: kontakter, påminnelser, anteckningar, aktiviteter, relationer och så vidare. Där något inte följer med anges det bredvid antalet.

::screenshot{label="Skärmen Importera från Monica 4, som säger att filen är läst, med Vad filen innehåller som listar antalet kontakter, påminnelser, samtal, aktiviteter, adresser, anteckningar och andra sorter" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Om Monica inte kan läsa filen säger den varför, och ingenting skrivs. Den vanligaste orsaken är en fil som inte är en JSON-export från Monica Classic, till exempel SQL-exporten. Exportera den igen som JSON och ladda upp den nya filen.

## Varför vissa saker inte följer med

Under **Varför vissa saker inte följer med** anger Monica orsaken och antalet saker som varje orsak gäller. De två du oftast ser är dessa:

- **Samma relation, sedd från andra sidan, följde med en gång.** Monica Classic registrerade varje relation två gånger, en gång från vardera personen. Ross är Emmas förälder, och Emma är Ross barn: Monica registrerar det en gång, och det visas på båda sidorna.
- **Ingenting av den här sorten sparas i ett valv.** Vissa saker hörde till Monica Classic-kontot snarare än till personerna i det, till exempel dess andra användare, dess ändringshistorik och dess påminnelseregler. Monica har ingen plats för dem i ett valv.

Läs den här listan innan du börjar. Om något du bryr dig om står där kan du ändå behålla filen och bestämma senare.

## Välj vart den ska

::::steps
:::step title="Välj ett valv"
Under **Vart filen ska**, i **Valv**, behåller du **Ett nytt valv** för att lägga allt i ett eget valv, och ger det ett namn i **Namn på det nya valvet**. Eller välj ett valv du redan har för att lägga till personerna där.

::screenshot{label="Panelen Vart filen ska, med Ett nytt valv valt, namnet Monica 4 på det nya valvet, Ingen av dem är jag vald under Vilken av de här kontakterna som är du, den återstående lagringen och knappen Starta importen" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Säg vilken kontakt som är du"
I **Vilken av de här kontakterna som är du** väljer du den kontakt som står för dig i Monica Classic, om det finns någon. Den kontakten ansluter till dig i valvet, och inget du redan har registrerat om dig själv skrivs över. Välj annars **Ingen av dem är jag**.
:::

:::step title="Starta importen"
Välj **Starta importen**. Monica visar förloppet och skriver in filen i valvet. Du kan lämna skärmen: Monica skickar ett e-postmeddelande när det är klart.
:::
::::

När din plan tillåter ytterligare ett valv är ett nytt valv det säkrare valet första gången. Allt från Monica Classic hålls samman, och om resultatet inte blev som du ville kan du radera det valvet utan att röra något annat, som @doc(vaults.delete) förklarar.

Om du inte vill fortsätta väljer du **Kassera den här importen** längst ned på skärmen. Den uppladdade filen raderas, och ingenting skrevs till något valv. En fil som du varken startar eller kasserar kasseras efter sju dagar.

:::note
Om du importerar samma fil två gånger varnar Monica dig för att den har importerats tidigare. Att importera den igen lägger till en andra kopia av allt den innehåller.
:::

## Kontrollera vad som följde med

När importen är klar säger skärmen **Importen är klar.** och visar **Det som följde med**, sort för sort, med vad som följde med och vad som utelämnades.

::screenshot{label="Den färdiga skärmen Importera från Monica 4, med tabellen Det som följde med som för varje sort listar hur många som följde med och hur många som utelämnades" src="5-settings.accountImports.show--finished.webp"}

Under **Utelämnat, och varför** listar Monica de saker som inte följde med, var och en med sin orsak. Till exempel utelämnas en påminnelse för ett enstaka datum som redan har passerat, och det gör även foton och dokument när den här Monica inte sparar filer.

Välj **Öppna valvet** för att se dina personer. Du hittar importen igen när som helst under **Tidigare importer**, på skärmen **Importera**.

Om du stoppar en import medan den pågår, med **Stoppa importen**, tar Monica bort allt den hade skrivit hittills, och ditt konto är som det var innan den startade.

## Vad du kan göra härnäst

- Titta igenom dina personer i valvet, som @doc(contacts.list) visar.
- Om samma person redan fanns i Monica hittar @doc(duplicates.review) dem åt dig.
- Läs @doc(concepts.model) för att se hur de personer du tog med dig är organiserade.
