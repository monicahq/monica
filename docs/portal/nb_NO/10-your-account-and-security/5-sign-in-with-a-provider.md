---
id: signin.provider
title: Logg inn med GitHub, Google, Apple, Microsoft eller Facebook
description: Bruk en konto hos GitHub, Google, Apple, Microsoft eller Facebook for å logge inn, og koble en til en konto du allerede har.
slug: logg-inn-med-ekstern-leverandor
section: kontoen-din-og-sikkerhet
last_updated: 2026-12-20
---

# Logg inn med GitHub, Google, Apple, Microsoft eller Facebook

Bruk en konto du allerede har et annet sted, for å logge inn på Monica. Bare tjenestene din Monica tilbyr, vises, som **Fortsett med GitHub**, **Fortsett med Google** og så videre. Ser du ingen, tilbyr din Monica ingen.

En Monica kan også tilby Keycloak, Auth0, Okta eller identitetsleverandøren til en organisasjon, som vises under navnet den som drifter din Monica har gitt den.

## Logg inn

På innloggingsskjermen velger du **Fortsett med**, etterfulgt av tjenesten. Logg inn der hvis den ber om det, og la Monica se navnet og e-postadressen din. Du kommer tilbake til Monica, innlogget. Hvis du har slått på tofaktorautentisering, ber Monica først om en kode.

Monica sender deg en e-post hver gang, med et emne som **Du logget inn på Monica med Google**.

## Første gang

Hvis ingen har en konto med adressen tjenesten oppgir, oppretter Monica en for deg, oppkalt etter navnet tjenesten deler, uten passord. Hvis du valgte å skjule e-postadressen din hos Apple, er adressen Monica mottar den Apple videresender til deg, og det er den adressen kontoen din bruker. Monica ber deg deretter bekrefte adressen din, slik @doc(start.create-account) forklarer.

Hvis en konto allerede bruker den adressen, avviser Monica og sier **En konto bruker allerede den e-postadressen. Logg inn slik du pleier, og koble deretter til Google fra sikkerhetsinnstillingene dine.** Dette hindrer at noen får tilgang til kontoen din gjennom en tjenestekonto med adressen din.

## Koble en tjeneste til kontoen din

::::steps
:::step title="Åpne sikkerhetsinnstillingene"
Åpne innstillingene dine og velg **Sikkerhet og tilgang**.
:::

:::step title="Koble"
Åpne **Eksterne leverandører** under **Innlogging**, og velg **Koble** ved siden av tjenesten. Monica ber deg først bekrefte at det er deg.

::screenshot{label="Delen Eksterne leverandører i sikkerhetsinnstillingene, med Google i listen og en Koble-knapp" src="1-settings.security.index.webp"}
:::

:::step title="Tillat det"
Logg inn hos tjenesten hvis den ber om det, og tillat Monica. Du kommer tilbake til Monica, som sier **Google logger deg inn nå.**
:::
::::

Kontoen din kan være koblet til flere tjenester, hver av dem én gang. Når du kobler til en, får du en ekstra måte å logge inn på, og ingen forsvinner.

## Koble fra en tjeneste

Under **Eksterne leverandører** velger du **Koble fra**, og bekrefter. Fra da av logger du inn med passordet eller en passnøkkel, og Monica sender deg en e-post med emnet **Google ble koblet fra Monica-kontoen din**.

Du kan koble fra en tjeneste bare når kontoen din har en annen måte å komme inn på. Har den verken passord eller passnøkkel, sier Monica **Velg et passord eller legg til en passnøkkel før du kobler den fra.** Se @doc(security.password) eller @doc(security.passkeys).

## Hvis du drifter Monica selv

En tjeneste tilbys når alle innstillingene den trenger er oppgitt, enten i miljøet eller i administrasjonsområdet, under **Innlogging via en ekstern leverandør**. Hos tjenesten registrerer du adressen `/sso/{name}/callback` til din Monica, der `{name}` er navnet i andre kolonne.

| Tjeneste | Navn | Hva du oppgir |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, eller `APPLE_CLIENT_ID` og `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, og `ENTRA_TENANT` for å godta bare én organisasjon |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, og `OKTA_AUTH_SERVER` for en egen autorisasjonsserver |
| Alle andre OpenID Connect-leverandører | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, og `OIDC_NAME` for navnet på knappen |

Apple tilbys først når pakken er installert, med `composer require socialiteproviders/apple`. Inntil da sier administrasjonsområdet at den mangler. `APPLE_PRIVATE_KEY` er teksten i `.p8`-nøkkelen Apple gir deg, om nødvendig på én linje, eller stien til filen. Monica signerer en ny hemmelighet med den hver gang, så det er ingenting å fornye. Hvis du heller vil lage hemmeligheten selv, lar du nøkkelen stå tom og oppgir den som `APPLE_CLIENT_SECRET`: Apple godtar en i høyst seks måneder, så du må lage en ny før den tid. Når begge er oppgitt, brukes nøkkelen. Apple godtar en returadresse bare på et offentlig domene over https, så det kan ikke prøves på en Monica som kjører på din egen datamaskin.

Keycloak, Auth0, Okta, Microsoft og den siste linjen bruker OpenID Connect. Tjenesten må nås over https, publisere et oppdagelsesdokument og dele en e-postadresse. Microsoft deler innloggingsnavnet, som Monica bruker som e-postadresse når det har form som en.
