---
id: customise.possession-valuations
title: Registrera vad en ägodel är värd
description: Registrera uppskattningar av vad en ägodel är värd, var och en med sitt datum, och läs hur dess värde har förändrats över åren.
slug: registrera-vad-en-agodel-ar-vard
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Registrera vad en ägodel är värd

En värdering anger vad en av dina @doc(customise.possessions, "ägodelar") var värd en viss dag, och varifrån det beloppet kommer: din egen uppskattning, en expertvärdering, en försäkringsdeklaration, ett auktionsresultat, en jämförbar annons eller ett bud du fått. Den senaste värderingen efter datum är vad ägodelen är värd nu.

Monica Geller uppskattade sin mormors ring till 1 500 USD år 2019, utifrån annonser för liknande ringar. I mars 2026 expertvärderade en juvelerare den till 2 100 USD. Hon registrerar båda, och expertvärderingen blir ringens nuvarande värde.

Öppna en ägodel och välj **Värderingar** i listan över dess avsnitt. Siffran bredvid anger hur många värderingar den innehåller.

## Varför värderingar aldrig redigeras

Varje värdering sparas precis som du registrerade den, så listan visar hur värdet har förändrats över åren. För att rätta ett belopp registrerar du en ny värdering i stället för att ändra den gamla. En värdering daterad före den nuvarande hamnar i historiken, och det nuvarande värdet blir kvar där det är.

Använd en värdering varje gång någon sätter ett belopp på ägodelen. Det **Uppgivet värde** du anger när du lägger till en ägodel är vad det skulle kosta att ersätta den. När ägodelen väl har en värdering tar värderingen dess plats överallt där ett nuvarande värde visas.

## Läs vad den är värd

Överst i avsnittet läses värdet tillbaka:

- **Nuvarande värde**: beloppet i den senaste värderingen, med dess sort och datum.
- **Ändring jämfört med den förra**: hur mycket det gick upp eller ner sedan värderingen före.
- **Försäkrad för**: vad dess aktiva @doc(customise.possession-insurance, "försäkringspost") täcker. När det är mindre än det nuvarande värdet står det hur mycket.

Två belopp jämförs bara när de är i samma valuta. Ingenting räknas någonsin om.

Ägodelens **Översikt** visar samma nuvarande värde, varifrån det kommer och hur det förändrades, med en länk för att registrera ett nytt. Avsnittet **Försäkring** jämför också försäkringsvärdet med det.

## Registrera en värdering

::::steps
:::step title="Öppna formuläret"
Välj **Registrera en värdering** i **Värderingar**. Du kan också välja **Registrera en värdering** i menyn bredvid **Redigera**, överst på ägodelen.

::screenshot{label="Sidan Värderingar för Förlovningsringen, med knappen Registrera en värdering och dess historik med tre värderingar" src="1-possessions.valuations.index.webp"}
:::

:::step title="Ange varifrån beloppet kommer"
Välj en **Sort**, det **Datum** beloppet gäller för och en **Säkerhet** om du vet hur säker den är: säker, sannolik eller osäker.
:::

:::step title="Ange beloppet"
Fyll i **Belopp** och dess **Valuta**. En rad under dem säger vad värderingen ändrar: om den blir det nuvarande värdet och med hur mycket den flyttar det.
:::

:::step title="Spara den"
Lägg till vem som gav beloppet, hur, ett referensnummer, en länk där det kan kontrolleras, en anteckning, eller ett intyg eller en annons om du vill, och välj sedan **Lägg till värdering**.
:::
::::

Sorten, datumet, beloppet och dess valuta är obligatoriska.

## Läs historiken

Värderingarna listas med den nyaste först, och den som ger det nuvarande värdet är markerad **Nuvarande värde**. Varje värdering anger sin sort, sitt datum, vem som gav den, sitt belopp och hur det förändrades jämfört med den före, därefter sin säkerhet, sin metod, sin referens, sin källänk, sin anteckning och de dokument som är fästa vid den.

## Radera en

Radera en värdering bara när den registrerades av misstag, till exempel en som angavs två gånger. Välj **Radera**, så säger varningen vad det nuvarande värdet blir när den är borta.

:::warning
Att radera en värdering går inte att ångra, och dokumenten som är fästa vid den försvinner med den.
:::

Välj **Radera** igen för att bekräfta, eller **Behåll den** för att lämna den som den var. Att radera en ägodel raderar dess värderingar.

## Från API:et eller en assistent

Värderingar kan också listas, registreras och raderas via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
