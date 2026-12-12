---
id: customise.possession-provenance
title: Vastleggen waar een bezitting vandaan komt
description: Leg vast waar een bezitting is gemaakt, wie haar heeft bezeten of bewaard en wat dat bewijst, in de volgorde waarin het gebeurde.
slug: herkomst-van-een-bezitting-vastleggen
section: sjablonen-en-aanpassen
last_updated: 2026-11-20
---

# Vastleggen waar een bezitting vandaan komt

De herkomst van een van je @doc(customise.possessions, "bezittingen") is haar verhaal: waar ze is gemaakt, wie haar heeft bezeten, wie haar een tijd heeft bewaard en wat dat bewijst. Elk moment uit dat verhaal is een gebeurtenis, en de gebeurtenissen worden gelezen in de volgorde waarin ze plaatsvonden.

Monica Geller bewaart de ring van haar oma. Hij is rond 1940 in New York gemaakt, haar oma liet hem in 1985 na aan haar moeder, en haar moeder gaf hem in 2001 aan haar voor haar bruiloft. In 2026 certificeerde een juwelier hem. Dat zijn vier gebeurtenissen: een oorsprong, een erfenis, een cadeau en een authenticatie.

Open een bezitting en kies **Herkomst** in de lijst met haar onderdelen. Het getal ernaast geeft aan hoeveel gebeurtenissen de bezitting heeft.

## Wat hier hoort, en wat niet

De herkomst legt vast wie de bezitting had en hoe dat bekend is. Er staat geen geld in. Als een moment geld kostte, zoals een aankoop, leg dan de prijs vast als @doc(customise.possession-transactions, "transactie") en koppel de gebeurtenis eraan. De gebeurtenis toont dan het totaal van de transactie, en een prijs wordt nooit twee keer getypt.

Gebruik een gebeurtenis voor alles wat bij het verhaal hoort: de oorsprong, een aankoop, een cadeau, een erfenis, een verkoop, een verblijf bij iemand anders, een verlies en een terugvinding, een certificaat, een tentoonstelling, een vermelding in een catalogus.

## Lees het verhaal

Bovenaan het onderdeel staat een samenvatting van de gebeurtenissen:

- **Herkomst**: waar de bezitting is gemaakt, gelezen uit haar oorsprongsgebeurtenis, met de datum en of die is geverifieerd.
- **Eigendomsketen**: hoeveel eigenaren bekend zijn, in volgorde genoemd. Ze komen uit het veld **Aan** van de eigendomsgebeurtenissen.
- **Geverifieerd**: hoeveel gebeurtenissen door een registratie worden gestaafd, en hoeveel alleen op herinnering berusten.

Daarna volgen de gebeurtenissen, de oudste eerst. Een gebeurtenis met een onbekende datum staat achteraan. Elke gebeurtenis toont haar datum, haar type, of ze is geverifieerd, haar titel, van wie naar wie ze overging en waar, en, als die er zijn, haar beschrijving, referentie en bronlink. Een gekoppelde gebeurtenis toont ook haar transactie en wat die kostte. Kies de transactie om **Transacties** te openen.

Kies boven de lijst **Alle gebeurtenissen**, **Eigendom**, **Bewaring** of **Echtheid** om telkens één soort te zien.

## Een gebeurtenis toevoegen

::::steps
:::step title="Open het formulier"
Kies in **Herkomst** de optie **Een gebeurtenis toevoegen**.

::screenshot{label="De pagina Herkomst van de verlovingsring, met de knop Een gebeurtenis toevoegen en drie gebeurtenissen in de lijst" src="1-possessions.provenance.index.webp"}
:::

:::step title="Zeg wat er gebeurde"
Kies een **Type** en geef de gebeurtenis desgewenst een **Titel**. Laat je die leeg, dan krijgt de gebeurtenis de naam van haar type.
:::

:::step title="Zeg wanneer, zo nauwkeurig als je weet"
Kies een **Nauwkeurigheid van de datum**: een exacte datum, een maand en jaar, een jaar, rond een jaar of onbekend. Het datumveld past zich aan, en een gebeurtenis rond een jaar wordt gelezen als “Rond 1940”.

::screenshot{label="Het formulier voor een herkomstgebeurtenis, ingevuld met de oorsprong van de verlovingsring, met de hand ingesteld op New York rond het jaar 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Zeg wie en waar"
Vul **Van**, **Aan** en **Locatie** in, een beschrijving van wat er gebeurde en hoe dat bekend is, een referentienummer en een bronlink.
:::

:::step title="Koppel en sla op"
Kies een **Gekoppelde transactie** als het moment geld kostte, vink **Deze gebeurtenis is geverifieerd** aan als een document, een registratie of een deskundige haar bevestigt, en kies dan **Gebeurtenis toevoegen**.
:::
::::

Alleen het type en de nauwkeurigheid van de datum zijn verplicht. Alleen herinnering van de familie blijft ongeverifieerd: vink het vakje pas aan als een registratie haar staaft.

## Een gebeurtenis wijzigen of verwijderen

Kies **Bewerken** bij een gebeurtenis om haar te corrigeren. Ze verhuist naar haar nieuwe plek in de lijst als haar datum verandert.

Kies **Verwijderen** om een gebeurtenis te verwijderen die per vergissing is vastgelegd. De transactie waaraan ze is gekoppeld, blijft in **Transacties** staan.

:::warning
Het verwijderen van een gebeurtenis kan niet ongedaan worden gemaakt.
:::

Kies nogmaals **Verwijderen** om te bevestigen, of **Behouden** om alles te laten zoals het was. Als je een transactie verwijdert, blijven de gebeurtenissen die eraan gekoppeld waren bestaan, zonder de koppeling. Als je een bezitting verwijdert, verdwijnen haar gebeurtenissen mee.

## Via de API of een assistent

Gebeurtenissen kunnen ook worden opgevraagd, vastgelegd, gewijzigd en verwijderd via de [API-referentie](/docs/api) en door een assistent die is gekoppeld zoals de [MCP-handleiding](/docs/mcp) uitlegt.
