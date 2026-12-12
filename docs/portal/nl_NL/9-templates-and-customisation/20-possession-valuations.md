---
id: customise.possession-valuations
title: Vastleggen wat een bezitting waard is
description: Leg schattingen van de waarde van een bezitting vast, elk op zijn eigen datum, en lees hoe de waarde door de jaren heen is veranderd.
slug: waarde-van-een-bezitting-vastleggen
section: sjablonen-en-aanpassen
last_updated: 2026-11-20
---

# Vastleggen wat een bezitting waard is

Een waardering zegt wat een van je @doc(customise.possessions, "bezittingen") op een bepaalde dag waard was, en waar dat bedrag vandaan komt: je eigen schatting, een taxatie, een opgave van de verzekering, een veilingresultaat, een vergelijkbare advertentie of een bod dat je kreeg. De laatste waardering op datum is wat de bezitting nu waard is.

Monica Geller schatte de ring van haar oma in 2019 op $1.500, op basis van advertenties voor vergelijkbare ringen. In maart 2026 taxeerde een juwelier hem op $2.100. Ze legt beide vast, en de taxatie wordt de huidige waarde van de ring.

Open een bezitting en kies **Waarderingen** in de lijst met haar onderdelen. Het getal ernaast geeft aan hoeveel waarderingen de bezitting heeft.

## Waarom waarderingen nooit worden bewerkt

Elke waardering wordt precies bewaard zoals je haar hebt vastgelegd, zodat de lijst laat zien hoe de waarde door de jaren heen is veranderd. Om een bedrag te corrigeren leg je een nieuwe waardering vast, in plaats van de oude te wijzigen. Een waardering met een datum vóór de huidige komt in de geschiedenis terecht, en de huidige waarde blijft staan waar ze staat.

Gebruik een waardering telkens wanneer iemand een bedrag aan de bezitting hangt. De **Opgegeven waarde** die je invult als je een bezitting toevoegt, is wat het zou kosten om haar te vervangen. Zodra de bezitting een waardering heeft, neemt die waardering haar plaats in op elke plek waar een huidige waarde wordt getoond.

## Lees wat het waard is

Bovenaan het onderdeel staat de waarde nog eens op een rij:

- **Huidige waarde**: het bedrag van de laatste waardering, met type en datum.
- **Verschil ten opzichte van de vorige**: hoeveel de waarde is gestegen of gedaald sinds de waardering daarvoor.
- **Verzekerd voor**: wat het actieve @doc(customise.possession-insurance, "verzekeringsregistratie") dekt. Is dat minder dan de huidige waarde, dan staat er met hoeveel.

Twee bedragen worden alleen vergeleken als ze in dezelfde valuta zijn. Er wordt nooit iets omgerekend.

Het **Overzicht** van de bezitting toont dezelfde huidige waarde, waar die vandaan komt en hoe ze is veranderd, met een link om een nieuwe vast te leggen. Het onderdeel **Verzekering** vergelijkt de verzekerde waarde er ook mee.

## Een waardering vastleggen

::::steps
:::step title="Open het formulier"
Kies in **Waarderingen** de optie **Een waardering vastleggen**. Je kunt ook **Een waardering vastleggen** kiezen in het menu naast **Bewerken**, bovenaan de bezitting.

::screenshot{label="De pagina Waarderingen van de verlovingsring, met de knop Een waardering vastleggen en een geschiedenis van drie waarderingen" src="1-possessions.valuations.index.webp"}
:::

:::step title="Zeg waar het bedrag vandaan komt"
Kies een **Type**, de **Datum** waarop het bedrag geldt en een **Zekerheid** als je weet hoe zeker het is: zeker, waarschijnlijk of onzeker.
:::

:::step title="Vul het bedrag in"
Vul het **Bedrag** en de **Valuta** in. Een regel eronder zegt wat de waardering verandert: of ze de huidige waarde wordt, en met hoeveel ze die verschuift.
:::

:::step title="Sla het op"
Voeg desgewenst toe wie het bedrag gaf, hoe, een referentienummer, een link waar het te controleren is, een notitie, of een certificaat of advertentie. Kies daarna **Waardering toevoegen**.
:::
::::

Het type, de datum, het bedrag en de valuta zijn verplicht.

## Lees de geschiedenis

Waarderingen staan met de nieuwste bovenaan, en de waardering die de huidige waarde geeft, is gemarkeerd met **Huidige waarde**. Elke waardering toont haar type, haar datum, wie haar gaf, haar bedrag en hoe dat is veranderd ten opzichte van de vorige, daarna haar zekerheid, haar methode, haar referentie, haar bronlink, haar notitie en de documenten die eraan vastzitten.

## Er een verwijderen

Verwijder een waardering alleen als ze per vergissing is vastgelegd, bijvoorbeeld als je haar twee keer hebt ingevoerd. Kies **Verwijderen**, en de waarschuwing zegt wat de huidige waarde wordt als ze weg is.

:::warning
Het verwijderen van een waardering kan niet ongedaan worden gemaakt, en de documenten die eraan vastzitten verdwijnen mee.
:::

Kies nogmaals **Verwijderen** om te bevestigen, of **Behouden** om alles te laten zoals het was. Als je een bezitting verwijdert, verdwijnen haar waarderingen mee.

## Via de API of een assistent

Waarderingen kunnen ook worden opgevraagd, vastgelegd en verwijderd via de [API-referentie](/docs/api) en door een assistent die is gekoppeld zoals de [MCP-handleiding](/docs/mcp) uitlegt.
