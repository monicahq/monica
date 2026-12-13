---
id: troubleshoot.limit-reached
title: Ik heb een limiet bereikt
description: Zoek de limiet die Monica noemt wanneer ze weigert een kluis, een contact of een bestand toe te voegen, en zie wat je eraan kunt doen.
slug: limiet-bereikt
section: problemen-oplossen
last_updated: 2026-09-29
---

# Ik heb een limiet bereikt

Monica weigert iets toe te voegen en noemt een limiet. De meeste limieten horen bij het gratis pakket op monicahq.com. Een instantie die iemand op een eigen server draait, heeft er geen, behalve de grootte van één bestand en het tempo van verzoeken. @doc(reference.limits) somt elk getal op.

Niets wat al in je account staat, wordt verwijderd wanneer je een limiet bereikt. Monica weigert alleen de volgende toevoeging.

## Het gratis pakket bevat 1 kluis

Je probeerde een tweede kluis te maken. Het gratis pakket op monicahq.com bevat er één. Neem volledige toegang via **Facturering** in je instellingen, of houd iedereen in de kluis die je hebt. @doc(vaults.introduction) legt uit wanneer een tweede kluis helpt.

## Het gratis pakket bevat 30 contacten over alle kluizen heen

Je probeerde een contact toe te voegen boven wat het gratis pakket toestaat. Gedeeltelijke contacten en het contact dat jou voorstelt, tellen niet mee. Je kunt:

- volledige toegang nemen via **Facturering** in je instellingen;
- iemand in plaats daarvan toevoegen als @doc(contacts.add, "gedeeltelijk contact"), wanneer een naam alles is wat je nodig hebt;
- personen die dubbel zijn vastgelegd samenvoegen, zoals @doc(duplicates.merge) laat zien.

## Dit bestand zou het account over de toegestane opslag heen brengen.

Foto’s en bestanden tellen mee voor de opslag van je account: 100 MB in het gratis pakket, en meer met volledige toegang. Verwijder foto’s of bestanden die je niet meer nodig hebt, of neem volledige toegang.

## Een bestand is te groot

Een enkel bestand mag standaard maximaal 10 MB zijn, en de foto van een persoon maximaal 5 MB. Maak het bestand kleiner voordat je het uploadt.

## Te veel serververzoeken

Een script, een telefoon of een assistent heeft namens jou meer dan 60 verzoeken in een minuut verstuurd. De API en de synchronisatie met telefoons delen deze ruimte. Wacht een minuut en laat het script dan langzamer werken. De [API-referentie](/docs/api) legt uit hoe je verzoeken spreidt.

## Wanneer de getallen anders zijn

Wie jouw Monica beheert, kan andere limieten instellen. Doet die dat, dan noemt de melding die je ziet het getal dat voor jou geldt.
