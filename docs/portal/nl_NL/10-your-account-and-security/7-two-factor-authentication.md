---
id: security.two-factor
title: Tweestapsverificatie aanzetten
description: Voeg een zescijferige code uit een authenticator-app toe aan je aanmelding, zodat een gestolen wachtwoord alleen je account niet kan openen.
slug: tweestapsverificatie
section: je-account-en-beveiliging
last_updated: 2026-12-20
---

# Tweestapsverificatie aanzetten

Een wachtwoord kan worden geraden, hergebruikt of gestolen. Met tweestapsverificatie aan vraagt Monica ook om een zescijferige code uit een app op je telefoon, een code die elke dertig seconden verandert en niet op afstand kan worden gestolen. Wie je wachtwoord te weten komt, kan zich zonder je telefoon nog steeds niet aanmelden.

Je hebt een authenticator-app op je telefoon nodig, elke app voldoet. Een beveiligingssleutel doet hetzelfde werk zonder code, zoals hieronder wordt uitgelegd.

## Aanzetten

::::steps
:::step title="Open je beveiligingsinstellingen"
Open je instellingen en kies **Beveiliging en toegang**. Open onder **Aanmelden** **Tweestapsverificatie** en kies naast **Authenticator-app** **Aanzetten**. Monica vraagt je eerst te bevestigen dat jij het bent.

::screenshot{label="Het onderdeel Tweestapsverificatie van de beveiligingsinstellingen, met een rij Authenticator-app en de knop Aanzetten" src="1-settings.security.index.webp"}
:::

:::step title="Koppel je app"
Voeg in je authenticator-app een account toe en richt de camera op het vierkant dat Monica toont. Heb je geen camera, typ dan de sleutel die onder **Geen camera? Typ dit dan in de app.** staat.
:::

:::step title="Bewijs dat het werkt"
Typ de zes cijfers die je app toont in **Code van zes cijfers** en kies **Aanzetten**.
:::

:::step title="Bewaar je herstelcodes"
Monica toont acht herstelcodes. Bewaar ze nu: ze worden maar één keer getoond. @doc(security.recovery-codes) legt ze uit.
:::
::::

Er verandert niets aan je account totdat de code is geaccepteerd, dus je kunt jezelf tijdens het instellen niet buitensluiten. Als Monica zegt **Die code klopt niet.**, controleer dan of de app de huidige code toont en probeer het opnieuw.

## Aanmelden met tweestapsverificatie aan

Na je wachtwoord, een aanmeldlink of een externe dienst toont Monica **Nog één stap**. Typ de code die je app toont in **Code van zes cijfers** en kies **Verifiëren**.

Na een passkey vraagt Monica niet om een code, omdat een passkey al bewijst dat je het apparaat bij je hebt en dat je het kunt ontgrendelen.

Als je je telefoon kwijt bent, typ dan in hetzelfde veld een van je herstelcodes. Elke code werkt één keer.

## Een beveiligingssleutel gebruiken in plaats van een code

Een beveiligingssleutel is iets wat je aanraakt in plaats van een code die je typt: een kleine USB- of NFC-sleutel, of de vingerafdruklezer of schermvergrendeling van je computer of telefoon. Het is een tweede stap na je wachtwoord, precies zoals de app, en je kunt de een, de ander of allebei gebruiken.

Open op **Beveiliging en toegang** **Tweestapsverificatie**, kies naast **Beveiligingssleutels** **Een beveiligingssleutel toevoegen** en volg wat je browser vraagt. De eerste sleutel die je toevoegt zet tweestapsverificatie aan en geeft je herstelcodes, op dezelfde manier als de app.

Bij het aanmelden biedt **Nog één stap** de optie **Een beveiligingssleutel of passkey gebruiken**. Raak je sleutel aan, of ontgrendel je apparaat, wanneer je browser erom vraagt.

Als je je laatste sleutel verwijdert en er geen app is gekoppeld, gaat tweestapsverificatie uit en werken je herstelcodes niet meer.

Een beveiligingssleutel voegt alleen een stap toe na je wachtwoord. Een passkey vervangt het wachtwoord en meldt je zelfstandig aan: @doc(security.passkeys) legt het uit.

## Uitzetten

Open op **Beveiliging en toegang** **Tweestapsverificatie**, kies **Uitzetten** en bevestig.

:::warning
Als je het uitzet, vergeet Monica de koppeling met je app en je herstelcodes. Je wachtwoord alleen meldt je weer aan, tenzij je een beveiligingssleutel hebt toegevoegd: Monica blijft die sleutel vragen, en je herstelcodes blijven werken. Wil je het weer aanzetten, dan koppel je je app helemaal opnieuw.
:::

Monica stuurt geen e-mail wanneer je tweestapsverificatie aan- of uitzet.
