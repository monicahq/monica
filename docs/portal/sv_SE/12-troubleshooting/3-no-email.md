---
id: troubleshoot.no-email
title: Jag får inga e-postmeddelanden
description: Kontrollera skräppostmappen, adressen och loggen Skickade e-postmeddelanden för att ta reda på varför ett e-postmeddelande om inloggning, lösenord eller påminnelse inte kom fram.
slug: jag-far-inga-e-postmeddelanden
section: felsokning
last_updated: 2026-12-20
---

# Jag får inga e-postmeddelanden

Ett e-postmeddelande du väntade dig från Monica kom inte fram: en inloggningslänk, en lösenordslänk, en bekräftelse eller en påminnelse.

## Kontrollera på din sida

1. **Vänta en minut.** E-postmeddelanden kan ta en stund.
2. **Titta i skräppostmappen**, och i alla andra mappar som ditt e-postprogram sorterar meddelanden i.
3. **Kontrollera adressen.** Öppna dina inställningar och välj **Profil**. Monica skriver till adressen som visas där, och bara den.
4. **Be om en ny.** En ny länk ersätter den gamla, så öppna det senaste e-postmeddelandet.

## Kontrollera om Monica skickade det

Om du kan logga in öppnar du dina inställningar, väljer **Loggar** och tittar på **Skickade e-postmeddelanden**. @doc(account.logs) förklarar det.

- **E-postmeddelandet står som Levererad.** Din e-postleverantör tog emot det. Titta i skräpposten igen, eller fråga din e-postleverantör.
- **Det står som Studsade.** Det gick inte att leverera. Kontrollera adressen i din profil.
- **Det står som På väg.** Monica skickade det. Vissa instanser får aldrig veta vad som hände sedan, så det här kan förbli så även för ett e-postmeddelande som kom fram.
- **Det står inte alls.** Det skickades aldrig. Nästa avsnitt är till för den som driver din Monica.

## För den som driver instansen

När inga e-postmeddelanden skickas alls kontrollerar du det här, i ordning:

1. **En kökörare körs och betjänar köerna `high` och `low`.** Varje e-postmeddelande Monica skickar väntar i kön `high`, utom testmeddelandet för en aviseringskanal, som skickas direkt, och den dagliga sammanfattningen och e-postmeddelandet **Håll kontakten**, som skickas från kön `low`. Utan en kökörare som bearbetar de köerna skickas ingenting.
2. **En e-posttjänst är konfigurerad.** Kontrollera instansens e-postinställningar, i miljön eller på administratörens konfigurationsskärm.
3. **E-postsändaren skriver inte till loggen.** Med `log`-sändaren skrivs e-postmeddelanden till programloggen i stället för att skickas. Det är användbart på en utvecklingsdator, och aldrig vad du vill ha i drift.

Ett påminnelsemeddelande kräver också att schemaläggaren körs varje minut, som @doc(troubleshoot.reminder-not-received) förklarar.

På monicahq.com kontaktar du oss om ett e-postmeddelande du väntar dig fortsätter utebli.
