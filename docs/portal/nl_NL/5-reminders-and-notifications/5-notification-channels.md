---
id: notifications.channels
title: Kiezen hoe je een melding krijgt
description: Schakel de kanalen in de app, e-mail, Telegram en sms in of uit, en stuur een test om te zien wat er aankomt.
slug: meldingskanalen
section: herinneringen-en-meldingen
last_updated: 2026-10-29
---

# Kiezen hoe je een melding krijgt

Een kanaal is een manier waarop Monica je kan bereiken. Elke herinnering die aan de beurt komt, gaat één keer uit op elk kanaal dat je inschakelt, dus je kiest je kanalen één keer, niet per herinnering.

Om ze te zien, open je je instellingen en kies je **Meldingen**.

::screenshot{label="Het instellingenscherm Meldingen, met In de app en E-mail allebei ingeschakeld, elk met een knop Stuur een test en een voorbeeld van wat er aankomt" src="1-settings.notifications.index.webp"}

## De kanalen

- **In de app**. Een kaart schuift rechtsonder in beeld op de pagina waar je bent, en blijft staan tot je hem wegklikt. Hij bereikt je alleen terwijl je Monica gebruikt. Dit staat vanaf het begin aan.
- **E-mail**. Eén e-mail per melding, verstuurd naar het adres waarmee je je aanmeldt. Dit staat vanaf het begin aan.
- **Telegram**. Een bericht in een gesprek met de bot van Monica.
- **Sms**. Een kort sms-bericht naar een telefoonnummer dat je opgeeft.

Telegram en sms verschijnen alleen als wie jouw Monica beheert ze heeft ingesteld. Zie je ze niet, dan biedt jouw instantie ze niet aan.

Elk kanaal draagt de herinneringen die aan de beurt komen, en het dagelijkse overzicht als je dat hebt gevraagd.

## Een kanaal in- of uitschakelen

Gebruik de schakelaar naast de naam van het kanaal. Monica slaat de wijziging meteen op.

Als een kanaal het enige is dat nog werkt, zegt een opmerking eronder dat, want uitschakelen betekent dat er niets je meer bereikt. Je kunt het nog steeds uitschakelen: Monica blijft je herinneringen vastleggen, en je ziet ze als je de app opent.

## Wat uitschakelen van e-mail niet stopt

Het kanaal E-mail draagt alleen herinneringen en het dagelijkse overzicht. E-mails over je account gaan altijd naar het adres waarmee je je aanmeldt, wat dit scherm ook zegt: aanmeldlinks, wachtwoordwijzigingen, beveiligingswaarschuwingen en de e-mail die zegt dat Monica een kanaal heeft uitgeschakeld.

## Controleren of een kanaal werkt

Kies **Stuur een test** bij het kanaal. Monica zegt **Er is een testbericht onderweg.** en verstuurt er een, alleen op dat kanaal. Als het kanaal het weigert, toont Monica wat er terugkwam.

## Telegram verbinden

::::steps
:::step title="De verbinding starten"
Kies bij **Telegram** voor **Telegram verbinden**. Telegram opent een gesprek met de bot van Monica.
:::

:::step title="Het gesprek beginnen"
Begin in Telegram het gesprek met de bot. De bot vertelt Monica waar ze berichten naartoe moet sturen, dus je hoeft niets te typen.
:::

:::step title="De verbinding controleren"
Terug in **Meldingen** zegt Telegram **Verbonden** en staat het voor jou ingeschakeld. Kies **Stuur een test**.
:::
::::

Om later naar een ander Telegram-gesprek te versturen, kies je **Een ander gesprek verbinden**.

## Een telefoon verbinden voor sms

Een sms-aanbieder accepteert elk nummer, ook een verkeerd, dus Monica vraagt je te bewijzen dat het nummer van jou is voordat ze iets verstuurt.

::::steps
:::step title="Het nummer invullen"
Typ bij **Sms** je nummer in **Telefoonnummer**, met landcode, zoals `+1 212 555 0120`.
:::

:::step title="Om een code vragen"
Kies **Stuur me een code**. Monica sms’t een code van zes cijfers naar het nummer.
:::

:::step title="De code terugtypen"
Typ de code bij **De code** en kies **Bevestigen**. Standaard werkt de code 10 minuten, en je hebt vijf pogingen. Als hij verlopen is of je je pogingen hebt gebruikt, kies je **Nog een code sturen**: de nieuwe code vervangt de oude. Je kunt één keer per minuut vragen, en in totaal drie codes voor één nummer.
:::

:::step title="Inschakelen"
Schakel het kanaal in en kies dan **Stuur een test**.
:::
::::

:::warning
Gebruik een nummer dat alleen van jou is. Iedereen die de berichten erop kan lezen, leest alles wat Monica je vertelt.
:::

## Een nummer of een Telegram-gesprek verwijderen

Als je van telefoon wisselt of stopt met Telegram, kies je onder het kanaal **Instelling verwijderen**. Monica vraagt je te bevestigen, wist dan het nummer of vergeet het gesprek en schakelt het kanaal uit. Daar wordt niets meer naartoe verstuurd, ook geen melding die nog wachtte. Om het kanaal weer te gebruiken, stel je het opnieuw in vanaf het begin.

Als sms niet meer wordt aangeboden voor je account, biedt de melding die zegt dat je nummer bewaard blijft **Nummer verwijderen** aan.

## Als Monica een kanaal uitschakelt

Als er op een kanaal meerdere keren achter elkaar niets doorkomt, schakelt Monica het uit en e-mailt je dat. Het kanaal zegt dan **Uitgeschakeld nadat het niet meer werkte**, met wat er terugkwam. Los de oorzaak op, zoals een telefoonnummer dat veranderde, en schakel het dan weer in. @doc(reminders.how-they-work) legt de nieuwe pogingen uit.

## Stille uren en een dagelijks overzicht

Meldingen ’s nachts tegenhouden, of de meldingen van een dag samenvoegen tot één overzicht, wordt vandaag via de [API](/docs/api) ingesteld. Dit scherm wijzigt ze nog niet.

## Volgende stappen

- @doc(notifications.inbox, "Meldingen in de app lezen").
- @doc(reminders.create, "Een herinnering instellen") om je kanalen uit te proberen.
