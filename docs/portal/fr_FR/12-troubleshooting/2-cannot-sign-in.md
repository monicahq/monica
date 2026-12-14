---
id: troubleshoot.cannot-sign-in
title: Je ne peux pas me connecter
description: Associez le message que Monica affiche quand la connexion échoue à sa cause, et suivez les étapes pour retrouver l’accès à votre compte.
slug: je-ne-peux-pas-me-connecter
section: depannage
last_updated: 2026-09-29
---

# Je ne peux pas me connecter

Retrouvez ci-dessous le message que Monica affiche, ou ce que vous voyez.

## Ces identifiants ne correspondent à aucun compte.

Monica affiche ceci pour un mot de passe erroné, une adresse qu’elle ne connaît pas et un compte qui ne peut pas être utilisé. Elle dit la même chose dans tous les cas, pour que personne ne puisse découvrir quelles adresses ont un compte.

1. Vérifiez qu’il n’y a pas de faute de frappe dans l’adresse, et que c’est bien celle avec laquelle vous avez créé votre compte.
2. Saisissez de nouveau le mot de passe, en faisant attention à la touche de verrouillage des majuscules.
3. Si vous n’arrivez toujours pas à entrer, @doc(signin.magic-link, "demandez un lien de connexion") ou @doc(signin.forgot-password, "choisissez un nouveau mot de passe").
4. Si aucun des deux e-mails n’arrive, votre compte a peut-être été désactivé par la personne qui gère votre Monica. Demandez-lui. Sur monicahq.com, contactez-nous.

## Trop de tentatives de connexion. Veuillez réessayer dans … secondes.

Après cinq essais erronés pour la même adresse depuis le même endroit, Monica fait une pause. Attendez le temps indiqué, puis réessayez, ou demandez plutôt un lien de connexion.

## Ce lien ne fonctionne plus. Demandez-en un autre.

Un lien de connexion fonctionne une seule fois, pendant quelques minutes, et un lien pour le mot de passe pendant une heure. Demandez-en un nouveau, et ouvrez l’e-mail le plus récent. Ouvrir un e-mail plus ancien après en avoir redemandé un ne fonctionne pas.

## Ce code n’est pas correct.

Sur l’écran **Encore une étape** :

- Vérifiez que vous lisez le code de Monica dans votre application d’authentification, et qu’il ne vient pas de changer.
- Vérifiez que l’horloge de votre téléphone se règle automatiquement. Une horloge décalée d’une minute donne des codes erronés.
- Si vous avez perdu le téléphone, saisissez plutôt l’un de vos codes de secours. Voyez @doc(security.recovery-codes).

Si vous n’avez ni votre téléphone ni un code de secours, demandez de l’aide à la personne qui gère votre Monica. Sur monicahq.com, contactez-nous.

## Cela a pris trop de temps. Veuillez vous reconnecter.

L’étape du code a attendu trop longtemps. Recommencez depuis l’écran de connexion.

## Il n’y a pas de bouton de clé d’accès, ou il indique que les clés d’accès exigent une connexion sécurisée

Les clés d’accès ne fonctionnent que sur une connexion sécurisée, une adresse qui commence par `https`, et dans un navigateur qui les gère. Connectez-vous autrement, et interrogez la personne qui gère votre Monica au sujet de la connexion sécurisée.

## Le bouton Continuer avec Google est absent

Seuls les services que propose votre Monica apparaissent. Si vous avez créé votre compte avec l’un d’eux et qu’il a disparu, la personne qui gère votre Monica a cessé de le proposer. @doc(signin.forgot-password, "Choisissez un mot de passe") avec l’adresse e-mail de votre compte, ou demandez un lien de connexion.

## Un compte utilise déjà cette adresse e-mail.

Vous avez essayé de vous connecter avec un service dont l’adresse a déjà un compte. Connectez-vous comme d’habitude, puis connectez le service depuis vos paramètres de sécurité, comme le montre @doc(signin.provider).

## Je suis déconnecté aussitôt

Si vous vous connectez et retombez sur l’écran de connexion, votre compte a peut-être été désactivé. Demandez à la personne qui gère votre Monica. Sur monicahq.com, contactez-nous.
