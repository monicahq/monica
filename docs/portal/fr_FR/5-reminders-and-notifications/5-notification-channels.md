---
id: notifications.channels
title: Choisir comment vous êtes prévenu
description: Activez ou désactivez les canaux dans l’application, e-mail, Telegram et SMS, et envoyez un test pour voir ce qui arrive.
slug: canaux-de-notification
section: rappels-et-notifications
last_updated: 2026-10-29
---

# Choisir comment vous êtes prévenu

Un canal est une façon pour Monica de vous joindre. Chaque rappel qui arrive à échéance part une fois sur chaque canal que vous activez : vous choisissez donc vos canaux une seule fois, pas pour chaque rappel.

Pour les voir, ouvrez vos paramètres et choisissez **Notifications**.

::screenshot{label="L’écran de paramètres Notifications, avec Dans l’application et E-mail tous deux activés, chacun avec un bouton Envoyer un test et un aperçu de ce qui arrive" src="1-settings.notifications.index.webp"}

## Les canaux

- **Dans l’application.** Une carte apparaît en bas à droite de la page où vous êtes, et reste jusqu’à ce que vous la fermiez. Elle ne vous atteint que pendant que vous utilisez Monica. Il est activé dès le départ.
- **E-mail.** Un e-mail par notification, envoyé à l’adresse avec laquelle vous vous connectez. Il est activé dès le départ.
- **Telegram.** Un message dans une conversation avec le robot de Monica.
- **SMS.** Un court SMS envoyé au numéro de téléphone que vous indiquez.

Telegram et les SMS n’apparaissent que si la personne qui gère votre Monica les a configurés. Si vous ne les voyez pas, votre instance ne les propose pas.

Chaque canal transporte les rappels qui arrivent à échéance, et le résumé quotidien si vous en avez demandé un.

## Activer ou désactiver un canal

Utilisez l’interrupteur à côté du nom du canal. Monica enregistre le changement aussitôt.

Quand un canal est le seul à fonctionner encore, une note en dessous le signale, car le désactiver signifie que plus rien ne vous parvient. Vous pouvez quand même le désactiver : Monica continue d’enregistrer vos rappels, et vous les voyez quand vous ouvrez l’application.

## Ce que la désactivation de l’e-mail n’arrête pas

Le canal E-mail ne transporte que les rappels et le résumé quotidien. Les e-mails concernant votre compte partent toujours à l’adresse avec laquelle vous vous connectez, quoi que dise cet écran : liens de connexion, changements de mot de passe, alertes de sécurité, et l’e-mail disant que Monica a désactivé un canal.

## Vérifier qu’un canal fonctionne

Choisissez **Envoyer un test** sur le canal. Monica affiche **Un message de test est en route** et en envoie un sur ce canal seulement. Si le canal le refuse, Monica montre ce qui est revenu.

## Connecter Telegram

::::steps
:::step title="Lancer la connexion"
Dans **Telegram**, choisissez **Connecter Telegram**. Telegram ouvre une conversation avec le robot de Monica.
:::

:::step title="Démarrer la conversation"
Dans Telegram, démarrez la conversation avec le robot. Le robot indique à Monica où envoyer, il n’y a donc rien à saisir.
:::

:::step title="Vérifier la connexion"
De retour dans **Notifications**, Telegram indique **Connecté** et est activé pour vous. Choisissez **Envoyer un test**.
:::
::::

Pour envoyer plus tard vers une autre conversation Telegram, choisissez **Connecter une autre conversation**.

## Connecter un téléphone pour les SMS

Un fournisseur de SMS accepte n’importe quel numéro, même faux : Monica vous demande donc de prouver que le numéro est le vôtre avant d’envoyer quoi que ce soit.

::::steps
:::step title="Saisir le numéro"
Dans **SMS**, saisissez votre numéro dans **Numéro de téléphone**, avec son indicatif de pays, par exemple `+1 212 555 0120`.
:::

:::step title="Demander un code"
Choisissez **Envoyez-moi un code**. Monica envoie par SMS un code à six chiffres au numéro.
:::

:::step title="Saisir le code en retour"
Dans **Le code**, saisissez le code, puis choisissez **Confirmer**. Par défaut, le code est valable 10 minutes, et vous avez cinq essais. S’il a expiré ou si vous avez épuisé vos essais, choisissez **Envoyer un autre code** : le nouveau code remplace l’ancien. Vous pouvez en demander un par minute, et trois codes en tout pour un même numéro.
:::

:::step title="L’activer"
Activez le canal, puis choisissez **Envoyer un test**.
:::
::::

:::warning
Utilisez un numéro qui n’est qu’à vous. Quiconque peut lire les messages qui y arrivent lira tout ce que Monica vous dit.
:::

## Retirer un numéro ou une conversation Telegram

Quand vous changez de téléphone, ou cessez d’utiliser Telegram, choisissez **Retirer la configuration** sous le canal. Monica vous demande de confirmer, puis efface le numéro ou oublie la conversation et désactive le canal. Plus rien n’y est envoyé, pas même une notification qui attendait. Pour réutiliser le canal, configurez-le de nouveau depuis le début.

Si les SMS ne sont plus proposés sur votre compte, l’avis qui dit que votre numéro est conservé propose **Retirer le numéro**.

## Quand Monica désactive un canal

Si rien ne passe sur un canal plusieurs fois de suite, Monica le désactive et vous envoie un e-mail pour vous le dire. Le canal indique alors **Désactivé après avoir cessé de fonctionner**, avec ce qui est revenu. Corrigez la cause, par exemple un numéro de téléphone qui a changé, puis réactivez-le. @doc(reminders.how-they-work) explique les nouvelles tentatives.

## Heures calmes et résumé quotidien

Retenir les notifications la nuit, ou regrouper les notifications d’une journée en un seul résumé, se règle aujourd’hui via l’[API](/docs/api). Cet écran ne permet pas encore de les modifier.

## Pour aller plus loin

- @doc(notifications.inbox, "Lire les notifications dans l’application").
- @doc(reminders.create, "Créer un rappel") pour essayer vos canaux.
