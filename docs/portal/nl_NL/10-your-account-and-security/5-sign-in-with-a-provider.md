---
id: signin.provider
title: Aanmelden met GitHub, Google, Apple, Microsoft of Facebook
description: Gebruik een GitHub-, Google-, Apple-, Microsoft- of Facebook-account om je aan te melden, en koppel er een aan een account dat je al hebt.
slug: aanmelden-via-een-aanbieder
section: je-account-en-beveiliging
last_updated: 2026-12-20
---

# Aanmelden met GitHub, Google, Apple, Microsoft of Facebook

Gebruik een account dat je al ergens anders hebt om je aan te melden bij Monica. Alleen de diensten die jouw Monica aanbiedt verschijnen, als **Doorgaan met GitHub**, **Doorgaan met Google**, enzovoort. Zie je er geen, dan biedt jouw Monica er geen aan.

Een Monica kan ook Keycloak, Auth0, Okta of de identiteitsprovider van een organisatie aanbieden. Die verschijnt onder de naam die wie jouw Monica host eraan gaf.

## Aanmelden

Kies op het aanmeldscherm **Doorgaan met**, gevolgd door de dienst. Meld je daar aan als erom gevraagd wordt en sta toe dat Monica je naam en e-mailadres ziet. Je komt terug bij Monica, aangemeld. Als je tweestapsverificatie hebt aangezet, vraagt Monica eerst om een code.

Monica mailt je elke keer, met een onderwerp zoals **Je hebt je met Google aangemeld bij Monica**.

## De eerste keer

Als niemand een account heeft met het adres dat de dienst doorgeeft, maakt Monica er een voor je aan, genoemd naar de naam die de dienst deelt, zonder wachtwoord. Als je bij Apple hebt gekozen om je e-mailadres te verbergen, is het adres dat Monica ontvangt het adres dat Apple naar je doorstuurt, en dat is het adres dat je account gebruikt. Monica vraagt je dan om je adres te bevestigen, zoals @doc(start.create-account) uitlegt.

Als een account dat adres al gebruikt, weigert Monica en zegt ze **Een account gebruikt dat e-mailadres al. Meld je aan zoals je gewend bent en koppel Google daarna vanuit je beveiligingsinstellingen.** Zo kan niemand via een dienstaccount met jouw adres bij jouw account komen.

## Een dienst aan je account koppelen

::::steps
:::step title="Open je beveiligingsinstellingen"
Open je instellingen en kies **Beveiliging en toegang**.
:::

:::step title="Verbind"
Open **Externe providers**, onder **Aanmelden**, en kies **Verbinden** naast de dienst. Monica vraagt je eerst te bevestigen dat jij het bent.

::screenshot{label="Het onderdeel Externe providers van de beveiligingsinstellingen, met Google en een knop Verbinden" src="1-settings.security.index.webp"}
:::

:::step title="Sta het toe"
Meld je aan bij de dienst als erom gevraagd wordt en sta Monica toe. Je komt terug bij Monica, dat zegt **Google meldt je nu aan.**
:::
::::

Je account kan met meerdere diensten verbonden zijn, elk één keer. Een dienst koppelen voegt een manier toe om je aan te melden en haalt er geen weg.

## Een dienst loskoppelen

Kies onder **Externe providers** **Loskoppelen** en bevestig. Je meldt je daarna aan met je wachtwoord of een passkey, en Monica mailt je met het onderwerp **Google is losgekoppeld van je Monica-account**.

Je kunt een dienst alleen loskoppelen als je account een andere manier heeft om binnen te komen. Heeft het geen wachtwoord en geen passkey, dan zegt Monica **Stel een wachtwoord in of voeg een passkey toe voordat je het loskoppelt.** Zie @doc(security.password) of @doc(security.passkeys).

## Als je Monica zelf host

Een dienst wordt aangeboden zodra elke instelling die hij nodig heeft is opgegeven, in de omgeving of in de beheerruimte, onder **Aanmelden via een externe aanbieder**. Registreer bij de dienst het adres `/sso/{name}/callback` van jouw Monica, waarbij `{name}` de naam in de tweede kolom is.

| Dienst | Naam | Wat je opgeeft |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (de Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, of `APPLE_CLIENT_ID` en `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, en `ENTRA_TENANT` om maar één organisatie te accepteren |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, en `OKTA_AUTH_SERVER` voor een aangepaste autorisatieserver |
| Elke andere OpenID Connect-provider | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, en `OIDC_NAME` voor de naam op de knop |

Apple wordt pas aangeboden zodra het pakket is geïnstalleerd, met `composer require socialiteproviders/apple`; tot dan zegt de beheerruimte dat het ontbreekt. `APPLE_PRIVATE_KEY` is de tekst van de `.p8`-sleutel die Apple je geeft, desnoods op één regel, of het pad naar het bestand. Monica ondertekent er elke keer een nieuw geheim mee, dus er is niets te vernieuwen. Wil je het geheim liever zelf genereren, laat de sleutel dan leeg en geef het op als `APPLE_CLIENT_SECRET`: Apple accepteert er een voor ten hoogste zes maanden, dus je moet er vóór die tijd een nieuw genereren. Als beide zijn opgegeven, wordt de sleutel gebruikt. Apple accepteert een terugkeeradres alleen op een openbaar domein dat via https wordt aangeboden, dus het kan niet worden uitgeprobeerd op een Monica die op je eigen computer draait.

Keycloak, Auth0, Okta, Microsoft en de laatste regel gebruiken OpenID Connect. De dienst moet bereikbaar zijn via https, een discovery-document publiceren en een e-mailadres delen. Microsoft deelt de aanmeldnaam, die Monica als e-mailadres gebruikt wanneer die de vorm van een e-mailadres heeft.
