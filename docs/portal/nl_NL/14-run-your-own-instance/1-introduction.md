---
id: hosting.introduction
title: Je eigen instantie draaien
description: Leer waaruit een instantie van Monica bestaat, wat er verandert als je er zelf een draait en welke pagina je voor welke taak leest.
slug: je-eigen-instantie-draaien
section: je-eigen-instantie-draaien
last_updated: 2026-12-06
---

# Je eigen instantie draaien

Monica is open source, en je kunt een exemplaar ervan op je eigen server draaien. Dat exemplaar heet een instantie. Deze pagina’s zijn voor de persoon die er een draait.

*Voor serverbeheerders van een zelf gehoste instantie.*

## Hetzelfde product, zonder de limieten

Een instantie die je zelf draait, is dezelfde Monica als monicahq.com. Geen enkele functie is voorbehouden aan de gehoste versie, en deze hele handleiding geldt voor de mensen die jouw instantie gebruiken.

Wat verandert, zijn de limieten. Zodra een instantie als zelf gehost is aangemerkt, heeft een account erop geen limiet op kluizen, contacten of opslag, wordt er niets te koop aangeboden en worden AI-assistenten niet afgeremd. @doc(reference.limits) noemt elk getal en zegt welke je kunt wijzigen.

:::note
Een instantie is pas zelf gehost als je dat zegt, door `MONICA_SELF_HOSTED` op `true` te zetten. Zonder die instelling gelden voor elk account de limieten van het gratis pakket op monicahq.com. Zie @doc(hosting.configuration).
:::

## Twee rollen

Deze pagina’s richten zich tot twee personen, die vaak dezelfde persoon zijn.

- **De serverbeheerder** draait de server: installeert Monica, stelt de omgeving in, houdt alles draaiende en maakt back-ups.
- **De beheerder** heeft een account op de instantie en beschikt over beheerderstoegang. Die werkt in de beheerruimte, binnen Monica, en heeft nooit een shell nodig.

Elke pagina zegt onder de eerste alinea voor welke van de twee ze is geschreven.

## Waaruit een instantie bestaat

- **De webapplicatie.** Monica zelf, geschreven in PHP, die antwoord geeft in de browser, aan de API en aan de telefoons die ermee synchroniseren.
- **Een database.** SQLite, MySQL, MariaDB of PostgreSQL. Daarin staat alles wat mensen vastleggen.
- **Een wachtrijverwerker.** Een proces dat werk op de achtergrond doet, zoals het versturen van een e-mail, zodat niemand daar op een scherm op hoeft te wachten.
- **Een planner.** Een proces dat op vaste tijden werk start. Het bezorgt elke vijf minuten de meldingen die aan de beurt zijn en ruimt elke nacht op.
- **Uitgaande e-mail.** Monica mailt aanmeldlinks, beveiligingsberichten en herinneringen. Zolang je geen mailservice instelt, schrijft het elke e-mail naar zijn logboek en verstuurt het niets.
- **Bestandsopslag.** De bestanden en foto’s die mensen toevoegen, standaard op de schijf van de server, of in een bucket die compatibel is met S3.
- **Een zoekmachine.** Optioneel. Zonder zoekmachine zoekt Monica in zijn eigen database.

## De licentie

Monica wordt gepubliceerd onder de GNU Affero General Public License, versie 3 of later (`AGPL-3.0-or-later`). Je mag het draaien, bestuderen en wijzigen. Laat je anderen een versie gebruiken die je hebt gewijzigd, dan vraagt de licentie je hun de broncode van je wijzigingen aan te bieden. De volledige tekst staat in het bestand `LICENSE.md` van de repository.

## Je instantie instellen

1. @doc(hosting.configuration). Elke instelling die je Monica via de omgeving geeft.
2. @doc(hosting.install). Installeer een instantie met Docker Compose of vanuit de broncode.

## Je instantie beheren

3. @doc(admin.first-administrator). Niemand is beheerder tot jij iemand aanwijst.
4. @doc(admin.overview). Wat een beheerder kan doen, en wat nooit.
5. @doc(admin.configuration). Wijzig een instelling zonder de server aan te raken.
6. @doc(admin.accounts). Opslag, toegang, deactiveren en verwijderen.
7. @doc(admin.moderation). Bekijk wat mensen bij de marktplaats indienen.
8. @doc(admin.flags). Bepaal wie een functie ziet die nog in ontwikkeling is.
9. @doc(admin.other-areas). Supportverzoeken, rapporten van agents, feedback op de changelog en facturering.

:::note
Dit onderdeel wordt nog geschreven. Het behandelt nog niet e-mail, bestandsopslag, aanmeldopties, zoeken, back-ups, upgrades en monitoring.
:::
