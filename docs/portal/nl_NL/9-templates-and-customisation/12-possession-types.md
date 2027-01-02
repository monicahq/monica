---
id: customise.possession-types
title: Beschrijf wat je bezit
description: Stel de soorten dingen in die je bezit en de gegevens die elk soort bevat, gedeeld door elke kluis van je account.
slug: bezittingstypen
section: sjablonen-en-aanpassen
last_updated: 2026-12-20
---

# Beschrijf wat je bezit

Een bezittingstype is een soort ding dat je bezit, zoals **Boeken**, **Auto’s** of **Muziekinstrumenten**. Het bepaalt welke gegevens een ding van dat soort bevat: een auteur, een kenteken, een stemming. Typen horen bij je account, dus elke kluis ziet dezelfde.

Open je instellingen en kies onder **Bezittingen** de optie **Bezittingstypen**.

## De typen waarmee je begint

Je account wordt geleverd met 25 kant-en-klare typen, elk met velden die erbij passen en een pictogram van dat soort: **Boeken**, **Strips**, **Vinylplaten**, **Munten**, **Wijn**, **Auto’s**, **Fietsen**, **Huishoudapparaten**, **Elektronica en computers**, **Meubels**, **Juwelen**, **Muziekinstrumenten**, **Woningen** en meer. **Anders** heeft helemaal geen veld, voor alles wat nergens anders past.

Ze zijn geschreven in de taal die je bij het aanmelden hebt gekozen. Ze zijn van jou, net als elk type dat je zelf aanmaakt: geef ze een andere naam, wijzig hun velden of verwijder de typen die je niet nodig hebt. Een type dat je verwijdert, komt niet terug.

Een type beschrijft een soort ding. Waar de dingen worden bewaard, staat in de aparte lijst met @doc(customise.locations, "locaties"), en de dingen zelf zijn je @doc(customise.possessions, "bezittingen").

## Een type toevoegen

::::steps
:::step title="Maak het aan"
Kies **Nieuw type**. Er opent een type met de naam **Naamloos type**.
:::

:::step title="Geef het een naam"
Typ bij **Naam** `Kantoorapparatuur` en verlaat daarna het veld. Kies een kleur onder **Kleur** en een pictogram onder **Pictogram**. Een type zonder pictogram toont een blanco pagina.
:::

:::step title="Voeg de velden toe"
Kies **Een veld toevoegen**. Er verschijnt een tekstveld. Geef het de naam `Serienummer`. Kies nogmaals **Een veld toevoegen** voor `Staat`, stel het **Soort** in op **Keuze uit een lijst** en voeg de keuzes `Nieuw`, `Gebruikt` en `Kapot` toe.

::screenshot{label="Het bezittingstype Elektronica en computers, met de naam, de kleur en het pictogram, en de veldgroepen met hun velden en soorten" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Elke wijziging wordt opgeslagen zodra je een veld verlaat. Je hoeft geen knop in te drukken.

## Velden groeperen

Heeft een type veel velden, verzamel ze dan onder een naam. Kies **Een groep toevoegen**, geef de groep de naam `Aankoop` en gebruik daarna de plusknop op de groep om `Prijs` en `Winkel` erin toe te voegen.

Verplaats een groep of een veld met de knoppen omhoog en omlaag. Een veld verplaatst zich tussen de velden van zijn eigen groep, of tussen de losse velden.

Als je een groep verwijdert, blijven de velden bestaan. Ze worden losse velden, na de velden die er al stonden.

## Soorten velden

| Soort | Bevat |
| --- | --- |
| Tekst | Een paar woorden, zoals een serienummer |
| Getal | Een hoeveelheid, zoals een vermogen |
| Jaar | Een jaar, zoals een jaargang |
| Datum | Een dag, zoals het einde van een garantie |
| Ja of nee | Een van twee antwoorden |
| Keuze uit een lijst | Een van de keuzes die je hebt geschreven |
| Beoordeling van één tot vijf | Een score |

## Een type delen of er een back-up van maken

Kies **Exporteren als JSON** bij een type om het bestand te zien. Kopieer het of download het. Het bestand bevat de naam, de kleur, het pictogram, de groepen en de velden, en niets van wat je over een ding dat je bezit hebt geschreven.

Om een bestand te importeren, kies je **JSON importeren** in de lijst met typen, plak je het bestand en kies je **Dit bestand controleren**. Monica noemt elk probleem dat ze vindt voordat er iets wordt aangemaakt. Een bestand dat kan worden geïmporteerd, komt binnen als een nieuw type, en de typen die je al hebt, blijven zoals ze zijn.

## Een type verwijderen

Kies onderaan in een type **Dit type verwijderen**. De groepen en velden verdwijnen ermee, net als elke bezitting van dat type, met de gegevens die ze bevatte. Dit kan niet ongedaan worden gemaakt.
