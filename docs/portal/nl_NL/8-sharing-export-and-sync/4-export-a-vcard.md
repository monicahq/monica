---
id: export.vcard
title: Een contact exporteren als vCard
description: Download één contact als .vcf-bestand dat elk adresboek kan importeren, om het eenmalig over te dragen.
slug: een-vcard-exporteren
section: delen-exporteren-en-synchroniseren
last_updated: 2026-11-20
---

# Een contact exporteren als vCard

Een vCard is een klein bestand, eindigend op `.vcf`, dat elk adresboek kan lezen: de contacten-app op een telefoon, een e-mailprogramma of een andere kopie van Monica. Exporteer er een wanneer je een contact eenmalig wilt overdragen, of een kopie van iemand wilt bewaren voordat je die persoon verwijdert.

## Een contact exporteren

::::steps
:::step title="Het contact openen"
Open de pagina van de persoon die je wilt exporteren, zoals Joey Tribbiani.
:::

:::step title="Exporteren"
Open het menu naast **Contact bewerken** en kies **Exporteren als vCard**. Je browser downloadt een bestand met de naam van het contact, zoals `joey-tribbiani.vcf`.

::screenshot{label="De bovenkant van Joey Tribbiani’s pagina, met de knop Contact bewerken en de menuknop ernaast" src="1-contacts.show.webp"}
:::

:::step title="Het elders openen"
Open het bestand op het apparaat of in het programma dat het contact moet ontvangen. De meeste adresboeken importeren het meteen.
:::
::::

## Wat het bestand bevat

Het bestand bevat wat een adresboek begrijpt: de naam, de bijnaam, de verjaardag, de e-mailadressen, de telefoonnummers, de postadressen, de website en de foto. Al het andere wat je in Monica hebt geschreven, zoals notities, relaties en activiteiten, blijft in Monica.

:::warning
Het bestand bevat velden die je als gevoelig hebt gemarkeerd. Iedereen die het ontvangt, kan ze lezen. Wil je maar een deel van de gegevens delen, gebruik dan in plaats daarvan @doc(sharing.create-link, "een deellink").
:::

## Wat niet beschikbaar is

- **Eén contact tegelijk.** Er is nog geen manier om vanaf het web een hele kluis of je hele account te exporteren.

Om een bestand met contacten te importeren, volg je @doc(import.vcard). Om contacten vanaf een telefoon binnen te halen, of een telefoon en een kluis voortdurend gelijk te houden, stel je [CardDAV en CalDAV](/docs/carddav) in. Dat werkt in beide richtingen.

## Volgende stappen

- @doc(integrations.overview, "Monica koppelen aan andere hulpmiddelen") voor voortdurende synchronisatie.
