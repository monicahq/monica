---
id: signin.provider
title: Accedi con GitHub, Google, Apple, Microsoft o Facebook
description: Usa un account GitHub, Google, Apple, Microsoft o Facebook per accedere, e collegane uno a un account che hai già.
slug: accedi-con-un-provider
section: il-tuo-account-e-la-sicurezza
last_updated: 2026-12-20
---

# Accedi con GitHub, Google, Apple, Microsoft o Facebook

Usa un account che hai già altrove per accedere a Monica. Compaiono solo i servizi offerti dalla tua Monica, come **Continua con GitHub**, **Continua con Google** e così via. Se non ne vedi nessuno, la tua Monica non ne offre.

Una Monica può offrire anche Keycloak, Auth0, Okta o il provider di identità di un’organizzazione, che compare con il nome che gli ha dato chi ospita la tua Monica.

## Accedi

Nella schermata di accesso, scegli **Continua con** seguito dal servizio. Accedi lì se te lo chiede, e consenti a Monica di vedere il tuo nome e il tuo indirizzo email. Torni a Monica, con l’accesso effettuato. Se hai attivato l’autenticazione a due fattori, Monica chiede prima un codice.

Monica ti scrive ogni volta, con un oggetto come **Sei entrato in Monica con Google**.

## La prima volta

Se nessuno ha un account con l’indirizzo fornito dal servizio, Monica ne crea uno per te, con il nome condiviso dal servizio e senza password. Se con Apple hai scelto di nascondere il tuo indirizzo email, quello che Monica riceve è l’indirizzo che Apple ti inoltra, ed è quello che usa il tuo account. Monica ti chiede poi di confermare l’indirizzo, come spiega @doc(start.create-account).

Se un account usa già quell’indirizzo, Monica rifiuta e dice **Un account usa già quell’indirizzo e-mail. Accedi come fai di solito, poi collega Google dalle tue impostazioni di sicurezza.** Questo impedisce a qualcuno di raggiungere il tuo account tramite l’account di un servizio con il tuo indirizzo.

## Collega un servizio al tuo account

::::steps
:::step title="Apri le impostazioni di sicurezza"
Apri le impostazioni e scegli **Sicurezza e accessi**.
:::

:::step title="Collega"
Apri **Provider esterni**, sotto **Accesso**, e scegli **Collega** accanto al servizio. Monica ti chiede prima di confermare che sei tu.

::screenshot{label="La sezione Provider esterni delle impostazioni di sicurezza, con Google in elenco e un pulsante Collega" src="1-settings.security.index.webp"}
:::

:::step title="Consenti"
Accedi al servizio se te lo chiede, e consenti a Monica. Torni a Monica, che dice **Google ora ti autentica.**
:::
::::

Il tuo account può essere collegato a più servizi, ciascuno una sola volta. Collegarne uno aggiunge un modo per accedere e non ne toglie nessuno.

## Scollega un servizio

Sotto **Provider esterni**, scegli **Scollega**, poi conferma. Da quel momento accedi con la password o con una passkey, e Monica ti scrive con l’oggetto **Google è stato disconnesso dal tuo account Monica**.

Puoi scollegare un servizio solo quando il tuo account ha un altro modo per entrare. Se non ha né una password né una passkey, Monica dice **Imposta una password o aggiungi una passkey prima di scollegarlo.** Vedi @doc(security.password) o @doc(security.passkeys).

## Se ospiti Monica

Un servizio viene offerto quando tutte le impostazioni di cui ha bisogno sono fornite, nell’ambiente o nello spazio di amministrazione, sotto **Accesso tramite un fornitore esterno**. Presso il servizio, registra l’indirizzo `/sso/{name}/callback` della tua Monica, dove `{name}` è il nome della seconda colonna.

| Servizio | Nome | Cosa devi fornire |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (il Services ID), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, oppure `APPLE_CLIENT_ID` e `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, e `ENTRA_TENANT` per accettare una sola organizzazione |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, e `OKTA_AUTH_SERVER` per un server di autorizzazione personalizzato |
| Qualsiasi altro provider OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, e `OIDC_NAME` per il nome sul pulsante |

Apple viene offerto solo quando il suo pacchetto è installato, con `composer require socialiteproviders/apple`; fino ad allora lo spazio di amministrazione dice che manca. `APPLE_PRIVATE_KEY` è il testo della chiave `.p8` che ti dà Apple, su una sola riga se serve, oppure il percorso del file. Monica firma ogni volta un nuovo segreto con essa, quindi non c’è nulla da rinnovare. Se preferisci generare tu il segreto, lascia vuota la chiave e fornisci il segreto come `APPLE_CLIENT_SECRET`: Apple ne accetta uno per sei mesi al massimo, quindi dovrai generarne uno nuovo prima di quella scadenza. Quando sono forniti entrambi, viene usata la chiave. Apple accetta un indirizzo di ritorno solo su un dominio pubblico servito in https, quindi non si può provare con una Monica che gira sul tuo computer.

Keycloak, Auth0, Okta, Microsoft e l’ultima riga usano OpenID Connect. Il servizio deve essere raggiunto in https, pubblicare un documento di discovery e condividere un indirizzo email. Microsoft condivide il nome di accesso, che Monica usa come indirizzo email quando ha la forma di uno.
