---
id: notifications.channels
title: Velg hvordan du får varsler
description: Slå kanalene i appen, e-post, Telegram og sms på eller av, og send en test for å se hva som kommer fram.
slug: varslingskanaler
section: paminnelser-og-varsler
last_updated: 2026-10-29
---

# Velg hvordan du får varsler

En kanal er en måte for Monica å nå deg på. Hver påminnelse som forfaller, går ut én gang på hver kanal du slår på, så du velger kanalene dine én gang, ikke for hver påminnelse.

For å se dem åpner du innstillingene dine og velger **Varsler**.

::screenshot{label="Innstillingsskjermen Varsler, med I appen og E-post begge slått på, hver med en knapp Send en test og en forhåndsvisning av det som kommer fram" src="1-settings.notifications.index.webp"}

## Kanalene

- **I appen.** Et kort glir inn nede til høyre på siden du er på, og blir stående til du avviser det. Det når deg bare mens du bruker Monica. Den er på fra starten.
- **E-post.** Én e-post per varsel, sendt til adressen du logger inn med. Den er på fra starten.
- **Telegram.** En melding i en samtale med Monicas bot.
- **Sms.** En kort tekstmelding til et telefonnummer du oppgir.

Telegram og sms vises bare når den som drifter Monica for deg, har satt dem opp. Hvis du ikke ser dem, tilbyr ikke instansen din dem.

Hver kanal formidler påminnelsene som forfaller, og den daglige oppsummeringen hvis du ba om en.

## Slå en kanal på eller av

Bruk bryteren ved siden av kanalens navn. Monica lagrer endringen med en gang.

Når en kanal er den eneste som fortsatt virker, sier et notat under den fra om det, fordi å slå den av betyr at ingenting når deg i det hele tatt. Du kan fortsatt slå den av: Monica fortsetter å registrere påminnelsene dine, og du ser dem når du åpner appen.

## Hva som ikke stoppes når du slår av e-post

Kanalen E-post formidler bare påminnelser og den daglige oppsummeringen. E-poster om kontoen din går alltid til adressen du logger inn med, uansett hva denne skjermen sier: innloggingslenker, passordendringer, sikkerhetsvarsler og e-posten som sier at Monica slo av en kanal.

## Sjekk at en kanal virker

Velg **Send en test** på kanalen. Monica sier **En testmelding er på vei.**, og sender én på bare den kanalen. Hvis kanalen avviser den, viser Monica hva som kom tilbake.

## Koble til Telegram

::::steps
:::step title="Start tilkoblingen"
Under **Telegram** velger du **Koble til Telegram**. Telegram åpner en samtale med Monicas bot.
:::

:::step title="Start samtalen"
I Telegram starter du samtalen med boten. Boten forteller Monica hvor den skal sende, så du trenger ikke skrive noe.
:::

:::step title="Sjekk tilkoblingen"
Tilbake i **Varsler** står det **Tilkoblet** ved Telegram, og den er slått på for deg. Velg **Send en test**.
:::
::::

For å sende til en annen Telegram-samtale senere velger du **Koble til en annen samtale**.

## Koble til en telefon for sms

En sms-leverandør godtar et hvilket som helst nummer, også et feil, så Monica ber deg bevise at nummeret er ditt før den sender noe.

::::steps
:::step title="Skriv inn nummeret"
Under **Sms** skriver du nummeret ditt i **Telefonnummer**, med landskode, for eksempel `+1 212 555 0120`.
:::

:::step title="Be om en kode"
Velg **Send meg en kode**. Monica sender en sekssifret kode som sms til nummeret.
:::

:::step title="Skriv koden tilbake"
Under **Koden** skriver du koden, og velger deretter **Bekreft**. Som standard virker koden i 10 minutter, og du har fem forsøk. Hvis den har utløpt eller du har brukt opp forsøkene, velger du **Send en ny kode**: den nye koden erstatter den gamle. Du kan be om en én gang i minuttet, og tre koder til sammen for ett nummer.
:::

:::step title="Slå den på"
Slå kanalen på, og velg deretter **Send en test**.
:::
::::

:::warning
Bruk et nummer som bare er ditt. Alle som kan lese meldingene på det, leser alt Monica forteller deg.
:::

## Fjern et nummer eller en Telegram-samtale

Når du bytter telefon, eller slutter å bruke Telegram, velger du **Fjern oppsettet** under kanalen. Monica ber deg bekrefte, sletter deretter nummeret eller glemmer samtalen, og slår kanalen av. Ingenting mer sendes dit, ikke engang et varsel som ventet. For å bruke kanalen igjen setter du den opp fra begynnelsen.

Hvis sms ikke lenger tilbys på kontoen din, tilbyr meldingen som sier at nummeret ditt beholdes, **Fjern nummeret**.

## Når Monica slår av en kanal

Hvis ingenting kommer gjennom på en kanal flere ganger på rad, slår Monica den av og sender deg en e-post om det. Kanalen sier da **Slått av etter at den sluttet å virke**, med det som kom tilbake. Rett opp årsaken, for eksempel et telefonnummer som er endret, og slå den på igjen. @doc(reminders.how-they-work) forklarer nye forsøk.

## Stille timer og en daglig oppsummering

Å holde varsler tilbake om natten, eller samle en dags varsler i én oppsummering, settes i dag gjennom [API-et](/docs/api). Denne skjermen endrer dem ikke ennå.

## Neste steg

- @doc(notifications.inbox, "Les varsler i appen").
- @doc(reminders.create, "Opprett en påminnelse") for å prøve kanalene dine.
