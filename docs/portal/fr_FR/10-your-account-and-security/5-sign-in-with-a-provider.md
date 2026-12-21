---
id: signin.provider
title: Se connecter avec GitHub, Google, Apple, Microsoft ou Facebook
description: Utilisez un compte GitHub, Google, Apple, Microsoft ou Facebook pour vous connecter, et reliez-en un à un compte que vous avez déjà.
slug: se-connecter-avec-github-google-apple-microsoft-ou-facebook
section: votre-compte-et-securite
last_updated: 2026-12-20
---

# Se connecter avec GitHub, Google, Apple, Microsoft ou Facebook

Utilisez un compte que vous avez déjà ailleurs pour vous connecter à Monica. Seuls les services proposés par votre Monica apparaissent, sous la forme **Continuer avec GitHub**, **Continuer avec Google**, et ainsi de suite. Si vous n’en voyez aucun, votre Monica n’en propose aucun.

Votre Monica peut aussi proposer Keycloak, Auth0, Okta, ou le fournisseur d’identité d’une organisation, qui apparaît sous le nom que la personne qui gère votre Monica lui a donné.

## Se connecter

Sur l’écran de connexion, choisissez **Continuer avec**, suivi du service. Connectez-vous là-bas si on vous le demande, et autorisez Monica à voir votre nom et votre adresse e-mail. Vous revenez dans Monica, connecté. Si vous avez activé l’authentification à deux facteurs, Monica demande d’abord un code.

Monica vous envoie un e-mail à chaque fois, avec un objet comme **Vous vous êtes connecté à Monica avec Google**.

## La première fois

Si personne n’a de compte avec l’adresse que le service fournit, Monica en crée un pour vous, au nom que le service partage, sans mot de passe. Si vous avez choisi de masquer votre adresse e-mail chez Apple, l’adresse que Monica reçoit est celle qu’Apple vous transfère, et c’est l’adresse que votre compte utilise. Monica vous demande ensuite de confirmer votre adresse, comme l’explique @doc(start.create-account).

Si un compte utilise déjà cette adresse, Monica refuse et affiche **Un compte utilise déjà cette adresse e-mail. Connectez-vous comme d’habitude, puis connectez Google depuis vos paramètres de sécurité.** Cela empêche quelqu’un d’accéder à votre compte par le compte d’un service qui porte votre adresse.

## Relier un service à votre compte

::::steps
:::step title="Ouvrir vos paramètres de sécurité"
Ouvrez vos paramètres et choisissez **Sécurité et accès**.
:::

:::step title="Connecter"
Ouvrez **Fournisseurs externes**, sous **Connexion**, et choisissez **Connecter** à côté du service. Monica vous demande d’abord de confirmer que c’est bien vous.

::screenshot{label="La section Fournisseurs externes des paramètres de sécurité, avec Google et un bouton Connecter" src="1-settings.security.index.webp"}
:::

:::step title="L’autoriser"
Connectez-vous au service si on vous le demande, et autorisez Monica. Vous revenez dans Monica, qui affiche **Google vous connecte désormais.**
:::
::::

Votre compte peut être relié à plusieurs services, chacun une seule fois. En relier un ajoute un moyen de se connecter et n’en retire aucun.

## Déconnecter un service

Sous **Fournisseurs externes**, choisissez **Déconnecter**, puis confirmez. Vous vous connectez ensuite avec votre mot de passe ou une clé d’accès, et Monica vous envoie un e-mail dont l’objet est **Google a été déconnecté de votre compte Monica**.

Vous ne pouvez déconnecter un service que si votre compte a une autre façon d’entrer. S’il n’a ni mot de passe ni clé d’accès, Monica affiche **Définissez un mot de passe ou ajoutez une clé d’accès avant de le déconnecter.** Consultez @doc(security.password) ou @doc(security.passkeys).

## Si vous hébergez Monica

Un service est proposé dès que tous les réglages dont il a besoin sont fournis, dans l’environnement ou dans l’espace d’administration, sous **Connexion via un fournisseur externe**. Auprès du service, enregistrez l’adresse `/sso/{name}/callback` de votre Monica, où `{name}` est le nom de la deuxième colonne.

| Service | Nom | Ce qu’il faut fournir |
| --- | --- | --- |
| GitHub | `github` | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Google | `google` | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| Apple | `apple` | `APPLE_CLIENT_ID` (l’identifiant de service), `APPLE_TEAM_ID`, `APPLE_KEY_ID`, `APPLE_PRIVATE_KEY`, ou `APPLE_CLIENT_ID` et `APPLE_CLIENT_SECRET` |
| Microsoft | `entra` | `ENTRA_CLIENT_ID`, `ENTRA_CLIENT_SECRET`, et `ENTRA_TENANT` pour n’accepter qu’une seule organisation |
| Facebook | `facebook` | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |
| Keycloak | `keycloak` | `KEYCLOAK_SERVER_URL`, `KEYCLOAK_REALM`, `KEYCLOAK_CLIENT_ID`, `KEYCLOAK_CLIENT_SECRET` |
| Auth0 | `auth0` | `AUTH0_DOMAIN`, `AUTH0_CLIENT_ID`, `AUTH0_CLIENT_SECRET` |
| Okta | `okta` | `OKTA_DOMAIN`, `OKTA_CLIENT_ID`, `OKTA_CLIENT_SECRET`, et `OKTA_AUTH_SERVER` pour un serveur d’autorisation personnalisé |
| Tout autre fournisseur OpenID Connect | `openidconnect` | `OIDC_BASE_URL`, `OIDC_CLIENT_ID`, `OIDC_CLIENT_SECRET`, et `OIDC_NAME` pour le nom affiché sur le bouton |

Apple n’est proposé qu’une fois son paquet installé, avec `composer require socialiteproviders/apple` ; d’ici là, l’espace d’administration indique qu’il manque. `APPLE_PRIVATE_KEY` est le texte de la clé `.p8` qu’Apple vous donne, sur une seule ligne si besoin, ou le chemin du fichier. Monica signe un nouveau secret avec elle à chaque fois, il n’y a donc rien à renouveler. Si vous préférez générer le secret vous-même, laissez la clé vide et fournissez-le dans `APPLE_CLIENT_SECRET` : Apple n’en accepte un que pour six mois au plus, vous devrez donc en générer un nouveau avant. Quand les deux sont fournis, la clé est utilisée. Apple n’accepte une adresse de retour que sur un domaine public servi en https, on ne peut donc pas l’essayer sur une Monica qui tourne sur votre propre ordinateur.

Keycloak, Auth0, Okta, Microsoft et la dernière ligne utilisent OpenID Connect. Le service doit être joignable en https, publier un document de découverte et partager une adresse e-mail. Microsoft partage le nom de connexion, que Monica utilise comme adresse e-mail lorsqu’il en a la forme.
