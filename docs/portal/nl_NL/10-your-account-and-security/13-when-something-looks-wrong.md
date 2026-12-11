---
id: security.suspicious-activity
title: Een e-mail zegt dat iemand zich heeft aangemeld
description: Zoek het onderwerp van een beveiligingsmail van Monica, lees wat het betekent en wat je moet doen als jij je niet hebt aangemeld.
slug: als-er-iets-niet-klopt
section: je-account-en-beveiliging
last_updated: 2026-10-29
---

# Een e-mail zegt dat iemand zich heeft aangemeld

Monica mailt je wanneer er iets gebeurt met de toegang tot je account. Meestal was jij het zelf. Deze pagina helpt je dat te beoordelen en zegt wat je moet doen als jij het niet was. Zoek hieronder het onderwerp van de e-mail die je kreeg.

## Mislukte aanmeldpoging op je Monica-account

Iemand heeft je adres en een fout wachtwoord ingetypt. Als jij het was, negeer het dan. Zo niet, dan kent iemand je adres en probeert die te raden: @doc(security.password, "wijzig je wachtwoord") in een wachtwoord dat je nergens anders gebruikt en @doc(security.two-factor, "zet tweestapsverificatie aan").

## Je hebt je zonder wachtwoord aangemeld bij Monica

Iemand heeft een aanmeldlink gebruikt die naar je adres is gestuurd. Als jij het niet was, heeft wie het ook deed misschien toegang tot je mailbox. Beveilig eerst je e-mailaccount en wijzig daarna je Monica-wachtwoord.

## Je hebt je met een passkey aangemeld bij Monica

Een passkey heeft je aangemeld. Als jij het niet was, verwijder dan de passkeys die je niet herkent, zoals @doc(security.passkeys) laat zien, en wijzig je wachtwoord.

## Je hebt je met Google aangemeld bij Monica

De naam van de dienst verschilt: GitHub, Google, Apple, Microsoft, Facebook of een andere dienst die jouw Monica aanbiedt. Als jij het niet was, beveilig dan je account bij die dienst en koppel hem daarna los van Monica, zoals @doc(signin.provider) laat zien.

## Een aanmelding vanaf een nieuwe plek op je Monica-account

Er is aangemeld bij je account vanaf een internetadres dat Monica bij je laatste aanmelding niet had gezien. Monica vergelijkt alleen dat adres met het vorige: ze weet niets over het apparaat of het land. Op reis zijn, een VPN, een nieuwe telefoon of zelfs een internetprovider die je adres wijzigt kunnen het veroorzaken, dus vaak is het niets. Herken je het tijdstip niet, wijzig dan je wachtwoord.

## Er is een passkey toegevoegd aan of verwijderd uit je Monica-account

Als jij het niet hebt gedaan, heeft iemand anders misschien toegang tot je account gehad. Wijzig nu je wachtwoord en verwijder elke passkey die je niet herkent.

## Er is een wachtwoord ingesteld, gewijzigd of verwijderd

De onderwerpen zijn **Er is een wachtwoord ingesteld op je Monica-account**, **Je Monica-wachtwoord is gewijzigd** en **Je Monica-wachtwoord is verwijderd**. Als jij het niet hebt gedaan, @doc(signin.forgot-password, "vraag dan meteen een link aan om een nieuw wachtwoord te kiezen") en controleer je passkeys en verbonden diensten.

## Google is losgekoppeld van je Monica-account

Een dienst meldt je niet meer aan. Er is verder niets veranderd. Als jij het niet hebt gedaan, verbind hem dan opnieuw vanuit je beveiligingsinstellingen.

## Je account beveiligen

Als je denkt dat iemand anders bij je account is geweest:

1. @doc(security.password, "Wijzig je wachtwoord") in een wachtwoord dat je nergens anders gebruikt.
2. Open in **Beveiliging en toegang** **Apparaten** onder **Waar je bent aangemeld** en verwijder elk apparaat dat je niet herkent. Het moet zich bij zijn volgende verzoek opnieuw aanmelden. Om elke sessie te beëindigen behalve degene die je gebruikt, kies je **Overal elders afmelden** en typ je je wachtwoord.
3. Verwijder op dezelfde plek elke passkey, API-sleutel of verbonden assistent die je niet herkent.
4. @doc(security.two-factor, "Zet tweestapsverificatie aan").
5. Lees @doc(account.logs, "je activiteitenlogboek") om te zien wat er is gedaan.
