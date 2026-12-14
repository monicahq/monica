---
id: customise.possession-insurance
title: Leg vast hoe een bezitting is verzekerd
description: Leg vast wie een bezitting verzekert, voor hoeveel en tot wanneer, één registratie per polisperiode.
slug: bezittingsverzekering
section: sjablonen-en-aanpassen
last_updated: 2026-11-20
---

# Leg vast hoe een bezitting is verzekerd

Een verzekeringsregistratie zegt wie een van je @doc(customise.possessions, "bezittingen") verzekert, voor hoeveel en tot wanneer. Elke registratie dekt één polisperiode, dus de lijst met registraties is de geschiedenis van hoe de bezitting was gedekt.

Monica Geller verzekert de ring van haar grootmoeder via haar inboedelverzekering voor $1.900, afzonderlijk vermeld, tot 1 januari 2027. Wanneer de polis wordt verlengd met een nieuwe waarde, voegt ze een nieuwe registratie toe en markeert ze de oude als verlopen.

Open een bezitting en kies **Verzekering** in de lijst met haar onderdelen, direct onder **Transacties**. Het getal ernaast zegt hoeveel registraties ze bevat.

## Waarom het ertoe doet

Bovenaan het onderdeel wordt de dekking teruggelezen:

- **Op dit moment verzekerd**: de verzekerde waarde van de actieve registratie, de verzekeraar, en of de bezitting afzonderlijk is vermeld of onder de algemene inboedel van de woning valt.
- **Huidige geschatte waarde**: de laatste @doc(customise.possession-valuations, "waardering") van de bezitting, of haar opgegeven waarde zolang ze er geen heeft, en hoe die zich verhoudt tot de verzekerde waarde.
- **Volgende verlenging**: de dag waarop de actieve registratie eindigt of wordt verlengd, en hoe ver die dag weg is.

Als de bezitting voor minder is verzekerd dan die waarde, zegt een waarschuwing met hoeveel en stelt ze voor de verzekeraar te vragen de verzekerde waarde bij te werken vóór de verlenging. De twee waarden worden alleen vergeleken als ze in dezelfde valuta zijn. Er wordt nooit iets omgerekend.

Het **Overzicht** van de bezitting leest haar regel **Verzekerd** uit dezelfde registratie.

## Een registratie toevoegen

::::steps
:::step title="Open het formulier"
Kies in **Verzekering** de optie **Een verzekeringsregistratie toevoegen**.

::screenshot{label="De pagina Verzekering van de verlovingsring, met de knop Een verzekeringsregistratie toevoegen en de polis van Chubb in de lijst" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Noem de verzekeraar en de status"
Schrijf de **Verzekeraar** en kies een **Status**: actief, nog niet ingegaan, verlopen of geannuleerd. De status is degene die je kiest. Ze verandert niet vanzelf wanneer de einddatum verstrijkt.
:::

:::step title="Voer de waarde en de data in"
Vul de **Verzekerde waarde** en de **Valuta** ervan in, en het **Eigen risico** als dat er is. Voeg de dag toe waarop de periode **Begint** en de dag waarop ze **Eindigt of wordt verlengd**, of laat het einde leeg voor een polis zonder einddatum.

::screenshot{label="Het formulier van de verzekeringsregistratie, ingevuld met de polis van Chubb voor de verlovingsring, met de verzekerde waarde, de valuta, het eigen risico en de begindatum" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Sla het op"
Vink **Afzonderlijk vermeld op de polis** aan wanneer de polis deze bezitting noemt. Voeg desgewenst een polisnummer, wat de polis dekt, wie je bij de verzekeraar kunt bellen of een notitie toe en kies **Registratie toevoegen**.
:::
::::

De verzekeraar, de status en de verzekerde waarde met haar valuta zijn verplicht.

## Lees de lijst

Actieve registraties staan eerst, dan nog niet ingegane, verlopen en geannuleerde, binnen elke groep met de laatste begindatum eerst. Elke registratie geeft haar verzekeraar en status, wat ze dekt, haar verzekerde waarde, haar polisnummer, haar periode, haar eigen risico, of ze afzonderlijk is vermeld, wie je kunt bellen, haar notitie, en wanneer ze is toegevoegd en voor het laatst gewijzigd.

## Corrigeer of verwijder er een

Wanneer een polis wordt verlengd met een nieuwe verzekerde waarde, of je van verzekeraar wisselt, voeg dan een nieuwe registratie toe in plaats van de oude te bewerken. Kies **Bewerken** om een fout in een registratie te corrigeren, wijzig wat je nodig hebt en kies **Wijzigingen opslaan**. De andere registraties blijven onaangeroerd.

:::warning
Een registratie verwijderen kan niet ongedaan worden gemaakt, en de geschiedenis van de dekking verliest die polisperiode.
:::

Kies **Verwijderen**, lees de waarschuwing en kies dan opnieuw **Verwijderen**, of **Behouden** om haar te laten zoals ze was. Een bezitting verwijderen verwijdert haar verzekeringsregistraties mee.

## Via de API of een assistent

Verzekeringsregistraties kunnen ook worden opgevraagd, toegevoegd, gewijzigd en verwijderd via de [API-referentie](/docs/api) en via een assistent die is verbonden zoals de [MCP-handleiding](/docs/mcp) uitlegt.
