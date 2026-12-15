---
id: security.assistants
title: Administrer dine forbundne apps
description: Se alle de apps, du har givet adgang til din konto, Monica-appen på en telefon eller en AI-assistent, og frakobl dem, du ikke længere bruger.
slug: forbundne-apps
section: din-konto-og-sikkerhed
last_updated: 2026-12-10
---

# Administrer dine forbundne apps

Nogle apps når din konto ved at bede dig logge ind og godkende dem i stedet for med en API-nøgle: Monica-appen på din telefon eller en AI-assistent som Claude eller ChatGPT. Hver godkendelse er en forbindelse. Appen handler som dig, indtil den logger ud, ikke bliver brugt i 30 dage, eller du frakobler den.

Alle apps logger ind på samme måde. Monica åbner appens loginside, du logger ind, som du plejer, og så spørger Monica **Forbind** efterfulgt af appens navn, med den adresse, den sender dig tilbage til. Vælg kun **Tillad**, hvis du selv startede forbindelsen, da en app selv angiver sit navn. Monica spørger om det hver gang en app forbinder, også en, du har tilladt før.

For at forbinde appen på din telefon, se @doc(security.mobile-app). [MCP-vejledningen](/docs/mcp) forklarer, hvordan du forbinder en assistent.

## Se dine forbundne apps

Åbn dine indstillinger, og vælg **Sikkerhed og adgang**. Under **Hvad der handler som dig**, åbn **Forbundne apps**. Den viser hver forbindelse, den nyeste først. Din telefon vises for eksempel som **Pixel 9**, efterfulgt af **Monica for mobile**, hvad den må, hvornår den blev forbundet, og hvornår den sidst blev brugt. En assistent vises under sit eget navn. Når intet er forbundet, siger den **Ingen app forbundet**.

Hvert login er en forbindelse for sig. To telefoner er to linjer, og en assistent, du har forbundet to gange, er også to linjer. En app, der bruger en API-nøgle i stedet, står under **API-nøgler**. Se @doc(security.api-keys).

:::note
En assistent, du forbandt, før forbindelser blev listet, vises som én linje for al sin adgang. Den virker stadig, og når du frakobler den, afskæres al dens adgang.
:::

## Frakobl en app

Gør det, når du mister en telefon, sælger den eller ikke længere bruger en assistent.

:::warning
Appen mister adgangen med det samme og skal spørge dig igen, før den kan komme tilbage.
:::

::::steps
:::step title="Start"
Vælg **Frakobl** ved appen.
:::

:::step title="Bekræft"
Monica siger, at appen mister adgangen med det samme, og at dine andre forbindelser forbliver, som de er. Vælg **Frakobl**. Monica beder dig først bekræfte, at det er dig.
:::
::::

Monica siger, at appen er frakoblet. Dine andre telefoner, dine assistenter og dine API-nøgler virker stadig. Når du logger ud fra appen, sker det samme for den ene forbindelse.

## Når en assistent melder et problem

Når et værktøj i Monica svigter, mangler eller vildleder en assistent, kan assistenten sende en rapport til administratorerne af din Monica, så de kan rette værktøjet. Den bliver bedt om at beskrive din anmodning med egne ord og udelade navne, datoer og andre oplysninger fra dine bokse. Rapporten siger, hvilken konto den kom fra.

Hver rapport vises i din kontologge, og kaldet vises i din integrationsaktivitet.

## Se, hvad en app eller en nøgle gjorde

Åbn dine indstillinger, vælg **Sikkerhed og adgang**, åbn **Forbundne apps**, og vælg derefter **Se integrationsaktivitet**. Den viser hver anmodning, en API-nøgle, en forbundet app eller en assistent har sendt til din konto, den nyeste først, også det, den kun læste, og det, Monica afviste. Vælg **Aktivitet** ved en nøgle eller en app for kun at se dens anmodninger.

Hver anmodning siger, hvilken nøgle eller app der sendte den, hvad den bad om, hvordan den endte, og hvor lang tid den tog. Fold den ud for at se den internetadresse, den kom fra, og de ændringer, den foretog, som også vises i @doc(account.logs). En app eller en nøgle, du har fjernet, beholder sit navn her, markeret **Ikke længere forbundet**.

Monica gemmer kun identifikatorerne for de poster, en anmodning nævnte, aldrig hvad den sendte eller modtog. Anmodninger fjernes efter 90 dage eller den periode, din instans angiver.
