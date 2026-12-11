---
id: security.passkeys
title: Passkeys toevoegen en verwijderen
description: Voeg een passkey toe aan je account, geef hem een naam die je herkent en verwijder hem als je dat apparaat niet meer gebruikt.
slug: passkeys
section: je-account-en-beveiliging
last_updated: 2026-11-01
---

# Passkeys toevoegen en verwijderen

Een passkey wordt bewaard op je telefoon, je computer of een beveiligingssleutel en ontgrendeld met je vingerafdruk, je gezicht of de pincode van het apparaat. Er is niets om te typen, dus er valt niets te phishen. Zodra je er een hebt toegevoegd, kun je je er @doc(signin.passkey, "mee aanmelden").

Passkeys hebben een beveiligde verbinding nodig, een adres dat begint met `https`. Zonder die verbinding zegt de regel **Passkeys** van je beveiligingsinstellingen **Niet beschikbaar**, en eenmaal geopend zegt hij waarom en biedt hij verder niets aan.

## Een passkey toevoegen

::::steps
:::step title="Open je beveiligingsinstellingen"
Open je instellingen en kies **Beveiliging en toegang**.
:::

:::step title="Voeg hem toe"
Open **Passkeys**, onder **Aanmelden**, en kies **Een passkey toevoegen**. Monica vraagt je eerst te bevestigen dat jij het bent.
:::

:::step title="Bevestig op je apparaat"
Je browser of apparaat vraagt je de passkey te maken, met je vingerafdruk, je gezicht of de vergrendeling.
:::
::::

De passkey staat in de lijst met de naam van het apparaat waarop hij staat, en wanneer hij is toegevoegd en voor het laatst is gebruikt. Monica mailt je met het onderwerp **Er is een passkey toegevoegd aan je Monica-account**.

Als je het verzoek van het apparaat sluit, zegt Monica **Er is geen passkey toegevoegd. Het verzoek is afgewezen.** Heeft dit apparaat er al een, dan zegt ze **Dit apparaat heeft hier al een passkey.**

## Een passkey hernoemen

Kies **Hernoemen** bij de passkey, typ een naam die je herkent, zoals `Work laptop`, en kies **Opslaan**.

## Een passkey verwijderen

Kies **Verwijderen** bij de passkey en daarna nogmaals **Verwijderen** om te bevestigen. Dat apparaat meldt je dan niet meer aan. Monica mailt je met het onderwerp **Er is een passkey verwijderd uit je Monica-account**.

:::warning
Als het je laatste passkey is en je account geen wachtwoord heeft, wordt een link naar je e-mailadres de enige manier om je aan te melden. Monica waarschuwt je voordat je hem verwijdert. Stel eerst een wachtwoord in, zoals @doc(security.password) laat zien, als je nog een andere manier wilt om binnen te komen.
:::

## Alleen met passkeys aanmelden

Met een passkey op een apparaat dat je bij je hebt, kun je je wachtwoord helemaal verwijderen, zodat er niets meer te phishen valt. Zie @doc(security.password).
