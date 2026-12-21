---
id: troubleshoot.no-email
title: Jeg modtager ikke e-mails
description: Tjek din spammappe, din adresse og loggen Sendte e-mails for at finde ud af, hvorfor en e-mail om login, adgangskode eller påmindelse ikke kom frem.
slug: jeg-modtager-ikke-e-mails
section: fejlfinding
last_updated: 2026-12-20
---

# Jeg modtager ikke e-mails

En e-mail, du ventede fra Monica, kom ikke frem: et loginlink, et adgangskodelink, en bekræftelse eller en påmindelse.

## Tjek på din side

1. **Vent et minut.** E-mails kan tage et øjeblik.
2. **Kig i din spammappe**, og i enhver anden mappe, dit mailprogram sorterer beskeder i.
3. **Tjek adressen.** Åbn dine indstillinger, og vælg **Profil**. Monica skriver til den adresse, der vises dér, og kun den.
4. **Bed igen.** Et nyt link erstatter det gamle, så åbn den nyeste e-mail.

## Tjek, om Monica sendte den

Hvis du kan logge ind, så åbn dine indstillinger, vælg **Logge**, og se på **Sendte e-mails**. @doc(account.logs) forklarer det.

- **E-mailen står som Leveret.** Din mailudbyder accepterede den. Kig i spam igen, eller spørg din mailudbyder.
- **Den står som Afvist.** Den kunne ikke leveres. Tjek adressen i din profil.
- **Den står som På vej.** Monica sendte den. Nogle instanser får aldrig at vide, hvad der skete derefter, så dette kan blive stående, selv for en e-mail, der kom frem.
- **Den står slet ikke på listen.** Den blev aldrig sendt. Næste afsnit er til den, der driver din Monica.

## Til den, der driver instansen

Når ingen e-mail går ud overhovedet, så tjek disse i rækkefølge:

1. **En køarbejder kører og betjener køerne `high` og `low`.** Hver e-mail, Monica sender, venter på køen `high`, undtagen testbeskeden fra en notifikationskanal, som sendes med det samme, og det daglige resumé og e-mailen **Hold kontakten**, som sendes fra køen `low`. Uden en arbejder, der behandler de køer, sendes intet.
2. **En mailtjeneste er sat op.** Tjek instansens mailindstillinger, i miljøet eller på administratorens konfigurationsskærm.
3. **Maileren skriver ikke til loggen.** Med maileren `log` skrives e-mails til applikationsloggen i stedet for at blive sendt. Det er nyttigt på en udviklingsmaskine og aldrig det, du vil have i drift.

En påmindelses-e-mail kræver også, at planlæggeren kører hvert minut, som @doc(troubleshoot.reminder-not-received) forklarer.

På monicahq.com kan du kontakte os, hvis en e-mail, du venter, bliver ved med at udeblive.
