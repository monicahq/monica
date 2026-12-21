---
id: signin.provider
title: Log ind med GitHub, Google, Apple, Microsoft eller Facebook
description: Brug en konto hos GitHub, Google, Apple, Microsoft eller Facebook til at logge ind, og forbind en til en konto, du allerede har.
slug: log-ind-med-en-udbyder
section: din-konto-og-sikkerhed
last_updated: 2026-12-20
---

# Log ind med GitHub, Google, Apple, Microsoft eller Facebook

Brug en konto, du allerede har et andet sted, til at logge ind på Monica. Kun de tjenester, din Monica tilbyder, vises, som **Fortsæt med GitHub**, **Fortsæt med Google** og så videre. Ser du ingen, tilbyder din Monica ingen.

En Monica kan også tilbyde Keycloak, Auth0, Okta eller en organisations identitetsudbyder, som vises under det navn, den, der driver din Monica, har givet den.

## Log ind

På loginskærmen, vælg **Fortsæt med** efterfulgt af tjenesten. Log ind dér, hvis den beder om det, og giv Monica lov til at se dit navn og din e-mailadresse. Du kommer tilbage til Monica, logget ind. Hvis du har slået tofaktorgodkendelse til, beder Monica først om en kode.

Monica sender dig en e-mail hver gang, med et emne som **Du loggede ind på Monica med Google**.

## Første gang

Hvis ingen har en konto med den adresse, tjenesten giver, opretter Monica en til dig, opkaldt efter det navn, tjenesten deler, uden adgangskode. Hvis du valgte at skjule din e-mailadresse hos Apple, er den adresse, Monica modtager, den, Apple videresender til dig, og det er den adresse, din konto bruger. Monica beder dig derefter bekræfte din adresse, som @doc(start.create-account) forklarer.

Hvis en konto allerede bruger den adresse, afviser Monica og siger **En konto bruger allerede den e-mailadresse. Log ind som du plejer, og tilslut derefter Google fra dine sikkerhedsindstillinger.** Det forhindrer, at nogen kommer ind på din konto via en tjenestekonto med din adresse.

## Forbind en tjeneste til din konto

::::steps
:::step title="Åbn dine sikkerhedsindstillinger"
Åbn dine indstillinger, og vælg **Sikkerhed og adgang**.
:::

:::step title="Forbind"
Åbn **Eksterne udbydere** under **Login**, og vælg **Forbinde** ud for tjenesten. Monica beder dig først bekræfte, at det er dig.

::screenshot{label="Afsnittet Eksterne udbydere i sikkerhedsindstillingerne, med Google og en knap Forbinde" src="1-settings.security.index.webp"}
:::

:::step title="Tillad det"
Log ind hos tjenesten, hvis den beder om det, og giv Monica lov. Du kommer tilbage til Monica, som siger **Google logger dig nu ind.**
:::
::::

Din konto kan være forbundet til flere tjenester, hver af dem én gang. Når du forbinder en, får du en ekstra måde at logge ind på, og ingen forsvinder.

## Frakobl en tjeneste

Under **Eksterne udbydere**, vælg **Frakobl**, og bekræft derefter. Fra da af logger du ind med din adgangskode eller en adgangsnøgle, og Monica sender dig en e-mail med emnet **Google blev frakoblet din Monica-konto**.

Du kan kun frakoble en tjeneste, når din konto har en anden vej ind. Hvis den hverken har en adgangskode eller en adgangsnøgle, siger Monica **Vælg en adgangskode eller tilføj en adgangsnøgle, før du frakobler den.** Se @doc(security.password) eller @doc(security.passkeys).

## Hvis du driver Monica selv

En tjeneste tilbydes, når alle de indstillinger, den kræver, er angivet, enten i miljøet eller i administrationsområdet, under **Login via en ekstern udbyder**. Registrér hos tjenesten adressen `/sso/{name}/callback` på din Monica, hvor `{name}` er navnet i anden kolonne.

| Tjeneste | Navn | Hvad du angiver |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, eller `APPLE_CLIENT_ID` og `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET` og `ENTRA_TENANT` for kun at acceptere én organisation |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET` og `OKTA_AUTH_SERVER` til en tilpasset godkendelsesserver |
| Enhver anden OpenID Connect-udbyder | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET` og `OIDC_NAME` til navnet på knappen |

Apple tilbydes først, når dens pakke er installeret med `composer require socialiteproviders/apple`; indtil da siger administrationsområdet, at den mangler. `APPLE_PRIVATE_KEY` er teksten i den `.p8`-nøgle, Apple giver dig, om nødvendigt på én linje, eller stien til filen. Monica signerer en ny hemmelighed med den hver gang, så der er intet at fornye. Hvis du hellere vil generere hemmeligheden selv, så lad nøglen stå tom og angiv den som `APPLE_CLIENT_SECRET`: Apple accepterer en i højst seks måneder, så du skal generere en ny inden da. Når begge er angivet, bruges nøglen. Apple accepterer kun en returadresse på et offentligt domæne, der leveres over https, så det kan ikke afprøves på en Monica, der kører på din egen computer.

Keycloak, Auth0, Okta, Microsoft og den sidste linje bruger OpenID Connect. Tjenesten skal nås over https, udgive et opdagelsesdokument og dele en e-mailadresse. Microsoft deler loginnavnet, som Monica bruger som e-mailadresse, når det har form som en.
