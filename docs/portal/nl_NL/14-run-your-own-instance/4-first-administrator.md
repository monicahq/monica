---
id: admin.first-administrator
title: Jezelf beheerder maken
description: Wijs de eerste beheerder van je instantie aan via de opdrachtregel, en ken beheerderstoegang daarna toe of trek die in vanuit de beheerruimte.
slug: jezelf-beheerder-maken
section: je-eigen-instantie-draaien
last_updated: 2026-12-05
---

# Jezelf beheerder maken

Een nieuwe instantie heeft geen beheerder. Deze pagina laat zien hoe je de eerste aanwijst via de opdrachtregel, en hoe je dezelfde toegang later aan iemand anders geeft of weer intrekt.

*Voor serverbeheerders van een zelf gehoste instantie.*

## Waarom je een opdracht nodig hebt

Niemand wordt beheerder door zich te registreren, ook de eerste persoon die een account aanmaakt niet. Zolang je de onderstaande opdracht niet uitvoert, antwoordt de @doc(admin.overview, "beheerruimte") iedereen met “niet gevonden”.

De opdracht werkt alleen op een account dat al bestaat, dus maak eerst je eigen account aan, op dezelfde manier als ieder ander.

:::note
De enige uitzondering is het voorbeeldaccount. Het vullen van de database op een instantie die niet in productie is, maakt Monica Geller aan en maakt haar beheerder.
:::

## De eerste beheerder aanwijzen

::::steps
:::step title="Maak je account aan"
Open je instantie in een browser en registreer je. @doc(start.create-account) loopt je erdoorheen.
:::

:::step title="Voer de opdracht uit"
Voer op de server, vanuit de map waarin Monica is geïnstalleerd, de opdracht uit met het adres waarmee je je hebt geregistreerd:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` is de enige optie. Hoofdletters in het adres maken niet uit.
:::

:::step title="Open de beheerruimte"
Laad Monica opnieuw in je browser. In de bovenbalk staat nu een knop **Beheerruimte**, naast **Accountinstellingen**. Kies die.
:::
::::

Als het gelukt is, antwoordt de opdracht met je naam:

```
Monica Geller now administers this instance.
```

In twee gevallen weigert de opdracht, en in beide verandert er niets:

| Het antwoord van de opdracht | Wat het betekent |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Geen enkel account heeft dat adres. Controleer de spelling, of registreer je eerst. |
| `Monica Geller already administers this instance.` | Die persoon is al beheerder. |

## Beheerderstoegang aan iemand anders geven

Zodra je binnen bent, heb je de opdrachtregel niet meer nodig. De persoon moet al een account op je instantie hebben, want niemand wordt van buitenaf voor de beheerruimte uitgenodigd.

::::steps
:::step title="Open de lijst met beheerders"
Kies in de beheerruimte **Beheerders**.
:::

:::step title="Begin met toekennen"
Kies onder **Een beheerder toevoegen** de optie **Beheerderstoegang toekennen**.
:::

:::step title="Noem de persoon"
Typ het adres van hun account bij **Het adres** en kies **Toekennen**.
:::
::::

Vanaf hun volgende pagina zien ze de knop **Beheerruimte**. De lijst toont wie de toegang heeft toegekend en wanneer. Bij de eerste beheerder staat “via de console aangewezen”.

Weet voordat je toegang toekent wat je geeft. Een beheerder kan elk account opzoeken, deactiveren of verwijderen, en wijzigen hoe de hele instantie zich gedraagt. Ze kunnen niet zien wat er in een kluis staat. @doc(admin.overview) beschrijft de grenzen.

Als het adres van niemand is, antwoordt het formulier: “Niemand op deze instantie gebruikt dat adres.”

## Beheerderstoegang intrekken

:::warning
Het intrekken van toegang gaat direct in. De persoon verliest elk scherm van de beheerruimte, ook een scherm dat al openstaat.
:::

Kies op het scherm **Beheerders** naast de persoon **Intrekken**, en daarna **Intrekken**. Hun eigen account en alles erin blijft zoals het was. Je kunt de toegang later opnieuw toekennen.

Twee regels voorkomen dat een instantie zijn laatste beheerder kwijtraakt:

- Je kunt je eigen toegang niet intrekken. Bij jouw rij staat **Dit ben jij** en er is geen knop. Een andere beheerder moet het doen.
- Zolang er maar één beheerder in de lijst staat, toont niemand een knop **Intrekken**, en zegt het scherm: “Er is één beheerder op deze instantie, dus de toegang kan van niemand worden ingetrokken. Ken die eerst aan een tweede persoon toe.”

Verlies je ooit de toegang tot het enige beheerdersaccount, voer de opdracht dan opnieuw uit voor een ander account.

## Wanneer een beheerder is gedeactiveerd

Een beheerder wiens account is gedeactiveerd (zie @doc(admin.accounts)) kan zich niet aanmelden en dus de beheerruimte niet bereiken. Die blijft op de lijst **Beheerders** staan, gemarkeerd met **Kan zich niet aanmelden**. De toegang blijft behouden en is niet ingetrokken: ze werkt weer zodra het account opnieuw is geactiveerd.

Je kunt je eigen account om dezelfde reden ook niet deactiveren.

Lees daarna @doc(admin.overview) om te zien wat elk gebied doet, en bekijk dan @doc(admin.configuration, "de instellingen van de instantie").
