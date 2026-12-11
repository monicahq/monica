---
id: security.assistants
title: Je verbonden apps beheren
description: Bekijk elke app waaraan je toegang tot je account hebt gegeven, de Monica-app op een telefoon of een AI-assistent, en koppel de apps los die je niet meer gebruikt.
slug: verbonden-apps
section: je-account-en-beveiliging
last_updated: 2026-12-10
---

# Je verbonden apps beheren

Sommige apps krijgen toegang tot je account doordat ze je vragen je aan te melden en ze goed te keuren, in plaats van met een API-sleutel: de Monica-app op je telefoon, of een AI-assistent zoals Claude of ChatGPT. Elke goedkeuring is een verbinding. De app handelt namens jou totdat hij zich afmeldt, 30 dagen niet wordt gebruikt of jij hem loskoppelt.

Elke app meldt zich op dezelfde manier aan. Monica opent zijn aanmeldpagina, je meldt je aan zoals je altijd doet, en daarna vraagt Monica **Verbinden** gevolgd door de naam van de app, met het adres waarnaar ze je terugstuurt. Kies **Toestaan** alleen als je de verbinding zelf bent begonnen, want een app noemt zichzelf. Monica vraagt dit elke keer dat een app verbinding maakt, ook als je hem al eerder hebt toegestaan.

Om de app op je telefoon te verbinden, zie @doc(security.mobile-app). De [MCP-handleiding](/docs/mcp) legt uit hoe je een assistent verbindt.

## Je verbonden apps bekijken

Open je instellingen en kies **Beveiliging en toegang**. Open onder **Wat namens jou handelt** **Verbonden apps**. De lijst toont elke verbinding, de nieuwste eerst. Je telefoon staat er bijvoorbeeld als **Pixel 9**, gevolgd door **Monica for mobile**, wat hij mag doen, wanneer hij is verbonden en wanneer hij voor het laatst is gebruikt. Een assistent staat er onder zijn eigen naam. Als er niets verbonden is, staat er **Geen app verbonden**.

Elke aanmelding is een eigen verbinding. Twee telefoons zijn twee regels, en een assistent die je twee keer hebt verbonden is ook twee regels. Een app die in plaats daarvan een API-sleutel gebruikt, staat onder **API-sleutels**. Zie @doc(security.api-keys).

:::note
Een assistent die je verbond voordat verbindingen werden opgesomd, staat als één regel voor al zijn toegang. Hij blijft werken, en als je hem loskoppelt, is al zijn toegang weg.
:::

## Een app loskoppelen

Doe dit als je een telefoon kwijtraakt, verkoopt of een assistent niet meer gebruikt.

:::warning
De app verliest meteen de toegang en moet het je opnieuw vragen voordat hij terug kan komen.
:::

::::steps
:::step title="Begin"
Kies **Loskoppelen** bij de app.
:::

:::step title="Bevestig"
Monica zegt dat de app meteen de toegang verliest en je andere verbindingen blijven zoals ze zijn. Kies **Loskoppelen**. Monica vraagt je eerst te bevestigen dat jij het bent.
:::
::::

Monica zegt dat de app is losgekoppeld. Je andere telefoons, je assistenten en je API-sleutels blijven werken. Als je je in de app afmeldt, gebeurt hetzelfde voor die ene verbinding.

## Als een assistent een probleem meldt

Als een hulpmiddel van Monica faalt, ontbreekt of een assistent op een dwaalspoor zet, kan de assistent een melding sturen naar de beheerders van jouw Monica, zodat zij het hulpmiddel kunnen herstellen. Er wordt gevraagd je verzoek in eigen woorden te beschrijven en namen, data en andere details uit je kluizen weg te laten. De melding zegt van welk account ze komt.

Elke melding verschijnt in het logboek van je account, en de aanroep verschijnt in je integratieactiviteit.

## Zien wat een app of sleutel deed

Open je instellingen, kies **Beveiliging en toegang**, open **Verbonden apps** en kies **Integratieactiviteit bekijken**. De lijst toont elk verzoek dat een API-sleutel, een verbonden app of een assistent aan je account deed, het nieuwste eerst, inclusief wat alleen is gelezen en wat Monica heeft geweigerd. Kies **Activiteit** naast een sleutel of een app om alleen zijn verzoeken te zien.

Elk verzoek zegt welke sleutel of app het deed, waar het om vroeg, hoe het afliep en hoe lang het duurde. Klap het open om het internetadres te zien waarvan het kwam en de wijzigingen die het aanbracht, die ook in @doc(account.logs) staan. Een app of sleutel die je hebt verwijderd, behoudt hier zijn naam, gemarkeerd als **Niet meer verbonden**.

Monica bewaart alleen de identificatiecodes van de records die een verzoek noemde, nooit wat het verstuurde of ontving. Verzoeken worden na 90 dagen verwijderd, of na de periode die jouw instantie instelt.
