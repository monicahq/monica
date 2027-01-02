---
id: tasks.overview
title: Bijhouden wat je moet doen
description: Bewaar taken bij de personen en dingen waar ze over gaan, via een assistent of de API, en laat een herinnering ze voor je aanmaken.
slug: taken
section: kluizen
last_updated: 2027-01-01
---

# Bijhouden wat je moet doen

Een taak is iets wat je van plan bent te doen: een tafel reserveren voor Monica’s verjaardag, Ross zijn boek terugsturen, de dierenarts bellen over Marcel. Ze staat in een kluis, bij de personen en dingen waar ze over gaat.

:::note
Taken hebben nog geen scherm. Je maakt ze aan en voltooit ze via een assistent die met Monica is verbonden, of via de [API](/docs/api). De pagina **Kluizen** telt hoeveel taken er in elke kluis nog te doen zijn, en de herinneringen over een taak staan bij je andere herinneringen.
:::

## Wat een taak bevat

- **Een titel**, en een langere beschrijving als je wilt.
- **Een dag** waarop ze uiterlijk gedaan moet zijn, of geen. Ze heeft geen tijdstip.
- **Waar ze over gaat**: personen, profielen, groepen, activiteiten, bezittingen, notities of lijsten van dezelfde kluis. Eén taak kan over meerdere daarvan gaan.
- **Wie ze doet.** Dat ben jij, tenzij je om een taak vraagt die aan niemand is toegewezen.
- **Andere taken.** Een taak kan vóór een andere komen, of er gewoon mee verbonden zijn. Monica zegt het je wanneer een taak op een andere wacht, en laat je haar toch voltooien.

## Een assistent vragen

Zodra een assistent is verbonden, zoals @doc(integrations.overview) laat zien, zeg je in gewone woorden wat je wilt:

- “Voeg een taak toe om uiterlijk vrijdag een tafel te reserveren voor Monica’s verjaardag, over Monica.”
- “Wat moet ik deze week doen in mijn kluis Vrienden?”
- “Ik heb de tafel gereserveerd. Markeer de taak als gedaan.”

## Voltooien, annuleren of verwijderen

**Voltooi** een taak zodra ze gedaan is. **Annuleer** haar als je ervan hebt afgezien en er een spoor van wilt bewaren. In beide gevallen kun je haar heropenen.

:::warning
Een verwijderde taak gaat niet naar de prullenbak. Ze is voorgoed weg, met haar herinneringen. Waar ze over ging, blijft.
:::

## Aan een taak herinnerd worden

Een taak kan zoveel herinneringen hebben als je wilt, elk op een eigen dag. Ze bereiken je via je gewone kanalen, zoals @doc(reminders.how-they-work) uitlegt. De taak voltooien of annuleren legt ze het zwijgen op. Haar heropenen brengt de data die nog komen terug.

## Een herinnering de taak laten aanmaken

Sommige herinneringen vragen je elke keer dat ze komen iets te doen. Stel dat de huur van Chandler op de eerste van elke maand betaald moet worden: vraag een assistent om de herinnering een taak te laten aanmaken, en elke maand vind je een nieuwe, genoemd naar de herinnering, te doen op die dag en over Chandler.

Alleen de data die nog komen maken een taak aan, en nooit twee voor dezelfde dag. De herinnering wijzigen of verwijderen laat de al aangemaakte taken zoals ze zijn.

De datum van de herinnering en de taak ervan worden apart afgesloten. De taak voltooien beantwoordt de datum niet, en @doc(reminders.answer, "de datum beantwoorden") voltooit de taak niet.

Een herinnering die een als gevoelig gemarkeerd veld leest, maakt taken aan die evenveel zeggen als het veld. Een assistent ziet ze nooit, en een script ziet ze alleen met een API-sleutel die als gevoelig gemarkeerde velden mag lezen.

## Taken in een export

Wanneer je je account exporteert, gaan de taken mee: hun status, hun geschiedenis, waar ze over gaan, hun volgorde en hun herinneringen. Het bestand importeren brengt ze terug, met een paar uitzonderingen die de import voor je opsomt:

- De koppelingen met bezittingen, notities en lijsten worden weggelaten, omdat een export die nog niet bevat.
- Iemand anders aan wie een taak was toegewezen, wordt weggelaten. Wat aan jou was toegewezen, blijft van jou.
- Een herinnering voor één dag die al voorbij is, wordt weggelaten.

## Volgende stappen

- @doc(integrations.overview, "Een assistent of een script verbinden").
- @doc(reminders.create) over een persoon.
