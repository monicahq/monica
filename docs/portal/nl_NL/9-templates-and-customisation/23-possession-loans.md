---
id: customise.possession-loans
title: Vastleggen wie een bezitting heeft
description: Leg vast dat een bezitting aan iemand is uitgeleend of van iemand is geleend, zie wie haar nu heeft en markeer haar als teruggegeven.
slug: uitleningen-van-een-bezitting-vastleggen
section: sjablonen-en-aanpassen
last_updated: 2026-11-20
---

# Vastleggen wie een bezitting heeft

Dingen verlaten je handen zonder van eigenaar te wisselen. Een camera gaat mee met een vriend op vakantie, een schilderij gaat naar een museum voor een tentoonstelling, een boormachine komt een weekend over van de buurman. Het onderdeel **Uitleningen** van een van je @doc(customise.possessions, "bezittingen") beantwoordt twee vragen: wie heeft het nu, en wanneer moet het terug?

Ross leende zijn keyboard op 2 mei uit aan Phoebe voor een optreden, en zij beloofde het uiterlijk op de 10e terug te geven. Dat is één uitlening: uitgeleend aan Phoebe, actief, terug op 10 mei.

Open een bezitting en kies **Uitleningen** in de lijst met haar onderdelen. Het getal ernaast geeft aan hoeveel uitleningen de bezitting heeft.

## Uitleningen en eigendom

Een uitlening verandert nooit wie de bezitting bezit, dus ze voegt niets toe aan de @doc(customise.possession-transactions, "transacties"). Ze legt een persoon, een richting en een paar dagen vast.

- **Uitgeleend** betekent dat de bezitting je handen heeft verlaten. **Geleend** betekent dat ze van iemand anders in je handen is gekomen.
- Een uitlening is **Gepland**, **Actief** of **Teruggegeven**. Een bezitting heeft hooguit één actieve uitlening, want ze kan niet op twee plekken tegelijk zijn.
- De persoon is een van je contacten in dezelfde kluis, dus de uitlening verschijnt ook op de pagina van die persoon.

## Zie wie het heeft

Als een uitlening actief is, zegt een paneel bovenaan het onderdeel wie de bezitting sinds wanneer heeft gehad, en wanneer ze terug moet. Zodra de dag waarop ze terug moest voorbij is, staat er hoeveel dagen geleden dat was. Zonder actieve uitlening zegt het onderdeel dat de bezitting op dit moment aan niemand is uitgeleend.

Daarna volgt **Alle uitleningen**, de nieuwste eerst, met hoeveel uitleningen er zijn en hoeveel daarvan zijn uitgeleend. Elke uitlening geeft de persoon, een status, de periode, het doel, en de staat waarin de bezitting vertrok, de staat waarin ze terugkwam of de dag waarop ze terug moet, en eventueel een borg. De status luidt **Nu bij die persoon** voor een actieve uitlening, **Te laat** zodra de dag waarop ze terug moest voorbij is, **Gepland** of **Teruggegeven**.

## Leen het aan iemand uit

::::steps
:::step title="Open het formulier"
Kies in **Uitleningen** de optie **Een uitlening toevoegen**.

::screenshot{label="De pagina Uitleningen van de verlovingsring, met de knop Een uitlening toevoegen en de uitlening aan Rachel Green in de lijst als teruggegeven" src="1-possessions.loans.index.webp"}
:::

:::step title="Zeg welke kant het op gaat"
Kies **Uitgeleend** of **Geleend** onder **Richting**, en de **Status**. Een nieuwe uitlening begint als actief.
:::

:::step title="Kies de persoon"
Typ een naam onder **Contact** en kies de persoon uit je contacten in deze kluis. Als niemand overeenkomt, kies dan **Aanmaken** om een nieuw contact bij de uitlening op te schrijven. Alleen een voornaam is nodig. De rest van de pagina kun je later invullen.
:::

:::step title="Voeg de details toe"
**Begonnen op** staat standaard op vandaag. Voeg de dag toe waarop ze **Terug op** moet, de staat waarin ze vertrok, een borg en de valuta ervan, en een **Doel** als ze het onthouden waard zijn. Een regel onder het formulier vat samen wat de uitlening vastlegt.

::screenshot{label="Het uitleningsformulier, ingevuld met de uitlening van de verlovingsring aan Rachel Green, met datums, staten en doel" src="2-possessions.loans.edit.webp"}
:::

:::step title="Sla de uitlening op"
Kies **Uitlening toevoegen**.
:::
::::

Een uitlening wordt geweigerd als een andere uitlening van dezelfde bezitting al actief is. Markeer die eerst als teruggegeven.

## Markeer het als teruggegeven

Als de bezitting terugkomt, kies je **Markeren als teruggegeven** op het paneel of bij de uitlening. Het formulier opent met de status op **Teruggegeven** en **Teruggegeven op** op vandaag. Voeg de staat toe waarin de bezitting terugkwam en kies dan **Wijzigingen opslaan**.

## Bewaar het in de herkomst

Sommige uitleningen horen bij de geschiedenis van een bezitting: een schilderij dat op een tentoonstelling hangt, een horloge dat voor een boek is gefotografeerd. Vink **Aan de herkomst toevoegen** aan, en de uitlening legt een wisseling van bewaring vast in de @doc(customise.possession-provenance, "herkomst") wanneer ze begint en nog een wanneer ze eindigt. Als je de uitlening bewerkt, blijven beide gelijk lopen, en als je het vakje uitvinkt, verdwijnen ze. Persoonlijke uitleningen kun je weglaten.

## Een uitlening bewerken of verwijderen

Kies **Bewerken** bij een uitlening om er iets aan te wijzigen. Kies **Verwijderen** bij een uitlening die per vergissing is vastgelegd.

:::warning
Het verwijderen van een uitlening kan niet ongedaan worden gemaakt. De herkomstgebeurtenissen ervan worden mee verwijderd.
:::

Kies nogmaals **Verwijderen** om te bevestigen, of **Behouden** om alles te laten zoals het was. De persoon blijft in je contacten staan. Als je een bezitting verwijdert, verdwijnen haar uitleningen mee.

## Op de pagina van de persoon

Wie een van je bezittingen heeft gehad of uitgeleend, krijgt op zijn of haar pagina een paneel **Uitleningen**, waarin elke uitlening naar de bezitting leidt. Als je dat contact verwijdert, blijft de uitlening bestaan en noemt ze dan een verwijderd contact. Als je twee contacten samenvoegt, komen hun uitleningen samen, en als je de samenvoeging ongedaan maakt, krijgen ze ze terug.

## Via de API of een assistent

Uitleningen kunnen ook worden opgevraagd, vastgelegd, gewijzigd en verwijderd via de [API-referentie](/docs/api) en door een assistent die is gekoppeld zoals de [MCP-handleiding](/docs/mcp) uitlegt.
