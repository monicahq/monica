---
id: security.assistants
title: Administrer de tilkoblede appene dine
description: Se alle appene du har gitt tilgang til kontoen din, Monica-appen på en telefon eller en KI-assistent, og koble fra dem du ikke lenger bruker.
slug: tilkoblede-apper
section: kontoen-din-og-sikkerhet
last_updated: 2026-12-10
---

# Administrer de tilkoblede appene dine

Noen apper får tilgang til kontoen din ved at de ber deg logge inn og godkjenne dem, i stedet for med en API-nøkkel: Monica-appen på telefonen din, eller en KI-assistent som Claude eller ChatGPT. Hver godkjenning er en tilkobling. Appen handler som deg til den logger ut, går ubrukt i 30 dager, eller du kobler den fra.

Hver app logger inn på samme måte. Monica åpner innloggingssiden sin, du logger inn som du alltid gjør, og deretter spør Monica **Koble** etterfulgt av navnet på appen, med adressen den sender deg tilbake til. Velg **Tillat** bare hvis du selv startet tilkoblingen, siden en app oppgir sitt eget navn. Monica spør om dette hver gang en app kobler til, også en du har tillatt før.

For å koble til appen på telefonen, se @doc(security.mobile-app). [MCP-veiledningen](/docs/mcp) forklarer hvordan du kobler til en assistent.

## Se de tilkoblede appene dine

Åpne innstillingene dine og velg **Sikkerhet og tilgang**. Under **Hva som handler som deg** åpner du **Tilkoblede apper**. Den viser hver tilkobling, de nyeste først. Telefonen din vises for eksempel som **Pixel 9**, etterfulgt av **Monica for mobile**, hva den kan gjøre, når den koblet til og når den sist ble brukt. En assistent vises under sitt eget navn. Når ingenting er tilkoblet, står det **Ingen app tilkoblet**.

Hver innlogging er en egen tilkobling. To telefoner er to linjer, og en assistent du har koblet til to ganger, er også to linjer. En app som bruker en API-nøkkel i stedet, står under **API-nøkler**. Se @doc(security.api-keys).

:::note
En assistent du koblet til før tilkoblinger ble listet, vises som én linje for all tilgangen sin. Den virker fortsatt, og når du kobler den fra, kuttes all tilgangen.
:::

## Koble fra en app

Gjør dette når du mister en telefon, selger den eller ikke lenger bruker en assistent.

:::warning
Appen mister tilgangen med én gang og må spørre deg på nytt før den kan komme tilbake.
:::

::::steps
:::step title="Start"
Velg **Koble fra** på appen.
:::

:::step title="Bekreft"
Monica sier at appen mister tilgangen med én gang og at de andre tilkoblingene dine forblir som de er. Velg **Koble fra**. Monica ber deg først bekrefte at det er deg.
:::
::::

Monica sier at appen er koblet fra. De andre telefonene dine, assistentene dine og API-nøklene dine fortsetter å virke. Å logge ut fra appen gjør det samme for akkurat den tilkoblingen.

## Når en assistent melder om et problem

Når et verktøy i Monica svikter, mangler eller villeder en assistent, kan assistenten sende en rapport til administratorene for din Monica, slik at de kan rette verktøyet. Den blir bedt om å beskrive forespørselen din med egne ord og utelate navn, datoer og andre detaljer fra hvelvene dine. Rapporten sier hvilken konto den kom fra.

Hver rapport vises i kontologgen din, og kallet vises i integrasjonsaktiviteten din.

## Se hva en app eller en nøkkel gjorde

Åpne innstillingene dine, velg **Sikkerhet og tilgang**, åpne **Tilkoblede apper**, og velg deretter **Se integrasjonsaktivitet**. Den viser hver forespørsel en API-nøkkel, en tilkoblet app eller en assistent har sendt til kontoen din, de nyeste først, også det den bare leste og det Monica avviste. Velg **Aktivitet** ved siden av en nøkkel eller en app for å se bare forespørslene den har sendt.

Hver forespørsel sier hvilken nøkkel eller app som sendte den, hva den ba om, hvordan den endte og hvor lang tid den tok. Fold den ut for å se internettadressen den kom fra og endringene den gjorde, som også vises i @doc(account.logs). En app eller en nøkkel du har fjernet, beholder navnet sitt her, merket **Ikke lenger tilkoblet**.

Monica oppbevarer bare identifikatorene til postene en forespørsel nevnte, aldri det den sendte eller mottok. Forespørsler fjernes etter 90 dager, eller den perioden instansen din bestemmer.
