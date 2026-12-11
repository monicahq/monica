---
id: admin.flags
title: Functievlaggen in- en uitschakelen
description: Leer wat een functievlag is en schakel er een in of uit voor alle accounts of voor één account, vanuit de beheerruimte of de opdrachtregel.
slug: functievlaggen
section: je-eigen-instantie-draaien
last_updated: 2026-12-05
---

# Functievlaggen in- en uitschakelen

Een functievlag houdt een mogelijkheid die nog wordt gebouwd uit het zicht, totdat je die inschakelt. Deze pagina legt uit wat functievlaggen zijn en hoe je er een omzet voor iedereen of voor één account.

*Voor beheerders van een instantie.*

## Wat een functievlag is

Sommige onderdelen van Monica verschijnen voordat ze af zijn. Elk daarvan zit achter een functievlag, en een functievlag staat uit totdat een beheerder die inschakelt. Je kunt een mogelijkheid eerst op je eigen account proberen en haar daarna aan iedereen geven zodra je er vertrouwen in hebt.

:::note
Op een nieuwe instantie staat elke functievlag behalve `mcp-server` uit voor elk account. De mogelijkheden achter de andere ontbreken voor iedereen op je instantie totdat je ze inschakelt.
:::

Een functievlag gaat alleen over gereedheid en niets anders. Ze hangt nooit af van een pakket en werkt op een zelf gehoste instantie hetzelfde als overal elders.

Functievlaggen zijn tijdelijk. Als een mogelijkheid af is, geeft een nieuwe versie van Monica haar aan iedereen en verdwijnt haar functievlag. De lijst verandert dus van versie tot versie en kan leeg zijn. Op het moment van schrijven bevat ze namen zoals `groups`, `carddav` en `vcard-export`. Zie ze alleen als voorbeelden.

## Wat mensen zien als een functievlag uit staat

Iemand voor wie de functievlag uit staat, ziet niets van de mogelijkheid: geen menu-item, geen knop, geen pagina. Monica toont haar niet grijs.

Een functievlag uitschakelen verwijdert niets. Wat mensen met de mogelijkheid hebben gemaakt, blijft bewaard en komt terug zodra de functievlag weer wordt ingeschakeld.

## Het scherm Functievlaggen openen

Kies **Beheerruimte** in de bovenbalk en dan **Functievlaggen**, onder **Instantie** in de zijbalk.

Het scherm toont elke functievlag met haar naam. Onder de naam zegt een regel zoals “Aan voor 3 van 12 accounts” bij hoeveel accounts de functievlag aanstaat. Een badge zegt **Aan voor elk account** of **Uit voor elk account**. Als het scherm **Er is geen functievlag gedeclareerd** zegt, is elke mogelijkheid van je instantie al voor iedereen beschikbaar.

## Een functievlag voor alle accounts inschakelen

::::steps
:::step title="De functievlag kiezen"
Kies naast de functievlag **Activeren voor elk account**.
:::

:::step title="Lezen wat het doet"
Een kaart zegt wat er gaat gebeuren. Kies **Activeren**.
:::

:::step title="Bevestigen dat jij het bent"
Geef je wachtwoord, gebruik een passkey als je er een hebt, of kies **Stuur me een link om te bevestigen**. Je wordt een poosje niet opnieuw gevraagd.
:::
::::

De mogelijkheid verschijnt voor elk account vanaf de volgende pagina die iemand opent. Accounts die later worden aangemaakt, hebben haar ook.

Om het terug te draaien, kies je **Deactiveren voor elk account** en dan **Deactiveren**.

:::warning
Een functievlag voor alle accounts deactiveren haalt de mogelijkheid in één keer weg voor iedereen, vanaf de volgende pagina die men opent. De gegevens van mensen blijven bewaard, maar ze kunnen er niet bij totdat de functievlag weer aanstaat.
:::

## Een functievlag voor één account inschakelen

Stel dat Rachel Green heeft gevraagd een mogelijkheid eerder dan iedereen te mogen proberen.

Open **Accounts** in de zijbalk en kies haar account (zie @doc(admin.accounts)). In de sectie **Functievlaggen** toont elke functievlag **Aan** of **Uit** voor dit account. Kies **Inschakelen** of **Uitschakelen**. De wijziging gaat direct in en hiervoor wordt geen wachtwoord gevraagd.

De link **Functievlaggen voor alle accounts** in die sectie brengt je terug naar het hoofdscherm.

## De laatste wijziging wint

Een functievlag die voor één account is omgezet, geldt alleen voor dat account, totdat iemand de functievlag voor alle accounts omzet. Omzetten voor alle accounts vervangt elke keuze die voor één enkel account is gemaakt, in beide richtingen.

Je schakelt `groups` bijvoorbeeld in voor Rachel en daarna uit voor alle accounts. Dan verliest Rachel de mogelijkheid ook. Schakel je de functievlag opnieuw voor haar in, dan heeft alleen zij de mogelijkheid.

## Via de opdrachtregel

Twee opdrachten doen hetzelfde vanuit een terminal op de server. Ze vragen niet om een wachtwoord.

`monica:list-flags` toont elke functievlag, of ze voor alle accounts aanstaat en hoeveel accounts haar hebben:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Een echte instantie toont meer functievlaggen dan dit ingekorte voorbeeld. Zonder enkele functievlag antwoordt de opdracht met `No flag is declared.`

`monica:switch-flag` neemt de naam van de functievlag, dan `on` of `off`, en dan precies een van twee opties: `--email=` met het adres van de persoon wiens account je bedoelt, of `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

De opdracht weigert een functievlag die niet bestaat, een adres dat niemand op de instantie gebruikt, een andere stand dan `on` of `off`, en een aanroep met beide opties of met geen van beide. Het adres wordt vergeleken zonder onderscheid tussen hoofdletters en kleine letters.

## De schakelaar voor de MCP-server

Eén functievlag is anders: `mcp-server`. Die wacht er niet op af te komen. Ze staat vanaf het begin aan en blijft voorgoed in de lijst staan. Het is jouw manier om de MCP-server, waarmee AI-assistenten bij een account kunnen, in te trekken voor één account of voor iedereen (zie @doc(security.assistants)).

Als ze voor een account uit staat, kunnen assistenten dat account niet meer bereiken, kan er geen nieuwe assistent worden verbonden en zijn de pagina’s over de MCP-server verdwenen. De assistenten die al verbonden waren, blijven bewaard, en de persoon leest in de beveiligingsinstellingen dat de MCP-server voorlopig niet beschikbaar is.

## Wat er wordt vastgelegd

Elke omzetting wordt vastgelegd in het **Beheerderslogboek**, met de naam van de functievlag en, bij één account, de naam van de persoon. Een omzetting via de opdrachtregel wordt daar ook vastgelegd.

## Volgende stappen

- @doc(admin.accounts) om een account te openen en zijn functievlaggen te zien.
- @doc(admin.configuration) voor de instellingen die geen functievlaggen zijn.
- @doc(admin.overview) voor de rest van de beheerruimte.
