---
id: reminders.how-they-work
title: Hoe herinneringen je bereiken
description: Leer wanneer een herinnering wordt verstuurd, waarom ze een eigen tijdzone houdt en wat haar kan tegenhouden.
slug: hoe-herinneringen-je-bereiken
section: herinneringen-en-meldingen
last_updated: 2026-09-29
---

# Hoe herinneringen je bereiken

Wanneer je precies bericht krijgt, op welk kanaal, en wat een herinnering kan tegenhouden.

## Een herinnering en haar data

Een herinnering is een regel: “De verjaardag van Chandler, elk jaar op 8 april, om 9:00 New Yorkse tijd”. Elke dag waarop de regel valt is een eigen datum, die je apart beantwoordt. Een herinnering die zich herhaalt heeft veel data, en een herinnering die één keer gebeurt heeft één datum.

Monica bewaart niet alle toekomstige data tegelijk. Elke nacht plant ze de data die in de komende maanden vallen, standaard 90 dagen, en voegt er meer toe naarmate de tijd verstrijkt. Daarom toont de **Herinneringen** van de kluis de komende maanden en niet de komende tien jaar.

Als je het schema van een herinnering wijzigt, annuleert Monica de data die ze had gepland en plant ze nieuwe vanuit de nieuwe regel. Data die je al beantwoordde blijven zoals ze waren.

## Op de dag zelf

Een datum is aan de beurt op haar lokale tijd, in de eigen tijdzone van de herinnering. Elke paar minuten verstuurt Monica alles wat aan de beurt is gekomen, één keer op elk kanaal dat je hebt ingeschakeld. Een herinnering voor 9:00 komt dus aan om 9:00, of een paar minuten later.

Er wordt niets vóór de dag verstuurd. Monica waarschuwt je nooit een week voor een verjaardag: wil je tijd om een cadeau te kopen, voeg dan een tweede herinnering toe een week eerder.

## Waarom een herinnering een eigen tijdzone houdt

Elke herinnering staat in de tijdzone die je koos toen je haar toevoegde, en houdt die. Als je van New York naar Londen verhuist, komt de herinnering voor de verjaardag van Chandler nog steeds aan om 9:00 New Yorkse tijd, wat 14:00 is in Londen. Monica doet dit zodat een datum die aan een plek is gebonden nooit verschuift doordat je reisde of een instelling wijzigde. Bewerk de herinnering om haar een andere zone te geven.

## Als een kanaal faalt

Als een kanaal een melding niet aanneemt, probeert Monica het opnieuw, standaard in totaal drie pogingen. Als er op dat kanaal meerdere keren achter elkaar niets doorkomt, standaard vijf, schakelt Monica het kanaal uit en e-mailt je met als onderwerp **Telegram is uitgeschakeld**, of de naam van het kanaal dat faalde, en zegt wat er terugkwam. Er gaat niets verloren: zet de instellingen goed, schakel het kanaal weer in, en het verstuurt weer meldingen. @doc(notifications.channels) laat zien waar.

De aantallen op deze pagina zijn standaardwaarden. Wie de Monica beheert die jij gebruikt, kan ze wijzigen.

## Stille uren en een dagelijks overzicht

Monica kan meldingen tegenhouden tijdens stille uren, zoals de nacht, en ze versturen als die uren voorbij zijn. Ze kan ook de meldingen van een dag samenvoegen tot één overzicht, verstuurd op het uur dat je kiest, in plaats van één bericht per melding.

Beide worden vandaag via de [API](/docs/api) ingesteld. Er is nog geen scherm in de app waarmee je ze wijzigt.

## Wat een herinnering stopt

- **Je beantwoordt de datum.** Alles wat nog op verzending wachtte voor die datum vervalt. @doc(reminders.answer) legt antwoorden uit.
- **Je verwijdert de herinnering.** Er wordt niets meer verstuurd.
- **Het contact wordt verwijderd.** Hun herinneringen stoppen met hen.
- **De datum die ze las verdwijnt.** Een verjaardagsherinnering stopt als de verjaardag wordt gewist, en je kunt een nieuwe bouwen als je de datum opnieuw invult. Ze stopt ook als het veld uit het sjabloon van het contact verdwijnt, en begint vanzelf opnieuw als het veld terugkomt.
- **Er is geen kanaal ingeschakeld.** Monica blijft je herinneringen vastleggen, en je ziet ze alleen als je de app opent.

## Volgende stappen

- @doc(notifications.channels, "Kiezen hoe je een melding krijgt").
- @doc(reminders.create, "Een herinnering instellen").
