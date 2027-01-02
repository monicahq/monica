---
id: troubleshoot.no-email
title: Jeg får ikke e-poster
description: Sjekk søppelpostmappen, adressen din og loggen Sendte e-poster for å finne ut hvorfor en e-post om innlogging, passord eller påminnelse ikke kom frem.
slug: jeg-far-ikke-e-poster
section: feilsoking
last_updated: 2026-12-20
---

# Jeg får ikke e-poster

En e-post du ventet fra Monica kom ikke frem: en innloggingslenke, en passordlenke, en bekreftelse eller en påminnelse.

## Sjekk på din side

1. **Vent et minutt.** E-poster kan bruke litt tid.
2. **Se i søppelpostmappen**, og i alle andre mapper e-postprogrammet sorterer meldinger i.
3. **Kontroller adressen.** Åpne innstillingene dine og velg **Profil**. Monica skriver til adressen som står der, og bare den.
4. **Be om en ny.** En ny lenke erstatter den gamle, så åpne den nyeste e-posten.

## Sjekk om Monica sendte den

Hvis du kan logge inn, åpner du innstillingene dine, velger **Logger** og ser på **Sendte e-poster**. @doc(account.logs) forklarer det.

- **E-posten er oppført som Levert.** E-postleverandøren din godtok den. Se i søppelposten igjen, eller spør e-postleverandøren din.
- **Den er oppført som Returnert.** Den kunne ikke leveres. Kontroller adressen i profilen din.
- **Den er oppført som På vei.** Monica sendte den. Noen instanser får aldri vite hva som skjedde videre, så dette kan bli stående selv for en e-post som kom frem.
- **Den er ikke oppført i det hele tatt.** Den ble aldri sendt. Neste avsnitt er for den som driver Monica for deg.

## For den som driver instansen

Når ingen e-post går ut i det hele tatt, sjekker du disse, i rekkefølge:

1. **En køarbeider kjører, og betjener køene `high` og `low`.** Hver e-post Monica sender, venter i køen `high`, bortsett fra testmeldingen til en varslingskanal, som sendes med en gang, og den daglige oppsummeringen og e-posten **Hold kontakten**, som sendes fra køen `low`. Uten en arbeider som behandler disse køene, sendes ingenting.
2. **En e-posttjeneste er konfigurert.** Sjekk e-postinnstillingene til instansen, i miljøet eller på konfigurasjonsskjermen til administratoren.
3. **Postleveransen skriver ikke til loggen.** Med `log`-leveransen skrives e-poster til applikasjonsloggen i stedet for å bli sendt. Det er nyttig på en utviklingsmaskin, og aldri det du vil ha i bruk.

En påminnelsesmelding trenger også at planleggeren kjører hvert minutt, slik @doc(troubleshoot.reminder-not-received) forklarer.

På monicahq.com tar du kontakt med oss hvis en e-post du venter, stadig uteblir.
