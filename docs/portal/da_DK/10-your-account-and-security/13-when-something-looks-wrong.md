---
id: security.suspicious-activity
title: En e-mail siger, at nogen loggede ind
description: Find emnet på en sikkerheds-e-mail fra Monica, forstå hvad den betyder, og se, hvad du skal gøre, hvis det ikke var dig, der loggede ind.
slug: nar-noget-ser-forkert-ud
section: din-konto-og-sikkerhed
last_updated: 2026-10-29
---

# En e-mail siger, at nogen loggede ind

Monica sender dig en e-mail, når der sker noget med vejen ind til din konto. For det meste var det dig. Denne side hjælper dig med at afgøre det og siger, hvad du skal gøre, når det ikke var dig. Find emnet på den e-mail, du har fået, nedenfor.

## Mislykket loginforsøg på din Monica-konto

Nogen skrev din adresse og en forkert adgangskode. Var det dig, så ignorer den. Hvis ikke, kender nogen din adresse og gætter: @doc(security.password, "skift din adgangskode") til en, du ikke bruger andre steder, og @doc(security.two-factor, "slå tofaktorgodkendelse til").

## Du loggede ind på Monica uden adgangskode

Nogen brugte et login-link sendt til din adresse. Hvis det ikke var dig, kan den, der gjorde det, have adgang til din postkasse. Sikr først din e-mailkonto, og skift derefter din Monica-adgangskode.

## Du loggede ind på Monica med en adgangsnøgle

En adgangsnøgle loggede ind. Hvis det ikke var dig, så fjern de adgangsnøgler, du ikke genkender, som @doc(security.passkeys) viser, og skift din adgangskode.

## Du loggede ind på Monica med Google

Tjenestens navn varierer: GitHub, Google, Apple, Microsoft, Facebook eller en anden tjeneste, din Monica tilbyder. Hvis det ikke var dig, så sikr din konto hos den tjeneste, og frakobl den derefter fra Monica, som @doc(signin.provider) viser.

## Et login fra et nyt sted på din Monica-konto

Der blev logget ind på din konto fra en internetadresse, Monica ikke havde set ved dit forrige login. Monica sammenligner kun den adresse med den forrige: den ved ikke noget om enheden eller landet. Rejser, en VPN, en ny telefon eller en internetudbyder, der skifter din adresse, kan alle være årsagen, så det er ofte ingenting. Hvis du ikke genkender tidspunktet, så skift din adgangskode.

## En adgangsnøgle blev tilføjet til eller fjernet fra din Monica-konto

Hvis du ikke selv gjorde det, kan en anden have fået adgang til din konto. Skift din adgangskode med det samme, og fjern alle adgangsnøgler, du ikke genkender.

## En adgangskode blev oprettet, ændret eller fjernet

Emnerne er **En adgangskode blev oprettet på din Monica-konto**, **Din Monica-adgangskode blev ændret** og **Din Monica-adgangskode blev fjernet**. Hvis du ikke selv gjorde det, så @doc(signin.forgot-password, "bed om et link til at vælge en ny adgangskode") med det samme, og tjek dine adgangsnøgler og forbundne tjenester.

## Google blev frakoblet din Monica-konto

En tjeneste logger dig ikke længere ind. Intet andet er ændret. Hvis du ikke selv gjorde det, så forbind den igen fra dine sikkerhedsindstillinger.

## Sikr din konto

Hvis du tror, at en anden har fået adgang til din konto:

1. @doc(security.password, "Skift din adgangskode") til en, du ikke bruger andre steder.
2. Under **Sikkerhed og adgang**, åbn **Enheder** under **Hvor du er logget ind**, og fjern alle enheder, du ikke genkender. Enheden bliver bedt om at logge ind igen ved sin næste forespørgsel. For at afslutte alle sessioner undtagen den, du bruger, vælg **Log ud alle andre steder** og skriv din adgangskode.
3. Fjern alle adgangsnøgler, API-nøgler eller forbundne assistenter, du ikke genkender, samme sted.
4. @doc(security.two-factor, "Slå tofaktorgodkendelse til").
5. Læs @doc(account.logs, "din aktivitetslog") for at se, hvad der blev gjort.
