---
id: reminders.how-they-work
title: Sådan når påmindelser dig
description: Lær, hvornår en påmindelse sendes, hvorfor den beholder sin egen tidszone, og hvad der kan holde den tilbage.
slug: sadan-nar-pamindelser-dig
section: pamindelser-og-notifikationer
last_updated: 2026-09-29
---

# Sådan når påmindelser dig

Præcis hvornår du får besked, på hvilken kanal, og hvad der kan holde en påmindelse tilbage.

## En påmindelse og dens datoer

En påmindelse er en regel: »Chandlers fødselsdag, hvert år den 8. april, kl. 9.00 New York-tid«. Hver dag, reglen falder på, er en dato for sig, som du besvarer for sig. En påmindelse, der gentages, har mange datoer, og en påmindelse, der sker én gang, har kun én dato.

Monica gemmer ikke alle fremtidige datoer på én gang. Hver nat planlægger den de datoer, der falder i de kommende måneder, som standard 90 dage, og tilføjer flere, efterhånden som tiden går. Derfor viser boksens **Påmindelser** de næste måneder frem for de næste ti år.

Når du ændrer en påmindelses plan, annullerer Monica de datoer, den havde planlagt, og planlægger nye ud fra den nye regel. Datoer, du allerede har besvaret, forbliver, som de var.

## På dagen

En dato forfalder på sit lokale tidspunkt, i påmindelsens egen tidszone. Hvert par minutter sender Monica alt, der er forfaldet, én gang på hver kanal, du har slået til. En påmindelse til kl. 9.00 kommer derfor kl. 9.00 eller et par minutter efter.

Intet sendes i forvejen. Monica advarer dig aldrig en uge før en fødselsdag: hvis du vil have tid til at købe en gave, så tilføj en anden påmindelse en uge tidligere.

## Hvorfor en påmindelse beholder sin egen tidszone

Hver påmindelse er sat i den tidszone, du valgte, da du tilføjede den, og beholder den. Hvis du flytter fra New York til London, kommer Chandlers fødselsdagspåmindelse stadig kl. 9.00 New York-tid, hvilket er kl. 14.00 i London. Monica gør det, så en dato, der er knyttet til et sted, aldrig driver, fordi du rejste eller ændrede en indstilling. Redigér påmindelsen for at give den en anden zone.

## Når en kanal fejler

Hvis en kanal ikke tager imod en notifikation, prøver Monica igen, som standard op til tre forsøg i alt. Hvis intet kommer igennem på den kanal flere gange i træk, som standard fem, slår Monica kanalen fra og sender dig en e-mail med emnet **Telegram er slået fra**, eller navnet på den kanal, der fejlede, og fortæller, hvad der kom tilbage. Intet går tabt: ret indstillingerne, slå kanalen til igen, så leverer den notifikationer igen. @doc(notifications.channels) viser hvor.

Tallene på denne side er standardværdier. Den, der driver den Monica, du bruger, kan ændre dem.

## Stille timer og en daglig oversigt

Monica kan holde notifikationer tilbage i stille timer, for eksempel om natten, og sende dem, når de timer er slut. Den kan også samle en dags notifikationer i én oversigt, sendt på det tidspunkt, du vælger, i stedet for én besked hver.

Begge dele indstilles i dag via [API’et](/docs/api). Ingen skærm i appen ændrer dem endnu.

## Hvad der stopper en påmindelse

- **Du besvarer datoen.** Alt, der stadig venter på at blive sendt for den dato, fjernes. @doc(reminders.answer) forklarer svar.
- **Du sletter påmindelsen.** Der sendes ikke mere.
- **Kontakten er slettet.** Dens påmindelser stopper sammen med den.
- **Den dato, den læste, forsvinder.** En fødselsdagspåmindelse stopper, når fødselsdagen ryddes, og en ny kan bygges, når du skriver datoen igen. Den stopper også, når feltet forlader kontaktens skabelon, og starter igen af sig selv, når feltet kommer tilbage.
- **Ingen kanal er slået til.** Monica bliver ved med at registrere dine påmindelser, og du ser dem kun, når du åbner appen.

## Næste skridt

- @doc(notifications.channels, "Vælg, hvordan du får besked").
- @doc(reminders.create, "Opret en påmindelse").
