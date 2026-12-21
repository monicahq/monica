---
id: signin.provider
title: Inicia la sessió amb GitHub, Google, Apple, Microsoft o Facebook
description: Fes servir un compte de GitHub, Google, Apple, Microsoft o Facebook per iniciar la sessió, i connecta’n un a un compte que ja tens.
slug: inicia-la-sessio-amb-github-google-apple-microsoft-o-facebook
section: el-teu-compte-i-la-seguretat
last_updated: 2026-12-20
---

# Inicia la sessió amb GitHub, Google, Apple, Microsoft o Facebook

Fes servir un compte que ja tens en un altre lloc per iniciar la sessió a Monica. Només apareixen els serveis que ofereix el teu Monica, com **Continua amb GitHub**, **Continua amb Google**, i així successivament. Si no en veus cap, el teu Monica no n’ofereix cap.

Un Monica també pot oferir Keycloak, Auth0, Okta o el proveïdor d’identitat d’una organització, que apareix amb el nom que li hagi donat qui allotja el teu Monica.

## Inicia la sessió

A la pantalla d’inici de sessió, tria **Continua amb**, seguit del servei. Inicia-hi la sessió si t’ho demana, i permet que Monica vegi el teu nom i la teva adreça de correu. Tornes a Monica amb la sessió iniciada. Si has activat la verificació en dos passos, Monica et demana primer un codi.

Monica t’envia un correu cada vegada, amb un assumpte com **Has iniciat sessió a Monica amb Google**.

## La primera vegada

Si ningú no té un compte amb l’adreça que dona el servei, Monica te’n crea un, amb el nom que comparteix el servei, sense contrasenya. Si has triat amagar l’adreça de correu a Apple, l’adreça que rep Monica és la que Apple et reenvia, i és l’adreça que fa servir el teu compte. Llavors et demana que confirmis l’adreça, tal com explica @doc(start.create-account).

Si un compte ja fa servir aquesta adreça, Monica ho refusa i diu **Ja hi ha un compte amb aquesta adreça de correu electrònic. Inicieu la sessió com sempre i després connecteu Google des de la configuració de seguretat.** Això impedeix que algú entri al teu compte mitjançant un compte d’un servei amb la teva adreça.

## Connecta un servei al teu compte

::::steps
:::step title="Obre la configuració de seguretat"
Obre la configuració i tria **Seguretat i accés**.
:::

:::step title="Connecta"
Obre **Proveïdors externs**, sota **Accés**, i tria **Connecta’t** al costat del servei. Monica et demana primer que confirmis que ets tu.

::screenshot{label="La secció Proveïdors externs de la configuració de seguretat, que mostra Google amb un botó Connecta’t" src="1-settings.security.index.webp"}
:::

:::step title="Permet-ho"
Inicia la sessió al servei si t’ho demana, i permet Monica. Tornes a Monica, que diu **Google ara inicia la seva sessió.**
:::
::::

El teu compte es pot connectar a diversos serveis, cadascun una sola vegada. Connectar-ne un afegeix una manera d’entrar i no en treu cap.

## Desconnecta un servei

A **Proveïdors externs**, tria **Desconnecta** i després confirma-ho. A partir d’aleshores inicies la sessió amb la contrasenya o amb una clau d’accés, i Monica t’envia un correu amb l’assumpte **Google s’ha desconnectat del teu compte de Monica**.

Només pots desconnectar un servei quan el teu compte té una altra manera d’entrar. Si no té ni contrasenya ni clau d’accés, Monica diu **Definiu una contrasenya o afegiu una clau d’accés abans de desconnectar-lo.** Consulta @doc(security.password) o @doc(security.passkeys).

## Si allotges Monica

Un servei s’ofereix quan s’han indicat tots els paràmetres que necessita, ja sigui a l’entorn o a l’espai d’administració, sota **Accés amb un proveïdor extern**. Al servei, registra l’adreça `/sso/{name}/callback` del teu Monica, on `{name}` és el nom de la segona columna.

| Servei | Nom | Què cal indicar |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (l’identificador de servei), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, o `APPLE_CLIENT_ID` i `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, i `ENTRA_TENANT` per acceptar només una organització |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, i `OKTA_AUTH_SERVER` per a un servidor d’autorització personalitzat |
| Qualsevol altre proveïdor OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, i `OIDC_NAME` per al nom del botó |

Apple només s’ofereix quan el seu paquet està instal·lat, amb `composer require socialiteproviders/apple`; fins aleshores l’espai d’administració diu que falta. `APPLE_PRIVATE_KEY` és el text de la clau `.p8` que et dona Apple, en una sola línia si cal, o la ruta al fitxer. Monica en signa un secret nou cada vegada, de manera que no hi ha res per renovar. Si prefereixes generar el secret pel teu compte, deixa la clau buida i indica’l com a `APPLE_CLIENT_SECRET`: Apple n’accepta un durant sis mesos com a màxim, així que n’hauràs de generar un de nou abans d’aquest termini. Quan s’indiquen tots dos, es fa servir la clau. Apple només accepta una adreça de retorn en un domini públic servit per https, de manera que no es pot provar amb un Monica que s’executa al teu propi ordinador.

Keycloak, Auth0, Okta, Microsoft i l’última línia fan servir OpenID Connect. Cal arribar al servei per https, ha de publicar un document de descoberta i ha de compartir una adreça de correu. Microsoft comparteix el nom d’inici de sessió, que Monica fa servir com a adreça de correu quan té aquesta forma.
