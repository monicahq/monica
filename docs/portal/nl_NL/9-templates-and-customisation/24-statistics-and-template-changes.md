---
id: templates.change-many
title: Zien hoe je records sjablonen gebruiken, en er veel tegelijk wijzigen
description: Tel de personen, dieren of andere records van een kluis per sjabloon en versie, zie welke velden zijn ingevuld en verplaats veel records in één keer naar een ander sjabloon.
slug: statistieken-en-sjabloonwijzigingen
section: sjablonen-en-aanpassen
last_updated: 2026-11-25
---

# Zien hoe je records sjablonen gebruiken, en er veel tegelijk wijzigen

Elke persoon, elk dier en elk ander record in een kluis volgt een sjabloon, en wel een nauwkeurige versie ervan. Na verloop van tijd heeft een kluis records verspreid over meerdere sjablonen en meerdere versies. De pagina **Statistieken** laat die spreiding in één oogopslag zien, vertelt je welke velden mensen echt invullen en laat je veel records in één besluit naar een ander sjabloon verplaatsen.

Als je sjablonen nog niet kent, legt @doc(templates.introduction) uit wat ze zijn, en legt @doc(templates.versions) uit waarom een record op de versie blijft waarmee het is gemaakt.

## Open de statistieken

Elke lijst met records heeft een knop **Statistieken** naast de knop om iets toe te voegen: **Iemand toevoegen** in de lijst met personen, **Dier toevoegen** in de lijst met dieren, en zo voor elke soort record die je hebt aangemaakt. Op een smal scherm verhuist de knop naar het menu bovenaan de lijst.

De pagina telt elk record van die soort in de kluis waarin je zit. Een zoekopdracht, een filter of een pagina die je in de lijst hebt gekozen, verandert de cijfers niet. De regel onder de titel, zoals **Kluis Familie · Niet-gearchiveerd: Dieren**, herinnert je eraan wat er wordt geteld.

## Wat de pagina toont

### Overzicht

De cijfers bovenaan:

- **Het aantal records**, zoals **Dieren 18**. Gearchiveerde records zitten er niet in.
- **Sjablonen in gebruik**: hoeveel sjablonen minstens één van die records volgt.
- **Op oudere versies**: hoeveel records een andere versie van hun sjabloon volgen dan de versie die het nu publiceert. Dit cijfer is verborgen als het nul is.
- **Gearchiveerd**, zoals **Gearchiveerd: Dieren 2**. Gearchiveerde records worden hier geteld en nergens anders.

Voor personen verschijnt ook een cijfer **Gedeeltelijke contacten**. Gedeeltelijke contacten tellen mee in het totaal, worden apart getoond en blijven buiten de invulgraad van velden, omdat ze nog niet zijn ingevuld.

### Sjablonen

Eén rij per sjabloon van die soort:

- de naam van het sjabloon, gemarkeerd met **Standaard** als nieuwe records van die soort er in deze kluis mee beginnen, en met **Inactief** als het is uitgeschakeld maar nog door sommige records wordt gevolgd;
- hoeveel records het volgen, en hun aandeel in het totaal, zoals **14 Dieren · 78%**;
- de versies waarop die records staan, zoals **v3 · 11 records** en **v2 · 3 records**.

Kies een versie om de lijst te openen, gefilterd op dat sjabloon en die versie. Kies **14 Dieren bekijken** om de lijst te openen, gefilterd op alleen het sjabloon. De lijst toont de filters bovenaan, zoals **Sjabloon: Huisdier** en **Versie: v2**. Verwijder er een door erop te kiezen, of kies **Filters wissen**.

Een sjabloon dat niemand volgt, heeft nog steeds zijn rij, met **0**, zodat je kunt zien dat het beschikbaar is.

### Invulgraad van velden

Kies een sjabloon, en eventueel een van de versies ervan. Monica toont elk veld van dat sjabloon, gegroepeerd per sectie, met hoeveel records het invullen, zoals **Chipnummer: 5 van 11 · 45%**.

- Het tweede getal telt de records waaraan het veld wordt aangeboden. Een veld dat in versie 3 is toegevoegd, wordt alleen aangeboden aan de records op versie 3, en Monica zegt er **Beschikbaar vanaf v3** onder.
- Een record telt één keer per veld, ook als het meerdere waarden erin heeft.
- Een waarde die door een eerdere sjabloonwissel apart is gezet, telt niet mee.
- Kies **Laagste invulgraad eerst** om de velden die mensen verwaarlozen bovenaan te zien, of **Volgorde van het formulier** om ze te lezen zoals het formulier ze toont.

Als niemand het sjabloon volgt dat je hebt gekozen, zegt Monica **Nog geen records gebruiken dit sjabloon.**

## Veel records naar een ander sjabloon verplaatsen

Het sjabloon van één persoon wijzigen wordt uitgelegd in @doc(contacts.change-template). Als veel records dezelfde wijziging nodig hebben, doe je dat in plaats daarvan vanuit de statistieken.

::::steps
:::step title="Kies het sjabloon dat je verlaat"
Open op de rij **Sjablonen** van het sjabloon dat je records verlaten, zoals **Paard**, het menu en kies **Sjabloon wijzigen…**. Het menu biedt dit alleen aan als de rij records heeft en een ander sjabloon ze kan overnemen.
:::

