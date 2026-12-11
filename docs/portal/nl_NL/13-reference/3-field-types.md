---
id: reference.field-types
title: Veldtypen
description: Bekijk elk soort veld dat een sjabloon kan bevatten, van korte tekst tot e-mailadressen en telefoonnummers, en wat elk veld opslaat.
slug: veldtypen
section: naslag
last_updated: 2026-12-05
---

# Veldtypen

Elk soort veld dat je aan een sjabloon kunt toevoegen, onder de naam die de bouwer toont. @doc(templates.change) legt uit hoe je er een toevoegt.

## Velden die een antwoord bevatten

| Type | Wat het bevat | Opmerkingen |
| --- | --- | --- |
| **Korte tekst** | Eén regel tekst, tot een lengte die je instelt | |
| **Lange tekst** | Meerdere regels, voor alles wat een alinea nodig heeft | |
| **Getal** | Een getal, met een eigen minimum, maximum en aantal decimalen | |
| **Duur** | Een tijdsduur, getypt in minuten en getoond in weken, dagen, uren en minuten | Van één minuut tot één jaar. Iets wat terugkomt, zoals een bezoek om de drie maanden, is een herinnering |
| **Ja of nee** | Eén selectievakje | |
| **URL** | Een webadres | Wordt gecontroleerd voordat het wordt opgeslagen |
| **E-mail** | Een e-mailadres, en waarvoor het dient, zoals **Thuis** of **Werk** | Wordt gecontroleerd voordat het wordt opgeslagen. Kan iemand identificeren, om duplicaten op te sporen |
| **Telefoon** | Een telefoonnummer, opgeslagen zoals het is geschreven, en waarvoor het dient | Kan iemand identificeren, om duplicaten op te sporen |
| **Adres** | Straat, plaats, postcode en land in één blok, en waarvoor het dient | |
| **Uitklaplijst** | Eén optie uit een waardelijst, in een gesloten menu | Heeft een waardelijst nodig |
| **Keuzerondjes** | Eén optie uit een waardelijst, allemaal tegelijk zichtbaar | Heeft een waardelijst nodig. Werkt het best met minder dan vijf opties |
| **Meerkeuze** | Meerdere opties uit dezelfde waardelijst | Heeft een waardelijst nodig |
| **Datum** | Een exacte dag | Kan een herinnering aansturen |
| **Terugkerende datum** | Een dag die elk jaar terugkomt, zoals een verjaardag | Het jaar mag onbekend zijn. Kan een herinnering aansturen |
| **Relatie naar een record** | Een verwijzing naar een ander record, zoals de verzorger van een huisdier | Jij kiest naar welk soort record het mag verwijzen |
| **Bestand** | Elke upload, beperkt tot de bestandstypen die je toestaat | Telt mee voor de opslag |
| **Afbeelding** | Een upload die als afbeelding bij het record wordt getoond. Hij wordt bewaard zoals hij is geüpload, tenzij wie jouw Monica beheert een formaat heeft ingesteld: een JPEG-, PNG- of WebP-foto die groter is, wordt dan tot dat formaat verkleind en als WebP opgeslagen, zonder de EXIF-gegevens | Telt mee voor de opslag |
| **Profielfoto** | De ene foto die bovenaan het record staat | Telt mee voor de opslag |

## Velden die groeperen of indelen

| Type | Wat het doet |
| --- | --- |
| **Herhaler** | Een groep velden die telkens opnieuw wordt ingevuld, zoals meerdere e-mailadressen of meerdere verzorgers. Een herhaler kan niet in een andere herhaler staan |
| **Kop** | Een titel binnen een sectie |
| **Scheidingslijn** | Een lijn tussen twee groepen velden |
| **Helptekst** | Een opmerking voor wie de sectie invult |

## Opties die elk veld heeft

- **Verplicht**: de sectie kan niet worden opgeslagen zonder dit veld.
- **Gevoelig**: op het scherm verborgen tot het wordt getoond, en niet in deellinks opgenomen tenzij je dat kiest. Zie @doc(concepts.privacy).
- **Uitgelicht**: getoond in de kop van het record, naast de sectie zelf.
- **Helptekst** en **Tijdelijke tekst**: hulp voor wie het veld invult.

Het type van een veld ligt vast zodra het is toegevoegd. Wil je het wijzigen, verwijder dan het veld en voeg een ander toe.

## Nog niet beschikbaar

De bouwer toont ook typen die zijn gemarkeerd met **Later** en die je nog niet kunt kiezen: **Vrije labels**, **Gekwalificeerde relatie**, **Bedrag**, **Volledige naam**, **Beoordeling**, **Opgemaakte tekst**, **Kleur**, **Geografische locatie** en **Berekende waarde**.
