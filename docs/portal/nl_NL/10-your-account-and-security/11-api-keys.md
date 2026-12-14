---
id: security.api-keys
title: Een API-sleutel aanmaken
description: Maak een sleutel aan waarmee een script, een AI-assistent of het adresboek van je telefoon namens jou kan handelen, en lees waarom Monica hem maar één keer toont.
slug: api-sleutels
section: je-account-en-beveiliging
last_updated: 2026-11-20
---

# Een API-sleutel aanmaken

Met een API-sleutel kan een script, een AI-assistent of de contacten-app op je telefoon namens jou handelen, met precies de toegang die jij hebt. @doc(integrations.overview) legt uit welke je nodig hebt.

## Een sleutel aanmaken

::::steps
:::step title="Open je beveiligingsinstellingen"
Open je instellingen, kies **Beveiliging en toegang**, open **API-sleutels** onder **Wat namens jou handelt** en kies **Sleutel aanmaken**.

::screenshot{label="Het onderdeel API-sleutels van de beveiligingsinstellingen, met een knop Sleutel aanmaken en nog geen sleutels" src="1-settings.security.index.webp"}
:::

:::step title="Geef hem een naam"
Typ bij **Naam** iets wat je over een jaar nog herkent, zoals `Adresboek telefoon` of de naam van het script.
:::

:::step title="Zeg waar hij voor dient"
Kies bij **Wat deze sleutel gaat gebruiken** **Persoonlijk script** of **AI-assistent**. Dit onderscheidt je sleutels alleen in de lijst en in je logboek. Het verandert niets aan wat de sleutel kan bereiken.
:::

:::step title="Beslis over gevoelige velden"
Laat **Deze sleutel de waarden van als gevoelig gemarkeerde velden laten lezen** uit, tenzij een apparaat ze nodig heeft. Een adresboek op een telefoon kan worden gelezen door de andere toepassingen erop.
:::

:::step title="Maak hem aan"
Kies **Sleutel aanmaken**. Monica vraagt je eerst te bevestigen dat jij het bent.
:::
::::

:::warning
Kopieer de sleutel nu, met **Naar het klembord kopiëren**. Dit is de enige keer dat Monica hem kan tonen: ze bewaart alleen een onleesbaar gemaakte versie. Raak je hem kwijt, trek hem dan in en maak een nieuwe aan.
:::

Een sleutel verloopt nooit vanzelf. De lijst toont wanneer elke sleutel is aangemaakt en voor het laatst is gebruikt.

## Gebruik hem op je telefoon

Open **Contacten- en agenda-apps**, na **API-sleutels**, om het adres te zien. Gebruik in de contacten-app van je telefoon of computer dat adres, je e-mailadres en een API-sleutel als wachtwoord. Het wachtwoord van je account werkt daar niet. [CardDAV en CalDAV](/docs/carddav) loopt elk apparaat door.

Voor scripts legt de [API-referentie](/docs/api) uit hoe je de sleutel meestuurt.

## Een sleutel intrekken

Kies **Intrekken** bij de sleutel en bevestig. Alles wat hem nog gebruikt, werkt meteen niet meer, en de sleutel kan niet worden hersteld.
