---
id: troubleshoot.reminder-not-received
title: En påmindelse kom ikke frem
description: Gennemgå tjekkene i rækkefølge, fra påmindelsens dato og tidszone til dine kanaler, for at finde ud af, hvorfor den ikke kom frem.
slug: en-pamindelse-kom-ikke-frem
section: fejlfinding
last_updated: 2026-09-29
---

# En påmindelse kom ikke frem

Gå disse tjek igennem i rækkefølge. Hvert af dem siger, hvor du skal kigge. @doc(reminders.how-they-work) forklarer hele vejen fra en påmindelse til din indbakke.

## 1. Findes påmindelsen, og er den aktiv?

Åbn kontaktens side, og vælg derefter **Alle påmindelser om …** nederst i panelet **Påmindelser**. Åbn påmindelsen.

- **Dens side siger, at den er stoppet**, for eksempel **Intet sendes, mens posten er slettet** eller **Denne påmindelse har ingen dato at følge**. Dens kontakt blev slettet, eller den dato, den læste, blev ryddet eller taget af skabelonen. @doc(reminders.answer) opregner hvert tilfælde og hvad du skal gøre.
- **Datoen er ikke på listen endnu.** Monica planlægger de kommende måneders datoer hver nat. En påmindelse, du netop har tilføjet til en dag langt ude i fremtiden, viser måske ikke sin dato endnu.

## 2. Blev datoen allerede besvaret?

Når en dato er markeret **Jeg huskede det** eller **Jeg glemte det**, sendes der ikke mere for den. Se i påmindelsens **Historik**.

## 3. Var det den rigtige dag og det rigtige tidspunkt?

En påmindelse kommer på sin dag, på sit lokale tidspunkt, i sin egen tidszone og aldrig før. En påmindelse sat til kl. 9.00 i New York kommer kl. 15.00 i Paris. Åbn påmindelsen med **Redigér** for at se dens **Tidszone**, som @doc(reminders.create) forklarer.

## 4. Er en kanal slået til og fungerer den?

Åbn dine indstillinger, og vælg **Notifikationer**.

- **Alle kanaler er slået fra.** Monica registrerer påmindelsen, men sender ikke noget. Slå en til.
- **En kanal siger, at den blev slået fra.** Intet kom igennem på den flere gange i træk, så Monica holdt op med at bruge den og sendte dig en e-mail. Ret årsagen, og slå den til igen. Se @doc(notifications.channels).
- **Vælg Send en test** på en kanal. Hvis testen kommer frem, virker kanalen.

## 5. Gik den ud?

Vælg **Logge** i dine indstillinger, og derefter **Sendte e-mails**. En påmindelses-e-mail står opført under påmindelsens ordlyd. Hvis den er der, ligger problemet mellem Monica og din indbakke: se @doc(troubleshoot.no-email).

Du kan også sende dig selv en kopi nu: vælg **Mere** på påmindelsen i boksens **Påmindelser**, og derefter **Send mig en test**.

## 6. Stille timer og en daglig oversigt

Hvis du har sat stille timer eller en daglig oversigt op gennem API’et, kan en påmindelse vente, til de stille timer slutter, eller komme inde i oversigten på det tidspunkt, du valgte.

## Til den, der driver instansen

Påmindelser kræver to ting, der kører hele tiden:

- **Planlæggeren**, hvert minut. Den planlægger datoerne hver nat og sender det, der forfalder, hvert femte minut.
- **En køarbejder**, der betjener køerne `high` og `low`.

Hvis planlæggeren ikke kører, sendes aldrig nogen påmindelse, og testbeskeder virker stadig, hvilket gør det let at overse.
