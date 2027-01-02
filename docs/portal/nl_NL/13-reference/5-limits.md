---
id: reference.limits
title: Limieten en standaardwaarden
description: Zoek elk getal op waarmee Monica werkt, zoals wachtwoordlengte, geldigheid van links en opslag, en wie elk getal kan wijzigen.
slug: limieten-en-standaardwaarden
section: naslag
last_updated: 2026-12-20
---

# Limieten en standaardwaarden

Elk getal waarmee Monica werkt. **Wie het kan wijzigen** zegt of het overal hetzelfde is, of dat wie jouw Monica beheert het instelt, op het configuratiescherm van de beheerder of in de configuratie van de instantie. Als een scherm of een e-mail een getal noemt, is dat getal het getal dat voor jou geldt.

## Aanmelden

| Wat | Standaardwaarde | Wie het kan wijzigen |
| --- | --- | --- |
| Wachtwoord | Minstens 12 tekens, met hoofdletters en kleine letters, een cijfer en een symbool, en geen wachtwoord dat bekend is uit een datalek. Minstens 8 tekens op een instantie die niet in productie draait | Vast |
| Onthoud mij | 400 dagen | Beheerder |
| Aanmeldlink | Werkt één keer, 5 minuten lang | Beheerder, die links ook kan uitschakelen |
| Link om een nieuw wachtwoord te kiezen | Werkt 60 minuten, één nieuwe link per minuut | Vast |
| Link om je e-mailadres te bevestigen | Werkt 60 minuten | Vast |
| Verkeerde wachtwoorden voor een pauze | 5 voor hetzelfde adres vanaf dezelfde plek | Vast |
| Verzoeken om een link, een nieuw wachtwoord, een bevestiging of een code voor tweestapsverificatie | 6 per minuut | Vast |
| Herstelcodes | 8 codes van 10 tekens, elk één keer te gebruiken | Vast |
| Bevestigen dat jij het bent, vóór een gevoelige wijziging | Blijft 3 uur geldig | Configuratie van de instantie |

## Het gratis pakket op monicahq.com

| Wat | Standaardwaarde | Wie het kan wijzigen |
| --- | --- | --- |
| Kluizen | 1 | Beheerder |
| Contacten, over alle kluizen heen | 30, zonder gedeeltelijke contacten en zonder het contact dat jou voorstelt | Beheerder |
| Opslag | 100 MB | Beheerder |
| Opslag met volledige toegang | 10 GB | Beheerder |

Een instantie die iemand op een eigen server draait, heeft geen van deze limieten.

## Bestanden en foto’s

| Wat | Standaardwaarde | Wie het kan wijzigen |
| --- | --- | --- |
| Eén bestand | Tot 10 MB | Beheerder |
| Een foto van een persoon, of van jezelf | JPEG, PNG of WebP, tot 5 MB | Vast |
| Een foto die aan een afbeeldingsveld is toegevoegd | Bewaard zoals geüpload. Het kan worden verkleind tot een vast formaat en opgeslagen als WebP | Configuratie van de instantie |
| Een bestand dat van zijn record is losgekoppeld | 30 dagen bewaard voordat het wordt verwijderd | Beheerder |

## Herinneringen en meldingen

| Wat | Standaardwaarde | Wie het kan wijzigen |
| --- | --- | --- |
| Data die vooruit worden gepland | 90 dagen | Beheerder |
| Controleren wat aan de beurt is | Elke 5 minuten | Vast |
| Pogingen om een melding te bezorgen | 3 | Beheerder |
| Mislukkingen voordat een kanaal wordt uitgeschakeld | 5 achter elkaar | Beheerder |
| Code om een telefoonnummer te bewijzen | 6 cijfers, 10 minuten geldig, 5 pogingen, 3 keer versturen | Configuratie van de instantie |
| Meldingen die in de app bewaard blijven | 12 maanden | Beheerder |
| De tussenpoos van een terugkerende herinnering | Tot 99 weken, maanden of jaren | Vast |

## Delen

| Wat | Standaardwaarde | Wie het kan wijzigen |
| --- | --- | --- |
| Wanneer een deellink stopt te werken | Na 7 dagen, na 30 dagen, na 3 maanden of nooit | Vast |
| Bezoeken aan een deellink | Voor altijd bewaard | Configuratie van de instantie |

## Scripts, telefoons en assistenten

| Wat | Standaardwaarde | Wie het kan wijzigen |
| --- | --- | --- |
| API-verzoeken en verzoeken voor synchronisatie met telefoons | 60 per minuut per persoon, gedeeld | Vast |
| Verzoeken van de AI-assistent | 60 per minuut voor elke API-sleutel of verbonden assistent op monicahq.com, geen limiet op een instantie die iemand anders draait | Configuratie van de instantie |
| Items per pagina in de API | 25, en maximaal 100 | Beheerder |
| API-sleutels | Verlopen nooit | Vast |

## Talen

Monica is beschikbaar in 33 talen. Zie @doc(account.preferences).
