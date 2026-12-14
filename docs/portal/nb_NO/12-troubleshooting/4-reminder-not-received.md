---
id: troubleshoot.reminder-not-received
title: En påminnelse kom ikke frem
description: Gå gjennom sjekkene i rekkefølge, fra datoen og tidssonen til påminnelsen til kanalene dine, for å finne ut hvorfor den ikke kom frem.
slug: en-paminnelse-kom-ikke-frem
section: feilsoking
last_updated: 2026-09-29
---

# En påminnelse kom ikke frem

Gå gjennom disse sjekkene i rekkefølge. Hver av dem sier hvor du skal se. @doc(reminders.how-they-work) forklarer hele veien fra en påminnelse til innboksen din.

## 1. Finnes påminnelsen, og er den aktiv?

Åpne siden til kontakten, og velg deretter **Alle påminnelser om …** nederst i panelet **Påminnelser**. Åpne påminnelsen.

- **Siden sier at den er stoppet**, for eksempel **Ingenting sendes mens posten er slettet** eller **Denne påminnelsen har ingen dato å følge**. Kontakten ble slettet, eller datoen den leste, ble tømt eller tatt bort fra malen. @doc(reminders.answer) lister hvert tilfelle og hva du kan gjøre.
- **Datoen er ikke oppført ennå.** Monica planlegger datoene for de kommende månedene hver natt. En påminnelse du akkurat la til for en dag langt frem, viser kanskje ikke datoen sin ennå.

## 2. Ble datoen allerede besvart?

Når en dato er markert **Jeg husket det** eller **Jeg glemte det**, sendes ingenting mer for den. Se i **Historikk** til påminnelsen.

## 3. Var det riktig dag og tid?

En påminnelse kommer på dagen sin, på klokkeslettet sitt, i sin egen tidssone, og aldri før. En påminnelse satt til 9:00 i New York kommer klokken 15:00 i Paris. Åpne påminnelsen med **Endre** for å se **Tidssone**, slik @doc(reminders.create) forklarer.

## 4. Er en kanal slått på og fungerer den?

Åpne innstillingene dine og velg **Varsler**.

- **Alle kanaler er av.** Monica registrerer påminnelsen, men sender ingenting. Slå på en.
- **En kanal sier at den ble slått av.** Ingenting kom gjennom på den flere ganger på rad, så Monica sluttet å bruke den og sendte deg en e-post. Rett opp årsaken og slå den på igjen. Se @doc(notifications.channels).
- **Velg Send en test** på en kanal. Hvis testen kommer frem, fungerer kanalen.

## 5. Gikk den ut?

I innstillingene dine velger du **Logger**, deretter **Sendte e-poster**. En påminnelsesmelding er oppført under ordlyden til påminnelsen. Hvis den står der, ligger problemet mellom Monica og innboksen din: se @doc(troubleshoot.no-email).

Du kan også sende deg selv en kopi nå: i **Påminnelser** i hvelvet velger du **Mer** på påminnelsen, deretter **Send meg en test**.

## 6. Stille timer og en daglig oppsummering

Hvis du har satt stille timer eller en daglig oppsummering via API-et, kan en påminnelse vente til de stille timene er over, eller komme som en del av oppsummeringen på timen du valgte.

## For den som driver instansen

Påminnelser trenger to ting som kjører hele tiden:

- **Planleggeren**, hvert minutt. Den planlegger datoene hver natt, og sender det som forfaller hvert femte minutt.
- **En køarbeider** som betjener køene `high` og `low`.

Hvis planleggeren ikke kjører, sendes aldri en påminnelse, og testmeldinger virker fortsatt, noe som gjør det lett å overse.
