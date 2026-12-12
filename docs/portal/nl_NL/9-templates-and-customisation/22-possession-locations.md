---
id: customise.possession-locations
title: Vastleggen waar een bezitting wordt bewaard
description: Leg vast waar een bezitting nu wordt bewaard, verplaats haar naar een andere plek en houd bij waar ze allemaal is geweest.
slug: bewaarplaats-van-een-bezitting-vastleggen
section: sjablonen-en-aanpassen
last_updated: 2026-11-20
---

# Vastleggen waar een bezitting wordt bewaard

Dingen verhuizen. Een horloge gaat een week naar de juwelier, een schilderij verhuist van de gang naar de studeerkamer, een doos brieven gaat in opslag zolang je weg bent. Het onderdeel **Locaties** van een van je @doc(customise.possessions, "bezittingen") beantwoordt twee vragen: waar is het nu, en waar is het geweest?

Chandlers en Joeys tafelvoetbaltafel stond vanaf 1996 in hun woonkamer, ging in 2004 naar de opslagruimte toen ze het huis uit gingen, en kwam in 2005 terug bij Joey thuis, op zijn nieuwe plek. Dat zijn drie verblijven: een in de woonkamer, een in de opslagruimte en een bij Joey, en daar staat de tafel nu.

Open een bezitting en kies **Locaties** in de lijst met haar onderdelen. Het getal ernaast geeft aan hoeveel verblijven de bezitting heeft.

## Verblijven en locaties

Een verblijf is één plek en de dagen die de bezitting daar doorbracht. De plek is een van je @doc(customise.locations, "locaties"), die je één keer in de instellingen aanmaakt en die door elke bezitting worden gedeeld. Met **Locaties beheren** bovenaan het onderdeel open je ze.

Het verblijf zonder dag van vertrek is het open verblijf: waar de bezitting nu is. Een bezitting heeft er hooguit één. Het is ook de locatie die wordt getoond in **Alle bezittingen** en op de pagina van de bezitting, zodat die twee nooit van elkaar afwijken.

## Lees waar het is en waar het is geweest

Als de bezitting een open verblijf heeft, toont **Nu bewaard in** de locatie met de plekken eromheen, zoals `Central Perk › Achterkamer`, en het adres van de dichtstbijzijnde plek die er een heeft. Daaronder geeft **Sinds** de dag van aankomst, **Tijd daar** hoe lang ze er al is en **Waarom het daar is** de reden die je hebt opgegeven.

Als er geen verblijf open is, zegt het onderdeel dat de bezitting op dit moment nergens wordt bewaard.

Daarna volgt **Elk verblijf**, de nieuwste eerst, met hoeveel verblijven er zijn en in hoeveel locaties. Elk verblijf geeft zijn locatie, zijn periode, hoe lang het duurde, zijn reden en zijn notitie. Het open verblijf zegt **Nu hier**. Als er tussen twee verblijven niets is vastgelegd, zegt een regel ertussen hoe lang dat duurde.

## Verplaats het naar een andere plek

Een bezitting verplaatsen sluit het verblijf waar ze nu is en opent het volgende, op dezelfde dag.

::::steps
:::step title="Open het formulier"
Kies in **Locaties** de optie **Elders naartoe verplaatsen**.

::screenshot{label="De pagina Locaties van de verlovingsring, met de knop Elders naartoe verplaatsen en het verblijf in de slaapkamer van Huis" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Kies waar het naartoe gaat"
Kies een locatie onder **Verplaatsen naar**. Elke locatie wordt getoond met de plekken waarbinnen ze ligt, zodat twee planken met dezelfde naam uit elkaar te houden zijn.
:::

:::step title="Zeg wanneer en waarom"
**Verplaatst op** staat standaard op vandaag. Pas dat aan als de verplaatsing eerder plaatsvond. Voeg een **Reden** en een **Notitie** toe als ze het onthouden waard zijn. Een regel onder het formulier zegt welk verblijf sluit en welk opent.
:::

:::step title="Sla de verplaatsing op"
Kies **Verplaatsen**.
:::
::::

Een verplaatsing wordt geweigerd als de bezitting al in die locatie is, en als haar dag vóór de dag ligt waarop het open verblijf begon. Corrigeer in dat tweede geval het open verblijf.

Als je een locatie kiest wanneer je @doc(customise.possessions, "een bezitting toevoegt"), opent dat haar eerste verblijf, op de dag dat je haar toevoegt. Als je de locatie wijzigt in het bewerkformulier van de bezitting, is dat een verplaatsing met die dag als datum, en als je haar leegmaakt, sluit het open verblijf op die dag.

## Een verblijf corrigeren

Herinneringen kloppen niet altijd. Kies **Corrigeren** bij een verblijf om de locatie, de dag van aankomst, de dag van vertrek, de reden of de notitie te wijzigen. Laat **Aangekomen** leeg als je de dag niet weet.

Een verblijf corrigeren wijzigt alleen dat verblijf. De verblijven ervoor en erna houden hun datums, dus corrigeer die ook als ze zijn veranderd. Een verblijf uit het verleden houdt altijd een dag van vertrek. Het open verblijf heeft er geen: verplaats de bezitting om het te sluiten.

## Een verblijf verwijderen

Kies **Verwijderen** bij een verblijf dat per vergissing is vastgelegd. De periode ervan staat dan als niet vastgelegd, en de locatie zelf blijft in je locaties staan. Als je het open verblijf verwijdert, heeft de bezitting geen huidige locatie tot je haar verplaatst.

:::warning
Het verwijderen van een verblijf kan niet ongedaan worden gemaakt.
:::

Kies nogmaals **Verwijderen** om te bevestigen, of **Behouden** om alles te laten zoals het was. Als je een bezitting verwijdert, verdwijnen haar verblijven mee.

## Een locatie met een geschiedenis kan niet worden verwijderd

Een locatie waar een verblijf naar verwijst, de huidige of een voorbije, kan niet uit je locaties worden verwijderd, zodat de geschiedenis van je bezittingen nooit per ongeluk verloren gaat. De instellingen zeggen hoeveel verblijven er zijn. Corrigeer of verwijder die verblijven eerst.

## Via de API of een assistent

Verblijven kunnen ook worden opgevraagd, verplaatst, gecorrigeerd en verwijderd via de [API-referentie](/docs/api) en door een assistent die is gekoppeld zoals de [MCP-handleiding](/docs/mcp) uitlegt.
