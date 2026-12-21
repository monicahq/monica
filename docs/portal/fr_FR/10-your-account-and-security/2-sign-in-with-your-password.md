---
id: signin.password
title: Se connecter avec votre mot de passe
description: Connectez-vous avec votre adresse e-mail et votre mot de passe, choisissez de rester connecté, et comprenez ce que dit Monica quand elle refuse.
slug: se-connecter-avec-votre-mot-de-passe
section: votre-compte-et-securite
last_updated: 2026-12-20
---

# Se connecter avec votre mot de passe

Connectez-vous avec l’adresse e-mail et le mot de passe que vous avez choisis en créant votre compte.

::::steps
:::step title="Ouvrir l’écran de connexion"
Allez sur votre Monica, par exemple monicahq.com. L’écran **Bon retour** s’ouvre.

::screenshot{label="Le formulaire de connexion, avec Adresse e-mail, Mot de passe, Se souvenir de moi pendant 30 jours, Mot de passe oublié ? et Continuer" src="1-auth.login.new.webp"}
:::

:::step title="Saisir vos informations"
Saisissez votre **Adresse e-mail** et votre **Mot de passe**.
:::

:::step title="Choisir de rester connecté"
**Se souvenir de moi pendant … jours** est coché au départ. La case indique le nombre de jours pendant lesquels votre Monica vous garde connecté, 400 sauf si la personne qui gère votre instance en a choisi un autre. Laissez-la cochée sur un ordinateur que vous seul utilisez, et décochez-la sur un ordinateur partagé ou public.
:::

:::step title="Continuer"
Choisissez **Continuer**. Si vous avez activé l’authentification à deux facteurs, Monica demande ensuite un code, comme l’explique @doc(security.two-factor).
:::
::::

## Quand Monica refuse

Monica affiche **Ces identifiants ne correspondent à aucun compte.** Elle dit la même chose que l’adresse soit inconnue, que le mot de passe soit faux ou que le compte soit inutilisable. C’est voulu : un message différent indiquerait à un inconnu quelles adresses ont un compte.

Chaque fois que quelqu’un se trompe de mot de passe sur un compte existant, Monica envoie un e-mail à son propriétaire avec pour objet **Tentative de connexion échouée sur votre compte Monica**. Si c’était vous, vous pouvez l’ignorer. Sinon, consultez @doc(security.suspicious-activity).

Après cinq tentatives échouées depuis le même endroit pour la même adresse, Monica n’accepte plus d’essais pendant un moment et affiche **Trop de tentatives de connexion. Veuillez réessayer dans … secondes.** Attendez, puis réessayez.

## Autres façons d’entrer

- @doc(signin.magic-link) si vous préférez ne pas saisir de mot de passe.
- @doc(signin.passkey) si vous en avez ajouté une.
- @doc(signin.forgot-password) si vous ne vous en souvenez plus.