:::step title="Controleer welke records verhuizen"
Monica toont de reeks, zoals **Paard · 4 Dieren · Kluis Familie**. Ze neemt elk record van dat sjabloon in deze kluis dat niet is gearchiveerd. Om alleen de records op één versie te nemen, kies je die versie boven het aantal. Kies **4 Dieren bekijken** om ze in de lijst te zien.
:::

:::step title="Kies waar ze naartoe gaan"
Kies onder **Verplaatsen naar** het sjabloon dat de records moeten volgen. Elk ander sjabloon dat is ingeschakeld en een gepubliceerde versie heeft, wordt aangeboden. De records gaan naar de versie die het nu publiceert. Kies daarna **Voorbeeld van wijzigingen**.
:::

:::step title="Lees het voorbeeld"
Monica berekent wat de verplaatsing zou doen, zonder nog iets te wijzigen, zoals hieronder beschreven. Kies **Terug** om je keuze te wijzigen.
:::

:::step title="Bevestig"
Kies **Verplaats 4 Dieren**. Het getal is het aantal records dat volgens het voorbeeld kan worden verplaatst.
:::
::::

Monica toont dan het resultaat. Een grote reeks kost even tijd: de pagina toont hoe ver het is en werkt zichzelf bij. Je kunt weggaan en later terugkomen.

### Records bijwerken naar de nieuwste versie van hun sjabloon

Als sommige records van een sjabloon op een oudere versie staan, biedt de rij ervan **Bijwerken naar v3…** aan, met de versie die het sjabloon nu publiceert. Het zijn dezelfde drie stappen, met de bestemming al ingesteld en alleen de records op oudere versies genomen. Zelfs een kluis met één sjabloon kan het gebruiken.

### Wat het voorbeeld je vertelt

Het voorbeeld noemt de verplaatsing, zoals **Paard → Huisdier v3**, zegt hoeveel records kunnen worden verplaatst, en telt:

- **Records klaar om te verplaatsen**;
- **Records zonder apart gezette of herstelde veldwaarden**: hun pagina krijgt gewoon een andere vorm;
- **Records met apart gezette veldwaarden**: sommige van hun waarden hebben geen passend veld in het nieuwe sjabloon;
- **Records met herstelde veldwaarden**: waarden die door een eerdere wijziging apart zijn gezet, komen terug, omdat het nieuwe sjabloon er weer een veld voor heeft;
- **Herinneringen gepauzeerd** en **Herinneringen hervat**.

Kies **Details per veld** om elk veld te zien dat wordt aangeraakt en hoeveel records het betreft, zoals **Stalnaam · 2 Dieren**.

**Apart gezet** betekent dat Monica de waarde bewaart maar niet meer toont, omdat de pagina er niet meer om vraagt. Er wordt niets verwijderd. Een apart gezette waarde komt vanzelf terug zodra het record weer een sjabloon met een passend veld volgt. Bij een persoon kun je deze waarden lezen onder **Ongebruikte antwoorden**, zoals @doc(contacts.change-template) uitlegt.

Als een andere sjabloonwissel al een deel van de records verplaatst, noemt het voorbeeld ze en zegt het hoeveel er in deze reeks overblijven. Die records blijven buiten beschouwing.

### Wat er tijdens de verplaatsing gebeurt

Elk record wordt precies zo verplaatst als een enkel contact: Monica bewaart eerst de huidige toestand in de versiegeschiedenis ervan, verplaatst dan elke waarde naar het passende veld, zet apart wat geen plek heeft en pauzeert de herinneringen bij wat ze apart heeft gezet. Je kunt elk record terugzetten vanuit de versiegeschiedenis.

Een record dat na het voorbeeld is gewijzigd, bijvoorbeeld omdat iemand het met de hand heeft verplaatst, wordt overgeslagen in plaats van verplaatst naar iets wat niemand heeft bekeken. Hetzelfde geldt voor een record dat intussen is gearchiveerd of verwijderd. De andere worden nog steeds verplaatst.

### Het resultaat

Het resultaat zegt hoeveel records zijn verplaatst, overgeslagen of mislukt, zoals **3 Dieren verplaatst · 1 overgeslagen**, en geeft de reden bij elk record dat niet is verplaatst, zoals **Het sjabloon van dit dier is na het voorbeeld gewijzigd.** De statistieken tellen alleen de records die echt zijn verplaatst.

Kies **Betrokken Dieren bekijken** om de lijst te openen met alleen de records die deze wijziging heeft verplaatst, of **Terug naar statistieken**. Het filter verschijnt boven de lijst en je kunt het net als elk ander verwijderen.

## Wat je niet kunt doen

- Records van de ene kluis naar de andere verplaatsen, of van een persoon een dier maken. Een sjabloonwissel laat het record waar het is en van de soort die het is.
- Records een voor een kiezen. Een reeks is een sjabloon, of één versie ervan, in één kluis. Een soort record kan duizenden records bevatten, en daaruit kiezen is waar de gefilterde lijst voor dient.
- Records naar een oudere versie van een ander sjabloon verplaatsen. Een reeks gaat altijd naar de versie die het sjabloon nu publiceert.
