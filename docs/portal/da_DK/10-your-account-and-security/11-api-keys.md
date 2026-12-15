---
id: security.api-keys
title: Opret en API-nøgle
description: Opret en nøgle, der lader et script, en AI-assistent eller din telefons adressebog handle som dig, og se, hvorfor Monica kun viser den én gang.
slug: api-nogler
section: din-konto-og-sikkerhed
last_updated: 2026-11-20
---

# Opret en API-nøgle

En API-nøgle lader et script, en AI-assistent eller kontakt-appen på din telefon handle som dig, med præcis den adgang, du har. @doc(integrations.overview) forklarer, hvilken af dem du har brug for.

## Opret en nøgle

::::steps
:::step title="Åbn dine sikkerhedsindstillinger"
Åbn dine indstillinger, vælg **Sikkerhed og adgang**, åbn **API-nøgler** under **Hvad der handler som dig**, og vælg **Opret nøgle**.

::screenshot{label="Afsnittet API-nøgler i sikkerhedsindstillingerne, med en knap Opret nøgle og ingen nøgler endnu" src="1-settings.security.index.webp"}
:::

:::step title="Giv den et navn"
I **Navn**, skriv noget, du kan genkende om et år, for eksempel `Telefonens adressebog` eller navnet på scriptet.
:::

:::step title="Angiv, hvad der skal bruge den"
I **Hvad der skal bruge denne nøgle**, vælg **Personligt script** eller **AI-assistent**. Det skiller kun dine nøgler ad på listen og i dine logge. Det ændrer ikke noget ved, hvad nøglen kan nå.
:::

:::step title="Beslut dig om følsomme felter"
Lad indstillingen **Lad denne nøgle læse værdierne i felter markeret som følsomme** stå slået fra, medmindre en enhed har brug for dem. En adressebog på en telefon kan læses af de andre programmer på den.
:::

:::step title="Opret den"
Vælg **Opret nøgle**. Monica beder dig først bekræfte, at det er dig.
:::
::::

:::warning
Kopiér nøglen nu, med **Kopier til udklipsholderen**. Det er den eneste gang, Monica kan vise den: den gemmer kun en sløret udgave. Hvis du mister den, så tilbagekald den og opret en ny.
:::

En nøgle udløber aldrig af sig selv. Listen viser, hvornår hver nøgle blev oprettet og sidst brugt.

## Brug den på din telefon

Åbn **Kontakt- og kalenderapps**, efter **API-nøgler**, for at se adressen. I kontakt-appen på din telefon eller computer, brug den adresse, din e-mailadresse og en API-nøgle som adgangskode. Din kontos adgangskode virker ikke dér. [CardDAV og CalDAV](/docs/carddav) gennemgår hver enhed.

For scripts forklarer [API-referencen](/docs/api), hvordan du sender nøglen.

## Tilbagekald en nøgle

Vælg **Tilbagekald** ved nøglen, og bekræft derefter. Alt, der stadig bruger den, holder op med at virke med det samme, og nøglen kan ikke genskabes.
