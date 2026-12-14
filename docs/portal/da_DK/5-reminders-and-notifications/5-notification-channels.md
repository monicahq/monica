---
id: notifications.channels
title: Vælg, hvordan du får besked
description: Slå kanalerne i appen, e-mail, Telegram og sms til eller fra, og send en test for at se, hvad der kommer frem.
slug: notifikationskanaler
section: pamindelser-og-notifikationer
last_updated: 2026-10-29
---

# Vælg, hvordan du får besked

En kanal er en måde, Monica kan nå dig på. Hver påmindelse, der forfalder, går ud én gang på hver kanal, du har slået til, så du vælger dine kanaler én gang, ikke for hver påmindelse.

For at se dem åbner du dine indstillinger og vælger **Notifikationer**.

::screenshot{label="Indstillingsskærmen Notifikationer, med I appen og E-mail begge slået til, hver med en knap Send en test og en forhåndsvisning af, hvad der kommer frem" src="1-settings.notifications.index.webp"}

## Kanalerne

- **I appen.** Et kort glider ind nederst til højre på den side, du er på, og bliver, til du afviser det. Det når dig kun, mens du bruger Monica. Den er slået til fra start.
- **E-mail.** Én e-mail pr. notifikation, sendt til den adresse, du logger ind med. Den er slået til fra start.
- **Telegram.** En besked i en samtale med Monicas bot.
- **Sms.** En kort sms til et telefonnummer, du angiver.

Telegram og sms vises kun, når den, der driver din Monica, har sat dem op. Hvis du ikke kan se dem, tilbyder din instans dem ikke.

Hver kanal leverer de påmindelser, der forfalder, og den daglige oversigt, hvis du har bedt om en.

## Slå en kanal til eller fra

Brug afbryderen ved siden af kanalens navn. Monica gemmer ændringen med det samme.

Når en kanal er den eneste, der stadig virker, siger en note under den det, fordi det at slå den fra betyder, at intet når dig overhovedet. Du kan stadig slå den fra: Monica bliver ved med at registrere dine påmindelser, og du ser dem, når du åbner appen.

## Hvad det ikke stopper, når du slår e-mail fra

Kanalen E-mail leverer kun påmindelser og den daglige oversigt. E-mails om din konto går altid til den adresse, du logger ind med, uanset hvad denne skærm siger: links til at logge ind, ændringer af adgangskoden, sikkerhedsadvarsler og den e-mail, der siger, at Monica har slået en kanal fra.

## Tjek, at en kanal virker

Vælg **Send en test** på kanalen. Monica siger **En testbesked er på vej.** og sender én på den kanal alene. Hvis kanalen afviser den, viser Monica, hvad der kom tilbage.

## Forbind Telegram

::::steps
:::step title="Start forbindelsen"
Vælg **Forbind Telegram** i **Telegram**. Telegram åbner en samtale med Monicas bot.
:::

:::step title="Start samtalen"
Start samtalen med botten i Telegram. Botten fortæller Monica, hvor den skal sende, så der er intet at skrive.
:::

:::step title="Tjek forbindelsen"
Tilbage i **Notifikationer** står der ved Telegram **Forbundet**, og den er slået til for dig. Vælg **Send en test**.
:::
::::

For senere at sende til en anden Telegram-samtale vælger du **Forbind en anden samtale**.

## Forbind en telefon til sms

En sms-udbyder accepterer ethvert nummer, også et forkert, så Monica beder dig bevise, at nummeret er dit, før den sender noget.

::::steps
:::step title="Skriv nummeret"
Skriv dit nummer i **Telefonnummer** under **Sms**, med landekode, for eksempel `+1 212 555 0120`.
:::

:::step title="Bed om en kode"
Vælg **Send mig en kode**. Monica sender en sekscifret kode som sms til nummeret.
:::

:::step title="Skriv koden tilbage"
Skriv koden i **Koden**, og vælg derefter **Bekræft**. Som standard virker koden i 10 minutter, og du har fem forsøg. Hvis den er udløbet, eller du har brugt dine forsøg, vælger du **Send en ny kode**: den nye kode erstatter den gamle. Du kan bede om en én gang i minuttet og tre koder i alt for ét nummer.
:::

:::step title="Slå den til"
Slå kanalen til, og vælg derefter **Send en test**.
:::
::::

:::warning
Brug et nummer, der kun er dit. Enhver, der kan læse beskederne på det, læser alt, hvad Monica fortæller dig.
:::

## Fjern et nummer eller en Telegram-samtale

Når du skifter telefon eller holder op med at bruge Telegram, vælger du **Fjern opsætningen** under kanalen. Monica beder dig bekræfte, sletter derefter nummeret eller glemmer samtalen og slår kanalen fra. Der sendes ikke mere dertil, heller ikke en notifikation, der ventede. For at bruge kanalen igen skal du sætte den op fra bunden.

Hvis sms ikke længere tilbydes på din konto, tilbyder meddelelsen, der siger, at dit nummer bevares, **Fjern nummeret**.

## Når Monica slår en kanal fra

Hvis intet kommer igennem på en kanal flere gange i træk, slår Monica den fra og sender dig en e-mail om det. Kanalen siger så **Slået fra efter at være holdt op med at virke**, med hvad der kom tilbage. Ret årsagen, for eksempel et telefonnummer, der er skiftet, og slå den til igen. @doc(reminders.how-they-work) forklarer genforsøgene.

## Stille timer og en daglig oversigt

At holde notifikationer tilbage om natten eller samle en dags notifikationer i én oversigt indstilles i dag via [API’et](/docs/api). Denne skærm ændrer dem ikke endnu.

## Næste skridt

- @doc(notifications.inbox, "Læs notifikationer i appen").
- @doc(reminders.create, "Opret en påmindelse") for at prøve dine kanaler.
