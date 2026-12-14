---
id: customise.possession-provenance
title: Registrera var en ägodel kommer ifrån
description: Registrera var en ägodel tillverkades, vem som har ägt eller haft den och vad som styrker det, i den ordning det hände.
slug: registrera-var-en-agodel-kommer-ifran
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Registrera var en ägodel kommer ifrån

Proveniensen för en av dina @doc(customise.possessions, "ägodelar") är dess historia: var den tillverkades, vem som har ägt den, vem som haft den en tid och vad som styrker det. Varje ögonblick i den historien är en händelse, och händelserna läses i den ordning de hände.

Monica Geller har kvar sin mormors ring. Den tillverkades i New York omkring 1940, hennes mormor testamenterade den till hennes mamma 1985, och hennes mamma gav den till henne inför hennes bröllop 2001. En juvelerare intygade den 2026. Det är fyra händelser: ett ursprung, ett arv, en gåva och en autentisering.

Öppna en ägodel och välj **Proveniens** i listan över dess avsnitt. Siffran bredvid anger hur många händelser den innehåller.

## Vad som hör hit, och vad som inte gör det

Proveniens registrerar vem som hade ägodelen och hur det är känt. Den innehåller inga pengar. När ett ögonblick kostade något, till exempel ett köp, registrerar du priset som en @doc(customise.possession-transactions, "transaktion") och länkar händelsen till den. Händelsen visar då transaktionens summa, och ett pris skrivs aldrig in två gånger.

Använd en händelse för allt som berättar historien: ursprunget, ett köp, en gåva, ett arv, en försäljning, en vistelse hos någon annan, en förlust och ett återfinnande, ett intyg, en utställning, ett omnämnande i en katalog.

## Läs historien

Överst i avsnittet sammanfattas händelserna:

- **Ursprung**: var ägodelen tillverkades, läst från dess ursprungshändelse, med dess datum och om den är verifierad.
- **Ägarkedja**: hur många ägare som är kända, namngivna i ordning. De kommer från **Till** i ägarhändelserna.
- **Verifierad**: hur många händelser som stöds av en post, och hur många som bara vilar på minnet.

Händelserna följer, den äldsta först. En händelse vars datum är okänt kommer sist. Varje händelse anger sitt datum, sin sort, om den är verifierad, sin titel, vem den gick från och till och var, och sin beskrivning, referens och källänk när det finns några. En länkad händelse visar också sin transaktion och vad den kostade. Välj den för att öppna **Transaktioner**.

Välj **Alla händelser**, **Ägande**, **Innehav** eller **Äkthet** ovanför listan för att se en sort i taget.

## Lägg till en händelse

::::steps
:::step title="Öppna formuläret"
Välj **Lägg till en händelse** i **Proveniens**.

::screenshot{label="Sidan Proveniens för Förlovningsringen, med knappen Lägg till en händelse och tre händelser i listan" src="1-possessions.provenance.index.webp"}
:::

:::step title="Ange vad som hände"
Välj en **Sort** och ge den sedan en **Titel** om du vill. Lämnad tom får händelsen namnet på sin sort.
:::

:::step title="Ange när, så exakt du vet"
Välj en **Datumprecision**: ett exakt datum, en månad och ett år, ett år, omkring ett år eller okänt. Datumfältet ändras för att passa, och en händelse omkring ett år visas som ”Omkring 1940”.

::screenshot{label="Formuläret för provenienshändelsen, ifyllt med förlovningsringens ursprung, tillverkad för hand i New York omkring år 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Ange vem och var"
Fyll i **Från**, **Till** och **Plats**, en beskrivning av vad som hände och hur det är känt, ett referensnummer och en källänk.
:::

:::step title="Länka och spara den"
Välj en **Länkad transaktion** när ögonblicket kostade något, kryssa i **Den här händelsen har verifierats** när ett dokument, en post eller en expert bekräftar den, och välj sedan **Lägg till händelse**.
:::
::::

Bara sorten och datumprecisionen är obligatoriska. Enbart familjeminnen förblir overifierade: kryssa i rutan när en post stöder dem.

## Ändra eller radera en händelse

Välj **Redigera** på en händelse för att rätta den. Den flyttas till sin nya plats i listan när dess datum ändras.

Välj **Radera** för att ta bort en händelse som registrerades av misstag. Transaktionen den är länkad till finns kvar i **Transaktioner**.

:::warning
Att radera en händelse går inte att ångra.
:::

Välj **Radera** igen för att bekräfta, eller **Behåll den** för att lämna den som den var. Att radera en transaktion behåller de händelser som är länkade till den, utan länken. Att radera en ägodel raderar dess händelser.

## Från API:et eller en assistent

Händelser kan också listas, registreras, ändras och raderas via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
