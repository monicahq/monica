---
id: import.monica-classic
title: Overstappen van Monica Classic
description: Exporteer je gegevens uit Monica Classic als JSON-bestand, lees het in Monica, kies de kluis waar het in komt en controleer wat is overgekomen.
slug: overstappen-van-monica-classic
section: begin-hier
last_updated: 2026-12-11
---

# Overstappen van Monica Classic

Breng de personen die je hebt vastgelegd in Monica Classic, de eerdere versie van Monica, over naar deze versie.

Monica Classic heet ook Monica 4, en die naam gebruiken de importschermen. De overstap bestaat uit twee stappen: je exporteert je gegevens uit Monica Classic als één bestand, en je importeert dat bestand hier. Er wordt niets in Monica geschreven voordat je hebt gezien wat het bestand bevat en hebt gekozen waar het heen gaat, dus je kunt het bestand eerst lezen en daarna beslissen.

## Voordat je begint

- **Een Monica-account.** Heb je er nog geen, volg dan eerst @doc(start.create-account).
- **Toegang tot je Monica Classic-account.** Je moet je er nog één keer bij kunnen aanmelden om de export aan te vragen.
- **Een kluis voor de gegevens, of ruimte voor een nieuwe.** De import schrijft alles in één @doc(concepts.model, "kluis"), een die je al hebt of een nieuwe die hij aanmaakt. Het gratis pakket beperkt hoeveel contacten en kluizen een account bevat, zoals @doc(reference.limits) opsomt. Bevat het bestand meer contacten dan het pakket toestaat, of komt een nieuwe kluis daarboven uit, dan weigert Monica te beginnen en meldt het welke limiet in de weg staat.

## Je gegevens exporteren uit Monica Classic

Monica Classic biedt twee exports. Kies **Exporteren naar Json**. De SQL-export is bedoeld voor mensen die Monica Classic op hun eigen server draaien, en Monica kan hem niet lezen.

::::steps
:::step title="Open het exportscherm"
Meld je aan bij Monica Classic, open **Instellingen** en kies dan **Gegevens exporteren**.
:::

:::step title="Vraag de JSON-export aan"
Kies onder **Exporteren naar Json** de optie **Exporteren naar Json**. Monica Classic meldt **Je export is ingediend**, en de export verschijnt onder **Laatste exports** als **Ingediend**.

::screenshot{label="Het scherm Gegevens exporteren van Monica Classic, met de knoppen Exporteren naar SQL en Exporteren naar Json, en een JSON-export die onder Laatste exports als Ingediend staat" src="1-classic.settings.export.webp"}
:::

:::step title="Wacht op de e-mail"
Het klaarmaken van het bestand duurt een paar minuten. Monica Classic stuurt je een e-mail als het klaar is.

::screenshot{label="De e-mail van Monica Classic met de melding dat de gegevensexport klaarstaat om te downloaden, met een knop Export downloaden" src="2-classic.email--export-ready.webp"}
:::

:::step title="Download het bestand"
Kies **Export downloaden** in de e-mail, of **Downloaden** naast de export op het scherm **Gegevens exporteren**. Je krijgt een bestand dat eindigt op `.json`. Bewaar het op een plek waar je het terugvindt.
:::
::::

:::warning
Het bestand is niet versleuteld. Het bevat alles uit je Monica Classic-account, dus iedereen die het in handen krijgt, kan alles lezen. Verwijder het zodra de import klaar is.
:::

## Het bestand in Monica lezen

Monica leest eerst het hele bestand en vertelt je wat het bevat. Deze stap schrijft niets.

::::steps
:::step title="Open Importeren"
Open in Monica je instellingen en kies **Importeren**.
:::

:::step title="Kies het bestand"
Kies het `.json`-bestand dat je hebt gedownload bij **Het te importeren bestand** en kies dan **Dit bestand lezen**. Monica vraagt eerst om je wachtwoord of je passkey, omdat het bestand een heel account bevat. Het bestand mag maximaal 512 MB groot zijn.
:::

:::step title="Controleer wat het bestand bevat"
Het scherm **Importeren uit Monica 4** gaat open. Onder **Wat het bestand bevat** telt Monica elk soort item in het bestand: contacten, herinneringen, notities, activiteiten, relaties enzovoort. Komt iets niet over, dan staat dat bij het aantal vermeld.

