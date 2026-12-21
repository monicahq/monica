---
id: security.two-factor
title: Activer l’authentification à deux facteurs
description: Ajoutez à votre connexion un code à six chiffres venant d’une application d’authentification, pour qu’un mot de passe volé ne suffise pas à ouvrir votre compte.
slug: activer-l-authentification-a-deux-facteurs
section: votre-compte-et-securite
last_updated: 2026-12-20
---

# Activer l’authentification à deux facteurs

Un mot de passe peut être deviné, réutilisé ou volé. Quand l’authentification à deux facteurs est activée, Monica demande aussi un code à six chiffres venant d’une application sur votre téléphone, un code qui change toutes les trente secondes et qu’on ne peut pas prendre à distance. Quiconque découvre votre mot de passe ne peut toujours pas se connecter sans votre téléphone.

Il vous faut une application d’authentification sur votre téléphone, n’importe laquelle convient. Une clé de sécurité remplit le même rôle sans code, comme expliqué plus bas.

## L’activer

::::steps
:::step title="Ouvrir vos paramètres de sécurité"
Ouvrez vos paramètres et choisissez **Sécurité et accès**. Sous **Connexion**, ouvrez **Authentification à deux facteurs**, et à côté de **Application d’authentification** choisissez **Activer**. Monica vous demande d’abord de confirmer que c’est bien vous.

::screenshot{label="La section Authentification à deux facteurs des paramètres de sécurité, avec une ligne Application d’authentification et son bouton Activer" src="1-settings.security.index.webp"}
:::

:::step title="Associer votre application"
Dans votre application d’authentification, ajoutez un compte et pointez l’appareil photo vers le carré que Monica affiche. Sans appareil photo, saisissez la clé indiquée sous **Pas d’appareil photo ? Saisissez plutôt ceci dans l’application.**
:::

:::step title="Prouver que cela a fonctionné"
Saisissez les six chiffres affichés par votre application dans **Code à six chiffres**, puis choisissez **Activer**.
:::

:::step title="Enregistrer vos codes de secours"
Monica affiche huit codes de secours. Enregistrez-les maintenant : ils ne sont montrés qu’une seule fois. @doc(security.recovery-codes) les explique.
:::
::::

Rien ne change sur votre compte tant que le code n’est pas accepté, vous ne risquez donc pas de vous retrouver bloqué pendant la configuration. Si Monica affiche **Ce code n’est pas correct.**, vérifiez que l’application montre le code actuel, puis réessayez.

## Se connecter quand elle est activée

Après votre mot de passe, un lien de connexion ou un service externe, Monica affiche **Encore une étape**. Saisissez le code que montre votre application dans **Code à six chiffres**, et choisissez **Vérifier**.

Monica ne demande pas de code après une clé d’accès, car une clé d’accès prouve déjà à la fois que vous détenez l’appareil et que vous pouvez le déverrouiller.

Si vous avez perdu votre téléphone, saisissez plutôt l’un de vos codes de secours dans le même champ. Chacun ne fonctionne qu’une fois.

## Utiliser une clé de sécurité à la place d’un code

Une clé de sécurité, c’est quelque chose que l’on touche plutôt qu’un code que l’on saisit : une petite clé USB ou NFC, ou bien le lecteur d’empreinte ou le verrouillage d’écran de votre ordinateur ou de votre téléphone. C’est une deuxième étape après votre mot de passe, exactement comme l’application, et vous pouvez utiliser l’une, l’autre, ou les deux.

Sur **Sécurité et accès**, ouvrez **Authentification à deux facteurs**, et à côté de **Clés de sécurité** choisissez **Ajouter une clé de sécurité**, puis suivez ce que demande votre navigateur. La première clé que vous ajoutez active l’authentification à deux facteurs et vous donne des codes de secours, comme le fait l’application.

Quand vous vous connectez, **Encore une étape** propose **Utiliser une clé de sécurité ou une clé d’accès**. Touchez votre clé, ou déverrouillez votre appareil, quand votre navigateur le demande.

Si vous retirez votre dernière clé et qu’aucune application n’est associée, l’authentification à deux facteurs se désactive et vos codes de secours cessent de fonctionner.

Une clé de sécurité ajoute seulement une étape après votre mot de passe. Une clé d’accès remplace le mot de passe et vous connecte à elle seule : @doc(security.passkeys) l’explique.

## La désactiver

Sur **Sécurité et accès**, ouvrez **Authentification à deux facteurs**, choisissez **Désactiver**, puis confirmez.

:::warning
La désactiver fait oublier l’association avec votre application et vos codes de secours. Votre mot de passe suffit de nouveau pour vous connecter, sauf si vous avez ajouté une clé de sécurité : elle continue d’être demandée, et vos codes de secours continuent de fonctionner. Pour la réactiver, vous associez de nouveau votre application depuis le début.
:::

Monica n’envoie aucun e-mail quand vous activez ou désactivez l’authentification à deux facteurs.
