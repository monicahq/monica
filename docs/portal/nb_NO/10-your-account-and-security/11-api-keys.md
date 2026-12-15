---
id: security.api-keys
title: Opprett en API-nøkkel
description: Opprett en nøkkel som lar et skript, en KI-assistent eller telefonens adressebok handle som deg, og lær hvorfor Monica viser den bare én gang.
slug: api-nokler
section: kontoen-din-og-sikkerhet
last_updated: 2026-11-20
---

# Opprett en API-nøkkel

En API-nøkkel lar et skript, en KI-assistent eller kontaktappen på telefonen handle som deg, med nøyaktig den tilgangen du har. @doc(integrations.overview) forklarer hvilken av dem du trenger.

## Opprett en nøkkel

::::steps
:::step title="Åpne sikkerhetsinnstillingene"
Åpne innstillingene dine, velg **Sikkerhet og tilgang**, åpne **API-nøkler** under **Hva som handler som deg**, og velg **Opprett nøkkel**.

::screenshot{label="Delen API-nøkler i sikkerhetsinnstillingene, med en Opprett nøkkel-knapp og ingen nøkler ennå" src="1-settings.security.index.webp"}
:::

:::step title="Gi den et navn"
I **Navn** skriver du noe du kjenner igjen om et år, for eksempel `Adressebok på telefonen` eller navnet på skriptet.
:::

:::step title="Si hva som skal bruke den"
I **Hva som skal bruke denne nøkkelen** velger du **Personlig skript** eller **KI-assistent**. Dette skiller bare nøklene dine fra hverandre i listen og i loggene dine. Det endrer ingenting ved hva nøkkelen når.
:::

:::step title="Bestem hva som gjelder følsomme felt"
La **La denne nøkkelen lese verdiene i felt merket som sensitive** stå av, med mindre en enhet trenger dem. En adressebok på en telefon kan leses av de andre appene på den.
:::

:::step title="Opprett den"
Velg **Opprett nøkkel**. Monica ber deg først bekrefte at det er deg.
:::
::::

:::warning
Kopier nøkkelen nå, med **Kopier til utklippstavlen**. Dette er den eneste gangen Monica kan vise den: den oppbevarer bare en uleselig versjon. Hvis du mister den, trekk den tilbake og opprett en ny.
:::

En nøkkel utløper aldri av seg selv. Listen viser når hver nøkkel ble opprettet og sist brukt.

## Bruk den på telefonen

Åpne **Kontakt- og kalenderapper**, etter **API-nøkler**, for å se adressen. I kontaktappen på telefonen eller datamaskinen bruker du den adressen, e-postadressen din og en API-nøkkel som passord. Kontopassordet ditt virker ikke der. [CardDAV og CalDAV](/docs/carddav) går gjennom hver enhet.

For skript forklarer [API-referansen](/docs/api) hvordan du sender nøkkelen.

## Trekk tilbake en nøkkel

Velg **Trekk tilbake** på nøkkelen, og bekreft. Alt som fortsatt bruker den, slutter å virke med én gang, og nøkkelen kan ikke gjenopprettes.
