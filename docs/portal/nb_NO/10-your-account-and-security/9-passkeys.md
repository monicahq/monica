---
id: security.passkeys
title: Legg til og fjern passnøkler
description: Legg til en passnøkkel på kontoen din, gi den et navn du kjenner igjen, og fjern den når du ikke lenger bruker den enheten.
slug: passnokler
section: kontoen-din-og-sikkerhet
last_updated: 2026-11-01
---

# Legg til og fjern passnøkler

En passnøkkel lagres på telefonen, datamaskinen eller en sikkerhetsnøkkel, og låses opp med fingeravtrykket, ansiktet eller enhetens PIN-kode. Det er ingenting å skrive inn, så ingenting kan fiskes ut av deg. Når du har lagt til en, kan du @doc(signin.passkey, "logge inn med den").

Passnøkler krever en sikker tilkobling, en adresse som begynner med `https`. Uten en sikker tilkobling sier linjen **Passnøkler** i sikkerhetsinnstillingene dine **Ikke tilgjengelig**, og når den åpnes, forklarer den hvorfor og tilbyr ingenting annet.

## Legg til en passnøkkel

::::steps
:::step title="Åpne sikkerhetsinnstillingene"
Åpne innstillingene dine og velg **Sikkerhet og tilgang**.
:::

:::step title="Legg den til"
Åpne **Passnøkler** under **Innlogging**, og velg **Legg til en passnøkkel**. Monica ber deg først bekrefte at det er deg.
:::

:::step title="Bekreft på enheten din"
Nettleseren eller enheten ber deg opprette passnøkkelen, med fingeravtrykk, ansikt eller enhetens lås.
:::
::::

Passnøkkelen står i listen med navnet på enheten den ligger på, og når den ble lagt til og sist brukt. Monica sender deg en e-post med emnet **En passnøkkel ble lagt til på Monica-kontoen din**.

Hvis du lukker enhetens vindu, sier Monica **Ingen passnøkkel ble lagt til. Vinduet ble lukket.** Hvis denne enheten allerede har en, sier den **Denne enheten har allerede en passnøkkel her.**

## Gi en passnøkkel nytt navn

Velg **Gi nytt navn** på passnøkkelen, skriv et navn du kjenner igjen, for eksempel `Jobbmaskin`, og velg **Lagre**.

## Fjern en passnøkkel

Velg **Fjern** på passnøkkelen, og deretter **Fjern** igjen for å bekrefte. Den enheten logger deg ikke lenger inn. Monica sender deg en e-post med emnet **En passnøkkel ble fjernet fra Monica-kontoen din**.

:::warning
Hvis det er den siste passnøkkelen din og kontoen ikke har noe passord, blir en lenke sendt til e-postadressen din den eneste måten å logge inn på. Monica advarer deg før du fjerner den. Opprett først et passord, slik @doc(security.password) viser, hvis du vil ha en annen måte inn.
:::

## Logg inn bare med passnøkler

Med en passnøkkel på en enhet du har, kan du fjerne passordet helt, så det ikke er noe igjen å fiske ut. Se @doc(security.password).