::screenshot{label="Het scherm Importeren uit Monica 4, met de melding dat het bestand is gelezen, en Wat het bestand bevat met het aantal contacten, herinneringen, telefoongesprekken, activiteiten, adressen, notities en andere soorten" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Kan Monica het bestand niet lezen, dan meldt het waarom en wordt er niets geschreven. De meest voorkomende reden is een bestand dat geen JSON-export van Monica Classic is, zoals de SQL-export. Exporteer het opnieuw als JSON en upload het nieuwe bestand.

## Waarom sommige dingen niet overkomen

Onder **Waarom sommige items niet worden geïmporteerd** noemt Monica de reden en het aantal dingen dat elke reden dekt. De twee die je het vaakst ziet, zijn deze:

- **Dezelfde relatie, van de andere kant gezien, is één keer geïmporteerd.** Monica Classic legde elke relatie twee keer vast, één keer vanuit elke persoon. Ross is Emma’s ouder, en Emma is Ross’ kind: Monica legt dat één keer vast, en het is op beide pagina’s te zien.
- **Niets van deze soort wordt in een kluis bewaard.** Sommige dingen hoorden bij het Monica Classic-account in plaats van bij de personen erin, zoals de andere gebruikers, de geschiedenis van wijzigingen en de herinneringsregels. Monica heeft voor die dingen geen plek in een kluis.

Lees deze lijst voordat je begint. Staat er iets in dat je belangrijk vindt, dan kun je het bestand nog steeds bewaren en later beslissen.

## Kies waar het heen gaat

::::steps
:::step title="Kies een kluis"
Houd onder **Waar het bestand heen gaat**, bij **Kluis**, **Een nieuwe kluis** gekozen om alles in een eigen kluis te zetten, en geef die een naam bij **Naam van de nieuwe kluis**. Of kies een kluis die je al hebt om de personen daaraan toe te voegen.

::screenshot{label="Het paneel Waar het bestand heen gaat, met Een nieuwe kluis gekozen, de naam Monica 4 voor de nieuwe kluis, Ik ben geen van hen gekozen onder Welk van deze contacten ben jij, de resterende opslag en de knop De import starten" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Zeg welk contact jij bent"
Kies bij **Welk van deze contacten ben jij** het contact dat jou voorstelt in Monica Classic, als dat er is. Dat contact sluit zich bij jou aan in de kluis, en niets wat je al over jezelf hebt vastgelegd wordt overschreven. Kies anders **Ik ben geen van hen**.
:::

:::step title="Start de import"
Kies **De import starten**. Monica toont de voortgang en schrijft het bestand in de kluis. Je kunt het scherm verlaten: Monica stuurt je een e-mail als het klaar is.
:::
::::

Staat je pakket nog een kluis toe, dan is een nieuwe kluis de veiligere keuze de eerste keer. Alles uit Monica Classic blijft bij elkaar, en is het resultaat niet wat je wilde, dan kun je die kluis verwijderen zonder iets anders aan te raken, zoals @doc(vaults.delete) uitlegt.

Wil je niet verder, kies dan onderaan het scherm **Deze import verwerpen**. Het geüploade bestand wordt verwijderd, en er is niets in een kluis geschreven. Een bestand dat je niet start en niet verwerpt, wordt na zeven dagen verworpen.

:::note
Importeer je hetzelfde bestand twee keer, dan waarschuwt Monica je dat het al eerder is geïmporteerd. Opnieuw importeren voegt een tweede kopie toe van alles wat het bevat.
:::

## Controleer wat is overgekomen

Als de import klaar is, meldt het scherm **De import is klaar.** en toont het **Wat is geïmporteerd**, soort voor soort, met wat is overgekomen en wat is weggelaten.

::screenshot{label="Het afgeronde scherm Importeren uit Monica 4, met de tabel Wat is geïmporteerd die per soort toont hoeveel er is overgekomen en hoeveel er is weggelaten" src="5-settings.accountImports.show--finished.webp"}

Onder **Weggelaten, en waarom** toont Monica de dingen die niet zijn overgekomen, elk met de reden. Een herinnering voor één datum die al voorbij is, wordt bijvoorbeeld weggelaten, en foto’s en documenten worden dat ook als deze Monica geen bestanden bewaart.

Kies **De kluis openen** om je personen te zien. Je kunt de import op elk moment terugvinden onder **Eerdere imports**, op het scherm **Importeren**.

Stop je een import terwijl hij loopt, met **De import stoppen**, dan verwijdert Monica alles wat het tot dan toe had geschreven, en is je account zoals het was voordat de import begon.

## Wat je hierna kunt doen

- Blader door je personen in de kluis, zoals @doc(contacts.list) laat zien.
- Stond dezelfde persoon al in Monica, dan vindt @doc(duplicates.review) die voor je.
- Lees @doc(concepts.model) om te zien hoe de personen die je hebt overgebracht zijn ingedeeld.
