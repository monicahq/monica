---
id: templates.change
title: Een sjabloon wijzigen
description: Voeg pagina’s, secties en velden toe, verplaats, hernoem of verwijder ze in een concept en publiceer het resultaat als nieuwe versie.
slug: een-sjabloon-wijzigen
section: sjablonen-en-aanpassen
last_updated: 2026-11-25
---

# Een sjabloon wijzigen

Voeg de pagina’s, secties en velden van een sjabloon toe, verplaats, hernoem of verwijder ze, en publiceer het resultaat als nieuwe versie. Contacten die al op het sjabloon staan, tonen wat ze toonden totdat je ze verplaatst, zoals @doc(templates.versions) uitlegt.

Open je instellingen, kies **Sjablonen** en daarna **Openen** bij het sjabloon, of **Verder met het concept** als er al een concept loopt.

## Een concept beginnen

Een gepubliceerde versie kan niet worden gewijzigd. De bouwer zegt **Deze versie is gepubliceerd en kan dus niet meer worden gewijzigd**, en de bediening ervan is niet beschikbaar.

::screenshot{label="De bouwer van Basiscontact, gepubliceerd als v1, met de melding dat het niet kan worden gewijzigd en de knop Een nieuwe versie maken" src="1-settings.templateBuilder.index.webp"}

Kies **Een nieuwe versie maken**. Monica zegt **Er is een concept begonnen** en kopieert de gepubliceerde versie erin. De gepubliceerde versie blijft ongewijzigd, en elk contact erop werkt als voorheen. Een sjabloon heeft hooguit één concept: als er een bestaat, opent **Verder met het concept** het.

Om een concept te laten vallen, kies je **Concept verwijderen** en daarna **Verwijderen**. Wat gepubliceerd was, blijft ongewijzigd.

## Pagina’s

Een pagina is een tabblad op de pagina van het contact.

- Kies **Een pagina toevoegen** en geef die een naam van een woord of twee, zoals `Werk`.
- Kies in **Deze pagina** voor **Hernoemen**, **Volgorde wijzigen** om tabbladen naar links en rechts te verplaatsen, of **Verwijderen**.

Een pagina kan alleen worden verwijderd als er geen sectie op staat, en een sjabloon houdt altijd minstens één pagina.

## Secties

- **Een sectie toevoegen aan Algemeen**, met de naam van het tabblad waarop je zit, voegt een sectie toe. Kies een merkteken, geef de sectie een naam en kies **Toevoegen**.
- **Hernoemen** wijzigt de kop ervan op dit sjabloon.
- **Verplaatsen naar** zet de sectie op een andere pagina.
- Sleep de sectie aan de handgreep om de plek op de pagina te wijzigen.
- **Verwijderen** haalt de sectie van dit sjabloon. De sectie zelf blijft onaangeroerd, en elk ander sjabloon dat haar draagt blijft ongewijzigd.

Een sectie kan door meer dan één sjabloon worden gedragen. Wanneer je een veld wijzigt in een gedeelde of gepubliceerde sectie, geeft Monica de sectie een nieuwe versie, en de andere sjablonen blijven precies zoals ze zijn.

## Velden

- **Een veld toevoegen** opent een pagina met de vragen **Hoe heet het?** en **En wat voor soort ding is het?** Typ een **Label**, kies een type en kies **Het veld toevoegen**. Een type dat keuzes biedt, vraagt ook uit welke waardelijst de keuzes komen, zoals @doc(customise.value-lists) uitlegt.
- Kies een veld om de instellingen ervan te openen: het **Label**, de **Helptekst** en de **Tijdelijke tekst**, en of het **Verplicht**, **Gevoelig** of **Uitgelicht** is. Kies **Veld opslaan**.
- Sleep een veld aan de handgreep om het binnen de sectie te verplaatsen.
- Om een veld te verwijderen, open je het en kies je **Veld verwijderen**, en bevestig je. Het wordt alleen uit het concept verwijderd. De gepubliceerde versie houdt het.

Het type van een veld ligt vast zodra het is toegevoegd. Om het te wijzigen, verwijder je het veld en voeg je het veld toe dat je wilt.

### Velden in een herhaald blok

