---
id: templates.import-export
title: Een sjabloon delen als bestand
description: Exporteer een sjabloon of één sectie als bestand en importeer het in een ander account of een andere instantie.
slug: importeren-en-exporteren
section: sjablonen-en-aanpassen
last_updated: 2026-12-20
---

# Een sjabloon delen als bestand

Exporteer een sjabloon of één enkele sectie als bestand en importeer het in een ander account, op monicahq.com of op een andere instantie. Gebruik het om een sjabloon dat je hebt gebouwd naar een nieuw account te verhuizen, om het aan één persoon te geven, of om een kopie te bewaren van een structuur waar je lang over hebt gedaan.

## Wat een bestand bevat

Een bestand bevat alleen de structuur: elke pagina, sectie en veld, in de volgorde waarin je ze hebt gezet, en de waardelijsten waaruit de velden kiezen. Het bevat nooit contacten, notities, herinneringen, bestanden of foto’s. Een veld met de naam **Bijnaam** wordt geëxporteerd, de bijnamen die je erin schreef niet.

:::note
Labels gaan wel mee. Als je een veld naar iemand hebt vernoemd, hernoem het dan voordat het bestand weggaat.
:::

## Een sjabloon exporteren

Alleen een sjabloon met een gepubliceerde versie kan worden geëxporteerd.

::::steps
:::step title="Open het deelscherm"
Open het sjabloon in je instellingen, open het menu van **Een nieuwe versie maken** en kies **Op de marktplaats delen**, dat **Het sjabloon exporteren** heet wanneer de marktplaats niet open is voor je account. Het scherm **Vrienden delen**, met de naam van je sjabloon, biedt twee manieren om te delen.
:::

:::step title="Open het bestand"
Kies in **Een bestand exporteren** voor **Bekijk wat erin zit** om het bestand eerst te lezen, of voor **Het sjabloon exporteren** om er meteen naartoe te gaan.

::screenshot{label="Het scherm Delen van Basiscontact, met Een bestand exporteren, Op de marktplaats publiceren en Wat in beide gevallen nooit weggaat" src="1-settings.templateShare.index.webp"}
:::

:::step title="Bewaar het"
Kies **Het bestand downloaden** om het op te slaan, of **Naar het klembord kopiëren**.
:::
::::

Het bestand is een JSON-bestand dat is vernoemd naar het sjabloon en de versie ervan, zoals `vrienden-v1.json`.

## Eén sectie exporteren

Een gepubliceerde sectie kan ook los worden meegegeven, om te worden toegevoegd aan een sjabloon dat iemand al heeft. Kies bij de sectie in de bouwer **Deze sectie delen** en exporteer haar op dezelfde manier.

## Een sjabloon importeren

::::steps
:::step title="Open het importscherm"
Kies in **Sjablonen** voor **Een bestand importeren**.
:::

:::step title="Plak het bestand"
Open het `.json`-bestand in een teksteditor, kopieer alles en plak het in **Het bestand**, inclusief de buitenste accolades.

::screenshot{label="Het scherm Een sjabloon importeren, met het vak om het bestand te plakken en de knop Dit bestand controleren" src="2-settings.templateImport.new.webp"}
:::

:::step title="Controleer het"
Kies **Dit bestand controleren**. Monica leest het zonder iets te importeren, en zegt **Dit bestand kan worden geïmporteerd**, met de naam die het krijgt, de structuur en de waardelijsten die het meebrengt, of **Dit bestand kan niet worden geïmporteerd**, met de reden.
:::

:::step title="Importeer het"
Kies **Als concept importeren**.
:::
::::

Monica zegt **Het sjabloon is geïmporteerd**. Het komt binnen als concept, en er wordt niets aan een contact aangeboden totdat je het publiceert, zoals @doc(templates.change) laat zien. Importeren raakt nooit een contact aan dat je al hebt.

## Wanneer het bestand iets tegenkomt wat je al hebt

- **De naam** blijft zoals hij is, ook als je al een sjabloon met die naam hebt. Bij de slug komt een nummer als die al bezet is, zoals `vrienden-2`.
- **Een waardelijst** die je al hebt, onder dezelfde sleutel, wordt hergebruikt in plaats van twee keer te worden gemaakt.
- **Een profieltype** dat je al hebt, wordt hergebruikt. Een ontbrekend type wordt aangemaakt.
- **Secties** worden altijd nieuw aangemaakt.

## Eén sectie importeren

Een sectie wordt geïmporteerd op de pagina van een concept. Open het concept in de bouwer, ga naar de pagina waar de sectie hoort en kies **Een sectie importeren**. De rest werkt zoals bij een sjabloon: plakken, controleren, en dan **Op deze pagina zetten**. De sectie komt aan het eind van de pagina te staan.

## Volgende stappen

- Lees @doc(marketplace.overview) over delen met iedereen.
