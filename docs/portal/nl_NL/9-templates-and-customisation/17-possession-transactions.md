---
id: customise.possession-transactions
title: Leg vast wat van hand wisselde
description: Leg elk moment vast waarop geld of eigendom van hand wisselde voor een bezitting, en zie hoe haar verwerving daaruit wordt afgelezen.
slug: bezittingstransacties
section: sjablonen-en-aanpassen
last_updated: 2026-11-20
---

# Leg vast wat van hand wisselde

Een transactie is een moment waarop geld of eigendom van hand wisselde voor een van je @doc(customise.possessions, "bezittingen"): de dag dat je het kocht, de verzending die je betaalde, de erfenis waardoor je het kreeg, de verkoop waardoor het wegging.

Monica Geller kocht een keukenmachine voor $299 plus $24 belasting, betaalde $15 voor de verzending en betaalde later $40 reparatiekosten. Als transacties vastgelegd vertelt de pagina van de bezitting haar wanneer ze die kreeg, wat die haar kostte en wat die haar sindsdien heeft gekost.

Open een bezitting en kies **Transacties** in de lijst met haar onderdelen. Het getal ernaast zegt hoeveel ze er bevat.

## Waarom het ertoe doet

De eerste aankoop, ruil, ontvangen cadeau of erfenis is de **verwerving** van de bezitting. Bovenaan het onderdeel wordt ze teruggelezen:

- **Verworven**: de dag, en hoe en van wie.
- **Verwervingsprijs**: het totaal van die transactie, in haar valuta.
- **Kosten sinds**: de vergoedingen, belastingen, verzending en ander geld dat vanaf die dag is uitgegeven, min eventuele terugbetalingen.

Er wordt niets gekopieerd naar de bezitting zelf, dus een transactie corrigeren corrigeert alle drie. Het **Overzicht** van de bezitting leest haar regels **Verworven** en **Van** uit dezelfde transactie.

Bedragen worden nooit omgerekend. Kosten in een andere valuta dan die van de verwerving blijven buiten **Kosten sinds**, en de regel eronder zegt hoeveel er buiten zijn gebleven.

## Een transactie vastleggen

::::steps
:::step title="Open het formulier"
Kies in **Transacties** de optie **Een transactie toevoegen**.

::screenshot{label="De pagina Transacties van de verlovingsring, met de knop Een transactie toevoegen en de aankoop bij Tiffany in de lijst" src="1-possessions.transactions.index.webp"}
:::

:::step title="Zeg wat er gebeurde"
Kies een **Type**. Aankoop, verkoop, ruil, ontvangen cadeau, gegeven cadeau en erfenis veranderen wie de eigenaar is. Terugbetaling, vergoeding, belasting, verzending en anders verplaatsen alleen geld. Het volgende veld krijgt een passende naam, zoals **Verkoper** bij een aankoop.
:::

:::step title="Voer de bedragen in"
Vul het **Bedrag**, de **Belasting**, de **Vergoedingen** en de **Verzending** in die je weet, en kies de **Valuta** waarin ze zijn. De regel eronder telt ze op terwijl je typt. Vul **Totaal** alleen in als het echte totaal van die som afwijkt.
:::

:::step title="Sla het op"
Voeg desgewenst een datum, een referentienummer, een link waar het kan worden gecontroleerd of een notitie toe en kies **Transactie toevoegen**.
:::
::::

Alleen het type is verplicht, en een valuta zodra je een bedrag invoert. Een erfenis die je je zonder datum of prijs herinnert, is nog steeds het vastleggen waard: ze leest **Datum onbekend** en telt als de oudste.

## Lees de lijst

De lijst toont de nieuwste transactie eerst. **Eigendomswijzigingen** toont de aankopen, verkopen, cadeaus, ruilen en erfenissen. **Alle transacties** voegt de vergoedingen, belastingen, verzending en terugbetalingen toe. Elke transactie geeft haar totaal en hoe dat is bereikt, haar vier bedragen, haar notitie, haar referentie en link, en wanneer ze is toegevoegd en voor het laatst gewijzigd. De verwerving draagt een markering **Verwerving**.

## Bewaar de factuur of bon

Kies een bestand onder **Factuur of bon** terwijl je een transactie toevoegt, of onder **Een factuur of bon koppelen** bij een transactie die al is vastgelegd, en kies daarna **Koppelen**. Elk document toont zijn naam, zijn soort en zijn grootte, en opent wanneer je het kiest. Een document telt mee voor de opslag van je account.

Om er een te verwijderen, kies je **Verwijderen** ernaast en bevestig je. Een transactie verwijderen verwijdert haar documenten mee.

## Corrigeer of verwijder er een

Kies **Bewerken** bij een transactie om haar in het formulier te openen, wijzig wat je nodig hebt en kies **Wijzigingen opslaan**.

:::warning
Een transactie verwijderen kan niet ongedaan worden gemaakt. Als het de verwerving was, neemt de eerstvolgende aankoop, ruil, ontvangen cadeau of erfenis haar plaats in, en de waarschuwing noemt die voordat je bevestigt.
:::

Kies **Verwijderen**, lees de waarschuwing en kies dan opnieuw **Verwijderen**, of **Behouden** om haar te laten zoals ze was. Een bezitting verwijderen verwijdert haar transacties mee. Een @doc(customise.possession-provenance, "herkomstgebeurtenis") die aan een verwijderde transactie is gekoppeld, blijft bestaan, zonder de koppeling.

## Bezittingen die voor de transacties zijn vastgelegd

Een bezitting die eerder is vastgelegd als gekocht, een cadeau, geërfd of gemaakt, bevat nu één transactie die dat zegt, op de datum die ze droeg, met de naam van de persoon van wie ze kwam. Ze heeft geen bedragen, omdat die niet zijn vastgelegd: bewerk haar om de prijs toe te voegen.

## Via de API of een assistent

Transacties kunnen ook worden opgevraagd, vastgelegd, gewijzigd en verwijderd, en hun documenten gekoppeld en verwijderd, via de [API-referentie](/docs/api) en via een assistent die is verbonden zoals de [MCP-handleiding](/docs/mcp) uitlegt.
