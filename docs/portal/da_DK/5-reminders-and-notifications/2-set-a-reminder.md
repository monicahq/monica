---
id: reminders.create
title: Opret en påmindelse
description: Bed Monica fortælle dig om en person på en dag og et tidspunkt, du vælger, én gang eller efter en tilbagevendende plan.
slug: opret-en-pamindelse
section: pamindelser-og-notifikationer
last_updated: 2027-01-01
---

# Opret en påmindelse

Bed Monica fortælle dig om noget, der har med en person at gøre, på en dag, du vælger, én gang eller igen og igen.

Lad os sige, at Joey har en prøvespilning i næste uge, og du vil huske at spørge ham, hvordan det gik. Du tilføjer en påmindelse på Joeys side, og Monica fortæller dig det på dagen.

En påmindelse, du tilføjer her, hører til en kontakt. En påmindelse om en opgave tilføjes af en assistent eller et script, som @doc(tasks.overview) forklarer. Monica fortæller dig det på selve dagen, på det tidspunkt, du vælger, én gang på hver kanal, du har slået til. Den sender aldrig noget i forvejen.

## Fødselsdage og andre datoer

Du behøver ikke denne side til en fødselsdag. Når du skriver en dato i en kontakts afsnit, for eksempel **Fødselsdag**, sætter du flueben ved **Mind mig om denne dato**, og Monica bygger påmindelsen ud fra selve datoen. @doc(start.first-contact) viser, hvordan. En påmindelse bygget på den måde følger datoen: ændr fødselsdagen, og påmindelsen flytter sig med den. Det samme felt står under hver dato i en profil, for eksempel et kæledyrs fødselsdag: @doc(profiles.add) viser, hvor.

Brug trinnene nedenfor til alt andet.

## Tilføj en påmindelse

::::steps
:::step title="Åbn formularen"
På Joeys side vælger du fanen **Overblik**. I panelet **Påmindelser** vælger du **Tilføj**. En kort formular åbner i panelet.

For den fulde formular vælger du **Alle påmindelser om Joey** nederst i panelet og derefter **Tilføj en påmindelse**.
:::

:::step title="Angiv, hvad den handler om"
Skriv `Spørg Joey, hvordan prøvespilningen gik` i **Hvad der burde stå** (**Hvad skal vi minde dig om?** i den korte formular). Det er teksten i den notifikation, du modtager.

::screenshot{label="Formularen Tilføj en påmindelse, med Hvad der burde stå, Dato, Lokal tid, Hvor ofte og Tidszone" src="1-contacts.reminders.new.webp"}
:::

:::step title="Vælg dagen"
Vælg den første dag, du vil have besked, i **Dato**. Den kan ikke ligge i fortiden, og hvis du vælger i dag, skal det tidspunkt, du vælger, stadig være i fremtiden.
:::

:::step title="Vælg, hvor ofte"
Vælg **Én gang og ikke mere**, **Hver uge**, **Hver måned** eller **Hvert år** i **Hvor ofte** (**Gentag** i den korte formular). For en tilbagevendende påmindelse angiver **Med jævne mellemrum** afstanden: **Hver måned** med `3` giver dig besked hver tredje måned.
:::

:::step title="Vælg tidspunktet"
Vælg i **Lokal tid** den time, du vil have besked. Standarden er 9.00. I den korte formular vælger du **Ændr** ved siden af **Tidspunkt for besked** for at se **Tid** og tidszonen.
:::

:::step title="Tilføj den"
Vælg **Tilføj påmindelsen**, eller **Tilføj påmindelse** i den korte formular.
:::
::::

Monica siger **Påmindelsen er tilføjet.** og viser den i kontaktens panel **Påmindelser** og i boksens **Påmindelser**.

## Tidszoner

Hver påmindelse har sin egen tidszone, sat til din, når du tilføjer den. Den beholder den zone bagefter, selv hvis du senere ændrer din egen tidszone eller rejser. En påmindelse til kl. 9.00 i New York kommer kl. 9.00 i New York, uanset hvor du er.

Vælg en anden zone i **Tidszone**, når dagen hører til et andet sted, for eksempel en vens fødselsdag på den anden side af jorden.

## Ændr eller slet en påmindelse

På kontaktens påmindelsesside åbner du påmindelsens menu og vælger **Redigér**. Du kan ændre alt i formularen. Hvis du ændrer datoen, tidspunktet, tidszonen eller hvor ofte, annulleres de datoer, der stadig mangler, og nye planlægges ud fra den nye plan. Svar, du allerede har givet, bevares.

En påmindelse bygget på et datofelt har ingen egen dato at redigere. Ændr i stedet datoen i kontaktens afsnit, eller fjern fluebenet ved **Mind mig om denne dato** for at stoppe den.

:::warning
Sletning af en påmindelse stopper den. Der sendes ikke mere, og datoer, der stadig venter på et svar, fjernes. De svar, du allerede har givet, bevares. Påmindelsen venter 30 dage i boksens papirkurv, hvor den kan genoprettes.
:::

For at slette den åbner du påmindelsens menu og vælger **Slet** og derefter **Slet påmindelsen**.

## Prøv den før dagen

For at se, hvordan en påmindelse ser ud, når den kommer, åbner du boksens **Påmindelser**, vælger **Mere** på påmindelsen og derefter **Send mig en test** og **Send den**. Monica sender den til dig på e-mail med det samme. Intet andet ændrer sig, og den rigtige kommer stadig på dagen.

## Næste skridt

- @doc(reminders.answer, "Besvar påmindelsen"), når dagen kommer.
- @doc(notifications.channels, "Vælg, hvordan du får besked").
