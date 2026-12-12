---
id: customise.possession-maintenance
title: Leg vast welk werk aan een bezitting is gedaan
description: Leg het werk vast dat aan een bezitting is gedaan, één registratie per klus, en zie wanneer de volgende aan de beurt is.
slug: bezittingsonderhoud
section: sjablonen-en-aanpassen
last_updated: 2026-11-20
---

# Leg vast welk werk aan een bezitting is gedaan

Een onderhoudsregistratie zegt welk werk aan een van je @doc(customise.possessions, "bezittingen") is gedaan, door wie, en wanneer het opnieuw moet gebeuren. Elke registratie is één klus aan één exemplaar: een inspectie, een reiniging, een reparatie, een restauratie. De lijst met registraties is de geschiedenis van hoe voor de bezitting is gezorgd.

Rachel Green laat het horloge van haar grootmoeder op 12 maart 2026 door een horlogemaker nakijken voor $40. Het ging erin als **Versleten** en kwam eruit als **Zo goed als nieuw**, en de horlogemaker vraagt het over een jaar weer te zien. Rachel voegt voor die klus één onderhoudsregistratie toe. Wanneer het horloge volgend jaar teruggaat, voegt ze er nog een toe.

Open een bezitting en kies **Onderhoud** in de lijst met haar onderdelen, tussen **Herkomst** en **Uitleningen**. Het getal ernaast zegt hoeveel registraties ze bevat.

## Wat een registratie bevat

- **Type**: wat voor klus het was. Kies een van **Inspectie**, **Reiniging**, **Servicebeurt**, **Reparatie**, **Restauratie**, **Vervanging van onderdelen**, **Conservering** of **Anders**. Elk type heeft in de lijst zijn eigen kleur.
- **Titel**: wat er is gedaan, in een paar woorden, zoals `Jaarlijkse onderhoudsbeurt` of `Nieuwe band`.
- **Uitgevoerd door**: de persoon of de werkplaats die de klus heeft gedaan, als tekst geschreven.
- **Uitgevoerd op**: de dag waarop de klus is gedaan. Die kan niet in de toekomst liggen.
- **Kosten** en **Valuta**: wat de klus kostte. Kosten hebben hun valuta nodig en kunnen niet onder nul liggen.
- **Staat ervoor** en **Staat erna**: de staat waarin de bezitting was voor en na de klus. Samen laten ze zien wat de klus heeft veranderd.
- **Volgende keer**: de dag waarop de klus opnieuw moet gebeuren. Die kan niet voor de dag liggen waarop de klus is gedaan.
- **Beschrijving**: wat is gevonden en wat is gedaan, zo uitgebreid als je wilt.

De staten zijn die van je account, vermeld in de volgorde die je ze gaf in @doc(customise.possession-conditions, "Bezittingsstaten"). Geef daar een staat een andere naam en elke registratie toont de nieuwe naam. Verwijder er een en de registraties die hem noemden, lezen aan die kant **Niet vastgelegd**.

De kosten worden alleen op de registratie bewaard. Ze tellen niet mee in de @doc(customise.possession-transactions, "transacties") van de bezitting, noch in haar opgegeven waarde, en worden nooit omgerekend naar een andere valuta. Wil je dat het geld bij de transacties verschijnt, leg dan ook een transactie vast.

## Een registratie toevoegen

::::steps
:::step title="Open het formulier"
Kies in **Onderhoud** de optie **Onderhoudsregistratie**. Het formulier **Nieuwe onderhoudsregistratie** opent boven de lijst.

::screenshot{label="De pagina Onderhoud van de verlovingsring, met de knop Onderhoudsregistratie en de reiniging en controle van de klauwen in de lijst" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Zeg wat er is gedaan"
Kies een **Type**, schrijf een **Titel** en voer bij **Uitgevoerd op** de dag in waarop het is gedaan.
:::

:::step title="Voeg de gegevens toe die je hebt"
Vul **Uitgevoerd door**, de **Kosten** en de **Valuta** ervan, de **Staat ervoor** en de **Staat erna**, de dag waarop de klus **Volgende keer** moet gebeuren en een **Beschrijving** in, als je ze weet.

::screenshot{label="Het formulier van de onderhoudsregistratie, ingevuld met de reiniging en controle van de klauwen van de verlovingsring, met de kosten, de staten en de volgende datum" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Sla het op"
Kies **Registratie toevoegen**. De registratie komt in de lijst en het aantal naast **Onderhoud** volgt.
:::
::::

Het type, de titel en de dag van uitvoering zijn verplicht. Al het andere kan leeg blijven en later worden toegevoegd.

## Lees de lijst

De laatste klus staat eerst. Als twee klussen op dezelfde dag zijn gedaan, staat degene die je het laatst hebt toegevoegd eerst.

Elke registratie geeft haar type, haar titel, haar kosten (of **Geen kosten**), wie het heeft uitgevoerd, de dag waarop het is uitgevoerd, de staat ervoor en erna (bijvoorbeeld **Versleten → Zo goed als nieuw**), de dag waarop het weer aan de beurt is (of **Niet gepland**), en haar beschrijving.

## Wanneer een klus te laat is

De laatste registratie draagt een markering **Te laat** wanneer haar volgende datum is verstreken. Een volgende datum van vandaag is pas morgen te laat.

Alleen de laatste registratie kan te laat zijn. Een latere klus vervangt de planning van een eerdere: als het horloge in februari een servicebeurt nodig had en Rachel het in maart heeft laten nakijken, doet de datum van februari er niet meer toe en telt alleen de datum die in maart is gesteld.

## Corrigeer of verwijder er een

Elke klus is een eigen registratie. Wanneer het werk opnieuw wordt gedaan, voeg dan een nieuwe registratie toe in plaats van de oude te bewerken, zodat de geschiedenis compleet blijft.

Om een fout te corrigeren, kies je **Bewerken** bij de registratie. Het formulier **Onderhoudsregistratie bewerken** opent ingevuld. Wijzig wat je nodig hebt en kies **Wijzigingen opslaan**. De volgorde van de lijst en de markering **Te laat** volgen de wijziging.

:::warning
Een registratie verwijderen kan niet ongedaan worden gemaakt, en de onderhoudsgeschiedenis verliest die klus.
:::

Kies **Verwijderen**, lees de waarschuwing en kies dan opnieuw **Verwijderen**, of **Behouden** om haar te laten zoals ze was. Een bezitting verwijderen verwijdert haar onderhoudsregistraties mee.

## Wat er nog niet is

Documenten, zoals een factuur of een certificaat van de werkplaats, kunnen nog niet aan een onderhoudsregistratie worden gekoppeld. Schrijf voorlopig op wat ervan van belang is in de beschrijving.

## Via de API of een assistent

Onderhoudsregistraties kunnen ook worden opgevraagd, toegevoegd, gewijzigd en verwijderd via de [API-referentie](/docs/api) en via een assistent die is verbonden zoals de [MCP-handleiding](/docs/mcp) uitlegt.
