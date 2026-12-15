---
id: security.passkeys
title: Lägg till och ta bort passnycklar
description: Lägg till en passnyckel på ditt konto, ge den ett namn du känner igen och ta bort den när du inte längre använder den enheten.
slug: passnycklar
section: ditt-konto-och-din-sakerhet
last_updated: 2026-11-01
---

# Lägg till och ta bort passnycklar

En passnyckel förvaras på din mobil, din dator eller en säkerhetsnyckel och låses upp med ditt fingeravtryck, ditt ansikte eller enhetens PIN-kod. Det finns inget att skriva, så inget kan nätfiskas. När du har lagt till en kan du @doc(signin.passkey, "logga in med den").

Passnycklar kräver en säker anslutning, en adress som börjar med `https`. Utan en säger raden **Passnycklar** i dina säkerhetsinställningar **Inte tillgänglig**, och när den öppnas förklarar den varför och erbjuder inget mer.

## Lägg till en passnyckel

::::steps
:::step title="Öppna dina säkerhetsinställningar"
Öppna dina inställningar och välj **Säkerhet och åtkomst**.
:::

:::step title="Lägg till den"
Öppna **Passnycklar**, under **Inloggning**, och välj **Lägg till en passnyckel**. Monica ber dig först bekräfta att det är du.
:::

:::step title="Bekräfta på din enhet"
Din webbläsare eller enhet ber dig skapa passnyckeln, med ditt fingeravtryck, ditt ansikte eller enhetens lås.
:::
::::

Passnyckeln listas med namnet på enheten den finns på, och när den lades till och användes senast. Monica skickar e-post till dig med ämnet **En passnyckel lades till på ditt Monica-konto**.

Om du stänger enhetens fråga säger Monica **Ingen passnyckel lades till. Frågan avfärdades.** Om den här enheten redan har en säger den **Den här enheten har redan en passnyckel här.**

## Byt namn på en passnyckel

Välj **Byt namn** på passnyckeln, skriv ett namn du känner igen, till exempel `Jobbdator`, och välj **Spara**.

## Ta bort en passnyckel

Välj **Ta bort** på passnyckeln och sedan **Ta bort** igen för att bekräfta. Den enheten loggar inte längre in dig. Monica skickar e-post till dig med ämnet **En passnyckel togs bort från ditt Monica-konto**.

:::warning
Om det är din sista passnyckel och ditt konto saknar lösenord blir en länk som skickas till din e-postadress det enda sättet att logga in. Monica varnar dig innan du tar bort den. Sätt först ett lösenord, som @doc(security.password) visar, om du vill ha ett annat sätt in.
:::

## Logga in bara med passnycklar

Med en passnyckel på en enhet du har kan du ta bort ditt lösenord helt, så att inget återstår att nätfiska. Se @doc(security.password).
