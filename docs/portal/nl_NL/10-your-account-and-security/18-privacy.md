---
id: concepts.privacy
title: Wat Monica bewaart en wie het kan zien
description: Bekijk wat Monica over jou en je contacten opslaat, wat beheerders wel en niet kunnen zien en wat je account verlaat.
slug: privacy
section: je-account-en-beveiliging
last_updated: 2026-11-27
---

# Wat Monica bewaart en wie het kan zien

Wat er over jou en de mensen die je vastlegt wordt opgeslagen, en wie erbij kan.

## Je account is van jou alleen

Een account bevat één persoon. Niemand anders meldt zich erbij aan en niemand voegt zich bij je kluizen. De mensen over wie je schrijft, krijgen er nooit bericht van en hebben geen toegang tot wat je schreef. @doc(concepts.model) legt het idee uit.

## Wat de beheerder van jouw Monica ziet

Elke instantie van Monica, monicahq.com inbegrepen, heeft beheerders die ervoor zorgen: voor de accounts, de opslag en de instellingen. Hun schermen tonen wat een account is, nooit wat er in zijn kluizen zit:

- **Dit zien ze:** je naam en e-mailadres, wanneer het account is aangemaakt en voor het laatst is aangemeld, hoe je je aanmeldt en of tweestapsverificatie aan staat, hoeveel kluizen en contacten je hebt en hoeveel opslag je gebruikt.
- **Dit zien ze nooit via hun schermen:** je contacten, wat je over hen schreef, je herinneringen of je bestanden.

Een assistent die met je account is verbonden, kan de beheerders ook een melding sturen over een hulpmiddel dat niet werkte. Er wordt gevraagd de details van je kluizen weg te laten, maar wat de assistent schrijft, is aan de assistent. Zie @doc(security.assistants).

Wat een beheerder met een account doet, zoals het uitzetten ervan, wordt op zijn naam vastgelegd. Een beheerder kan ook een account en alles erin verwijderen, meestal omdat de eigenaar het aan support vroeg. De vastlegging daarvan bewaart het accountnummer en verder niets over jou.

## Wat je account verlaat, en alleen als jij dat kiest

- **Een deellink** toont één contact, met wat jij koos, aan wie hem heeft. @doc(sharing.what-a-link-shows) somt precies op wat.
- **Een vCard-bestand** bevat één contact, inclusief als gevoelig gemarkeerde velden. Zie @doc(export.vcard).
- **Een API-sleutel of een verbonden assistent** handelt namens jou, met jouw toegang. Zie @doc(integrations.overview).

## Als gevoelig gemarkeerde velden

Een veld dat in een sjabloon als gevoelig is gemarkeerd, is op het scherm verborgen totdat je het onthult. Het wordt weggelaten uit deellinks tenzij je het opneemt, weggelaten uit het adresboek van je telefoon tenzij de sleutel het toestaat, en weggelaten uit de kolommen van de lijst met personen. Het is geen slot: iedereen die bij je account is aangemeld, kan het onthullen.

## Hoe geheimen worden bewaard

- **Je wachtwoord** wordt onleesbaar opgeslagen, zodat het niet kan worden teruggelezen, ook niet door een beheerder.
- **Je tweestapskoppeling en herstelcodes** worden versleuteld opgeslagen.
- **Aanmeldlinks, deellinks en API-sleutels** worden onleesbaar opgeslagen. Daarom toont Monica elke sleutel en elke deellink maar één keer.

## Wat Monica over jou vastlegt

Je @doc(account.logs, "logboek") bewaart elke handeling op je account, met tijd en internetadres, en een kopie van elke e-mail die naar je is gestuurd, zonder de links. Je kunt ze op elk moment lezen. Ze worden samen met je account verwijderd.

## Wie verantwoordelijk is

Op monicahq.com runnen wij de dienst, en onze [voorwaarden](https://monicahq.com/terms) en ons [privacybeleid](https://monicahq.com/privacy) zijn van toepassing. Bij een instantie die iemand op zijn eigen server draait, heeft diegene je gegevens in beheer en beslist diegene hoe ze worden bewaard en geback-upt.
