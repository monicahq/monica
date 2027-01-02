---
id: signin.provider
title: Logga in med GitHub, Google, Apple, Microsoft eller Facebook
description: Använd ett konto hos GitHub, Google, Apple, Microsoft eller Facebook för att logga in, och anslut ett till ett konto du redan har.
slug: logga-in-med-en-leverantor
section: ditt-konto-och-din-sakerhet
last_updated: 2026-12-20
---

# Logga in med GitHub, Google, Apple, Microsoft eller Facebook

Använd ett konto du redan har någon annanstans för att logga in på Monica. Bara de tjänster som din Monica erbjuder visas, som **Fortsätt med GitHub**, **Fortsätt med Google** och så vidare. Om du inte ser någon erbjuder din Monica ingen.

En Monica kan också erbjuda Keycloak, Auth0, Okta eller en organisations identitetsleverantör, som visas under det namn den som driver din Monica har gett den.

## Logga in

På inloggningsskärmen, välj **Fortsätt med** följt av tjänsten. Logga in där om du blir ombedd, och tillåt att Monica ser ditt namn och din e-postadress. Du kommer tillbaka till Monica, inloggad. Om du har slagit på tvåfaktorsautentisering frågar Monica först efter en kod.

Monica skickar e-post till dig varje gång, med ett ämne som **Du loggade in på Monica med Google**.

## Första gången

Om ingen har ett konto med den adress tjänsten anger skapar Monica ett åt dig, med det namn tjänsten delar och utan lösenord. Om du valde att dölja din e-postadress hos Apple är adressen som Monica får den som Apple vidarebefordrar till dig, och det är den adressen ditt konto använder. Monica ber dig sedan bekräfta din adress, som @doc(start.create-account) förklarar.

Om ett konto redan använder den adressen nekar Monica och säger **Ett konto använder redan den e-postadressen. Logga in som vanligt och anslut sedan Google från dina säkerhetsinställningar.** Det hindrar någon från att nå ditt konto genom ett tjänstekonto med din adress.

## Anslut en tjänst till ditt konto

::::steps
:::step title="Öppna dina säkerhetsinställningar"
Öppna dina inställningar och välj **Säkerhet och åtkomst**.
:::

:::step title="Anslut"
Öppna **Externa leverantörer**, under **Inloggning**, och välj **Ansluta** bredvid tjänsten. Monica ber dig först bekräfta att det är du.

::screenshot{label="Avsnittet Externa leverantörer i säkerhetsinställningarna, med Google och en knapp Ansluta" src="1-settings.security.index.webp"}
:::

:::step title="Tillåt den"
Logga in hos tjänsten om du blir ombedd och tillåt Monica. Du kommer tillbaka till Monica, som säger **Google loggar in dig nu.**
:::
::::

Ditt konto kan vara anslutet till flera tjänster, var och en en gång. När du ansluter en får du ett sätt till att logga in, och inget tas bort.

## Koppla bort en tjänst

Under **Externa leverantörer**, välj **Koppla bort** och bekräfta sedan. Därefter loggar du in med ditt lösenord eller en passnyckel, och Monica skickar e-post till dig med ämnet **Google kopplades bort från ditt Monica-konto**.

Du kan koppla bort en tjänst bara när ditt konto har ett annat sätt att logga in. Om det varken har ett lösenord eller en passnyckel säger Monica **Välj ett lösenord eller lägg till en passnyckel innan du kopplar bort den.** Se @doc(security.password) eller @doc(security.passkeys).

## Om du driver Monica själv

En tjänst erbjuds så snart varje inställning den behöver har angetts, antingen i miljön eller i administratörsytan, under **Inloggning via en extern leverantör**. Registrera hos tjänsten adressen `/sso/{name}/callback` för din Monica, där `{name}` är namnet i den andra kolumnen.

| Tjänst | Namn | Vad du anger |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, eller `APPLE_CLIENT_ID` och `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, och `ENTRA_TENANT` för att bara acceptera en organisation |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, och `OKTA_AUTH_SERVER` för en egen auktoriseringsserver |
| Valfri annan OpenID Connect-leverantör | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, och `OIDC_NAME` för namnet på knappen |

Apple erbjuds först när dess paket är installerat, med `composer require socialiteproviders/apple`. Tills dess säger administratörsytan att det saknas. `APPLE_PRIVATE_KEY` är texten i `.p8`-nyckeln som Apple ger dig, vid behov på en enda rad, eller sökvägen till filen. Monica signerar en ny hemlighet med den varje gång, så det finns inget att förnya. Om du hellre genererar hemligheten själv, lämna nyckeln tom och ange hemligheten som `APPLE_CLIENT_SECRET`: Apple accepterar en i högst sex månader, så du måste generera en ny innan dess. När båda anges används nyckeln. Apple accepterar en returadress bara på en offentlig domän som serveras över https, så det går inte att prova på en Monica som körs på din egen dator.

Keycloak, Auth0, Okta, Microsoft och den sista raden använder OpenID Connect. Tjänsten måste nås över https, publicera ett upptäcktsdokument och dela en e-postadress. Microsoft delar inloggningsnamnet, som Monica använder som e-postadress när det har formen av en.
