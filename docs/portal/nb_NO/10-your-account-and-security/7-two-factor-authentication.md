---
id: security.two-factor
title: Slå på tofaktorautentisering
description: Legg til en sekssifret kode fra en autentiseringsapp i innloggingen, slik at et stjålet passord alene ikke kan åpne kontoen din.
slug: tofaktorautentisering
section: kontoen-din-og-sikkerhet
last_updated: 2026-12-20
---

# Slå på tofaktorautentisering

Et passord kan gjettes, gjenbrukes eller stjeles. Med tofaktorautentisering på ber Monica også om en sekssifret kode fra en app på telefonen din, en kode som endres hvert 30. sekund og ikke kan tas på avstand. Den som får vite passordet ditt, kommer fortsatt ikke inn uten telefonen din.

Du trenger en autentiseringsapp på telefonen, og alle apper duger. En sikkerhetsnøkkel gjør samme jobb uten kode, som forklart nedenfor.

## Slå den på

::::steps
:::step title="Åpne sikkerhetsinnstillingene"
Åpne innstillingene dine og velg **Sikkerhet og tilgang**. Under **Innlogging** åpner du **Tofaktorautentisering**, og ved siden av **Autentiseringsapp** velger du **Slå den på**. Monica ber deg først bekrefte at det er deg.

::screenshot{label="Delen Tofaktorautentisering i sikkerhetsinnstillingene, med en rad Autentiseringsapp og knappen Slå den på" src="1-settings.security.index.webp"}
:::

:::step title="Par appen din"
Legg til en konto i autentiseringsappen din, og pek kameraet mot ruten Monica viser. Uten kamera skriver du inn nøkkelen som vises under **Ikke noe kamera? Skriv dette inn i appen i stedet.**
:::

:::step title="Bekreft at det virker"
Skriv de seks sifrene appen viser i **Sekssifret kode**, og velg **Slå den på**.
:::

:::step title="Lagre gjenopprettingskodene dine"
Monica viser åtte gjenopprettingskoder. Lagre dem nå: de vises bare én gang. @doc(security.recovery-codes) forklarer dem.
:::
::::

Ingenting endres på kontoen din før koden er godtatt, så du kan ikke stenge deg selv ute mens du setter det opp. Hvis Monica sier **Den koden stemmer ikke.**, sjekk at appen viser den gjeldende koden, og prøv igjen.

## Innlogging når den er på

Etter passordet, en innloggingslenke eller en ekstern tjeneste viser Monica **Ett skritt til**. Skriv koden appen viser i **Sekssifret kode**, og velg **Bekreft**.

Monica ber ikke om kode etter en passnøkkel, fordi en passnøkkel allerede beviser både at du har enheten og at du kan låse den opp.

Hvis du har mistet telefonen, skriver du en av gjenopprettingskodene dine i samme felt i stedet. Hver virker én gang.

## Bruk en sikkerhetsnøkkel i stedet for en kode

En sikkerhetsnøkkel er noe du berører i stedet for en kode du skriver: en liten USB- eller NFC-nøkkel, eller fingeravtrykksleseren eller skjermlåsen på datamaskinen eller telefonen. Det er et ekstra trinn etter passordet, akkurat som appen, og du kan bruke den ene, den andre eller begge.

Under **Sikkerhet og tilgang** åpner du **Tofaktorautentisering**, og ved siden av **Sikkerhetsnøkler** velger du **Legg til en sikkerhetsnøkkel**, og følger deretter det nettleseren ber om. Den første nøkkelen du legger til, slår på tofaktorautentisering og gir deg gjenopprettingskoder, på samme måte som appen.

Når du logger inn, tilbyr **Ett skritt til** **Bruk en sikkerhetsnøkkel eller passnøkkel**. Berør nøkkelen din, eller lås opp enheten, når nettleseren ber om det.

Hvis du fjerner den siste nøkkelen og ingen app er paret, slås tofaktorautentisering av, og gjenopprettingskodene dine slutter å virke.

En sikkerhetsnøkkel legger bare til et trinn etter passordet. En passnøkkel erstatter passordet og logger deg inn helt alene: @doc(security.passkeys) forklarer det.

## Slå den av

Under **Sikkerhet og tilgang** åpner du **Tofaktorautentisering**, velger **Slå den av**, og bekrefter.

:::warning
Når du slår den av, glemmes paringen med appen din og gjenopprettingskodene dine. Passordet alene logger deg inn igjen, med mindre du har lagt til en sikkerhetsnøkkel: da spør Monica fortsatt etter den nøkkelen, og gjenopprettingskodene dine virker fortsatt. For å slå den på igjen må du pare appen din på nytt fra begynnelsen.
:::

Monica sender ingen e-post når du slår tofaktorautentisering på eller av.
