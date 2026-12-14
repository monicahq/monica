---
id: security.api-keys
title: Skapa en API-nyckel
description: Skapa en nyckel som låter ett skript, en AI-assistent eller mobilens adressbok agera som du, och lär dig varför Monica visar den bara en gång.
slug: api-nycklar
section: ditt-konto-och-din-sakerhet
last_updated: 2026-11-20
---

# Skapa en API-nyckel

En API-nyckel låter ett skript, en AI-assistent eller kontaktappen i din mobil agera som du, med exakt den åtkomst du har. @doc(integrations.overview) förklarar vilken av dem du behöver.

## Skapa en nyckel

::::steps
:::step title="Öppna dina säkerhetsinställningar"
Öppna dina inställningar, välj **Säkerhet och åtkomst**, öppna **API-nycklar** under **Vad som agerar som du** och välj **Skapa nyckel**.

::screenshot{label="Avsnittet API-nycklar i säkerhetsinställningarna, med en knapp Skapa nyckel och inga nycklar ännu" src="1-settings.security.index.webp"}
:::

:::step title="Ge den ett namn"
I **Namn**, skriv något du känner igen om ett år, till exempel `Mobilens adressbok` eller skriptets namn.
:::

:::step title="Ange vad som ska använda den"
I **Vad som ska använda den här nyckeln**, välj **Personligt skript** eller **AI-assistent**. Det skiljer bara dina nycklar åt i listan och i dina loggar. Det ändrar ingenting i vad nyckeln når.
:::

:::step title="Bestäm om känsliga fält"
Lämna **Låt den här nyckeln läsa värdena i fält som är märkta som känsliga** avstängd om inte en enhet behöver dem. En adressbok i en mobil kan läsas av de andra apparna på den.
:::

:::step title="Skapa den"
Välj **Skapa nyckel**. Monica ber dig först bekräfta att det är du.
:::
::::

:::warning
Kopiera nyckeln nu, med **Kopiera till urklipp**. Det här är enda gången Monica kan visa den: den behåller bara en förvrängd version. Om du förlorar den, återkalla den och skapa en ny.
:::

En nyckel går aldrig ut av sig själv. Listan visar när varje nyckel skapades och användes senast.

## Använd den på din mobil

Öppna **Kontakt- och kalenderappar**, efter **API-nycklar**, för att se adressen. I kontaktappen på din mobil eller dator, använd den adressen, din e-postadress och en API-nyckel som lösenord. Ditt kontolösenord fungerar inte där. [CardDAV och CalDAV](/docs/carddav) går igenom varje enhet.

För skript förklarar [API-referensen](/docs/api) hur du skickar nyckeln.

## Återkalla en nyckel

Välj **Återkalla** på nyckeln och bekräfta sedan. Allt som fortfarande använder den slutar fungera direkt, och nyckeln kan inte återskapas.
