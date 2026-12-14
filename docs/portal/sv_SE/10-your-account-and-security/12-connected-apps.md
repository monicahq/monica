---
id: security.assistants
title: Hantera dina anslutna appar
description: Se alla appar du har gett åtkomst till ditt konto, Monica-appen i en mobil eller en AI-assistent, och koppla bort dem du inte längre använder.
slug: anslutna-appar
section: ditt-konto-och-din-sakerhet
last_updated: 2026-12-10
---

# Hantera dina anslutna appar

Vissa appar når ditt konto genom att be dig logga in och godkänna dem, i stället för med en API-nyckel: Monica-appen i din mobil, eller en AI-assistent som Claude eller ChatGPT. Varje godkännande är en anslutning. Appen agerar som du tills den loggar ut, inte används i 30 dagar eller du kopplar bort den.

Alla appar loggar in på samma sätt. Monica öppnar sin inloggningssida, du loggar in som vanligt, och sedan frågar Monica **Anslut** följt av appens namn, med adressen den skickar dig tillbaka till. Välj **Tillåt** bara om du själv startade anslutningen, eftersom en app anger sitt eget namn. Monica frågar detta varje gång en app ansluter, även en du har tillåtit förut.

För att ansluta appen på din mobil, se @doc(security.mobile-app). [MCP-guiden](/docs/mcp) förklarar hur du ansluter en assistent.

## Se dina anslutna appar

Öppna dina inställningar och välj **Säkerhet och åtkomst**. Under **Vad som agerar som du**, öppna **Anslutna appar**. Den listar varje anslutning, den nyaste först. Din mobil visas till exempel som **Pixel 9**, följt av **Monica for mobile**, vad den får göra, när den anslöts och när den användes senast. En assistent visas under sitt eget namn. När ingenting är anslutet står det **Ingen app ansluten**.

Varje inloggning är en egen anslutning. Två mobiler är två rader, och en assistent du har anslutit två gånger är också två rader. En app som använder en API-nyckel i stället listas under **API-nycklar**. Se @doc(security.api-keys).

:::note
En assistent som du anslöt innan anslutningar listades visas som en rad för all sin åtkomst. Den fortsätter fungera, och att koppla bort den stänger av allt.
:::

## Koppla bort en app

Gör det när du förlorar en mobil, säljer den eller inte längre använder en assistent.

:::warning
Appen förlorar åtkomsten direkt och måste fråga dig igen innan den kan komma tillbaka.
:::

::::steps
:::step title="Börja"
Välj **Koppla bort** på appen.
:::

:::step title="Bekräfta"
Monica säger att appen förlorar åtkomsten direkt och att dina andra anslutningar förblir som de är. Välj **Koppla bort**. Monica ber dig först bekräfta att det är du.
:::
::::

Monica säger att appen är bortkopplad. Dina andra mobiler, dina assistenter och dina API-nycklar fortsätter fungera. Att logga ut från appen gör detsamma för just den anslutningen.

## När en assistent rapporterar ett problem

När ett verktyg i Monica misslyckas, saknas eller vilseleder en assistent kan assistenten skicka en rapport till administratörerna för din Monica, så att de kan åtgärda verktyget. Den ombeds beskriva din förfrågan med egna ord och utelämna namn, datum och andra uppgifter från dina valv. Rapporten anger vilket konto den kom från.

Varje rapport visas i din kontologg, och anropet visas i din integrationsaktivitet.

## Se vad en app eller en nyckel gjorde

Öppna dina inställningar, välj **Säkerhet och åtkomst**, öppna **Anslutna appar** och välj sedan **Visa integrationsaktivitet**. Den listar varje förfrågan som en API-nyckel, en ansluten app eller en assistent gjorde till ditt konto, den nyaste först, inklusive vad som bara lästes och vad Monica nekade. Välj **Aktivitet** bredvid en nyckel eller en app för att se bara dess förfrågningar.

Varje förfrågan anger vilken nyckel eller app som gjorde den, vad den bad om, hur den slutade och hur lång tid den tog. Veckla ut den för att se internetadressen den kom från och ändringarna den gjorde, som också visas i @doc(account.logs). En app eller en nyckel du har tagit bort behåller sitt namn här, märkt **Inte längre ansluten**.

Monica sparar bara identifierarna för de poster en förfrågan nämnde, aldrig det som skickades eller togs emot. Förfrågningar tas bort efter 90 dagar, eller den period din instans anger.