Een **Herhaler** bevat velden waarnaar voor elk item opnieuw wordt gevraagd, zoals de persoon en de rol van elke verzorger van een huisdier. Open de herhaler en kies **Een veld erin toevoegen**. Een herhaler kan niet in een andere herhaler staan.

### Gevoelige en uitgelichte velden

- **Gevoelig** verbergt de waarde op het scherm totdat je die zichtbaar maakt, en laat haar weg uit een deellink tenzij je gevoelige velden meeneemt. Het is geen slot: iedereen die in je account is aangemeld, kan de waarde zichtbaar maken.
- **Uitgelicht** toont de waarde in de kop van de pagina van het contact, en ook in de sectie zelf.

Monica gebruikt ook enkele velden om duplicaten op te sporen, zoals de velden voor e-mail en telefoon van **Basiscontact**. Deze instelling kan op dit moment niet vanuit de bouwer worden gewijzigd.

## Het concept publiceren

Kies **Deze versie publiceren**. Monica zegt dat de versie is gepubliceerd, en vanaf dat moment kan ze niet meer worden gewijzigd.

:::note
Als een sjabloon meerdere pagina’s heeft, moet elke pagina minstens één sectie bevatten voordat je publiceert. Verwijder eerst een lege pagina, of voeg er een sectie aan toe.
:::

Publiceren verandert geen enkel contact. Om contacten naar de nieuwe versie te verplaatsen, zie @doc(templates.apply-new-version). Wil je dat nieuwe contacten ermee beginnen, kies de versie dan als standaardsjabloon in @doc(vaults.settings, "de kluisinstellingen").

## Wat een sjabloon beschrijft

Als je een sjabloon aanmaakt, zegt **Wat het beschrijft** of het voor contacten is of voor één soort record dat je hebt gemaakt, zoals **Dieren**. Het bepaalt waar het sjabloon wordt aangeboden: een sjabloon voor contacten verschijnt alleen als iemand een contact toevoegt, en een sjabloon voor dieren alleen als iemand een dier toevoegt.

Deze keuze kan later niet worden gewijzigd, want elk record dat met het sjabloon is gemaakt zou dan velden tonen die voor iets anders bedoeld zijn. Als je de verkeerde hebt gekozen, maak dan een ander sjabloon aan en verwijder dit sjabloon zolang niets het gebruikt.

## Een sjabloon hernoemen of verwijderen

Kies bij het sjabloon **Bewerken** om de **Naam** en **Beschrijving** te wijzigen. De slug, de korte naam in het adres, verandert nooit, zodat oude links blijven werken.

Om een sjabloon te verwijderen, kies je op hetzelfde scherm **Sjabloon verwijderen** en bevestig je. Monica weigert zolang een contact nog een van de versies gebruikt, en zegt **Het sjabloon toont nog records en blijft**. Verplaats die contacten eerst naar een ander sjabloon, een voor een zoals @doc(contacts.change-template) uitlegt, of allemaal tegelijk vanuit de statistieken van de lijst, zoals @doc(templates.change-many) uitlegt. De slug van een verwijderd sjabloon blijft bezet, zodat een oude link nooit iets anders kan bereiken.

Je laatste sjabloon voor contacten kan niet worden verwijderd, omdat een nieuwe kluis je eigen contact ermee laat beginnen. Het scherm zegt dat in plaats van de knop. Wanneer je een sjabloon verwijdert waarmee een kluis zijn nieuwe records begint, gaat die kluis over naar **Basiscontact**, of naar het volgende sjabloon dat Monica meeleverde als Basiscontact weg is, en daarna naar een van je eigen sjablonen.

De schermen noemen een sjabloon uitschakelen in plaats van verwijderen. Daar is op het web nog geen bediening voor.

## Meegeleverde sjablonen

De sjablonen die Monica meelevert, zoals **Basiscontact**, **Basisdier** en **Dier**, staan onder **Meegeleverd met Monica**. Ze werken zoals ze zijn, en de lijst stelt voor er een te kopiëren voordat je iets wijzigt. Volg @doc(templates.build-your-own) om een eigen kopie te maken.

## Volgende stappen

- @doc(templates.apply-new-version, "Contacten naar de nieuwe versie verplaatsen").
- @doc(templates.import-export, "Het sjabloon delen als bestand").
