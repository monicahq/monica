---
id: vaults.settings
title: De naam, kleur, het standaardsjabloon en de secties van een kluis wijzigen
description: Geef een kluis een andere naam, wijzig haar kleur en beschrijving, kies het sjabloon waarmee nieuwe contacten erin beginnen en kies welke secties ze toont.
slug: kluisinstellingen
section: kluizen
last_updated: 2026-11-25
---

# De naam, kleur, het standaardsjabloon en de secties van een kluis wijzigen

Elke kluis heeft eigen instellingen: hoe ze heet, haar kleur, het sjabloon waarmee nieuwe contacten erin beginnen, en welke secties ze toont.

Deze instellingen staan onder het tabblad **Algemeen**. Het tabblad **Prullenbak** ernaast bevat wat je uit de kluis verwijderde: @doc(vaults.trash) legt het uit.

Om ze te openen, ga je naar de kluis en kies je **Kluisinstellingen** in de zijbalk.

::screenshot{label="Het scherm Kluisinstellingen van de kluis Persoonlijk, met Hoe deze kluis heet, Waarmee een nieuw contact begint, Wat deze kluis toont en Deze kluis verwijderen" src="1-vaults.settings.index.webp"}

## De naam of kleur wijzigen

::::steps
:::step title="De gegevens wijzigen"
Wijzig bij **Hoe deze kluis heet** de **Naam**, de **Beschrijving** of de **Kleur**.
:::

:::step title="Opslaan"
Kies **Wijzigingen opslaan** onder dat paneel.
:::
::::

Monica zegt **De kluis is opgeslagen.** De nieuwe naam en kleur verschijnen meteen in de kluiswisselaar en bij **Je kluizen**. Binnen de kluis verandert niets.

## Kiezen waarmee een nieuw contact begint

Een sjabloon bepaalt welke tabbladen, secties en velden de pagina van een contact bevat. Elke kluis heeft één standaardsjabloon voor nieuwe contacten, en **Iemand toevoegen** gebruikt het tenzij je op het formulier een ander kiest. @doc(concepts.model) legt sjablonen uit.

::::steps
:::step title="Het sjabloon kiezen"
Open bij **Waarmee een nieuw contact begint** de lijst **Standaardsjabloon**. De lijst groepeert de gepubliceerde versies van elk van je contactsjablonen, en markeert de nieuwste met **(nieuwste)**.
:::

:::step title="Opslaan"
Kies **Wijzigingen opslaan** onder dat paneel.
:::
::::

Monica zegt **Het sjabloon is opgeslagen.** Alleen contacten die je vanaf nu toevoegt, beginnen ermee: contacten die al in de kluis staan, houden het sjabloon waarop ze zijn geschreven. Om er een naar een andere versie te verplaatsen, zie @doc(contacts.edit).

Alleen gepubliceerde versies staan in de lijst. Een concept waaraan je nog werkt, wordt niet aangeboden tot je het publiceert.

Als je een sjabloon verwijdert dat een kluis als standaard gebruikt, blijft de kluis zonder over. Het formulier voor een nieuw contact zegt dan **Deze kluis heeft geen sjabloon waarmee nieuwe contacten beginnen** tot je hier een ander standaardsjabloon kiest.

## Kiezen welke secties de kluis toont

De zijbalk van een kluis heeft drie secties onder **Overzicht**, **Herinneringen** en **Kluisinstellingen**:

| Sectie | Wat ze bevat |
| --- | --- |
| **Personen** | De contacten van de kluis, de recordsoorten die je zelf bedacht en de groepen ervan |
| **Spullen** | De bezittingen van de kluis. Ze verschijnt pas als je account een bezittingstype heeft |
| **Kennis** | De notities en lijsten van de kluis |

Als je er een in deze kluis nooit gebruikt, kun je haar verbergen.

::::steps
:::step title="De schakelaars omzetten"
Zet bij **Wat deze kluis toont** elke sectie uit die je niet gebruikt. Het woord naast elke schakelaar zegt **Getoond** of **Verborgen**.
:::

:::step title="Opslaan"
Kies **Wijzigingen opslaan** onder dat paneel.
:::
::::

Monica zegt **De kluis is opgeslagen.** De verborgen secties verlaten de zijbalk van deze kluis, en een verborgen sectie **Personen** verlaat ook het zoeken: de personen van deze kluis worden niet gevonden met de zoekopdracht van de kluis, noch als je alle kluizen doorzoekt. De zijbalken van je andere kluizen blijven ongewijzigd.

Een sectie verbergen verwijdert niets, en is nooit een manier om iets privé te houden:

- Een contact, een bezitting of een notitie opent nog steeds via een link, een herinnering of een bladwijzer.
- De API en de assistenten die je verbindt, lezen en wijzigen nog steeds alles in de sectie.
- De schakelaar weer aanzetten en opslaan brengt de sectie terug zoals ze was.

## Volgende stappen

- @doc(vaults.delete, "Een kluis verwijderen") die je niet meer nodig hebt.
- @doc(contacts.add, "Een persoon toevoegen") met het nieuwe standaardsjabloon.
