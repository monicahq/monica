---
id: import.vcard
title: Een vCard-bestand importeren
description: Haal de contacten uit een .vcf-bestand binnen in een kluis, bekijk eerst wat het bestand bevat, en kies wat er gebeurt met personen die de kluis al heeft.
slug: een-vcard-bestand-importeren
section: delen-exporteren-en-synchroniseren
last_updated: 2026-12-20
---

# Een vCard-bestand importeren

Een vCard-bestand, eindigend op `.vcf`, is wat een telefoon, een e-mailaanbieder of een andere contactenapplicatie exporteert. Het bevat één contact of er veel. Monica leest het, toont wat het bevat en voegt de contacten aan een kluis toe zodra je bevestigt.

Je kunt de import op twee plekken starten:

- **Vanaf de pagina Personen van een kluis.** De contacten komen in die kluis en er wordt niet gevraagd waar ze heen moeten.
- **Vanaf het scherm Importeren in je instellingen.** Je kiest de kluis, of geeft een nieuwe een naam, zodra het bestand is gelezen.

## Voordat je begint

- **Een manier om te bevestigen dat jij het bent.** Als je **Dit bestand lezen** kiest, vraagt Monica je te bevestigen dat jij het bent, met je wachtwoord, een passkey of een link die naar je e-mailadres is gestuurd.
- **Een kluis voor de contacten, of ruimte voor een nieuwe.** Het gratis pakket beperkt hoeveel contacten en kluizen een account bevat, zoals @doc(reference.limits) opsomt. Zou het bestand een limiet overschrijden, dan weigert Monica te starten en zegt ze welke.

## Het bestand in een kluis importeren

::::steps
:::step title="De import openen vanuit de kluis"
Open de kluis en dan **Personen**. Kies in het menu naast **Iemand toevoegen** **Een vCard-bestand importeren**. Het scherm noemt de kluis waarin de contacten komen.
:::

:::step title="Het bestand kiezen"
Kies je `.vcf`-bestand en selecteer **Dit bestand lezen**. Er wordt nog niets weggeschreven. Monica toont hoeveel contacten het bestand bevat en hoeveel e-mailadressen, telefoonnummers, adressen en foto’s ze hebben.
:::

:::step title="De import starten"
De kluis wordt getoond en kan niet worden gewijzigd. Selecteer **De import starten**. Wanneer hij klaar is, ontvang je een e-mail en toont het scherm hoeveel contacten er zijn binnengekomen en welke kaarten zijn weggelaten.
:::
::::

Op deze manier werkt alleen een vCard-bestand. Een export van Monica die vanuit een kluis wordt verstuurd, wordt na het lezen geweigerd, en de reden verwijst je naar het scherm Importeren in je instellingen.

## Het bestand importeren vanuit de instellingen

::::steps
:::step title="Het importscherm openen"
Open **Instellingen** en dan **Importeren**. Het scherm toont elk soort bestand dat het accepteert: een export van Monica 4 en een export van Monica, beide eindigend op `.json`, en een vCard-bestand, eindigend op `.vcf`.
:::

:::step title="Het bestand kiezen"
Kies je `.vcf`-bestand en selecteer **Dit bestand lezen**. Er wordt nog niets weggeschreven, en Monica toont wat het bestand bevat.
:::

:::step title="De kluis kiezen"
Kies een bestaande kluis, of geef een nieuwe een naam. Een vCard-bestand vraagt nooit welk contact jij bent, omdat het niemand noemt.
:::

:::step title="De import starten"
Selecteer **De import starten**. Wanneer hij klaar is, ontvang je een e-mail en toont het scherm hoeveel contacten er zijn binnengekomen en welke kaarten zijn weggelaten.
:::
::::

## Wanneer personen al in de kluis staan

Elk geïmporteerd contact onthoudt de identificatiecode van de kaart waar het vandaan komt. Wanneer de kluis al contacten bevat die van kaarten uit dit bestand zijn gemaakt, meldt Monica hoeveel het er zijn en vraagt ze één keer voor alle:

- **Overslaan.** Dit is de keuze die al is geselecteerd.
- **Opnieuw toevoegen als nieuwe contacten.** Elk paar verschijnt dan op het scherm Duplicaten, waar je ze kunt samenvoegen.

Een import voegt alleen contacten toe. Hij wijzigt nooit een contact dat de kluis al bevat, voegt er niets in samen en vervangt het niet.

## Wat er binnenkomt

Elke naam, elk e-mailadres, telefoonnummer, postadres, elke verjaardag en ingesloten foto komt binnen. Wat het sjabloon van het contact geen veld voor heeft, blijft op de kaart van het contact staan, en het verslag telt het. Een foto die als webadres is opgegeven, wordt niet gedownload, en het verslag telt hem als niet binnengebracht.

Sommige kaarten worden weggelaten, en het verslag noemt elk ervan met zijn positie in het bestand en de naam die het droeg:

- een kaart die beschadigd of afgekapt is;
- een kaart zonder naam, organisatie, bijnaam, e-mailadres of telefoonnummer;
- een groepskaart, die andere kaarten als leden opsomt.

Elke kaart van het bestand wordt geïmporteerd of genoemd, dus er verdwijnt er niet stilletjes een.

## Een import ongedaan maken

Terwijl de import schrijft, selecteer je **De import stoppen** en daarna **Stoppen en ongedaan maken** om alles wat hij schreef te verwijderen. Je account blijft zoals het was voordat hij begon.

## Volgende stappen

- @doc(export.vcard) om een contact als bestand mee te nemen.
- @doc(import.monica-classic) om van Monica Classic over te stappen.
