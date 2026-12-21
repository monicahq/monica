---
id: troubleshoot.reminder-not-received
title: Un rappel n’est pas arrivé
description: Suivez les vérifications dans l’ordre, de la date et du fuseau horaire du rappel à vos canaux, pour trouver pourquoi il n’est pas arrivé.
slug: un-rappel-n-est-pas-arrive
section: depannage
last_updated: 2026-12-20
---

# Un rappel n’est pas arrivé

Suivez ces vérifications dans l’ordre. Chacune dit où regarder. @doc(reminders.how-they-work) explique tout le trajet d’un rappel jusqu’à votre boîte de réception.

## 1. Le rappel existe-t-il, et est-il actif ?

Ouvrez la page du contact, puis **Tous les rappels sur …** en bas du panneau **Rappels**. Ouvrez le rappel.

- **Sa page dit qu’il est arrêté**, par exemple **Rien n’est envoyé tant que l’enregistrement est supprimé** ou **Ce rappel n’a aucune date à suivre**. Son contact a été supprimé, ou la date qu’il lisait a été effacée ou retirée du modèle. @doc(reminders.answer) liste chaque cas et ce qu’il faut faire.
- **La date n’est pas encore listée.** Monica planifie chaque nuit les dates des mois à venir. Un rappel que vous venez d’ajouter pour un jour lointain peut ne pas encore afficher sa date.

## 2. La date a-t-elle déjà reçu une réponse ?

Dès qu’une date est marquée **J’y ai pensé** ou **J’ai oublié**, plus rien n’est envoyé pour elle. Regardez dans l’**Historique** du rappel.

## 3. Était-ce le bon jour et la bonne heure ?

Un rappel arrive le jour prévu, à son heure locale, dans son propre fuseau horaire, et jamais avant. Un rappel réglé sur 9:00 à New York arrive à 15:00 à Paris. Ouvrez le rappel avec **Éditer** pour voir son **Fuseau horaire**, comme l’explique @doc(reminders.create).

## 4. Un canal est-il activé et fonctionne-t-il ?

Ouvrez vos paramètres et choisissez **Notifications**.

- **Tous les canaux sont désactivés.** Monica enregistre le rappel mais n’envoie rien. Activez-en un.
- **Un canal indique qu’il a été désactivé.** Rien n’est passé par lui plusieurs fois de suite, donc Monica a cessé de l’utiliser et vous a envoyé un e-mail. Corrigez la cause et réactivez-le. Voyez @doc(notifications.channels).
- **Choisissez Envoyer un test** sur un canal. Si le test arrive, le canal fonctionne.

## 5. A-t-il été envoyé ?

Dans vos paramètres, choisissez **Historique**, puis **E-mails envoyés**. Un e-mail de rappel est listé sous le texte du rappel. S’il y est, le problème se situe entre Monica et votre boîte de réception : voyez @doc(troubleshoot.no-email).

Vous pouvez aussi vous envoyer une copie maintenant : dans les **Rappels** du coffre, choisissez **Plus** sur le rappel, puis **M’envoyer un test**.

## 6. Heures calmes et résumé quotidien

Si vous avez défini des heures calmes ou un résumé quotidien par l’API, un rappel peut attendre la fin des heures calmes, ou arriver dans le résumé à l’heure que vous avez choisie.

## Pour la personne qui gère l’instance

Les rappels demandent que deux choses tournent en permanence :

- **Le planificateur**, chaque minute. Il planifie les dates chaque nuit, et envoie ce qui est dû toutes les cinq minutes.
- **Un processus de file d’attente** qui sert les files `high` et `low`.

Si le planificateur ne tourne pas, aucun rappel n’est jamais envoyé, et les messages de test fonctionnent toujours, ce qui rend le problème facile à manquer.
